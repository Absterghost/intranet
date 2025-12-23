<?php
require_once __DIR__ . "/../config/auth.php";
requireLogin();
requireRole(['admin']);

require_once __DIR__ . "/../config/db.php";

$id    = (int)$_POST['id'];
$email = $_POST['email'];
$rol   = $_POST['rol'];

$stmt = $conexion->prepare(
    "UPDATE usuarios SET email=?, rol=? WHERE id=?"
);
$stmt->bind_param("ssi", $email, $rol, $id);
$stmt->execute();

header("Location: usuarios.php");
exit;
