<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conexion->prepare("SELECT id, nombre, password FROM usuarios WHERE nombre = ?");
    $stmt->bind_param("s", $nombre);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['nombre'];
        header('Location: ../cliente/index.php');
        exit;
    } else {
        $error = "Usuario o contraseña incorrecta.";
    }
}
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(to right, #1e3c72, #2a5298);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
.card-login {
    padding: 30px;
    border-radius: 15px;
    background: #ffffffee;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    width: 100%;
    max-width: 400px;
}
.card-login h2 {
    margin-bottom: 20px;
    font-weight: 700;
    color: #1e3c72;
}
.btn-login {
    background: #1e3c72;
    color: white;
    transition: 0.3s;
}
.btn-login:hover {
    background: #2a5298;
    color: white;
}
a {
    text-decoration: none;
}
</style>
</head>
<body>
<div class="card card-login">
    <h2 class="text-center">ReservaSport</h2>

    <?php if(!empty($error)): ?>
        <div class="alert alert-danger"><?=$error?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nombre de Usuario</label>
            <input type="text" name="nombre" class="form-control" placeholder="Tu usuario" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" placeholder="Tu contraseña" required>
        </div>
        <button class="btn btn-login w-100 mb-3">Iniciar Sesión</button>
    </form>

    <div class="text-center">
        <a href="restablecer.php" class="me-3">¿Olvidaste tu contraseña?</a>
        <a href="registrar.php">Registrarse</a>
    </div>
</div>
</body>
</html>




