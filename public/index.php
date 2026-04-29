<?php
session_start();
require_once "../config/database.php";
require_once "../controllers/AuthController.php";
require_once "../controllers/CarpetaController.php";
require_once "../controllers/ImportController.php";
require_once "../controllers/ExportController.php";

$action = $_GET['action'] ?? null;
$view   = $_GET['view']   ?? null;

// ================================================================
// ACCIONES (POST / redirects)
// ================================================================

if ($action === 'login') {
    (new AuthController())->login($conexion);
    exit;
}

if ($action === 'logout') {
    (new AuthController())->logout();
    exit;
}

// Requiere sesión para todas las demás acciones
if (!isset($_SESSION['user'])) {
    include "../views/login.php";
    exit;
}

if ($action === 'guardar') {
    (new CarpetaController())->guardar($conexion);
    exit;
}

if ($action === 'actualizar') {
    (new CarpetaController())->actualizar($conexion);
    exit;
}

if ($action === 'eliminar') {
    (new CarpetaController())->eliminar($conexion);
    exit;
}

if ($action === 'importar') {
    (new ImportController())->subir($conexion);
    exit;
}

if ($action === 'confirmar_importar') {
    (new ImportController())->confirmar($conexion);
    exit;
}

if ($action === 'exportar_xlsx') {
    (new ExportController())->exportarXlsx($conexion);
    exit;
}

if ($action === 'descargar_plantilla') {
    (new ExportController())->descargarPlantilla();
    exit;
}

// ================================================================
// VISTAS (GET)
// ================================================================

$ctrl = new CarpetaController();

if ($view === 'form') {
    $contenido = "../views/carpeta_form.php";
}
elseif ($view === 'listar') {
    $data      = $ctrl->listar($conexion);
    $contenido = "../views/carpeta_list.php";
}
elseif ($view === 'editar') {
    $carpeta   = $ctrl->editar($conexion);
    $contenido = "../views/carpeta_edit.php";
}
elseif ($view === 'importar') {
    $contenido = "../views/importar_form.php";
}
elseif ($view === 'importar_preview') {
    if (empty($_SESSION['import_validas']) && empty($_SESSION['import_invalidas'])) {
        header("Location: index.php?view=importar");
        exit;
    }
    $contenido = "../views/importar_preview.php";
}
elseif ($view === 'importar_resultado') {
    $contenido = "../views/importar_resultado.php";
}
else {
    // Dashboard
    $stats     = $ctrl->dashboard($conexion);
    $contenido = "../views/dashboard.php";
}

include "../views/layout/main.php";