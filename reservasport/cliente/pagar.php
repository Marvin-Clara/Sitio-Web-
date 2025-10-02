<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_login();

$reserva_id = intval($_GET['reserva'] ?? 0);
$uid = $_SESSION['user_id'];

// Obtener datos de la reserva y cancha
$stmt = $conexion->prepare("
    SELECT r.*, c.nombre AS cancha_nombre, c.precio
    FROM reservas r
    JOIN canchas c ON r.cancha_id = c.id
    WHERE r.id = ? AND r.usuario_id = ?
");
$stmt->bind_param("ii", $reserva_id, $uid);
$stmt->execute();
$reserva = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$reserva) die("Reserva no encontrada o no tienes permiso.");

// Procesar pago
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $monto = floatval($_POST['monto']);
    $metodo = $_POST['metodo'] ?? 'simulado';

    // Ajustar nombres legibles para la base de datos y comprobante
    $metodo_text = match($metodo) {
        'tarjeta' => 'Tarjeta de Crédito/Débito',
        'transferencia' => 'Transferencia Bancaria',
        'efectivo' => 'Pago en Efectivo',
        default => $metodo,
    };

    $ref = strtoupper(substr($metodo,0,3)) . '-' . time();

    // Registrar el pago
    $stmt = $conexion->prepare("INSERT INTO pagos (reserva_id,monto,metodo,referencia) VALUES (?,?,?,?)");
    $stmt->bind_param("idss", $reserva_id, $monto, $metodo_text, $ref);

    if ($stmt->execute()) {
        // Actualizar reserva a confirmada
        $stmt2 = $conexion->prepare("UPDATE reservas SET estado='confirmada' WHERE id = ?");
        $stmt2->bind_param("i", $reserva_id);
        $stmt2->execute();
        $stmt2->close();

        $url = "comprobante.php?reserva=$reserva_id&monto=$monto&ref=$ref&cancha=" . urlencode($reserva['cancha_nombre']) . "&fecha=" . $reserva['fecha'] . "&hora=" . $reserva['hora'] . "&metodo=" . urlencode($metodo_text);
        header("Location: $url");
        exit;
    } else {
        $mensaje = "Error al registrar pago.";
    }
}
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Pagar Reserva</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background: #f8f9fa; }
    .card { border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
    .btn-metodo {
        width: 100%;
        margin-bottom: 10px;
        font-weight: bold;
        padding: 12px;
        font-size: 1.05rem;
        border-radius: 10px;
        transition: transform 0.2s, box-shadow 0.2s, filter 0.2s;
    }
    .btn-metodo:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.3); }
    .btn-tarjeta { background-color: #0d6efd; color: #fff; border: none; }
    .btn-transferencia { 
        background-color: #198754; 
        color: #fff; 
        border: none; 
        filter: brightness(1);
    }
    .btn-transferencia:hover { filter: brightness(1.2); }
    .btn-efectivo { 
        background: linear-gradient(90deg, #ffc107, #ffea00); 
        color: #212529; 
        font-weight: bold; 
        border: 2px solid #ffca28; 
        filter: brightness(1);
    }
    .btn-efectivo:hover { 
        background: linear-gradient(90deg, #ffea00, #ffc107); 
        color: #212529;
        filter: brightness(1.2);
    }
</style>
</head>
<body>
<div class="container mt-5">
    <div class="card p-4 mx-auto" style="max-width:500px;">
        <h4 class="text-center mb-3">Pagar Reserva: <span class="text-primary"><?=$reserva['cancha_nombre']?></span></h4>
        <p class="text-center mb-4"><strong>Fecha:</strong> <?=$reserva['fecha']?> | <strong>Hora:</strong> <?=$reserva['hora']?></p>
        <p class="text-center mb-4 display-6"><strong>Q<?=number_format($reserva['precio'],2)?></strong></p>

        <?php if($mensaje): ?>
            <div class="alert alert-danger"><?=$mensaje?></div>
            <a href="reservas.php" class="btn btn-link">Volver a Mis Reservas</a>
        <?php else: ?>
            <form method="post">
                <input type="hidden" name="monto" value="<?=number_format($reserva['precio'],2)?>">
                <div class="mb-3">
                    <label class="form-label">Selecciona el método de pago:</label>
                    <div class="d-grid gap-2">
                        <button type="submit" name="metodo" value="tarjeta" class="btn btn-metodo btn-tarjeta">💳 Tarjeta de Crédito/Débito</button>
                        <button type="submit" name="metodo" value="transferencia" class="btn btn-metodo btn-transferencia">🏦 Transferencia Bancaria</button>
                        <button type="submit" name="metodo" value="efectivo" class="btn btn-metodo btn-efectivo">💵 Pago en Efectivo</button>
                    </div>
                </div>
                <a href="reservas.php" class="btn btn-link w-100 mt-2 text-center">Volver a Mis Reservas</a>
            </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>










