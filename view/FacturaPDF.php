<?php
require('../fpdf182/fpdf.php');

class FacturaPDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'FARMACIA ZHUYA', 0, 1, 'C');
        $this->SetFont('Arial', '', 11);
        $this->Cell(0, 6, utf8_decode('RUC: 0603486523'), 0, 1, 'C');
        $this->Cell(0, 6, utf8_decode('Dirección: AV. ALFONSO CHAVEZ KM 2 VIA A PENIPE'), 0, 1, 'C');
        $this->Cell(0, 6, utf8_decode('Teléfono: 0960608369'), 0, 1, 'C');
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0, 10, utf8_decode('Riobamba - Ecuador'), 0, 1, 'C');
        $this->Cell(0, 10, 'Página '.$this->PageNo().'/{nb}', 0, 0, 'C');
    }
}
