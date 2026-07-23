<?php
require('fpdf186/fpdf.php');
include("admindb.php");

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(190,10,'Government Scheme Applications',0,1,'C');

$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);

$pdf->Cell(15,10,'SR',1);
$pdf->Cell(45,10,'User',1);
$pdf->Cell(55,10,'Scheme',1);
$pdf->Cell(35,10,'Status',1);
$pdf->Cell(40,10,'Date',1);

$pdf->Ln();

$pdf->SetFont('Arial','',10);

$result = mysqli_query($conn,"
SELECT applications.*, user.name
FROM applications
INNER JOIN user
ON user.id = applications.user_id
ORDER BY applications.id DESC
");

$sr = 1;

while($row = mysqli_fetch_assoc($result))
{
    $pdf->Cell(15,10,$sr++,1);
    $pdf->Cell(45,10,$row['name'],1);
    $pdf->Cell(55,10,$row['scheme_name'],1);
    $pdf->Cell(35,10,$row['status'],1);
    $pdf->Cell(40,10,$row['apply_date'],1);

    $pdf->Ln();
}

$pdf->Output("D","Applications_Report.pdf");
exit();
?>