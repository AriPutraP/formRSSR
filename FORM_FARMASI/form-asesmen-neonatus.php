<?php
$submittedData = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $submittedData = $_POST;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Asesmen Tambahan Neonatus (MR.3.6/NEONATUS)</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800 antialiased min-h-screen py-6 px-3 sm:px-6 lg:flex">
  <?php include __DIR__ . '/sidebar-pagination.php'; ?>

  <div class="max-w-5xl mx-auto">
    <!-- Header Instansi -->
    <div class="bg-white rounded-t-2xl shadow-sm border border-slate-200 p-5 sm:p-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-200 pb-4">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-teal-700">
            UPT RSUD Sayang Rakyat • Prov. Sulawesi Selatan
          </p>
          <h1 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">
            ASESMEN TAMBAHAN NEONATUS
          </h1>
          <p class="text-sm text-slate-500">Diisi oleh perawat / bidan</p>
        </div>
        <div class="text-left sm:text-right bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5">
          <span class="block text-xs text-slate-500">Kode Formulir</span>
          <span class="font-mono font-bold text-sm text-slate-800">MR.3.6/NEONATUS</span>
        </div>
      </div>

      <!-- Navigasi Cepat 6 Section (Bisa langsung loncat ke section mana saja) -->
      <div class="mt-4">
        <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
          <span>Navigasi Cepat Section (Klik untuk pindah langsung):</span>
          <span id="progressText" class="font-semibold text-teal-700">Section 1 dari 6</span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2" id="sectionStepper">
          <button type="button" data-step="0" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">1. Identitas</span>
            <span class="opacity-80">Data & Sumber</span>
          </button>
          <button type="button" data-step="1" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">2. Kehamilan</span>
            <span class="opacity-80">Antenatal & Riwayat</span>
          </button>
          <button type="button" data-step="2" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">3. Persalinan</span>
            <span class="opacity-80">Proses & Lahir</span>
          </button>
          <button type="button" data-step="3" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">4. Khusus & Umum</span>
            <span class="opacity-80">Lahir & TTV</span>
          </button>
          <button type="button" data-step="4" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">5. Fisik I</span>
            <span class="opacity-80">Kepala s.d. Dada</span>
          </button>
          <button type="button" data-step="5" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">6. Fisik II & Akhir</span>
            <span class="opacity-80">Abdomen s.d. TTD</span>
          </button>
        </div>
      </div>
    </div>

    <?php if ($submittedData !== null): ?>
      <!-- Hasil Submit PHP -->
      <div class="bg-emerald-50 border border-emerald-300 text-emerald-950 rounded-2xl p-5 my-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
          <h2 class="text-lg font-bold text-emerald-800">Data Asesmen Berhasil Dikirim ke Server (PHP POST)</h2>
          <a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" class="text-xs font-semibold bg-emerald-700 text-white px-3 py-1.5 rounded-lg hover:bg-emerald-800">
            Isi Form Baru
          </a>
        </div>
        <div class="max-h-80 overflow-auto bg-white rounded-xl border border-emerald-200 p-4 text-xs">
          <pre class="whitespace-pre-wrap break-words"><?= htmlspecialchars(print_r($submittedData, true)) ?></pre>
        </div>
      </div>
    <?php endif; ?>

    <!-- Alert Validasi -->
    <div id="validationAlert" class="hidden mt-4 bg-rose-50 border border-rose-300 text-rose-800 rounded-xl px-4 py-3 text-sm font-medium"></div>

    <!-- Form Utama -->
    <form id="neonatusForm" method="POST" action="" novalidate class="bg-white rounded-b-2xl shadow-sm border border-t-0 border-slate-200 p-5 sm:p-7 space-y-6">

      <!-- ========================================================= -->
      <!-- SECTION 1: IDENTITAS PASIEN & SUMBER DATA                 -->
      <!-- ========================================================= -->
      <section class="form-section space-y-5" data-section="0">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 1: Identitas Neonatus & Sumber Data</h2>
          <p class="text-xs text-slate-500 mt-0.5">Semua kolom wajib diisi lengkap.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Tanggal Asesmen <span class="text-rose-600">*</span></label>
            <input type="date" name="tanggal_asesmen" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500" />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Jam Masuk (WITA) <span class="text-rose-600">*</span></label>
            <input type="time" name="jam_masuk_wita" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500" />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Jam Mulai Asesmen (WITA) <span class="text-rose-600">*</span></label>
            <input type="time" name="jam_mulai_wita" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">No. RM <span class="text-rose-600">*</span></label>
            <input type="text" name="no_rm" placeholder="Contoh: 00-12-34" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Nama <span class="text-rose-600">*</span></label>
            <input type="text" name="nama_bayi" placeholder="By. Ny. ..." required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Tanggal Lahir <span class="text-rose-600">*</span></label>
            <input type="date" name="tanggal_lahir" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>

          <div>
            <label class="block text-sm font-medium mb-1">
              Jenis Kelamin (L/P) <span class="text-rose-600">*</span>
            </label>

            <div class="flex gap-3 pt-1.5" data-required-group="Jenis Kelamin">
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input
                  type="radio"
                  name="jenis_kelamin"
                  value="L"
                  class="single-choice rounded border-slate-300 text-teal-600"
                  required />
                <span>Laki-laki (L)</span>
              </label>

              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input
                  type="radio"
                  name="jenis_kelamin"
                  value="P"
                  class="single-choice rounded border-slate-300 text-teal-600" />
                <span>Perempuan (P)</span>
              </label>
            </div>
          </div>

        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Nama Ayah <span class="text-rose-600">*</span></label>
            <input type="text" name="nama_ayah" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Nama Ibu <span class="text-rose-600">*</span></label>
            <input type="text" name="nama_ibu" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Alamat <span class="text-rose-600">*</span></label>
          <textarea name="alamat" rows="2" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm"></textarea>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <label class="block text-sm font-semibold">Sumber Data <span class="text-rose-600">*</span></label>
          <div class="flex flex-wrap gap-6" data-required-group="Sumber Data">
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
              <input type="checkbox" name="sumber_data[]" value="Auto Anamnesa" class="rounded border-slate-300 text-teal-600" />
              <span>Auto Anamnesa</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
              <input type="checkbox" name="sumber_data[]" value="Allo Anamnesa" class="rounded border-slate-300 text-teal-600" />
              <span>Allo Anamnesa</span>
            </label>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
            <div>
              <label class="block text-sm font-medium mb-1">Nama Pemberi Informasi <span class="text-rose-600">*</span></label>
              <input type="text" name="sumber_nama" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm bg-white" />
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">Hubungan dengan Bayi <span class="text-rose-600">*</span></label>
              <input type="text" name="sumber_hubungan" placeholder="Contoh: Ibu kandung / Ayah / Nenek" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm bg-white" />
            </div>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 2: DATA SUBYEKTIF - RIWAYAT KEHAMILAN SEKARANG    -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="1">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 2: Data Subyektif — Riwayat Kehamilan Sekarang</h2>
          <p class="text-xs text-slate-500 mt-0.5">Anamnesa pada ibu/keluarga.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">HPHT (Persalinan Antenatal) <span class="text-rose-600">*</span></label>
            <input type="text" name="hpht" placeholder="Contoh: 12/03/2026 atau Tidak ingat" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>
        </div>

        <div class="space-y-3">
          <p class="text-sm font-semibold">Keluhan Kehamilan <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1">Trimester I <span class="text-rose-600">*</span></label>
              <input type="text" name="keluhan_tm1" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Trimester II <span class="text-rose-600">*</span></label>
              <input type="text" name="keluhan_tm2" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Trimester III <span class="text-rose-600">*</span></label>
              <input type="text" name="keluhan_tm3" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
            </div>
          </div>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
          <p class="text-sm font-semibold mb-2">Imunisasi TT <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-5" data-required-group="Imunisasi TT">
            <?php foreach (['TT1', 'TT2', 'TT3', 'TT4', 'TT5'] as $tt): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="imunisasi[]" value="<?= $tt ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $tt ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-semibold">b. Riwayat Penyakit dalam Kehamilan <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" data-required-group="Riwayat Penyakit dalam Kehamilan">
            <?php foreach (['Kardiovaskuler', 'DM', 'Asma', 'PMS', 'TBC', 'Malaria', 'HIV/AIDS'] as $penyakit): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="riwayat_penyakit[]" value="<?= $penyakit ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $penyakit ?></span>
              </label>
            <?php endforeach; ?>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
              <input type="checkbox" name="riwayat_penyakit[]" value="Lain-lain" data-lain-target="lain_riwayat_penyakit" class="lain-trigger rounded border-slate-300 text-teal-600" />
              <span>Lain-lain</span>
            </label>
          </div>
          <div id="wrap_lain_riwayat_penyakit" class="hidden pt-2">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Riwayat Penyakit Lain-lain <span class="text-rose-600">*</span></label>
            <input type="text" id="lain_riwayat_penyakit" name="lain_riwayat_penyakit" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-2 text-sm" placeholder="Tuliskan detail penyakit..." />
          </div>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-semibold">c. Riwayat Komplikasi Kehamilan <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-2 sm:grid-cols-3 gap-3" data-required-group="Riwayat Komplikasi Kehamilan">
            <?php foreach (['Perdarahan', 'Pre Eklampsia', 'Eklampsia', 'Anemia', 'Infeksi'] as $komp): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="riwayat_komplikasi[]" value="<?= $komp ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $komp ?></span>
              </label>
            <?php endforeach; ?>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
              <input type="checkbox" name="riwayat_komplikasi[]" value="Lain-lain" data-lain-target="lain_riwayat_komplikasi" class="lain-trigger rounded border-slate-300 text-teal-600" />
              <span>Lain-lain</span>
            </label>
          </div>
          <div id="wrap_lain_riwayat_komplikasi" class="hidden pt-2">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Komplikasi Kehamilan Lain-lain <span class="text-rose-600">*</span></label>
            <input type="text" id="lain_riwayat_komplikasi" name="lain_riwayat_komplikasi" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-2 text-sm" placeholder="Tuliskan detail komplikasi..." />
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 3: DATA SUBYEKTIF - RIWAYAT PERSALINAN SEKARANG   -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="2">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 3: Data Subyektif — Riwayat Persalinan Sekarang</h2>
          <p class="text-xs text-slate-500 mt-0.5">Detail proses persalinan dan keadaan bayi saat lahir.</p>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-semibold">a. Jenis Persalinan <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3" data-required-group="Jenis Persalinan">
            <?php foreach (['Spontan/Normal', 'Sectio Caesaria (SC)', 'Forcep', 'Anjuran/Drips', 'Vacum Ekstraksi (VE)'] as $jp): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="jenis_persalinan[]" value="<?= $jp ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $jp ?></span>
              </label>
            <?php endforeach; ?>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
              <input type="checkbox" name="jenis_persalinan[]" value="Lain-lain" data-lain-target="lain_jenis_persalinan" class="lain-trigger rounded border-slate-300 text-teal-600" />
              <span>Lain-lain</span>
            </label>
          </div>
          <div id="wrap_lain_jenis_persalinan" class="hidden pt-2">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Jenis Persalinan Lain-lain <span class="text-rose-600">*</span></label>
            <input type="text" id="lain_jenis_persalinan" name="lain_jenis_persalinan" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-2 text-sm" placeholder="Tuliskan jenis persalinan..." />
          </div>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
          <p class="text-sm font-semibold mb-2">b. Ditolong Oleh <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-5" data-required-group="Ditolong Oleh">
            <?php foreach (['dr. Obgyn', 'dr. Umum', 'Bidan', 'DT', 'DTT'] as $penolong): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="ditolong_oleh[]" value="<?= $penolong ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $penolong ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-semibold">c. Lama Persalinan <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-3 rounded-lg border border-slate-200">
              <span class="block text-xs font-bold mb-2">Kala I</span>
              <div class="flex items-center gap-2">
                <input type="number" min="0" name="kala1_jam" required placeholder="Jam" class="w-full rounded border-slate-300 border px-2.5 py-1.5 text-sm" />
                <span class="text-xs">jam</span>
                <input type="number" min="0" max="59" name="kala1_menit" required placeholder="Mnt" class="w-full rounded border-slate-300 border px-2.5 py-1.5 text-sm" />
                <span class="text-xs">menit</span>
              </div>
            </div>
            <div class="bg-white p-3 rounded-lg border border-slate-200">
              <span class="block text-xs font-bold mb-2">Kala II</span>
              <div class="flex items-center gap-2">
                <input type="number" min="0" name="kala2_jam" required placeholder="Jam" class="w-full rounded border-slate-300 border px-2.5 py-1.5 text-sm" />
                <span class="text-xs">jam</span>
                <input type="number" min="0" max="59" name="kala2_menit" required placeholder="Mnt" class="w-full rounded border-slate-300 border px-2.5 py-1.5 text-sm" />
                <span class="text-xs">menit</span>
              </div>
            </div>
            <div class="bg-white p-3 rounded-lg border border-slate-200">
              <span class="block text-xs font-bold mb-2">Kala III</span>
              <div class="flex items-center gap-2">
                <input type="number" min="0" name="kala3_jam" required placeholder="Jam" class="w-full rounded border-slate-300 border px-2.5 py-1.5 text-sm" />
                <span class="text-xs">jam</span>
                <input type="number" min="0" max="59" name="kala3_menit" required placeholder="Mnt" class="w-full rounded border-slate-300 border px-2.5 py-1.5 text-sm" />
                <span class="text-xs">menit</span>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
          <p class="text-sm font-semibold mb-2">d. Riwayat Keadaan Bayi Saat Lahir <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5" data-required-group="Riwayat Keadaan Bayi Saat Lahir">
            <?php
            $keadaanLahir = [
              'Menangis kuat',
              'Bernafas spontan',
              'Bergerak aktif',
              'Warna kulit merah muda',
              'Tidak menangis kuat',
              'Tidak bernafas spontan',
              'Lemas',
              'Warna kulit kebiruan',
              'Tidak menangis',
              'Bernafas megap-megap',
              'Kejang',
              'Warna kulit pucat'
            ];
            foreach ($keadaanLahir as $kl):
            ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="riwayat_keadaan_lahir[]" value="<?= $kl ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $kl ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">e. Jumlah Air Ketuban (cc) <span class="text-rose-600">*</span></label>
            <input type="text" name="jumlah_air_ketuban" placeholder="Contoh: 500 cc" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Warna Air Ketuban <span class="text-rose-600">*</span></label>
            <input type="text" name="warna_air_ketuban" placeholder="Contoh: Jernih / Keruh / Hijau" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">f. Komplikasi Persalinan <span class="text-rose-600">*</span></label>
            <input type="text" name="komplikasi_persalinan" placeholder="Contoh: Tidak ada / Ketuban pecah dini" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 4: DATA OBYEKTIF - PEMERIKSAAN KHUSUS & UMUM      -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="3">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 4: Data Obyektif — Pemeriksaan Khusus & Umum</h2>
          <p class="text-xs text-slate-500 mt-0.5">Observasi langsung kondisi bayi dan tanda vital.</p>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
          <p class="text-sm font-semibold mb-2">1. Pemeriksaan Khusus — Keadaan Bayi Saat Lahir <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5" data-required-group="Pemeriksaan Khusus Keadaan Bayi">
            <?php foreach ($keadaanLahir as $kl): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="pemeriksaan_khusus_lahir[]" value="<?= $kl ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $kl ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-semibold">2. Pemeriksaan Umum <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1">Suhu Badan (°C) <span class="text-rose-600">*</span></label>
              <input type="text" name="suhu_badan" placeholder="Contoh: 36.7 °C" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Frekuensi Jantung (x/menit) <span class="text-rose-600">*</span></label>
              <input type="text" name="frekuensi_jantung" placeholder="Contoh: 138 x/menit" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Frekuensi Pernafasan (x/menit) <span class="text-rose-600">*</span></label>
              <input type="text" name="frekuensi_pernafasan" placeholder="Contoh: 44 x/menit" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Tangisan <span class="text-rose-600">*</span></label>
              <input type="text" name="tangisan" placeholder="Contoh: Kuat / Merintih" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 5: PEMERIKSAAN SISTEMATIS (KEPALA s.d. DADA)       -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="4">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 5: Pemeriksaan Sistematis (Kepala s.d. Dada)</h2>
          <p class="text-xs text-slate-500 mt-0.5">Pilih minimal satu opsi pada setiap pemeriksaan.</p>
        </div>

        <!-- a. Kepala -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">a. Kepala <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-3 rounded-lg border border-slate-200">
              <span class="block text-xs font-semibold mb-2">Sutura</span>
              <div class="flex flex-col gap-1.5" data-required-group="Kepala - Sutura">
                <?php foreach (['Teraba', 'Molase'] as $v): ?>
                  <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="kepala_sutura[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                    <span><?= $v ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="bg-white p-3 rounded-lg border border-slate-200">
              <span class="block text-xs font-semibold mb-2">Ubun-ubun</span>
              <div class="flex flex-col gap-1.5" data-required-group="Kepala - Ubun-ubun">
                <?php foreach (['Datar', 'Cekung', 'Cembung'] as $v): ?>
                  <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="kepala_ubun[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                    <span><?= $v ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="bg-white p-3 rounded-lg border border-slate-200">
              <span class="block text-xs font-semibold mb-2">Pembengkakan</span>
              <div class="flex flex-col gap-1.5" data-required-group="Kepala - Pembengkakan">
                <?php foreach (['Caput suksedaneum', 'Cephal Haematom', 'Tidak ada pembengkakan'] as $v): ?>
                  <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="kepala_bengkak[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                    <span><?= $v ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- b. Mata -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
          <p class="text-sm font-bold mb-2">b. Mata <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5" data-required-group="Mata">
            <?php foreach (['Strabismus', 'Kebutaan', 'Sindrom Down', 'Tidak ada kelainan', 'Katarak', 'Infeksi', 'Trauma'] as $v): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="mata[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $v ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- c. Telinga -->
        <div>
          <label class="block text-sm font-bold mb-1">c. Telinga <span class="text-rose-600">*</span></label>
          <input type="text" name="telinga" placeholder="Contoh: Simetris, tidak ada kelainan / sekret" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
        </div>

        <!-- d. Hidung -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
          <p class="text-sm font-bold mb-2">d. Hidung <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-5" data-required-group="Hidung">
            <?php foreach (['Nafas cuping hidung', 'Bernafas melalui mulut', 'Tidak ada kelainan'] as $v): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="hidung[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $v ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- e. Mulut & Refleks Mengisap -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">e. Mulut <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5" data-required-group="Mulut">
            <?php foreach (['Labioscisiz', 'Labiopalatocisiz', 'Tidak ada kelainan', 'Pigmen gigi', 'Monilia albikans'] as $v): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="mulut[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $v ?></span>
              </label>
            <?php endforeach; ?>
          </div>
          <div class="pt-2">
            <p class="text-xs font-bold mb-2">Refleks Mengisap <span class="text-rose-600">*</span></p>
            <div class="flex flex-wrap gap-5" data-required-group="Refleks Mengisap">
              <?php foreach (['Kuat', 'Lemah', 'Tidak ada'] as $v): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="refleks_mengisap[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $v ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- f. Leher & g. Dada -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <p class="text-sm font-bold mb-2">f. Leher <span class="text-rose-600">*</span></p>
            <div class="flex flex-col gap-2" data-required-group="Leher">
              <?php foreach (['Pembengkakan/benjolan', 'Gerakan terbatas', 'Tidak ada kelainan'] as $v): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="leher[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $v ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <p class="text-sm font-bold mb-2">g. Dada <span class="text-rose-600">*</span></p>
            <div class="grid grid-cols-2 gap-2" data-required-group="Dada">
              <?php foreach (['Kelainan bentuk', 'Asimetris', 'Simetris', 'Tidak ada kelainan'] as $v): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="dada[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $v ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 6: ABDOMEN s.d. ELIMINASI, DIAGNOSA & TTD          -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="5">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 6: Abdomen s.d. Eliminasi, Diagnosa & Penatalaksanaan</h2>
          <p class="text-xs text-slate-500 mt-0.5">Bagian akhir pemeriksaan fisik, diagnosa, dan pengesahan.</p>
        </div>

        <!-- h. Abdomen & Tali Pusat -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">h. Abdomen / Perut <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5" data-required-group="Abdomen">
            <?php foreach (['Membuncit', 'Kembung', 'Tidak ada kelainan', 'Omfalokel', 'Benjolan/massa'] as $v): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="abdomen[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $v ?></span>
              </label>
            <?php endforeach; ?>
          </div>
          <div class="pt-2">
            <p class="text-xs font-bold mb-2">Tali Pusat <span class="text-rose-600">*</span></p>
            <div class="flex flex-wrap gap-4" data-required-group="Tali Pusat">
              <?php foreach (['Perdarahan', 'Penonjolan sekitar tali pusat', 'Tidak ada kelainan', 'Omfalokel'] as $v): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="tali_pusat[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $v ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- i. Ekstremitas Atas & Bawah -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
            <p class="text-sm font-bold">i. Ekstremitas Atas <span class="text-rose-600">*</span></p>
            <div class="grid grid-cols-2 gap-2" data-required-group="Ekstremitas Atas">
              <?php foreach (['Gerakan normal', 'Jari-jari lengkap', 'Simetris', 'Gerakan tidak normal', 'Jari-jari tidak lengkap', 'Asimetris'] as $v): ?>
                <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer">
                  <input type="checkbox" name="ekstremitas_atas[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $v ?></span>
                </label>
              <?php endforeach; ?>
              <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer">
                <input type="checkbox" name="ekstremitas_atas[]" value="Lain-lain" data-lain-target="lain_ekstremitas_atas" class="lain-trigger rounded border-slate-300 text-teal-600" />
                <span>Lain-lain</span>
              </label>
            </div>
            <div id="wrap_lain_ekstremitas_atas" class="hidden pt-1">
              <label class="block text-xs font-semibold text-teal-800 mb-1">Keterangan Ekstremitas Atas Lain-lain <span class="text-rose-600">*</span></label>
              <input type="text" id="lain_ekstremitas_atas" name="lain_ekstremitas_atas" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" placeholder="Tuliskan detail..." />
            </div>
          </div>

          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
            <p class="text-sm font-bold">Ekstremitas Bawah <span class="text-rose-600">*</span></p>
            <div class="grid grid-cols-2 gap-2" data-required-group="Ekstremitas Bawah">
              <?php foreach (['Gerakan normal', 'Jari-jari lengkap', 'Simetris', 'Gerakan tidak normal', 'Jari-jari tidak lengkap', 'Asimetris'] as $v): ?>
                <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer">
                  <input type="checkbox" name="ekstremitas_bawah[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $v ?></span>
                </label>
              <?php endforeach; ?>
              <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer">
                <input type="checkbox" name="ekstremitas_bawah[]" value="Lain-lain" data-lain-target="lain_ekstremitas_bawah" class="lain-trigger rounded border-slate-300 text-teal-600" />
                <span>Lain-lain</span>
              </label>
            </div>
            <div id="wrap_lain_ekstremitas_bawah" class="hidden pt-1">
              <label class="block text-xs font-semibold text-teal-800 mb-1">Keterangan Ekstremitas Bawah Lain-lain <span class="text-rose-600">*</span></label>
              <input type="text" id="lain_ekstremitas_bawah" name="lain_ekstremitas_bawah" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" placeholder="Tuliskan detail..." />
            </div>
          </div>
        </div>

        <!-- j. Genitalia -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <p class="text-sm font-bold">j. Genitalia <span class="text-rose-600">*</span></p>
            <!-- Pemilih Kategori Genitalia (CheckButton) -->
            <div class="flex items-center gap-5" data-required-group="Kategori Genitalia">
              <label class="inline-flex items-center gap-2 text-sm font-medium cursor-pointer">
                <input
                  type="checkbox"
                  name="kategori_genitalia[]"
                  value="Perempuan"
                  data-genitalia-target="panel_genitalia_perempuan"
                  class="genitalia-category-check rounded border-slate-300 text-teal-600" />
                <span>Perempuan</span>
              </label>
              <label class="inline-flex items-center gap-2 text-sm font-medium cursor-pointer">
                <input
                  type="checkbox"
                  name="kategori_genitalia[]"
                  value="Laki-laki"
                  data-genitalia-target="panel_genitalia_lakilaki"
                  class="genitalia-category-check rounded border-slate-300 text-teal-600" />
                <span>Laki-laki</span>
              </label>
            </div>
          </div>

          <!-- Panel Perempuan -->
          <div id="panel_genitalia_perempuan" class="genitalia-panel hidden bg-white p-4 rounded-lg border border-slate-200">
            <span class="block text-xs font-bold text-teal-800 mb-2">Pemeriksaan Genitalia — Perempuan <span class="text-rose-600">*</span></span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2" data-required-group="Genitalia Perempuan">
              <?php foreach (
                [
                  'Vagina berlubang',
                  'Labia mayora menutupi labia minora',
                  'Uretra berlubang',
                  'Vagina tidak berlubang',
                  'Labia mayora tidak menutupi labia minora',
                  'Uretra tidak berlubang'
                ] as $v
              ): ?>
                <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer">
                  <input type="checkbox" name="genitalia_perempuan[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $v ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Panel Laki-laki -->
          <div id="panel_genitalia_lakilaki" class="genitalia-panel hidden bg-white p-4 rounded-lg border border-slate-200 space-y-3">
            <span class="block text-xs font-bold text-teal-800">Pemeriksaan Genitalia — Laki-laki <span class="text-rose-600">*</span></span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2" data-required-group="Genitalia Laki-laki">
              <?php foreach (
                [
                  '2 testis dalam skrotum',
                  'Testis belum masuk ke dalam skrotum',
                  'Penis berlubang',
                  'Penis tidak berlubang',
                  'Tidak ada kelainan'
                ] as $v
              ): ?>
                <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer">
                  <input type="checkbox" name="genitalia_lakilaki[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $v ?></span>
                </label>
              <?php endforeach; ?>
              <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer">
                <input
                  type="checkbox"
                  name="genitalia_lakilaki[]"
                  value="Kelainan lain"
                  data-lain-target="lain_genitalia_lakilaki"
                  class="lain-trigger rounded border-slate-300 text-teal-600" />
                <span>Kelainan lain</span>
              </label>
            </div>

            <div id="wrap_lain_genitalia_lakilaki" class="hidden pt-1">
              <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Kelainan Lain <span class="text-rose-600">*</span></label>
              <input
                type="text"
                id="lain_genitalia_lakilaki"
                name="lain_genitalia_lakilaki"
                class="w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm"
                placeholder="Tuliskan kelainan genitalia..." />
            </div>
          </div>
        </div>

        <!-- k. Punggung, l. Anus, m. Kulit -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <p class="text-sm font-bold mb-2">k. Punggung <span class="text-rose-600">*</span></p>
            <div class="flex flex-col gap-2" data-required-group="Punggung">
              <?php foreach (['Penonjolan', 'Tidak ada kelainan'] as $v): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="punggung[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $v ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <p class="text-sm font-bold mb-2">l. Anus <span class="text-rose-600">*</span></p>
            <div class="flex flex-col gap-2" data-required-group="Anus">
              <?php foreach (['Berlubang', 'Tidak berlubang'] as $v): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="anus[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $v ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <p class="text-sm font-bold mb-2">m. Kulit <span class="text-rose-600">*</span></p>
            <div class="grid grid-cols-2 gap-1.5" data-required-group="Kulit">
              <?php foreach (['Verniks', 'Warna merah muda', 'Warna kebiruan', 'Bercak-bercak hitam', 'Tidak ada verniks', 'Tanda lahir', 'Pembengkakan'] as $v): ?>
                <label class="inline-flex items-center gap-2 text-xs cursor-pointer">
                  <input type="checkbox" name="kulit[]" value="<?= $v ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $v ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- n. Antropometri -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">n. Antropometri <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            <div>
              <label class="block text-xs font-medium mb-1">Lingkar Kepala (cm) <span class="text-rose-600">*</span></label>
              <input type="number" name="lingkar_kepala" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Lingkar Dada (cm) <span class="text-rose-600">*</span></label>
              <input type="number" name="lingkar_dada" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Lingkar Lengan Atas (cm) <span class="text-rose-600">*</span></label>
              <input type="number" name="lingkar_lengan_atas" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Berat Badan (gram) <span class="text-rose-600">*</span></label>
              <input type="number" name="berat_badan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Panjang Badan (cm) <span class="text-rose-600">*</span></label>
              <input type="number" name="panjang_badan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>
        </div>

        <!-- o. Eliminasi -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-bold mb-1">o. Eliminasi — Miksi <span class="text-rose-600">*</span></label>
            <input type="text" name="eliminasi_miksi" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-sm font-bold mb-1">Eliminasi — Mekonium <span class="text-rose-600">*</span></label>
            <input type="text" name="eliminasi_mekonium" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>
        </div>

        <!-- Diagnosa & Penatalaksanaan -->
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-bold mb-1">DIAGNOSA KEPERAWATAN/KEBIDANAN — Diagnosa <span class="text-rose-600">*</span></label>
            <textarea name="diagnosa" rows="2" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm"></textarea>
          </div>
          <div>
            <label class="block text-sm font-bold mb-1">Masalah <span class="text-rose-600">*</span></label>
            <textarea name="masalah" rows="2" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm"></textarea>
          </div>
          <div>
            <label class="block text-sm font-bold mb-1">PENATALAKSANAAN <span class="text-rose-600">*</span></label>
            <textarea name="penatalaksanaan" rows="3" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm"></textarea>
          </div>
        </div>

        <!-- Waktu Selesai & Penanggung Jawab -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium mb-1">Mengetahui Tanggal <span class="text-rose-600">*</span></label>
              <input type="date" name="tanggal_mengetahui" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">Jam Selesai Asesmen (WITA) <span class="text-rose-600">*</span></label>
              <input type="time" name="jam_selesai_wita" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
            <!-- Kepala Ruangan / Ketua Tim -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 space-y-3">
              <div>
                <label class="block text-sm font-bold mb-1.5">Kepala Ruangan / Ketua Tim <span class="text-rose-600">*</span></label>
                <input type="text" name="nama_kepala_ruangan" placeholder="Nama Jelas" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
              </div>

              <div>
                <div class="flex items-center justify-between mb-1.5">
                  <span class="text-xs font-semibold text-slate-700">Tanda Tangan Digital <span class="text-rose-600">*</span></span>
                  <button type="button" data-clear-sig="sig_kepala_ruangan" class="clear-sig-btn text-xs font-medium text-rose-600 hover:text-rose-700 cursor-pointer">
                    Hapus TTD
                  </button>
                </div>
                <div class="border border-dashed border-slate-300 rounded-lg bg-slate-50 overflow-hidden">
                  <canvas id="canvas_kepala_ruangan" class="sig-canvas w-full h-36 block touch-none cursor-crosshair"></canvas>
                </div>
                <input type="hidden" id="sig_kepala_ruangan" name="ttd_kepala_ruangan" required />
                <p class="text-[11px] text-slate-400 mt-1">Goreskan tanda tangan menggunakan mouse atau jari/pen layar sentuh.</p>
              </div>
            </div>

            <!-- Perawat / Bidan Yang Melakukan Asesmen -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 space-y-3">
              <div>
                <label class="block text-sm font-bold mb-1.5">Perawat / Bidan Yang Melakukan Asesmen <span class="text-rose-600">*</span></label>
                <input type="text" name="nama_petugas_asesmen" placeholder="Nama Jelas" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
              </div>

              <div>
                <div class="flex items-center justify-between mb-1.5">
                  <span class="text-xs font-semibold text-slate-700">Tanda Tangan Digital <span class="text-rose-600">*</span></span>
                  <button type="button" data-clear-sig="sig_petugas_asesmen" class="clear-sig-btn text-xs font-medium text-rose-600 hover:text-rose-700 cursor-pointer">
                    Hapus TTD
                  </button>
                </div>
                <div class="border border-dashed border-slate-300 rounded-lg bg-slate-50 overflow-hidden">
                  <canvas id="canvas_petugas_asesmen" class="sig-canvas w-full h-36 block touch-none cursor-crosshair"></canvas>
                </div>
                <input type="hidden" id="sig_petugas_asesmen" name="ttd_petugas_asesmen" required />
                <p class="text-[11px] text-slate-400 mt-1">Goreskan tanda tangan menggunakan mouse atau jari/pen layar sentuh.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Tombol Navigasi Bawah -->
      <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-slate-200">
        <button type="button" id="prevBtn" class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer">
          &larr; Sebelumnya
        </button>

        <div class="flex items-center gap-3">
          <button type="button" id="nextBtn" class="px-5 py-2.5 rounded-xl bg-teal-700 text-white text-sm font-semibold hover:bg-teal-800 transition cursor-pointer">
            Selanjutnya &rarr;
          </button>
          <button type="button" id="openConfirmBtn" class="hidden px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition cursor-pointer">
            Simpan & Kirim Asesmen
          </button>
        </div>
      </div>
    </form>
  </div>

  <!-- Modal Konfirmasi Sebelum Submit -->
  <div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200 space-y-4">
      <h3 class="text-lg font-bold text-slate-900">Konfirmasi Pengiriman Asesmen</h3>
      <p class="text-sm text-slate-600 leading-relaxed">
        Pastikan seluruh data pada <strong>Section 1 s.d. Section 6</strong> sudah terisi dengan benar dan sesuai hasil asesmen neonatus. Lanjutkan mengirim data?
      </p>
      <div id="modalSummary" class="bg-slate-50 rounded-xl p-3 text-xs text-slate-700 border border-slate-200 space-y-1"></div>
      <div class="flex justify-end gap-2.5 pt-2">
        <button type="button" id="cancelSubmitBtn" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
          Batal
        </button>
        <button type="button" id="confirmSubmitBtn" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">
          Ya, Kirim Sekarang
        </button>
      </div>
    </div>
  </div>

  <!-- Memakai multi-section-form.js dan remaja-form.js yang sudah ada -->
  <script src="assets/js/multi-section-form.js"></script>
  <script src="assets/js/signature-pad.js"></script>
  <script>
    window.initSignaturePads([{
        canvasId: 'canvas_kepala_ruangan',
        hiddenInputId: 'sig_kepala_ruangan'
      },
      {
        canvasId: 'canvas_petugas_asesmen',
        hiddenInputId: 'sig_petugas_asesmen'
      }
    ]);
  </script>
  <script src="assets/js/neonatus-form.js"></script>
  <script src="assets/js/sidebar-pagination.js"></script>


</body>

</html>