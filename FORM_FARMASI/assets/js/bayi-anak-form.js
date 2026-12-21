(function () {
  if (typeof window.initMultiSectionForm !== 'function') return;

  window.initMultiSectionForm({
    formId: 'bayiAnakForm',
    getSummaryHtml: (form) => {
      const noRm = form.querySelector('[name="no_rm"]')?.value.trim() || '-';
      const namaPasien = form.querySelector('[name="nama_pasien"]')?.value.trim() || '-';
      const petugas = form.querySelector('[name="nama_petugas_asesmen"]')?.value.trim() || '-';

      return `
        <div><strong>No. RM:</strong> ${noRm}</div>
        <div><strong>Nama Bayi / Anak:</strong> ${namaPasien}</div>
        <div><strong>Petugas Asesmen:</strong> ${petugas}</div>
      `;
    }
  });
})();