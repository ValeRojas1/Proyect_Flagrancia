<?php
if (!$carpeta) {
    echo '<div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i>Caso no encontrado.</div>';
    return;
}

$errors = $_SESSION['form_errors'] ?? [];
$old    = $_SESSION['form_old']    ?? $carpeta;
unset($_SESSION['form_errors'], $_SESSION['form_old']);

// Helper
function fvEdit(array $old, string $k, string $default = ''): string {
    return htmlspecialchars($old[$k] ?? $default);
}
$v = fn(string $k, string $def = '') => fvEdit($old, $k, $def);

$fiscalias = ['1 FISCALIA','2 FISCALIA','3 FISCALIA','4 FISCALIA'];
$despachos = ['1 D','2 D','3 D','4 D'];

// Estado del proceso y formalización
$oProceso     = $old['proceso_inmediato'] ?? 'NO ARCHIVADO';
$oForm        = $old['formalizacion']     ?? 'NO';
// Bloque activo: desde sesión (recuperación de errores) o desde DB
$oBloque      = $old['bloque_seleccionado'] ?? \Carpeta::detectarBloque($old);

$isArchivado   = $oProceso === 'ARCHIVADO';
$isFormalizado = $oForm === 'SI';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Editar Caso</h1>
    <p class="page-subtitle">N° <?= htmlspecialchars($carpeta['nro_carpeta']) ?> &mdash; ID <?= $carpeta['id'] ?></p>
  </div>
  <a href="index.php?view=listar" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Volver al listado
  </a>
</div>

<?php if ($errors): ?>
<div class="alert alert-danger">
  <i class="bi bi-exclamation-circle-fill"></i>
  <span>Hay errores en el formulario. Por favor corrígelos.</span>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <span class="card-title"><i class="bi bi-pencil-square"></i>Modificar datos del caso</span>
  </div>
  <div class="card-body">
    <form id="carpetaForm" method="POST" action="index.php?action=actualizar" novalidate>
      <input type="hidden" name="id" value="<?= $carpeta['id'] ?>">

      <!-- ══ Identificación ════════════════════════════════════ -->
      <div class="form-section">
        <div class="form-section-title"><i class="bi bi-card-text"></i>Identificación</div>
        <div class="grid grid-2">
          <div class="form-group">
            <label class="form-label" for="nro_carpeta">N° Caso / Carpeta Fiscal <span class="req">*</span></label>
            <input id="nro_carpeta" type="text" name="nro_carpeta"
              class="form-control <?= isset($errors['nro_carpeta']) ? 'is-invalid' : '' ?>"
              value="<?= $v('nro_carpeta') ?>">
            <?php if (isset($errors['nro_carpeta'])): ?>
              <div class="invalid-feedback"><i class="bi bi-x-circle"></i><?= $errors['nro_carpeta'] ?></div>
            <?php endif; ?>
          </div>
          <div class="form-group">
            <label class="form-label" for="fiscal_responsable">Fiscal Responsable <span class="req">*</span></label>
            <input id="fiscal_responsable" type="text" name="fiscal_responsable"
              class="form-control <?= isset($errors['fiscal_responsable']) ? 'is-invalid' : '' ?>"
              value="<?= $v('fiscal_responsable') ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="fiscalia">Fiscalía <span class="req">*</span></label>
            <select id="fiscalia" name="fiscalia" class="form-control">
              <?php foreach ($fiscalias as $f): ?>
                <option value="<?= $f ?>" <?= $v('fiscalia') === $f ? 'selected' : '' ?>><?= $f ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="despacho">Despacho <span class="req">*</span></label>
            <select id="despacho" name="despacho" class="form-control">
              <?php foreach ($despachos as $d): ?>
                <option value="<?= $d ?>" <?= $v('despacho') === $d ? 'selected' : '' ?>><?= $d ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>

      <!-- ══ Fecha ══════════════════════════════════════════════ -->
      <div class="form-section">
        <div class="form-section-title"><i class="bi bi-calendar3"></i>Fecha del Caso</div>
        <div class="fecha-grid">
          <div class="form-group">
            <label class="form-label" for="fecha_dia">Día <span class="req">*</span></label>
            <input id="fecha_dia" type="number" name="fecha_dia" min="1" max="31"
              class="form-control" value="<?= $v('fecha_dia') ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="fecha_mes">Mes <span class="req">*</span></label>
            <input id="fecha_mes" type="number" name="fecha_mes" min="1" max="12"
              class="form-control" value="<?= $v('fecha_mes') ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="fecha_anio">Año <span class="req">*</span></label>
            <input id="fecha_anio" type="number" name="fecha_anio" min="1900" max="2100"
              class="form-control" value="<?= $v('fecha_anio') ?>">
          </div>
        </div>
      </div>

      <!-- ══ Delito ═════════════════════════════════════════════ -->
      <div class="form-section">
        <div class="form-section-title"><i class="bi bi-exclamation-octagon"></i>Delito</div>
        <div class="form-group">
          <label class="form-label" for="delito">Descripción del delito <span class="req">*</span></label>
          <textarea id="delito" name="delito" rows="2" class="form-control"><?= $v('delito') ?></textarea>
        </div>
      </div>

      <!-- ══ Proceso Inmediato (toggle) ════════════════════════ -->
      <div class="form-section">
        <div class="form-section-title"><i class="bi bi-toggle-on"></i>Proceso Inmediato</div>
        <div class="toggle-row">
          <label class="toggle-switch" for="toggle_archivado">
            <input type="checkbox" id="toggle_archivado"
              <?= $isArchivado ? 'checked' : '' ?>>
            <span class="toggle-slider"></span>
          </label>
          <div class="toggle-info">
            <div class="toggle-title"><i class="bi bi-archive"></i>Archivado</div>
            <div class="toggle-state <?= $isArchivado ? 'active' : '' ?>" id="label-archivado">
              <?= $isArchivado ? 'ARCHIVADO' : 'NO ARCHIVADO' ?>
            </div>
            <div class="toggle-hint">Al activar, se ocultan Formalización y los bloques de resolución.</div>
          </div>
        </div>
        <input type="hidden" name="proceso_inmediato" id="proceso_inmediato"
          value="<?= htmlspecialchars($oProceso) ?>">
      </div>

      <!-- ══ Formalización (toggle, condicional) ═══════════════ -->
      <div class="cond-section <?= !$isArchivado ? 'visible' : '' ?>" id="sec-formalizacion">
        <div class="form-section">
          <div class="form-section-title"><i class="bi bi-file-check"></i>Formalización</div>
          <div class="toggle-row">
            <label class="toggle-switch" for="toggle_formalizado">
              <input type="checkbox" id="toggle_formalizado"
                <?= $isFormalizado ? 'checked' : '' ?>
                <?= $isArchivado   ? 'disabled' : '' ?>>
              <span class="toggle-slider"></span>
            </label>
            <div class="toggle-info">
              <div class="toggle-title"><i class="bi bi-file-text"></i>Formalizado</div>
              <div class="toggle-state <?= $isFormalizado ? 'active' : '' ?>" id="label-formalizado">
                <?= $isFormalizado ? 'FORMALIZADO' : 'NO FORMALIZADO' ?>
              </div>
              <div class="toggle-hint">Al activar, deberás elegir el tipo de resolución aplicable.</div>
            </div>
          </div>
          <input type="hidden" name="formalizacion" id="formalizacion"
            value="<?= htmlspecialchars($oForm) ?>">
          <?php if (isset($errors['formalizacion'])): ?>
            <div class="invalid-feedback" style="margin-top:8px;display:flex">
              <i class="bi bi-x-circle"></i><?= $errors['formalizacion'] ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- ══ Selector de bloque ═════════════════════════════════ -->
      <div class="cond-section <?= $isFormalizado ? 'visible' : '' ?>" id="sec-bloque-selector">
        <div class="form-section">
          <div class="form-section-title"><i class="bi bi-list-check"></i>Tipo de Resolución</div>
          <p class="block-selector-hint">
            <i class="bi bi-info-circle"></i>
            Selecciona el tipo aplicable. <strong>Solo puedes elegir uno.</strong>
          </p>
          <div class="block-selector">
            <div class="block-pill">
              <input type="radio" name="bloque_seleccionado" id="bloque-prision" value="prision"
                <?= $oBloque === 'prision' ? 'checked' : '' ?>>
              <label for="bloque-prision"><i class="bi bi-lock"></i> Prisión Preventiva</label>
            </div>
            <div class="block-pill">
              <input type="radio" name="bloque_seleccionado" id="bloque-comparecencia" value="comparecencia"
                <?= $oBloque === 'comparecencia' ? 'checked' : '' ?>>
              <label for="bloque-comparecencia"><i class="bi bi-person-check"></i> Comparecencia</label>
            </div>
            <div class="block-pill">
              <input type="radio" name="bloque_seleccionado" id="bloque-sentencia" value="sentencia"
                <?= $oBloque === 'sentencia' ? 'checked' : '' ?>>
              <label for="bloque-sentencia"><i class="bi bi-hammer"></i> Sentencia</label>
            </div>
          </div>
          <?php if (isset($errors['bloque_seleccionado'])): ?>
            <div class="invalid-feedback" style="margin-top:8px;display:flex">
              <i class="bi bi-x-circle"></i><?= $errors['bloque_seleccionado'] ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- ══ Prisión Preventiva ══════════════════════════════════ -->
      <div class="cond-section <?= $oBloque === 'prision' ? 'visible' : '' ?>" id="sec-prision">
        <div class="form-section">
          <div class="form-section-title"><i class="bi bi-lock"></i>Prisión Preventiva</div>
          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label" for="prision_fundado_plazo">Fundado — Plazo</label>
              <input id="prision_fundado_plazo" type="text" name="prision_fundado_plazo"
                class="form-control" value="<?= $v('prision_fundado_plazo') ?>"
                <?= $oBloque !== 'prision' ? 'disabled' : '' ?>>
            </div>
            <div class="form-group">
              <label class="form-label" for="prision_infundado">Infundado</label>
              <input id="prision_infundado" type="text" name="prision_infundado"
                class="form-control" value="<?= $v('prision_infundado') ?>"
                <?= $oBloque !== 'prision' ? 'disabled' : '' ?>>
            </div>
          </div>
        </div>
      </div>

      <!-- ══ Comparecencia ══════════════════════════════════════ -->
      <div class="cond-section <?= $oBloque === 'comparecencia' ? 'visible' : '' ?>" id="sec-comparecencia">
        <div class="form-section">
          <div class="form-section-title"><i class="bi bi-person-check"></i>Comparecencia</div>
          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label" for="comparecencia_fundado">Fundado — Plazo</label>
              <input id="comparecencia_fundado" type="text" name="comparecencia_fundado"
                class="form-control" value="<?= $v('comparecencia_fundado') ?>"
                <?= $oBloque !== 'comparecencia' ? 'disabled' : '' ?>>
            </div>
            <div class="form-group">
              <label class="form-label" for="comparecencia_infundado">Infundado</label>
              <input id="comparecencia_infundado" type="text" name="comparecencia_infundado"
                class="form-control" value="<?= $v('comparecencia_infundado') ?>"
                <?= $oBloque !== 'comparecencia' ? 'disabled' : '' ?>>
            </div>
          </div>
        </div>
      </div>

      <!-- ══ Sentencia ══════════════════════════════════════════ -->
      <div class="cond-section <?= $oBloque === 'sentencia' ? 'visible' : '' ?>" id="sec-sentencia">
        <div class="form-section">
          <div class="form-section-title"><i class="bi bi-hammer"></i>Sentencia</div>
          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label" for="sentencia_efectiva">Efectiva</label>
              <input id="sentencia_efectiva" type="text" name="sentencia_efectiva"
                class="form-control" value="<?= $v('sentencia_efectiva') ?>"
                <?= $oBloque !== 'sentencia' ? 'disabled' : '' ?>>
            </div>
            <div class="form-group">
              <label class="form-label" for="sentencia_suspendida">Suspendida</label>
              <input id="sentencia_suspendida" type="text" name="sentencia_suspendida"
                class="form-control" value="<?= $v('sentencia_suspendida') ?>"
                <?= $oBloque !== 'sentencia' ? 'disabled' : '' ?>>
            </div>
          </div>
        </div>
      </div>

      <!-- ══ Botones ════════════════════════════════════════════ -->
      <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:8px;border-top:1px solid var(--border)">
        <a href="index.php?view=listar" class="btn btn-secondary">
          <i class="bi bi-x-circle"></i> Cancelar
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check-circle"></i> Actualizar Caso
        </button>
      </div>

    </form>
  </div>
</div>
