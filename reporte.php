<?php
include('Plantilla.php');
include('conexion.php');

$FECHA = $_GET['D'];
$ppmArray= array();
$tempArray = array();
$tableHead = "<table border='2' cellspacing='1' cellpadding='4'><tr><th>ID</th><th>PPM</th><th colspan='1'>TEMP</th><th>Date/Hour</th></tr>";
$tableBody = "";

$mysql = "SELECT * FROM ozono WHERE date_h LIKE '%" . $FECHA . "%'";

$stmt = $conn->prepare($mysql);
$stmt->execute();
$pdf = new PDF('P','mm','Letter');
$pdf->AddPage();
$pdf->AliasNbPages();
$pdf->SetFont('Arial','B',18);
$pdf->CELL(120,12, 'Reporte '.$FECHA,0,1,'R',0);
$pdf->Ln(20);
$pdf->SetFont('Arial','B',12);
$pdf->SetX(25);
$pdf->SetFillColor(33,187,126);
$pdf->Cell(10,9, 'ID',1,0,'C',1);
$pdf->Cell(30,9, 'PPM',1,0,'C',1);
$pdf->Cell(50,9, utf8_decode('TEMPERATURA [°C]'),1,0,'C',1);
$pdf->Cell(70,9, 'FECHA [AAAA/MM/DD]',1,1,'C',1);

while ($line = $stmt->fetch(PDO::FETCH_OBJ)){
    array_push($ppmArray, $line->ppm);
    array_push($tempArray, $line->temp);
    $contador = count($ppmArray, COUNT_RECURSIVE);
    $pdf->SetX(25);
    $pdf->SetFillColor(33,187,126);
    $pdf->Cell(10,9, $contador,1,0,'C',1);
    $pdf->SetFillColor(170,236,210);
    $pdf->Cell(30,9, $line->ppm,1,0,'C',1);
    $pdf->Cell(50,9, $line->temp,1,0,'C',1);
    $pdf->Cell(70,9, $line->date_h,1,1,'C',1);
}

$pdf->Output('D','REPORTE_'. $FECHA .'_ANALIZADOR_OZONO.pdf'); 

?>
