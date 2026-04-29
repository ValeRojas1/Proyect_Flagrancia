<?php
require_once __DIR__ . '/../models/Carpeta.php';
require_once __DIR__ . '/../models/ImportService.php';

class ImportController {

    private string $uploadDir;

    public function __construct() {
        $this->uploadDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR;
    }

    // ----------------------------------------------------------------
    // SUBIR: procesar archivo y redirigir a previsualización
    // ----------------------------------------------------------------
    public function subir(PDO $conexion): void {
        if (empty($_FILES['archivo']['tmp_name'])) {
            $_SESSION['flash'] = ['tipo' => 'danger', 'msg' => 'No se recibió ningún archivo.'];
            header("Location: index.php?view=importar");
            exit;
        }

        $file = $_FILES['archivo'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['xlsx','xls'])) {
            $_SESSION['flash'] = ['tipo' => 'danger', 'msg' => 'Solo se permiten archivos .xlsx o .xls'];
            header("Location: index.php?view=importar");
            exit;
        }

        $destino = $this->uploadDir . 'flagrancia_import_' . session_id() . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $destino)) {
            $_SESSION['flash'] = ['tipo' => 'danger', 'msg' => 'Error al almacenar el archivo.'];
            header("Location: index.php?view=importar");
            exit;
        }

        try {
            $filas  = ImportService::parsear($destino);
            $modelo = new Carpeta($conexion);

            $validas  = [];
            $invalidas = [];

            foreach ($filas as $fila) {
                $errs = ImportService::validarFila($fila, $modelo);
                if (empty($errs)) {
                    $validas[] = $fila;
                } else {
                    $invalidas[] = array_merge($fila, ['errores' => $errs]);
                }
            }

            $_SESSION['import_validas']   = $validas;
            $_SESSION['import_invalidas'] = $invalidas;
            @unlink($destino);

        } catch (\Exception $e) {
            @unlink($destino);
            $_SESSION['flash'] = ['tipo' => 'danger', 'msg' => 'Error leyendo el archivo: ' . $e->getMessage()];
            header("Location: index.php?view=importar");
            exit;
        }

        header("Location: index.php?view=importar_preview");
        exit;
    }

    // ----------------------------------------------------------------
    // CONFIRMAR: insertar filas válidas de la sesión
    // ----------------------------------------------------------------
    public function confirmar(PDO $conexion): void {
        $validas = $_SESSION['import_validas'] ?? [];
        unset($_SESSION['import_validas'], $_SESSION['import_invalidas']);

        if (empty($validas)) {
            $_SESSION['flash'] = ['tipo' => 'warning', 'msg' => 'No hay filas válidas para importar.'];
            header("Location: index.php?view=importar");
            exit;
        }

        try {
            $resultado = (new Carpeta($conexion))->insertarLote($validas);
            $_SESSION['import_resultado'] = $resultado;
        } catch (\Exception $e) {
            $_SESSION['flash'] = ['tipo' => 'danger', 'msg' => 'Error en la transacción: ' . $e->getMessage()];
            header("Location: index.php?view=importar");
            exit;
        }

        header("Location: index.php?view=importar_resultado");
        exit;
    }
}
