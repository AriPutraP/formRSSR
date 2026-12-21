(function () {
  // Toggle blok detail durasi & satuan pengobatan saat "Ya" dicentang
  document.querySelectorAll('.immuno-toggle').forEach((checkbox) => {
    checkbox.addEventListener('change', () => {
      const targetId = checkbox.dataset.lainTarget;
      const wrap = document.getElementById(targetId);
      if (!wrap) return;

      if (checkbox.checked) {
        wrap.classList.remove('hidden');
        wrap.querySelectorAll('.toggle-input').forEach((inp) => {
          inp.required = true;
        });
      } else {
        wrap.classList.add('hidden');
        wrap.querySelectorAll('input[type="checkbox"]').forEach((cb) => {
          cb.checked = false;
        });
        wrap.querySelectorAll('input[type="text"]').forEach((inp) => {
          inp.required = false;
          inp.value = '';
        });
      }
    });
  });

  if (typeof window.initMultiSectionForm === 'function') {
    window.initMultiSectionForm({
      formId: 'immunoForm',
      getSummaryHtml: (form) => {
        const noRm = form.querySelector('[name="no_rm"]')?.value.trim() || '-';
        const nama = form.querySelector('[name="nama_pasien"]')?.value.trim() || '-';
        const diagnosa = form.querySelector('[name="diagnosa"]')?.value.trim() || '-';
        const petugas = form.querySelector('[name="nama_petugas_asesmen"]')?.value.trim() || '-';
        return `
          <div><strong>No. RM:</strong> ${noRm}</div>
          <div><strong>Nama Pasien:</strong> ${nama}</div>
          <div><strong>Diagnosa:</strong> ${diagnosa}</div>
          <div><strong>Petugas Asesmen:</strong> ${petugas}</div>
        `;
      }
    });
  }

  if (typeof window.initSignaturePads === 'function') {
    window.initSignaturePads([
      { canvasId: 'canvas_kepala_ruangan', hiddenInputId: 'sig_kepala_ruangan' },
      { canvasId: 'canvas_petugas_asesmen', hiddenInputId: 'sig_petugas_asesmen' }
    ]);
  }
})();