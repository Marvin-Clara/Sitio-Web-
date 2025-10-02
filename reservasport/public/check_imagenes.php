<?php
require_once __DIR__ . '/../config/db.php'; 


$carpetaImagenes = __DIR__ . '/imagenes/';

// Traer todas las canchas (solo IDs del 6 al 14 si quieres)
$canchas = [];
$res = $conn->query("SELECT id, nombre FROM canchas WHERE id BETWEEN 6 AND 14 ORDER BY id ASC");
while ($row = $res->fetch_assoc()) $canchas[] = $row;
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Verificación de imágenes - ReservaSport</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
  <h2>Verificación de imágenes de canchas</h2>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre de la Cancha</th>
        <th>Imagen</th>
        <th>Estado</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($canchas as $cancha): ?>
        <?php
          $archivo = $carpetaImagenes . $cancha['id'] . ".jpg";
          $urlImagen = "/reservasport/public/imagenes/" . $cancha['id'] . ".jpg";
          $tieneImagen = file_exists($archivo);
        ?>
        <tr>
          <td><?=$cancha['id']?></td>
          <td><?=htmlspecialchars($cancha['nombre'])?></td>
          <td>
            <img src="<?=$tieneImagen ? $urlImagen : '/reservasport/public/imagenes/default.jpg'?>" 
                 alt="Imagen cancha" style="width:100px; height:auto;">
          </td>
          <td>
            <?php if($tieneImagen): ?>
              <span class="text-success">✔️ Imagen encontrada</span>
            <?php else: ?>
              <span class="text-danger">❌ No existe (usando default)</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>

