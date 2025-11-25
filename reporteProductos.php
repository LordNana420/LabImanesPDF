<?php 
require("fpdf/fpdf.php");
require("logica/Producto.php");
require("logica/Proveedor.php");
require("logica/TipoProducto.php");

$producto = new Producto();
$productos = $producto->consultar();

$pdf = new FPDF("P", "mm", "Letter");
$pdf->AddPage();

// Título
$pdf->SetFont("Times", "B", 20);
$pdf->Cell(196, 10, "Reporte de Productos", 0, 0, "C");

// Logo
$pdf->Image("img/logo.jpg", 10, 10, 40);

$pdf->SetFont("Times", "B", 16);
$pdf->SetY(50);

$pdf->Cell(80, 12, "Nombre", 1, 0, "C");
$pdf->Cell(30, 12, iconv("UTF-8", "iso-8859-1", "Tamaño"), 1, 0, "C");
$pdf->Cell(30, 12, "Precio", 1, 0, "C");
$pdf->Cell(56, 12, "Imagen", 1, 1, "C");

$pdf->SetFont("Times", "", 14);

$filaAltura = 30;

foreach ($productos as $p) {

    
    $xInicio = $pdf->GetX();
    $yInicio = $pdf->GetY();

    $pdf->Cell(80, $filaAltura, iconv("UTF-8","iso-8859-1",$p->getNombre()), 1, 0);
    $pdf->Cell(30, $filaAltura, $p->getTamano(), 1, 0, "C");
    $pdf->Cell(30, $filaAltura, $p->getPrecio(), 1, 0, "R");

  
    $pdf->Cell(56, $filaAltura, "", 1, 1);

  
    $xImg = 10 + 80 + 30 + 30 + 3;  // margen izquierdo + columnas + padding
    $yImg = $yInicio + 4;           // bajar un poco para centrar

    $wImg = 48;
    $hImg = 22;

    $imgNombre = trim($p->getImagen());
    $imgRuta = __DIR__ . "/imagenes/" . $imgNombre;

    if (!empty($imgNombre) && file_exists($imgRuta)) {
        $pdf->Image($imgRuta, $xImg, $yImg, $wImg, $hImg);
    }
}

$pdf->Output("I", "reporte.pdf");
?>
