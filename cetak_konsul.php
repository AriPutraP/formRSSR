<?php
/**
 * Halaman Cetak Hasil Konsul
 * Cari berdasarkan No. RM (NORM), filter rentang tanggal, lalu cetak.
 * Setiap konsul dicetak di halaman sendiri, lengkap dengan kop surat
 * dan identitas pasien di tiap halaman.
 */

require_once __DIR__ . '/auth.php';
wajibLogin();

// ================== KONFIGURASI DATABASE ==================
// Kredensial dibaca otomatis dari config aplikasi utama (tidak ditulis di file ini).
$CONFIG_PATH = '/var/www/html/production/webapps/webservice/config/autoload/local.php';
$DB_NAME = 'pendaftaran';

$DB_HOST = '';
$DB_USER = '';
$DB_PASS = '';
$DB_PORT = 3306;
$configError = '';

function kumpulkanKredensial($node, &$hasil) {
    if (!is_array($node)) return;
    if (isset($node['username']) && array_key_exists('password', $node)) {
        $hasil[] = $node;
    }
    foreach ($node as $v) {
        kumpulkanKredensial($v, $hasil);
    }
}

try {
    if (!is_readable($CONFIG_PATH)) {
        throw new Exception('File config tidak bisa dibaca oleh PHP: ' . $CONFIG_PATH);
    }
    $cfg = include $CONFIG_PATH;
    if (!is_array($cfg)) {
        throw new Exception('Isi file config tidak berupa array.');
    }
    $kandidat = [];
    kumpulkanKredensial($cfg, $kandidat);
    if (empty($kandidat)) {
        throw new Exception('Kredensial database tidak ditemukan di file config (struktur berbeda).');
    }
    // Utamakan koneksi yang database-nya sama dengan $DB_NAME, kalau tidak ada pakai yang pertama
    $dipilih = $kandidat[0];
    foreach ($kandidat as $k) {
        if (isset($k['database']) && $k['database'] === $DB_NAME) {
            $dipilih = $k;
            break;
        }
    }
    $DB_HOST = isset($dipilih['hostname']) ? $dipilih['hostname'] : (isset($dipilih['host']) ? $dipilih['host'] : 'localhost');
    $DB_USER = $dipilih['username'];
    $DB_PASS = $dipilih['password'];
    if (!empty($dipilih['port'])) $DB_PORT = (int)$dipilih['port'];
} catch (Throwable $e) {
    $configError = 'Gagal membaca konfigurasi database: ' . $e->getMessage();
}
unset($cfg, $kandidat, $dipilih);
// ============================================================

// ================== LIBRARY QR CODE ==================
$QRCODE_LIB_PATH = '/var/www/html/production/webapps/application/RegOnline/report/phpqrcode/phpqrcode.php';
$qrAvailable = false;
if (file_exists($QRCODE_LIB_PATH)) {
    require_once $QRCODE_LIB_PATH;
    $qrAvailable = class_exists('QRcode');
}

function buatQrBase64($text) {
    global $qrAvailable;
    if (!$qrAvailable) return '';
    ob_start();
    QRcode::png($text, null, QR_ECLEVEL_H, 4, 1);
    $imgData = ob_get_clean();
    return 'data:image/png;base64,' . base64_encode($imgData);
}
// ============================================================

$norm = isset($_GET['norm']) ? trim($_GET['norm']) : '';
$dari = isset($_GET['dari']) ? trim($_GET['dari']) : '';
$sampai = isset($_GET['sampai']) ? trim($_GET['sampai']) : '';

$rows = [];
$errorMsg = '';
$namaPasienHeader = '';

if ($norm !== '' && $configError !== '') {
    $errorMsg = $configError;
} elseif ($norm !== '') {
    $mysqli = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

    if ($mysqli->connect_errno) {
        $errorMsg = 'Koneksi database gagal: ' . $mysqli->connect_error;
    } else {
        $sql = "
            SELECT
                p.NORM,
                ps.NAMA AS NAMA_PASIEN,
                k.NOMOR AS NOMOR_KONSUL,
                k.TANGGAL AS TANGGAL_KONSUL,
                pgA.NAMA AS DOKTER_ASAL,
                dA.NIP AS NIP_DOKTER_ASAL,
                pgT.NAMA AS DOKTER_TUJUAN,
                r.DESKRIPSI AS RUANGAN_TUJUAN,
                k.ALASAN,
                k.PERMINTAAN_TINDAKAN,
                k.STATUS_RENCANA_OPERASI,
                jk.TANGGAL AS TANGGAL_JAWABAN,
                jk.JAWABAN,
                jk.ANJURAN,
                jk.STATUS_LAYAK_OPERASI,
                jk.STATUS_RAWAT_BERSAMA,
                pgJ.NAMA AS DOKTER_MENJAWAB,
                dJ.NIP AS NIP_DOKTER_MENJAWAB
            FROM pendaftaran.konsul k
            INNER JOIN pendaftaran.kunjungan kjgn ON kjgn.NOMOR = k.KUNJUNGAN
            INNER JOIN pendaftaran.pendaftaran p ON p.NOMOR = kjgn.NOPEN
            INNER JOIN master.pasien ps ON ps.NORM = p.NORM
            LEFT JOIN master.dokter dA ON dA.ID = k.DOKTER_ASAL
            LEFT JOIN master.pegawai pgA ON pgA.NIP = dA.NIP
            LEFT JOIN master.dokter dT ON dT.ID = k.DOKTER_TUJUAN
            LEFT JOIN master.pegawai pgT ON pgT.NIP = dT.NIP
            LEFT JOIN master.ruangan r ON r.ID = k.TUJUAN
            LEFT JOIN pendaftaran.jawaban_konsul jk ON jk.KONSUL_NOMOR = k.NOMOR
            LEFT JOIN master.dokter dJ ON dJ.ID = jk.DOKTER
            LEFT JOIN master.pegawai pgJ ON pgJ.NIP = dJ.NIP
            WHERE p.NORM = ?
        ";

        $types = 's';
        $params = [$norm];

        if ($dari !== '') {
            $sql .= " AND DATE(k.TANGGAL) >= ? ";
            $types .= 's';
            $params[] = $dari;
        }
        if ($sampai !== '') {
            $sql .= " AND DATE(k.TANGGAL) <= ? ";
            $types .= 's';
            $params[] = $sampai;
        }

        $sql .= " ORDER BY k.TANGGAL DESC ";

        $stmt = $mysqli->prepare($sql);
        if ($stmt) {
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
                if ($namaPasienHeader === '') {
                    $namaPasienHeader = $row['NAMA_PASIEN'];
                }
            }
            $stmt->close();
        } else {
            $errorMsg = 'Query error: ' . $mysqli->error;
        }
        $mysqli->close();
    }
}

function h($v) {
    return htmlspecialchars($v === null ? '' : $v, ENT_QUOTES, 'UTF-8');
}

/**
 * Ubah isi dari editor rich text (HTML) menjadi teks biasa
 * dengan baris baru yang rapi.
 */
function bersihHtml($v) {
    if ($v === null || $v === '') return '';

    // Kalau tag tersimpan dalam bentuk ter-encode (&lt;div&gt;), decode dulu
    if (preg_match('/&lt;\s*\/?\s*(div|br|p|span|b|i|u|li|ul|ol)\b/i', $v)) {
        $v = html_entity_decode($v, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    // <br> dan penutup blok menjadi baris baru
    $v = preg_replace('#<\s*br\s*/?\s*>#i', "\n", $v);
    $v = preg_replace('#</\s*(div|p|li|tr|h[1-6])\s*>#i', "\n", $v);

    // Buang semua tag sisa
    $v = strip_tags($v);

    // Decode entitas (&nbsp; &amp; dll.), dua kali untuk kasus double-encoded
    $v = html_entity_decode($v, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $v = html_entity_decode($v, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    // Non-breaking space -> spasi biasa
    $v = str_replace("\xC2\xA0", ' ', $v);

    // Rapikan spasi & baris kosong berlebihan
    $v = str_replace("\r", '', $v);
    $v = preg_replace("/[ \t]+\n/", "\n", $v);
    $v = preg_replace("/\n{3,}/", "\n\n", $v);

    return trim($v);
}

// Versi aman untuk ditampilkan (sudah di-escape)
function hb($v) {
    return htmlspecialchars(bersihHtml($v), ENT_QUOTES, 'UTF-8');
}

function tgl($v) {
    if (!$v) return '-';
    $t = strtotime($v);
    return $t ? date('d-m-Y H:i', $t) : $v;
}

$periodeDari = $dari !== '' ? date('d-m-Y', strtotime($dari)) : 'Semua';
$periodeSampai = $sampai !== '' ? date('d-m-Y', strtotime($sampai)) : 'Semua';
$totalKonsul = count($rows);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Hasil Konsul</title>
<style>
    * { box-sizing: border-box; }
    body {
        font-family: Arial, Helvetica, sans-serif;
        margin: 0;
        padding: 20px;
        background: #f2f4f6;
        color: #222;
    }
    .no-print {
        max-width: 1000px;
        margin: 0 auto 20px auto;
    }
    .card {
        background: #fff;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    h1 {
        font-size: 20px;
        margin: 0 0 16px 0;
        color: #0d6e6e;
    }
    form {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: flex-end;
    }
    .field {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    label {
        font-size: 12px;
        font-weight: bold;
        color: #555;
    }
    input[type=text], input[type=date] {
        padding: 8px 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
    }
    button {
        padding: 9px 18px;
        background: #0d6e6e;
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        cursor: pointer;
    }
    button:hover { background: #0a5555; }
    button.secondary { background: #6c757d; }
    button.secondary:hover { background: #565e64; }
    a.btn-link {
        display: inline-block;
        padding: 9px 18px;
        background: #fff;
        color: #0d6e6e;
        border: 1px solid #0d6e6e;
        border-radius: 5px;
        font-size: 14px;
        text-decoration: none;
    }
    a.btn-link:hover { background: #eef6f6; }
    .error {
        color: #b00020;
        background: #fdecea;
        border: 1px solid #f5c6cb;
        padding: 10px 14px;
        border-radius: 6px;
        margin-bottom: 16px;
    }
    .empty {
        color: #777;
        padding: 20px;
        text-align: center;
    }
    .info-hasil {
        font-size: 13px;
        color: #555;
        margin-top: 12px;
    }

    /* ===== Satu halaman per konsul ===== */
    .halaman {
        max-width: 1000px;
        margin: 0 auto 20px auto;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        padding: 24px 28px;
    }
    .print-header {
        display: flex;
        align-items: center;
        gap: 16px;
        border-bottom: 3px double #000;
        padding-bottom: 10px;
        margin-bottom: 16px;
    }
    .print-header .logo {
        width: 85px;
        height: 85px;
        object-fit: contain;
        flex-shrink: 0;
    }
    .print-header .logo-spacer {
        width: 85px;
        flex-shrink: 0;
    }
    .print-header .teks-kop {
        text-align: center;
        flex: 1;
    }
    .print-header .teks-kop h2 {
        margin: 0;
        font-size: 18px;
        font-weight: bold;
        letter-spacing: 0.5px;
    }
    .print-header .teks-kop .dinas {
        font-size: 13px;
        font-weight: bold;
        margin-top: 1px;
    }
    .print-header .teks-kop .alamat {
        font-size: 11px;
        margin-top: 4px;
    }
    .print-header .teks-kop .kontak {
        font-size: 10px;
        margin-top: 1px;
    }
    .doc-title {
        text-align: center;
        font-weight: bold;
        font-size: 14px;
        text-decoration: underline;
        margin: 10px 0 16px 0;
    }
    .patient-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4px 20px;
        margin-bottom: 18px;
        font-size: 13px;
        border: 1px solid #999;
        border-radius: 6px;
        padding: 12px 16px;
    }
    .patient-info .row {
        display: flex;
        gap: 6px;
    }
    .patient-info .lbl {
        font-weight: bold;
        min-width: 70px;
        display: inline-block;
    }
    .patient-info .sep { margin-right: 2px; }

    .konsul-item {
        border: 1px solid #ddd;
        border-radius: 6px;
        overflow: hidden;
    }
    .konsul-item .head {
        background: #eef6f6;
        padding: 8px 14px;
        font-weight: bold;
        font-size: 13px;
        color: #0d6e6e;
        border-bottom: 1px solid #ddd;
        display: flex;
        justify-content: space-between;
    }
    .konsul-item .body {
        padding: 12px 14px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px 20px;
        font-size: 13px;
    }
    .konsul-item .body .full { grid-column: 1 / span 2; }
    .konsul-item .lbl {
        font-weight: bold;
        color: #555;
        display: block;
        margin-bottom: 2px;
    }
    .konsul-item .val { white-space: pre-wrap; }
    .section-jawaban {
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px dashed #ccc;
    }
    .ttd-area {
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px dashed #ccc;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px 30px;
        break-inside: avoid;
        page-break-inside: avoid;
    }
    .ttd-box {
        text-align: center;
        font-size: 13px;
    }
    .ttd-box .ttd-label {
        font-weight: bold;
        color: #555;
        margin-bottom: 4px;
    }
    .ttd-box .ttd-space {
        height: 70px;
        border: 1px dashed #bbb;
        border-radius: 4px;
        margin: 6px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #aaa;
        font-size: 11px;
        font-style: italic;
    }
    .ttd-box .ttd-qr {
        width: 70px;
        height: 70px;
        margin: 6px auto;
        display: block;
    }
    .ttd-box .ttd-nama {
        font-weight: bold;
        border-top: 1px solid #333;
        padding-top: 4px;
        margin-top: 2px;
        display: inline-block;
        min-width: 180px;
    }
    .ttd-box .ttd-nip {
        font-size: 11px;
        color: #666;
    }
    .badge {
        display: inline-block;
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 10px;
        background: #ffe9a8;
        color: #7a5b00;
    }
    .badge.answered {
        background: #d4edda;
        color: #155724;
    }
    .nomor-halaman {
        text-align: right;
        font-size: 10px;
        color: #777;
        margin-top: 10px;
    }

    .aksi-item {
        text-align: right;
        margin-bottom: 10px;
    }
    .aksi-item button {
        padding: 6px 14px;
        font-size: 13px;
    }

    @page { size: A4; margin: 12mm; }

    @media print {
        body { background: #fff; padding: 0; }
        .no-print, .aksi-item { display: none !important; }
        /* Mode cetak satu konsul saja */
        body.print-single .halaman { display: none; }
        body.print-single .halaman.print-target {
            display: block;
            page-break-before: auto;
            break-before: auto;
        }
        .halaman {
            max-width: none;
            margin: 0;
            box-shadow: none;
            border-radius: 0;
            padding: 0;
        }
        /* Tiap konsul (kop + identitas + isi) mulai di halaman baru */
        .halaman + .halaman {
            page-break-before: always;
            break-before: page;
        }
        .konsul-item { border: 1px solid #999; }
    }
</style>
</head>
<body>

<div class="no-print">
    <?php echo navbarHtml(); ?>
    <div class="card">
        <h1>Cetak Hasil Konsul Pasien</h1>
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
                <button type="submit">Cari</button>
            </div>
            <?php if (!empty($rows)): ?>
            <div class="field">
                <button type="button" class="secondary" onclick="window.print()">Cetak</button>
            </div>
            <?php endif; ?>
            <div class="field">
                <a class="btn-link" href="cetak_barthel.php<?php echo $norm !== '' ? '?' . http_build_query(array_filter(['norm' => $norm, 'dari' => $dari, 'sampai' => $sampai], 'strlen')) : ''; ?>">Cetak Barthel Index</a>
            </div>
        </form>
        <?php if (!empty($rows)): ?>
            <div class="info-hasil">Ditemukan <?php echo $totalKonsul; ?> konsul &mdash; akan dicetak <?php echo $totalKonsul; ?> halaman (1 konsul per halaman).</div>
        <?php endif; ?>
    </div>

    <?php if ($errorMsg): ?>
        <div class="error"><?php echo h($errorMsg); ?></div>
    <?php elseif ($norm !== '' && empty($rows)): ?>
        <div class="card empty">Tidak ada data konsul ditemukan untuk No. RM ini pada rentang tanggal yang dipilih.</div>
    <?php endif; ?>
</div>

<?php foreach ($rows as $i => $row): ?>
    <?php $sudahDijawab = !empty($row['TANGGAL_JAWABAN']); ?>
    <div class="halaman">

        <div class="aksi-item">
            <button type="button" class="secondary" onclick="cetakSatu(this)">Cetak Konsul Ini</button>
        </div>

        <!-- KOP SURAT (diulang di tiap halaman) -->
        <div class="print-header">
            <img src="9119.jpg" alt="Logo" class="logo">
            <div class="teks-kop">
                <h2>RSUD SAYANG RAKYAT</h2>
                <div class="dinas">DINAS KESEHATAN</div>
                <div class="dinas">PEMERINTAH PROVINSI SULAWESI SELATAN</div>
                <div class="alamat">JL. PAHLAWAN NO. 1000 KEL. BULUROKENG KEC. BIRINGKANAYA MAKASSAR SULAWESI SELATAN</div>
                <div class="kontak">Telp. (0411) 3629911 | Web : www.rsudsayangrakyat.id | Email : rssayangrakyat@sulselprov.go.id</div>
            </div>
            <div class="logo-spacer"></div>
        </div>
        <div class="doc-title">HASIL KONSUL PASIEN</div>

        <!-- IDENTITAS PASIEN (diulang di tiap halaman) -->
        <div class="patient-info">
            <div class="col">
                <div class="row"><span class="lbl">No. RM</span><span class="sep">:</span> <?php echo h($norm); ?></div>
                <div class="row"><span class="lbl">Nama</span><span class="sep">:</span> <?php echo h($namaPasienHeader); ?></div>
            </div>
            <div class="col">
                <div class="row"><span class="lbl">Periode</span><span class="sep">:</span>
                    <?php echo h($periodeDari); ?> s/d <?php echo h($periodeSampai); ?>
                </div>
                <div class="row"><span class="lbl">Dicetak</span><span class="sep">:</span> <?php echo date('d-m-Y H:i'); ?></div>
            </div>
        </div>

        <!-- ISI KONSUL -->
        <div class="konsul-item">
            <div class="head">
                <span>Konsul No. <?php echo h($row['NOMOR_KONSUL']); ?> &mdash; <?php echo tgl($row['TANGGAL_KONSUL']); ?></span>
                <span class="badge <?php echo $sudahDijawab ? 'answered' : ''; ?>">
                    <?php echo $sudahDijawab ? 'Sudah Dijawab' : 'Belum Dijawab'; ?>
                </span>
            </div>
            <div class="body">
                <div>
                    <span class="lbl">Dokter Perujuk (Asal)</span>
                    <span class="val"><?php echo h($row['DOKTER_ASAL'] ?: '-'); ?></span>
                </div>
                <div>
                    <span class="lbl">Dokter / Ruangan Tujuan</span>
                    <span class="val"><?php echo h($row['DOKTER_TUJUAN'] ?: $row['RUANGAN_TUJUAN'] ?: '-'); ?></span>
                </div>
                <div class="full">
                    <span class="lbl">Alasan Konsul</span>
                    <span class="val"><?php echo hb($row['ALASAN']) ?: '-'; ?></span>
                </div>
                <div class="full">
                    <span class="lbl">Konsul yang Diminta / Permintaan Tindakan</span>
                    <span class="val"><?php echo hb($row['PERMINTAAN_TINDAKAN']) ?: '-'; ?></span>
                </div>

                <?php if ($sudahDijawab): ?>
                <div class="full section-jawaban">
                    <span class="lbl">Jawaban Konsul (<?php echo tgl($row['TANGGAL_JAWABAN']); ?>) oleh <?php echo h($row['DOKTER_MENJAWAB'] ?: '-'); ?></span>
                    <span class="val"><?php echo hb($row['JAWABAN']) ?: '-'; ?></span>
                </div>
                <div class="full">
                    <span class="lbl">Anjuran</span>
                    <span class="val"><?php echo hb($row['ANJURAN']) ?: '-'; ?></span>
                </div>
                <?php endif; ?>

                <div class="full ttd-area">
                    <div class="ttd-box">
                        <div class="ttd-label">Dokter Perujuk</div>
                        <?php
                            $qrAsal = buatQrBase64('KONSUL:'.$row['NOMOR_KONSUL'].'|RM:'.$norm.'|DOKTER:'.$row['NIP_DOKTER_ASAL'].'|TGL:'.$row['TANGGAL_KONSUL']);
                        ?>
                        <?php if ($qrAsal): ?>
                            <img src="<?php echo $qrAsal; ?>" class="ttd-qr" alt="QR Verifikasi">
                        <?php else: ?>
                            <div class="ttd-space">tanda tangan</div>
                        <?php endif; ?>
                        <div class="ttd-nama"><?php echo h($row['DOKTER_ASAL'] ?: '-'); ?></div>
                        <div class="ttd-nip">NIP. <?php echo h($row['NIP_DOKTER_ASAL'] ?: '-'); ?></div>
                    </div>
                    <div class="ttd-box">
                        <div class="ttd-label">Dokter yang Menjawab</div>
                        <?php if ($sudahDijawab):
                            $qrJawab = buatQrBase64('KONSUL:'.$row['NOMOR_KONSUL'].'|RM:'.$norm.'|DOKTER:'.$row['NIP_DOKTER_MENJAWAB'].'|TGL:'.$row['TANGGAL_JAWABAN']);
                        ?>
                            <?php if ($qrJawab): ?>
                                <img src="<?php echo $qrJawab; ?>" class="ttd-qr" alt="QR Verifikasi">
                            <?php else: ?>
                                <div class="ttd-space">tanda tangan</div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="ttd-space">belum dijawab</div>
                        <?php endif; ?>
                        <div class="ttd-nama"><?php echo h($row['DOKTER_MENJAWAB'] ?: $row['DOKTER_TUJUAN'] ?: '-'); ?></div>
                        <div class="ttd-nip">NIP. <?php echo h($row['NIP_DOKTER_MENJAWAB'] ?: '-'); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="nomor-halaman">Konsul <?php echo ($i + 1); ?> dari <?php echo $totalKonsul; ?></div>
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