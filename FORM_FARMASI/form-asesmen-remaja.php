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
  <title>Asesmen Tambahan Remaja (MR.3.6/REMAJA)</title>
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
            ASESMEN TAMBAHAN REMAJA
          </h1>
          <p class="text-sm text-slate-500">Diisi oleh perawat / bidan</p>
        </div>
        <div class="text-left sm:text-right bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5">
          <span class="block text-xs text-slate-500">Kode Formulir</span>
          <span class="font-mono font-bold text-sm text-slate-800">MR.3.6/REMAJA</span>
        </div>
      </div>

      <!-- Navigasi Cepat 2 Section -->
      <div class="mt-4">
        <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
          <span>Navigasi Cepat Section (Klik untuk pindah langsung):</span>
          <span id="progressText" class="font-semibold text-teal-700">Section 1 dari 2</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2" id="sectionStepper">
          <button type="button" data-step="0" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">1. Identitas & Kes. Reproduksi</span>
            <span class="opacity-80">Data pasien, sumber & reproduksi</span>
          </button>
          <button type="button" data-step="1" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">2. Psiko-Sosial & Pengesahan</span>
            <span class="opacity-80">Pengasuhan, perilaku, sosial & TTD</span>
          </button>
        </div>
      </div>
    </div>

    <?php if ($submittedData !== null): ?>
      <!-- Hasil Submit PHP -->
      <div class="bg-emerald-50 border border-emerald-300 text-emerald-950 rounded-2xl p-5 my-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
          <h2 class="text-lg font-bold text-emerald-800">Data Asesmen Remaja Berhasil Dikirim (PHP POST)</h2>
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
    <form id="remajaForm" method="POST" action="" novalidate class="bg-white rounded-b-2xl shadow-sm border border-t-0 border-slate-200 p-5 sm:p-7 space-y-6">

      <!-- ========================================================= -->
      <!-- SECTION 1: IDENTITAS & KESEHATAN REPRODUKSI              -->
      <!-- ========================================================= -->
      <section class="form-section space-y-5" data-section="0">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 1: Identitas Remaja, Sumber Data & Kesehatan Reproduksi</h2>
          <p class="text-xs text-slate-500 mt-0.5">Semua kolom wajib diisi lengkap.</p>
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

        <!-- Kesehatan Reproduksi -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <p class="text-sm font-bold">Kesehatan Reproduksi — Jenis Kelamin <span class="text-rose-600">*</span></p>
            <div class="flex items-center gap-6" data-required-group="Jenis Kelamin Reproduksi">
              <label class="inline-flex items-center gap-2 text-sm font-medium cursor-pointer bg-white px-3 py-1.5 rounded-lg border border-slate-200">
                <input
                  type="checkbox"
                  name="repro_jenis_kelamin[]"
                  value="Perempuan"
                  data-repro-target="panel_repro_perempuan"
                  class="repro-category-check rounded border-slate-300 text-teal-600" />
                <span>Perempuan</span>
              </label>
              <label class="inline-flex items-center gap-2 text-sm font-medium cursor-pointer bg-white px-3 py-1.5 rounded-lg border border-slate-200">
                <input
                  type="checkbox"
                  name="repro_jenis_kelamin[]"
                  value="Laki-laki"
                  data-repro-target="panel_repro_lakilaki"
                  class="repro-category-check rounded border-slate-300 text-teal-600" />
                <span>Laki-laki</span>
              </label>
            </div>
          </div>

          <!-- Panel Perempuan -->
          <div id="panel_repro_perempuan" class="repro-panel hidden bg-white p-4 rounded-xl border border-slate-200 space-y-4">
            <p class="text-sm font-bold text-teal-800 border-b border-slate-100 pb-2">Jika Perempuan</p>

            <div>
              <p class="text-xs font-bold mb-2">a. Apakah sudah menstruasi <span class="text-rose-600">*</span></p>
              <div class="flex flex-wrap gap-5" data-required-group="Status Menstruasi">
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="sudah_menstruasi[]" value="Sudah" class="rounded border-slate-300 text-teal-600" />
                  <span>Sudah</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="sudah_menstruasi[]" value="Belum" class="rounded border-slate-300 text-teal-600" />
                  <span>Belum</span>
                </label>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
              <div>
                <label class="block text-xs font-medium mb-1">b. Menstruasi pertama usia (tahun) <span class="text-rose-600">*</span></label>
                <input type="number" name="menstruasi_usia_tahun" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" placeholder="Contoh: 12" />
              </div>
              <div>
                <p class="text-xs font-medium mb-1">Siklus menstruasi <span class="text-rose-600">*</span></p>
                <div class="flex gap-4 pt-1.5" data-required-group="Siklus Menstruasi">
                  <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="siklus_menstruasi[]" value="Teratur" class="rounded border-slate-300 text-teal-600" />
                    <span>Teratur</span>
                  </label>
                  <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="siklus_menstruasi[]" value="Tidak" class="rounded border-slate-300 text-teal-600" />
                    <span>Tidak</span>
                  </label>
                </div>
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Lama haid (hari) <span class="text-rose-600">*</span></label>
                <input type="number" name="lama_haid_hari" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" placeholder="Contoh: 5" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Siklus (hari) <span class="text-rose-600">*</span></label>
                <input type="number" name="siklus_hari" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" placeholder="Contoh: 28" />
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold mb-1">c. Darimana sumber informasi tentang pubertas <span class="text-rose-600">*</span></label>
              <input type="text" name="info_pubertas_perempuan" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" placeholder="Contoh: Orang tua / Sekolah / Internet" />
            </div>

            <div class="space-y-2">
              <p class="text-xs font-bold">d. Adakah keluhan saat menstruasi <span class="text-rose-600">*</span></p>
              <div class="flex flex-wrap gap-5" data-required-group="Keluhan Saat Menstruasi">
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="keluhan_menstruasi[]" value="Tidak" class="rounded border-slate-300 text-teal-600" />
                  <span>Tidak</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input
                    type="checkbox"
                    name="keluhan_menstruasi[]"
                    value="Ya"
                    data-lain-target="detail_keluhan_menstruasi"
                    class="lain-trigger rounded border-slate-300 text-teal-600" />
                  <span>Ya</span>
                </label>
              </div>
              <div id="wrap_detail_keluhan_menstruasi" class="hidden pt-1">
                <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan keluhan saat menstruasi <span class="text-rose-600">*</span></label>
                <input type="text" id="detail_keluhan_menstruasi" name="detail_keluhan_menstruasi" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-2 text-sm" placeholder="Contoh: Nyeri perut bawah / kram" />
              </div>
            </div>

            <div class="space-y-2">
              <p class="text-xs font-bold">e. Jika Ya, apa yang dilakukan <span class="text-rose-600">*</span></p>
              <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5" data-required-group="Penanganan Keluhan Menstruasi">
                <?php foreach (['Minum obat', 'Dibiarkan', 'Minum jamu'] as $aksi): ?>
                  <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-slate-50 px-3 py-2 rounded-lg border border-slate-200">
                    <input type="checkbox" name="tindakan_keluhan_menstruasi[]" value="<?= $aksi ?>" class="rounded border-slate-300 text-teal-600" />
                    <span><?= $aksi ?></span>
                  </label>
                <?php endforeach; ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-slate-50 px-3 py-2 rounded-lg border border-slate-200">
                  <input
                    type="checkbox"
                    name="tindakan_keluhan_menstruasi[]"
                    value="Lain-lain"
                    data-lain-target="lain_tindakan_keluhan"
                    class="lain-trigger rounded border-slate-300 text-teal-600" />
                  <span>Lain-lain</span>
                </label>
              </div>
              <div id="wrap_lain_tindakan_keluhan" class="hidden pt-1">
                <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan tindakan lain-lain <span class="text-rose-600">*</span></label>
                <input type="text" id="lain_tindakan_keluhan" name="lain_tindakan_keluhan" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-2 text-sm" placeholder="Tuliskan yang dilakukan..." />
              </div>
            </div>
          </div>

          <!-- Panel Laki-laki -->
          <div id="panel_repro_lakilaki" class="repro-panel hidden bg-white p-4 rounded-xl border border-slate-200 space-y-4">
            <p class="text-sm font-bold text-teal-800 border-b border-slate-100 pb-2">Jika Laki-laki</p>

            <div>
              <p class="text-xs font-bold mb-2">a. Apakah sudah mimpi basah <span class="text-rose-600">*</span></p>
              <div class="flex flex-wrap gap-5" data-required-group="Status Mimpi Basah">
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="sudah_mimpi_basah[]" value="Sudah" class="rounded border-slate-300 text-teal-600" />
                  <span>Sudah</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="sudah_mimpi_basah[]" value="Belum" class="rounded border-slate-300 text-teal-600" />
                  <span>Belum</span>
                </label>
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold mb-1">b. Mimpi basah pertama kali usia (tahun) <span class="text-rose-600">*</span></label>
              <input type="number" name="mimpi_basah_usia_tahun" required class="w-full sm:w-64 rounded-lg border-slate-300 border px-3 py-2 text-sm" placeholder="Contoh: 13" />
            </div>

            <div>
              <label class="block text-xs font-bold mb-1">c. Darimana sumber informasi tentang pubertas <span class="text-rose-600">*</span></label>
              <input type="text" name="info_pubertas_lakilaki" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" placeholder="Contoh: Orang tua / Sekolah / Internet" />
            </div>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 2: RIWAYAT PSIKO-SOSIAL & PENGESAHAN              -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="1">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 2: Riwayat Psiko-Sosial & Pengesahan</h2>
          <p class="text-xs text-slate-500 mt-0.5">Pengasuhan, perilaku, hubungan sosial, dan penanggung jawab asesmen.</p>
        </div>

        <!-- Pengasuhan -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">Riwayat Psiko-Sosial — Pengasuhan <span class="text-rose-600">*</span></p>
          <div>
            <label class="block text-xs font-medium mb-1">a. Tinggal bersama siapa <span class="text-rose-600">*</span></label>
            <input type="text" name="tinggal_bersama" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" placeholder="Contoh: Orang tua kandung / Wali / Asrama" />
          </div>
          <div>
            <label class="block text-xs font-medium mb-1">b. Siapa saja anggota keluarga yang tinggal bersama <span class="text-rose-600">*</span></label>
            <textarea name="anggota_keluarga_serumah" rows="2" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" placeholder="Sebutkan anggota keluarga yang tinggal serumah..."></textarea>
          </div>
        </div>

        <!-- Perilaku -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">Riwayat Psiko-Sosial — Perilaku <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1">a. Apakah pernah atau masih merokok <span class="text-rose-600">*</span></label>
              <input type="text" name="perilaku_merokok" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" placeholder="Contoh: Tidak pernah / Pernah / Masih" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">b. Apakah pernah atau masih menggunakan Napza <span class="text-rose-600">*</span></label>
              <input type="text" name="perilaku_napza" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" placeholder="Contoh: Tidak pernah / Pernah / Masih" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">c. Alasan merokok atau menggunakan Napza <span class="text-rose-600">*</span></label>
              <input type="text" name="alasan_merokok_napza" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" placeholder="Isi 'Tidak ada' jika tidak pernah" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">d. Siapa yang mempengaruhi merokok atau menggunakan Napza <span class="text-rose-600">*</span></label>
              <input type="text" name="pihak_mempengaruhi_napza" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" placeholder="Isi 'Tidak ada' jika tidak pernah" />
            </div>
          </div>
        </div>

        <!-- Hubungan Sosial -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">Riwayat Psiko-Sosial — Hubungan Sosial <span class="text-rose-600">*</span></p>
          <div class="space-y-2">
            <p class="text-xs font-bold">a. Apakah mengikuti suatu organisasi <span class="text-rose-600">*</span></p>
            <div class="flex flex-wrap gap-5" data-required-group="Keikutsertaan Organisasi">
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input
                  type="checkbox"
                  name="ikut_organisasi[]"
                  value="Sudah"
                  data-lain-target="detail_organisasi"
                  class="lain-trigger rounded border-slate-300 text-teal-600" />
                <span>Sudah</span>
              </label>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="ikut_organisasi[]" value="Belum" class="rounded border-slate-300 text-teal-600" />
                <span>Belum</span>
              </label>
            </div>
            <div id="wrap_detail_organisasi" class="hidden pt-1">
              <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan nama organisasi <span class="text-rose-600">*</span></label>
              <input type="text" id="detail_organisasi" name="detail_organisasi" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-2 text-sm" placeholder="Contoh: OSIS / Pramuka / PMR" />
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold mb-1">b. Apakah ada kesulitan dalam pergaulan <span class="text-rose-600">*</span></label>
            <textarea name="kesulitan_pergaulan" rows="2" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" placeholder="Tuliskan jawaban atau 'Tidak ada'..."></textarea>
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
        Pastikan seluruh data pada <strong>Section 1 dan Section 2</strong> sudah terisi dengan benar dan sesuai hasil asesmen remaja. Lanjutkan mengirim data?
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
  <script src="assets/js/remaja-form.js"></script>
  <script src="assets/js/sidebar-pagination.js"></script>
</body>

</html>