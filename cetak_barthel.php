<?php
/**
 * Cetak Barthel Index di folder DOKUMEN_CETAKAN_CS.
 * Prioritas sumber data:
 * 1. Stored procedure lama (jika masih tersedia dan bentuknya cocok)
 * 2. Query langsung ke tabel penilaian_barthel_index
 * 3. Query langsung ke tabel penilaian_barthel_index_modifikasi
 *
 * Tes tampilan tanpa data asli: cetak_barthel.php?demo=1
 */
require_once __DIR__ . '/auth.php';
wajibLogin();
require_once __DIR__ . '/db.php';

$SP_BARTHEL = 'medicalrecord.CetakBarthelIndex';
$BATAS_KUNJUNGAN = 200;
$QRCODE_LIB_PATH = '/var/www/html/production/webapps/application/RegOnline/report/phpqrcode/phpqrcode.php';

$kategoriSkor = [
    [0, 20, 'Ketergantungan total'],
    [21, 61, 'Ketergantungan berat'],
    [62, 90, 'Ketergantungan sedang'],
    [91, 99, 'Ketergantungan ringan'],
    [100, 100, 'Mandiri'],
];

$itemBarthel = [
    ['label' => 'Makan (Feeding)', 'field' => 'MAKAN', 'jenis' => 236],
    ['label' => 'Mandi (Bathing)', 'field' => 'MANDI', 'jenis' => 241],
    ['label' => 'Perawatan diri (Grooming)', 'field' => 'BERSIH_DIRI', 'jenis' => 234],
    ['label' => 'Berpakaian (Dressing)', 'field' => 'PAKAI_BAJU', 'jenis' => 239],
    ['label' => 'Buang air besar (Bowel)', 'field' => 'KENDALI_RANGSANG_DEFEKASI', 'jenis' => 232],
    ['label' => 'Buang air kecil (Bladder)', 'field' => 'KENDALI_RANGSANG_KEMIH', 'jenis' => 233],
    ['label' => 'Penggunaan toilet', 'field' => 'PENGGUNAAN_JAMBAN', 'jenis' => 235],
    ['label' => 'Transfer (kursi ke tempat tidur)', 'field' => 'PERUBAHAN_SIKAP', 'jenis' => 237],
    ['label' => 'Mobilitas (berjalan di permukaan datar)', 'field' => 'PINDAH_JALAN', 'jenis' => 238],
    ['label' => 'Naik turun tangga', 'field' => 'NAIK_TURUN_TANGGA', 'jenis' => 240],
];

$itemBarthelModifikasi = [
    ['label' => 'Kesadaran', 'field' => 'KESADARAN', 'jenis' => 264],
    ['label' => 'Observasi TTV', 'field' => 'OBSERVASI_TTV', 'jenis' => 257],
    ['label' => 'Pernapasan', 'field' => 'PERNAPASAN', 'jenis' => 258],
    ['label' => 'Kebersihan diri dan berpakaian', 'field' => 'KEBERSIHAN_DIRI_DAN_BERPAKAIAN', 'jenis' => 259],
    ['label' => 'Makan dan minum', 'field' => 'MAKAN_DAN_MINUM', 'jenis' => 260],
    ['label' => 'Pengobatan', 'field' => 'PENGOBATAN', 'jenis' => 261],
    ['label' => 'Mobilisasi', 'field' => 'MOBILISASI', 'jenis' => 262],
    ['label' => 'Eliminasi', 'field' => 'ELIMINASI', 'jenis' => 263],
];

$qrAvailable = false;
if (file_exists($QRCODE_LIB_PATH)) {
    require_once $QRCODE_LIB_PATH;
    $qrAvailable = class_exists('QRcode');
}

function h($v) {
    return htmlspecialchars($v === null ? '' : (string) $v, ENT_QUOTES, 'UTF-8');
}

function nilai($row, $key, $default = '-') {
    return (isset($row[$key]) && $row[$key] !== '' && $row[$key] !== null) ? $row[$key] : $default;
}

function tgl($v, $denganJam = false) {
    if (!$v) return '-';
    $ts = strtotime((string) $v);
    if (!$ts) return (string) $v;
    return date($denganJam ? 'd-m-Y H:i' : 'd-m-Y', $ts);
}

function buatQrBase64($text) {
    global $qrAvailable;
    if (!$qrAvailable || $text === null || $text === '') return '';
    ob_start();
    QRcode::png($text, null, QR_ECLEVEL_H, 4, 1);
    $img = ob_get_clean();
    return 'data:image/png;base64,' . base64_encode($img);
}

function tingkatDariSkor($skor, $kategoriSkor) {
    if ($skor === null || $skor === '' || !is_numeric($skor)) return '-';
    foreach ($kategoriSkor as $k) {
        if ($skor >= $k[0] && $skor <= $k[1]) return $k[2];
    }
    return '-';
}

function hitungUmurSingkat($tanggalLahir, $pembanding = null) {
    if (!$tanggalLahir) return '-';
    try {
        $lahir = new DateTime(substr((string) $tanggalLahir, 0, 10));
        $ref = $pembanding ? new DateTime(substr((string) $pembanding, 0, 10)) : new DateTime();
        $umur = $lahir->diff($ref);
        return $umur->y . ' th';
    } catch (Throwable $e) {
        return '-';
    }
}

function bentukTtl($tempatLahir, $tanggalLahir) {
    $tgl = tgl($tanggalLahir, false);
    $tempat = trim((string) $tempatLahir);
    if ($tempat !== '' && $tgl !== '-') return $tempat . ', ' . $tgl;
    if ($tempat !== '') return $tempat;
    return $tgl;
}

function buangSisaResultSet($db) {
    while ($db->more_results()) {
        $db->next_result();
        if ($res = $db->store_result()) $res->free();
    }
}

function jalankanSp($db, $sp, $kunjungan, $kategori, &$err) {
    $rows = [];
    $stmt = $db->prepare("CALL $sp(?, ?)");
    if (!$stmt) {
        $err = 'Gagal menyiapkan ' . $sp . ': ' . $db->error;
        return $rows;
    }
    $stmt->bind_param('ss', $kunjungan, $kategori);
    if (!$stmt->execute()) {
        $err = 'Gagal menjalankan ' . $sp . ': ' . $stmt->error;
        $stmt->close();
        buangSisaResultSet($db);
        return $rows;
    }
    $res = $stmt->get_result();
    if ($res) {
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        $res->free();
    }
    $stmt->close();
    buangSisaResultSet($db);
    return $rows;
}

function normalisasiDokumenSp(array $row, $kunjungan, $kategoriSkor) {
    $punyaStandar = isset($row['S1_SKOR']) || isset($row['S1_DESKRIPSI']);
    if (!$punyaStandar) return null;

    $items = [];
    for ($i = 1; $i <= 10; $i++) {
        $items[] = [
            'label' => nilai([
                1 => 'Makan (Feeding)',
                2 => 'Mandi (Bathing)',
                3 => 'Perawatan diri (Grooming)',
                4 => 'Berpakaian (Dressing)',
                5 => 'Buang air besar (Bowel)',
                6 => 'Buang air kecil (Bladder)',
                7 => 'Penggunaan toilet',
                8 => 'Transfer (kursi ke tempat tidur)',
                9 => 'Mobilitas (berjalan di permukaan datar)',
                10 => 'Naik turun tangga',
            ], $i, 'Item ' . $i),
            'skor' => nilai($row, 'S' . $i . '_SKOR', ''),
            'deskripsi' => nilai($row, 'S' . $i . '_DESKRIPSI', ''),
        ];
    }

    $ttl = nilai($row, 'TTL', '-');
    $umur = nilai($row, 'UMUR', '-');
    $total = isset($row['TOTAL_SKOR']) && $row['TOTAL_SKOR'] !== '' ? $row['TOTAL_SKOR'] : null;

    return [
        'JENIS_FORM' => 'barthel',
        'JUDUL_FORM' => 'FORMULIR PENILAIAN BARTHEL INDEX (PASIEN JIWA)',
        'KUNJUNGAN' => $kunjungan,
        'NORM' => nilai($row, 'NORM'),
        'NAMALENGKAP' => nilai($row, 'NAMALENGKAP'),
        'TTL' => $ttl,
        'UMUR' => $umur,
        'JENISKELAMIN' => nilai($row, 'JENISKELAMIN'),
        'TGLMASUK' => nilai($row, 'TGLMASUK'),
        'TGLKELUAR' => nilai($row, 'TGLKELUAR'),
        'TANGGAL_PENILAIAN' => nilai($row, 'TANGGAL_PENILAIAN'),
        'KATEGORI' => nilai($row, 'KATEGORI', '-'),
        'TOTAL_SKOR' => $total,
        'TINGKAT_KETERGANTUNGAN' => !empty($row['TINGKAT_KETERGANTUNGAN']) ? $row['TINGKAT_KETERGANTUNGAN'] : tingkatDariSkor($total, $kategoriSkor),
        'DPJP' => nilai($row, 'DPJP'),
        'TGL_TTE' => nilai($row, 'TGL_TTE'),
        'QR_DOKTER' => nilai($row, 'QR_DOKTER', ''),
        'CATATAN' => '',
        'ITEMS' => $items,
    ];
}

function bangunSelectReferensi($aliasData, array $items, &$joins, &$columns) {
    foreach ($items as $idx => $item) {
        $aliasRef = 'r' . ($idx + 1);
        $joins[] = "LEFT JOIN master.referensi $aliasRef ON $aliasRef.JENIS = " . (int) $item['jenis'] . " AND $aliasRef.ID = $aliasData." . $item['field'];
        $columns[] = "$aliasRef.DESKRIPSI AS " . $item['field'] . "_DESKRIPSI";
        $columns[] = "COALESCE($aliasRef.SCORING, 0) AS " . $item['field'] . "_SKOR";
    }
}

function ambilPenilaianLangsung($db, $kunjungan, $jenis, array $items, $judulForm, &$err) {
    $alias = $jenis === 'barthel_modifikasi' ? 'bm' : 'b';
    $tabel = $jenis === 'barthel_modifikasi'
        ? 'medicalrecord.penilaian_barthel_index_modifikasi'
        : 'medicalrecord.penilaian_barthel_index';
    $kolomTanggal = $jenis === 'barthel_modifikasi' ? "$alias.TANGGAL_PENILAIAN" : "$alias.TANGGAL";
    $kolomCatatan = $jenis === 'barthel_modifikasi'
        ? "COALESCE(CONCAT('Skor sebelum sakit: ', $alias.SKOR_SEBELUM_SAKIT), '') AS CATATAN"
        : "CASE WHEN COALESCE($alias.SEBELUM_SAKIT, 0) <> 0 THEN 'Penilaian sebelum sakit: Ya' ELSE '' END AS CATATAN";

    $joins = [];
    $columns = [
        "$alias.ID",
        "$alias.KUNJUNGAN",
        "p.NORM",
        "ps.NAMA AS NAMALENGKAP",
        "ps.TEMPAT_LAHIR",
        "ps.TANGGAL_LAHIR",
        "CASE ps.JENIS_KELAMIN WHEN 1 THEN 'Laki-laki' WHEN 2 THEN 'Perempuan' ELSE '-' END AS JENISKELAMIN",
        "kjgn.MASUK AS TGLMASUK",
        "NULL AS TGLKELUAR",
        "$kolomTanggal AS TANGGAL_PENILAIAN",
        "$alias.DIBUAT_TANGGAL AS TGL_TTE",
        "pg.NAMA AS DPJP",
        "usr.NIP AS PETUGAS_NIP",
        "$kolomCatatan",
    ];
    bangunSelectReferensi($alias, $items, $joins, $columns);

    $sql = "
        SELECT
            " . implode(",\n            ", $columns) . "
        FROM $tabel $alias
        INNER JOIN pendaftaran.kunjungan kjgn ON kjgn.NOMOR = $alias.KUNJUNGAN
        INNER JOIN pendaftaran.pendaftaran p ON p.NOMOR = kjgn.NOPEN
        INNER JOIN master.pasien ps ON ps.NORM = p.NORM
        LEFT JOIN aplikasi.pengguna usr ON usr.ID = $alias.OLEH
        LEFT JOIN master.pegawai pg ON pg.NIP = usr.NIP
        " . implode("\n        ", $joins) . "
        WHERE $alias.KUNJUNGAN = ?
          AND COALESCE($alias.STATUS, 1) <> 0
        ORDER BY COALESCE($kolomTanggal, $alias.DIBUAT_TANGGAL) DESC, $alias.ID DESC
    ";

    $stmt = $db->prepare($sql);
    if (!$stmt) {
        $err = 'Query data Barthel gagal disiapkan: ' . $db->error;
        return [];
    }
    $stmt->bind_param('s', $kunjungan);
    if (!$stmt->execute()) {
        $err = 'Query data Barthel gagal dijalankan: ' . $stmt->error;
        $stmt->close();
        return [];
    }

    $rows = [];
    $res = $stmt->get_result();
    while ($res && ($row = $res->fetch_assoc())) {
        $ttl = bentukTtl($row['TEMPAT_LAHIR'] ?? '', $row['TANGGAL_LAHIR'] ?? '');
        $umur = hitungUmurSingkat($row['TANGGAL_LAHIR'] ?? null, $row['TANGGAL_PENILAIAN'] ?? null);

        $itemsCetak = [];
        $totalSkor = 0;
        $adaSkor = false;
        foreach ($items as $item) {
            $skor = $row[$item['field'] . '_SKOR'] ?? '';
            $skorCetak = ($skor === null || $skor === '') ? '' : (string) $skor;
            if (is_numeric($skorCetak)) {
                $totalSkor += (float) $skorCetak;
                $adaSkor = true;
            }
            $itemsCetak[] = [
                'label' => $item['label'],
                'skor' => $skorCetak,
                'deskripsi' => $row[$item['field'] . '_DESKRIPSI'] ?? '',
            ];
        }

        $rows[] = [
            'JENIS_FORM' => $jenis,
            'JUDUL_FORM' => $judulForm,
            'KUNJUNGAN' => $row['KUNJUNGAN'],
            'NORM' => $row['NORM'],
            'NAMALENGKAP' => $row['NAMALENGKAP'],
            'TTL' => $ttl,
            'UMUR' => $umur,
            'JENISKELAMIN' => $row['JENISKELAMIN'],
            'TGLMASUK' => tgl($row['TGLMASUK']),
            'TGLKELUAR' => nilai($row, 'TGLKELUAR'),
            'TANGGAL_PENILAIAN' => tgl($row['TANGGAL_PENILAIAN'], true),
            'KATEGORI' => $jenis === 'barthel_modifikasi' ? 'Barthel Modifikasi' : 'Barthel Index',
            'TOTAL_SKOR' => $adaSkor ? rtrim(rtrim(number_format($totalSkor, 2, '.', ''), '0'), '.') : null,
            'TINGKAT_KETERGANTUNGAN' => $jenis === 'barthel' ? tingkatDariSkor($totalSkor, $GLOBALS['kategoriSkor']) : tingkatDariSkor($totalSkor, $GLOBALS['kategoriSkor']),
            'DPJP' => nilai($row, 'DPJP'),
            'TGL_TTE' => tgl($row['TGL_TTE'], true),
            'QR_DOKTER' => nilai($row, 'PETUGAS_NIP', ''),
            'CATATAN' => nilai($row, 'CATATAN', ''),
            'ITEMS' => $itemsCetak,
        ];
    }
    $stmt->close();
    return $rows;
}

function dataContoh() {
    $standar = [
        'JENIS_FORM' => 'barthel',
        'JUDUL_FORM' => 'FORMULIR PENILAIAN BARTHEL INDEX (PASIEN JIWA)',
        'KUNJUNGAN' => 'DEMO-1',
        'NORM' => '000000',
        'NAMALENGKAP' => 'PASIEN CONTOH',
        'TTL' => 'Makassar, 01-01-1990',
        'UMUR' => '36 th',
        'JENISKELAMIN' => 'Laki-laki',
        'TGLMASUK' => date('d-m-Y'),
        'TGLKELUAR' => '-',
        'TANGGAL_PENILAIAN' => date('d-m-Y H:i'),
        'KATEGORI' => 'Barthel Index',
        'TOTAL_SKOR' => 75,
        'TINGKAT_KETERGANTUNGAN' => 'Ketergantungan sedang',
        'DPJP' => 'dr. Contoh, Sp.KJ',
        'TGL_TTE' => date('d-m-Y H:i'),
        'QR_DOKTER' => '123456789',
        'CATATAN' => '',
        'ITEMS' => [
            ['label' => 'Makan (Feeding)', 'skor' => 10, 'deskripsi' => 'Mandiri'],
            ['label' => 'Mandi (Bathing)', 'skor' => 5, 'deskripsi' => 'Mandiri'],
            ['label' => 'Perawatan diri (Grooming)', 'skor' => 5, 'deskripsi' => 'Mandiri'],
            ['label' => 'Berpakaian (Dressing)', 'skor' => 5, 'deskripsi' => 'Sebagian dibantu'],
            ['label' => 'Buang air besar (Bowel)', 'skor' => 10, 'deskripsi' => 'Terkendali teratur'],
            ['label' => 'Buang air kecil (Bladder)', 'skor' => 10, 'deskripsi' => 'Mandiri'],
            ['label' => 'Penggunaan toilet', 'skor' => 5, 'deskripsi' => 'Perlu bantuan sebagian'],
            ['label' => 'Transfer (kursi ke tempat tidur)', 'skor' => 10, 'deskripsi' => 'Bantuan kecil (1 orang)'],
            ['label' => 'Mobilitas (berjalan di permukaan datar)', 'skor' => 10, 'deskripsi' => 'Berjalan dengan bantuan 1 orang'],
            ['label' => 'Naik turun tangga', 'skor' => 5, 'deskripsi' => 'Membutuhkan bantuan'],
        ],
    ];
    $modif = [
        'JENIS_FORM' => 'barthel_modifikasi',
        'JUDUL_FORM' => 'FORMULIR PENILAIAN BARTHEL INDEX MODIFIKASI (PASIEN JIWA)',
        'KUNJUNGAN' => 'DEMO-2',
        'NORM' => '000000',
        'NAMALENGKAP' => 'PASIEN CONTOH',
        'TTL' => 'Makassar, 01-01-1990',
        'UMUR' => '36 th',
        'JENISKELAMIN' => 'Laki-laki',
        'TGLMASUK' => date('d-m-Y'),
        'TGLKELUAR' => '-',
        'TANGGAL_PENILAIAN' => date('d-m-Y H:i'),
        'KATEGORI' => 'Barthel Modifikasi',
        'TOTAL_SKOR' => 80,
        'TINGKAT_KETERGANTUNGAN' => 'Ketergantungan sedang',
        'DPJP' => 'dr. Contoh, Sp.KJ',
        'TGL_TTE' => date('d-m-Y H:i'),
        'QR_DOKTER' => '123456789',
        'CATATAN' => 'Skor sebelum sakit: 95',
        'ITEMS' => [
            ['label' => 'Kesadaran', 'skor' => 10, 'deskripsi' => 'Baik'],
            ['label' => 'Observasi TTV', 'skor' => 10, 'deskripsi' => 'Mandiri'],
            ['label' => 'Pernapasan', 'skor' => 10, 'deskripsi' => 'Baik'],
            ['label' => 'Kebersihan diri dan berpakaian', 'skor' => 10, 'deskripsi' => 'Mandiri'],
            ['label' => 'Makan dan minum', 'skor' => 10, 'deskripsi' => 'Mandiri'],
            ['label' => 'Pengobatan', 'skor' => 10, 'deskripsi' => 'Mandiri'],
            ['label' => 'Mobilisasi', 'skor' => 10, 'deskripsi' => 'Mandiri'],
            ['label' => 'Eliminasi', 'skor' => 10, 'deskripsi' => 'Mandiri'],
        ],
    ];
    return [$standar, $modif];
}

$norm = isset($_GET['norm']) ? trim($_GET['norm']) : '';
$dari = isset($_GET['dari']) ? trim($_GET['dari']) : '';
$sampai = isset($_GET['sampai']) ? trim($_GET['sampai']) : '';
$kategoriCari = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';
$demo = isset($_GET['demo']);

$dokumen = [];
$errorMsg = '';
$infoMsg = '';

if ($demo) {
    $dokumen = dataContoh();
} elseif ($norm !== '') {
    $db = dbBuka($errorMsg);
    if ($db) {
        $sqlKunjungan = "
            SELECT kjgn.NOMOR AS KUNJUNGAN
            FROM pendaftaran.kunjungan kjgn
            INNER JOIN pendaftaran.pendaftaran p ON p.NOMOR = kjgn.NOPEN
            WHERE p.NORM = ?
        ";
        $types = 's';
        $params = [$norm];
        if ($dari !== '') {
            $sqlKunjungan .= " AND DATE(kjgn.MASUK) >= ? ";
            $types .= 's';
            $params[] = $dari;
        }
        if ($sampai !== '') {
            $sqlKunjungan .= " AND DATE(kjgn.MASUK) <= ? ";
            $types .= 's';
            $params[] = $sampai;
        }
        $sqlKunjungan .= " ORDER BY kjgn.MASUK DESC LIMIT " . (int) $BATAS_KUNJUNGAN;

        $daftarKunjungan = [];
        $stmt = $db->prepare($sqlKunjungan);
        if (!$stmt) {
            $errorMsg = 'Query daftar kunjungan gagal: ' . $db->error;
        } else {
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($res && ($row = $res->fetch_assoc())) $daftarKunjungan[] = $row['KUNJUNGAN'];
            $stmt->close();
        }

        if ($errorMsg === '') {
            foreach ($daftarKunjungan as $kunjungan) {
                $dokStandarSp = [];
                $rowsSp = jalankanSp($db, $SP_BARTHEL, $kunjungan, $kategoriCari, $errorMsg);
                if ($errorMsg !== '') break;

                foreach ($rowsSp as $rowSp) {
                    $dok = normalisasiDokumenSp($rowSp, $kunjungan, $kategoriSkor);
                    if ($dok) $dokStandarSp[] = $dok;
                }
                foreach ($dokStandarSp as $dok) $dokumen[] = $dok;

                if (empty($dokStandarSp)) {
                    $langsung = ambilPenilaianLangsung($db, $kunjungan, 'barthel', $itemBarthel, 'FORMULIR PENILAIAN BARTHEL INDEX (PASIEN JIWA)', $errorMsg);
                    if ($errorMsg !== '') break;
                    foreach ($langsung as $dok) $dokumen[] = $dok;
                }

                $langsungModif = ambilPenilaianLangsung($db, $kunjungan, 'barthel_modifikasi', $itemBarthelModifikasi, 'FORMULIR PENILAIAN BARTHEL INDEX MODIFIKASI (PASIEN JIWA)', $errorMsg);
                if ($errorMsg !== '') break;
                foreach ($langsungModif as $dok) $dokumen[] = $dok;
            }
        }

        $db->close();

        if ($errorMsg === '') {
            if (empty($daftarKunjungan)) {
                $infoMsg = 'Tidak ada kunjungan untuk No. RM ini pada rentang tanggal yang dipilih.';
            } elseif (empty($dokumen)) {
                $infoMsg = 'Ditemukan ' . count($daftarKunjungan) . ' kunjungan, tetapi belum ada data Barthel Index yang bisa dicetak.';
            }
        }
    }
}

usort($dokumen, function ($a, $b) {
    $ta = strtotime((string) ($a['TANGGAL_PENILAIAN'] ?? '')) ?: 0;
    $tb = strtotime((string) ($b['TANGGAL_PENILAIAN'] ?? '')) ?: 0;
    return $tb <=> $ta;
});

$totalDok = count($dokumen);
$teksInterpretasi = [];
foreach ($kategoriSkor as $k) {
    $teksInterpretasi[] = ($k[0] === $k[1] ? $k[0] : $k[0] . '-' . $k[1]) . ' = ' . $k[2];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cetak Barthel Index</title>
<style>
    * { box-sizing: border-box; }
    body { font-family: Arial, Helvetica, sans-serif; margin: 0; padding: 20px; background: #f2f4f6; color: #222; }
    .no-print { max-width: 1000px; margin: 0 auto 20px auto; }
    .card { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
    h1 { font-size: 20px; margin: 0 0 16px 0; color: #0d6e6e; }
    form { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; }
    .field { display: flex; flex-direction: column; gap: 4px; }
    label { font-size: 12px; font-weight: bold; color: #555; }
    input[type=text], input[type=date] { padding: 8px 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px; }
    button { padding: 9px 18px; background: #0d6e6e; color: #fff; border: none; border-radius: 5px; font-size: 14px; cursor: pointer; }
    button:hover { background: #0a5555; }
    button.secondary { background: #6c757d; }
    button.secondary:hover { background: #565e64; }
    a.btn-link { display: inline-block; padding: 9px 18px; background: #fff; color: #0d6e6e; border: 1px solid #0d6e6e; border-radius: 5px; font-size: 14px; text-decoration: none; }
    a.btn-link:hover { background: #eef6f6; }
    .error { color: #b00020; background: #fdecea; border: 1px solid #f5c6cb; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; }
    .info { color: #7a5b00; background: #fff3cd; border: 1px solid #ffe69c; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 13px; }
    .hint { font-size: 12px; color: #777; margin-top: 12px; }

    .halaman { max-width: 1000px; margin: 0 auto 20px auto; background: #fff; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); padding: 24px 28px; }
    .aksi-item { text-align: right; margin-bottom: 10px; }
    .aksi-item button { padding: 6px 14px; font-size: 13px; }

    .kop { display: flex; align-items: center; gap: 16px; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 12px; }
    .kop .logo { width: 70px; height: 70px; object-fit: contain; flex-shrink: 0; }
    .kop .spacer { width: 70px; flex-shrink: 0; }
    .kop .teks { text-align: center; flex: 1; }
    .kop .teks .nama { font-size: 17px; font-weight: bold; }
    .kop .teks .sub { font-size: 11px; margin-top: 3px; }
    .judul { text-align: center; font-weight: bold; font-size: 14px; margin: 6px 0 12px 0; }
    .sub-judul { font-size: 13px; font-weight: bold; margin: 12px 0 5px 0; }

    .kotak { border: 1px solid #000; padding: 8px 10px; font-size: 12px; }
    .data-pasien { display: grid; grid-template-columns: 1fr 1fr; gap: 5px 20px; }
    .data-pasien .row { display: flex; gap: 6px; }
    .data-pasien .lb { font-weight: bold; min-width: 82px; }

    table.nilai { width: 100%; border-collapse: collapse; font-size: 12px; border: 1px solid #000; }
    table.nilai th, table.nilai td { border: 1px solid #555; padding: 5px 7px; height: 26px; vertical-align: top; }
    table.nilai th { text-align: center; }
    table.nilai td.c { text-align: center; }
    table.nilai td.no { text-align: center; font-weight: bold; }

    .total { display: grid; grid-template-columns: 1fr auto; gap: 4px 10px; align-items: center; }
    .total .lbl { font-weight: bold; font-size: 12px; }
    .total .angka { font-weight: bold; font-size: 18px; text-align: right; }
    .total .teks-tingkat { font-weight: bold; font-size: 13px; text-align: right; }
    .interpretasi { font-size: 10px; margin: 6px 0 0 0; }
    .catatan { font-size: 11px; margin-top: 6px; color: #444; }

    .ttd { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 20px; font-size: 12px; margin-top: 12px; break-inside: avoid; page-break-inside: avoid; }
    .ttd .row { display: flex; gap: 6px; margin-bottom: 8px; }
    .ttd .lb { font-weight: bold; min-width: 90px; }
    .ttd .kanan { text-align: center; }
    .ttd .kanan .lb { display: block; min-width: 0; margin-bottom: 4px; }
    .ttd .qr { width: 80px; height: 80px; display: block; margin: 0 auto; }
    .ttd .belum { height: 60px; display: flex; align-items: center; justify-content: center; color: #aaa; font-size: 11px; font-style: italic; border: 1px dashed #bbb; width: 120px; margin: 0 auto; }

    @page { size: A4; margin: 10mm; }
    @media print {
        body { background: #fff; padding: 0; }
        .no-print, .aksi-item { display: none !important; }
        .halaman { max-width: none; margin: 0; box-shadow: none; border-radius: 0; padding: 0; }
        .halaman + .halaman { page-break-before: always; break-before: page; }
        body.print-single .halaman { display: none; }
        body.print-single .halaman.print-target { display: block; page-break-before: auto; break-before: auto; }
    }
</style>
</head>
<body>

<div class="no-print">
    <?php echo navbarHtml(); ?>
    <div class="card">
        <h1>Cetak Barthel Index Pasien Jiwa</h1>
        <form method="get">
            <div class="field">
                <label>No. RM (NORM)</label>
                <input type="text" name="norm" value="<?php echo h($norm); ?>" placeholder="Contoh: 28123" required>
            </div>
            <div class="field">
                <label>Dari Tanggal</label>
                <input type="date" name="dari" value="<?php echo h($dari); ?>">
            </div>
            <div class="field">
                <label>Sampai Tanggal</label>
                <input type="date" name="sampai" value="<?php echo h($sampai); ?>">
            </div>
            <div class="field">
                <label>Kategori (opsional)</label>
                <input type="text" name="kategori" value="<?php echo h($kategoriCari); ?>" style="width:130px">
            </div>
            <div class="field"><button type="submit">Cari</button></div>
            <?php if ($totalDok > 0): ?>
            <div class="field"><button type="button" class="secondary" onclick="window.print()">Cetak Semua</button></div>
            <?php endif; ?>
        </form>
        <?php if ($totalDok > 0): ?>
            <div class="hint">Ditemukan <?php echo $totalDok; ?> penilaian<?php echo $demo ? ' (data contoh)' : ''; ?> dan setiap penilaian dicetak dalam halaman terpisah.</div>
        <?php else: ?>
            <div class="hint"><a href="?demo=1">Lihat contoh tampilan cetak</a></div>
        <?php endif; ?>
    </div>

    <?php if ($errorMsg): ?>
        <div class="error"><?php echo h($errorMsg); ?></div>
    <?php elseif ($infoMsg): ?>
        <div class="info"><?php echo h($infoMsg); ?></div>
    <?php endif; ?>
</div>

<?php foreach ($dokumen as $row):
    $skorTotal = $row['TOTAL_SKOR'];
    $tingkat = !empty($row['TINGKAT_KETERGANTUNGAN']) ? $row['TINGKAT_KETERGANTUNGAN'] : tingkatDariSkor($skorTotal, $kategoriSkor);
    $qr = buatQrBase64($row['QR_DOKTER'] ?? '');
?>
<div class="halaman">
    <div class="aksi-item">
        <button type="button" class="secondary" onclick="cetakSatu(this)">Cetak Halaman Ini</button>
    </div>

    <div class="kop">
        <img src="9119.jpg" alt="Logo" class="logo">
        <div class="teks">
            <div class="nama">RSUD SAYANG RAKYAT</div>
            <div class="sub">DINAS KESEHATAN PEMERINTAH PROVINSI SULAWESI SELATAN</div>
            <div class="sub">JL. PAHLAWAN NO. 1000 KEL. BULUROKENG KEC. BIRINGKANAYA MAKASSAR SULAWESI SELATAN</div>
            <div class="sub">Telp. (0411) 3629911 &nbsp; Email rssayangrakyat@sulselprov.go.id &nbsp; Web www.rsudsayangrakyat.id</div>
        </div>
        <div class="spacer"></div>
    </div>

    <div class="judul"><?php echo h($row['JUDUL_FORM']); ?></div>

    <div class="sub-judul">Data Pasien</div>
    <div class="kotak data-pasien">
        <div>
            <div class="row"><span class="lb">Nama Pasien</span><span><?php echo h(nilai($row, 'NAMALENGKAP')); ?></span></div>
            <div class="row"><span class="lb">TTL / Umur</span><span><?php echo h(nilai($row, 'TTL', '') . ' / ' . nilai($row, 'UMUR', '')); ?></span></div>
            <div class="row"><span class="lb">Tgl Masuk</span><span><?php echo h(nilai($row, 'TGLMASUK')); ?></span></div>
            <div class="row"><span class="lb">Kategori</span><span><b><?php echo h(nilai($row, 'KATEGORI')); ?></b></span></div>
        </div>
        <div>
            <div class="row"><span class="lb">No. RM</span><span><?php echo h(nilai($row, 'NORM', $norm)); ?></span></div>
            <div class="row"><span class="lb">JK</span><span><?php echo h(nilai($row, 'JENISKELAMIN')); ?></span></div>
            <div class="row"><span class="lb">Tgl Keluar</span><span><?php echo h(nilai($row, 'TGLKELUAR')); ?></span></div>
            <div class="row"><span class="lb">Tgl Nilai</span><span><?php echo h(nilai($row, 'TANGGAL_PENILAIAN')); ?></span></div>
        </div>
    </div>

    <div class="sub-judul">Penilaian</div>
    <table class="nilai">
        <thead>
            <tr>
                <th style="width:40px">No</th>
                <th style="width:36%">Aktivitas</th>
                <th style="width:60px">Skor</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($row['ITEMS'] as $idx => $item): ?>
            <tr>
                <td class="no"><?php echo $idx + 1; ?></td>
                <td><?php echo h($item['label']); ?></td>
                <td class="c"><?php echo h($item['skor']); ?></td>
                <td><?php echo h($item['deskripsi']); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="kotak total" style="margin-top:12px">
        <div class="lbl">TOTAL SKOR</div>
        <div class="angka"><?php echo h($skorTotal === null || $skorTotal === '' ? '-' : $skorTotal); ?></div>
        <div class="lbl">TINGKAT KETERGANTUNGAN</div>
        <div class="teks-tingkat"><?php echo h($tingkat); ?></div>
    </div>
    <div class="interpretasi"><b>Interpretasi:</b> <?php echo h(implode('; ', $teksInterpretasi)); ?></div>
    <?php if (!empty($row['CATATAN'])): ?>
        <div class="catatan"><b>Catatan:</b> <?php echo h($row['CATATAN']); ?></div>
    <?php endif; ?>

    <div class="kotak ttd" style="margin-top:12px">
        <div>
            <div class="row"><span class="lb">Petugas / DPJP</span><span><?php echo h(nilai($row, 'DPJP')); ?></span></div>
            <div class="row"><span class="lb">Tanggal TTE</span><span><?php echo h(nilai($row, 'TGL_TTE')); ?></span></div>
        </div>
        <div class="kanan">
            <span class="lb">TTE Petugas</span>
            <?php if ($qr): ?>
                <img src="<?php echo $qr; ?>" class="qr" alt="QR Verifikasi">
            <?php else: ?>
                <div class="belum">tanda tangan</div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script>
function cetakSatu(btn) {
    var halaman = btn.closest('.halaman');
    document.body.classList.add('print-single');
    halaman.classList.add('print-target');
    var bersihkan = function () {
        document.body.classList.remove('print-single');
        halaman.classList.remove('print-target');
        window.removeEventListener('afterprint', bersihkan);
    };
    window.addEventListener('afterprint', bersihkan);
    window.print();
}
</script>

</body>
</html>
