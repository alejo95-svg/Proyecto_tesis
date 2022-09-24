<?php
require('fpdf/fpdf.php');

class PDF extends FPDF
{
    function Header()
    {
       $this-> Addlink();
       $this->Image('img/logo.jpg',5,5,50,0,''); /* $this->Image('img/logo.jpg',5,5,30,0,'','www.facebook.com'); */
       $this->SetFont('Arial','B',18);
       $this->Cell(80);
       $this->Ln(30);
    }
    
    function Footer()
    {
        $this->Sety(-18);
        $this->SetFont('Arial','I',12);
        /* $this->Addlink(); */
        $this->Cell(5,10,'OZONO',0,0);
        $this->SetFont('Arial','I',10);
        $this->Cell(0,10,utf8_decode('Página ').$this->PageNo().' de {nb}',0,0,'C');
    }
}
?>