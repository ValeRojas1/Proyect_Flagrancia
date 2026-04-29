/* ================================================================
   app.js — Flagrancia Sistema
   ================================================================ */

document.addEventListener('DOMContentLoaded', () => {

  // ── Sidebar toggle (mobile) ──────────────────────────────────
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('sidebarToggle');
  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', () => sidebar.classList.toggle('open'));
    document.addEventListener('click', e => {
      if (sidebar.classList.contains('open') &&
          !sidebar.contains(e.target) &&
          e.target !== toggleBtn) {
        sidebar.classList.remove('open');
      }
    });
  }

  // ── Lógica de formulario (nuevo + editar) ────────────────────
  initFormLogic();

  // ── Validación de fecha client-side ─────────────────────────
  validarCamposFecha();

  // ── Drop zone (importar) ─────────────────────────────────────
  initDropZone();

  // ── Auto-dismiss flash alerts ────────────────────────────────
  const flashAlert = document.getElementById('flash-alert');
  if (flashAlert) {
    setTimeout(() => {
      flashAlert.style.transition = 'opacity 0.5s';
      flashAlert.style.opacity = '0';
      setTimeout(() => flashAlert.remove(), 500);
    }, 4000);
  }

  // ── Confirmar eliminar ───────────────────────────────────────
  document.querySelectorAll('[data-confirm]').forEach(btn => {
    btn.addEventListener('click', e => {
      if (!confirm(btn.dataset.confirm || '¿Confirmar acción?')) e.preventDefault();
    });
  });
});

// =================================================================
// LÓGICA DEL FORMULARIO DE CASO
// =================================================================
function initFormLogic() {
  const toggleArchivado   = document.getElementById('toggle_archivado');
  const toggleFormalizado = document.getElementById('toggle_formalizado');
  if (!toggleArchivado) return; // No estamos en el formulario

  const hiddenProceso      = document.getElementById('proceso_inmediato');
  const hiddenFormalizacion = document.getElementById('formalizacion');
  const secFormalizacion   = document.getElementById('sec-formalizacion');
  const secBloqueSelector  = document.getElementById('sec-bloque-selector');
  const bloqueRadios       = document.querySelectorAll('[name="bloque_seleccionado"]');

  // ── Actualizar estado al cambiar Archivado ──────────────────
  function onArchivadoChange() {
    const isArchivado = toggleArchivado.checked;
    hiddenProceso.value = isArchivado ? 'ARCHIVADO' : 'NO ARCHIVADO';
    actualizarLabelToggle('label-archivado', isArchivado, 'ARCHIVADO', 'NO ARCHIVADO');

    if (isArchivado) {
      // Desmarcar y deshabilitar formalizado
      toggleFormalizado.checked = false;
      toggleFormalizado.disabled = true;
      hiddenFormalizacion.value = '';
      actualizarLabelToggle('label-formalizado', false, 'FORMALIZADO', 'NO FORMALIZADO');
      // Ocultar secciones
      ocultarSeccion(secFormalizacion);
      ocultarSeccion(secBloqueSelector);
      limpiarTodosBloques(bloqueRadios);
    } else {
      toggleFormalizado.disabled = false;
      mostrarSeccion(secFormalizacion);
      // Reevaluar estado de formalizado
      onFormalizadoChange();
    }
  }

  // ── Actualizar estado al cambiar Formalizado ────────────────
  function onFormalizadoChange() {
    const isFormalizado = toggleFormalizado.checked;
    hiddenFormalizacion.value = isFormalizado ? 'SI' : 'NO';
    actualizarLabelToggle('label-formalizado', isFormalizado, 'FORMALIZADO', 'NO FORMALIZADO');

    if (isFormalizado) {
      // Archivado no puede estar activo
      toggleArchivado.disabled = true;
      toggleArchivado.checked  = false;
      hiddenProceso.value = 'NO ARCHIVADO';
      actualizarLabelToggle('label-archivado', false, 'ARCHIVADO', 'NO ARCHIVADO');
      mostrarSeccion(secBloqueSelector);
    } else {
      toggleArchivado.disabled = false;
      ocultarSeccion(secBloqueSelector);
      limpiarTodosBloques(bloqueRadios);
    }
  }

  // ── Actualizar al seleccionar un bloque ─────────────────────
  function onBloqueChange() {
    const seleccionado = document.querySelector('[name="bloque_seleccionado"]:checked')?.value;
    ['prision', 'comparecencia', 'sentencia'].forEach(b => {
      const sec = document.getElementById('sec-' + b);
      if (!sec) return;
      if (b === seleccionado) {
        mostrarSeccion(sec);
        sec.querySelectorAll('input,textarea').forEach(el => el.disabled = false);
      } else {
        ocultarSeccion(sec);
        sec.querySelectorAll('input,textarea').forEach(el => {
          el.value = '';
          el.disabled = true;
        });
      }
    });
  }

  // ── Helpers ──────────────────────────────────────────────────
  function mostrarSeccion(el) {
    if (el) el.classList.add('visible');
  }
  function ocultarSeccion(el) {
    if (el) el.classList.remove('visible');
  }
  function limpiarTodosBloques(radios) {
    radios.forEach(r => r.checked = false);
    ['prision', 'comparecencia', 'sentencia'].forEach(b => {
      const sec = document.getElementById('sec-' + b);
      if (!sec) return;
      ocultarSeccion(sec);
      sec.querySelectorAll('input,textarea').forEach(el => {
        el.value = '';
        el.disabled = true;
      });
    });
  }
  function actualizarLabelToggle(labelId, estado, textoOn, textoOff) {
    const el = document.getElementById(labelId);
    if (!el) return;
    el.textContent = estado ? textoOn : textoOff;
    el.classList.toggle('active', estado);
  }

  // ── Bind eventos ─────────────────────────────────────────────
  toggleArchivado.addEventListener('change', onArchivadoChange);
  toggleFormalizado.addEventListener('change', onFormalizadoChange);
  bloqueRadios.forEach(r => r.addEventListener('change', onBloqueChange));

  // ── Estado inicial (para recuperación de errores de form) ────
  onArchivadoChange();
  // Si no está archivado, evaluar formalizado
  if (!toggleArchivado.checked) onFormalizadoChange();
  // Si hay un bloque pre-seleccionado (recuperación o edición), activarlo
  const bloquePreseleccionado = document.querySelector('[name="bloque_seleccionado"]:checked');
  if (bloquePreseleccionado) onBloqueChange();
}

// =================================================================
// VALIDACIÓN DE FECHA (client-side)
// =================================================================
function validarCamposFecha() {
  const campos = [
    { id: 'fecha_dia',  min: 1,    max: 31,   msg: 'Día inválido (1-31).' },
    { id: 'fecha_mes',  min: 1,    max: 12,   msg: 'Mes inválido (1-12).' },
    { id: 'fecha_anio', min: 1900, max: 2100, msg: 'Año inválido.' },
  ];
  campos.forEach(({ id, min, max, msg }) => {
    const input = document.getElementById(id);
    if (!input) return;
    input.addEventListener('blur', () => {
      const val = parseInt(input.value, 10);
      const fb  = input.nextElementSibling;
      const invalid = input.value !== '' && (isNaN(val) || val < min || val > max);
      input.classList.toggle('is-invalid', invalid);
      if (fb?.classList.contains('invalid-feedback')) fb.style.display = invalid ? 'flex' : 'none';
    });
  });
}

// =================================================================
// DROP ZONE (importar)
// =================================================================
function initDropZone() {
  const dropZone  = document.getElementById('dropZone');
  const fileInput = document.getElementById('file-input');
  const fileLabel = document.getElementById('fileLabel');
  if (!dropZone || !fileInput) return;

  dropZone.addEventListener('click', () => fileInput.click());
  dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('dragover'); });
  dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
  dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('dragover');
    if (e.dataTransfer.files.length) {
      fileInput.files = e.dataTransfer.files;
      updateFileLabel(e.dataTransfer.files[0].name);
      document.getElementById('uploadBtn')?.removeAttribute('disabled');
    }
  });
  fileInput.addEventListener('change', () => {
    if (fileInput.files.length) {
      updateFileLabel(fileInput.files[0].name);
      document.getElementById('uploadBtn')?.removeAttribute('disabled');
    }
  });
  function updateFileLabel(name) {
    if (fileLabel) fileLabel.textContent = name;
  }
}
