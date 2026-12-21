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
  <title>Asesmen Tambahan Kebidanan dan Kandungan (MR.3.6/OBGYN)</title>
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
            ASESMEN TAMBAHAN KEBIDANAN DAN KANDUNGAN
          </h1>
          <p class="text-sm text-slate-500">Diisi oleh bidan</p>
        </div>
        <div class="text-left sm:text-right bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5">
          <span class="block text-xs text-slate-500">Kode Formulir</span>
          <span class="font-mono font-bold text-sm text-slate-800">MR.3.6/OBGYN</span>
        </div>
      </div>

      <!-- Navigasi Cepat 6 Section -->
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
            <span class="block font-bold">2. Persalinan</span>
            <span class="opacity-80">Subyektif I (1–3)</span>
          </button>
          <button type="button" data-step="2" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">3. Kehamilan</span>
            <span class="opacity-80">Subyektif II (4–6)</span>
          </button>
          <button type="button" data-step="3" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">4. Keluarga & KB</span>
            <span class="opacity-80">Subyektif III (7–9)</span>
          </button>
          <button type="button" data-step="4" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">5. Obyektif</span>
            <span class="opacity-80">Fisik & Obstetri</span>
          </button>
          <button type="button" data-step="5" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">6. Diagnosa & TTD</span>
            <span class="opacity-80">Akhir & Pengesahan</span>
          </button>
        </div>
      </div>
    </div>

    <?php if ($submittedData !== null): ?>
      <!-- Hasil Submit PHP -->
      <div class="bg-emerald-50 border border-emerald-300 text-emerald-950 rounded-2xl p-5 my-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
          <h2 class="text-lg font-bold text-emerald-800">Data Asesmen Kebidanan & Kandungan Berhasil Dikirim (PHP POST)</h2>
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
    <form id="obgynForm" method="POST" action="" novalidate class="bg-white rounded-b-2xl shadow-sm border border-t-0 border-slate-200 p-5 sm:p-7 space-y-6">

      <!-- ========================================================= -->
      <!-- SECTION 1: IDENTITAS PASIEN & SUMBER DATA                 -->
      <!-- ========================================================= -->
      <section class="form-section space-y-5" data-section="0">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 1: Identitas Pasien & Sumber Data</h2>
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
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 2: DATA SUBYEKTIF (1–3)                           -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="1">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 2: Data Subyektif — Persalinan Sekarang, Menstruasi & Perkawinan</h2>
          <p class="text-xs text-slate-500 mt-0.5">Nomor 1 s.d. 3 pada bagian Data Subyektif.</p>
        </div>

        <!-- 1. Riwayat Persalinan Sekarang -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">1. Riwayat Persalinan Sekarang <span class="text-rose-600">*</span></p>

          <!-- Tanda-tanda persalinan -->
          <div class="bg-white p-3.5 rounded-lg border border-slate-200 space-y-3">
            <p class="text-xs font-bold">Tanda-tanda Persalinan <span class="text-rose-600">*</span></p>
            <div class="flex flex-wrap gap-5" data-required-group="Tanda-tanda Persalinan">
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="tanda_persalinan[]" value="Mules" data-lain-target="detail_mules_wrap" class="obgyn-toggle rounded border-slate-300 text-teal-600" />
                <span>Mules</span>
              </label>
            </div>
            <div id="detail_mules_wrap" class="hidden grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
              <div>
                <label class="block text-xs font-medium mb-1">Sejak Tanggal <span class="text-rose-600">*</span></label>
                <input type="date" name="mules_sejak_tanggal" class="toggle-input w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Pukul <span class="text-rose-600">*</span></label>
                <input type="time" name="mules_pukul" class="toggle-input w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Frekuensi (x/menit) <span class="text-rose-600">*</span></label>
                <input type="text" name="mules_frekuensi" placeholder="Contoh: 3 x/menit" class="toggle-input w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
            </div>
          </div>

          <!-- Pengeluaran pervaginam -->
          <div class="bg-white p-3.5 rounded-lg border border-slate-200 space-y-3">
            <p class="text-xs font-bold">Pengeluaran Pervaginam <span class="text-rose-600">*</span></p>
            <div class="flex flex-wrap gap-5" data-required-group="Pengeluaran Pervaginam">
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="pengeluaran_pervaginam[]" value="Darah lendir" class="rounded border-slate-300 text-teal-600" />
                <span>Darah lendir</span>
              </label>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="pengeluaran_pervaginam[]" value="Air ketuban" data-lain-target="detail_ketuban_wrap" class="obgyn-toggle rounded border-slate-300 text-teal-600" />
                <span>Air ketuban</span>
              </label>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="pengeluaran_pervaginam[]" value="Darah" class="rounded border-slate-300 text-teal-600" />
                <span>Darah</span>
              </label>
            </div>
            <div id="detail_ketuban_wrap" class="hidden grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
              <div>
                <label class="block text-xs font-medium mb-1">Jumlah (cc) <span class="text-rose-600">*</span></label>
                <input type="text" name="ketuban_jumlah_cc" class="toggle-input w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Warna <span class="text-rose-600">*</span></label>
                <input type="text" name="ketuban_warna" class="toggle-input w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Bau <span class="text-rose-600">*</span></label>
                <input type="text" name="ketuban_bau" class="toggle-input w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1">Pergerakan janin 24 jam terakhir (kali) <span class="text-rose-600">*</span></label>
              <input type="text" name="pergerakan_janin_24jam" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Makan dan minum dalam 24 jam terakhir <span class="text-rose-600">*</span></label>
              <input type="text" name="makan_minum_24jam" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
          </div>

          <!-- Pola eliminasi -->
          <div class="bg-white p-3.5 rounded-lg border border-slate-200 space-y-3">
            <p class="text-xs font-bold">Pola Eliminasi <span class="text-rose-600">*</span></p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div>
                <label class="block text-xs font-medium mb-1">BAK (cc/hari) <span class="text-rose-600">*</span></label>
                <input type="text" name="bak_cc_hari" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Warna BAK <span class="text-rose-600">*</span></label>
                <input type="text" name="bak_warna" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">BAK Terakhir Pukul (WITA) <span class="text-rose-600">*</span></label>
                <input type="time" name="bak_terakhir_wita" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div>
                <label class="block text-xs font-medium mb-1">BAB (kali/hari) <span class="text-rose-600">*</span></label>
                <input type="text" name="bab_kali_hari" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Karakteristik BAB <span class="text-rose-600">*</span></label>
                <input type="text" name="bab_karakteristik" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">BAB Terakhir Pukul (WITA) <span class="text-rose-600">*</span></label>
                <input type="time" name="bab_terakhir_wita" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
            </div>
          </div>

          <!-- Pola istirahat -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1">Pola Istirahat — Tidur (jam/hari) <span class="text-rose-600">*</span></label>
              <input type="text" name="tidur_jam_hari" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Tidur Terakhir Pukul (WITA) <span class="text-rose-600">*</span></label>
              <input type="time" name="tidur_terakhir_wita" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
          </div>
        </div>

        <!-- 2. Riwayat Menstruasi -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">2. Riwayat Menstruasi <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
              <label class="block text-xs font-medium mb-1">HPHT <span class="text-rose-600">*</span></label>
              <input type="text" name="hpht" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Taksiran Partus <span class="text-rose-600">*</span></label>
              <input type="text" name="taksiran_partus" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Umur Menarche <span class="text-rose-600">*</span></label>
              <input type="text" name="umur_menarche" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Lamanya <span class="text-rose-600">*</span></label>
              <input type="text" name="lama_menstruasi" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Jumlah Darah Haid <span class="text-rose-600">*</span></label>
              <input type="text" name="jumlah_darah_haid" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>

          <div class="flex flex-wrap gap-4" data-required-group="Keluhan Menstruasi">
            <?php foreach (['Dismenorhoe', 'Spotting', 'Menorragia', 'Metrorhagia', 'Pre menstrual syndrom'] as $km): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="keluhan_menstruasi[]" value="<?= $km ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $km ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- 3. Riwayat Perkawinan -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">3. Riwayat Perkawinan <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
              <label class="block text-xs font-medium mb-1">Kawin (kali) <span class="text-rose-600">*</span></label>
              <input type="number" name="kawin_kali" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Umur (thn) <span class="text-rose-600">*</span></label>
              <input type="number" name="kawin_umur_ibu" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Dengan suami ke- <span class="text-rose-600">*</span></label>
              <input type="number" name="dengan_suami_ke" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Umur Suami (thn) <span class="text-rose-600">*</span></label>
              <input type="number" name="kawin_umur_suami" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Lamanya (thn) <span class="text-rose-600">*</span></label>
              <input type="number" name="lama_kawin_thn" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 3: DATA SUBYEKTIF (4–6)                           -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="2">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 3: Riwayat Kehamilan Lalu, Hamil Ini & Penyakit Lalu/Operasi</h2>
          <p class="text-xs text-slate-500 mt-0.5">Nomor 4 s.d. 6 pada bagian Data Subyektif.</p>
        </div>

        <!-- 4. Riwayat Kehamilan, Persalinan, dan Nifas yang lalu -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">4. Riwayat Kehamilan, Persalinan, dan Nifas yang Lalu <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div>
              <label class="block text-xs font-medium mb-1">G (Gravida) <span class="text-rose-600">*</span></label>
              <input type="text" name="riwayat_g" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">P (Partus) <span class="text-rose-600">*</span></label>
              <input type="text" name="riwayat_p" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">A (Abortus) <span class="text-rose-600">*</span></label>
              <input type="text" name="riwayat_a" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Hidup (orang) <span class="text-rose-600">*</span></label>
              <input type="text" name="riwayat_hidup" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>

          <div class="overflow-x-auto bg-white rounded-xl border border-slate-200">
            <table class="min-w-full text-xs text-left">
              <thead class="bg-slate-100 text-slate-700 font-semibold border-b border-slate-200">
                <tr>
                  <th class="px-2 py-2">No</th>
                  <th class="px-2 py-2">Tgl/Tahun Partus</th>
                  <th class="px-2 py-2">Tempat Partus</th>
                  <th class="px-2 py-2">Umur Hamil</th>
                  <th class="px-2 py-2">Jenis Persalinan</th>
                  <th class="px-2 py-2">Penolong</th>
                  <th class="px-2 py-2">Penyulit</th>
                  <th class="px-2 py-2">Anak (JK/BBL)</th>
                  <th class="px-2 py-2">Keadaan Anak Sek.</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200">
                <?php for ($i = 1; $i <= 3; $i++): ?>
                  <tr>
                    <td class="px-2 py-1.5 font-semibold text-slate-500"><?= $i ?></td>
                    <td class="px-1 py-1"><input type="text" name="obstetri_lalu[<?= $i ?>][tgl_tahun]" <?= $i === 1 ? 'required' : '' ?> class="w-24 rounded border-slate-300 border px-2 py-1 text-xs" /></td>
                    <td class="px-1 py-1"><input type="text" name="obstetri_lalu[<?= $i ?>][tempat]" <?= $i === 1 ? 'required' : '' ?> class="w-24 rounded border-slate-300 border px-2 py-1 text-xs" /></td>
                    <td class="px-1 py-1"><input type="text" name="obstetri_lalu[<?= $i ?>][umur_hamil]" <?= $i === 1 ? 'required' : '' ?> class="w-20 rounded border-slate-300 border px-2 py-1 text-xs" /></td>
                    <td class="px-1 py-1"><input type="text" name="obstetri_lalu[<?= $i ?>][jenis]" <?= $i === 1 ? 'required' : '' ?> class="w-24 rounded border-slate-300 border px-2 py-1 text-xs" /></td>
                    <td class="px-1 py-1"><input type="text" name="obstetri_lalu[<?= $i ?>][penolong]" <?= $i === 1 ? 'required' : '' ?> class="w-20 rounded border-slate-300 border px-2 py-1 text-xs" /></td>
                    <td class="px-1 py-1"><input type="text" name="obstetri_lalu[<?= $i ?>][penyulit]" <?= $i === 1 ? 'required' : '' ?> class="w-20 rounded border-slate-300 border px-2 py-1 text-xs" /></td>
                    <td class="px-1 py-1"><input type="text" name="obstetri_lalu[<?= $i ?>][jk_bbl]" <?= $i === 1 ? 'required' : '' ?> class="w-24 rounded border-slate-300 border px-2 py-1 text-xs" /></td>
                    <td class="px-1 py-1"><input type="text" name="obstetri_lalu[<?= $i ?>][keadaan]" <?= $i === 1 ? 'required' : '' ?> class="w-24 rounded border-slate-300 border px-2 py-1 text-xs" /></td>
                  </tr>
                <?php endfor; ?>
              </tbody>
            </table>
          </div>
          <p class="text-[11px] text-slate-500">*Baris 1 wajib diisi (isi "-" jika primigravida / belum pernah partus).</p>
        </div>

        <!-- 5. Riwayat Hamil Ini -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">5. Riwayat Hamil Ini <span class="text-rose-600">*</span></p>

          <div class="bg-white p-3.5 rounded-lg border border-slate-200 space-y-2">
            <p class="text-xs font-bold">Hamil Muda <span class="text-rose-600">*</span></p>
            <div class="flex flex-wrap gap-4" data-required-group="Hamil Muda">
              <?php foreach (['Nyeri perut', 'Muntah', 'Perdarahan'] as $hm): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="hamil_muda[]" value="<?= $hm ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $hm ?></span>
                </label>
              <?php endforeach; ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="hamil_muda[]" value="Lain-lain" data-lain-target="lain_hamil_muda" class="lain-trigger rounded border-slate-300 text-teal-600" />
                <span>Lain-lain</span>
              </label>
            </div>
            <div id="wrap_lain_hamil_muda" class="hidden pt-1">
              <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Lain-lain Hamil Muda <span class="text-rose-600">*</span></label>
              <input type="text" id="lain_hamil_muda" name="lain_hamil_muda" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>

          <div class="bg-white p-3.5 rounded-lg border border-slate-200 space-y-2">
            <p class="text-xs font-bold">Hamil Tua <span class="text-rose-600">*</span></p>
            <div class="flex flex-wrap gap-4" data-required-group="Hamil Tua">
              <?php foreach (['Pusing', 'Sakit kepala', 'Perdarahan'] as $ht): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="hamil_tua[]" value="<?= $ht ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $ht ?></span>
                </label>
              <?php endforeach; ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="hamil_tua[]" value="Lain-lain" data-lain-target="lain_hamil_tua" class="lain-trigger rounded border-slate-300 text-teal-600" />
                <span>Lain-lain</span>
              </label>
            </div>
            <div id="wrap_lain_hamil_tua" class="hidden pt-1">
              <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Lain-lain Hamil Tua <span class="text-rose-600">*</span></label>
              <input type="text" id="lain_hamil_tua" name="lain_hamil_tua" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>
        </div>

        <!-- 6. Riwayat Penyakit yang Lalu / Operasi -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">6. Riwayat Penyakit yang Lalu / Operasi <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <label class="block text-xs font-medium mb-1">Pernah Dirawat <span class="text-rose-600">*</span></label>
              <input type="text" name="pernah_dirawat" placeholder="Tidak / Sebutkan penyakit" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Kapan <span class="text-rose-600">*</span></label>
              <input type="text" name="dirawat_kapan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Dimana <span class="text-rose-600">*</span></label>
              <input type="text" name="dirawat_dimana" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <label class="block text-xs font-medium mb-1">Pernah Dioperasi <span class="text-rose-600">*</span></label>
              <input type="text" name="pernah_operasi" placeholder="Tidak / Sebutkan operasi" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Kapan <span class="text-rose-600">*</span></label>
              <input type="text" name="operasi_kapan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Dimana <span class="text-rose-600">*</span></label>
              <input type="text" name="operasi_dimana" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 4: DATA SUBYEKTIF (7–9)                           -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="3">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 4: Penyakit Keluarga, Psikososial, Ginekologi & KB</h2>
          <p class="text-xs text-slate-500 mt-0.5">Nomor 7 s.d. 9 pada bagian Data Subyektif.</p>
        </div>

        <!-- 7. Riwayat Penyakit Keluarga & Psikososial -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">7. Riwayat Penyakit Keluarga <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5" data-required-group="Riwayat Penyakit Keluarga">
            <?php foreach (
              [
                'Kanker',
                'Penyakit hati',
                'Hipertensi',
                'DM',
                'Penyakit ginjal',
                'Penyakit jiwa',
                'Kelainan bawaan',
                'Hamil kembar',
                'TBC',
                'Epilepsi',
                'Alergi'
              ] as $pk
            ): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="riwayat_penyakit_keluarga[]" value="<?= $pk ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $pk ?></span>
              </label>
            <?php endforeach; ?>
          </div>

          <div class="pt-2 space-y-3">
            <p class="text-xs font-bold">Psikososial</p>
            <div>
              <label class="block text-xs font-medium mb-1">Penerimaan pasien terhadap kehamilan ini <span class="text-rose-600">*</span></label>
              <input type="text" name="penerimaan_kehamilan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <p class="text-xs font-medium mb-2">Sosial support dari <span class="text-rose-600">*</span></p>
              <div class="flex flex-wrap gap-4" data-required-group="Sosial Support">
                <?php foreach (['Suami', 'Orangtua', 'Mertua', 'Keluarga lain'] as $ss): ?>
                  <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                    <input type="checkbox" name="sosial_support[]" value="<?= $ss ?>" class="rounded border-slate-300 text-teal-600" />
                    <span><?= $ss ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- 8. Riwayat Gynekologi -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">8. Riwayat Gynekologi <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2.5" data-required-group="Riwayat Gynekologi">
            <?php foreach (
              [
                'Infertilitas',
                'Infeksi virus',
                'PMS',
                'Cervicitis kronis',
                'Endometriosis',
                'Myoma',
                'Polip serviks',
                'Kanker kandungan',
                'Operasi kandungan',
                'Perkosaan'
              ] as $gyn
            ): ?>
              <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="riwayat_ginekologi[]" value="<?= $gyn ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $gyn ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- 9. Riwayat Keluarga Berencana -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">9. Riwayat Keluarga Berencana (KB) <span class="text-rose-600">*</span></p>
          <div>
            <label class="block text-xs font-medium mb-1">Metode KB yang pernah dipakai <span class="text-rose-600">*</span></label>
            <input type="text" name="metode_kb" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
          </div>
          <div>
            <p class="text-xs font-medium mb-2">Komplikasi dari KB <span class="text-rose-600">*</span></p>
            <div class="flex flex-wrap gap-5" data-required-group="Komplikasi KB">
              <?php foreach (['Perdarahan', 'PID/Radang Panggul'] as $kkb): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                  <input type="checkbox" name="komplikasi_kb[]" value="<?= $kkb ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $kkb ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 5: DATA OBYEKTIF                                  -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="4">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 5: Data Obyektif (Fisik Umum, Obstetri, Nifas & Penunjang)</h2>
          <p class="text-xs text-slate-500 mt-0.5">Pemeriksaan langsung kondisi ibu dan janin.</p>
        </div>

        <!-- 1. Pemeriksaan Fisik Umum -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">1. Pemeriksaan Fisik Umum</p>

          <div class="bg-white p-3.5 rounded-lg border border-slate-200">
            <p class="text-xs font-bold mb-2">Mata <span class="text-rose-600">*</span></p>
            <div class="flex flex-wrap gap-4" data-required-group="Fisik - Mata">
              <?php foreach (['Pandangan kabur', 'Adanya pemandangan dua', 'Sklera ikterus', 'Konjungtiva pucat'] as $m): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="fisik_mata[]" value="<?= $m ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $m ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="bg-white p-3.5 rounded-lg border border-slate-200">
            <p class="text-xs font-bold mb-2">Dada dan Axilla <span class="text-rose-600">*</span></p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2" data-required-group="Fisik - Dada dan Axilla">
              <?php foreach (['Mammae simetris', 'Simetris', 'Areola hiperpigmentasi', 'Puting menonjol/datar/terbenam', 'Tumor', 'Kolostrum'] as $d): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="fisik_dada[]" value="<?= $d ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $d ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white p-3.5 rounded-lg border border-slate-200">
              <p class="text-xs font-bold mb-2">Ekstremitas — Tungkai Atas <span class="text-rose-600">*</span></p>
              <div class="flex flex-wrap gap-4" data-required-group="Tungkai Atas">
                <?php foreach (['Edema', 'Telapak tangan pucat'] as $ta): ?>
                  <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="tungkai_atas[]" value="<?= $ta ?>" class="rounded border-slate-300 text-teal-600" />
                    <span><?= $ta ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="bg-white p-3.5 rounded-lg border border-slate-200">
              <p class="text-xs font-bold mb-2">Ekstremitas — Tungkai Bawah <span class="text-rose-600">*</span></p>
              <div class="flex flex-wrap gap-4" data-required-group="Tungkai Bawah">
                <?php foreach (['Simetris', 'Asimetris', 'Edema', 'Refleks'] as $tb): ?>
                  <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="tungkai_bawah[]" value="<?= $tb ?>" class="rounded border-slate-300 text-teal-600" />
                    <span><?= $tb ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- 2. Pemeriksaan Khusus (Obstetri & Nifas) -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">2. Pemeriksaan Khusus (Obstetri & Nifas)</p>

          <!-- a. Abdomen -->
          <div class="bg-white p-3.5 rounded-lg border border-slate-200 space-y-3">
            <p class="text-xs font-bold">a. Abdomen — Inspeksi <span class="text-rose-600">*</span></p>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2" data-required-group="Abdomen Inspeksi">
              <?php foreach (['Membesar memanjang', 'Melebar', 'Pelebaran vena', 'Linea nigra', 'Striae livide', 'Striae albicans', 'Luka bekas operasi'] as $ai): ?>
                <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer">
                  <input type="checkbox" name="abdomen_inspeksi[]" value="<?= $ai ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $ai ?></span>
                </label>
              <?php endforeach; ?>
            </div>

            <p class="text-xs font-bold pt-2">Palpasi</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
              <div>
                <label class="block text-xs font-medium mb-1">TFU (Mc. Donald) (cm) <span class="text-rose-600">*</span></label>
                <input type="text" name="palpasi_tfu_cm" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Leopold I <span class="text-rose-600">*</span></label>
                <input type="text" name="leopold_1" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Leopold II <span class="text-rose-600">*</span></label>
                <input type="text" name="leopold_2" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Leopold III <span class="text-rose-600">*</span></label>
                <input type="text" name="leopold_3" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Leopold IV <span class="text-rose-600">*</span></label>
                <input type="text" name="leopold_4" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">TBJ (gram) <span class="text-rose-600">*</span></label>
                <input type="text" name="tbj_gram" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
            </div>

            <div class="flex flex-wrap gap-4 pt-1" data-required-group="Palpasi Tambahan">
              <?php foreach (['Nyeri tekan', 'Osborn test', 'Cekungan pada perut'] as $pt): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                  <input type="checkbox" name="palpasi_tambahan[]" value="<?= $pt ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $pt ?></span>
                </label>
              <?php endforeach; ?>
            </div>

            <p class="text-xs font-bold pt-2">Auskultasi</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
              <div>
                <label class="block text-xs font-medium mb-1">DJJ (x/menit) <span class="text-rose-600">*</span></label>
                <input type="text" name="djj_x_menit" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <p class="text-xs font-medium mb-1">Irama DJJ <span class="text-rose-600">*</span></p>
                <div class="flex gap-3 pt-1" data-required-group="Irama DJJ">
                  <label class="inline-flex items-center gap-1.5 text-sm cursor-pointer">
                    <input type="checkbox" name="irama_djj[]" value="Teratur" class="rounded border-slate-300 text-teal-600" />
                    <span>Teratur</span>
                  </label>
                  <label class="inline-flex items-center gap-1.5 text-sm cursor-pointer">
                    <input type="checkbox" name="irama_djj[]" value="Tidak teratur" class="rounded border-slate-300 text-teal-600" />
                    <span>Tidak teratur</span>
                  </label>
                </div>
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">HIS (x/menit) <span class="text-rose-600">*</span></label>
                <input type="text" name="his_x_menit" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Durasi HIS (detik) <span class="text-rose-600">*</span></label>
                <input type="text" name="his_durasi_detik" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
            </div>
          </div>

          <!-- b. Anogenitalia -->
          <div class="bg-white p-3.5 rounded-lg border border-slate-200 space-y-3">
            <p class="text-xs font-bold">b. Anogenitalia</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-medium mb-1">Inspeksi — Vulva <span class="text-rose-600">*</span></label>
                <input type="text" name="anogenitalia_vulva" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <p class="text-xs font-medium mb-1">Pengeluaran Pervulva <span class="text-rose-600">*</span></p>
                <div class="flex flex-wrap gap-3 pt-1" data-required-group="Pengeluaran Pervulva">
                  <?php foreach (['Lendir & darah', 'Darah', 'Air ketuban'] as $pp): ?>
                    <label class="inline-flex items-center gap-1.5 text-xs sm:text-sm cursor-pointer">
                      <input type="checkbox" name="pengeluaran_pervulva[]" value="<?= $pp ?>" class="rounded border-slate-300 text-teal-600" />
                      <span><?= $pp ?></span>
                    </label>
                  <?php endforeach; ?>
                </div>
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Vaginal Toucher <span class="text-rose-600">*</span></label>
                <input type="text" name="vaginal_toucher" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Kesan Panggul <span class="text-rose-600">*</span></label>
                <input type="text" name="kesan_panggul" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div class="sm:col-span-2">
                <label class="block text-xs font-medium mb-1">Imbang Feto Pelvic <span class="text-rose-600">*</span></label>
                <input type="text" name="imbang_feto_pelvic" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
            </div>
          </div>

          <!-- c. Nifas -->
          <div class="bg-white p-3.5 rounded-lg border border-slate-200 space-y-3">
            <p class="text-xs font-bold">c. Nifas</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
              <div>
                <label class="block text-xs font-medium mb-1">TFU <span class="text-rose-600">*</span></label>
                <input type="text" name="nifas_tfu" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Kontraksi Uterus <span class="text-rose-600">*</span></label>
                <input type="text" name="nifas_kontraksi" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Lochea <span class="text-rose-600">*</span></label>
                <input type="text" name="nifas_lochea" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
              <div>
                <label class="block text-xs font-medium mb-1">Luka Jalan Lahir <span class="text-rose-600">*</span></label>
                <input type="text" name="nifas_luka_jalan_lahir" required class="w-full rounded-lg border-slate-300 border px-3 py-1.5 text-sm" />
              </div>
            </div>
          </div>
        </div>

        <!-- 3. Pemeriksaan Penunjang -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">3. Pemeriksaan Penunjang</p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-xs font-medium mb-1">Darah <span class="text-rose-600">*</span></label>
              <input type="text" name="penunjang_darah" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Urine <span class="text-rose-600">*</span></label>
              <input type="text" name="penunjang_urine" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">CTG <span class="text-rose-600">*</span></label>
              <input type="text" name="penunjang_ctg" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">USG <span class="text-rose-600">*</span></label>
              <input type="text" name="penunjang_usg" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 6: DIAGNOSA, PENATALAKSANAAN & TTD DIGITAL        -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="5">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 6: Diagnosa Kebidanan, Masalah, Penatalaksanaan & Pengesahan</h2>
          <p class="text-xs text-slate-500 mt-0.5">Bagian akhir formulir dilengkapi tanda tangan digital.</p>
        </div>

        <div class="space-y-4">
          <div>
            <label class="block text-sm font-bold mb-1">Diagnosa Kebidanan — Ibu <span class="text-rose-600">*</span></label>
            <textarea name="diagnosa_ibu" rows="2" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm"></textarea>
          </div>
          <div>
            <label class="block text-sm font-bold mb-1">Diagnosa Kebidanan — Janin <span class="text-rose-600">*</span></label>
            <textarea name="diagnosa_janin" rows="2" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm"></textarea>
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
        Pastikan seluruh data pada <strong>Section 1 s.d. Section 6</strong> sudah terisi dengan benar dan sesuai hasil asesmen kebidanan & kandungan. Lanjutkan mengirim data?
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
  <script src="assets/js/obygn-form.js"></script>
  <script src="assets/js/sidebar-pagination.js"></script>
</body>

</html>