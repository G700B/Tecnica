<?php
session_start();

$carrito = isset($_SESSION['carrito']) ? $_SESSION['carrito'] : [];
if (empty($carrito)) {
    die("El carrito está vacío.");
}

$clienteNombre = isset($_SESSION['usuario_nombre']) ? $_SESSION['usuario_nombre'] : 'Cliente';
$numeroFactura = date('YmdHis');

require('../fpdf.php');

// ====== ESTILO ADAPTADO DE TUTO2 ======
class PDF extends FPDF {
    public $clienteNombre;
    public $numeroFactura;

    function Header() {
        // Color principal (#093345)
        $this->SetFillColor(9, 51, 69);
        $this->Rect(0, 0, 210, 60, 'F');
        // Logo (usar el mismo nombre de archivo que en tuto2)
        if (file_exists('T.O.png')) {
            $this->Image('T.O.png', 12, 2, 30);
        }

        // Título FACTURA
        $this->SetFont('Arial', 'B', 28);
        $this->SetTextColor(255, 255, 255);
        $this->SetXY(120, 12);
        $this->Cell(80, 15, 'FACTURA', 0, 1, 'R');

        // Fecha y número
        $this->SetFont('Arial', '', 11);
        $this->SetXY(12, 35);
        $this->Cell(0, 6, 'FECHA: ' . date('d/m/Y'), 0, 1, 'L');
        $this->SetXY(12, 42);
        $this->Cell(0, 6, utf8_decode('NÚMERO: ') . $this->numeroFactura, 0, 1, 'L');

        // Bloques CLIENTE y EMPRESA
        $this->Ln(10);
        $this->SetY(68);

        $color = [9, 51, 69];

        // Titulares
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor($color[0], $color[1], $color[2]);
        $this->Cell(100, 6, 'CLIENTE:', 0, 0, 'L');
        $this->Cell(100, 6, 'EMPRESA:', 0, 1, 'L');

        // Contenido
        $this->SetFont('Arial', '', 11);
        $this->SetTextColor(0, 0, 0);

        // Columna cliente
        $xL = 10; $yBase = 78;
        $this->SetXY($xL, $yBase);
        $this->Cell(100, 6, utf8_decode($this->clienteNombre), 0, 1, 'L');

        // Columna empresa (mismos datos que tuto2)
        $xR = 110;
        $this->SetXY($xR, $yBase);
        $this->SetFont('Arial', 'B', 11);
        $this->Cell(90, 6, 'Turnos Online', 0, 1, 'L');
        $this->SetFont('Arial', '', 11);
        $this->SetX($xR); $this->Cell(90, 6, 'Bariloche 6620', 0, 1, 'L');
        $this->SetX($xR); $this->Cell(90, 6, 'Tecnica 14', 0, 1, 'L');
        $this->SetX($xR); $this->Cell(90, 6, '11-3092-7642', 0, 1, 'L');
        $this->SetX($xR); $this->Cell(90, 6, 'TurnosOnline@gmail.com', 0, 1, 'L');

        $this->Ln(6);

        // Encabezado de la tabla
        $this->SetFont('Arial', 'B', 12);
        $this->SetFillColor($color[0], $color[1], $color[2]);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(120, 10, utf8_decode('DESCRIPCIÓN'), 1, 0, 'C', true);
        $this->Cell(30, 10, 'CANTIDAD', 1, 0, 'C', true);
        $this->Cell(40, 10, 'IMPORTE', 1, 1, 'C', true);
    }

    function Footer() {
        // Observaciones
        $this->SetY(-48);
        $this->SetFont('Arial', 'B', 11);
        $this->SetTextColor(9, 51, 69);
        $this->Cell(120, 7, 'OBSERVACIONES:', 0, 1, 'L');

        $this->SetFont('Arial', '', 9);
        $this->SetTextColor(0, 0, 0);
        $this->MultiCell(120, 5, utf8_decode("Gracias por su compra. Recuerde que puede revisar su historial de compras en su cuenta."));

        // Barra inferior con color principal
        $this->SetFillColor(9, 51, 69);
        $this->Rect(0, 285, 210, 12, 'F');
        $this->SetY(-12);
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(0, 10, 'TURNOS ONLINE', 0, 0, 'C');
    }
}

// Crear PDF
$pdf = new PDF();
$pdf->clienteNombre = $clienteNombre;
$pdf->numeroFactura = $numeroFactura;
$pdf->AliasNbPages();
$pdf->AddPage();

// ====== CUERPO: ITEMS DEL CARRITO ======
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(0, 0, 0);

$total = 0;
foreach ($carrito as $item) {
    $descripcion = isset($item['nombre']) ? $item['nombre'] : '';
    $cantidad = isset($item['cantidad']) ? (int)$item['cantidad'] : 1;
    $importe = isset($item['precio']) ? (float)$item['precio'] : 0.0;
    $subtotal = $cantidad * $importe;
    $total += $subtotal;

    $pdf->Cell(120, 10, utf8_decode($descripcion), 1, 0, 'L');
    $pdf->Cell(30, 10, $cantidad, 1, 0, 'C');
    $pdf->Cell(40, 10, '$' . number_format($importe, 0, ',', '.'), 1, 1, 'R');
}

// Líneas vacías para completar como en tuto2
for ($i = 0; $i < max(0, 6 - count($carrito)); $i++) {
    $pdf->Cell(120, 10, '', 1, 0);
    $pdf->Cell(30, 10, '', 1, 0);
    $pdf->Cell(40, 10, '', 1, 1);
}

// ====== CAJA DE TOTALES ======
$base = $total;
$total_general = $base;

$yBox = $pdf->GetY() + 4;
if ($yBox > 230) {
    $pdf->AddPage();
    $yBox = 80;
}
$pdf->SetXY(130, $yBox);

$color = [9, 51, 69];
$pdf->SetFont('Arial', 'B', 11);

// BASE
$pdf->SetFillColor($color[0], $color[1], $color[2]);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(40, 9, 'BASE', 1, 0, 'C', true);
$pdf->SetTextColor(0,0,0);
$pdf->SetFont('Arial','',11);
$pdf->Cell(40, 9, '$' . number_format($base, 0, ',', '.'), 1, 1, 'R');

// TOTAL
$pdf->SetFont('Arial','B',11);
$pdf->SetFillColor($color[0], $color[1], $color[2]);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(40, 9, 'TOTAL', 1, 0, 'C', true);
$pdf->SetTextColor(0,0,0);
$pdf->SetFont('Arial','',11);
$pdf->Cell(40, 9, '$' . number_format($total_general, 0, ',', '.'), 1, 1, 'R');

$pdf->Output('I','Factura_Tienda_'.$numeroFactura.'.pdf');
?>
