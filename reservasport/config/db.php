<?php
$host = "localhost";
$user = "root";       
$pass = "";          
$db   = "reservasport3"; 

$conexion = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión a la BD: " . $conexion->connect_error);
}

// Para asegurar UTF-8 (acentos y ñ)
$conexion->set_charset("utf8");
?>

