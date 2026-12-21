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
  <title>Asesmen Pasien Tahap Terminal (MR.3.6/PASIENTAHAPTERMINAL)</title>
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
            ASESMEN PASIEN TAHAP TERMINAL
          </h1>
          <p class="text-sm text-slate-500">Diisi oleh perawat</p>
        </div>
        <div class="text-left sm:text-right bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5">
          <span class="block text-xs text-slate-500">Kode Formulir</span>
          <span class="font-mono font-bold text-sm text-slate-800">MR.3.6/PASIENTAHAPTERMINAL</span>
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
            <span class="block font-bold">1. Identitas & TTV</span>
            <span class="opacity-80">Diagnosa, kesadaran & vital</span>
          </button>
          <button type="button" data-step="1" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">2. Nyeri & Klinis</span>
            <span class="opacity-80">VAS/NRS, terapi & tanda ajal</span>
          </button>
          <button type="button" data-step="2" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">3. Keluarga & TTD</span>
            <span class="opacity-80">Keputusan, spiritual & TTD</span>
          </button>
        </div>
      </div>
    </div>

    <?php if ($submittedData !== null): ?>
      <!-- Hasil Submit PHP -->
      <div class="bg-emerald-50 border border-emerald-300 text-emerald-950 rounded-2xl p-5 my-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
          <h2 class="text-lg font-bold text-emerald-800">Data Asesmen Pasien Tahap Terminal Berhasil Dikirim (PHP POST)</h2>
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
    <form id="terminalForm" method="POST" action="" novalidate class="bg-white rounded-b-2xl shadow-sm border border-t-0 border-slate-200 p-5 sm:p-7 space-y-6">

      <!-- ========================================================= -->
      <!-- SECTION 1: IDENTITAS, KONDISI AWAL & TANDA-TANDA VITAL    -->
      <!-- ========================================================= -->
      <section class="form-section space-y-5" data-section="0">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 1: Identitas Pasien, Kondisi Awal & Tanda-Tanda Vital</h2>
          <p class="text-xs text-slate-500 mt-0.5">Nomor 1 s.d. 5 pada asesmen pasien tahap terminal.</p>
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

        <!-- 1. Diagnosa & 2. Uraian penyakit/kondisi -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-bold mb-1">1. Diagnosa <span class="text-rose-600">*</span></label>
            <input type="text" name="diagnosa" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="block text-sm font-bold mb-1">2. Uraian Penyakit / Kondisi Saat Ini <span class="text-rose-600">*</span></label>
            <textarea name="uraian_kondisi" rows="2" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm"></textarea>
          </div>
        </div>

        <!-- 3. Keadaan Umum & 4. Kesadaran -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <p class="text-sm font-bold mb-2">3. Keadaan Umum <span class="text-rose-600">*</span></p>
            <div class="flex flex-wrap gap-4" data-required-group="Keadaan Umum">
              <?php foreach (['Sedang', 'Jelek', 'Sangat jelek'] as $ku): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                  <input type="checkbox" name="keadaan_umum[]" value="<?= $ku ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $ku ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <p class="text-sm font-bold mb-2">4. Kesadaran <span class="text-rose-600">*</span></p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2" data-required-group="Kesadaran">
              <?php foreach (['CM', 'Apatis', 'Delirium', 'Samnolen', 'Soporkoma', 'Koma'] as $ks): ?>
                <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                  <input type="checkbox" name="kesadaran[]" value="<?= $ks ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $ks ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- 5. Tanda-tanda vital -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">5. Tanda-Tanda Vital <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
              <label class="block text-xs font-medium mb-1">TD (mmHg) <span class="text-rose-600">*</span></label>
              <input type="text" name="ttv_td" placeholder="Contoh: 110/70" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Nadi (x/menit) <span class="text-rose-600">*</span></label>
              <input type="text" name="ttv_nadi" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Pernafasan (x/menit) <span class="text-rose-600">*</span></label>
              <input type="text" name="ttv_pernafasan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Suhu (°C) <span class="text-rose-600">*</span></label>
              <input type="text" name="ttv_suhu" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Saturasi O2 (%) <span class="text-rose-600">*</span></label>
              <input type="text" name="ttv_spo2" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 2: NYERI & TANDA-TANDA KLINIS MENJELANG KEMATIAN    -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="1">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 2: Skala Nyeri, Terapi & Tanda Klinis Menjelang Kematian</h2>
          <p class="text-xs text-slate-500 mt-0.5">Nomor 6 s.d. 9 pada asesmen pasien tahap terminal.</p>
        </div>

        <!-- 6. Skala nyeri -->
        <div>
          <label class="block text-sm font-bold mb-1">6. Skala Nyeri (VAS/NRS) <span class="text-rose-600">*</span></label>
          <input type="text" name="skala_nyeri" placeholder="Contoh: NRS 6 / 10" required class="w-full sm:w-80 rounded-lg border-slate-300 border px-3 py-2 text-sm" />
        </div>

        <!-- 7. Terapi nyeri -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">7. Terapi Nyeri <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white p-3.5 rounded-lg border border-slate-200 space-y-2">
              <label class="inline-flex items-center gap-2 text-sm font-medium cursor-pointer">
                <input type="checkbox" name="terapi_nyeri[]" value="Farmakologis" data-lain-target="terapi_farmakologis" class="lain-trigger rounded border-slate-300 text-teal-600" />
                <span>Farmakologis</span>
              </label>
              <div id="wrap_terapi_farmakologis" class="hidden pt-1">
                <input type="text" id="terapi_farmakologis" name="terapi_farmakologis" placeholder="Sebutkan terapi farmakologis..." class="w-full rounded-lg border-teal-400 border px-3 py-1.5 text-sm" />
              </div>
            </div>

            <div class="bg-white p-3.5 rounded-lg border border-slate-200 space-y-2">
              <label class="inline-flex items-center gap-2 text-sm font-medium cursor-pointer">
                <input type="checkbox" name="terapi_nyeri[]" value="Non farmakologis" data-lain-target="terapi_non_farmakologis" class="lain-trigger rounded border-slate-300 text-teal-600" />
                <span>Non farmakologis</span>
              </label>
              <div id="wrap_terapi_non_farmakologis" class="hidden pt-1">
                <input type="text" id="terapi_non_farmakologis" name="terapi_non_farmakologis" placeholder="Sebutkan terapi non farmakologis..." class="w-full rounded-lg border-teal-400 border px-3 py-1.5 text-sm" />
              </div>
            </div>
          </div>
          <div class="hidden" data-required-group="Terapi Nyeri"></div>
        </div>

        <!-- 8. Tahap pasien saat menjelang ajal -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
          <p class="text-sm font-bold mb-2">8. Tahap Pasien Saat Menjelang Ajal <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-3" data-required-group="Tahap Menjelang Ajal">
            <?php foreach (['Menolak', 'Marah', 'Takut', 'Depresi', 'Menerima'] as $tahap): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="tahap_menjelang_ajal[]" value="<?= $tahap ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $tahap ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- 9. Tanda-tanda klinis menjelang kematian -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
          <p class="text-sm font-bold mb-2">9. Tanda-Tanda Klinis Menjelang Kematian <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5" data-required-group="Tanda Klinis Menjelang Kematian">
            <?php foreach (
              [
                'Pasien kurang responsif',
                'Fungsi tubuh melambat',
                'BAB & BAK tidak sengaja',
                'Pernafasan tidak teratur dan dangkal',
                'Rahang cenderung jatuh',
                'Ekstremitas dingin',
                'Nadi cepat dan melemah',
                'Sirkulasi menurun',
                'Kulit pucat',
                'Mata tidak ada respon cahaya'
              ] as $tanda
            ): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="tanda_klinis_kematian[]" value="<?= $tanda ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $tanda ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 3: KELUARGA, SPIRITUAL, MASALAH & TTD DIGITAL     -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="2">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 3: Keputusan Keluarga, Spiritual, Masalah & Pengesahan</h2>
          <p class="text-xs text-slate-500 mt-0.5">Nomor 11 s.d. 13 serta waktu selesai dan tanda tangan digital.</p>
        </div>

        <!-- 11. Keputusan keluarga menghadapi kematian -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">11. Keputusan Keluarga Menghadapi Kematian <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-3" data-required-group="Keputusan Keluarga">
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="keputusan_keluarga[]" value="DNR (Do Not Resucitate)" class="rounded border-slate-300 text-teal-600" />
              <span>DNR (Do Not Resucitate)</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="keputusan_keluarga[]" value="Melanjutkan perawatan di rumah" class="rounded border-slate-300 text-teal-600" />
              <span>Melanjutkan perawatan di rumah</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="keputusan_keluarga[]" value="Lain-lain" data-lain-target="lain_keputusan_keluarga" class="lain-trigger rounded border-slate-300 text-teal-600" />
              <span>Lain-lain</span>
            </label>
          </div>
          <div id="wrap_lain_keputusan_keluarga" class="hidden pt-1">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Keputusan Keluarga Lainnya <span class="text-rose-600">*</span></label>
            <input type="text" id="lain_keputusan_keluarga" name="lain_keputusan_keluarga" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
          </div>
        </div>

        <!-- 12. Kebutuhan spiritual pasien dan keluarga -->
        <div>
          <label class="block text-sm font-bold mb-1">12. Kebutuhan Spiritual Pasien dan Keluarga <span class="text-rose-600">*</span></label>
          <textarea name="kebutuhan_spiritual" rows="2" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm"></textarea>
        </div>

        <!-- 13. Daftar masalah keperawatan -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">13. Daftar Masalah Keperawatan <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5" data-required-group="Daftar Masalah Keperawatan">
            <?php foreach (
              [
                'Perubahan proses keluarga',
                'Anxietas / ketakutan individu dan keluarga',
                'Spiritual distress',
                'Berduka'
              ] as $mk
            ): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="masalah_keperawatan[]" value="<?= $mk ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $mk ?></span>
              </label>
            <?php endforeach; ?>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200 sm:col-span-2">
              <input type="checkbox" name="masalah_keperawatan[]" value="Lain-lain" data-lain-target="lain_masalah_keperawatan" class="lain-trigger rounded border-slate-300 text-teal-600" />
              <span>Lain-lain</span>
            </label>
          </div>
          <div id="wrap_lain_masalah_keperawatan" class="hidden pt-1">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Masalah Keperawatan Lainnya <span class="text-rose-600">*</span></label>
            <input type="text" id="lain_masalah_keperawatan" name="lain_masalah_keperawatan" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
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
        Pastikan seluruh data pada <strong>Section 1 s.d. Section 3</strong> sudah terisi dengan benar dan sesuai hasil asesmen pasien tahap terminal. Lanjutkan mengirim data?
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
  <script src="assets/js/terminal-form.js"></script>
  <script src="assets/js/sidebar-pagination.js"></script>

</body>

</html>