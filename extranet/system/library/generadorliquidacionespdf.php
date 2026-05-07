<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');
require_once __DIR__ .'/fpdf181/fpdf.php';

class Generadorliquidacionespdf {  
  private $meses=array('01'=>'Enero','02'=>'Febrero','03'=>'Marzo','04'=>'Abril','05'=>'Mayo','06'=>'Junio','07'=>'Julio','08'=>'Agosto','09'=>'Setiembre','10'=>'Octubre','11'=>'Noviembre','12'=>'Diciembre');
  public function generarConstancia($datos)
  {    
    $pdf = new FPDF('P','mm','A4');
    $pdf->SetMargins(15,5,1);
    // $pdf->SetAutoPageBreak(false);
    $pdf->SetAutoPageBreak(true, 10);
    $marco=0;
    $pdf->AddPage();
    $pdf->SetFont('Times','B',9);
    $ancho= 90;
    $alto = 3;
    $size = 8;
    $archivo=$datos["liquidacion"]['dni'];
    $numerosletras = new NumeroALetras();
    $imagenlogo="http://extranet.hagemsa.org/image/logo/HAGEMSA_Logo.png";
    $imagen="http://extranet.hagemsa.org/image/planillas/firmawilfredo.png";
    $pdf->Image($imagenlogo,14,5,40);
    $pdf->SetXY(55,5);
    $pdf->SetFont('Times','B',17);
    $pdf->Cell(145,5,'TRANSPORTES HAGEMSA S.A.C.',0,0,'C');
    $pdf->Ln();
    $pdf->SetFont('Times','',9);
    $pdf->SetX(55);
    $pdf->Cell(145,5,utf8_decode('Transportes de Carga a Nivel Nacional e Internacional - Servicio Expreso, Encomiendas,'),0,0,'C');
    $pdf->Ln();
    $pdf->SetX(55);
    $pdf->Cell(145,3,utf8_decode('Servicios Especiales, Cama Bajas, Ranflas - Mineras - Servicio de Grúas y Montacarga.'),0,0,'C');
    $pdf->Ln();
    $pdf->SetFont('Times','',8);
    $pdf->SetX(55);
    $pdf->Cell(145,5,utf8_decode('Oficina principal Arequipa: Av. Perú C-32 Lte.3 A.H. Semi-Rural - Pachacutec Tel: 054-446060 - Fax: 445999'),0,0,'C'); 
    $pdf->Ln();

    //Documento
      
    $pdf->SetFont('Times','B',10);
    $pdf->setXY(14,25);  
    $pdf->Cell(180,5,utf8_decode('LIQUIDACIÓN DE BENEFICIOS SOCIALES'),$marco,1,'C');
    $pdf->Ln();
   
    $pdf->SetFont('Times','B',$size);
    $pdf->SetFont('');
    $pdf->Cell(35,$alto,'APELLIDOS Y NOMBRES',0,0);
    $pdf->Cell(10,$alto,':',0,0,'C');
    $pdf->Cell(58,$alto,utf8_decode($datos["liquidacion"]['empleado']),0,0);
    $pdf->Cell(20,$alto,'DNI',0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'L');
    $pdf->Cell(20,$alto,$datos["liquidacion"]['dni'],0,0,'L');
    $pdf->Ln();
        
    $pdf->Cell(35,$alto,utf8_decode("MOTIVO RETIRO"),'C',0);
    $pdf->Cell(10,$alto,':',0,0,'C');
    $pdf->Cell(58,$alto,utf8_decode(strtoupper($datos["liquidacion"]['motivoretiro'])),0,0);
    $pdf->Cell(20,$alto,utf8_decode('CARGO'),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'L');
    $pdf->Cell(20,$alto,utf8_decode($datos["liquidacion"]['cargo']),0,0,'L');
    $pdf->Ln();

    $pdf->Cell(35,$alto,utf8_decode("FECHA INGRESO"),'C',0);
    $pdf->Cell(10,$alto,':',0,0,'C');
    $pdf->Cell(58,$alto,utf8_decode($datos["liquidacion"]['fechaingreso']),0,0);
    $pdf->Cell(20,$alto,utf8_decode('FECHA CESE'),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'L');
    $pdf->Cell(20,$alto,utf8_decode($datos["liquidacion"]['fechacese']),0,0,'L');
    $pdf->Ln();

    $pdf->Cell(35,$alto,utf8_decode("TIEMPO SERVICIO"),'C',0);
    $pdf->Cell(10,$alto,':',0,0,'C');
    $pdf->Cell(58,$alto,utf8_decode(strtoupper($datos["liquidacion"]['tiemposervicio'])),0,0);
    $pdf->Cell(20,$alto,utf8_decode('AFP / ONP'),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'L');
    $pdf->Cell(20,$alto,utf8_decode($datos["liquidacion"]['afponp']),0,0,'L');
    $pdf->Ln();

    $pdf->Cell(35,$alto,utf8_decode("BANCO"),'C',0);
    $pdf->Cell(10,$alto,':',0,0,'C');
    $pdf->Cell(58,$alto,utf8_decode($datos["liquidacion"]['banco']),0,0);
    $pdf->Cell(20,$alto,utf8_decode('CUENTA'),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'L');
    $pdf->Cell(20,$alto,utf8_decode($datos["liquidacion"]['cuenta']),0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Times','',7); 
    $pdf->Cell(45,$alto,utf8_decode("DÍAS FALTOS/SUSP"),'C',0);
    $pdf->MultiCell(135,$alto,utf8_decode($datos["liquidacion"]['resumen']),0, 'J');
    $pdf->Ln();
    
    $pdf->Ln();
    $pdf->SetFont('Times','B',$size);    
    $pdf->Cell(66,$alto,utf8_decode('REMUNERACIÓN COMPUTABLE'),1,0,'L');
    $pdf->Cell(35,$alto,utf8_decode('CTS TRUNCA'),'BRT',0,'C'); 
    $pdf->Cell(32,$alto,utf8_decode('VACACIONES'),1,0,'C');
    $pdf->Cell(47,$alto,utf8_decode('GRATIFICACIONES'),'BRT',0,'C');  
    $pdf->Ln();

    $pdf->SetFont('Times','',$size);
    $pdf->Cell(66,$alto,utf8_decode("Sueldo Básico"),'LR',0,'L');
    $pdf->Cell(35,$alto,utf8_decode(number_format($datos["datos_cts"]["periodo_trunco"]["sueldobasico"], 2, '.', ',')),'R',0,'R'); 
    $pdf->Cell(32,$alto,utf8_decode(number_format($datos["datos_vac"]["sueldobasico"], 2, '.', ',')),'LR',0,'R');
    $pdf->Cell(47,$alto,utf8_decode(number_format($datos["datos_grati"]["sueldobasico"], 2, '.', ',')),'R',0,'R');  
    $pdf->Ln();

    $pdf->Cell(66,$alto,utf8_decode("Promedio Bonos"),'LR',0,'L');
    $pdf->Cell(35,$alto,utf8_decode(number_format($datos["datos_cts"]["periodo_trunco"]["prombonos"], 2, '.', ',')),'R',0,'R'); 
    $pdf->Cell(32,$alto,utf8_decode(number_format($datos["datos_vac"]["prombonos"], 2, '.', ',')),'LR',0,'R');
    $pdf->Cell(47,$alto,utf8_decode(number_format($datos["datos_grati"]["prombonos"], 2, '.', ',')),'R',0,'R');  
    $pdf->Ln();

    $pdf->Cell(66,$alto,utf8_decode("Asig. Familiar"),'LR',0,'L');
    $pdf->Cell(35,$alto,utf8_decode(number_format($datos["datos_cts"]["periodo_trunco"]["asigfamiliar"], 2, '.', ',')),'R',0,'R'); 
    $pdf->Cell(32,$alto,utf8_decode(number_format($datos["datos_vac"]["asigfamiliar"], 2, '.', ',')),'LR',0,'R');
    $pdf->Cell(47,$alto,utf8_decode(number_format($datos["datos_grati"]["asigfamiliar"], 2, '.', ',')),'R',0,'R');  
    $pdf->Ln();

    $pdf->Cell(66,$alto,utf8_decode("Prom. Gratificaciones (1/6)"),'LRB',0,'L');
    $pdf->Cell(35,$alto,utf8_decode(number_format($datos["datos_cts"]["periodo_trunco"]["gratificaciones"], 2, '.', ',')),'RB',0,'R'); 
    $pdf->Cell(32,$alto,utf8_decode(number_format(0.00, 2, '.', ',')),'LRB',0,'R');
    $pdf->Cell(47,$alto,utf8_decode(number_format(0.00, 2, '.', ',')),'RB',0,'R');  
    $pdf->Ln();

    $pdf->SetFont('Times','B',$size);
    $pdf->Cell(66,$alto,utf8_decode("TOTAL REMUNERACIÓN COMPUTABLE"),'LRB',0,'L');
    $pdf->Cell(35,$alto,utf8_decode(number_format($datos["datos_cts"]["periodo_trunco"]["totalcomputable"], 2, '.', ',')),'RB',0,'R'); 
    $pdf->Cell(32,$alto,utf8_decode(number_format($datos["datos_vac"]["totalcomputable"], 2, '.', ',')),'LRB',0,'R');
    $pdf->Cell(47,$alto,utf8_decode(number_format($datos["datos_grati"]["totalcomputable"], 2, '.', ',')),'RB',0,'R');  
    $pdf->Ln();
    $pdf->Ln();

    $pdf->SetFont('Times','B',$size);
    $pdf->Cell($ancho,$alto,utf8_decode("1. COMPENSACIÓN POR TIEMPO DE SERVICIOS"),'LRBT',0,'L');
    $pdf->Ln();
    $pdf->SetFont('Times','',$size);
    $pdf->Cell(22,$alto,utf8_decode("Periodo cancelado "),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(58,$alto,utf8_decode($datos["datos_cts"]["periodo_cancelado"]),0,0,'L');
    $pdf->Ln();
    
    $pdf->Cell(22,$alto,utf8_decode("Periodo por liquidar "),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(58,$alto,utf8_decode($datos["datos_cts"]["periodo_trunco"]["periodo"]),0,0);
    $pdf->Ln();
    
    $pdf->Cell(22,$alto,utf8_decode("Por los meses "),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode($datos["datos_cts"]["periodo_trunco"]["meses"]["cantidad"]),0,0);
    $pdf->Cell(32,$alto,utf8_decode(number_format($datos["datos_cts"]["periodo_trunco"]["meses"]["valor"], 2, '.', ',')),0,0,'R');
    $pdf->Ln();
    $pdf->Cell(22,$alto,utf8_decode("Por los días "),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode($datos["datos_cts"]["periodo_trunco"]["dias"]["cantidad"]),0,0);
    $pdf->Cell(32,$alto,utf8_decode(number_format($datos["datos_cts"]["periodo_trunco"]["dias"]["valor"], 2, '.', ',')),0,0,'R');
    $pdf->Ln();

    foreach ($datos["datos_cts"]["periodosxliquidar"] as $key => $value) {
      $pdf->SetFont('Times','B',$size);    
      $pdf->Cell(66,$alto,utf8_decode(''),0,0,'L');
      $pdf->Cell(35,$alto,utf8_decode('Sueldo Básico'),'LBT',0,'C'); 
      $pdf->Cell(15,$alto,utf8_decode('Asig. Fam.'),'LBT',0,'C');
      $pdf->Cell(17,$alto,utf8_decode('Prom. Bonos'),'LBT',0,'C');  
      $pdf->Cell(22,$alto,utf8_decode('1/6 Gratificación'),'LBT',0,'C');
      $pdf->Cell(25,$alto,utf8_decode('Total Computable'),1,0,'C');
      $pdf->Ln();
      $pdf->SetFont('Times','',$size);
      $pdf->Cell(22,$alto,utf8_decode("Periodo por liquidar "),0,0,'L');
      $pdf->Cell(5,$alto,':',0,0,'R');
      $pdf->Cell(39,$alto,utf8_decode($value['periodo']),0,0);
      $pdf->Cell(35,$alto,utf8_decode(number_format($value['sueldobasico'], 2, '.', ',')),'LB',0,'C');
      $pdf->Cell(15,$alto,utf8_decode(number_format($value['asigfam'], 2, '.', ',')),'LB',0,'C');
      $pdf->Cell(17,$alto,utf8_decode(number_format($value['bonos'], 2, '.', ',')),'LB',0,'C');
      $pdf->Cell(22,$alto,utf8_decode(number_format($value['gratificacion'], 2, '.', ',')),'LB',0,'C');
      $pdf->Cell(25,$alto,utf8_decode(number_format($value['total'], 2, '.', ',')),'LBR',0,'R');
      $pdf->Ln();
      $pdf->Cell(22,$alto,utf8_decode("Por los meses "),0,0,'L');
      $pdf->Cell(5,$alto,':',0,0,'R');
      $pdf->Cell(74,$alto,utf8_decode($value['meses']["cantidad"]),0,0);
      $pdf->Cell(32,$alto,utf8_decode(number_format($value['meses']["valor"], 2, '.', ',')),0,0,'R');
      $pdf->Ln();
      $pdf->Cell(22,$alto,utf8_decode("Por los días "),0,0,'L');
      $pdf->Cell(5,$alto,':',0,0,'R');
      $pdf->Cell(74,$alto,utf8_decode($value['dias']["cantidad"]),0,0);
      $pdf->Cell(32,$alto,utf8_decode(number_format($value['dias']["valor"], 2, '.', ',')),0,0,'R');
      $pdf->Ln();
      $pdf->Cell(101,$alto,utf8_decode("Intereses "),0,0,'L');
      $pdf->Cell(32,$alto,utf8_decode(number_format($value['intereses'], 2, '.', ',')),0,0,'R');
      $pdf->Ln();  
    }

    $pdf->Cell(155,$alto,utf8_decode("Total compensación tiempo de servicios :"),0,0,'L');        
    $pdf->Cell(25,$alto,utf8_decode(number_format($datos["liquidacion"]["totalcts"], 2, '.', ',')),1,0,'R');
    $pdf->Ln(); 
    $pdf->Ln();
    $pdf->SetFont('Times','B',$size);
    $pdf->Cell($ancho,$alto,utf8_decode("2. VACACIONES TRUNCAS"),'LRBT',0,'L');
    $pdf->Ln();
    $pdf->SetFont('Times','',$size);
    $pdf->Cell(22,$alto,utf8_decode("Por los años "),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode($datos["datos_vac"]["cantaniosxliquidar"]),0,0);
    $pdf->Cell(32,$alto,utf8_decode(number_format($datos["datos_vac"]["montoaniosxliquidar"], 2, '.', ',')),0,0,'R');
    $pdf->Ln();
    $pdf->Cell(22,$alto,utf8_decode("Por los meses "),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode($datos["datos_vac"]["cantmesesxliquidar"]),0,0);
    $pdf->Cell(32,$alto,utf8_decode(number_format($datos["datos_vac"]["montomesesxliquidar"], 2, '.', ',')),0,0,'R');
    $pdf->Ln();
    $pdf->Cell(22,$alto,utf8_decode("Por los días "),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode($datos["datos_vac"]["cantdiasxliquidar"]),0,0);
    $pdf->Cell(32,$alto,utf8_decode(number_format($datos["datos_vac"]["montodiasxliquidar"], 2, '.', ',')),0,0,'R');
    $pdf->Ln();
    $pdf->Cell(22,$alto,utf8_decode("Días gozados "),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode($datos["datos_vac"]["cantdiasgozados"]),0,0);
    $pdf->Cell(32,$alto,utf8_decode('('.number_format($datos["datos_vac"]["montodiasgozados"], 2, '.', ',').')'),'B',0,'R');
    $pdf->Ln();
    $pdf->Cell(155,$alto,utf8_decode("Total vacaciones truncas :"),0,0,'L');        
    $pdf->Cell(25,$alto,utf8_decode(number_format($datos["liquidacion"]["totalvacacionestruncas"], 2, '.', ',')),1,0,'R');
    $pdf->Ln(); 
    

    $pdf->Ln();
    $pdf->SetFont('Times','B',$size);
    $pdf->Cell($ancho,$alto,utf8_decode("3. GRATIFICACIONES TRUNCAS"),'LRBT',0,'L');
    $pdf->Ln();
    $pdf->SetFont('Times','',$size);
    $pdf->Cell(22,$alto,utf8_decode("Periodo por liquidar "),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode($datos["datos_grati"]["periodo"]),0,0);    
    $pdf->Ln();
    $pdf->Cell(22,$alto,utf8_decode("Por los meses "),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode($datos["datos_grati"]["cantmesesxliquidar"]),0,0);
    $pdf->Cell(32,$alto,utf8_decode(number_format($datos["datos_grati"]["montomesesxliquidar"], 2, '.', ',')),0,0,'R');
    $pdf->Ln();
    $pdf->Cell(22,$alto,utf8_decode("Por los días "),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode($datos["datos_grati"]["cantdiasxliquidar"]),0,0);
    $pdf->Cell(32,$alto,utf8_decode(number_format($datos["datos_grati"]["montodiasxliquidar"], 2, '.', ',')),0,0,'R');
    $pdf->Ln();
    $pdf->Cell(33,$alto,utf8_decode("Gratificació extraordinaria"),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'L');
    $pdf->Cell(64,$alto,utf8_decode(($datos["datos_grati"]["eps"]) ? "6.75%" : "9%"),0,0);
    $pdf->Cell(31,$alto,utf8_decode(number_format($datos["datos_grati"]["gratiextraord"], 2, '.', ',')),0,0,'R');
    $pdf->Ln();
    $pdf->Cell(33,$alto,utf8_decode("Total gratificaciones truncas"),0,0,'L');
    $pdf->Cell(5,$alto,utf8_decode(":"),0,0,'L');
    $pdf->Cell(117,$alto,utf8_decode(""),0,0,'L');        
    $pdf->Cell(25,$alto,utf8_decode(number_format($datos["liquidacion"]["totalgratitruncas"], 2, '.', ',')),1,0,'R');
    $pdf->Ln(); 

    $pdf->Ln();
    $pdf->SetFont('Times','B',$size);
    $pdf->Cell($ancho,$alto,utf8_decode("4. OTROS INGRESOS"),'LRBT',0,'L');
    $pdf->Ln();
    $pdf->SetFont('Times','',$size);
    $pdf->Cell(22,$alto,utf8_decode("Remuneración trunca"),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode('06 días de remuneración nov. 2020'),0,0);    
    $pdf->Cell(32,$alto,utf8_decode(number_format(0.00, 2, '.', ',')),0,0,'R');
    $pdf->Cell(22,$alto,utf8_decode(''),0,0); 
    $pdf->Cell(25,$alto,utf8_decode(number_format(0.00, 2, '.', ',')),1,0,'R');
    $pdf->Ln();
    $pdf->Cell(22,$alto,utf8_decode("Reintegros afectos"),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode('-'),0,0);    
    $pdf->Cell(32,$alto,utf8_decode('-'),0,0,'R');
    $pdf->Cell(22,$alto,utf8_decode(''),0,0); 
    $pdf->Cell(25,$alto,utf8_decode(number_format(0.00, 2, '.', ',')),1,0,'R');
    $pdf->Ln();
    $pdf->Cell(22,$alto,utf8_decode("Suma a título de gracia"),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode('-'),0,0);    
    $pdf->Cell(32,$alto,utf8_decode(number_format(0.00, 2, '.', ',')),0,0,'R');
    $pdf->Cell(22,$alto,utf8_decode(''),0,0); 
    $pdf->Cell(25,$alto,utf8_decode(number_format(0.00, 2, '.', ',')),1,0,'R');
    $pdf->Ln();

    $pdf->Ln();
    $pdf->SetFont('Times','B',$size);
    $pdf->Cell($ancho,$alto,utf8_decode("5. DESCUENTOS"),'LRBT',0,'L');
    $pdf->Ln();
    $pdf->SetFont('Times','',$size);
    $pdf->Cell(22,$alto,utf8_decode("ONP"),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode('13%'),0,0);    
    $pdf->Cell(32,$alto,utf8_decode(number_format(0.00, 2, '.', ',')),0,0,'R');
    $pdf->Cell(22,$alto,utf8_decode(''),0,0); 
    $pdf->Cell(25,$alto,utf8_decode(''),0,0,'R');
    $pdf->Ln();
    $pdf->Cell(22,$alto,utf8_decode("Renta de 5ta"),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode('-'),0,0);    
    $pdf->Cell(32,$alto,utf8_decode('-'),0,0,'R');
    $pdf->Cell(22,$alto,utf8_decode(''),0,0); 
    $pdf->Cell(25,$alto,utf8_decode(''),'B',0,'R');
    $pdf->Ln();
    $pdf->Cell(22,$alto,utf8_decode("Retención judicial"),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode('-'),0,0);    
    $pdf->Cell(32,$alto,utf8_decode('-'),0,0,'R');
    $pdf->Cell(22,$alto,utf8_decode(''),0,0); 
    $pdf->Cell(25,$alto,utf8_decode(''),'B',0,'R');
    $pdf->Ln();
    $pdf->Cell(22,$alto,utf8_decode("Otros descuentos"),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode('-'),0,0);    
    $pdf->Cell(32,$alto,utf8_decode('-'),0,0,'R');
    $pdf->Cell(22,$alto,utf8_decode(''),0,0); 
    $pdf->Cell(25,$alto,utf8_decode(''),'B',0,'R');
    $pdf->Ln();
    $pdf->Cell(22,$alto,utf8_decode("Total descuentos"),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode('-'),0,0);    
    $pdf->Cell(32,$alto,utf8_decode('-'),0,0,'R');
    $pdf->Cell(22,$alto,utf8_decode(''),0,0); 
    $pdf->Cell(25,$alto,utf8_decode(number_format(0.00, 2, '.', ',')),'B',0,'R');
    $pdf->Ln();    
    $pdf->Cell(155,$alto,utf8_decode("TOTAL A PAGAR :"),0,0,'L');
    $pdf->Cell(25,$alto,utf8_decode(number_format($datos["liquidacion"]["totalpagar"], 2, '.', ',')),1,0,'R');
    $pdf->Ln(); 

    $pdf->Ln();
    $pdf->SetFont('Times','B',$size);
    $pdf->Cell($ancho,$alto,utf8_decode("6. APORTACIONES EMPLEADOR"),'LRBT',0,'L');
    $pdf->Ln();
    $pdf->SetFont('Times','',$size);
    $pdf->Cell(22,$alto,utf8_decode("Essalud"),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode('9%'),0,0);    
    $pdf->Cell(32,$alto,utf8_decode(number_format(0.00, 2, '.', ',')),0,0,'R');
    $pdf->Cell(22,$alto,utf8_decode(''),0,0); 
    $pdf->Cell(25,$alto,utf8_decode(''),0,0,'R');
    $pdf->Ln();
    $pdf->Ln();
    $pdf->Cell(22,$alto,utf8_decode("SON"),0,0,'L');
    $pdf->Cell(5,$alto,':',0,0,'R');
    $pdf->Cell(74,$alto,utf8_decode($numerosletras->convert($datos["liquidacion"]["totalpagar"])),0,0); 
    $pdf->Ln();
    $pdf->Ln();
    $pdf->SetFont('Times','','7');
    $pdf->Cell(180,$alto,utf8_decode('Declaro haber recibido de TRANSPORTES HAGEMSA SAC la cantidad arriba indicada por concepto de beneficios sociales por el periodo que ha venido laborando, no teniendo'),0,0);
    $pdf->Ln();
    $pdf->Cell(180,$alto,utf8_decode(' reclamo alguno firmo la presente en señal de conformidad.'),0,0);
    $pdf->Ln();
    $pdf->Ln();
    $pdf->Cell(180,$alto,utf8_decode('Arequipa, '.date("d") . " del " . $this->meses[date("m")]. " del " . date("Y")),0,0);
    $pdf->Ln();
    

    
    //Firma
    $pdf->setXY(10, 255);
    $pdf->Image($imagen,$pdf->GetX()+20 ,$pdf->GetY(),42);

    $pdf->Line(10, 275, 100, 275);
    $pdf->setXY(10, 275);
    $pdf->Cell(85, 5, utf8_decode("TRANSPORTES HAGEMSA"), $marco, 1, 'C');

    $pdf->Line(110, 275, 180, 275);
    $pdf->setXY(100, 275);
    $pdf->Cell(85, 5, utf8_decode($datos["liquidacion"]['empleado']), $marco, 1, 'C');


    $pdf->Output('D',$archivo.'.pdf');
  }
}