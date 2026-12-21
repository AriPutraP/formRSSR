(function () {
  // Toggle blok detail multi-input (Mules & Air ketuban)
  document.querySelectorAll('.obgyn-toggle').forEach((checkbox) => {
    checkbox.addEventListener('change', () => {
      const targetId = checkbox.dataset.lainTarget;
      const wrap = document.getElementById(targetId);
      if (!wrap) return;

      const inputs = wrap.querySelectorAll('.toggle-input');
      if (checkbox.checked) {
        wrap.classList.remove('hidden');
        inputs.forEach((inp) => {
          inp.required = true;
        });
      } else {
        wrap.classList.add('hidden');
        inputs.forEach((inp) => {
          inp.required = false;
          inp.value = '';
        });
      }
    });
  });

  if (typeof window.initMultiSectionForm === 'function') {
    window.initMultiSectionForm({
      formId: 'obgynForm',
      getSummaryHtml: (form) => {
        const noRm = form.querySelector('[name="no_rm"]')?.value.trim() || '-';
        const nama = form.querySelector('[name="nama_pasien"]')?.value.trim() || '-';
        const petugas = form.querySelector('[name="nama_petugas_asesmen"]')?.value.trim() || '-';
        return `
          <div><strong>No. RM:</strong> ${noRm}</div>
          <div><strong>Nama Pasien:</strong> ${nama}</div>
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