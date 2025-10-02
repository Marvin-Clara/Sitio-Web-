<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

// Traer todas las canchas disponibles (IDs del 6 al 14)
$stmt = $conexion->prepare("
    SELECT id, nombre, descripcion, tipo, precio 
    FROM canchas 
    WHERE estado = 'disponible' AND id BETWEEN 6 AND 14 
    ORDER BY nombre
");
$stmt->execute();
$result = $stmt->get_result();

$canchas = [];
while ($row = $result->fetch_assoc()) {
    $canchas[] = $row;
}
$stmt->close();


$baseURL = "reservasport/public/imagenes/"; 
$defaultImage = $baseURL . "default.jpg";
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Canchas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card-img-top {
    height: 200px;
    object-fit: cover;
}
.card {
    border-radius: 10px;
}
</style>
</head>
<body>
<div class="container mt-4">

  <h2 class="text-center mb-4">Canchas Disponibles</h2>
  
  <div class="row">
    <?php foreach($canchas as $cancha): ?>
    <div class="col-md-6 col-lg-4">
      <div class="card mb-4 shadow-sm">
        <?php
          $imgFile = $baseURL . $cancha['id'] . '.jpg';
        ?>
        <img src="<?=$imgFile?>" 
             class="card-img-top" 
             alt="Imagen de <?=htmlspecialchars($cancha['nombre'])?>" 
             onerror="this.src='<?=$defaultImage?>'">
        <div class="card-body">
          <h5 class="card-title"><?=htmlspecialchars($cancha['nombre'])?></h5>
          <p class="card-text"><?=htmlspecialchars($cancha['descripcion'])?></p>
          <p class="card-text">
            <strong>Tipo:</strong> <?=$cancha['tipo']?> — 
            <strong>Precio:</strong> Q<?=$cancha['precio']?>
          </p>
          <?php if(is_logged()): ?>
            <a href="/reservasport/public/reservar.php?cancha=<?=$cancha['id']?>" class="btn btn-primary w-100">Reservar</a>
          <?php else: ?>
            <a href="/reservasport/public/login.php" class="btn btn-outline-primary w-100">Inicia sesión para reservar</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>







