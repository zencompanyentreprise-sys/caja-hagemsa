<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

require_once __DIR__ .'/fpdf181/fpdf.php';


class GeneradorPdfCargoGuias {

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

    public function generaCargo($cargoguias = array())
    {

       
        $tipoletra = 'arial';
        $tamanoletra = array('H1' => 18, 'H11' => 14, 'H2' => 10, 'H3' => 8, 'H4' => 7,'H5'=>6);
  $negrita = array('si' => 'B', 'no' => '');
  $borde = array('todo' => 1, 'nada' => 0, 'izquierda' => 'L', 'superior' => 'T', 'derecha' => 'R', 'inferior' => 'B');
$aligcelda = array('izquierda' => 'L', 'centro' => 'C', 'derecha' => 'R');
  $ln = array('derecha' => 0, 'debajo' => 2, 'siguientelinea' => 1);
        $pdf = new FPDF('P','mm','A4');
        $pdf->AliasNbPages();
        $pdf->SetMargins(13,5,8);
        $pdf->SetAutoPageBreak(true);

        $pdf->AddPage();
        

        $ancho=65;
        $alto=3.5;

        $_posicion=$this->Cabecera($pdf,$cargoguias);   

        $pdf->SetXY(30,60);

        $pdf->SetFont($tipoletra,'B',14);

        $pdf->Cell(160 ,$alto,utf8_decode('CARGO DE GUIAS Nº ')." ".str_pad($cargoguias['cargo']['idcargoguia'], 8, "0", STR_PAD_LEFT),0,0,'C');
        $pdf->line(60,65,160,65);

        $pdf->ln(10);

         $alto=6;
        $pdf->SetFont($tipoletra,'',10);
         $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        $pdf->Cell(30,$alto,utf8_decode("DE"),0,0,'L');
        $pdf->Cell(15,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" ".$cargoguias['cargo']['nombrecompleto']),0,0,'L');

        $pdf->ln(10);
        $pdf->SetFont($tipoletra,'',10); 
        $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L'); 
        $pdf->Cell(30,$alto,utf8_decode("ASUNTO"),0,0,'L');
        $pdf->Cell(15,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" ENTREGA DE GUIAS"),0,0,'L');
        
        $pdf->ln(10);
        $pdf->SetFont($tipoletra,'',10);  
        $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        $pdf->Cell(30,$alto,utf8_decode("FECHA"),0,0,'L');
        $pdf->Cell(15,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" ".$cargoguias['cargo']['fechacargo']),0,0,'L');
        
        $pdf->ln(10);
        $pdf->SetFont($tipoletra,'',10);  
        $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        $pdf->Cell(30,$alto,utf8_decode("OBSERVACION"),0,0,'L');
        $pdf->Cell(15,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" ".$cargoguias['cargo']['observacion']),0,0,'L');
         
         $pdf->line(29,110,181,110);
         $pdf->SetFont($tipoletra,'',11);  
         $pdf->ln(15);
         $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
         $pdf->Cell(100,$alto,utf8_decode("Mediante la presente y se hace entrega de las siguientes Guias: "));

$pdf->ln(15);
///lista de guias
$pdf->SetX(27);
$pdf->SetFont($tipoletra, $negrita['si'], $tamanoletra['H4']);
  $pdf->SetTextColor(31, 73, 125);
  $altoceldacabecera = 6;
  $pdf->Cell(10, $altoceldacabecera, '#', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
  $pdf->Cell(16, $altoceldacabecera, 'SERIE', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
  $pdf->Cell(16, $altoceldacabecera, 'NUMERO', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
  $pdf->Cell(28, $altoceldacabecera, 'GUIA REM.', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
  $pdf->Cell(20, $altoceldacabecera, 'FECHA', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
  $pdf->Cell(65, $altoceldacabecera, 'RAZON SOCIAL', $borde['todo'], $ln['siguientelinea'], $aligcelda['centro']);

  $pdf->SetFont($tipoletra, $negrita['no'], $tamanoletra['H3']);
  $pdf->SetTextColor(0, 0, 0);
  $altoceldadetalle = 6;
  $x=0;

  foreach ($cargoguias['detalle'] AS $detalle ) {
        $pdf->SetX(27);
    $x++;
    
    $text = utf8_decode($detalle['guiasremitente']);
      $wrap = $pdf->WordWrap($text, 28);
      $cantfilas = 1;
      if($wrap["count"]>1){
          $cantfilas = $wrap["count"];
      }
      
    $pdf->Cell(10, $altoceldadetalle*$cantfilas, $x , $borde['todo'], $ln['derecha'], $aligcelda['centro']);
    $pdf->Cell(16, $altoceldadetalle*$cantfilas, isset($detalle['serie']) ? $detalle['serie'] : $detalle['seriesap'], $borde['todo'], $ln['derecha'], $aligcelda['centro']);
    $pdf->Cell(16, $altoceldadetalle*$cantfilas, isset($detalle['numero']) ? $detalle['numero'] : $detalle['numerosap'], $borde['todo'], $ln['derecha'], $aligcelda['centro']);
    
    
    $pdf->MultiCell(28, $altoceldadetalle,utf8_decode($detalle['guiasremitente']),1,'C',$ln['derecha']);
      
      
      $pdf->SetXY(97, $pdf->GetY() - $alto * $cantfilas);
    
    //$pdf->Cell(28, $altoceldadetalle, isset($detalle['guiasremitente']) ? $detalle['guiasremitente'] : '', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
    
    $pdf->Cell(20, $altoceldadetalle*$cantfilas, isset($detalle['fecha']) ? $detalle['fecha'] :'', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
    $pdf->Cell(65, $altoceldadetalle*$cantfilas, isset($detalle['nombrecliente']) ? $detalle['nombrecliente'] : '', $borde['todo'], $ln['siguientelinea'], $aligcelda['centro']);
    
  }


          $pdf->ln(15);
          $pdf->SetFont($tipoletra,'',10);
          $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
           $pdf->Cell(45,$alto,utf8_decode("Sin otro particular, quedo de usted."));


          $pdf->ln(15);
          $pdf->SetFont($tipoletra,'',10);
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
        $pdf->Cell(70,$alto,utf8_decode($cargoguias['cargo']['nombrecompleto']),'T',0,'C'); 
        //$pdf->SetX(120);
        //$pdf->SetFont($tipoletra,'B',8);
        //$pdf->Cell(70,$alto,utf8_decode("DOC: ".$cargoguias['cargo']['nombrecompleto']),0,0,'C'); 
       


        
 
        $pdf->SetTitle('CargoGuia');
        $pdf->Output('I','CargoGuia-' . $cargoguias['cargo']['idcargoguia'] . '.pdf');
    }
}