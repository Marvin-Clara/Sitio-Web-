<?php

if (!extension_loaded('gd')) {
    die("Error: La extensión GD no está habilitada en PHP. Actívala en php.ini y reinicia Apache.");
}

// 2️⃣ Configurar la ruta de db.php de forma segura
$dbPath = $_SERVER['DOCUMENT_ROOT'] . '/reservasport/config/db.php';

if (!file_exists($dbPath)) {
    die("Error: No se encontró el archivo db.php en '$dbPath'. Verifica tu estructura de carpetas.");
}

require_once $dbPath;

// 3️⃣ Función para crear una imagen default
function crearImagenDefault($ruta, $ancho = 200, $alto = 200, $colorRGB = [200, 200, 200]) {
    if (!file_exists($ruta)) {
        $img = imagecreatetruecolor($ancho, $alto);
        if (!$img) {
            die("Error: No se pudo crear la imagen en memoria.");
        }

        $colorFondo = imagecolorallocate($img, $colorRGB[0], $colorRGB[1], $colorRGB[2]);
        imagefill($img, 0, 0, $colorFondo);

        // Guardar imagen
        if (!imagejpeg($img, $ruta)) {
            die("Error: No se pudo guardar la imagen en '$ruta'.");
        }

        imagedestroy($img);
        echo "Imagen creada: " . basename($ruta) . "<br>";
    } else {
        echo "La imagen " . basename($ruta) . " ya existe.<br>";
    }
}

// 4️⃣ Directorio de imágenes
$dirImagenes = __DIR__; 

// Lista de imágenes de canchas que quieres generar
$imagenesCanchas = [
    '6.jpg',
    '7.jpg',
    '8.jpg',
    'default.jpg'
];

// 5️⃣ Crear todas las imágenes
foreach ($imagenesCanchas as $imagen) {
    crearImagenDefault($dirImagenes . '/' . $imagen);
}

// 6️⃣ Conexión a la base de datos 
try {
    // db.php debe definir $host, $usuario, $pass, $db
    $conn = new mysqli($host, $usuario, $pass, $db);
    if ($conn->connect_error) {
        die("Error de conexión a la base de datos: " . $conn->connect_error);
    }
    echo "<br>Conexión a la base de datos exitosa.";
} catch (Exception $e) {
    die("Excepción al conectar a la base de datos: " . $e->getMessage());
}
?>

