<?php
require_once __DIR__ . '/../config/functions.php';
require_login();
require_role('admin');
require_once __DIR__ . '/../config/db.php';

$res = $conn->query("SELECT r.*, u.nombre AS usuario_nombre, c.nombre AS cancha_nombre FROM reservas r JOIN usuarios u ON r.usuario_id = u.id JOIN canchas c ON r.cancha_id = c.id ORDER BY r.fecha DESC, r.hora DESC");
$reservas = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Reservas - Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<div class="container mt-4">
  <h3>Reservas</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Usuario</th><th>Cancha</th><th>Fecha</th><th>Hora</th><th>Duración</th><th>Estado</th></tr></thead>
    <tbody>
      <?php foreach($reservas as $r): ?>
      <tr>
        <td><?=$r['id']?></td>
        <td><?=htmlspecialchars($r['usuario_nombre'])?></td>
        <td><?=htmlspecialchars($r['cancha_nombre'])?></td>
        <td><?=$r['fecha']?></td>
        <td><?=$r['hora']?></td>
        <td><?=$r['duracion']?></td>
        <td><?=$r['estado']?></td>
      </tr>
      <?php endforeach;?>
    </tbody>
  </table>
  <a href="dashboard.php" class="btn btn-link">Volver</a>
</div>
</body>
</html>