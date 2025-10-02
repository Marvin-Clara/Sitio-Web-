<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_login(); 

// Validar que se haya enviado un ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: mis_reservas.php?msg=no_encontrada");
    exit;
}

$reserva_id = (int)$_GET['id'];
$usuario_id = $_SESSION['user_id'];

// Verificar que la reserva pertenezca al usuario
$stmt = $conexion->prepare("SELECT id FROM reservas WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $reserva_id, $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

if ($result->num_rows === 0) {
    // Redirige a mis_reservas si no existe
    header("Location: mis_reservas.php?msg=no_encontrada");
    exit;
}

// Eliminar la reserva
$stmt = $conexion->prepare("DELETE FROM reservas WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $reserva_id, $usuario_id);

if ($stmt->execute()) {
    $stmt->close();
    // Redirige a mis_reservas después de eliminar
    header("Location: mis_reservas.php?msg=eliminada");
    exit;
} else {
    $stmt->close();
    // Si hay error, redirige también a mis_reservas
    header("Location: mis_reservas.php?msg=error");
    exit;
}

