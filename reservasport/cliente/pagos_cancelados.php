<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_login();

$uid = $_SESSION['user_id'];

// Cancelar pago + reserva
if (isset($_GET['delete']) && intval($_GET['delete']) > 0) {
    $pago_id = intval($_GET['delete']);

    $stmt = $conexion->prepare("
        SELECT r.usuario_id, r.id AS reserva_id
        FROM pagos p
        JOIN reservas r ON p.reserva_id = r.id
        WHERE p.id = ?
    ");
    $stmt->bind_param("i", $pago_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($result && $result['usuario_id'] == $uid) {
        // Cancelar el pago
        $stmt = $conexion->prepare("UPDATE pagos SET estado = 'cancelado' WHERE id = ?");
        $stmt->bind_param("i", $pago_id);
        $stmt->execute();
        $stmt->close();

        // Cancelar la reserva asociada
        $stmt = $conexion->prepare("UPDATE reservas SET estado = 'cancelado' WHERE id = ?");
        $stmt->bind_param("i", $result['reserva_id']);
        $stmt->execute();
        $stmt->close();

        header("Location: pagos.php?msg=cancelado");
        exit;
    }
}

// Obtener pagos activos
$stmt = $conexion->prepare("
    SELECT p.id, r.id AS reserva_id, c.nombre AS cancha, p.monto, p.metodo, p.referencia, r.estado AS estado_reserva, r.fecha, r.hora
    FROM pagos p
    JOIN reservas r ON p.reserva_id = r.id
    JOIN canchas c ON r.cancha_id = c.id
    WHERE r.usuario_id = ? AND p.estado = 'pagado'
    ORDER BY p.id DESC
");
$stmt->bind_param("i", $uid);
$stmt->execute();
$pagos = $stmt->get_result();
$stmt->close();

// Obtener pagos cancelados
$stmt = $conexion->prepare("
    SELECT p.id, r.id AS reserva_id, c.nombre AS cancha, p.monto, p.metodo, p.referencia, r.estado AS estado_reserva
    FROM pagos p
    JOIN reservas r ON p.reserva_id = r.id
    JOIN canchas c ON r.cancha_id = c.id
    WHERE r.usuario_id = ? AND p.estado = 'cancelado'
    ORDER BY p.id DESC
");
$stmt->bind_param("i", $uid);
$stmt->execute();
$pagos_cancelados = $stmt->get_result();
$stmt->close();

$inicio_path = 'index.php';
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Pagos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background: #f2f6fc; }
    .card-section { margin-bottom: 30px; }
    .card-header {
        background-color: #0d6efd;
        color: white;
        font-weight: bold;
        font-size: 1.2rem;
        text-align: center;
    }
    .table tbody tr:nth-child(odd) { background-color: #f8f9fa; }

    /* Badges */
    .badge-pagado { background-color: #198754; color: #fff; font-weight: bold; }
    .badge-cancelado { background-color: #dc3545; color: #fff; font-weight: bold; }

    /* Método de pago colores fila */
    .table-primary { background-color: #cfe2ff !important; }
    .table-success { background-color: #d1e7dd !important; }
    .table-warning { background-color: #fff3cd !important; }
</style>
</head>
<body>
<div class="container mt-4">

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'cancelado'): ?>
        <div class="alert alert-warning text-center">
            ✅ El pago y la reserva fueron cancelados correctamente.
        </div>
    <?php endif; ?>

    <!-- Pagos Registrados -->
    <div class="card card-section shadow-sm">
        <div class="card-header">Pagos Registrados</div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID Pago</th>
                        <th>Reserva ID</th>
                        <th>Cancha</th>
                        <th>Monto (Q)</th>
                        <th>Método</th>
                        <th>Referencia</th>
                        <th>Estado Pago</th>
                        <th>Estado Reserva</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($pagos->num_rows > 0): ?>
                        <?php while($pago = $pagos->fetch_assoc()): ?>
                            <?php
                                $row_class = '';
                                if ($pago['metodo'] == 'tarjeta') $row_class = 'table-primary';
                                elseif ($pago['metodo'] == 'transferencia') $row_class = 'table-success';
                                elseif ($pago['metodo'] == 'efectivo') $row_class = 'table-warning';
                            ?>
                            <tr class="<?=$row_class?>">
                                <td><?=$pago['id']?></td>
                                <td><?=$pago['reserva_id']?></td>
                                <td><?=$pago['cancha']?></td>
                                <td><?=number_format($pago['monto'],2)?></td>
                                <td><?=ucfirst($pago['metodo'])?></td>
                                <td><?=$pago['referencia']?></td>
                                <td><span class="badge badge-pagado">Pagado</span></td>
                                <td>
                                    <?php if($pago['estado_reserva'] == 'confirmada'): ?>
                                        <span class="badge bg-success">Confirmada</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?=$pago['estado_reserva']?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="?delete=<?=$pago['id']?>" 
                                       class="btn btn-sm btn-danger mb-1"
                                       onclick="return confirm('¿Seguro que deseas cancelar este pago y su reserva asociada?')">
                                       Cancelar
                                    </a>
                                    <a href="comprobante.php?reserva=<?=$pago['reserva_id']?>&monto=<?=$pago['monto']?>&ref=<?=$pago['referencia']?>&cancha=<?=urlencode($pago['cancha'])?>&metodo=<?=$pago['metodo']?>" 
                                       target="_blank" class="btn btn-sm btn-primary mb-1">
                                       🖨 Imprimir
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center">No tienes pagos registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagos Cancelados -->
    <div class="card card-section shadow-sm">
        <div class="card-header" style="background-color:#dc3545;">Pagos Cancelados</div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID Pago</th>
                        <th>Reserva ID</th>
                        <th>Cancha</th>
                        <th>Monto (Q)</th>
                        <th>Método</th>
                        <th>Referencia</th>
                        <th>Estado Pago</th>
                        <th>Estado Reserva</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($pagos_cancelados->num_rows > 0): ?>
                        <?php while($pago = $pagos_cancelados->fetch_assoc()): ?>
                            <tr>
                                <td><?=$pago['id']?></td>
                                <td><?=$pago['reserva_id']?></td>
                                <td><?=$pago['cancha']?></td>
                                <td><?=number_format($pago['monto'],2)?></td>
                                <td><?=ucfirst($pago['metodo'])?></td>
                                <td><?=$pago['referencia']?></td>
                                <td><span class="badge badge-cancelado">Cancelado</span></td>
                                <td>
                                    <?php if($pago['estado_reserva'] == 'cancelado'): ?>
                                        <span class="badge bg-danger">Cancelada</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?=$pago['estado_reserva']?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">No tienes pagos cancelados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mb-5">
        <a href="<?=$inicio_path?>" class="btn btn-primary btn-lg">Volver al Inicio</a>
    </div>
</div>
</body>
</html>









