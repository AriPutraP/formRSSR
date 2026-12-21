<?php
$forms = [
  ['code' => 'MR.3.6/NEONATUS',               'title' => 'Neonatus', 'file' => 'form-asesmen-neonatus.php'],
  ['code' => 'MR.3.6/BAYIDANANAK/RI/2023', 'title' => 'Bayi & Anak', 'file' => 'form-asesmen-bayi-anak.php'],
  ['code' => 'MR.3.6/REMAJA',               'title' => 'Remaja', 'file' => 'form-asesmen-remaja.php'],
  ['code' => 'MR.3.6/OBGYN',               'title' => 'Kebidanan & Kandungan', 'file' => 'form-asesmen-obygn.php'],
  ['code' => 'MR.3.6/LANSIA',               'title' => 'Lansia', 'file' => 'form-asesmen-lansia.php'],
  ['code' => 'MR.3.6/PASIENTAHAPTERMINAL',               'title' => 'Pasien Tahap Terminal', 'file' => 'form-asesmen-pasien-tahap-terminal.php'],
  ['code' => 'MR.3.6/PENYMENULAR',               'title' => 'Pasien Penyakit Menular', 'file' => 'form-asesmen-penyakit-menular.php'],
  ['code' => 'MR.3.6/IMMUNOSUPPRESED',               'title' => 'Pasien Penyakit Immunosuppresed', 'file' => 'form-asesmen-immunosuppressed.php'],
  ['code' => 'MR.3.6/PSIKIATRI/RI/2023',               'title' => 'Pasien Psikiatri', 'file' => 'form-asesmen-psikiatri.php'],
];

$currentFile = basename($_SERVER['PHP_SELF'] ?? '');
$activeIndex = 0;
foreach ($forms as $idx => $item) {
  if ($item['file'] === $currentFile) {
    $activeIndex = $idx;
    break;
  }
}

$totalForms = count($forms);
$prevForm = $activeIndex > 0 ? $forms[$activeIndex - 1] : null;
$nextForm = $activeIndex < $totalForms - 1 ? $forms[$activeIndex + 1] : null;
?>

<!-- Topbar Mobile -->
<div class="lg:hidden sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200 px-4 py-2.5 flex items-center justify-between gap-3">
  <div class="flex items-center gap-2.5 min-w-0">
    <img
      src="../9119.jpg"
      alt="Logo RSUD Sayang Rakyat"
      class="w-8 h-8 rounded-lg object-cover border border-slate-200 shrink-0"
      onerror="this.classList.add('hidden')" />
    <div class="min-w-0">
      <p class="text-[10px] font-semibold uppercase tracking-wider text-teal-700 truncate">RSUD Sayang Rakyat</p>
      <p class="text-sm font-bold text-slate-900 truncate">
        <?= htmlspecialchars($forms[$activeIndex]['title'] ?? 'Daftar Form') ?>
      </p>
    </div>
  </div>
  <button
    type="button"
    id="toggleFormSidebarBtn"
    class="px-3 py-1.5 rounded-lg bg-teal-700 text-white text-xs font-semibold hover:bg-teal-800 cursor-pointer shrink-0"
    aria-expanded="false"
    aria-controls="formSidebar">
    Menu Form
  </button>
</div>

<!-- Overlay Mobile -->
<div id="formSidebarOverlay" class="fixed inset-0 z-40 bg-slate-900/50 hidden lg:hidden"></div>

<!-- Tombol Buka Kembali saat Sidebar di-Collapse di Desktop -->
<button
  type="button"
  id="reopenFormSidebarBtn"
  class="hidden fixed left-3 top-4 z-30 items-center gap-2 rounded-xl bg-white/95 border border-slate-300 shadow-md px-3 py-2 text-xs font-bold text-slate-800 hover:bg-teal-50 hover:border-teal-400 cursor-pointer"
  title="Buka Navigasi Formulir">
  <span>&rarr;</span>
  <span>Navigasi Form</span>
</button>

<!-- Side Navbar -->
<aside
  id="formSidebar"
  data-open="false"
  data-collapsed="false"
  class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200 flex flex-col transition-all duration-200 -translate-x-full lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:shrink-0 overflow-hidden">
  
<!-- Header Sidebar: Tombol Tutup (3 Garis) + Judul -->
<div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between gap-2">
  <div class="min-w-0">
    <p class="text-[11px] font-semibold uppercase tracking-wider text-teal-700 truncate">RSUD Sayang Rakyat</p>
    <h2 class="text-sm font-bold text-slate-900 truncate">Navigasi Formulir</h2>
  </div>
  <button
    type="button"
    id="closeFormSidebarBtn"
    class="p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg border border-slate-200 cursor-pointer shrink-0"
    title="Tutup / Kecilkan Sidebar"
    aria-label="Tutup / Kecilkan Sidebar"
  >
    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
      <path fill-rule="evenodd" d="M3 5.5A.75.75 0 013.75 4.75h12.5a.75.75 0 010 1.5H3.75A.75.75 0 013 5.5zm0 4.5a.75.75 0 01.75-.75h12.5a.75.75 0 010 1.5H3.75A.75.75 0 013 10zm.75 3.75a.75.75 0 000 1.5h12.5a.75.75 0 000-1.5H3.75z" clip-rule="evenodd" />
    </svg>
  </button>
</div>

<!-- Div Terpisah: Logo Fit Kiri-Kanan Navbar -->
<div class="w-full h-40 px-4 py-2 border-b border-slate-200 bg-white flex items-center justify-center">
  <img
    src="../9119.jpg"
    alt="Logo RSUD Sayang Rakyat"
    class="w-full h-full object-contain block"
    onerror="this.parentElement.classList.add('hidden')"
  />
</div>

  <!-- Daftar Laman Form -->
  <nav class="flex-1 overflow-y-auto p-3 space-y-1.5" aria-label="Daftar Form Asesmen">
    <?php foreach ($forms as $i => $form):
      $isActive = ($i === $activeIndex);
      $itemClass = $isActive
        ? 'bg-teal-700 text-white border-teal-700 shadow-sm'
        : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50 hover:border-slate-300';
      $codeClass = $isActive ? 'text-teal-100' : 'text-slate-400';
    ?>
      <a
        href="<?= htmlspecialchars($form['file']) ?>"
        class="sidebar-nav-link block rounded-xl border px-3 py-2.5 transition <?= $itemClass ?>">
        <div class="flex items-center justify-between gap-2">
          <span class="text-xs font-bold truncate"><?= ($i + 1) . '. ' . htmlspecialchars($form['title']) ?></span>
          <?php if ($isActive): ?>
            <span class="text-[10px] font-semibold bg-white/20 px-1.5 py-0.5 rounded">Aktif</span>
          <?php endif; ?>
        </div>
        <span class="block font-mono text-[10px] mt-0.5 truncate <?= $codeClass ?>">
          <?= htmlspecialchars($form['code']) ?>
        </span>
      </a>
    <?php endforeach; ?>
  </nav>

  <!-- Info Section Aktif -->
  <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-200 text-[11px] text-slate-600 flex items-center justify-between">
    <span>Laman <?= ($activeIndex + 1) ?> / <?= $totalForms ?></span>
    <span id="sidebarSectionIndicator" class="font-semibold text-teal-700">Form Aktif</span>
  </div>
</aside>