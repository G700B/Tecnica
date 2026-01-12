<?php
session_start();

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../../login.php");
    exit();
}

// Incluir FPDF
require('../fpdf.php');

// Incluir conexión
include("conexion.php");

// Obtener el ID del turno desde URL
$turno_id = $_GET['turno_id'] ?? null;
if (!$turno_id) {
    die("No se especificó el turno.");
}

// Consulta para obtener el turno
$sql = "SELECT 
            t.*, 
            u.nombre AS cliente, 
            s.nombre AS servicio, 
            mp.nombre AS metodo_pago_nombre,
            s.precio AS precio_servicio
        FROM turnos t
        JOIN usuarios u ON t.usuario_id = u.id
        JOIN servicios s ON t.servicio = s.id
        JOIN metodos_pago mp ON t.metodo_pago = mp.id
        WHERE t.id = ?";

$stmt = $con->prepare($sql);
if (!$stmt) {
    die("Error en la consulta SQL: " . $con->error);
}

$stmt->bind_param("i", $turno_id);
$stmt->execute();
$resultado = $stmt->get_result();
$turno = $resultado->fetch_assoc();

if (!$turno) {
    die("Turno no encontrado.");
}

// ====== ESTILO NUEVO (solo presentación) ======
class PDF extends FPDF {
    public $turno;

    function Header() {
        // Color principal (#093345)
        $this->SetFillColor(9, 51, 69);
        $this->Rect(0, 0, 210, 60, 'F');
        $this->Image('T.O.png', 12, 2, 30);
            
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
        $this->Cell(0, 6, utf8_decode('NÚMERO: ') . str_pad($this->turno['id'], 8, '0', STR_PAD_LEFT), 0, 1, 'L');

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
        $this->Cell(100, 6, utf8_decode($this->turno['cliente']), 0, 1, 'L');
        // Columna cliente
            $xL = 10; 
            $yBase = 78;
            $this->SetXY($xL, $yBase);
            $this->Cell(100, 6, utf8_decode($this->turno['cliente']), 0, 1, 'L');


        // Columna empresa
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
        $this->MultiCell(120, 5, utf8_decode("Gracias por elegir nuestra barbería. Valoramos su confianza y esperamos verlo pronto para seguir cuidando su estilo con dedicación y precisión. Recuerde que puede reservar su próximo turno en línea fácilmente."));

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
$pdf->turno = $turno;
$pdf->AliasNbPages();
$pdf->AddPage();

// ====== CUERPO ======
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(0, 0, 0);

$valor_unitario = $turno['precio'] ?? 0;
$cantidad = 1;
$total = $valor_unitario * $cantidad;

$pdf->Cell(120, 10, utf8_decode($turno['servicio']), 1, 0, 'L');
$pdf->Cell(30, 10, $cantidad, 1, 0, 'C');
$pdf->Cell(40, 10, '$' . number_format($valor_unitario, 0, ',', '.'), 1, 1, 'R');

// Seña (con ñ correcta)
if (!empty($turno['senia'])) {
    $pdf->SetFillColor(240, 240, 240);
    $pdf->Cell(120, 10, utf8_decode('SEÑA'), 1, 0, 'L', true);
    $pdf->Cell(30, 10, '-', 1, 0, 'C', true);
    $pdf->Cell(40, 10, '$' . number_format($turno['senia'], 0, ',', '.'), 1, 1, 'R', true);
}

// Segundo servicio
if (!empty($turno['servicio_2'])) {
    $sql2 = "SELECT nombre, precio FROM servicios WHERE id = ?";
    $stmt2 = $con->prepare($sql2);
    $stmt2->bind_param("i", $turno['servicio_2']);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    $serv2 = $res2->fetch_assoc();
    $precio2 = $serv2['precio'] ?? 0;

    $pdf->Cell(120, 10, utf8_decode($serv2['nombre']), 1, 0, 'L');
    $pdf->Cell(30, 10, 1, 1, 0, 'C');
    $pdf->Cell(40, 10, '$' . number_format($precio2, 0, ',', '.'), 1, 1, 'R');

    $total += $precio2;
}

// Líneas vacías
for ($i = 0; $i < 6; $i++) {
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

$pdf->Output('I', 'Comprobante_' . $turno['id'] . '.pdf');
?>
