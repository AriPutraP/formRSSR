(function () {
  // Toggle blok detail keluarga gangguan jiwa saat "Ada" dicentang
  document.querySelectorAll('.psi-toggle').forEach((checkbox) => {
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
        wrap.querySelectorAll('.toggle-input').forEach((inp) => {
          inp.required = false;
          inp.value = '';
        });
      }
    });
  });

  if (typeof window.initMultiSectionForm === 'function') {
    window.initMultiSectionForm({
      formId: 'psikiatriForm',
      getSummaryHtml: (form) => {
        const noRm = form.querySelector('[name="no_rm"]')?.value.trim() || '-';
        const nama = form.querySelector('[name="nama_pasien"]')?.value.trim() || '-';
        const diag = form.querySelector('[name="diagnosis_medis"]')?.value.trim() || '-';
        const petugas = form.querySelector('[name="nama_petugas_asesmen"]')?.value.trim() || '-';
        return `
          <div><strong>No. RM:</strong> ${noRm}</div>
          <div><strong>Nama Pasien:</strong> ${nama}</div>
          <div><strong>Diagnosis Medis:</strong> ${diag}</div>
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