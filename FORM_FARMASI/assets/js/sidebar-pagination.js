(function () {
  const STORAGE_KEY = 'mr36_sidebar_collapsed';
  const sidebar = document.getElementById('formSidebar');
  const overlay = document.getElementById('formSidebarOverlay');
  const openMobileBtn = document.getElementById('toggleFormSidebarBtn');
  const closeBtn = document.getElementById('closeFormSidebarBtn');
  const reopenDesktopBtn = document.getElementById('reopenFormSidebarBtn');
  const indicator = document.getElementById('sidebarSectionIndicator');

  function isDesktop() {
    return window.matchMedia('(min-width: 1024px)').matches;
  }

  function applyMobileState(open) {
    if (!sidebar || !overlay) return;
    sidebar.dataset.open = open ? 'true' : 'false';
    if (open) {
      sidebar.classList.remove('-translate-x-full');
      sidebar.classList.add('translate-x-0');
      overlay.classList.remove('hidden');
    } else {
      sidebar.classList.add('-translate-x-full');
      sidebar.classList.remove('translate-x-0');
      overlay.classList.add('hidden');
    }
    openMobileBtn?.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  function applyDesktopState(collapsed) {
    if (!sidebar || !reopenDesktopBtn) return;
    sidebar.dataset.collapsed = collapsed ? 'true' : 'false';
    if (collapsed) {
      sidebar.classList.add('lg:hidden');
      reopenDesktopBtn.classList.remove('hidden');
      reopenDesktopBtn.classList.add('lg:inline-flex');
    } else {
      sidebar.classList.remove('lg:hidden');
      reopenDesktopBtn.classList.add('hidden');
      reopenDesktopBtn.classList.remove('lg:inline-flex');
    }
  }

  function syncLayout() {
    if (isDesktop()) {
      overlay?.classList.add('hidden');
      const savedCollapsed = localStorage.getItem(STORAGE_KEY) === 'true';
      applyDesktopState(savedCollapsed);
    } else {
      sidebar?.classList.remove('lg:hidden');
      reopenDesktopBtn?.classList.add('hidden');
      reopenDesktopBtn?.classList.remove('lg:inline-flex');
      applyMobileState(false);
    }
  }

  openMobileBtn?.addEventListener('click', () => applyMobileState(true));
  overlay?.addEventListener('click', () => applyMobileState(false));

  closeBtn?.addEventListener('click', () => {
    if (isDesktop()) {
      localStorage.setItem(STORAGE_KEY, 'true');
      applyDesktopState(true);
    } else {
      applyMobileState(false);
    }
  });

  reopenDesktopBtn?.addEventListener('click', () => {
    localStorage.setItem(STORAGE_KEY, 'false');
    applyDesktopState(false);
  });

  document.querySelectorAll('.sidebar-nav-link').forEach((link) => {
    link.addEventListener('click', () => {
      if (!isDesktop()) applyMobileState(false);
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !isDesktop()) {
      applyMobileState(false);
    }
  });

  window.addEventListener('resize', syncLayout);
  syncLayout();

  // Sinkronkan teks section aktif dari #progressText jika ada
  const progressText = document.getElementById('progressText');
  if (progressText && indicator) {
    const syncText = () => {
      indicator.textContent = progressText.textContent.trim() || 'Form Aktif';
    };
    syncText();
    const observer = new MutationObserver(syncText);
    observer.observe(progressText, { childList: true, characterData: true, subtree: true });
  }
})();