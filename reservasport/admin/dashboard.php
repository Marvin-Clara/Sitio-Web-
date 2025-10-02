<?php
require_once __DIR__ . '/../config/functions.php';
require_login();
require_role('admin');
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Panel Administrador</h3>
  <ul>
    <li><a href="canchas.php">Gestionar canchas</a></li>
    <li><a href="reservas.php">Reservas</a></li>
    <li><a href="usuarios.php">Usuarios</a></li>
    <li><a href="/reservasport/public/logout.php">Cerrar sesión</a></li>
  </ul>
</div>
</body>
</html>