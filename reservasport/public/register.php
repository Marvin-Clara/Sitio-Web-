<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/functions.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $rol = 'cliente'; 

    if (!$nombre || !$email || !$password) $errors[] = "Complete todos los campos.";

    if (empty($errors)) {
        
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "El correo ya está registrado.";
            $stmt->close();
        } else {
            $stmt->close();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre,email,password,rol) VALUES(?,?,?,?)");
            $stmt->bind_param("ssss",$nombre,$email,$hash,$rol);
            if ($stmt->execute()) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $errors[] = "Error al registrar.";
            }
            $stmt->close();
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Registro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4">
        <h3>Registro</h3>
        <?php if($errors): ?>
          <div class="alert alert-danger">
            <?php foreach($errors as $e) echo "<div>$e</div>"; ?>
          </div>
        <?php endif; ?>
        <form method="post">
          <div class="mb-3"><label>Nombre</label><input class="form-control" name="nombre" required></div>
          <div class="mb-3"><label>Email</label><input class="form-control" name="email" type="email" required></div>
          <div class="mb-3"><label>Contraseña</label><input class="form-control" name="password" type="password" required></div>
          <button class="btn btn-primary">Registrarse</button>
          <a href="login.php" class="btn btn-link">Ya tengo cuenta</a>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>