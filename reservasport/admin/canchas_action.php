<?php
require_once __DIR__ . '/../config/functions.php';
require_login();
require_role('admin');
require_once __DIR__ . '/../config/db.php';

$action = $_GET['action'] ?? '';
if ($action === 'new') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $n = $_POST['nombre']; $t = $_POST['tipo']; $p = floatval($_POST['precio']); $d = $_POST['descripcion']; $e = $_POST['estado'];
        $stmt = $conn->prepare("INSERT INTO canchas (nombre,tipo,precio,descripcion,estado) VALUES (?,?,?,?,?)");
        $stmt->bind_param("ssdss",$n,$t,$p,$d,$e);
        $stmt->execute();
        header("Location: canchas.php");
        exit;
    }
    // form new
    ?>
    <!doctype html><html lang="es"><head><meta charset="utf-8"><title>Nueva Cancha</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
    <div class="container mt-4">
      <h3>Nueva Cancha</h3>
      <form method="post">
        <div class="mb-3"><label>Nombre</label><input name="nombre" class="form-control" required></div>
        <div class="mb-3"><label>Tipo</label><input name="tipo" class="form-control"></div>
        <div class="mb-3"><label>Precio</label><input name="precio" class="form-control" required></div>
        <div class="mb-3"><label>Descripcion</label><textarea name="descripcion" class="form-control"></textarea></div>
        <div class="mb-3"><label>Estado</label><select name="estado" class="form-control"><option value="disponible">disponible</option><option value="mantenimiento">mantenimiento</option></select></div>
        <button class="btn btn-primary">Guardar</button>
        <a href="canchas.php" class="btn btn-link">Cancelar</a>
      </form>
    </div>
    </body></html>
    <?php
    exit;
} elseif ($action === 'edit') {
    $id = intval($_GET['id']);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $n = $_POST['nombre']; $t = $_POST['tipo']; $p = floatval($_POST['precio']); $d = $_POST['descripcion']; $e = $_POST['estado'];
        $stmt = $conn->prepare("UPDATE canchas SET nombre=?, tipo=?, precio=?, descripcion=?, estado=? WHERE id = ?");
        $stmt->bind_param("ssdssi",$n,$t,$p,$d,$e,$id);
        $stmt->execute();
        header("Location: canchas.php");
        exit;
    }
    $stmt = $conn->prepare("SELECT * FROM canchas WHERE id = ?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $c = $stmt->get_result()->fetch_assoc();
    ?>
    <!doctype html><html lang="es"><head><meta charset="utf-8"><title>Editar Cancha</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
    <div class="container mt-4">
      <h3>Editar Cancha</h3>
      <form method="post">
        <div class="mb-3"><label>Nombre</label><input name="nombre" class="form-control" value="<?=htmlspecialchars($c['nombre'])?>" required></div>
        <div class="mb-3"><label>Tipo</label><input name="tipo" class="form-control" value="<?=htmlspecialchars($c['tipo'])?>"></div>
        <div class="mb-3"><label>Precio</label><input name="precio" class="form-control" value="<?=htmlspecialchars($c['precio'])?>" required></div>
        <div class="mb-3"><label>Descripcion</label><textarea name="descripcion" class="form-control"><?=htmlspecialchars($c['descripcion'])?></textarea></div>
        <div class="mb-3"><label>Estado</label><select name="estado" class="form-control"><option value="disponible" <?= $c['estado']=='disponible' ? 'selected' : '' ?>>disponible</option><option value="mantenimiento" <?= $c['estado']=='mantenimiento' ? 'selected' : '' ?>>mantenimiento</option></select></div>
        <button class="btn btn-primary">Guardar</button>
        <a href="canchas.php" class="btn btn-link">Cancelar</a>
      </form>
    </div>
    </body></html>
    <?php
    exit;
} elseif ($action === 'delete') {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM canchas WHERE id = ?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    header("Location: canchas.php");
    exit;
} else {
    header("Location: canchas.php");
    exit;
}
