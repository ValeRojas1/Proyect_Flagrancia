<?php
// ================================================================
// Seed: crea el usuario admin por defecto.
// Visita esta URL UNA SOLA VEZ y luego elimina este archivo.
// URL: http://localhost/flagrancia/public/seed.php
// ================================================================
session_start();
require_once "../config/database.php";

$usuario = 'admin';
$clave   = 'admin123';
$hash    = password_hash($clave, PASSWORD_BCRYPT);

$stmt = $conexion->prepare("SELECT id FROM usuarios WHERE usuario = ?");
$stmt->execute([$usuario]);
if ($stmt->fetch()) {
    echo "<b>El usuario '{$usuario}' ya existe.</b> No se insertó nada.";
} else {
    $conexion->prepare("INSERT INTO usuarios (usuario, clave) VALUES (?,?)")
             ->execute([$usuario, $hash]);
    echo "<b>Usuario creado.</b><br>";
    echo "Usuario: <code>{$usuario}</code><br>";
    echo "Clave:   <code>{$clave}</code><br><br>";
    echo "<em style='color:red'>Elimina este archivo del servidor.</em>";
}
