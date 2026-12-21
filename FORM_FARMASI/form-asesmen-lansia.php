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
  <title>Asesmen Tambahan Lansia (MR.3.6/LANSIA)</title>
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
            ASESMEN TAMBAHAN LANSIA
          </h1>
          <p class="text-sm text-slate-500">Diisi oleh perawat</p>
        </div>
        <div class="text-left sm:text-right bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5">
          <span class="block text-xs text-slate-500">Kode Formulir</span>
          <span class="font-mono font-bold text-sm text-slate-800">MR.3.6/LANSIA</span>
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
            <span class="block font-bold">1. Identitas & Sumber</span>
            <span class="opacity-80">Data pasien & anamnesa</span>
          </button>
          <button type="button" data-step="1" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">2. Riwayat & Pendukung</span>
            <span class="opacity-80">Rekreasi, kerja & dukungan</span>
          </button>
          <button type="button" data-step="2" class="step-btn text-left px-3 py-2 rounded-xl border text-xs font-medium transition cursor-pointer">
            <span class="block font-bold">3. Kesehatan & TTD</span>
            <span class="opacity-80">Kekhususan, psikologi & TTD</span>
          </button>
        </div>
      </div>
    </div>

    <?php if ($submittedData !== null): ?>
      <!-- Hasil Submit PHP -->
      <div class="bg-emerald-50 border border-emerald-300 text-emerald-950 rounded-2xl p-5 my-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
          <h2 class="text-lg font-bold text-emerald-800">Data Asesmen Lansia Berhasil Dikirim (PHP POST)</h2>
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
    <form id="lansiaForm" method="POST" action="" novalidate class="bg-white rounded-b-2xl shadow-sm border border-t-0 border-slate-200 p-5 sm:p-7 space-y-6">

      <!-- ========================================================= -->
      <!-- SECTION 1: IDENTITAS PASIEN & SUMBER DATA                 -->
      <!-- ========================================================= -->
      <section class="form-section space-y-5" data-section="0">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 1: Identitas Lansia & Sumber Data</h2>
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
      <!-- SECTION 2: RIWAYAT REKREASI, PEKERJAAN & SISTEM PENDUKUNG  -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="1">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 2: Riwayat Rekreasi, Pekerjaan & Sistem Pendukung</h2>
          <p class="text-xs text-slate-500 mt-0.5">Nomor 1 s.d. 3 pada pengkajian tambahan lansia.</p>
        </div>

        <!-- 1. Riwayat rekreasi -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">1. Riwayat Rekreasi <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1">a. Hobby / minat <span class="text-rose-600">*</span></label>
              <input type="text" name="rekreasi_hobi" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">b. Keanggotaan organisasi <span class="text-rose-600">*</span></label>
              <input type="text" name="rekreasi_organisasi" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">c. Liburan / perjalanan <span class="text-rose-600">*</span></label>
              <input type="text" name="rekreasi_liburan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
          </div>
        </div>

        <!-- 2. Riwayat pekerjaan -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">2. Riwayat Pekerjaan <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1">a. Pekerjaan saat ini <span class="text-rose-600">*</span></label>
              <input type="text" name="pekerjaan_saat_ini" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">b. Alamat pekerjaan <span class="text-rose-600">*</span></label>
              <input type="text" name="pekerjaan_alamat" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">c. Berapa jarak dari rumah <span class="text-rose-600">*</span></label>
              <input type="text" name="pekerjaan_jarak" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">d. Alat transportasi <span class="text-rose-600">*</span></label>
              <input type="text" name="pekerjaan_transportasi" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
          </div>
          <div>
            <label class="block text-xs font-medium mb-1">e. Sumber-sumber pendapatan dan kecukupan terhadap kebutuhan <span class="text-rose-600">*</span></label>
            <textarea name="pekerjaan_pendapatan" rows="2" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm"></textarea>
          </div>
        </div>

        <!-- 3. Sistem pendukung -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">3. Sistem Pendukung <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1">a. Perawat / bidan / dokter / fisioterapi <span class="text-rose-600">*</span></label>
              <input type="text" name="pendukung_tenaga_kesehatan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">b. Jarak dari rumah ke RS <span class="text-rose-600">*</span></label>
              <input type="text" name="pendukung_jarak_rs" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">c. Jarak dari rumah ke klinik <span class="text-rose-600">*</span></label>
              <input type="text" name="pendukung_jarak_klinik" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">d. Pelayanan kesehatan di rumah <span class="text-rose-600">*</span></label>
              <input type="text" name="pendukung_pelayanan_rumah" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">e. Makanan yg dikonsumsi <span class="text-rose-600">*</span></label>
              <input type="text" name="pendukung_makanan" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">f. Perawatan sehari-hari yang dilakukan <span class="text-rose-600">*</span></label>
              <input type="text" name="pendukung_perawatan_harian" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
            </div>
          </div>
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- SECTION 3: KEKHUSUSAN, KESEHATAN, PSIKOLOGI & PENGESAHAN   -->
      <!-- ========================================================= -->
      <section class="form-section hidden space-y-5" data-section="2">
        <div class="border-b border-slate-200 pb-3">
          <h2 class="text-lg font-bold text-slate-900">Section 3: Deskripsi Kekhususan, Status Kesehatan, Psikologi & TTD</h2>
          <p class="text-xs text-slate-500 mt-0.5">Nomor 4 s.d. 6 dan pengesahan asesmen.</p>
        </div>

        <!-- 4. Deskripsi kekhususan -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">4. Deskripsi Kekhususan <span class="text-rose-600">*</span></p>
          <div>
            <label class="block text-xs font-medium mb-1">a. Kebiasaan ritual <span class="text-rose-600">*</span></label>
            <input type="text" name="kekhususan_ritual" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm" />
          </div>

          <div class="bg-white p-3.5 rounded-lg border border-slate-200 space-y-2">
            <label class="inline-flex items-center gap-2 text-sm font-medium cursor-pointer">
              <input
                type="checkbox"
                name="kekhususan_lain_aktif"
                value="Ya"
                data-lain-target="kekhususan_lainnya"
                class="lain-trigger rounded border-slate-300 text-teal-600"
              />
              <span>b. Yang lainnya</span>
            </label>
            <div id="wrap_kekhususan_lainnya" class="hidden pt-1">
              <label class="block text-xs font-semibold text-teal-800 mb-1">Keterangan Kekhususan Lainnya <span class="text-rose-600">*</span></label>
              <input type="text" id="kekhususan_lainnya" name="kekhususan_lainnya" class="w-full rounded-lg border-teal-400 bg-white border px-3 py-2 text-sm" placeholder="Tuliskan kekhususan lainnya..." />
            </div>
          </div>
        </div>

        <!-- 5. Status kesehatan -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
          <p class="text-sm font-bold">5. Status Kesehatan <span class="text-rose-600">*</span></p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-medium mb-1">a. Status kesehatan 1 tahun terakhir <span class="text-rose-600">*</span></label>
              <textarea name="status_kesehatan_1_tahun" rows="2" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm"></textarea>
            </div>
            <div>
              <label class="block text-xs font-medium mb-1">b. Status kesehatan umum selama 5 tahun terakhir <span class="text-rose-600">*</span></label>
              <textarea name="status_kesehatan_5_tahun" rows="2" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm"></textarea>
            </div>
          </div>
        </div>

        <!-- 6. Status psikologi -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-2">
          <label class="block text-sm font-bold">6. Status Psikologi — Masalah Psikologi <span class="text-rose-600">*</span></label>
          <textarea name="masalah_psikologi" rows="2" required class="w-full rounded-lg border-slate-300 bg-white border px-3 py-2 text-sm"></textarea>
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
        Pastikan seluruh data pada <strong>Section 1 s.d. Section 3</strong> sudah terisi dengan benar dan sesuai hasil asesmen lansia. Lanjutkan mengirim data?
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
  <script src="assets/js/lansia-form.js"></script>
  <script src="assets/js/sidebar-pagination.js"></script>

</body>
</html>