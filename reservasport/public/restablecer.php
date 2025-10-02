<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($password !== $password2) {
        $error = "Las contraseñas no coinciden.";
    } else {
        // Verificar si existe el usuario
        $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE nombre = ?");
        $stmt->bind_param("s", $nombre);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user) {
            $pass_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conexion->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $pass_hash, $user['id']);
            if ($stmt->execute()) {
                $mensaje = "Contraseña restablecida correctamente. Puedes <a href='login.php'>iniciar sesión</a>.";
            } else {
                $error = "Error al actualizar la contraseña.";
            }
            $stmt->close();
        } else {
            $error = "Usuario no encontrado.";
        }
    }
}
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Restablecer Contraseña</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(to right, #6a11cb, #2575fc);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #fff;
    }
    .card-restablecer {
        background: rgba(255,255,255,0.1);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        width: 100%;
        max-width: 450px;
        backdrop-filter: blur(10px);
        text-align: center;
    }
    .card-restablecer h2 {
        margin-bottom: 1.5rem;
        font-weight: bold;
    }
    .form-control {
        border-radius: 50px;
        margin-bottom: 1rem;
        padding: 0.75rem 1rem;
    }
    .btn-restablecer {
        border-radius: 50px;
        padding: 0.75rem 1rem;
        width: 100%;
        font-weight: bold;
        background: #ff512f;
        background: linear-gradient(to right, #ff512f, #dd2476);
        border: none;
    }
    .links a {
        color: #fff;
        text-decoration: underline;
        margin: 0 5px;
    }
    .alert {
        border-radius: 10px;
    }
</style>
</head>
<body>

<div class="card-restablecer">
    <h2>Restablecer Contraseña</h2>

    <?php if($mensaje): ?>
        <div class="alert alert-success"><?=$mensaje?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-danger"><?=$error?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="nombre" class="form-control" placeholder="Nombre de Usuario" required>
        <input type="password" name="password" class="form-control" placeholder="Nueva Contraseña" required>
        <input type="password" name="password2" class="form-control" placeholder="Repetir Contraseña" required>
        <button type="submit" class="btn btn-restablecer">Restablecer</button>
    </form>

    <div class="links mt-3">
        <a href="login.php">Volver al login</a>
    </div>
</div>

</body>
</html>

