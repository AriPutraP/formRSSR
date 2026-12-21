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
  <title>Asesmen Tambahan Pasien Penyakit Menular (MR.3.6/PENYMENULAR)</title>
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
            ASESMEN TAMBAHAN PASIEN PENYAKIT MENULAR
          </h1>
          <p class="text-sm text-slate-500">Diisi oleh perawat</p>
        </div>
        <div class="text-left sm:text-right bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5">
          <span class="block text-xs text-slate-500">Kode Formulir</span>
          <span class="font-mono font-bold text-sm text-slate-800">MR.3.6/PENYMENULAR</span>
        </div>
      </div>

      <!-- Navigasi Cepat 3 Section -->
      <div class="mt-4">
        <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
          <span>Navigasi Cepat Section (Klik untuk pindah langsung):</span>
          <span id="progressText" class="font-semibold text-teal-700">Section 1 dari 3</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2" id="sectionStepper">
          <button type="button" data-step="0" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">1. Identitas & Penyakit</span>
            <span class="opacity-80">Data, diagnosa & edukasi</span>
          </button>
          <button type="button" data-step="1" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">2. Isolasi & APD</span>
            <span class="opacity-80">Penularan, ruang & penyerta</span>
          </button>
          <button type="button" data-step="2" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">3. Analisa & TTD</span>
            <span class="opacity-80">Rencana, waktu & TTD</span>
          </button>
        </div>
      </div>
    </div>

    <?php if ($submittedData !== null): ?>
      <!-- Hasil Submit PHP -->
      <div class="bg-emerald-50 border border-emerald-300 text-emerald-950 rounded-2xl p-5 my-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
          <h2 class="text-lg font-bold text-emerald-800">Data Asesmen Penyakit Menular Berhasil Dikirim (PHP POST)</h2>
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
    <form id="penyakitMenularForm" method="POST" action="" novalidate class="bg-white rounded-b-2xl shadow-sm border border-t-0 border-slate-200 p-5 sm:p-7 space-y-6">

      <!-- ========================================================= -->
      <!-- SECTION 1: IDENTITAS, SUMBER DATA & INFORMASI PENYAKIT    -->
      <!-- ========================================================= -->
      <section class="form-section space-y-5" data-section="0">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 1: Identitas Pasien, Sumber Data & Riwayat Penyakit</h2>
          <p class="text-xs text-slate-500 mt-0.5">Nomor 1 s.d. 6 pada asesmen tambahan pasien penyakit menular.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Tanggal <span class="text-rose-600">*</span></label>
            <input type="date" name="tanggal" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500" />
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
            <input type="text" name="nama_pasien" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Tanggal Lahir <span class="text-rose-600">*</span></label>
            <input type="date" name="tanggal_lahir" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Jenis Kelamin (L/P) <span class="text-rose-600">*</span></label>
            <div class="flex gap-3 pt-1.5" data-required-group="Jenis Kelamin">
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="jenis_kelamin[]" value="L" class="rounded border-slate-300 text-teal-600" />
                <span>L</span>
              </label>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="jenis_kelamin[]" value="P" class="rounded border-slate-300 text-teal-600" />
                <span>P</span>
              </label>
            </div>
          </div>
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
              <label class="block text-sm font-medium mb-1">Nama <span class="text-rose-600">*</span></label>
              <input type="text" name="sumber_nama" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm bg-white" />
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">Hubungan <span class="text-rose-600">*</span></label>
              <input type="text" name="sumber_hubungan" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm bg-white" />
            </div>
          </div>
        </div>

        <!-- 1. Diagnosa -->
        <div>
          <label class="block text-sm font-bold mb-1">1. Diagnosa <span class="text-rose-600">*</span></label>
          <input type="text" name="diagnosa" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
        </div>

        <!-- 2. Ditegakkan -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">2. Ditegakkan <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-5" data-required-group="Status Ditegakkan">
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="ditegakkan[]" value="Baru" class="rounded border-slate-300 text-teal-600" />
              <span>Baru</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="ditegakkan[]" value="Lama" data-lain-target="ditegakkan_sejak" class="lain-trigger rounded border-slate-300 text-teal-600" />
              <span>Lama</span>
            </label>
          </div>
          <div id="wrap_ditegakkan_sejak" class="hidden pt-1">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Sejak <span class="text-rose-600">*</span></label>
            <input type="text" id="ditegakkan_sejak" name="ditegakkan_sejak" placeholder="Contoh: 6 bulan lalu / 2024" class="w-full sm:w-80 rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
          </div>
        </div>

        <!-- 3. Pasien mengetahui penyakit saat ini -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
          <p class="text-sm font-bold mb-2">3. Pasien Mengetahui Penyakit Saat Ini <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-5" data-required-group="Pengetahuan Pasien">
            <?php foreach (['Tahu', 'Tidak tahu'] as $tahu): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="mengetahui_penyakit[]" value="<?= $tahu ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $tahu ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- 4. Sumber informasi penyakit -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">4. Sumber Informasi Penyakit Diperoleh Dari <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-4" data-required-group="Sumber Informasi Penyakit">
            <?php foreach (['Dokter', 'Perawat', 'Keluarga'] as $sumber): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="sumber_info_penyakit[]" value="<?= $sumber ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $sumber ?></span>
              </label>
            <?php endforeach; ?>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="sumber_info_penyakit[]" value="Lain-lain" data-lain-target="lain_sumber_info" class="lain-trigger rounded border-slate-300 text-teal-600" />
              <span>Lain-lain</span>
            </label>
          </div>
          <div id="wrap_lain_sumber_info" class="hidden pt-1">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Sumber Informasi Lain-lain <span class="text-rose-600">*</span></label>
            <input type="text" id="lain_sumber_info" name="lain_sumber_info" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
          </div>
        </div>

        <!-- 5. Menerima informasi jangka waktu pengobatan -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">5. Menerima Informasi Jangka Waktu Pengobatan <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-5" data-required-group="Informasi Jangka Waktu Pengobatan">
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="info_jangka_pengobatan[]" value="Ya" data-lain-target="detail_pengobatan_wrap" class="penular-toggle rounded border-slate-300 text-teal-600" />
              <span>Ya</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="info_jangka_pengobatan[]" value="Tidak" class="rounded border-slate-300 text-teal-600" />
              <span>Tidak</span>
            </label>
          </div>
          <div id="detail_pengobatan_wrap" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
            <div>
              <label class="block text-xs font-semibold text-teal-800 mb-1">Selama <span class="text-rose-600">*</span></label>
              <input type="text" name="durasi_pengobatan" class="toggle-input w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" placeholder="Contoh: 6" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-teal-800 mb-1">Satuan Waktu <span class="text-rose-600">*</span></label>
              <div class="flex gap-4 pt-1.5" data-required-group="Satuan Pengobatan">
                <?php foreach (['minggu', 'bulan', 'tahun'] as $satuan): ?>
                  <label class="inline-flex items-center gap-1.5 text-sm cursor-pointer">
                    <input type="checkbox" name="satuan_pengobatan[]" value="<?= $satuan ?>" class="rounded border-slate-300 text-teal-600" />
                    <span><?= $satuan ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- 6. Melakukan pemeriksaan rutin -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">6. Melakukan Pemeriksaan Rutin <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-5" data-required-group="Pemeriksaan Rutin">
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="pemeriksaan_rutin[]" value="Ya" data-lain-target="lokasi_pemeriksaan_rutin" class="lain-trigger rounded border-slate-300 text-teal-600" />
              <span>Ya</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="pemeriksaan_rutin[]" value="Tidak" class="rounded border-slate-300 text-teal-600" />
              <span>Tidak</span>
            </label>
          </div>
          <div id="wrap_lokasi_pemeriksaan_rutin" class="hidden pt-1">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Di <span class="text-rose-600">*</span></label>
            <input type="text" id="lokasi_pemeriksaan_rutin" name="lokasi_pemeriksaan_rutin" placeholder="Contoh: Poli Paru / Puskesmas" class="w-full sm:w-80 rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 2: PENULARAN, ISOLASI, APD & PENYAKIT PENYERTA      -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="1">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 2: Cara Penularan, Ruang Isolasi, APD & Penyakit Penyerta</h2>
          <p class="text-xs text-slate-500 mt-0.5">Nomor 7 s.d. 10 pada asesmen tambahan pasien penyakit menular.</p>
        </div>

        <!-- 7. Cara penularan -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">7. Cara Penularan <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5" data-required-group="Cara Penularan">
            <?php foreach (['Airborne', 'Droplet', 'Kontak langsung', 'Cairan tubuh'] as $cp): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="cara_penularan[]" value="<?= $cp ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $cp ?></span>
              </label>
            <?php endforeach; ?>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200 sm:col-span-2">
              <input type="checkbox" name="cara_penularan[]" value="Lain-lain" data-lain-target="lain_cara_penularan" class="lain-trigger rounded border-slate-300 text-teal-600" />
              <span>Lain-lain</span>
            </label>
          </div>
          <div id="wrap_lain_cara_penularan" class="hidden pt-1">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Cara Penularan Lain-lain <span class="text-rose-600">*</span></label>
            <input type="text" id="lain_cara_penularan" name="lain_cara_penularan" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
          </div>
        </div>

        <!-- 8. Dirawat di ruang isolasi bertekanan negatif -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">8. Dirawat di Ruang Isolasi Bertekanan Negatif <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-5" data-required-group="Ruang Isolasi Tekanan Negatif">
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="isolasi_negatif[]" value="Ya" class="isolasi-ya rounded border-slate-300 text-teal-600" />
              <span>Ya</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="isolasi_negatif[]" value="Tidak" data-lain-target="dirawat_di_wrap" class="penular-toggle isolasi-tidak rounded border-slate-300 text-teal-600" />
              <span>Tidak</span>
            </label>
          </div>

          <div id="dirawat_di_wrap" class="hidden bg-white p-3.5 rounded-lg border border-slate-200 space-y-3">
            <p class="text-xs font-bold">Dirawat di <span class="text-rose-600">*</span></p>
            <div class="flex flex-wrap gap-4" data-required-group="Dirawat di">
              <?php foreach (['Kohorting', 'Ruang tersendiri'] as $rd): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="dirawat_di[]" value="<?= $rd ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $rd ?></span>
                </label>
              <?php endforeach; ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="dirawat_di[]" value="Lain-lain" data-lain-target="lain_dirawat_di" class="lain-trigger rounded border-slate-300 text-teal-600" />
                <span>Lain-lain</span>
              </label>
            </div>
            <div id="wrap_lain_dirawat_di" class="hidden pt-1">
              <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Ruang Perawatan Lain-lain <span class="text-rose-600">*</span></label>
              <input type="text" id="lain_dirawat_di" name="lain_dirawat_di" class="w-full rounded-lg border-teal-400 border px-3 py-1.5 text-sm" />
            </div>
          </div>
        </div>

        <!-- 9. Penggunaan alat pelindung diri -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">9. Penggunaan Alat Pelindung Diri (APD) <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-5" data-required-group="Penggunaan APD">
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="penggunaan_apd[]" value="Tidak" class="rounded border-slate-300 text-teal-600" />
              <span>Tidak</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="penggunaan_apd[]" value="Ya" data-lain-target="detail_apd_wrap" class="penular-toggle rounded border-slate-300 text-teal-600" />
              <span>Ya</span>
            </label>
          </div>

          <div id="detail_apd_wrap" class="hidden bg-white p-3.5 rounded-lg border border-slate-200 space-y-3">
            <p class="text-xs font-bold">Jenis APD <span class="text-rose-600">*</span></p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5" data-required-group="Jenis APD">
              <?php foreach (['Masker', 'Sarung tangan', 'Baju', 'Kaca mata'] as $apd): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="jenis_apd[]" value="<?= $apd ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $apd ?></span>
                </label>
              <?php endforeach; ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="jenis_apd[]" value="Lain-lain" data-lain-target="lain_jenis_apd" class="lain-trigger rounded border-slate-300 text-teal-600" />
                <span>Lain-lain</span>
              </label>
            </div>
            <div id="wrap_lain_jenis_apd" class="hidden pt-1">
              <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan APD Lain-lain <span class="text-rose-600">*</span></label>
              <input type="text" id="lain_jenis_apd" name="lain_jenis_apd" class="w-full rounded-lg border-teal-400 border px-3 py-1.5 text-sm" />
            </div>
          </div>
        </div>

        <!-- 10. Penyakit penyerta -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">10. Penyakit Penyerta <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-5" data-required-group="Penyakit Penyerta">
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="penyakit_penyerta[]" value="Tidak" class="rounded border-slate-300 text-teal-600" />
              <span>Tidak</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="penyakit_penyerta[]" value="Ya" data-lain-target="detail_penyakit_penyerta" class="lain-trigger rounded border-slate-300 text-teal-600" />
              <span>Ya</span>
            </label>
          </div>
          <div id="wrap_detail_penyakit_penyerta" class="hidden pt-1">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Penyakit Penyerta <span class="text-rose-600">*</span></label>
            <input type="text" id="detail_penyakit_penyerta" name="detail_penyakit_penyerta" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 3: ANALISA MASALAH, RENCANA & TTD DIGITAL         -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="2">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 3: Analisa Masalah, Rencana/Tindakan & Pengesahan</h2>
          <p class="text-xs text-slate-500 mt-0.5">Nomor 11 s.d. 12 serta waktu selesai dan tanda tangan digital.</p>
        </div>

        <div class="space-y-4">
          <div>
            <label class="block text-sm font-bold mb-1">11. Analisa Masalah <span class="text-rose-600">*</span></label>
            <textarea name="analisa_masalah" rows="3" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm"></textarea>
          </div>
          <div>
            <label class="block text-sm font-bold mb-1">12. Rencana / Tindakan <span class="text-rose-600">*</span></label>
            <textarea name="rencana_tindakan" rows="3" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm"></textarea>
          </div>
        </div>

        <!-- Waktu Selesai & Penanggung Jawab (Dengan TTD Digital) -->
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

            <!-- Perawat Yang Melakukan Asesmen -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 space-y-3">
              <div>
                <label class="block text-sm font-bold mb-1.5">Perawat Yang Melakukan Asesmen <span class="text-rose-600">*</span></label>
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
        Pastikan seluruh data pada <strong>Section 1 s.d. Section 3</strong> sudah terisi dengan benar dan sesuai hasil asesmen penyakit menular. Lanjutkan mengirim data?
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
  <script src="assets/js/penyakit-menular-form.js"></script>
  <script src="assets/js/sidebar-pagination.js"></script>

</body>

</html>