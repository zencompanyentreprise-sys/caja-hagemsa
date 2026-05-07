<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

require_once __DIR__ .'/fpdf181/fpdf.php';


class GeneradorPdfCargoPago {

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

    public function generaCargo($cargopago = array())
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

        $_posicion=$this->Cabecera($pdf,$cargopago);   

        $pdf->SetXY(30,60);

        $pdf->SetFont($tipoletra,'B',14);

        $pdf->Cell(160 ,$alto,utf8_decode('PAGO DE SOLICITUDES DE ACREDITACION Nº ')." ".str_pad($cargopago['cargo']['idcargopago'], 6, "0", STR_PAD_LEFT),0,0,'C');
        $pdf->line(40,65,180,65);

        $pdf->ln(6);

         $alto=6;
        $pdf->SetFont($tipoletra,'',10);
         $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        $pdf->Cell(30,$alto,utf8_decode("DE"),0,0,'L');
        $pdf->Cell(5,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" ".$cargopago['cargo']['nombrecompleto']),0,0,'L');

        $pdf->ln(6);
        $pdf->SetFont($tipoletra,'',10); 
        $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L'); 
        $pdf->Cell(30,$alto,utf8_decode("ASUNTO"),0,0,'L');
        $pdf->Cell(5,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" PAGO DE SOLICITUDES DE ACREDITACION"),0,0,'L');
        
        $pdf->ln(6);
        $pdf->SetFont($tipoletra,'',10);  
        $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        $pdf->Cell(30,$alto,utf8_decode("FECHA"),0,0,'L');
        $pdf->Cell(5,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" ".$cargopago['cargo']['fechacargo']),0,0,'L');
        
        $pdf->ln(6);
        $pdf->SetFont($tipoletra,'',10);  
        $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        $pdf->Cell(30,$alto,utf8_decode("OBSERVACION"),0,0,'L');
        $pdf->Cell(5,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" ".$cargopago['cargo']['observacion']),0,0,'L');
         
         $pdf->line(29,110,181,110);
         $pdf->SetFont($tipoletra,'',11);  
         $pdf->ln(15);
         $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
         $pdf->Cell(100,$alto,utf8_decode("Mediante la presente se solicita el pago de las siguienes solicitudes de acreditación: "));

$pdf->ln(15);
///lista de guias
$pdf->SetX(20);
$pdf->SetFont($tipoletra, $negrita['si'], $tamanoletra['H4']);
  $pdf->SetTextColor(31, 73, 125);
  $altoceldacabecera = 6;
  $pdf->Cell(10, $altoceldacabecera, '#', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
  $pdf->Cell(18, $altoceldacabecera, 'T. DOC.', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
  $pdf->Cell(18, $altoceldacabecera, 'MINA', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
  $pdf->Cell(40, $altoceldacabecera, 'DOCUMENTO', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
  $pdf->Cell(20, $altoceldacabecera, 'MONTO', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
  $pdf->Cell(20, $altoceldacabecera, 'DNI', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
  $pdf->Cell(50, $altoceldacabecera, 'OPERADOR', $borde['todo'], $ln['siguientelinea'], $aligcelda['centro']);

  $pdf->SetFont($tipoletra, $negrita['no'], $tamanoletra['H3']);
  $pdf->SetTextColor(0, 0, 0);
  $altoceldadetalle = 6;
  $x=0;

  foreach ($cargopago['detalle'] AS $detalle ) {
        $pdf->SetX(20);
    $x++;
    
    $text = utf8_decode($detalle['nombredocumento']);
      $wrap = $pdf->WordWrap($text, 40);
      $cantfilas = 1;
      if($wrap["count"]>1){
          $cantfilas = $wrap["count"];
      }
      
    $pdf->Cell(10, $altoceldadetalle*$cantfilas, $x , $borde['todo'], $ln['derecha'], $aligcelda['centro']);
    $pdf->Cell(18, $altoceldadetalle*$cantfilas, isset($detalle['tipodocumento']) ? $detalle['tipodocumento'] : '', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
    $pdf->Cell(18, $altoceldadetalle*$cantfilas, isset($detalle['nombremina']) ? $detalle['nombremina'] : '', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
    
    
    $pdf->MultiCell(40, $altoceldadetalle,utf8_decode($detalle['nombredocumento']),1,'C',$ln['derecha']);
      
      
      $pdf->SetXY(106, $pdf->GetY() - $alto * $cantfilas);
    
    //$pdf->Cell(28, $altoceldadetalle, isset($detalle['guiasremitente']) ? $detalle['guiasremitente'] : '', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
    
    $pdf->Cell(20, $altoceldadetalle*$cantfilas, isset($detalle['monto']) ? $detalle['monto'] :'', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
    $pdf->Cell(20, $altoceldadetalle*$cantfilas, isset($detalle['numerodocumento']) ? $detalle['numerodocumento'] :'', $borde['todo'], $ln['derecha'], $aligcelda['centro']);
    $pdf->Cell(50, $altoceldadetalle*$cantfilas, isset($detalle['nombrecompleto']) ? utf8_decode($detalle['nombrecompleto']) : '', $borde['todo'], $ln['siguientelinea'], $aligcelda['centro']);
    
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
        $pdf->Cell(70,$alto,utf8_decode($cargopago['cargo']['nombrecompleto']),'T',0,'C'); 
        //$pdf->SetX(120);
        //$pdf->SetFont($tipoletra,'B',8);
        //$pdf->Cell(70,$alto,utf8_decode("DOC: ".$cargoguias['cargo']['nombrecompleto']),0,0,'C'); 
       


        
 
        $pdf->SetTitle('CargoPago');
        $pdf->Output('I','CargoPago-' . $cargopago['cargo']['idcargopago'] . '.pdf');
    }
}