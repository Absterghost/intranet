<?php
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../config/db.php";

requireLogin();
requireRole(['admin']);

$email    = trim($_POST["email"]);
$password = $_POST["password"];
$rol      = $_POST["rol"];

if (!$email || !$password || !$rol) {
    $_SESSION["flash_error"] = "Todos los campos son obligatorios";
    header("Location: usuario_crear.php");
    exit;
}

/* 🔐 HASH REAL */
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios 
        (email, clave, rol, estado, debe_cambiar_clave, fecha_creacion)
        VALUES (?, ?, ?, 1, 0, NOW())";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("sss", $email, $hash, $rol);

if ($stmt->execute()) {
    header("Location: ../usuarios.php");
    exit;
}

$_SESSION["flash_error"] = "Error al crear el usuario";
header("Location: usuario_crear.php");
exit;
