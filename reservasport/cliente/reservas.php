<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_login();

$uid = $_SESSION['user_id'];

// Obtener las reservas del usuario
$stmt = $conexion->prepare("
    SELECT r.id, c.nombre AS cancha, c.tipo AS cancha_tipo, r.fecha, r.hora, r.estado, c.precio
    FROM reservas r
    JOIN canchas c ON r.cancha_id = c.id
    WHERE r.usuario_id = ?
    ORDER BY r.fecha DESC, r.hora DESC
");
$stmt->bind_param("i", $uid);
$stmt->execute();
$reservas = $stmt->get_result();
$stmt->close();

$inicio_path = 'index.php';
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Mis Reservas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        background: #f8f9fa;
    }
    .card-reserva {
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
    }
    .card-reserva:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .estado-pagada { background-color: #198754; color: #fff; padding: 5px 10px; border-radius: 5px; font-weight: bold;}
    .estado-pendiente { background-color: #ffc107; color: #000; padding: 5px 10px; border-radius: 5px; font-weight: bold;}
    .estado-no-pagada { background-color: #dc3545; color: #fff; padding: 5px 10px; border-radius: 5px; font-weight: bold;}
    .card-title { font-weight: bold; }
</style>
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Mis Reservas</h2>

    <div class="row g-4">
        <?php if($reservas->num_rows > 0): ?>
            <?php while($reserva = $reservas->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-reserva shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?=htmlspecialchars($reserva['cancha'])?></h5>
                            <p><i class="bi bi-pin-map-fill"></i> Tipo: <?=$reserva['cancha_tipo']?></p>
                            <p><i class="bi bi-calendar-event"></i> Fecha: <?=$reserva['fecha']?></p>
                            <p><i class="bi bi-clock"></i> Hora: <?=$reserva['hora']?></p>
                            <p><i class="bi bi-currency-quetzal"></i> Precio: Q<?=number_format($reserva['precio'],2)?></p>
                            <p>
                                <?php
                                    if($reserva['estado'] === 'confirmada') echo "<span class='estado-pagada'>Pagada</span>";
                                    elseif($reserva['estado'] === 'pendiente') echo "<span class='estado-pendiente'>Pendiente</span>";
                                    else echo "<span class='estado-no-pagada'>No Pagada</span>";
                                ?>
                            </p>
                            <div class="d-flex justify-content-center gap-2 mt-3">
                                <?php if($reserva['estado'] === 'pendiente'): ?>
                                    <a href="pagar.php?reserva=<?=$reserva['id']?>" class="btn btn-success btn-sm"><i class="bi bi-credit-card"></i> Pagar</a>
                                    <a href="eliminar_reserva.php?id=<?=$reserva['id']?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Deseas eliminar esta reserva?')"><i class="bi bi-trash"></i> Borrar</a>
                                <?php elseif($reserva['estado'] === 'no_pagada'): ?>
                                    <a href="eliminar_reserva.php?id=<?=$reserva['id']?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Deseas eliminar esta reserva?')"><i class="bi bi-trash"></i> Borrar</a>
                                <?php else: ?>
                                    <span class="text-secondary">—</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">No tienes reservas.</div>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-5 text-center">
        <a href="<?=$inicio_path?>" class="btn btn-primary btn-lg"><i class="bi bi-house-door-fill"></i> Volver al Inicio</a>
    </div>
</div>

</body>
</html>





