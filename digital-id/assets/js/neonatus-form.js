(function () {
  const genitaliaChecks = Array.from(document.querySelectorAll('.genitalia-category-check'));
  const genitaliaPanels = Array.from(document.querySelectorAll('.genitalia-panel'));

  function resetPanelInputs(panelEl) {
    panelEl.querySelectorAll('input[type="checkbox"]').forEach((cb) => {
      cb.checked = false;
      if (cb.classList.contains('lain-trigger')) {
        const targetId = cb.dataset.lainTarget;
        const wrap = document.getElementById('wrap_' + targetId);
        const input = document.getElementById(targetId);
        if (wrap) wrap.classList.add('hidden');
        if (input) {
          input.required = false;
          input.value = '';
        }
      }
    });
  }

  genitaliaChecks.forEach((selectedCb) => {
    selectedCb.addEventListener('change', () => {
      if (selectedCb.checked) {
        genitaliaChecks.forEach((otherCb) => {
          if (otherCb !== selectedCb) {
            otherCb.checked = false;
          }
        });

        const targetPanelId = selectedCb.dataset.genitaliaTarget;
        genitaliaPanels.forEach((panel) => {
          if (panel.id === targetPanelId) {
            panel.classList.remove('hidden');
          } else {
            panel.classList.add('hidden');
            resetPanelInputs(panel);
          }
        });
      } else {
        genitaliaPanels.forEach((panel) => {
          panel.classList.add('hidden');
          resetPanelInputs(panel);
        });
      }
    });
  });

  window.initMultiSectionForm({
    formId: 'neonatusForm',
    getSummaryHtml: (form) => {
      const noRm = form.querySelector('[name="no_rm"]')?.value.trim() || '-';
      const namaBayi = form.querySelector('[name="nama_bayi"]')?.value.trim() || '-';
      const petugas = form.querySelector('[name="nama_petugas_asesmen"]')?.value.trim() || '-';

      return `
        <div><strong>No. RM:</strong> ${noRm}</div>
        <div><strong>Nama Neonatus:</strong> ${namaBayi}</div>
        <div><strong>Petugas Asesmen:</strong> ${petugas}</div>
      `;
    }
  });
})();