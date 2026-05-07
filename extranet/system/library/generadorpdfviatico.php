<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

require_once __DIR__ .'/fpdf181/fpdf.php';


class GeneradorPdfViatico {

  public function Cabecera($pdf,$Cabecera)
    {
        # code...
        $tipoletra = 'Times';
        $imagen= BASE_DIR . "image/vacaciones/cabeceramemo.png";

        $ancho=65;
        $alto=3.5;
        $margenizquierda=14;
        $margensuperior=20;
        $margencabecera=60;

        $pdf->Image($imagen,$margenizquierda,$margensuperior,180,30);
       
        

        return array('x' => $pdf->GetX(), 'y'  => $pdf->GetY());
    }

    public function generaVoucher($viatico = array())
    {

       
        $tipoletra = 'arial';
        $tamanoletra = array('H1' => 18, 'H11' => 14, 'H2' => 10, 'H3' => 8, 'H4' => 7,'H5'=>6);
  $negrita = array('si' => 'B', 'no' => '');
  $borde = array('todo' => 1, 'nada' => 0, 'izquierda' => 'L', 'superior' => 'T', 'derecha' => 'R', 'inferior' => 'B');
$aligcelda = array('izquierda' => 'L', 'centro' => 'C', 'derecha' => 'R');
  $ln = array('derecha' => 0, 'debajo' => 2, 'siguientelinea' => 1);
        $pdf = new FPDF('P','mm',array(45,350));
        $pdf->AliasNbPages();
        $pdf->SetMargins(2,2,2);
        $pdf->SetAutoPageBreak(true);

        $pdf->AddPage();
        

        $ancho=65;
        $alto=3.5;

        //$_posicion=$this->Cabecera($pdf,$viatico);   

        $pdf->SetXY(4,4);

        $pdf->SetFont($tipoletra,'B',8);

        $pdf->Cell(36 ,$alto,utf8_decode('Viatico Nº ')." ".str_pad($viatico['idviatico'], 8, "0", STR_PAD_LEFT),0,0,'C');
        $pdf->line(60,65,160,65);

        $pdf->ln(10);

         $alto=6;
        $pdf->SetFont($tipoletra,'',8);

        $pdf->Cell(36,$alto,utf8_decode(" ".$viatico['nombres']),0,0,'L');

        $pdf->ln(10);
        $pdf->SetFont($tipoletra,'',8); 
        $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L'); 
        $pdf->Cell(30,$alto,utf8_decode("ASUNTO"),0,0,'L');
        $pdf->Cell(15,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" ENTREGA DE GUIAS"),0,0,'L');
        
        $pdf->ln(10);
        $pdf->SetFont($tipoletra,'',8);  
        $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        $pdf->Cell(30,$alto,utf8_decode("FECHA"),0,0,'L');
        $pdf->Cell(15,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" ".$viatico['fechaentrega']),0,0,'L');
        
        $pdf->ln(10);
        $pdf->SetFont($tipoletra,'',8);  
        $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        $pdf->Cell(30,$alto,utf8_decode("OBSERVACION"),0,0,'L');
        $pdf->Cell(15,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" ".$viatico['observacion']),0,0,'L');
         
         $pdf->line(2,10,42,10);
         $pdf->SetFont($tipoletra,'',11);  
         $pdf->ln(15);
         $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
         $pdf->Cell(100,$alto,utf8_decode("Mediante la presente y se hace entrega de las siguientes Guias: "));

$pdf->ln(15);



          $pdf->ln(15);
          $pdf->SetFont($tipoletra,'',8);
          $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
           $pdf->Cell(45,$alto,utf8_decode("Sin otro particular, quedo de usted."));


          $pdf->ln(15);
          $pdf->SetFont($tipoletra,'',8);
          $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
          $pdf->Cell(45,$alto,utf8_decode("Atentamente."));




        $tipoletra = 'Times';
        //$imagen= BASE_DIR . "image/vacaciones/adolfofirma.jpeg";

        $ancho=65;
        $alto=3.5;
        $margenizquierda=14;
        $margensuperior=200;
        $margencabecera=60;

         $pdf->ln(25);
          $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        //$pdf->Image($imagen,$pdf->GetX() ,$pdf->GetY());

       // $pdf->line(150,215,195,215);
        $pdf->SetX(110);

        $pdf->SetFont($tipoletra,'',9);
        $pdf->Cell(70,$alto,utf8_decode($viatico['nombres']),'T',0,'C'); 
        //$pdf->SetX(120);
        //$pdf->SetFont($tipoletra,'B',8);
        //$pdf->Cell(70,$alto,utf8_decode("DOC: ".$viatico['nombrecompleto']),0,0,'C'); 
       


        
 
        $pdf->SetTitle('CargoGuia');
        $pdf->Output('I','CargoGuia-' . $viatico['idviatico'] . '.pdf');
    }
}