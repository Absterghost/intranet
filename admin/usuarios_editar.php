<?php
require_once __DIR__ . "/../config/auth.php";
requireLogin();
requireRole(['admin']);

require_once __DIR__ . "/../config/db.php";

$id = (int)$_GET['id'];

$stmt = $conexion->prepare("SELECT email, rol FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

if (!$usuario) {
    header("Location: ../usuarios.php");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Editar Usuario · Intranet</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php require_once __DIR__ . "/../partials/header.php"; ?>

<div class="container py-4">

    <!-- TÍTULO -->
    <div class="mb-4 text-center">
        <h1 class="fw-bold">Editar Usuario</h1>
        <p class="text-muted fs-5">
            Modifica los datos y permisos del usuario
        </p>
    </div>

    <!-- TARJETA FORMULARIO -->
    <div class="card shadow-sm">
        <div class="card-body">

            <form method="post" action="usuarios_actualizar.php">

                <input type="hidden" name="id" value="<?= $id ?>">

                <!-- EMAIL -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Correo electrónico</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?= htmlspecialchars($usuario['email']) ?>"
                           required>
                </div>

                <!-- CONTRASEÑA -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nueva contraseña
                        <span class="text-muted small">(opcional)</span>
                    </label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Dejar vacío para no cambiar">
                </div>

                <!-- ROL -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Rol</label>
                    <select name="rol" class="form-select" required>
                        <option value="admin" <?= $usuario['rol']=='admin'?'selected':'' ?>>
                            Administrador
                        </option>
                        <option value="supervisor" <?= $usuario['rol']=='supervisor'?'selected':'' ?>>
                            Supervisor
                        </option>
                        <option value="usuario" <?= $usuario['rol']=='usuario'?'selected':'' ?>>
                            Usuario
                        </option>
                    </select>
                </div>

                <!-- BOTONES -->
                <div class="d-flex justify-content-between">
                    <a href="../usuarios.php" class="btn btn-secondary">
                        Volver
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Guardar cambios
                    </button>
                </div>

            </form>

        </div>
    </div>

    <footer class="text-center text-muted mt-5">
        &copy; <?= date("Y") ?> Intranet GTI
    </footer>

</div>

<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
