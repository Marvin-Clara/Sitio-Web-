<?php
require_once __DIR__ . '/../config/functions.php';
require_login();
require_role('admin');
require_once __DIR__ . '/../config/db.php';

// listar
$res = $conn->query("SELECT * FROM canchas ORDER BY id DESC");
$canchas = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Admin - Canchas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Gestionar Canchas</h3>
  <a class="btn btn-primary mb-3" href="canchas_action.php?action=new">Nueva Cancha</a>
  <table class="table">
    <thead><tr><th>ID</th><th>Nombre</th><th>Tipo</th><th>Precio</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach($canchas as $c): ?>
      <tr>
        <td><?=$c['id']?></td>
        <td><?=htmlspecialchars($c['nombre'])?></td>
        <td><?=$c['tipo']?></td>
        <td>Q<?=number_format($c['precio'],2)?></td>
        <td><?=$c['estado']?></td>
        <td>
          <a class="btn btn-sm btn-warning" href="canchas_action.php?action=edit&id=<?=$c['id']?>">Editar</a>
          <a class="btn btn-sm btn-danger" href="canchas_action.php?action=delete&id=<?=$c['id']?>" onclick="return confirm('Eliminar?')">Eliminar</a>
        </td>
      </tr>
    <?php endforeach;?>
    </tbody>
  </table>
  <a href="dashboard.php" class="btn btn-link">Volver</a>
</div>
</body>
</html>