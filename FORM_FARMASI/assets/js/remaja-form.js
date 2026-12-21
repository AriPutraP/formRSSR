(function () {
  const reproChecks = Array.from(document.querySelectorAll('.repro-category-check'));
  const reproPanels = Array.from(document.querySelectorAll('.repro-panel'));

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

    panelEl.querySelectorAll('input[type="text"], textarea').forEach((field) => {
      field.value = '';
    });
  }

  reproChecks.forEach((selectedCb) => {
    selectedCb.addEventListener('change', () => {
      if (selectedCb.checked) {
        reproChecks.forEach((otherCb) => {
          if (otherCb !== selectedCb) {
            otherCb.checked = false;
          }
        });

        const targetPanelId = selectedCb.dataset.reproTarget;
        reproPanels.forEach((panel) => {
          if (panel.id === targetPanelId) {
            panel.classList.remove('hidden');
          } else {
            panel.classList.add('hidden');
            resetPanelInputs(panel);
          }
        });
      } else {
        reproPanels.forEach((panel) => {
          panel.classList.add('hidden');
          resetPanelInputs(panel);
        });
      }
    });
  });

  if (typeof window.initMultiSectionForm === 'function') {
    window.initMultiSectionForm({
      formId: 'remajaForm',
      getSummaryHtml: (form) => {
        const noRm = form.querySelector('[name="no_rm"]')?.value.trim() || '-';
        const namaPasien = form.querySelector('[name="nama_pasien"]')?.value.trim() || '-';
        const petugas = form.querySelector('[name="nama_petugas_asesmen"]')?.value.trim() || '-';

        return `
          <div><strong>No. RM:</strong> ${noRm}</div>
          <div><strong>Nama Remaja:</strong> ${namaPasien}</div>
          <div><strong>Petugas Asesmen:</strong> ${petugas}</div>
        `;
      }
    });
  }
})();