<?php
require_once __DIR__ . '/../config/functions.php';
require_login();
require_role('admin');
require_once __DIR__ . '/../config/db.php';

$res = $conn->query("SELECT id,nombre,email,rol,creado_en FROM usuarios ORDER BY id DESC");
$users = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Usuarios - Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container mt-4">
  <h3>Usuarios</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Creado</th></tr></thead>
    <tbody>
      <?php foreach($users as $u): ?>
      <tr>
        <td><?=$u['id']?></td>
        <td><?=htmlspecialchars($u['nombre'])?></td>
        <td><?=htmlspecialchars($u['email'])?></td>
        <td><?=$u['rol']?></td>
        <td><?=$u['creado_en']?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <a href="dashboard.php" class="btn btn-link">Volver</a>
</div>
</body>
</html>