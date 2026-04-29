<?php
require_once __DIR__ . '/../models/Carpeta.php';

class CarpetaController {

    // ----------------------------------------------------------------
    // GUARDAR (nuevo caso)
    // ----------------------------------------------------------------
    public function guardar(PDO $conexion): void {
        $model  = new Carpeta($conexion);
        $data   = $_POST;
        $errors = $model->validar($data);

        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_old']    = $data;
            header("Location: index.php?view=form");
            exit;
        }

        try {
            $model->insertar($data);
            $_SESSION['flash'] = ['tipo' => 'success', 'msg' => 'Caso registrado correctamente.'];
        } catch (\Exception $e) {
            $_SESSION['flash'] = ['tipo' => 'danger', 'msg' => 'Error al guardar: ' . $e->getMessage()];
        }
        header("Location: index.php?view=listar");
        exit;
    }

    // ----------------------------------------------------------------
    // ACTUALIZAR (editar caso)
    // ----------------------------------------------------------------
    public function actualizar(PDO $conexion): void {
        $model  = new Carpeta($conexion);
        $data   = $_POST;
        $id     = (int)($data['id'] ?? 0);
        $errors = $model->validar($data);

        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_old']    = $data;
            header("Location: index.php?view=editar&id=$id");
            exit;
        }

        try {
            $model->actualizar($data);
            $_SESSION['flash'] = ['tipo' => 'success', 'msg' => 'Caso actualizado correctamente.'];
        } catch (\Exception $e) {
            $_SESSION['flash'] = ['tipo' => 'danger', 'msg' => 'Error al actualizar: ' . $e->getMessage()];
        }
        header("Location: index.php?view=listar");
        exit;
    }

    // ----------------------------------------------------------------
    // ELIMINAR
    // ----------------------------------------------------------------
    public function eliminar(PDO $conexion): void {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            (new Carpeta($conexion))->eliminar($id);
            $_SESSION['flash'] = ['tipo' => 'success', 'msg' => 'Caso eliminado.'];
        }
        header("Location: index.php?view=listar");
        exit;
    }

    // ----------------------------------------------------------------
    // LISTAR
    // ----------------------------------------------------------------
    public function listar(PDO $conexion): array {
        $filtros = [];
        foreach (['fiscalia','despacho','proceso_inmediato','anio'] as $k) {
            if (!empty($_GET[$k])) $filtros[$k] = $_GET[$k];
        }
        return (new Carpeta($conexion))->listar($filtros);
    }

    // ----------------------------------------------------------------
    // EDITAR: retorna datos del registro
    // ----------------------------------------------------------------
    public function editar(PDO $conexion): ?array {
        $id = (int)($_GET['id'] ?? 0);
        return (new Carpeta($conexion))->buscarPorId($id);
    }

    // ----------------------------------------------------------------
    // DASHBOARD stats
    // ----------------------------------------------------------------
    public function dashboard(PDO $conexion): array {
        return (new Carpeta($conexion))->dashboardStats();
    }
}