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
  <title>Asesmen Pasien Psikiatri (MR.3.6/PSIKIATRI/RI/2023)</title>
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
            ASESMEN PASIEN PSIKIATRI
          </h1>
          <p class="text-sm text-slate-500">Diisi oleh perawat</p>
        </div>
        <div class="text-left sm:text-right bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5">
          <span class="block text-xs text-slate-500">Kode Formulir</span>
          <span class="font-mono font-bold text-sm text-slate-800">MR.3.6/PSIKIATRI/RI/2023</span>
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
            <span class="opacity-80">Data & Alasan</span>
          </button>
          <button type="button" data-step="1" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">2. Predisposisi</span>
            <span class="opacity-80">Trauma & Keluarga</span>
          </button>
          <button type="button" data-step="2" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">3. Fisik</span>
            <span class="opacity-80">KU, TTV & Keluhan</span>
          </button>
          <button type="button" data-step="3" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">4. Mental I</span>
            <span class="opacity-80">Poin 1–7</span>
          </button>
          <button type="button" data-step="4" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">5. Mental II</span>
            <span class="opacity-80">Poin 8–14</span>
          </button>
          <button type="button" data-step="5" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">6. Akhir & TTD</span>
            <span class="opacity-80">Koping, Medis & TTD</span>
          </button>
        </div>
      </div>
    </div>

    <?php if ($submittedData !== null): ?>
      <!-- Hasil Submit PHP -->
      <div class="bg-emerald-50 border border-emerald-300 text-emerald-950 rounded-2xl p-5 my-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
          <h2 class="text-lg font-bold text-emerald-800">Data Asesmen Pasien Psikiatri Berhasil Dikirim (PHP POST)</h2>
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
    <form id="psikiatriForm" method="POST" action="" novalidate class="bg-white rounded-b-2xl shadow-sm border border-t-0 border-slate-200 p-5 sm:p-7 space-y-6">

      <!-- ========================================================= -->
      <!-- SECTION 1: IDENTITAS & ALASAN MASUK RS                    -->
      <!-- ========================================================= -->
      <section class="form-section space-y-5" data-section="0">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 1: Identitas Pasien & I. Alasan Masuk RS</h2>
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

        <div>
          <label class="block text-sm font-bold mb-1">I. ALASAN MASUK RS <span class="text-rose-600">*</span></label>
          <textarea name="alasan_masuk_rs" rows="3" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm"></textarea>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 2: II. FAKTOR PREDISPOSISI                        -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="1">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 2: II. Faktor Predisposisi</h2>
          <p class="text-xs text-slate-500 mt-0.5">Riwayat gangguan jiwa, pengobatan sebelumnya, trauma & keluarga.</p>
        </div>

        <!-- 1. Gangguan jiwa di masa lalu & 2. Pengobatan sebelumnya -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <p class="text-sm font-bold mb-2">1. Pernah Mengalami Gangguan Jiwa di Masa Lalu <span class="text-rose-600">*</span></p>
            <div class="flex gap-4" data-required-group="Gangguan Jiwa Masa Lalu">
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="gangguan_jiwa_lalu[]" value="Ya" class="rounded border-slate-300 text-teal-600" />
                <span>Ya</span>
              </label>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="gangguan_jiwa_lalu[]" value="Tidak" class="rounded border-slate-300 text-teal-600" />
                <span>Tidak</span>
              </label>
            </div>
          </div>

          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
            <p class="text-sm font-bold mb-2">2. Pengobatan Sebelumnya <span class="text-rose-600">*</span></p>
            <div class="flex flex-wrap gap-3" data-required-group="Pengobatan Sebelumnya">
              <?php foreach (['Berhasil', 'Kurang Berhasil', 'Tidak Berhasil'] as $ps): ?>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                  <input type="checkbox" name="pengobatan_sebelumnya[]" value="<?= $ps ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $ps ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- 3. Trauma -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">3. Trauma</p>
          <div class="overflow-x-auto bg-white rounded-xl border border-slate-200">
            <table class="min-w-full text-xs sm:text-sm text-left">
              <thead class="bg-slate-100 text-slate-700 font-semibold border-b border-slate-200">
                <tr>
                  <th class="px-3 py-2.5">Jenis Trauma</th>
                  <th class="px-3 py-2.5 w-24">Usia</th>
                  <th class="px-3 py-2.5 text-center w-20">Pelaku</th>
                  <th class="px-3 py-2.5 text-center w-20">Korban</th>
                  <th class="px-3 py-2.5 text-center w-20">Saksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200">
                <?php
                $traumaList = [
                  'aniaya_fisik' => 'Aniaya Fisik',
                  'aniaya_seksual' => 'Aniaya Seksual',
                  'penolakan' => 'Penolakan',
                  'kekerasan_keluarga' => 'Kekerasan dalam Keluarga',
                  'tindakan_kriminal' => 'Tindakan Kriminal',
                ];
                foreach ($traumaList as $key => $label):
                ?>
                  <tr>
                    <td class="px-3 py-2 font-medium"><?= $label ?></td>
                    <td class="px-2 py-1.5">
                      <input type="number" name="trauma[<?= $key ?>][usia]" placeholder="Thn" class="w-full rounded border-slate-300 border px-2 py-1 text-xs" />
                    </td>
                    <td class="px-3 py-2 text-center">
                      <input type="checkbox" name="trauma[<?= $key ?>][peran][]" value="Pelaku" class="rounded border-slate-300 text-teal-600" />
                    </td>
                    <td class="px-3 py-2 text-center">
                      <input type="checkbox" name="trauma[<?= $key ?>][peran][]" value="Korban" class="rounded border-slate-300 text-teal-600" />
                    </td>
                    <td class="px-3 py-2 text-center">
                      <input type="checkbox" name="trauma[<?= $key ?>][peran][]" value="Saksi" class="rounded border-slate-300 text-teal-600" />
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div>
            <label class="block text-xs font-medium mb-1">Jelaskan <span class="text-rose-600">*</span></label>
            <textarea name="trauma_jelaskan" rows="2" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm"></textarea>
          </div>
        </div>

        <!-- 4. Anggota keluarga yang gangguan jiwa -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">4. Anggota Keluarga yang Gangguan Jiwa <span class="text-rose-600">*</span></p>
          <div class="flex gap-4" data-required-group="Anggota Keluarga Gangguan Jiwa">
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="keluarga_gangguan_jiwa[]" value="Ada" data-lain-target="detail_keluarga_jiwa_wrap" class="psi-toggle rounded border-slate-300 text-teal-600" />
              <span>Ada</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="keluarga_gangguan_jiwa[]" value="Tidak" class="rounded border-slate-300 text-teal-600" />
              <span>Tidak</span>
            </label>
          </div>

          <div id="detail_keluarga_jiwa_wrap" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
            <div>
              <label class="block text-xs font-semibold text-teal-800 mb-1">Hubungan keluarga <span class="text-rose-600">*</span></label>
              <input type="text" name="keluarga_jiwa_hubungan" class="toggle-input w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-teal-800 mb-1">Gejala <span class="text-rose-600">*</span></label>
              <input type="text" name="keluarga_jiwa_gejala" class="toggle-input w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-teal-800 mb-1">Riwayat Pengobatan <span class="text-rose-600">*</span></label>
              <input type="text" name="keluarga_jiwa_pengobatan" class="toggle-input w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-teal-800 mb-1">Jelaskan <span class="text-rose-600">*</span></label>
              <input type="text" name="keluarga_jiwa_jelaskan" class="toggle-input w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>
        </div>

        <!-- 5. Pengalaman masa lalu yang menyenangkan -->
        <div>
          <label class="block text-sm font-bold mb-1">5. Pengalaman Masa Lalu yang Menyenangkan <span class="text-rose-600">*</span></label>
          <textarea name="pengalaman_menyenangkan" rows="2" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm"></textarea>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 3: III. PEMERIKSAAN FISIK                         -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="2">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 3: III. Pemeriksaan Fisik</h2>
          <p class="text-xs text-slate-500 mt-0.5">Keadaan umum, tanda-tanda vital, dan keluhan fisik pasien.</p>
        </div>

        <div>
          <label class="block text-sm font-bold mb-1">1. Keadaan Umum <span class="text-rose-600">*</span></label>
          <input type="text" name="fisik_keadaan_umum" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm" />
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">2. Tanda Vital <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
              <label class="block text-xs font-medium mb-1">TD (mmHg) <span class="text-rose-600">*</span></label>
              <input type="text" name="ttv_td" placeholder="Contoh: 120/80" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Nadi (x/mnt) <span class="text-rose-600">*</span></label>
              <input type="text" name="ttv_nadi" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Suhu (°C) <span class="text-rose-600">*</span></label>
              <input type="text" name="ttv_suhu" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Pernapasan (x/mnt) <span class="text-rose-600">*</span></label>
              <input type="text" name="ttv_pernapasan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">3. Keluhan Fisik <span class="text-rose-600">*</span></p>
          <div class="flex gap-4" data-required-group="Keluhan Fisik">
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="keluhan_fisik[]" value="Tidak" class="rounded border-slate-300 text-teal-600" />
              <span>Tidak</span>
            </label>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="keluhan_fisik[]" value="Ya" data-lain-target="keluhan_fisik_jelaskan" class="lain-trigger rounded border-slate-300 text-teal-600" />
              <span>Ya</span>
            </label>
          </div>
          <div id="wrap_keluhan_fisik_jelaskan" class="hidden pt-1">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Jelaskan Keluhan Fisik <span class="text-rose-600">*</span></label>
            <input type="text" id="keluhan_fisik_jelaskan" name="keluhan_fisik_jelaskan" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 4: IV. STATUS MENTAL I (POIN 1–7)                 -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="3">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 4: IV. Status Mental (Poin 1 s.d. 7)</h2>
          <p class="text-xs text-slate-500 mt-0.5">Penampilan, pembicaraan, motorik, alam perasaan, afek, interaksi & persepsi.</p>
        </div>

        <?php
        $mentalPart1 = [
          [
            'num' => 1,
            'title' => 'Penampilan',
            'name' => 'mental_penampilan',
            'desc' => 'mental_penampilan_jelaskan',
            'options' => ['Tidak rapi', 'Cara berpakaian tidak seperti biasanya', 'Penggunaan pakaian tidak sesuai']
          ],
          [
            'num' => 2,
            'title' => 'Pembicaraan',
            'name' => 'mental_pembicaraan',
            'desc' => 'mental_pembicaraan_jelaskan',
            'options' => ['Cepat', 'Keras', 'Inkoherensi', 'Lambat', 'Membisu', 'Tidak mampu memulai pembicaraan']
          ],
          [
            'num' => 3,
            'title' => 'Motorik',
            'name' => 'mental_motorik',
            'desc' => 'mental_motorik_jelaskan',
            'options' => ['Lesu', 'Tegang', 'Gelisah', 'Agitasi', 'Tik', 'Grimasen', 'Tremor', 'Kompulsif']
          ],
          [
            'num' => 4,
            'title' => 'Alam Perasaan',
            'name' => 'mental_alam_perasaan',
            'desc' => 'mental_alam_perasaan_jelaskan',
            'options' => ['Sedih', 'Ketakutan', 'Putus Asa', 'Khawatir', 'Gembira Berlebihan']
          ],
          [
            'num' => 5,
            'title' => 'Afek',
            'name' => 'mental_afek',
            'desc' => 'mental_afek_jelaskan',
            'options' => ['Datar', 'Tumpul', 'Labil', 'Tidak Sesuai']
          ],
          [
            'num' => 6,
            'title' => 'Interaksi Selama Wawancara',
            'name' => 'mental_interaksi',
            'desc' => 'mental_interaksi_jelaskan',
            'options' => ['Bermusuhan', 'Tidak Kooperatif', 'Mudah Tersinggung', 'Kontak Mata Kurang', 'Defensif', 'Curiga']
          ],
          [
            'num' => 7,
            'title' => 'Persepsi',
            'name' => 'mental_persepsi',
            'desc' => 'mental_persepsi_jelaskan',
            'options' => ['Pendengaran', 'Penglihatan', 'Perabaan', 'Pengecapan', 'Penghidung/Penciuman']
          ],
        ];
        foreach ($mentalPart1 as $m):
        ?>
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
            <p class="text-sm font-bold"><?= $m['num'] ?>. <?= $m['title'] ?> <span class="text-rose-600">*</span></p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2" data-required-group="<?= $m['title'] ?>">
              <?php foreach ($m['options'] as $opt): ?>
                <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                  <input type="checkbox" name="<?= $m['name'] ?>[]" value="<?= $opt ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $opt ?></span>
                </label>
              <?php endforeach; ?>
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Jelaskan <span class="text-rose-600">*</span></label>
              <input type="text" name="<?= $m['desc'] ?>" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>
        <?php endforeach; ?>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 5: IV. STATUS MENTAL II (POIN 8–14)               -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="4">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 5: IV. Status Mental (Poin 8 s.d. 14)</h2>
          <p class="text-xs text-slate-500 mt-0.5">Isi pikir, waham, arus pikir, kesadaran, memori, konsentrasi, penilaian & daya tilik.</p>
        </div>

        <!-- 8. Isi Pikir & Waham -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">8. Isi Pikir <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-2 sm:grid-cols-3 gap-2" data-required-group="Isi Pikir">
            <?php foreach (['Obsesi', 'Fobia', 'Hipokondria', 'Depersonalisasi', 'Ide yang Terbaik', 'Pikiran Magis'] as $ip): ?>
              <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="mental_isi_pikir[]" value="<?= $ip ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $ip ?></span>
              </label>
            <?php endforeach; ?>
          </div>

          <p class="text-xs font-bold pt-1">Waham</p>
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
            <?php foreach (['Agama', 'Somatic', 'Kebesaran', 'Curiga', 'Nihilistic', 'Sisi Pikir', 'Siar Pikir', 'Kontrol Pikir'] as $wh): ?>
              <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="mental_waham[]" value="<?= $wh ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $wh ?></span>
              </label>
            <?php endforeach; ?>
          </div>

          <div>
            <label class="block text-xs font-medium mb-1">Jelaskan <span class="text-rose-600">*</span></label>
            <input type="text" name="mental_isi_pikir_jelaskan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
          </div>
        </div>

        <?php
        $mentalPart2 = [
          [
            'num' => 9,
            'title' => 'Arus Pikir',
            'name' => 'mental_arus_pikir',
            'desc' => 'mental_arus_pikir_jelaskan',
            'options' => ['Sirkum Stansial', 'Tangensial', 'Kehilangan Asosiasi', 'Flight of Idea', 'Blocking', 'Pengulangan Pembicaraan']
          ],
          [
            'num' => 10,
            'title' => 'Tingkat Kesadaran',
            'name' => 'mental_kesadaran',
            'desc' => 'mental_kesadaran_jelaskan',
            'options' => ['Bingung', 'Sedasi', 'Stupor', 'Disorientasi Waktu', 'Disorientasi Orang', 'Disorientasi Tempat']
          ],
          [
            'num' => 11,
            'title' => 'Memori',
            'name' => 'mental_memori',
            'desc' => 'mental_memori_jelaskan',
            'options' => ['Gangguan Daya Ingat Jangka Panjang', 'Gangguan Daya Ingat Jangka Pendek', 'Gangguan Daya Ingat Jangka Saat Ini', 'Konfabulasi']
          ],
          [
            'num' => 12,
            'title' => 'Tingkat Konsentrasi dan Berhitung',
            'name' => 'mental_konsentrasi',
            'desc' => 'mental_konsentrasi_jelaskan',
            'options' => ['Mudah beralih', 'Tidak Mampu Berkonsentrasi', 'Tidak Mampu Berhitung Sederhana']
          ],
          [
            'num' => 13,
            'title' => 'Kemampuan Penilaian',
            'name' => 'mental_penilaian',
            'desc' => 'mental_penilaian_jelaskan',
            'options' => ['Gangguan Ringan', 'Gangguan Bermakna']
          ],
          [
            'num' => 14,
            'title' => 'Daya Tilik Diri',
            'name' => 'mental_daya_tilik',
            'desc' => 'mental_daya_tilik_jelaskan',
            'options' => ['Mengingkari Penyakit yang Diderita', 'Menyalahkan Hal-Hal di Luar Dirinya']
          ],
        ];
        foreach ($mentalPart2 as $m):
        ?>
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
            <p class="text-sm font-bold"><?= $m['num'] ?>. <?= $m['title'] ?> <span class="text-rose-600">*</span></p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2" data-required-group="<?= $m['title'] ?>">
              <?php foreach ($m['options'] as $opt): ?>
                <label class="inline-flex items-center gap-2 text-xs sm:text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                  <input type="checkbox" name="<?= $m['name'] ?>[]" value="<?= $opt ?>" class="rounded border-slate-300 text-teal-600" />
                  <span><?= $opt ?></span>
                </label>
              <?php endforeach; ?>
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Jelaskan <span class="text-rose-600">*</span></label>
              <input type="text" name="<?= $m['desc'] ?>" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-1.5 text-sm" />
            </div>
          </div>
        <?php endforeach; ?>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 6: V–VIII & PENGESAHAN (TTD DIGITAL)              -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="5">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 6: Mekanisme Koping, Psikososial, Aspek Medis & TTD</h2>
          <p class="text-xs text-slate-500 mt-0.5">Bagian V s.d. VIII serta pengesahan tanda tangan digital.</p>
        </div>

        <!-- V. Mekanisme Koping (Adaptif) -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">V. Mekanisme Koping (Adaptif) <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2" data-required-group="Mekanisme Koping">
            <?php foreach (
              [
                'Bicara dengan orang',
                'Mampu menyelesaikan masalah',
                'Teknik relokasi',
                'Aktivitas konstruktif',
                'Olahraga'
              ] as $mk
            ): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="mekanisme_koping[]" value="<?= $mk ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $mk ?></span>
              </label>
            <?php endforeach; ?>
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
              <input type="checkbox" name="mekanisme_koping[]" value="Lainnya" data-lain-target="lain_mekanisme_koping" class="lain-trigger rounded border-slate-300 text-teal-600" />
              <span>Lainnya</span>
            </label>
          </div>
          <div id="wrap_lain_mekanisme_koping" class="hidden pt-1">
            <label class="block text-xs font-semibold text-teal-800 mb-1">Sebutkan Mekanisme Koping Lainnya <span class="text-rose-600">*</span></label>
            <input type="text" id="lain_mekanisme_koping" name="lain_mekanisme_koping" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-1.5 text-sm" />
          </div>
        </div>

        <!-- VI. Masalah Psikososial -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">VI. Masalah Psikososial</p>
          <div class="grid grid-cols-1 gap-3">
            <?php
            $psikososial = [
              'dukungan_kelompok' => 'Masalah dengan dukungan kelompok',
              'pendidikan' => 'Masalah dengan pendidikan',
              'pekerjaan' => 'Masalah dengan pekerjaan',
              'perumahan' => 'Masalah dengan perumahan',
              'ekonomi' => 'Masalah dengan ekonomi',
              'pelayanan_kesehatan' => 'Masalah dengan pelayanan kesehatan',
              'lainnya' => 'Masalah lainnya',
            ];
            foreach ($psikososial as $key => $lbl):
            ?>
              <div class="bg-white p-3 rounded-lg border border-slate-200 flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4">
                <label class="inline-flex items-center gap-2 text-sm font-medium cursor-pointer sm:w-72 shrink-0">
                  <input type="checkbox" name="psikososial_checked[]" value="<?= $lbl ?>" data-lain-target="psiko_<?= $key ?>" class="lain-trigger rounded border-slate-300 text-teal-600" />
                  <span><?= $lbl ?></span>
                </label>
                <div id="wrap_psiko_<?= $key ?>" class="hidden flex-1">
                  <input type="text" id="psiko_<?= $key ?>" name="psikososial_uraian[<?= $key ?>]" placeholder="Uraikan..." class="w-full rounded-lg border-teal-400 border px-3 py-1.5 text-sm" />
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- VII. Kurang Pengetahuan -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
          <p class="text-sm font-bold mb-2">VII. Kurang Pengetahuan <span class="text-rose-600">*</span></p>
          <div class="flex flex-wrap gap-3" data-required-group="Kurang Pengetahuan">
            <?php foreach (['Penyakit jiwa', 'Faktor presipitasi', 'Koping', 'Sistem pendukung'] as $kp): ?>
              <label class="inline-flex items-center gap-2 text-sm cursor-pointer bg-white px-3 py-2 rounded-lg border border-slate-200">
                <input type="checkbox" name="kurang_pengetahuan[]" value="<?= $kp ?>" class="rounded border-slate-300 text-teal-600" />
                <span><?= $kp ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- VIII. Aspek Medis -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">VIII. Aspek Medis</p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1">Diagnosis Medis <span class="text-rose-600">*</span></label>
              <textarea name="diagnosis_medis" rows="2" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm"></textarea>
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">Terapi Medis <span class="text-rose-600">*</span></label>
              <textarea name="terapi_medis" rows="2" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm"></textarea>
            </div>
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
        Pastikan seluruh data pada <strong>Section 1 s.d. Section 6</strong> sudah terisi dengan benar dan sesuai hasil asesmen pasien psikiatri. Lanjutkan mengirim data?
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
  <script src="assets/js/psikiatri-form.js"></script>
  <script src="assets/js/sidebar-pagination.js"></script>

</body>

</html>