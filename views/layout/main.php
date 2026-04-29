<?php
// Determinar vista activa para marcar el sidebar
$viewActual = $_GET['view'] ?? '';
$actionActual = $_GET['action'] ?? '';
$usuario = $_SESSION['user']['usuario'] ?? 'admin';

function isActive(string $view): string {
    global $viewActual;
    return $viewActual === $view ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cuadro de Flagrancia — Fiscalía</title>
  <meta name="description" content="Sistema digital de registro y gestión del Cuadro de Flagrancia.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="/flagrancia/public/css/app.css">
</head>
<body>

<!-- ═══════════════════════════════════════════
     SIDEBAR
═══════════════════════════════════════════ -->
<aside id="sidebar">

  <div class="sidebar-logo">
    <div class="logo-icon">F</div>
    <div class="logo-text">
      <div class="logo-title">Cuadro Flagrancia</div>
      <div class="logo-sub">Sistema Fiscal</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">Principal</div>
    <a href="index.php" class="<?= $viewActual === '' ? 'active' : '' ?>">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="nav-section-label">Gestión de Casos</div>
    <a href="index.php?view=form" class="<?= isActive('form') ?>">
      <i class="bi bi-plus-circle"></i> Nuevo Caso
    </a>
    <a href="index.php?view=listar" class="<?= isActive('listar') ?>">
      <i class="bi bi-table"></i> Listado de Casos
    </a>

    <div class="nav-section-label">Excel</div>
    <a href="index.php?view=importar" class="<?= isActive('importar') || isActive('importar_preview') || isActive('importar_resultado') ? 'active' : '' ?>">
      <i class="bi bi-file-earmark-arrow-up"></i> Importar Excel
    </a>
    <a href="index.php?action=exportar_xlsx">
      <i class="bi bi-file-earmark-arrow-down"></i> Exportar Excel
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="user-row">
      <div class="user-avatar"><?= strtoupper(substr($usuario, 0, 1)) ?></div>
      <div>
        <div class="user-name"><?= htmlspecialchars($usuario) ?></div>
        <div class="user-role">Administrador</div>
      </div>
    </div>
    <a href="index.php?action=logout" class="logout-link">
      <i class="bi bi-box-arrow-right"></i> Cerrar sesión
    </a>
  </div>

</aside>

<!-- ═══════════════════════════════════════════
     MAIN WRAPPER
═══════════════════════════════════════════ -->
<div id="main-wrapper">

  <!-- Top bar -->
  <header id="topbar">
    <div class="topbar-left">
      <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
        <i class="bi bi-list"></i>
      </button>
      <nav class="breadcrumb" aria-label="breadcrumb">
        <a href="index.php" class="crumb">Inicio</a>
        <?php if ($viewActual):
          $breadcrumbLabel = match($viewActual) {
            'form'               => 'Nuevo Caso',
            'listar'             => 'Listado de Casos',
            'editar'             => 'Editar Caso',
            'importar'           => 'Importar Excel',
            'importar_preview'   => 'Previsualización',
            'importar_resultado' => 'Resultado Importación',
            default              => ucfirst($viewActual),
          };
        ?>
          <span class="sep">›</span>
          <span class="crumb active"><?= $breadcrumbLabel ?></span>
        <?php endif; ?>
      </nav>
    </div>
    <div class="topbar-right">
      <div class="topbar-user">
        <i class="bi bi-person-circle"></i>&nbsp;
        Bienvenido, <strong><?= htmlspecialchars($usuario) ?></strong>
      </div>
    </div>
  </header>

  <!-- Flash message -->
  <?php if (!empty($_SESSION['flash'])): ?>
  <div id="flash-alert" class="alert alert-<?= $_SESSION['flash']['tipo'] ?>" style="margin:16px 28px 0;">
    <i class="bi bi-<?= $_SESSION['flash']['tipo'] === 'success' ? 'check-circle' : 'exclamation-triangle' ?>"></i>
    <span><?= htmlspecialchars($_SESSION['flash']['msg']) ?></span>
  </div>
  <?php unset($_SESSION['flash']); endif; ?>

  <!-- Page content -->
  <main id="page-content">
    <?php include $contenido; ?>
  </main>

</div><!-- /main-wrapper -->

<script src="/flagrancia/public/js/app.js"></script>
</body>
</html>