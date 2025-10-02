<?php
require_once __DIR__ . '/../config/functions.php';
require_login();
if ($_SESSION['role'] !== 'cliente') {
    header("Location: /reservasport/public/index.php");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Dashboard Cliente</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Hola, <?=htmlspecialchars($_SESSION['name'])?></h3>
  <ul>
    <li><a href="/reservasport/cliente/reservas.php">Mis reservas</a></li>
    <li><a href="/reservasport/public/canchas.php">Ver canchas</a></li>
    <li><a href="/reservasport/public/logout.php">Cerrar sesión</a></li>
  </ul>
</div>
</body>
</html>