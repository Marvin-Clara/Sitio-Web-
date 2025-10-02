<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$error = '';
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($password !== $password2) {
        $error = "Las contraseñas no coinciden.";
    } else {
        // Verificar si ya existe el nombre de usuario
        $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE nombre = ?");
        $stmt->bind_param("s", $nombre);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user) {
            $error = "El nombre de usuario ya está en uso.";
        } else {
            $pass_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $nombre, $pass_hash);
            if ($stmt->execute()) {
                $mensaje = "Usuario registrado correctamente. <a href='login.php'>Inicia sesión</a>.";
            } else {
                $error = "Error al registrar el usuario: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Registrarse</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(to right, #6a11cb, #2575fc);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
}
.card-registro {
    background: rgba(255,255,255,0.1);
    padding: 2rem;
    border-radius: 15px;
    width: 100%;
    max-width: 450px;
    backdrop-filter: blur(10px);
    text-align: center;
}
.form-control {
    border-radius: 50px;
    margin-bottom: 1rem;
    padding: 0.75rem 1rem;
}
.btn-registro {
    border-radius: 50px;
    padding: 0.75rem 1rem;
    width: 100%;
    font-weight: bold;
    background: #ff512f;
    background: linear-gradient(to right, #ff512f, #dd2476);
    border: none;
    color: #fff;
}
</style>
</head>
<body>

<div class="card-registro">
    <h2>Registrarse</h2>

    <?php if($mensaje): ?>
        <div class="alert alert-success"><?=$mensaje?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-danger"><?=$error?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="nombre" class="form-control" placeholder="Nombre de Usuario" required>
        <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
        <input type="password" name="password2" class="form-control" placeholder="Repetir Contraseña" required>
        <button type="submit" class="btn btn-registro">Registrarse</button>
    </form>
    <div class="mt-3">
        <a href="login.php" style="color:#fff;text-decoration:underline;">Volver al login</a>
    </div>
</div>

</body>
</html>


