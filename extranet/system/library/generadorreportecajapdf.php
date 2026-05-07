<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

require_once __DIR__ .'/fpdf181/fpdf.php';

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
//require_once __DIR__ .'/PHPExcel.php';



class GeneradorReporteCajaPdf {

  public function generaReporteCaja($caja )
  {

    // echo "<pre>";
    // print_r($manifiesto);
    // echo "<pre>";
    // die();
    $tipoletra = 'arial';
    // $tamañoletra = 10;

    $imagen= BASE_DIR . "image/manifiestos/Manifiesto_Logo.png";
       

    $pdf = new FPDF('P','mm','A4');
    $pdf->SetMargins(13,5,8);
    $pdf->SetAutoPageBreak(false);

    $pdf->AddPage();
    
    $ancho=65;
    $alto=3.5;

    $pdf->Image($imagen,null,null,40,20);
    $pdf->SetXY(55,5);
    $pdf->SetFont($tipoletra,'B',8);
    $pdf->Cell($ancho,$alto,'TRANSPORTES HAGEMSA S.A.C.',0,0,'L');
    $pdf->Ln();
    $pdf->SetX(55);
    $pdf->Cell($ancho,$alto,'RUC: 20371332210',0,0,'L');
    $pdf->Ln();
    $pdf->SetX(55);
    $pdf->SetFont($tipoletra,'',7.5);
    $pdf->Cell($ancho,$alto,utf8_decode('Av. Perú C-32 Lte.3 A.H. Semi-Rural - Pachacutec'),0,0,'L');
    $pdf->Ln();
    $pdf->SetX(55);
    $pdf->Cell($ancho,$alto,utf8_decode('Cerro Colorado - AREQUIPA'),0,0,'L');
    $pdf->Ln();
    $pdf->SetX(55);
    $pdf->Cell($ancho,$alto,utf8_decode('Tel: 446060 - Fax: 445999'),0,0,'L');
    $pdf->Ln();
    $pdf->SetX(55);
    $pdf->Cell($ancho,$alto,utf8_decode('Cel: 959528778'),0,0,'L');
    $pdf->Ln();

    $pdf->Ln(2);

    $ancho=0;
    $alto=6;
    $pdf->SetFont($tipoletra,'B',10);
    $pdf->Cell(190,6,'REPORTE DE CAJA - '.$caja['cabecera']['codigo']."-".$caja['cabecera']['firstname']." ".$caja['cabecera']['lastname'],'1',0,'C');
     $pdf->Ln();
    
    $pdf->SetFont('Times','B',8);
    $pdf->SetFont('');
    $pdf->Cell(20,$alto,'Fecha Caja:','',0,'L');
    $pdf->Cell(30,$alto,$caja['cabecera']['fechacaja'],'',0,'L');
    $pdf->Cell(20,$alto,'Fecha Crea Caja:','',0,'L');
    $pdf->Cell(30,$alto,$caja['cabecera']['fechacreacion'],'',0,'L');
    $pdf->Cell(18,$alto,'Impresion:','',0,'L');
    $pdf->Cell(30,$alto,Date('Y-m-d H:i'),'',0,'L');
    $pdf->Ln();
    $pdf->Cell(20,$alto,'Saldo Inicial:','',0,'L');
    $pdf->Cell(30,$alto,"S./". number_format($caja['saldoinicial'],2),'',0,'L');
    $pdf->Cell(20,$alto,'Total Ingresos:','',0,'L');
    $pdf->Cell(30,$alto,"S./".number_format($caja['resumen']['ingresostotal'],2),'',0,'L');
    $pdf->Cell(20,$alto,'Total Egresos:','',0,'L');
    $pdf->Cell(30,$alto,"S./". number_format($caja['resumen']['egresostotal'],2),'',0,'L');
    $pdf->Cell(20,$alto,'Saldo Final:','',0,'L');
    $pdf->Cell(30,$alto,"S./". number_format($caja['saldofinal'],2),'',0,'L');
   
    
    $pdf->Ln();
    $pdf->Line(13,45,203,45);
    $pdf->Cell(20,$alto,'INGRESOS:','',0,'L');
    $pdf->Cell(30,$alto,"S./". number_format($caja['resumen']['ingresostotal'],2),'',0,'L');
    $pdf->Ln();

    $alto=4;
    $pdf->SetFont('Times','B',8);
    $pdf->Cell(50,$alto,'CONCEPTO','',0,'L');
    $pdf->Cell(15,$alto,'CANTIDAD','',0,'L');
    $pdf->Cell(20,$alto,'TOTAL','',0,'R');
    $pdf->Ln();
    $linea=0;
    $columna=0;
    $pdf->SetFont('');
    foreach ($caja['resumen']['ingresos'] as $key => $value) {
        # code...
    $pdf->Cell(50,$alto,$value['Concepto'],'',0,'L');
    $pdf->Cell(15,$alto,$value['Cantidad'],'',0,'C');
    $pdf->Cell(20,$alto,number_format($value['Total'],2),'',0,'R');
    $linea++;
    $pdf->Ln();

    }

    $pdf->Line(13,58+$linea*$alto,95,58+$linea*$alto);
    $pdf->Ln(3);
    $pdf->Cell(20,$alto,'EGRESOS:','',0,'L');
    $pdf->Cell(30,$alto,"S./".number_format($caja['resumen']['egresostotal'],2),'',0,'L');
    $pdf->Ln();

    $alto=4;
    $pdf->SetFont('Times','B',8);
    $pdf->Cell(50,$alto,'CONCEPTO','',0,'L');
    $pdf->Cell(15,$alto,'CANTIDAD','',0,'L');
    $pdf->Cell(20,$alto,'TOTAL','',0,'R');
    $pdf->Ln();
    
    $pdf->SetFont('');
    foreach ($caja['resumen']['egresos'] as $key => $value) {
        # code...
    $pdf->Cell(50,$alto,$value['Concepto'],'',0,'L');
    $pdf->Cell(15,$alto,$value['Cantidad'],'',0,'C');
    $pdf->Cell(20,$alto,number_format($value['Total'],2),'',0,'R');
    $linea++;
    $pdf->Ln();

    }
  
   


    
    

    $pdf->Output('I','ReporteCaja' . $caja['cabecera']['codigo'] . '.pdf');


    }


  public function generaRecibosCaja($caja )
  {

    // echo "<pre>";
    // print_r($manifiesto);
    // echo "<pre>";
    // die();
    $tipoletra = 'arial';
    // $tamañoletra = 10;

    $imagen= BASE_DIR . "image/manifiestos/Manifiesto_Logo.png";
       

    $pdf = new FPDF('P','mm','A4');
    $pdf->SetMargins(13,5,8);
    $pdf->SetAutoPageBreak(false);

    $pdf->AddPage();
    
    $ancho=65;
    $alto=3.5;

    $pdf->Image($imagen,null,null,40,20);
    $pdf->SetXY(55,5);
    $pdf->SetFont($tipoletra,'B',8);
    $pdf->Cell($ancho,$alto,'TRANSPORTES HAGEMSA S.A.C.',0,0,'L');
    $pdf->Ln();
    $pdf->SetX(55);
    $pdf->Cell($ancho,$alto,'RUC: 20371332210',0,0,'L');
    $pdf->Ln();
    $pdf->SetX(55);
    $pdf->SetFont($tipoletra,'',7.5);
    $pdf->Cell($ancho,$alto,utf8_decode('Av. Perú C-32 Lte.3 A.H. Semi-Rural - Pachacutec'),0,0,'L');
    $pdf->Ln();
    $pdf->SetX(55);
    $pdf->Cell($ancho,$alto,utf8_decode('Cerro Colorado - AREQUIPA'),0,0,'L');
    $pdf->Ln();
    $pdf->SetX(55);
    $pdf->Cell($ancho,$alto,utf8_decode('Tel: 446060 - Fax: 445999'),0,0,'L');
    $pdf->Ln();
    $pdf->SetX(55);
    $pdf->Cell($ancho,$alto,utf8_decode('Cel: 959528778'),0,0,'L');
    $pdf->Ln();

    $pdf->Ln(2);

    $ancho=0;
    $alto=6;
    $pdf->SetFont($tipoletra,'B',10);
    $pdf->Cell(190,6,'REPORTE DE CAJA - '.$caja['cabecera']['codigo']."-".$caja['cabecera']['firstname']." ".$caja['cabecera']['lastname'],'1',0,'C');
     $pdf->Ln();
    
    $pdf->SetFont('Times','B',8);
    $pdf->SetFont('');
    $pdf->Cell(20,$alto,'Fecha Caja:','',0,'L');
    $pdf->Cell(30,$alto,$caja['cabecera']['fechacaja'],'',0,'L');
    $pdf->Cell(20,$alto,'Fecha Crea Caja:','',0,'L');
    $pdf->Cell(30,$alto,$caja['cabecera']['fechacreacion'],'',0,'L');
    $pdf->Cell(18,$alto,'Impresion:','',0,'L');
    $pdf->Cell(30,$alto,Date('Y-m-d H:i'),'',0,'L');
    $pdf->Ln();
    $pdf->Cell(20,$alto,'Saldo Inicial:','',0,'L');
    $pdf->Cell(30,$alto,"S./". number_format($caja['saldoinicial'],2),'',0,'L');
    $pdf->Cell(20,$alto,'Total Ingresos:','',0,'L');
    $pdf->Cell(30,$alto,"S./".number_format($caja['resumen']['ingresostotal'],2),'',0,'L');
    $pdf->Cell(20,$alto,'Total Egresos:','',0,'L');
    $pdf->Cell(30,$alto,"S./". number_format($caja['resumen']['egresostotal'],2),'',0,'L');
    $pdf->Cell(20,$alto,'Saldo Final:','',0,'L');
    $pdf->Cell(30,$alto,"S./". number_format($caja['saldofinal'],2),'',0,'L');
   
    
    $pdf->Ln();
    $pdf->Line(13,45,203,45);
    $pdf->Cell(20,$alto,'INGRESOS:','',0,'L');
    $pdf->Cell(30,$alto,"S./". number_format($caja['resumen']['ingresostotal'],2),'',0,'L');
    $pdf->Ln();

    $alto=4;
    $pdf->SetFont('Times','B',8);
    $pdf->Cell(50,$alto,'CONCEPTO','',0,'L');
    $pdf->Cell(15,$alto,'CANTIDAD','',0,'L');
    $pdf->Cell(20,$alto,'TOTAL','',0,'R');
    $pdf->Ln();
    $linea=0;
    $columna=0;
    $pdf->SetFont('');
    foreach ($caja['resumen']['ingresos'] as $key => $value) {
        # code...
    $pdf->Cell(50,$alto,$value['Concepto'],'',0,'L');
    $pdf->Cell(15,$alto,$value['Cantidad'],'',0,'C');
    $pdf->Cell(20,$alto,number_format($value['Total'],2),'',0,'R');
    $linea++;
    $pdf->Ln();

    }

    $pdf->Line(13,58+$linea*$alto,95,58+$linea*$alto);
    $pdf->Ln(3);
    $pdf->Cell(20,$alto,'EGRESOS:','',0,'L');
    $pdf->Cell(30,$alto,"S./".number_format($caja['resumen']['egresostotal'],2),'',0,'L');
    $pdf->Ln();

    $alto=4;
    $pdf->SetFont('Times','B',8);
    $pdf->Cell(50,$alto,'CONCEPTO','',0,'L');
    $pdf->Cell(15,$alto,'CANTIDAD','',0,'L');
    $pdf->Cell(20,$alto,'TOTAL','',0,'R');
    $pdf->Ln();
    
    $pdf->SetFont('');
    foreach ($caja['resumen']['egresos'] as $key => $value) {
        # code...
    $pdf->Cell(50,$alto,$value['Concepto'],'',0,'L');
    $pdf->Cell(15,$alto,$value['Cantidad'],'',0,'C');
    $pdf->Cell(20,$alto,number_format($value['Total'],2),'',0,'R');
    $linea++;
    $pdf->Ln();

    }
  
   


    
    

    $pdf->Output('I','ReporteCaja' . $caja['cabecera']['codigo'] . '.pdf');


    }

  
}