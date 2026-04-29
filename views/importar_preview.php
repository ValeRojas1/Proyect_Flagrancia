<?php
$validas   = $_SESSION['import_validas'] ?? [];
$invalidas = $_SESSION['import_invalidas'] ?? [];
$totalV    = count($validas);
$totalE    = count($invalidas);

$mostrarDato = function ($valor): string {
    if ($valor === null || $valor === '') {
        return '<span class="muted">&mdash;</span>';
    }
    return htmlspecialchars((string) $valor);
};
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Previsualizacion de Importacion</h1>
    <p class="page-subtitle">
      Revisa los datos antes de confirmar.
      <span style="color:var(--success)"><?= $totalV ?> valido(s)</span> ·
      <span style="color:var(--danger)"><?= $totalE ?> con error(es)</span>
    </p>
  </div>
  <div class="page-actions">
    <a href="index.php?view=importar" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Cancelar
    </a>
    <?php if ($totalV > 0): ?>
    <form method="POST" action="index.php?action=confirmar_importar" style="display:inline">
      <button type="submit" class="btn btn-success"
        data-confirm="&iquest;Confirmar la importacion de <?= $totalV ?> caso(s)? Los errores seran omitidos.">
        <i class="bi bi-check-circle"></i> Confirmar Importacion (<?= $totalV ?>)
      </button>
    </form>
    <?php endif; ?>
  </div>
</div>

<?php if ($totalV > 0): ?>
<div class="card" style="margin-bottom:20px">
  <div class="card-header">
    <span class="card-title" style="color:var(--success)">
      <i class="bi bi-check-circle"></i> Filas validas - <?= $totalV ?>
    </span>
  </div>
  <div class="card-body p-0">
    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th rowspan="2">Fila Excel</th>
            <th rowspan="2">N°</th>
            <th rowspan="2">Fiscal Responsable</th>
            <th rowspan="2">Fiscalia</th>
            <th rowspan="2">Despacho</th>
            <th rowspan="2">N° Caso Y/O Carpeta Fiscal</th>
            <th rowspan="2">Fecha</th>
            <th rowspan="2">Delito</th>
            <th rowspan="2">Proceso inmediato</th>
            <th rowspan="2">Formalizacion</th>
            <th colspan="2">Prision Preventiva</th>
            <th colspan="2">Comparecencia</th>
            <th colspan="2">Sentencia</th>
          </tr>
          <tr>
            <th>Fundado (Plazo)</th>
            <th>Infundado</th>
            <th>Fundado (Plazo)</th>
            <th>Infundado</th>
            <th>Efectiva</th>
            <th>Suspendida</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($validas as $idx => $fila): ?>
          <?php $d = $fila['datos']; ?>
          <tr class="preview-row-ok">
            <td class="muted"><?= $fila['fila_excel'] ?></td>
            <td class="muted"><?= $idx + 1 ?></td>
            <td><?= htmlspecialchars($d['fiscal_responsable']) ?></td>
            <td><span class="badge badge-fiscalia"><?= htmlspecialchars($d['fiscalia']) ?></span></td>
            <td><span class="badge badge-despacho"><?= htmlspecialchars($d['despacho']) ?></span></td>
            <td><?= htmlspecialchars($d['nro_carpeta']) ?></td>
            <td class="muted"><?= sprintf('%02d/%02d/%04d', $d['fecha_dia'], $d['fecha_mes'], $d['fecha_anio']) ?></td>
            <td style="min-width:220px;max-width:320px;white-space:normal" title="<?= htmlspecialchars($d['delito']) ?>">
              <?= htmlspecialchars($d['delito']) ?>
            </td>
            <td>
              <?php if ($d['proceso_inmediato'] === 'ARCHIVADO'): ?>
                <span class="badge badge-archivado"><i class="bi bi-archive"></i> Archivado</span>
              <?php else: ?>
                <span class="badge badge-no-archivado"><i class="bi bi-play-circle"></i> No Archivado</span>
              <?php endif; ?>
            </td>
            <td><?= $mostrarDato($d['formalizacion']) ?></td>
            <td><?= $mostrarDato($d['prision_fundado_plazo']) ?></td>
            <td><?= $mostrarDato($d['prision_infundado']) ?></td>
            <td><?= $mostrarDato($d['comparecencia_fundado']) ?></td>
            <td><?= $mostrarDato($d['comparecencia_infundado']) ?></td>
            <td><?= $mostrarDato($d['sentencia_efectiva']) ?></td>
            <td><?= $mostrarDato($d['sentencia_suspendida']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if ($totalE > 0): ?>
<div class="card">
  <div class="card-header">
    <span class="card-title" style="color:var(--danger)">
      <i class="bi bi-exclamation-triangle"></i> Filas con errores - <?= $totalE ?> (no seran importadas)
    </span>
  </div>
  <div class="card-body p-0">
    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th rowspan="2">Fila Excel</th>
            <th rowspan="2">N°</th>
            <th rowspan="2">Fiscal Responsable</th>
            <th rowspan="2">Fiscalia</th>
            <th rowspan="2">Despacho</th>
            <th rowspan="2">N° Caso Y/O Carpeta Fiscal</th>
            <th rowspan="2">Fecha</th>
            <th rowspan="2">Delito</th>
            <th rowspan="2">Proceso inmediato</th>
            <th rowspan="2">Formalizacion</th>
            <th colspan="2">Prision Preventiva</th>
            <th colspan="2">Comparecencia</th>
            <th colspan="2">Sentencia</th>
            <th rowspan="2">Errores detectados</th>
          </tr>
          <tr>
            <th>Fundado (Plazo)</th>
            <th>Infundado</th>
            <th>Fundado (Plazo)</th>
            <th>Infundado</th>
            <th>Efectiva</th>
            <th>Suspendida</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($invalidas as $idx => $fila): ?>
          <?php $d = $fila['datos']; ?>
          <tr class="preview-row-err">
            <td class="muted"><?= $fila['fila_excel'] ?></td>
            <td class="muted"><?= $idx + 1 ?></td>
            <td><?= $mostrarDato($d['fiscal_responsable'] ?? '') ?></td>
            <td><?= $mostrarDato($d['fiscalia'] ?? '') ?></td>
            <td><?= $mostrarDato($d['despacho'] ?? '') ?></td>
            <td><?= $mostrarDato($d['nro_carpeta'] ?? '') ?></td>
            <td>
              <?php if (!empty($d['fecha_dia']) && !empty($d['fecha_mes']) && !empty($d['fecha_anio'])): ?>
                <span class="muted"><?= sprintf('%02d/%02d/%04d', $d['fecha_dia'], $d['fecha_mes'], $d['fecha_anio']) ?></span>
              <?php else: ?>
                <span class="muted">&mdash;</span>
              <?php endif; ?>
            </td>
            <td><?= $mostrarDato($d['delito'] ?? '') ?></td>
            <td><?= $mostrarDato($d['proceso_inmediato'] ?? '') ?></td>
            <td><?= $mostrarDato($d['formalizacion'] ?? '') ?></td>
            <td><?= $mostrarDato($d['prision_fundado_plazo'] ?? '') ?></td>
            <td><?= $mostrarDato($d['prision_infundado'] ?? '') ?></td>
            <td><?= $mostrarDato($d['comparecencia_fundado'] ?? '') ?></td>
            <td><?= $mostrarDato($d['comparecencia_infundado'] ?? '') ?></td>
            <td><?= $mostrarDato($d['sentencia_efectiva'] ?? '') ?></td>
            <td><?= $mostrarDato($d['sentencia_suspendida'] ?? '') ?></td>
            <td>
              <?php foreach ($fila['errores'] as $campo => $msg): ?>
                <div class="err-detail">
                  <i class="bi bi-x-circle"></i>
                  <strong><?= htmlspecialchars($campo) ?>:</strong>&nbsp;<?= htmlspecialchars($msg) ?>
                </div>
              <?php endforeach; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if ($totalV === 0 && $totalE === 0): ?>
<div class="alert alert-warning">
  <i class="bi bi-exclamation-triangle"></i>
  El archivo no contenia datos a partir de la fila 4.
</div>
<?php endif; ?>
