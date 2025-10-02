<?php
include_once __DIR__ . '/../config/functions.php';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>ReservaSport</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/reservasport/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">ReservaSport</a>
    <div>
      <?php if(is_logged()): ?>
        <a class="btn btn-outline-light" href="/reservasport/public/logout.php">Cerrar sesión</a>
      <?php else: ?>
        <a class="btn btn-outline-light" href="login.php">Iniciar sesión</a>
        <a class="btn btn-success" href="register.php">Registrarse</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h1 class="text-center">Bienvenido a ReservaSport</h1>
  <p class="text-center">Reserva tu cancha favorita rápido y seguro.</p>
  <div class="text-center">
    <a href="canchas.php" class="btn btn-primary">Ver canchas</a>
  </div>
</div>
</body>
</html>