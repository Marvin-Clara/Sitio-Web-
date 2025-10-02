<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_login();

$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancha_id'], $_POST['fecha'], $_POST['hora'])) {
    $cancha_id = intval($_POST['cancha_id']);
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    // Insertar la reserva
    $stmt = $conexion->prepare("INSERT INTO reservas (usuario_id, cancha_id, fecha, hora, estado) VALUES (?,?,?,?, 'pendiente')");
    $stmt->bind_param("iiss", $uid, $cancha_id, $fecha, $hora);
    $stmt->execute();
    $stmt->close();

    // Redirigir a la lista de reservas
    header("Location: reservas.php");
    exit;
} else {
    // Si no viene POST, volver al listado de canchas
    header("Location: canchas.php");
    exit;
}
