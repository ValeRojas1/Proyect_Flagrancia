<?php
// $stats viene del CarpetaController::dashboard()
$porFiscalia = $stats['porFiscalia'] ?? [];
$porDespacho = $stats['porDespacho'] ?? [];
$tendencia   = $stats['tendencia']   ?? [];

$labelsF = json_encode(array_column($porFiscalia, 'fiscalia'));
$dataF   = json_encode(array_column($porFiscalia, 'c'));
$labelsD = json_encode(array_column($porDespacho, 'despacho'));
$dataD   = json_encode(array_column($porDespacho, 'c'));

$labelsT = json_encode(array_map(fn($r) => $r['mes'].'/'.$r['anio'], $tendencia));
$dataT   = json_encode(array_column($tendencia, 'c'));
?>

<!-- KPIs -->
<div class="page-header">
  <div>
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Resumen general del Cuadro de Flagrancia</p>
  </div>
  <div class="page-actions">
    <a href="index.php?view=form" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nuevo Caso</a>
    <a href="index.php?action=exportar_xlsx" class="btn btn-secondary"><i class="bi bi-file-earmark-excel"></i> Exportar</a>
  </div>
</div>

<div class="grid grid-4" style="margin-bottom:24px">
  <div class="kpi-card">
    <div class="kpi-icon gold"><i class="bi bi-folder2-open"></i></div>
    <div class="kpi-info">
      <div class="kpi-value"><?= $stats['total'] ?></div>
      <div class="kpi-label">Total de Casos</div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon danger"><i class="bi bi-archive"></i></div>
    <div class="kpi-info">
      <div class="kpi-value"><?= $stats['archivados'] ?></div>
      <div class="kpi-label">Archivados</div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon success"><i class="bi bi-play-circle"></i></div>
    <div class="kpi-info">
      <div class="kpi-value"><?= $stats['noArch'] ?></div>
      <div class="kpi-label">No Archivados</div>
    </div>
  </div>
  <div class="kpi-card">
    <div class="kpi-icon info"><i class="bi bi-award"></i></div>
    <div class="kpi-info">
      <div class="kpi-value"><?= $stats['efectivas'] ?></div>
      <div class="kpi-label">Sentencias Efectivas</div>
    </div>
  </div>
</div>

<!-- Gráficos fila 1 -->
<div class="grid grid-2" style="margin-bottom:24px">
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-pie-chart"></i>Proceso Inmediato</span>
    </div>
    <div class="card-body" style="display:flex;justify-content:center;align-items:center;height:280px">
      <canvas id="chartProceso"></canvas>
    </div>
  </div>
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-bar-chart"></i>Casos por Fiscalía</span>
    </div>
    <div class="card-body" style="height:280px">
      <canvas id="chartFiscalia"></canvas>
    </div>
  </div>
</div>

<!-- Gráficos fila 2 -->
<div class="grid grid-2">
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-bar-chart-steps"></i>Casos por Despacho</span>
    </div>
    <div class="card-body" style="height:260px">
      <canvas id="chartDespacho"></canvas>
    </div>
  </div>
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-graph-up"></i>Tendencia Mensual</span>
    </div>
    <div class="card-body" style="height:260px">
      <canvas id="chartTendencia"></canvas>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const GOLD  = '#c9a84c', GOLD2 = '#9f7f2e';
const SUCC  = '#10b981', DANG  = '#ef4444';
const INFO  = '#60a5fa', GREY  = '#1e3a5f';

Chart.defaults.color = '#7a90a8';
Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';

// Proceso Inmediato
new Chart(document.getElementById('chartProceso'), {
  type: 'doughnut',
  data: {
    labels: ['Archivados', 'No Archivados'],
    datasets: [{ data: [<?= $stats['archivados'] ?>, <?= $stats['noArch'] ?>],
      backgroundColor: [DANG, SUCC], borderWidth: 0, hoverOffset: 8 }]
  },
  options: { responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ position:'bottom', labels:{ padding:16, boxWidth:12 } } } }
});

// Por Fiscalía
new Chart(document.getElementById('chartFiscalia'), {
  type: 'bar',
  data: {
    labels: <?= $labelsF ?>,
    datasets: [{ label:'Casos', data: <?= $dataF ?>,
      backgroundColor: GOLD, borderRadius: 6, hoverBackgroundColor: GOLD2 }]
  },
  options: { responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ display:false } },
    scales:{ x:{ grid:{display:false} }, y:{ beginAtZero:true, ticks:{stepSize:1} } } }
});

// Por Despacho
new Chart(document.getElementById('chartDespacho'), {
  type: 'bar',
  data: {
    labels: <?= $labelsD ?>,
    datasets: [{ label:'Casos', data: <?= $dataD ?>,
      backgroundColor: INFO, borderRadius: 6, hoverBackgroundColor: GREY }]
  },
  options: { responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ display:false } },
    scales:{ x:{ grid:{display:false} }, y:{ beginAtZero:true, ticks:{stepSize:1} } } }
});

// Tendencia
new Chart(document.getElementById('chartTendencia'), {
  type: 'line',
  data: {
    labels: <?= $labelsT ?>,
    datasets: [{ label:'Casos', data: <?= $dataT ?>,
      borderColor: GOLD, backgroundColor: 'rgba(201,168,76,0.08)',
      fill: true, tension: 0.4, pointBackgroundColor: GOLD, pointRadius: 4 }]
  },
  options: { responsive:true, maintainAspectRatio:false,
    plugins:{ legend:{ display:false } },
    scales:{ x:{ grid:{display:false} }, y:{ beginAtZero:true, ticks:{stepSize:1} } } }
});
</script>