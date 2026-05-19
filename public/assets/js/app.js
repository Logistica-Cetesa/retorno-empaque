// ============================================================
// public/assets/js/app.js  –  Shared helpers
// ============================================================

// ── CSRF token injected by PHP into meta tag ──────────────
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

// ── Materialize init ──────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  M.AutoInit();

  // Sidenav
  const sidenavEls = document.querySelectorAll('.sidenav');
  M.Sidenav.init(sidenavEls, {});

  // Selects
  const selectEls = document.querySelectorAll('select');
  M.FormSelect.init(selectEls, {});

  // Modals
  const modalEls = document.querySelectorAll('.modal');
  M.Modal.init(modalEls, {});

  // Datepickers
  const dateEls = document.querySelectorAll('.datepicker');
  M.Datepicker.init(dateEls, {
    format: 'yyyy-mm-dd',
    i18n: {
      months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
      monthsShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
      weekdays: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
      weekdaysShort: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
      weekdaysAbbrev: ['D', 'L', 'M', 'M', 'J', 'V', 'S'],
      cancel: 'Cancelar',
      clear: 'Limpiar',
      done: 'Aceptar',
    },
    autoClose: true,
    firstDay: 1,
  });

  // Tooltips
  const tooltipEls = document.querySelectorAll('.tooltipped');
  M.Tooltip.init(tooltipEls, {});

  // Flash auto-dismiss
  const flashEls = document.querySelectorAll('.flash-message:not(.flash-persistent)');
  flashEls.forEach(flash => {
    setTimeout(() => flash.style.opacity = '0', 8000);
    setTimeout(() => flash.remove(), 8500);
  });
});

// ── Photo preview ─────────────────────────────────────────
function initFotoPreview(inputId, previewId) {
  const input = document.getElementById(inputId);
  const preview = document.getElementById(previewId);
  if (!input || !preview) return;

  input.addEventListener('change', () => {
    const file = input.files[0];
    if (!file) { preview.classList.remove('visible'); return; }

    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
      M.toast({ html: '⚠️ Solo se permiten imágenes JPG, PNG o WEBP', classes: 'red darken-2', displayLength: 3000 });
      input.value = '';
      preview.classList.remove('visible');
      return;
    }

    const maxMB = 5;
    if (file.size > maxMB * 1024 * 1024) {
      M.toast({ html: `⚠️ La imagen supera ${maxMB} MB`, classes: 'red darken-2', displayLength: 3000 });
      input.value = '';
      preview.classList.remove('visible');
      return;
    }

    const reader = new FileReader();
    reader.onload = (e) => {
      preview.src = e.target.result;
      preview.classList.add('visible');
    };
    reader.readAsDataURL(file);
  });
}

// ── Confirm helper (Styled Modal) ──────────────────────────
let pendingFormId = null;

function confirmAction(formId, message) {
  const modalEl = document.getElementById('confirmModal');
  const msgEl = document.getElementById('confirmModalMessage');
  const confirmBtn = document.getElementById('confirmBtn');

  if (!modalEl || !msgEl || !confirmBtn) {
    // Fallback if modal not present
    if (confirm(message)) {
      document.getElementById(formId).submit();
    }
    return;
  }

  // Set message and store formId
  msgEl.innerText = message;
  pendingFormId = formId;

  // Open modal
  const instance = M.Modal.getInstance(modalEl) || M.Modal.init(modalEl);
  instance.open();

  // Handle confirmation
  confirmBtn.onclick = () => {
    if (pendingFormId) {
      document.getElementById(pendingFormId).submit();
      pendingFormId = null;
    }
    instance.close();
  };
}

// ── Populate modal for editing ────────────────────────────
function populateModal(modalId, fields) {
  const modal = document.getElementById(modalId);
  if (!modal) return;
  Object.entries(fields).forEach(([name, value]) => {
    const el = modal.querySelector(`[name="${name}"]`);
    if (!el) return;
    el.value = value ?? '';
    // Update Materialize floating labels
    if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
      M.updateTextFields();
    }
    if (el.tagName === 'SELECT') {
      const instance = M.FormSelect.getInstance(el);
      if (instance) instance.destroy();
      M.FormSelect.init(el);
    }
  });
}

// ── Table filter (client-side) ────────────────────────────
function filterTable(inputId, tableId) {
  const input = document.getElementById(inputId);
  const table = document.getElementById(tableId);
  if (!input || !table) return;

  input.addEventListener('input', () => {
    const q = input.value.toLowerCase();
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(q) ? '' : 'none';
    });
  });
}

// ── Fetch with CSRF ───────────────────────────────────────
async function csrfFetch(url, options = {}) {
  const headers = options.headers ?? {};
  headers['X-CSRF-Token'] = CSRF_TOKEN;
  return fetch(url, { ...options, headers });
}
