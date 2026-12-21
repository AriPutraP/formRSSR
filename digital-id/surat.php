<?php
$submittedData = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedData = $_POST;
}

// Daftar akun pemilik TTD statis (sesuaikan dengan data akun sistem / database)
$akunTtdStatis = [
    [
        'id' => 'TTD-KARU-01',
        'nama' => 'Ns. Siti Rahmawati, S.Kep',
        'nip' => '198504122010012004',
        'jabatan' => 'Kepala Ruangan',
    ],
    [
        'id' => 'TTD-KATIM-02',
        'nama' => 'Bd. Nurul Hidayah, S.Tr.Keb',
        'nip' => '198909202014022002',
        'jabatan' => 'Ketua Tim',
    ],
    [
        'id' => 'TTD-PERAWAT-03',
        'nama' => 'Ns. Andi Pratama, S.Kep',
        'nip' => '199301152019031001',
        'jabatan' => 'Perawat Pelaksana',
    ],
    [
        'id' => 'TTD-BIDAN-04',
        'nama' => 'Bd. Rizka Amelia, A.Md.Keb',
        'nip' => '199507112020122003',
        'jabatan' => 'Bidan Pelaksana',
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Asesmen Tambahan Bayi dan Anak (MR.3.6/BAYIDANANAK/RI/2023)</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen py-6 px-3 sm:px-6">
  <div class="max-w-5xl mx-auto">
    <!-- Header Instansi -->
    <div class="bg-white rounded-t-2xl shadow-sm border border-slate-200 p-5 sm:p-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-200 pb-4">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-teal-700">
            UPT RSUD Sayang Rakyat • Prov. Sulawesi Selatan
          </p>
          <h1 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">
            ASESMEN TAMBAHAN BAYI DAN ANAK
          </h1>
          <p class="text-sm text-slate-500">Diisi oleh perawat / bidan</p>
        </div>
        <div class="text-left sm:text-right bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5">
          <span class="block text-xs text-slate-500">Kode Formulir</span>
          <span class="font-mono font-bold text-sm text-slate-800">MR.3.6/BAYIDANANAK/RI/2023</span>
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
            <span class="block font-bold">2. Prenatal & Natal</span>
            <span class="opacity-80">Kehamilan & Lahir</span>
          </button>
          <button type="button" data-step="2" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">3. Antenatal & Imun</span>
            <span class="opacity-80">Kondisi & Imunisasi</span>
          </button>
          <button type="button" data-step="3" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">4. Riwayat Nutrisi</span>
            <span class="opacity-80">ASI, Sufor & MPASI</span>
          </button>
          <button type="button" data-step="4" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">5. Tumbuh Kembang</span>
            <span class="opacity-80">Fisik, Makan & Sosial</span>
          </button>
          <button type="button" data-step="5" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">6. Pengesahan</span>
            <span class="opacity-80">Waktu & TTD</span>
          </button>
        </div>
      </div>
    </div>

    <?php if ($submittedData !== null): ?>
      <!-- Hasil Submit PHP -->
      <div class="bg-emerald-50 border border-emerald-300 text-emerald-950 rounded-2xl p-5 my-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
          <h2 class="text-lg font-bold text-emerald-800">Data Asesmen Bayi & Anak Berhasil Dikirim (PHP POST)</h2>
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
    <form id="bayiAnakForm" method="POST" action="" novalidate class="bg-white rounded-b-2xl shadow-sm border border-t-0 border-slate-200 p-5 sm:p-7 space-y-6">

      <!-- ========================================================= -->
      <!-- SECTION 1: IDENTITAS PASIEN & SUMBER DATA                 -->
      <!-- ========================================================= -->
      <section class="form-section space-y-5" data-section="0">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 1: Identitas Bayi / Anak & Sumber Data</h2>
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
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 2: RIWAYAT PRENATAL & RIWAYAT NATAL               -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="1">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 2: Riwayat Prenatal & Riwayat Natal</h2>
          <p class="text-xs text-slate-500 mt-0.5">Informasi kehamilan ibu dan proses persalinan.</p>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">Riwayat Prenatal <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1">Usia Kehamilan <span class="text-rose-600">*</span></label>
              <input type="text" name="usia_kehamilan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Komplikasi <span class="text-rose-600">*</span></label>
              <input type="text" name="komplikasi_prenatal" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Masalah Maternal <span class="text-rose-600">*</span></label>
              <input type="text" name="masalah_maternal" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Penyakit yang Pernah Diderita Ibu <span class="text-rose-600">*</span></label>
              <input type="text" name="penyakit_ibu" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
          </div>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">Riwayat Natal <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-5" data-required-group="Riwayat Natal">
            <?php foreach (['Spontan', 'SC', 'VE'] as $natal): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="riwayat_natal[]" value="<?= $natal ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $natal ?></span>
              </label>
            <?php endforeach; ?>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input
                type="checkbox"
                name="riwayat_natal[]"
                value="Lainnya"
                data-lain-target="lain_riwayat_natal"
                class="lain-trigger rounded border-slate-300 text-teal-600"
              />
              <span>Lainnya</span>
            </label>
          </div>
          <div id="wrap_lain_riwayat_natal" class="hidden pt-1">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Riwayat Natal Lainnya <span class="text-rose-600">*</span></label>
            <input type="text" id="lain_riwayat_natal" name="lain_riwayat_natal" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-2 text-sm" placeholder="Tuliskan jenis persalinan lainnya..." />
          </div>

          <div class="pt-2">
            <label class="block text-xs font-medium mb-1">Penyulit Persalinan <span class="text-rose-600">*</span></label>
            <input type="text" name="penyulit_persalinan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 3: RIWAYAT ANTENATAL & RIWAYAT IMUNISASI          -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="2">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 3: Riwayat Antenatal & Riwayat Imunisasi</h2>
          <p class="text-xs text-slate-500 mt-0.5">Kondisi kelahiran/perawatan dan status imunisasi bayi/anak.</p>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">Riwayat Antenatal <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-4" data-required-group="Riwayat Antenatal">
            <?php foreach (['Prematur', 'Matur', 'Postmatur'] as $kondisi): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="riwayat_antenatal[]" value="<?= $kondisi ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $kondisi ?></span>
              </label>
            <?php endforeach; ?>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input
                type="checkbox"
                name="riwayat_antenatal[]"
                value="Pasca NICU/PICU"
                data-lain-target="hari_nicu_picu"
                class="lain-trigger rounded border-slate-300 text-teal-600"
              />
              <span>Pasca NICU/PICU</span>
            </label>
          </div>
          <div id="wrap_hari_nicu_picu" class="hidden pt-1">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Lama Perawatan NICU/PICU (hari) <span class="text-rose-600">*</span></label>
            <input type="text" id="hari_nicu_picu" name="hari_nicu_picu" class="w-full sm:w-64 rounded-lg border-teal-400 bg-white border px-3 py-2 text-sm" placeholder="Contoh: 5 hari" />
          </div>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">Riwayat Imunisasi <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5" data-required-group="Riwayat Imunisasi">
            <?php
            $imunisasiList = [
              'HB-0', 'Polio 3', 'DPT-HB-Hib 3',
              'BCG', 'Polio 4', 'DPT-HB-Hib lanjutan',
              'Polio 1', 'DPT-HB-Hib 1', 'IPV',
              'Polio 2', 'DPT-HB-Hib 2', 'Campak'
            ];
            foreach ($imunisasiList as $imun):
            ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="riwayat_imunisasi[]" value="<?= $imun ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $imun ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 4: RIWAYAT NUTRISI                                -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="3">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 4: Riwayat Nutrisi</h2>
          <p class="text-xs text-slate-500 mt-0.5">Isi keterangan usia / bulan sesuai catatan anamnesa.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <label class="block text-sm font-medium mb-1">ASI Eksklusif <span class="text-rose-600">*</span></label>
            <div class="flex items-center gap-2">
              <input type="text" name="asi_eksklusif_bulan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
              <span class="text-sm text-slate-600 shrink-0">bulan</span>
            </div>
          </div>

          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <label class="block text-sm font-medium mb-1">Susu Formula <span class="text-rose-600">*</span></label>
            <div class="flex items-center gap-2">
              <input type="text" name="susu_formula_bulan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
              <span class="text-sm text-slate-600 shrink-0">bulan</span>
            </div>
          </div>

          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <label class="block text-sm font-medium mb-1">MPASI, mulai umur <span class="text-rose-600">*</span></label>
            <div class="flex items-center gap-2">
              <input type="text" name="mpasi_mulai_umur_bulan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
              <span class="text-sm text-slate-600 shrink-0">bulan</span>
            </div>
          </div>

          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <label class="block text-sm font-medium mb-1">Makanan keluarga, mulai umur <span class="text-rose-600">*</span></label>
            <div class="flex items-center gap-2">
              <input type="text" name="makanan_keluarga_mulai_umur_bulan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
              <span class="text-sm text-slate-600 shrink-0">bulan</span>
            </div>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 5: PERTUMBUHAN & PERKEMBANGAN, MAKAN & SOSIAL      -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="4">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 5: Pertumbuhan & Perkembangan, Kebiasaan Makan & Riwayat Sosial</h2>
          <p class="text-xs text-slate-500 mt-0.5">Data antropometri lahir, perkembangan, kebiasaan makan, dan riwayat sosial anak.</p>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">Pertumbuhan dan Perkembangan <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1">BB Lahir (gr) <span class="text-rose-600">*</span></label>
              <input type="text" name="bb_lahir_gr" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">PB Lahir (cm) <span class="text-rose-600">*</span></label>
              <input type="text" name="pb_lahir_cm" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">LK Lahir (cm) <span class="text-rose-600">*</span></label>
              <input type="text" name="lk_lahir_cm" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
          </div>

          <div class="bg-white p-3.5 rounded-lg border border-slate-200 space-y-3">
            <p class="text-xs font-bold">Masalah Neonatus <span class="text-rose-600">*</span></p>
            <div class="flex flex-wrap gap-5" data-required-group="Masalah Neonatus">
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="checkbox" name="masalah_neonatus[]" value="Tidak ada" class="rounded border-slate-300 text-teal-600" />
                <span>Tidak ada</span>
              </label>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input
                  type="checkbox"
                  name="masalah_neonatus[]"
                  value="Ada"
                  data-lain-target="detail_masalah_neonatus"
                  class="lain-trigger rounded border-slate-300 text-teal-600"
                />
                <span>Ada (Jaundice, PJB, Kongenital, dll.)</span>
              </label>
            </div>
            <div id="wrap_detail_masalah_neonatus" class="hidden pt-1">
              <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Detail Masalah Neonatus <span class="text-rose-600">*</span></label>
              <input type="text" id="detail_masalah_neonatus" name="detail_masalah_neonatus" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-2 text-sm" placeholder="Contoh: Jaundice, PJB, Kongenital..." />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
              <label class="block text-xs font-medium mb-1">Tengkurap (bulan) <span class="text-rose-600">*</span></label>
              <input type="text" name="tengkurap_bulan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Duduk (bulan) <span class="text-rose-600">*</span></label>
              <input type="text" name="duduk_bulan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Merangkak (bulan) <span class="text-rose-600">*</span></label>
              <input type="text" name="merangkak_bulan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Berdiri (bulan) <span class="text-rose-600">*</span></label>
              <input type="text" name="berdiri_bulan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Berjalan (bulan) <span class="text-rose-600">*</span></label>
              <input type="text" name="berjalan_bulan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
          </div>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-4">
          <p class="text-sm font-bold">Kebiasaan Makan <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white p-3 rounded-lg border border-slate-200">
              <p class="text-xs font-bold mb-2">Nafsu Makan <span class="text-rose-600">*</span></p>
              <div class="flex flex-wrap gap-4" data-required-group="Nafsu Makan">
                <?php foreach (['Baik', 'Cukup', 'Buruk'] as $nafsu): ?>
                  <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="nafsu_makan[]" value="<?= $nafsu ?>" class="rounded border-slate-300 text-teal-600" />
                    <span><?= $nafsu ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="bg-white p-3 rounded-lg border border-slate-200">
              <p class="text-xs font-bold mb-2">Makan Sendiri <span class="text-rose-600">*</span></p>
              <div class="flex flex-wrap gap-5" data-required-group="Makan Sendiri">
                <?php foreach (['Ya', 'Tidak'] as $makanSendiri): ?>
                  <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="makan_sendiri[]" value="<?= $makanSendiri ?>" class="rounded border-slate-300 text-teal-600" />
                    <span><?= $makanSendiri ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">Riwayat Sosial (untuk anak) <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1">Sekarang Kelas <span class="text-rose-600">*</span></label>
              <input type="text" name="sosial_kelas" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Interaksi dengan Teman <span class="text-rose-600">*</span></label>
              <input type="text" name="sosial_interaksi" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Jauh dari Rumah Sejak <span class="text-rose-600">*</span></label>
              <input type="text" name="sosial_jauh_dari_rumah" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 6: WAKTU SELESAI & PENANDAAN JABATAN / TTD STATIS -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="5">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 6: Waktu Selesai & Pengesahan</h2>
          <p class="text-xs text-slate-500 mt-0.5">Isi waktu selesai asesmen, penandaan jabatan yang bertanda tangan, dan akun pemilik TTD statis.</p>
        </div>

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
            <!-- Penandaan Jabatan yang Bertanda Tangan -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 space-y-2">
              <label for="jabatan_ttd" class="block text-sm font-bold">
                Penandaan Jabatan yang Bertanda Tangan <span class="text-rose-600">*</span>
              </label>
              <select id="jabatan_ttd" name="jabatan_ttd" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm">
                <option value="">-- Pilih Jabatan Penanda Tangan --</option>
                <option value="Kepala Ruangan">Kepala Ruangan</option>
                <option value="Ketua Tim">Ketua Tim</option>
                <option value="Perawat / Bidan Asesmen">Perawat / Bidan Asesmen</option>
                <option value="Kepala Ruangan & Perawat/Bidan Asesmen">Kepala Ruangan & Perawat/Bidan Asesmen</option>
              </select>
              <p class="text-[11px] text-slate-400">Menentukan peran jabatan pada pengesahan dokumen.</p>
            </div>

            <!-- Akun Pemilik TTD Statis -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 space-y-2">
              <label for="akun_ttd_statis" class="block text-sm font-bold">
                Akun Pemilik TTD Statis <span class="text-rose-600">*</span>
              </label>
              <select id="akun_ttd_statis" name="akun_ttd_statis" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm">
                <option value="">-- Pilih Akun Pemilik TTD Statis --</option>
                <?php foreach ($akunTtdStatis as $akun): ?>
                  <option value="<?= htmlspecialchars($akun['id'] . ' - ' . $akun['nama'] . ' (' . $akun['jabatan'] . ')') ?>">
                    <?= htmlspecialchars($akun['nama'] . ' • ' . $akun['jabatan'] . ' [' . $akun['id'] . ']') ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <p class="text-[11px] text-slate-400">Menggunakan tanda tangan statis akun terdaftar.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Tombol Navigasi Bawah -->
      <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-slate-200">
        <button type="button" id="prevBtn" class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer">
          ← Sebelumnya
        </button>

        <div class="flex items-center gap-3">
          <button type="button" id="nextBtn" class="px-5 py-2.5 rounded-xl bg-teal-700 text-white text-sm font-semibold hover:bg-teal-800 transition cursor-pointer">
            Selanjutnya →
          </button>
          <button type="button" id="openConfirmBtn" class="hidden px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition cursor-pointer">
            Simpan & Kirim Asesmen
          </button>
        </div>
      </div>
    </form>
  </div>

  <!-- Modal Konfirmasi Sebelum Submit -->
  <div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200 space-y-4">
      <h3 class="text-lg font-bold text-slate-900">Konfirmasi Pengiriman Asesmen</h3>
      <p class="text-sm text-slate-600">
        Pastikan seluruh data asesmen bayi dan anak serta penandaan jabatan dan akun pemilik TTD statis sudah sesuai. Kirim data sekarang?
      </p>
      <div class="flex justify-end gap-3 pt-2">
        <button type="button" id="cancelSubmitBtn" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
          Batal
        </button>
        <button type="button" id="confirmSubmitBtn" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">
          Ya, Kirim Data
        </button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const sections = Array.from(document.querySelectorAll('.form-section'));
      const stepButtons = Array.from(document.querySelectorAll('.step-btn'));
      const progressText = document.getElementById('progressText');
      const prevBtn = document.getElementById('prevBtn');
      const nextBtn = document.getElementById('nextBtn');
      const openConfirmBtn = document.getElementById('openConfirmBtn');
      const validationAlert = document.getElementById('validationAlert');
      const form = document.getElementById('bayiAnakForm');
      const confirmModal = document.getElementById('confirmModal');
      const cancelSubmitBtn = document.getElementById('cancelSubmitBtn');
      const confirmSubmitBtn = document.getElementById('confirmSubmitBtn');

      let currentStep = 0;

      function updateStepper() {
        stepButtons.forEach((btn, idx) => {
          const active = idx === currentStep;
          btn.className =
            'step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer ' +
            (active
              ? 'bg-teal-700 text-white border-teal-700 shadow-sm'
              : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100');
        });
        progressText.textContent = `Section ${currentStep + 1} dari ${sections.length}`;
        prevBtn.disabled = currentStep === 0;
        prevBtn.classList.toggle('opacity-50', currentStep === 0);

        const isLast = currentStep === sections.length - 1;
        nextBtn.classList.toggle('hidden', isLast);
        openConfirmBtn.classList.toggle('hidden', !isLast);
      }

      function hideAlert() {
        validationAlert.classList.add('hidden');
        validationAlert.textContent = '';
      }

      function showAlert(msg) {
        validationAlert.textContent = msg;
        validationAlert.classList.remove('hidden');
        validationAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }

      function goToStep(stepIdx) {
        if (stepIdx < 0 || stepIdx >= sections.length) return;
        currentStep = stepIdx;
        sections.forEach((sec, idx) => {
          sec.classList.toggle('hidden', idx !== currentStep);
        });
        hideAlert();
        updateStepper();
      }

      function validateSection(sectionEl) {
        const inputs = Array.from(sectionEl.querySelectorAll('input[required], select[required], textarea[required]'));
        for (const el of inputs) {
          if (!el.value || !el.value.trim()) {
            el.focus();
            return 'Mohon lengkapi semua kolom wajib (*) pada bagian ini.';
          }
        }

        const groups = Array.from(sectionEl.querySelectorAll('[data-required-group]'));
        for (const grp of groups) {
          const checked = grp.querySelectorAll('input[type="checkbox"]:checked');
          if (checked.length === 0) {
            const label = grp.getAttribute('data-required-group') || 'pilihan';
            grp.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return `Pilih minimal satu opsi pada "${label}".`;
          }
        }

        const triggers = Array.from(sectionEl.querySelectorAll('.lain-trigger:checked'));
        for (const trg of triggers) {
          const targetId = trg.getAttribute('data-lain-target');
          const targetInput = targetId ? document.getElementById(targetId) : null;
          if (targetInput && (!targetInput.value || !targetInput.value.trim())) {
            targetInput.focus();
            return 'Mohon isi keterangan tambahan untuk opsi yang dipilih.';
          }
        }

        return null;
      }

      // Toggle field "Lainnya / Pasca NICU / Ada"
      document.querySelectorAll('.lain-trigger').forEach((trigger) => {
        const targetId = trigger.getAttribute('data-lain-target');
        const wrap = targetId ? document.getElementById('wrap_' + targetId) : null;
        const input = targetId ? document.getElementById(targetId) : null;

        const syncState = () => {
          if (!wrap) return;
          wrap.classList.toggle('hidden', !trigger.checked);
          if (!trigger.checked && input) {
            input.value = '';
          }
        };

        trigger.addEventListener('change', syncState);
        syncState();
      });

      stepButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
          const targetStep = Number(btn.getAttribute('data-step'));
          if (targetStep > currentStep) {
            for (let i = currentStep; i < targetStep; i++) {
              const err = validateSection(sections[i]);
              if (err) {
                goToStep(i);
                showAlert(err);
                return;
              }
            }
          }
          goToStep(targetStep);
        });
      });

      prevBtn.addEventListener('click', () => {
        goToStep(currentStep - 1);
      });

      nextBtn.addEventListener('click', () => {
        const err = validateSection(sections[currentStep]);
        if (err) {
          showAlert(err);
          return;
        }
        goToStep(currentStep + 1);
      });

      openConfirmBtn.addEventListener('click', () => {
        for (let i = 0; i < sections.length; i++) {
          const err = validateSection(sections[i]);
          if (err) {
            goToStep(i);
            showAlert(err);
            return;
          }
        }
        hideAlert();
        confirmModal.classList.remove('hidden');
        confirmModal.classList.add('flex');
      });

      cancelSubmitBtn.addEventListener('click', () => {
        confirmModal.classList.add('hidden');
        confirmModal.classList.remove('flex');
      });

      confirmSubmitBtn.addEventListener('click', () => {
        confirmModal.classList.add('hidden');
        confirmModal.classList.remove('flex');
        form.submit();
      });

      updateStepper();
    })();
  </script>
</body>
</html>