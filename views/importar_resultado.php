<?php
$resultado = $_SESSION['import_resultado'] ?? ['ok' => 0, 'errores' => []];
unset($_SESSION['import_resultado']);
$ok      = $resultado['ok'];
$errores = $resultado['errores'];
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Resultado de Importación</h1>
    <p class="page-subtitle">Proceso completado</p>
  </div>
  <div class="page-actions">
    <a href="index.php" class="btn btn-secondary"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="index.php?view=importar" class="btn btn-primary"><i class="bi bi-upload"></i> Nueva Importación</a>
    <a href="index.php?view=listar" class="btn btn-secondary"><i class="bi bi-table"></i> Ver Listado</a>
  </div>
</div>

<!-- Resumen -->
<div class="grid grid-2" style="margin-bottom:24px">
  <div class="kpi-card">
    <div class="kpi-icon success"><i class="bi bi-check-circle"></i></div>
    <div class="kpi-info">
      <div class="kpi-value"><?= $ok ?></div>
      <div class="kpi-label">Casos importados correctamente</div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon danger"><i class="bi bi-x-circle"></i></div>
    <div class="kpi-info">
      <div class="kpi-value"><?= count($errores) ?></div>
      <div class="kpi-label">Registros rechazados</div>
    </div>
  </div>
</div>

<?php if ($ok > 0): ?>
<div class="alert alert-success">
  <i class="bi bi-check-circle-fill"></i>
  <span><strong><?= $ok ?> caso(s)</strong> fueron insertados correctamente en la base de datos dentro de una transacción.</span>
</div>
<?php endif; ?>

<?php if (!empty($errores)): ?>
<div class="alert alert-warning">
  <i class="bi bi-exclamation-triangle-fill"></i>
  <span><strong><?= count($errores) ?> fila(s)</strong> no pudieron importarse por errores de base de datos.</span>
</div>

<div class="card">
  <div class="card-header">
    <span class="card-title"><i class="bi bi-list-x"></i>Detalle de rechazos</span>
  </div>
  <div class="card-body p-0">
    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr><th>Fila Excel</th><th>Motivo del rechazo</th></tr>
        </thead>
        <tbody>
        <?php foreach ($errores as $err): ?>
          <tr class="preview-row-err">
            <td class="muted"><?= htmlspecialchars((string)$err['fila']) ?></td>
            <td style="color:var(--danger)"><?= htmlspecialchars($err['motivo']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if ($ok === 0 && empty($errores)): ?>
<div class="alert alert-info">
  <i class="bi bi-info-circle"></i>
  No se importó ningún registro. Intenta nuevamente con otra importación.
</div>
<?php endif; ?>
