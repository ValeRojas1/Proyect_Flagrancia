<?php
$fiscalias = ['','1 FISCALIA','2 FISCALIA','3 FISCALIA','4 FISCALIA'];
$despachos = ['','1 D','2 D','3 D','4 D'];
$procesos  = ['','ARCHIVADO','NO ARCHIVADO'];

$fF = htmlspecialchars($_GET['fiscalia'] ?? '');
$fD = htmlspecialchars($_GET['despacho'] ?? '');
$fP = htmlspecialchars($_GET['proceso_inmediato'] ?? '');
$fA = htmlspecialchars($_GET['anio'] ?? '');

$mostrarDato = function ($valor): string {
    if ($valor === null || $valor === '') {
        return '<span class="muted">&mdash;</span>';
    }
    return htmlspecialchars((string) $valor);
};
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Listado de Casos</h1>
    <p class="page-subtitle">Total: <strong><?= count($data) ?></strong> caso(s) encontrado(s)</p>
  </div>
  <div class="page-actions">
    <a href="index.php?view=form" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nuevo Caso</a>
    <a href="index.php?action=exportar_xlsx" class="btn btn-secondary"><i class="bi bi-file-earmark-excel"></i> Exportar</a>
  </div>
</div>

<form method="GET" action="index.php" style="margin-bottom:20px">
  <input type="hidden" name="view" value="listar">
  <div class="filters-bar">
    <div class="form-group">
      <label class="form-label">Fiscalia</label>
      <select name="fiscalia" class="form-control">
        <?php foreach ($fiscalias as $f): ?>
          <option value="<?= $f ?>" <?= $fF === $f ? 'selected' : '' ?>><?= $f ?: 'Todas' ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label class="form-label">Despacho</label>
      <select name="despacho" class="form-control">
        <?php foreach ($despachos as $d): ?>
          <option value="<?= $d ?>" <?= $fD === $d ? 'selected' : '' ?>><?= $d ?: 'Todos' ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label class="form-label">Proceso</label>
      <select name="proceso_inmediato" class="form-control">
        <?php foreach ($procesos as $p): ?>
          <option value="<?= $p ?>" <?= $fP === $p ? 'selected' : '' ?>><?= $p ?: 'Todos' ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label class="form-label">Ano</label>
      <input type="number" name="anio" class="form-control" placeholder="Todos" value="<?= $fA ?>" style="width:100px">
    </div>
    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filtrar</button>
    <a href="index.php?view=listar" class="btn btn-secondary btn-sm"><i class="bi bi-x"></i> Limpiar</a>
  </div>
</form>

<div class="card">
  <div class="card-body p-0">
    <div class="table-wrapper">
      <?php if (empty($data)): ?>
        <div style="padding:40px;text-align:center;color:var(--text-muted)">
          <i class="bi bi-inbox" style="font-size:2.5rem;display:block;margin-bottom:12px"></i>
          No se encontraron casos con los filtros seleccionados.
        </div>
      <?php else: ?>
      <table class="data-table">
        <thead>
          <tr>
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
            <th rowspan="2">Acciones</th>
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
        <?php foreach ($data as $i => $d): ?>
          <tr>
            <td class="muted"><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($d['fiscal_responsable']) ?></td>
            <td><span class="badge badge-fiscalia"><?= htmlspecialchars($d['fiscalia']) ?></span></td>
            <td><span class="badge badge-despacho"><?= htmlspecialchars($d['despacho']) ?></span></td>
            <td><strong><?= htmlspecialchars($d['nro_carpeta']) ?></strong></td>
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
            <td>
              <div style="display:flex;gap:6px">
                <a href="index.php?view=editar&id=<?= $d['id'] ?>"
                   class="btn btn-secondary btn-sm btn-icon" title="Editar">
                  <i class="bi bi-pencil"></i>
                </a>
                <form method="POST" action="index.php?action=eliminar" style="display:inline">
                  <input type="hidden" name="id" value="<?= $d['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm btn-icon"
                    title="Eliminar" data-confirm="&iquest;Eliminar este caso? Esta accion no se puede deshacer.">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>
</div>
