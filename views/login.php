<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión — Cuadro de Flagrancia</title>
  <meta name="description" content="Acceso al sistema de Cuadro de Flagrancia Fiscal.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="/flagrancia/public/css/app.css">
</head>
<body>

<div class="login-page">
  <div class="login-card">

    <div class="login-logo">
      <div class="login-logo-icon"><i class="bi bi-shield-check"></i></div>
      <div class="login-logo-title">Cuadro de Flagrancia</div>
      <div class="login-logo-sub">Sistema de Gestión Fiscal</div>
    </div>

    <?php if (!empty($error)): ?>
    <div class="alert alert-danger" style="margin-bottom:18px">
      <i class="bi bi-exclamation-triangle-fill"></i>
      <span><?= htmlspecialchars($error) ?></span>
    </div>
    <?php endif; ?>

    <form id="loginForm" method="POST" action="index.php?action=login" novalidate>

      <div class="form-group">
        <label class="form-label" for="login-usuario">
          <i class="bi bi-person" style="margin-right:5px"></i>Usuario
        </label>
        <input
          id="login-usuario"
          type="text"
          name="usuario"
          class="form-control"
          placeholder="Ingresa tu usuario"
          autocomplete="username"
          required
        >
      </div>

      <div class="form-group">
        <label class="form-label" for="login-clave">
          <i class="bi bi-lock" style="margin-right:5px"></i>Contraseña
        </label>
        <input
          id="login-clave"
          type="password"
          name="clave"
          class="form-control"
          placeholder="••••••••"
          autocomplete="current-password"
          required
        >
      </div>

      <button type="submit" class="btn btn-primary login-btn">
        <i class="bi bi-box-arrow-in-right"></i> Ingresar al Sistema
      </button>

    </form>

    <p class="login-footer">Sistema de Registro de Casos por Flagrancia &mdash; Fiscalía</p>
  </div>
</div>

<script src="/flagrancia/public/js/app.js"></script>
</body>
</html>