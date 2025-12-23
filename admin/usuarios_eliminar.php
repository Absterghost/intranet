<?php
require_once __DIR__ . "/../config/auth.php";
requireLogin();
requireRole(['admin']);

require_once __DIR__ . "/../config/db.php";

if (!isset($_GET['id'])) {
    header("Location: usuarios.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$_SESSION['flash'] = "Usuario eliminado correctamente";
header("Location: usuarios.php");
exit;
