<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';
require_login();


$carpeta_web = '../imagenes/';

// Obtener todas las canchas
$stmt = $conexion->prepare("SELECT * FROM canchas ORDER BY nombre ASC");
$stmt->execute();
$canchas = $stmt->get_result();
$stmt->close();
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Canchas Disponibles</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card-img-top { height: 150px; object-fit: cover; }
.card-body { display: flex; flex-direction: column; }
.estado { font-weight:bold; margin-bottom:5px; }
.estado.disponible { color: green; }
.estado.ocupada { color: red; }
.estado.mantenimiento { color: orange; }
</style>
</head>
<body>
<div class="container mt-4">
    <h2>Canchas Disponibles</h2>
    <div class="row mt-3">
        <?php if($canchas->num_rows > 0): ?>
            <?php while($cancha = $canchas->fetch_assoc()):
                
                $img_file = !empty($cancha['imagen']) ? $carpeta_web . $cancha['imagen'] : '';
                $estado = $cancha['estado'];
            ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <?php if($img_file && file_exists(__DIR__ . '/../imagenes/' . $cancha['imagen'])): ?>
                            <img src="<?=$img_file?>" class="card-img-top" alt="<?=$cancha['nombre']?>">
                        <?php else: ?>
                            <div class="card-img-top bg-secondary text-white d-flex align-items-center justify-content-center" style="height:150px;">Sin imagen</div>
                        <?php endif; ?>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?=$cancha['nombre']?></h5>
                            <p class="card-text mb-1"><strong>Tipo:</strong> <?=$cancha['tipo']?></p>
                            <p class="card-text mb-1"><strong>Precio:</strong> Q<?=number_format($cancha['precio'],2)?></p>
                            <p class="card-text mb-1 estado <?=$estado?>"><?=ucfirst($estado)?></p>
                            <?php if(!empty($cancha['descripcion'])): ?>
                                <p class="card-text"><?=$cancha['descripcion']?></p>
                            <?php endif; ?>

                            <?php if($estado === 'disponible'): ?>
                                <form method="post" action="reservar.php" class="mt-auto">
                                    <input type="hidden" name="cancha_id" value="<?=$cancha['id']?>">
                                    <div class="mb-2">
                                        <input type="date" name="fecha" class="form-control" required>
                                    </div>
                                    <div class="mb-2">
                                        <input type="time" name="hora" class="form-control" required>
                                    </div>
                                    <button type="submit" class="btn btn-success w-100">Reservar</button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-secondary w-100 mt-auto" disabled>No disponible</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No hay canchas disponibles.</p>
        <?php endif; ?>
    </div>
    <div class="mt-3">
        <a href="index.php" class="btn btn-primary">Volver al Inicio</a>
    </div>
</div>
</body>
</html>
















