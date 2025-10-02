<?php
session_start();

$reserva_id = $_GET['reserva'] ?? 0;
$monto = $_GET['monto'] ?? 0;
$ref = $_GET['ref'] ?? 'N/A';
$cancha = $_GET['cancha'] ?? 'Cancha X';
$fecha = $_GET['fecha'] ?? date('Y-m-d');
$hora = $_GET['hora'] ?? date('H:i');
$usuario = $_SESSION['name'] ?? 'Usuario';

$inicio_path = 'index.php';
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Comprobante de Pago</title>
<style>
body { font-family:'Courier New', monospace; width:280px; margin:auto; font-size:12px; }
#ticket { border:1px solid #000; padding:10px; }
h2,h3 { text-align:center; margin:0; }
hr { border:0; border-top:1px dashed #000; margin:5px 0; }
table { width:100%; margin-top:5px; }
td { padding:2px 0; }
button { margin-top:10px; width:100%; padding:5px; font-size:12px; cursor:pointer; }
@media print { button { display:none; } body { width:auto; } }
</style>
</head>
<body>
<div id="ticket">
<h2>ReservaSport</h2>
<h3>Comprobante de Pago</h3>
<hr>
<table>
<tr><td>Usuario:</td><td><?=$usuario?></td></tr>
<tr><td>Reserva ID:</td><td><?=$reserva_id?></td></tr>
<tr><td>Cancha:</td><td><?=$cancha?></td></tr>
<tr><td>Fecha/Hora:</td><td><?=$fecha?> <?=$hora?></td></tr>
<tr><td>Monto:</td><td>Q<?=number_format($monto,2)?></td></tr>
<tr><td>Referencia:</td><td><?=$ref?></td></tr>
</table>
<hr>
<p style="text-align:center;">¡Gracias por su pago!</p>
<p style="text-align:center;">www.reservasport.com</p>
</div>

<button onclick="window.print()">Imprimir Comprobante</button>
<button onclick="window.location.href='<?=$inicio_path?>'">Volver al Inicio</button>
</body>
</html>





