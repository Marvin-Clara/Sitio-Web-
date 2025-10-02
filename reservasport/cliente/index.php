<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_login();
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Panel Cliente</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        background: #f2f6fc;
    }
    .card-dashboard {
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
    }
    .card-dashboard:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .welcome-text {
        font-size: 1.5rem;
        margin-bottom: 20px;
    }
    .dashboard-title {
        font-weight: bold;
        color: #fff;
        text-align: center;
        padding: 15px 0;
        background: #0d6efd;
        border-radius: 0.25rem 0.25rem 0 0;
    }
    .card-body {
        text-align: center;
        padding: 30px 20px;
    }
    .card-body i {
        font-size: 2.5rem;
        margin-bottom: 15px;
        color: #0d6efd;
    }
    .logout-btn {
        position: absolute;
        top: 15px;
        right: 15px;
    }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">ReservaSport</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="../config/functions.php?logout=1"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5 text-center">
    <h2 class="welcome-text">¡Bienvenido, <?=$_SESSION['name']?>!</h2>
    <p class="mb-5">Gestiona tus reservas, explora las canchas disponibles y revisa tus pagos desde este panel.</p>

    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card card-dashboard shadow-sm" onclick="window.location.href='reservas.php'">
                <div class="dashboard-title">Mis Reservas</div>
                <div class="card-body">
                    <i class="bi bi-calendar-check"></i>
                    <p>Revisa y administra todas tus reservas activas y pasadas.</p>
                    <a href="reservas.php" class="btn btn-success">Ir a Reservas</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-dashboard shadow-sm" onclick="window.location.href='canchas.php'">
                <div class="dashboard-title">Canchas</div>
                <div class="card-body">
                    <i class="bi bi-house-door"></i>
                    <p>Explora todas las canchas disponibles y realiza nuevas reservas fácilmente.</p>
                    <a href="canchas.php" class="btn btn-info text-white">Ver Canchas</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-dashboard shadow-sm" onclick="window.location.href='pagos_cancelados.php'">
                <div class="dashboard-title" style="background-color:#dc3545;">Pagos Cancelados</div>
                <div class="card-body">
                    <i class="bi bi-x-circle"></i>
                    <p>Consulta tus pagos cancelados y gestionados en un solo lugar.</p>
                    <a href="pagos_cancelados.php" class="btn btn-warning">Ver Pagos</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>


