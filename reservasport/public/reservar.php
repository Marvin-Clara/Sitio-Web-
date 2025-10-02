<?php
require_once __DIR__ . '/../config/functions.php';
require_once __DIR__ . '/../config/db.php';
require_login();

$cancha_id = intval($_GET['cancha'] ?? 0);
$cancha = null;
$stmt = $conn->prepare("SELECT * FROM canchas WHERE id = ?");
$stmt->bind_param("i",$cancha_id);
$stmt->execute();
$cancha = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$cancha) {
    die("Cancha no encontrada.");
}

$messages = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $duracion = intval($_POST['duracion'] ?? 60);

    // Validar solapamiento: buscamos si existe reserva para la misma cancha con solapamiento
    $start = date('Y-m-d H:i:s', strtotime("$fecha $hora"));
    $end = date('Y-m-d H:i:s', strtotime("+$duracion minutes", strtotime($start)));

    $sql = "SELECT * FROM reservas WHERE cancha_id = ? AND estado <> 'cancelada' AND (
        (TIMESTAMP(fecha, hora) < ? AND DATE_ADD(TIMESTAMP(fecha, hora), INTERVAL duracion MINUTE) > ?) OR
        (TIMESTAMP(fecha, hora) >= ? AND TIMESTAMP(fecha, hora) < ?)
    )";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $cancha_id, $end, $start, $start, $end);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $messages[] = "Lo siento, el horario seleccionado se solapa con otra reserva.";
    } else {
        $stmt->close();
        $stmt2 = $conn->prepare("INSERT INTO reservas (usuario_id, cancha_id, fecha, hora, duracion, estado) VALUES (?,?,?,?,?, 'pendiente')");
        $uid = $_SESSION['user_id'];
        $stmt2->bind_param("iisii", $uid, $cancha_id, $fecha, $hora, $duracion);
        if ($stmt2->execute()) {
            $messages[] = "Reserva creada correctamente. Puedes pagarla desde tu panel de usuario.";
            header("Location: /reservasport/cliente/reservas.php");
            exit;
        } else {
            $messages[] = "Error al crear reserva.";
        }
        $stmt2->close();
    }
    $stmt->close();
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Reservar - <?=$cancha['nombre']?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Reservar: <?=htmlspecialchars($cancha['nombre'])?></h3>
  <?php foreach($messages as $m) echo "<div class='alert alert-info'>$m</div>"; ?>
  <form method="post">
    <div class="mb-3">
      <label>Fecha</label>
      <input type="date" name="fecha" class="form-control" required min="<?=date('Y-m-d')?>">
    </div>
    <div class="mb-3">
      <label>Hora</label>
      <input type="time" name="hora" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Duración (minutos)</label>
      <input type="number" name="duracion" class="form-control" value="60" min="30" step="30">
    </div>
    <button class="btn btn-success">Crear reserva</button>
    <a href="canchas.php" class="btn btn-link">Volver</a>
  </form>
</div>
</body>
</html>