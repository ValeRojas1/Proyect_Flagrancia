<?php
$errors = $_SESSION['form_errors'] ?? [];
$old    = $_SESSION['form_old']    ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);

$fiscalias = ['1 FISCALIA','2 FISCALIA','3 FISCALIA','4 FISCALIA'];
$despachos = ['1 D','2 D','3 D','4 D'];

// Valores recuperados
$oProceso     = $old['proceso_inmediato'] ?? 'NO ARCHIVADO';
$oForm        = $old['formalizacion']     ?? 'NO';
$oBloque      = $old['bloque_seleccionado'] ?? '';

$v = fn(string $k, string $d = '') => htmlspecialchars($old[$k] ?? $d);

// Estado inicial de los toggles
$isArchivado   = $oProceso === 'ARCHIVADO';
$isFormalizado = $oForm === 'SI';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Nuevo Caso</h1>
    <p class="page-subtitle">Registro individual de caso de flagrancia</p>
  </div>
  <a href="index.php?view=listar" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Volver al listado
  </a>
</div>

<?php if ($errors): ?>
<div class="alert alert-danger">
  <i class="bi bi-exclamation-circle-fill"></i>
  <span>Hay errores en el formulario. Por favor corrígelos antes de continuar.</span>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <span class="card-title"><i class="bi bi-folder2-open"></i>Datos del Caso</span>
  </div>
  <div class="card-body">
    <form id="carpetaForm" method="POST" action="index.php?action=guardar" novalidate>

      <!-- ══ Sección 1: Identificación ══════════════════════════ -->
      <div class="form-section">
        <div class="form-section-title"><i class="bi bi-card-text"></i>Identificación</div>
        <div class="grid grid-2">

          <div class="form-group">
            <label class="form-label" for="nro_carpeta">N° Caso / Carpeta Fiscal <span class="req">*</span></label>
            <input id="nro_carpeta" type="text" name="nro_carpeta"
              class="form-control <?= isset($errors['nro_carpeta']) ? 'is-invalid' : '' ?>"
              placeholder="Ej: 2024-001-F1" value="<?= $v('nro_carpeta') ?>">
            <?php if (isset($errors['nro_carpeta'])): ?>
              <div class="invalid-feedback"><i class="bi bi-x-circle"></i><?= $errors['nro_carpeta'] ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label class="form-label" for="fiscal_responsable">Fiscal Responsable <span class="req">*</span></label>
            <input id="fiscal_responsable" type="text" name="fiscal_responsable"
              class="form-control <?= isset($errors['fiscal_responsable']) ? 'is-invalid' : '' ?>"
              placeholder="Nombre completo" value="<?= $v('fiscal_responsable') ?>">
            <?php if (isset($errors['fiscal_responsable'])): ?>
              <div class="invalid-feedback"><i class="bi bi-x-circle"></i><?= $errors['fiscal_responsable'] ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label class="form-label" for="fiscalia">Fiscalía <span class="req">*</span></label>
            <select id="fiscalia" name="fiscalia"
              class="form-control <?= isset($errors['fiscalia']) ? 'is-invalid' : '' ?>">
              <option value="">— Seleccionar —</option>
              <?php foreach ($fiscalias as $f): ?>
                <option value="<?= $f ?>" <?= $v('fiscalia') === $f ? 'selected' : '' ?>><?= $f ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label" for="despacho">Despacho <span class="req">*</span></label>
            <select id="despacho" name="despacho"
              class="form-control <?= isset($errors['despacho']) ? 'is-invalid' : '' ?>">
              <option value="">— Seleccionar —</option>
              <?php foreach ($despachos as $d): ?>
                <option value="<?= $d ?>" <?= $v('despacho') === $d ? 'selected' : '' ?>><?= $d ?></option>
              <?php endforeach; ?>
            </select>
          </div>

        </div>
      </div>

      <!-- ══ Sección 2: Fecha ════════════════════════════════════ -->
      <div class="form-section">
        <div class="form-section-title"><i class="bi bi-calendar3"></i>Fecha del Caso</div>
        <div class="fecha-grid">
          <div class="form-group">
            <label class="form-label" for="fecha_dia">Día <span class="req">*</span></label>
            <input id="fecha_dia" type="number" name="fecha_dia" min="1" max="31"
              class="form-control <?= isset($errors['fecha_dia']) ? 'is-invalid' : '' ?>"
              placeholder="DD" value="<?= $v('fecha_dia') ?>">
            <div class="invalid-feedback" <?= isset($errors['fecha_dia']) ? '' : 'style="display:none"' ?>>
              <i class="bi bi-x-circle"></i><?= $errors['fecha_dia'] ?? 'Día inválido.' ?>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="fecha_mes">Mes <span class="req">*</span></label>
            <input id="fecha_mes" type="number" name="fecha_mes" min="1" max="12"
              class="form-control <?= isset($errors['fecha_mes']) ? 'is-invalid' : '' ?>"
              placeholder="MM" value="<?= $v('fecha_mes') ?>">
            <div class="invalid-feedback" <?= isset($errors['fecha_mes']) ? '' : 'style="display:none"' ?>>
              <i class="bi bi-x-circle"></i><?= $errors['fecha_mes'] ?? 'Mes inválido.' ?>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="fecha_anio">Año <span class="req">*</span></label>
            <input id="fecha_anio" type="number" name="fecha_anio" min="1900" max="2100"
              class="form-control <?= isset($errors['fecha_anio']) ? 'is-invalid' : '' ?>"
              placeholder="AAAA" value="<?= $v('fecha_anio') ?>">
            <div class="invalid-feedback" <?= isset($errors['fecha_anio']) ? '' : 'style="display:none"' ?>>
              <i class="bi bi-x-circle"></i><?= $errors['fecha_anio'] ?? 'Año inválido.' ?>
            </div>
          </div>
        </div>
      </div>

      <!-- ══ Sección 3: Delito ═══════════════════════════════════ -->
      <div class="form-section">
        <div class="form-section-title"><i class="bi bi-exclamation-octagon"></i>Delito</div>
        <div class="form-group">
          <label class="form-label" for="delito">Descripción del delito <span class="req">*</span></label>
          <textarea id="delito" name="delito" rows="2"
            class="form-control <?= isset($errors['delito']) ? 'is-invalid' : '' ?>"
            placeholder="Descripción del delito"><?= $v('delito') ?></textarea>
          <?php if (isset($errors['delito'])): ?>
            <div class="invalid-feedback"><i class="bi bi-x-circle"></i><?= $errors['delito'] ?></div>
          <?php endif; ?>
        </div>
      </div>

      <!-- ══ Sección 4: Proceso Inmediato (toggle) ══════════════ -->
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
        <!-- Hidden input: valor real enviado al servidor -->
        <input type="hidden" name="proceso_inmediato" id="proceso_inmediato"
          value="<?= htmlspecialchars($oProceso) ?>">
        <?php if (isset($errors['proceso_inmediato'])): ?>
          <div class="invalid-feedback" style="margin-top:8px;display:flex">
            <i class="bi bi-x-circle"></i><?= $errors['proceso_inmediato'] ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- ══ Sección 5: Formalización (toggle, condicional) ═════ -->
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
          <!-- Hidden input -->
          <input type="hidden" name="formalizacion" id="formalizacion"
            value="<?= htmlspecialchars($oForm) ?>">
          <?php if (isset($errors['formalizacion'])): ?>
            <div class="invalid-feedback" style="margin-top:8px;display:flex">
              <i class="bi bi-x-circle"></i><?= $errors['formalizacion'] ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- ══ Sección 6: Selector de bloque (solo si formalizado) ═ -->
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

      <!-- ══ Sección 7: Prisión Preventiva (solo si bloque=prision) ═ -->
      <div class="cond-section <?= $oBloque === 'prision' ? 'visible' : '' ?>" id="sec-prision">
        <div class="form-section">
          <div class="form-section-title"><i class="bi bi-lock"></i>Prisión Preventiva</div>
          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label" for="prision_fundado_plazo">Fundado — Plazo</label>
              <input id="prision_fundado_plazo" type="text" name="prision_fundado_plazo"
                class="form-control" placeholder="Ej: 9 meses"
                value="<?= $v('prision_fundado_plazo') ?>"
                <?= $oBloque !== 'prision' ? 'disabled' : '' ?>>
            </div>
            <div class="form-group">
              <label class="form-label" for="prision_infundado">Infundado</label>
              <input id="prision_infundado" type="text" name="prision_infundado"
                class="form-control" placeholder="Descripción"
                value="<?= $v('prision_infundado') ?>"
                <?= $oBloque !== 'prision' ? 'disabled' : '' ?>>
            </div>
          </div>
        </div>
      </div>

      <!-- ══ Sección 8: Comparecencia (solo si bloque=comparecencia) ═ -->
      <div class="cond-section <?= $oBloque === 'comparecencia' ? 'visible' : '' ?>" id="sec-comparecencia">
        <div class="form-section">
          <div class="form-section-title"><i class="bi bi-person-check"></i>Comparecencia</div>
          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label" for="comparecencia_fundado">Fundado — Plazo</label>
              <input id="comparecencia_fundado" type="text" name="comparecencia_fundado"
                class="form-control" placeholder="Ej: Con restricciones"
                value="<?= $v('comparecencia_fundado') ?>"
                <?= $oBloque !== 'comparecencia' ? 'disabled' : '' ?>>
            </div>
            <div class="form-group">
              <label class="form-label" for="comparecencia_infundado">Infundado</label>
              <input id="comparecencia_infundado" type="text" name="comparecencia_infundado"
                class="form-control" placeholder="Descripción"
                value="<?= $v('comparecencia_infundado') ?>"
                <?= $oBloque !== 'comparecencia' ? 'disabled' : '' ?>>
            </div>
          </div>
        </div>
      </div>

      <!-- ══ Sección 9: Sentencia (solo si bloque=sentencia) ══════ -->
      <div class="cond-section <?= $oBloque === 'sentencia' ? 'visible' : '' ?>" id="sec-sentencia">
        <div class="form-section">
          <div class="form-section-title"><i class="bi bi-hammer"></i>Sentencia</div>
          <div class="grid grid-2">
            <div class="form-group">
              <label class="form-label" for="sentencia_efectiva">Efectiva</label>
              <input id="sentencia_efectiva" type="text" name="sentencia_efectiva"
                class="form-control" placeholder="Años/descripción"
                value="<?= $v('sentencia_efectiva') ?>"
                <?= $oBloque !== 'sentencia' ? 'disabled' : '' ?>>
            </div>
            <div class="form-group">
              <label class="form-label" for="sentencia_suspendida">Suspendida</label>
              <input id="sentencia_suspendida" type="text" name="sentencia_suspendida"
                class="form-control" placeholder="Años/descripción"
                value="<?= $v('sentencia_suspendida') ?>"
                <?= $oBloque !== 'sentencia' ? 'disabled' : '' ?>>
            </div>
          </div>
        </div>
      </div>

      <!-- ══ Botones ══════════════════════════════════════════════ -->
      <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:8px;border-top:1px solid var(--border)">
        <a href="index.php?view=listar" class="btn btn-secondary">
          <i class="bi bi-x-circle"></i> Cancelar
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check-circle"></i> Guardar Caso
        </button>
      </div>

    </form>
  </div>
</div>