<?php
require_once('../config/db.php'); // Conexión
require_once __DIR__ . '/../libs/fpdf.php';


// Datos de pago
$cliente = "";
$importe = 150.00;
$fecha = date("d/m/Y H:i:s");

// Guardar pago en la base de datos
$sql = "INSERT INTO pagos (cliente, importe, fecha) VALUES (?, ?, ?)";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("sds", $cliente, $importe, $fecha);
$stmt->execute();
$stmt->close();

// Crear PDF
$pdf = new FPDF('P','mm',array(80,200)); // Tamaño ticket (80mm ancho)
$pdf->AddPage();
$pdf->SetMargins(5,5,5);

// Logo
$pdf->Image('../img/logo.png',25,5,30); // Ajusta la ruta del logo
$pdf->Ln(25);

// Título
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'COMPROBANTE DE PAGO',0,1,'C');
$pdf->Ln(2);

// Separador
$pdf->SetDrawColor(0,0,0);
$pdf->SetLineWidth(0.3);
$pdf->Line(5,40,75,40);
$pdf->Ln(5);

// Datos del pago
$pdf->SetFont('Arial','',12);
$pdf->Cell(30,8,'Cliente:',0,0);
$pdf->Cell(0,8,$cliente,0,1);

$pdf->Cell(30,8,'Fecha:',0,0);
$pdf->Cell(0,8,$fecha,0,1);

$pdf->Cell(30,8,'Importe:',0,0);
$pdf->Cell(0,8,'Q'.number_format($importe,2),0,1);

// Separador
$pdf->Ln(5);
$pdf->Line(5,$pdf->GetY(),75,$pdf->GetY());
$pdf->Ln(5);

// Mensaje final
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,'¡Gracias por su pago!',0,1,'C');

// Pie de página
$pdf->SetFont('Arial','I',8);
$pdf->Ln(10);
$pdf->Cell(0,5,'ReservaSport - Tu deporte, tu espacio',0,1,'C');
$pdf->Cell(0,5,'www.reservasport.com',0,1,'C');

// Cerrar conexión
$conexion->close();

// Mostrar PDF
$pdf->Output('I','comprobante.pdf');
?>
