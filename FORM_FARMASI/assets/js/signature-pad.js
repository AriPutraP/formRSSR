(function (global) {
  function initSignaturePads(configs = []) {
    const pads = [];

    configs.forEach((cfg) => {
      const canvas = document.getElementById(cfg.canvasId);
      const hiddenInput = document.getElementById(cfg.hiddenInputId);
      if (!canvas || !hiddenInput) return;

      const ctx = canvas.getContext('2d');
      let drawing = false;
      let hasStroke = false;

      function syncCanvasResolution() {
        const rect = canvas.getBoundingClientRect();
        if (rect.width === 0 || rect.height === 0) return;

        const prevData = hasStroke ? canvas.toDataURL('image/png') : null;
        const dpr = Math.max(window.devicePixelRatio || 1, 1);

        canvas.width = Math.round(rect.width * dpr);
        canvas.height = Math.round(rect.height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        ctx.strokeStyle = cfg.strokeColor || '#0f172a';
        ctx.lineWidth = cfg.lineWidth || 2.2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        if (prevData) {
          const img = new Image();
          img.onload = () => {
            ctx.drawImage(img, 0, 0, rect.width, rect.height);
          };
          img.src = prevData;
        }
      }

      function getPoint(e) {
        const rect = canvas.getBoundingClientRect();
        return {
          x: e.clientX - rect.left,
          y: e.clientY - rect.top
        };
      }

      function saveToHidden() {
        hiddenInput.value = hasStroke ? canvas.toDataURL('image/png') : '';
      }

      function clearPad() {
        const rect = canvas.getBoundingClientRect();
        ctx.clearRect(0, 0, rect.width, rect.height);
        hasStroke = false;
        hiddenInput.value = '';
      }

      canvas.addEventListener('pointerdown', (e) => {
        e.preventDefault();
        canvas.setPointerCapture(e.pointerId);
        drawing = true;
        hasStroke = true;
        const pt = getPoint(e);
        ctx.beginPath();
        ctx.moveTo(pt.x, pt.y);
      });

      canvas.addEventListener('pointermove', (e) => {
        if (!drawing) return;
        e.preventDefault();
        const pt = getPoint(e);
        ctx.lineTo(pt.x, pt.y);
        ctx.stroke();
      });

      function endStroke(e) {
        if (!drawing) return;
        drawing = false;
        if (canvas.hasPointerCapture(e.pointerId)) {
          canvas.releasePointerCapture(e.pointerId);
        }
        saveToHidden();
      }

      canvas.addEventListener('pointerup', endStroke);
      canvas.addEventListener('pointercancel', endStroke);

      const clearBtn = document.querySelector(`[data-clear-sig="${cfg.hiddenInputId}"]`);
      if (clearBtn) {
        clearBtn.addEventListener('click', clearPad);
      }

      // Sinkronkan ukuran canvas saat resize atau saat section disembunyikan/ditampilkan
      window.addEventListener('resize', syncCanvasResolution);

      pads.push({
        canvas,
        hiddenInput,
        clear: clearPad,
        refresh: syncCanvasResolution
      });
    });

    // Refresh ukuran canvas ketika tombol section / lanjut diklik (karena section sebelumnya display: none)
    document.querySelectorAll('.step-btn, #nextBtn, #prevBtn').forEach((btn) => {
      btn.addEventListener('click', () => {
        requestAnimationFrame(() => {
          pads.forEach((p) => p.refresh());
        });
      });
    });

    requestAnimationFrame(() => {
      pads.forEach((p) => p.refresh());
    });

    return pads;
  }

  global.initSignaturePads = initSignaturePads;
})(window);