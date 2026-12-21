(function (global) {
  function initMultiSectionForm(options = {}) {
    const {
      formId = 'neonatusForm',
      sectionSelector = '.form-section',
      stepButtonSelector = '.step-btn',
      prevBtnId = 'prevBtn',
      nextBtnId = 'nextBtn',
      openConfirmBtnId = 'openConfirmBtn',
      progressTextId = 'progressText',
      alertId = 'validationAlert',
      modalId = 'confirmModal',
      cancelBtnId = 'cancelSubmitBtn',
      confirmBtnId = 'confirmSubmitBtn',
      summaryId = 'modalSummary',
      getSummaryHtml = null
    } = options;

    const form = document.getElementById(formId);
    if (!form) return;

    const sections = Array.from(form.querySelectorAll(sectionSelector));
    const stepButtons = Array.from(document.querySelectorAll(stepButtonSelector));
    const prevBtn = document.getElementById(prevBtnId);
    const nextBtn = document.getElementById(nextBtnId);
    const openConfirmBtn = document.getElementById(openConfirmBtnId);
    const progressText = document.getElementById(progressTextId);
    const validationAlert = document.getElementById(alertId);

    const confirmModal = document.getElementById(modalId);
    const cancelSubmitBtn = document.getElementById(cancelBtnId);
    const confirmSubmitBtn = document.getElementById(confirmBtnId);
    const modalSummary = document.getElementById(summaryId);

    let currentStep = 0;

    function hideAlert() {
      if (!validationAlert) return;
      validationAlert.classList.add('hidden');
      validationAlert.textContent = '';
    }

    function showAlert(message) {
      if (!validationAlert) return;
      validationAlert.textContent = message;
      validationAlert.classList.remove('hidden');
      validationAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function updateStepUI(index) {
      currentStep = Math.max(0, Math.min(sections.length - 1, index));

      sections.forEach((sec, idx) => {
        sec.classList.toggle('hidden', idx !== currentStep);
      });

      stepButtons.forEach((btn, idx) => {
        const isActive = idx === currentStep;
        btn.className = isActive
          ? 'step-btn text-left px-3 py-2 rounded-xl border border-teal-700 bg-teal-700 text-white text-xs font-medium transition cursor-pointer shadow-sm'
          : 'step-btn text-left px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100 text-xs font-medium transition cursor-pointer';
      });

      if (progressText) {
        progressText.textContent = `Section ${currentStep + 1} dari ${sections.length}`;
      }

      if (prevBtn) {
        prevBtn.disabled = currentStep === 0;
        prevBtn.classList.toggle('opacity-40', currentStep === 0);
        prevBtn.classList.toggle('cursor-not-allowed', currentStep === 0);
      }

      const isLast = currentStep === sections.length - 1;
      if (nextBtn) nextBtn.classList.toggle('hidden', isLast);
      if (openConfirmBtn) openConfirmBtn.classList.toggle('hidden', !isLast);
      hideAlert();
    }

    // Toggle field "Lain-lain" / "Kelainan lain" (berlaku umum untuk form manapun)
    form.querySelectorAll('.lain-trigger').forEach((checkbox) => {
      checkbox.addEventListener('change', () => {
        const targetId = checkbox.dataset.lainTarget;
        const wrap = document.getElementById('wrap_' + targetId);
        const input = document.getElementById(targetId);
        if (!wrap || !input) return;

        if (checkbox.checked) {
          wrap.classList.remove('hidden');
          input.required = true;
          input.focus();
        } else {
          wrap.classList.add('hidden');
          input.required = false;
          input.value = '';
        }
      });
    });

    function validateSection(sectionEl, sectionIndex) {
      const requiredFields = Array.from(sectionEl.querySelectorAll('input[required], textarea[required], select[required]'));
      for (const field of requiredFields) {
        if (field.offsetParent === null) continue;
        if (!String(field.value || '').trim()) {
          const label = field.closest('div')?.querySelector('label')?.innerText.replace('*', '').trim() || field.name;
          return {
            ok: false,
            message: `Section ${sectionIndex + 1}: Field "${label}" tidak boleh kosong.`
          };
        }
      }

      const groups = Array.from(sectionEl.querySelectorAll('[data-required-group]'));
      for (const grp of groups) {
        if (grp.offsetParent === null) continue;
        const checked = grp.querySelectorAll('input[type="checkbox"]:checked').length;
        if (checked === 0) {
          const groupName = grp.dataset.requiredGroup;
          return {
            ok: false,
            message: `Section ${sectionIndex + 1}: Pilih minimal satu opsi pada "${groupName}".`
          };
        }
      }

      return { ok: true, message: '' };
    }

    function validateAllSections() {
      for (let i = 0; i < sections.length; i++) {
        const res = validateSection(sections[i], i);
        if (!res.ok) {
          updateStepUI(i);
          showAlert(res.message);
          return false;
        }
      }
      hideAlert();
      return true;
    }

    stepButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const targetStep = Number(btn.dataset.step);
        updateStepUI(targetStep);
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    });

    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        if (currentStep > 0) {
          updateStepUI(currentStep - 1);
          window.scrollTo({ top: 0, behavior: 'smooth' });
        }
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        const check = validateSection(sections[currentStep], currentStep);
        if (!check.ok) {
          showAlert(check.message);
          return;
        }
        if (currentStep < sections.length - 1) {
          updateStepUI(currentStep + 1);
          window.scrollTo({ top: 0, behavior: 'smooth' });
        }
      });
    }

    if (openConfirmBtn && confirmModal) {
      openConfirmBtn.addEventListener('click', () => {
        if (!validateAllSections()) return;

        if (modalSummary) {
          if (typeof getSummaryHtml === 'function') {
            modalSummary.innerHTML = getSummaryHtml(form);
          } else {
            modalSummary.innerHTML = `<div>Data siap dikirim.</div>`;
          }
        }

        confirmModal.classList.remove('hidden');
        confirmModal.classList.add('flex');
      });
    }

    if (cancelSubmitBtn && confirmModal) {
      cancelSubmitBtn.addEventListener('click', () => {
        confirmModal.classList.add('hidden');
        confirmModal.classList.remove('flex');
      });
    }

    if (confirmSubmitBtn && confirmModal) {
      confirmSubmitBtn.addEventListener('click', () => {
        if (!validateAllSections()) {
          confirmModal.classList.add('hidden');
          confirmModal.classList.remove('flex');
          return;
        }
        form.submit();
      });
    }

    updateStepUI(0);
  }

  global.initMultiSectionForm = initMultiSectionForm;
})(window);