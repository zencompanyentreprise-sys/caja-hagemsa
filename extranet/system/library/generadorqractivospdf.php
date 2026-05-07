<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');


require_once __DIR__ .'/fpdfhagemsa/pdfhagemsa.php';




class GeneradorQrActivospdf {

public function generapdf($data,$imagenqr)
{
  $imagen = $imagenqr;

   $tipoletra = 'arial';
   $tamañoletra = 10;

    $pdf = new PDF('P','mm','A4');
    $pdf->SetMargins(5,5,8);
    $pdf->SetAutoPageBreak(false);

    $pdf->AddPage();
    
    $altototal=20;
    $ancho=5;
    $alto=20;

    $dhorizontal=5;
    $dvertical=5;

    $margenx=0; 
    $margeny=0;

    $pdf->Image($imagen,10,20+$altototal,190,null);
    $pdf->SetXY(15,14);
   

    $pdf->SetXY(15,200+$altototal);
    $pdf->SetFont($tipoletra,'B',16);
    $pdf->Cell($ancho,$alto,'HAGEMSA - 2022 - '.$data['placa'],0,0,'L');
  
   $pdf->Output('I','QR' . $data['placa']. '.pdf');
  }

  public function listaqrgenerar($listaqr){
    $tipoletra = 'arial';
    $tamañoletra = 10;

    $pdf = new PDF('P','mm','A4');
    $pdf->SetMargins(5,5,8);
    $pdf->SetAutoPageBreak(false);

    foreach($listaqr as $key => $valor){
      $imagen = $valor['imagenqr'];
      $pdf->AddPage();
    
      $altototal=20;
      $ancho=5;
      $alto=20;

      $dhorizontal=5;
      $dvertical=5;

      $margenx=0; 
      $margeny=0;

      $pdf->Image($imagen,10,20+$altototal,190,null);
      $pdf->SetXY(15,14);
    

      $pdf->SetXY(15,200+$altototal);
      $pdf->SetFont($tipoletra,'B',16);
      $pdf->Cell($ancho,$alto,'HAGEMSA - 2022 - '.$valor['placa'],0,0,'L');

    }
    $fecha=Date('YmdHi');
    $pdf->Output('I','ListaQR' . $fecha. '.pdf');
  } 




}