<?php
$carpeta = __DIR__ . '/imagenes/';

$archivos = glob($carpeta . '*.jpg.jpg');
foreach ($archivos as $archivo) {
    $nuevo = str_replace('.jpg.jpg', '.jpg', $archivo);
    if (rename($archivo, $nuevo)) {
        echo "Renombrado: $archivo → $nuevo<br>";
    } else {
        echo "Error renombrando: $archivo<br>";
    }
}
?>
