<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_login();

$uid = $_SESSION['user_id'];

// Obtener reservas del usuario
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

// Manejar mensajes
$msg = $_GET['msg'] ?? '';
$alert = '';
if ($msg === 'eliminada') {
    $alert = "<div class='alert alert-success'>Reserva eliminada correctamente.</div>";
} elseif ($msg === 'no_encontrada') {
    $alert = "<div class='alert alert-warning'>No se encontró la reserva.</div>";
} elseif ($msg === 'error') {
    $alert = "<div class='alert alert-danger'>Ocurrió un error al eliminar la reserva.</div>";
}
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Mis Reservas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container mt-4">
    <h2>Mis Reservas</h2>

    <!-- Alert dinámico -->
    <?= $alert; ?>

    <table class="table table-bordered table-striped mt-3 align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cancha</th>
                <th>Tipo</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Precio (Q)</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php if($reservas->num_rows > 0): ?>
                <?php while($reserva = $reservas->fetch_assoc()): ?>
                    <tr>
                        <td><?= $reserva['id']; ?></td>
                        <td><?= htmlspecialchars($reserva['cancha']); ?></td>
                        <td><?= htmlspecialchars($reserva['cancha_tipo']); ?></td>
                        <td><?= $reserva['fecha']; ?></td>
                        <td><?= $reserva['hora']; ?></td>
                        <td><?= number_format($reserva['precio'], 2); ?></td>
                        <td>
                            <?php
                                if($reserva['estado'] === 'confirmada') echo "<span class='text-success fw-bold'>Pagada</span>";
                                elseif($reserva['estado'] === 'pendiente') echo "<span class='text-warning fw-bold'>Pendiente</span>";
                                else echo "<span class='text-danger fw-bold'>No pagada</span>";
                            ?>
                        </td>
                        <td>
                            <?php if($reserva['estado'] === 'pendiente' || $reserva['estado'] === 'no_pagada'): ?>
                                <a href="pagar.php?reserva=<?= $reserva['id']; ?>" class="btn btn-success btn-sm mb-1">Pagar</a>

                                <!-- Modal Trigger -->
                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $reserva['id']; ?>">
                                    Eliminar
                                </button>

                                <!-- Modal -->
                                <div class="modal fade" id="deleteModal<?= $reserva['id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?= $reserva['id']; ?>" aria-hidden="true">
                                  <div class="modal-dialog">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="deleteModalLabel<?= $reserva['id']; ?>">Confirmar Eliminación</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                      </div>
                                      <div class="modal-body">
                                        ¿Deseas eliminar la reserva de <strong><?= htmlspecialchars($reserva['cancha']); ?></strong> el <?= $reserva['fecha']; ?> a las <?= $reserva['hora']; ?>?
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                        <a href="eliminar_reserva.php?id=<?= $reserva['id']; ?>" class="btn btn-danger">Eliminar</a>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                            <?php else: ?>
                                <span class="text-secondary">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center">No tienes reservas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="mt-3">
        <a href="index.php" class="btn btn-primary">Volver al Inicio</a>
    </div>
</div>
</body>
</html>

