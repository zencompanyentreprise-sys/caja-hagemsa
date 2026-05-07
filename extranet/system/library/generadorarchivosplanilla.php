<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';


class GeneradorArchivosPlanilla {

public function generaafp($datos)
{
 
$objPHPExcel = new PHPExcel();
$objPHPExcel->setActiveSheetIndex(0);

$contador=0;

foreach($datos as $key => $value) {
   $contador++;
   $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$contador);
   $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$value['cuspp'] );
   $objPHPExcel->getActiveSheet()->getStyle('B'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
   $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,$value['idtipodocumento'] );
   $objPHPExcel->getActiveSheet()->getStyle('C'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
   $objPHPExcel->getActiveSheet()->setCellValue('D'.$contador,$value['numerodocumento'] );
   $objPHPExcel->getActiveSheet()->getStyle('D'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
   $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$value['apellidopaterno'] );
   $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value['apellidomaterno'] );
   $objPHPExcel->getActiveSheet()->setCellValue('G'.$contador,$value['nombres'] );

   $valorh="S";
   if($value['fechacese']!='0000-00-00' || !isset($value['fechacese']))
   {
      $valorh='N';
   }


   $valori="N";
   $fechavalor=explode('-', $value['fechaingreso']);
   if((int)$value['mes']==(int)$fechavalor[1] && $value['anio']==$fechavalor[0])
   {
      $valori='S';
   }

   $valorj="N";
   $fechavalor=explode('-', $value['fechacese']);
   if((int)$value['mes']==(int)$fechavalor[1] && $value['anio']==$fechavalor[0])
   {
      $valorj='S';
   }

   $objPHPExcel->getActiveSheet()->setCellValue('H'.$contador,$valorh );
   $objPHPExcel->getActiveSheet()->setCellValue('I'.$contador,$valori );
   $objPHPExcel->getActiveSheet()->setCellValue('J'.$contador,$valorj);
   $objPHPExcel->getActiveSheet()->setCellValue('K'.$contador,'' );
   $objPHPExcel->getActiveSheet()->setCellValue('L'.$contador,$value['totalingresosafectos'] );
   $objPHPExcel->getActiveSheet()->getStyle('L'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER_00);
   
   $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'0' );
   $objPHPExcel->getActiveSheet()->setCellValue('N'.$contador,'0' );
   $objPHPExcel->getActiveSheet()->setCellValue('O'.$contador,'0' );
   $objPHPExcel->getActiveSheet()->setCellValue('P'.$contador,'N' );
}

$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);    
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);    

$objPHPExcel->getActiveSheet()->setTitle('AFP');
$objPHPExcel->setActiveSheetIndex(0);


// Redirect output to a client’s web browser (Excel2007)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="afp.xlsx"');
header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
header('Cache-Control: max-age=1');

// If you're serving to IE over SSL, then the following may be needed
header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header ('Pragma: public'); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');


}


public function generacuenta($datos)
{

  
   $objPHPExcel = new PHPExcel();
   $objPHPExcel->setActiveSheetIndex(0);

   $objPHPExcel->getActiveSheet()->setCellValue('A1','TipoDoc');
   $objPHPExcel->getActiveSheet()->setCellValue('B1','NumeroDoc' );
   $objPHPExcel->getActiveSheet()->setCellValue('C1','Apellidos Paterno' );
   $objPHPExcel->getActiveSheet()->setCellValue('D1','Apellidos Materno' );
   $objPHPExcel->getActiveSheet()->setCellValue('E1','Primer Nombre' );
   $objPHPExcel->getActiveSheet()->setCellValue('F1','Segundo Nombre' );
   $objPHPExcel->getActiveSheet()->setCellValue('G1','Fecha Nacimiento' );
   $objPHPExcel->getActiveSheet()->setCellValue('H1','Fecha Ingreso Empresa' );
   $objPHPExcel->getActiveSheet()->setCellValue('I1','Banco' );
   $objPHPExcel->getActiveSheet()->setCellValue('J1','Cuenta' );
   $objPHPExcel->getActiveSheet()->setCellValue('K1','Ingresos Brutos Mensuales' );

   $contador=1;

foreach($datos as $key => $value) {
   $contador++;
   $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$value['idtipodocumento']);
   $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$value['numerodocumento'] );
   $objPHPExcel->getActiveSheet()->getStyle('B'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
   $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,$value['apellidopaterno'] );
   $objPHPExcel->getActiveSheet()->getStyle('C'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
   $objPHPExcel->getActiveSheet()->setCellValue('D'.$contador,$value['apellidomaterno'] );
   $objPHPExcel->getActiveSheet()->getStyle('D'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
   $nombres=explode(' ', $value['nombres']);
   $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$nombres[0]);
   $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,(isset($nombres[1]))?$nombres[1]:'');
   $fecha=explode('-',$value['fechanacimiento']);
   $objPHPExcel->getActiveSheet()->setCellValue('G'.$contador,$fecha[2]."/".$fecha[1]."/".$fecha[0] );
   $fecha=explode('-',$value['fechaingreso']);
   $objPHPExcel->getActiveSheet()->setCellValue('H'.$contador,$fecha[2]."/".$fecha[1]."/".$fecha[0] );
   $objPHPExcel->getActiveSheet()->setCellValue('I'.$contador,$value['nombre'] );
   $objPHPExcel->getActiveSheet()->getStyle('J'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
   $objPHPExcel->getActiveSheet()->setCellValue('J'.$contador,(string)$value['numcuentapago'] );
     
   $objPHPExcel->getActiveSheet()->setCellValue('K'.$contador,$value['remuneracionbasica'] );

  $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(30);
$objPHPExcel->getActiveSheet()->setTitle('Cuenta');
$objPHPExcel->setActiveSheetIndex(0);

}
// Redirect output to a client’s web browser (Excel2007)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="cuenta.xlsx"');
header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
header('Cache-Control: max-age=1');

// If you're serving to IE over SSL, then the following may be needed
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header('Pragma: public'); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');


}

public function generasap($datos)
{
    //mes
    $mestexto = '';
    switch ($datos[0]['mes']) {
    case 1:
        $mestexto = 'Enero';
        break;
    case 2:
        $mestexto = 'Febrero';
        break;
    case 3:
        $mestexto = 'Marzo';
        break;
    case 4:
        $mestexto = 'Abril';
        break;
    case 5:
        $mestexto = 'Mayo';
        break;
    case 6:
        $mestexto = 'Junio';
        break;
    case 7:
        $mestexto = 'Julio';
        break;
    case 8:
        $mestexto = 'Agosto';
        break;
    case 9:
        $mestexto = 'Setiembre';
        break;
    case 10:
        $mestexto = 'Octubre';
        break;
    case 11:
        $mestexto = 'Noviembre';
        break;
    case 12:
        $mestexto = 'Diciembre';
        break;
    }
    
    $mes = $datos[0]['anio'].'-'.$datos[0]['mes'];
    $aux= date('Y-m-d', strtotime("{$mes} + 1 month"));
    $ultimodia = date('Ymd', strtotime("{$aux} - 1 day"));
 


  
   $objPHPExcel = new PHPExcel();
   $objPHPExcel->createSheet();
   $objPHPExcel->setActiveSheetIndex(0);

   $objPHPExcel->getActiveSheet()->setCellValue('A1','RecordKey');
   $objPHPExcel->getActiveSheet()->setCellValue('B1','Memo' );
   $objPHPExcel->getActiveSheet()->setCellValue('C1','ReferenceDate' );
   $objPHPExcel->getActiveSheet()->setCellValue('D1','TaxDate' );
   $objPHPExcel->getActiveSheet()->setCellValue('E1','DueDate' );
   $objPHPExcel->getActiveSheet()->setCellValue('F1','TransactionCode' );
   
   //cabecera
   $objPHPExcel->getActiveSheet()->setCellValue('A3',1);
   $objPHPExcel->getActiveSheet()->setCellValue('B3','Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
   $objPHPExcel->getActiveSheet()->setCellValue('C3',$ultimodia );
   $objPHPExcel->getActiveSheet()->setCellValue('D3',$ultimodia );
   $objPHPExcel->getActiveSheet()->setCellValue('E3',$ultimodia );
   $objPHPExcel->getActiveSheet()->setCellValue('F3','PLA' );

$objPHPExcel->getActiveSheet()->setTitle('Cabecera');

$objPHPExcel->createSheet();
$objPHPExcel->setActiveSheetIndex(1);

 $objPHPExcel->getActiveSheet()->setCellValue('A1','RecordKey');
   $objPHPExcel->getActiveSheet()->setCellValue('B1','LineNum' );
   $objPHPExcel->getActiveSheet()->setCellValue('C1','AccountCode' );
   $objPHPExcel->getActiveSheet()->setCellValue('D1','ShortName' );
   $objPHPExcel->getActiveSheet()->setCellValue('E1','Debit' );
   $objPHPExcel->getActiveSheet()->setCellValue('F1','Credit' );
   
   $objPHPExcel->getActiveSheet()->setCellValue('G1','FCCurrency' );
   $objPHPExcel->getActiveSheet()->setCellValue('H1','FCDebit' );
   $objPHPExcel->getActiveSheet()->setCellValue('I1','FCCredit' );
   $objPHPExcel->getActiveSheet()->setCellValue('J1','CostingCode' );
   $objPHPExcel->getActiveSheet()->setCellValue('K1','CostingCode2' );
    $objPHPExcel->getActiveSheet()->setCellValue('L1','CostingCode2' );
   $objPHPExcel->getActiveSheet()->setCellValue('M1','LineMemo' );
   $objPHPExcel->getActiveSheet()->setCellValue('N1','Reference2' );
   $objPHPExcel->getActiveSheet()->setCellValue('O1','AdditionalReference' );
    $objPHPExcel->getActiveSheet()->setCellValue('P1','TaxDate' );
   $objPHPExcel->getActiveSheet()->setCellValue('Q1','DueDate' );
   
    $contador=2;
    $valorig['1']['valor'] =0;
    $valorig['3']['valor'] = 0;
    $valorig['12']['valor'] = 0;
    $valorig['14']['valor'] = 0;
    $valorig['0']['valor'] = 0;
    
    $valorig['1']['remespe'] =0;
    $valorig['3']['remespe'] = 0;
    $valorig['12']['remespe'] = 0;
    $valorig['14']['remespe'] = 0;
    $valorig['0']['remespe'] = 0;
    
    $valorig['1']['vacaci'] =0;
    $valorig['3']['vacaci'] = 0;
    $valorig['12']['vacaci'] = 0;
    $valorig['14']['vacaci'] = 0;
    $valorig['0']['vacaci'] = 0;
    
 $valorig['1']['asifami'] =0;
    $valorig['3']['asifami'] = 0;
    $valorig['12']['asifami'] = 0;
    $valorig['14']['asifami'] = 0;
    $valorig['0']['asifami'] = 0;
    
     $valorig['1']['horextra'] =0;
    $valorig['3']['horextra'] = 0;
    $valorig['12']['horextra'] = 0;
    $valorig['14']['horextra'] = 0;
    $valorig['0']['horextra'] = 0;
    
         $valorig['1']['bonoprodu'] =0;
    $valorig['3']['bonoprodu'] = 0;
    $valorig['12']['bonoprodu'] = 0;
    $valorig['14']['bonoprodu'] = 0;
    $valorig['0']['bonoprodu'] = 0;
    
             $valorig['1']['bonoconcen'] =0;
    $valorig['3']['bonoconcen'] = 0;
    $valorig['12']['bonoconcen'] = 0;
    $valorig['14']['bonoconcen'] = 0;
    $valorig['0']['bonoconcen'] = 0;
    
                 $valorig['1']['bonoexpre'] =0;
    $valorig['3']['bonoexpre'] = 0;
    $valorig['12']['bonoexpre'] = 0;
    $valorig['14']['bonoexpre'] = 0;
    $valorig['0']['bonoexpre'] = 0;
    
                     $valorig['1']['totalretencion'] =0;
    $valorig['3']['totalretencion'] = 0;
    $valorig['12']['totalretencion'] = 0;
    $valorig['14']['totalretencion'] = 0;
    $valorig['0']['totalretencion'] = 0;
    
                     $valorig['1']['essalud'] =0;
    $valorig['3']['essalud'] = 0;
    $valorig['12']['essalud'] = 0;
    $valorig['14']['essalud'] = 0;
    $valorig['0']['essalud'] = 0;
    
    
    $valorig['1']['totaldescuentos'] =0;
    $valorig['3']['totaldescuentos'] = 0;
    $valorig['12']['totaldescuentos'] = 0;
    $valorig['14']['totaldescuentos'] = 0;
    $valorig['0']['totaldescuentos'] = 0;
    
    $valorig['1']['onp'] =0;
    $valorig['3']['onp'] = 0;
    $valorig['12']['onp'] = 0;
    $valorig['14']['onp'] = 0;
    $valorig['0']['onp'] = 0;
    
    $valorig['1']['essavida'] =0;
    $valorig['3']['essavida'] = 0;
    $valorig['12']['essavida'] = 0;
    $valorig['14']['essavida'] = 0;
    $valorig['0']['essavida'] = 0;

    
      $acumafp['11']['valor'] =0;
  $acumafp['14']['valor'] =0;
  $acumafp['13']['valor'] =0;
  $acumafp['15']['valor'] =0;
    
    

foreach($datos as $key => $value) {
   $contador++;
   $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
   $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
   //$objPHPExcel->getActiveSheet()->getStyle('B'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
   $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000076318');
   //$objPHPExcel->getActiveSheet()->getStyle('C'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
   $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value['netopagar'] );
   //$objPHPExcel->getActiveSheet()->getStyle('F'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
  
   $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$value['anio']);

   $objPHPExcel->getActiveSheet()->setCellValue('O'.$contador,'E000'.$value['numerodocumento']);
  
  if($value['arendir'] > 0){
      $contador++;
       $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
       $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);

       $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000075221');
       $objPHPExcel->getActiveSheet()->setCellValue('D'.$contador,'E000'.$value['numerodocumento']);
       $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$value['arendir'] );
       //$objPHPExcel->getActiveSheet()->getStyle('F'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      
       $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$value['anio']);
  }
  
  if($value['subsidio'] > 0){
      $contador++;
       $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
       $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);

       $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000075274');
       $objPHPExcel->getActiveSheet()->setCellValue('D'.$contador,'E000'.$value['numerodocumento']);
       $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$value['subsidio'] );
       //$objPHPExcel->getActiveSheet()->getStyle('F'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      
       $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$value['anio']);
  }
  
  if($value['presperso'] > 0){
      $contador++;
       $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
       $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);

       $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000075216');
       $objPHPExcel->getActiveSheet()->setCellValue('D'.$contador,'E000'.$value['numerodocumento']);
       $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value['presperso'] );
       //$objPHPExcel->getActiveSheet()->getStyle('F'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      
       $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$value['anio']);
  }
  if($value['viatico'] > 0){
      $contador++;
       $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
       $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);

       $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000075221');
       $objPHPExcel->getActiveSheet()->setCellValue('D'.$contador,'E000'.$value['numerodocumento']);
       $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value['viatico'] );
       //$objPHPExcel->getActiveSheet()->getStyle('F'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      
       $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$value['anio']);
  }
  if($value['desbonoexpre'] > 0){
      $contador++;
       $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
       $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);

       $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000075228');
       $objPHPExcel->getActiveSheet()->setCellValue('D'.$contador,'E000'.$value['numerodocumento']);
       $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value['desbonoexpre'] );
      
       $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$value['anio']);
  }
  
  if($value['desdiversas'] > 0){
      $contador++;
       $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
       $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);

       $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000075255');
       $objPHPExcel->getActiveSheet()->setCellValue('D'.$contador,'E000'.$value['numerodocumento']);
       $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value['desdiversas'] );
      
       $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$value['anio']);
  }
  
  if($value['desentrerendi'] > 0){
      $contador++;
       $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
       $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);

       $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000075220');
       $objPHPExcel->getActiveSheet()->setCellValue('D'.$contador,'E000'.$value['numerodocumento']);
       $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value['desentrerendi'] );
      
       $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$value['anio']);
  }
  
  if($value['remespecial'] > 0){
      $contador++;
       $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
       $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);

       $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000076323');
       $objPHPExcel->getActiveSheet()->setCellValue('D'.$contador,'E000'.$value['numerodocumento']);
       $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value['remespecial'] );
      
       $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$value['anio']);
  }
  
  if($value['desjudi'] > 0){
      $contador++;
       $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
       $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);

       $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000076518');
       $objPHPExcel->getActiveSheet()->setCellValue('D'.$contador,'E000'.$value['numerodocumento']);
       $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value['desjudi'] );
      
       $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$value['anio']);
  }
  
  if($value['desconv'] > 0){
      $contador++;
       $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
       $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);

       $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000076519');
       $objPHPExcel->getActiveSheet()->setCellValue('D'.$contador,'E000'.$value['numerodocumento']);
       $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value['desconv'] );
      
       $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$value['anio']);
  }
  
  

  

     

  if($value['idcuenta'] == 1){    //antapacay
    $valorig['1']['valor'] = $value['valorig'] + $valorig['1']['valor'] ;
    $valorig['1']['codigocliente'] ='01000000';
    $valorig['1']['remespe'] = $value['remespe'] + $valorig['1']['remespe'] ;
    $valorig['1']['vacaci'] = $value['vacaci'] + $valorig['1']['vacaci'] ;
    $valorig['1']['asifami'] = $value['asifami'] + $valorig['1']['asifami'] ;
    $valorig['1']['horextra'] = $value['horextra'] + $valorig['1']['horextra'] ;
    $valorig['1']['bonoprodu'] = $value['bonoprodu'] + $valorig['1']['bonoprodu'] ;
    $valorig['1']['bonoconcen'] = $value['bonoconcen'] + $valorig['1']['bonoconcen'] ;
    $valorig['1']['bonoexpre'] = $value['bonoexpre'] + $valorig['1']['bonoexpre'] ;
    $valorig['1']['totalretencion'] = $value['totalretencion'] + $valorig['1']['totalretencion'] ;
    $valorig['1']['essalud'] = $value['essalud'] + $valorig['1']['essalud'] ;
    $valorig['1']['totaldescuentos'] = $value['totaldescuentos'] + $valorig['1']['totaldescuentos'] ;
    $valorig['1']['onp'] = $value['onp'] + $valorig['1']['onp'] ;
    $valorig['1']['essavida'] = $value['essavida'] + $valorig['1']['essavida'] ;

    
  }elseif($value['idcuenta'] == 3){   //bambas
      $valorig['3']['valor'] = $value['valorig'] +  $valorig['3']['valor'] ;
      $valorig['3']['codigocliente'] ='02000000';
      $valorig['3']['remespe'] = $value['remespe'] + $valorig['3']['remespe'] ;
      $valorig['3']['vacaci'] = $value['vacaci'] + $valorig['3']['vacaci'] ;
      $valorig['3']['asifami'] = $value['asifami'] + $valorig['3']['asifami'] ;
      $valorig['3']['horextra'] = $value['horextra'] + $valorig['3']['horextra'] ;
        $valorig['3']['bonoprodu'] = $value['bonoprodu'] + $valorig['3']['bonoprodu'] ;
        $valorig['3']['bonoconcen'] = $value['bonoconcen'] + $valorig['3']['bonoconcen'] ;
        $valorig['3']['bonoexpre'] = $value['bonoexpre'] + $valorig['3']['bonoexpre'] ;
        $valorig['3']['totalretencion'] = $value['totalretencion'] + $valorig['3']['totalretencion'] ;
        $valorig['3']['essalud'] = $value['essalud'] + $valorig['3']['essalud'] ;
                $valorig['3']['totaldescuentos'] = $value['totaldescuentos'] + $valorig['3']['totaldescuentos'] ;
        $valorig['3']['onp'] = $value['onp'] + $valorig['3']['onp'] ;
        $valorig['3']['essavida'] = $value['essavida'] + $valorig['3']['essavida'] ;

  }elseif($value['idcuenta'] == 12){   //quellaveco
      $valorig['12']['valor'] =  $value['valorig'] + $valorig['12']['valor'] ;
      $valorig['12']['codigocliente'] ='03000000';
      $valorig['12']['remespe'] = $value['remespe'] + $valorig['12']['remespe'] ;
      $valorig['12']['vacaci'] = $value['vacaci'] + $valorig['12']['vacaci'] ;
      $valorig['12']['asifami'] = $value['asifami'] + $valorig['12']['asifami'] ;
      $valorig['12']['horextra'] = $value['horextra'] + $valorig['12']['horextra'] ;
        $valorig['12']['bonoprodu'] = $value['bonoprodu'] + $valorig['12']['bonoprodu'] ;
        $valorig['12']['bonoconcen'] = $value['bonoconcen'] + $valorig['12']['bonoconcen'] ;
        $valorig['12']['bonoexpre'] = $value['bonoexpre'] + $valorig['12']['bonoexpre'] ;
        $valorig['12']['totalretencion'] = $value['totalretencion'] + $valorig['12']['totalretencion'] ;
        $valorig['12']['essalud'] = $value['essalud'] + $valorig['12']['essalud'] ;
                $valorig['12']['totaldescuentos'] = $value['totaldescuentos'] + $valorig['12']['totaldescuentos'] ;
        $valorig['12']['onp'] = $value['onp'] + $valorig['12']['onp'] ;
        $valorig['12']['essavida'] = $value['essavida'] + $valorig['12']['essavida'] ;

  }elseif($value['idcuenta'] == 14){   //cerro verde
      $valorig['14']['valor'] =$value['valorig'] + $valorig['14']['valor'];
      $valorig['14']['codigocliente'] ='25000000';
      $valorig['14']['remespe'] = $value['remespe'] + $valorig['14']['remespe'] ;
      $valorig['14']['vacaci'] = $value['vacaci'] + $valorig['14']['vacaci'] ;
      $valorig['14']['asifami'] = $value['asifami'] + $valorig['14']['asifami'] ;
      $valorig['12']['horextra'] = $value['horextra'] + $valorig['12']['horextra'] ;
        $valorig['12']['bonoprodu'] = $value['bonoprodu'] + $valorig['12']['bonoprodu'] ;
        $valorig['12']['bonoconcen'] = $value['bonoconcen'] + $valorig['12']['bonoconcen'] ;
        $valorig['12']['bonoexpre'] = $value['bonoexpre'] + $valorig['12']['bonoexpre'] ;
        $valorig['12']['totalretencion'] = $value['totalretencion'] + $valorig['12']['totalretencion'] ;
        $valorig['12']['essalud'] = $value['essalud'] + $valorig['12']['essalud'] ;
                $valorig['12']['totaldescuentos'] = $value['totaldescuentos'] + $valorig['12']['totaldescuentos'] ;
        $valorig['12']['onp'] = $value['onp'] + $valorig['12']['onp'] ;
        $valorig['12']['essavida'] = $value['essavida'] + $valorig['12']['essavida'] ;

  }else{
      $valorig['0']['valor'] =$value['valorig'] +$valorig['0']['valor'] ;
      $valorig['0']['codigocliente'] ='00000000';
      $valorig['0']['remespe'] = $value['remespe'] + $valorig['0']['remespe'] ;
      $valorig['0']['vacaci'] = $value['vacaci'] + $valorig['0']['vacaci'] ;
      $valorig['0']['asifami'] = $value['asifami'] + $valorig['0']['asifami'] ;
      $valorig['12']['horextra'] = $value['horextra'] + $valorig['12']['horextra'] ;
        $valorig['12']['bonoprodu'] = $value['bonoprodu'] + $valorig['12']['bonoprodu'] ;
        $valorig['12']['bonoconcen'] = $value['bonoconcen'] + $valorig['12']['bonoconcen'] ;
        $valorig['12']['bonoexpre'] = $value['bonoexpre'] + $valorig['12']['bonoexpre'] ;
        $valorig['12']['totalretencion'] = $value['totalretencion'] + $valorig['12']['totalretencion'] ;
        $valorig['12']['essalud'] = $value['essalud'] + $valorig['12']['essalud'] ;
                $valorig['12']['totaldescuentos'] = $value['totaldescuentos'] + $valorig['12']['totaldescuentos'] ;
        $valorig['12']['onp'] = $value['onp'] + $valorig['12']['onp'] ;
        $valorig['12']['essavida'] = $value['essavida'] + $valorig['12']['essavida'] ;

  }
  
  
  //pension
  if($value['idregimenpensionario'] == 11){  //integra
      $acumafp['11']['valor'] =$value['afp'] +$acumafp['11']['valor'] ;
  }elseif($value['idregimenpensionario'] == 14){   //prima
      $acumafp['14']['valor'] =$value['afp'] +$acumafp['14']['valor'] ;
  }elseif($value['idregimenpensionario'] == 13){   //profuturo
      $acumafp['13']['valor'] =$value['afp'] +$acumafp['13']['valor'] ;
  }elseif($value['idregimenpensionario'] == 15){   //habitat
    $acumafp['15']['valor'] =$value['afp'] +$acumafp['15']['valor'] ;
  }


    
}
//acumulados
  //_SYS00000078523
  
  foreach ($valorig as $key => $value) {
      $contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000078523');
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$value["valor"]);
        $objPHPExcel->getActiveSheet()->setCellValue('J'.$contador,$value["codigocliente"] );
        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
   $contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000078530');
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$value["remespe"]);
        $objPHPExcel->getActiveSheet()->setCellValue('J'.$contador,$value["codigocliente"] );
        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
   
$contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000078535');
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$value["vacaci"]);
        $objPHPExcel->getActiveSheet()->setCellValue('J'.$contador,$value["codigocliente"] );
        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
        
    $contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000078538');
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$value["asifami"]);
        $objPHPExcel->getActiveSheet()->setCellValue('J'.$contador,$value["codigocliente"] );
        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);

    $contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000078543');
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$value["horextra"]);
        $objPHPExcel->getActiveSheet()->setCellValue('J'.$contador,$value["codigocliente"] );
        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
    
    $contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000078540');
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$value["bonoprodu"]);
        $objPHPExcel->getActiveSheet()->setCellValue('J'.$contador,$value["codigocliente"] );
        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);

    $contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000079701');
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$value["bonoconcen"]);
        $objPHPExcel->getActiveSheet()->setCellValue('J'.$contador,$value["codigocliente"] );
        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
        
            $contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000078539');
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$value["bonoexpre"]);
        $objPHPExcel->getActiveSheet()->setCellValue('J'.$contador,$value["codigocliente"] );
        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
        
            $contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000078560');
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$value["totalretencion"]);
        $objPHPExcel->getActiveSheet()->setCellValue('J'.$contador,$value["codigocliente"] );
        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
        
            $contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000078568');
        $objPHPExcel->getActiveSheet()->setCellValue('E'.$contador,$value["essalud"]);
        $objPHPExcel->getActiveSheet()->setCellValue('J'.$contador,$value["codigocliente"] );
        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);


$contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000076273');
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value["totaldescuentos"]);

        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
        
        $contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000076276');
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value["onp"]);

        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
        
        $contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000076274');
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value["essavida"]);

        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
  }

    foreach($acumafp as $key => $value){
        
        
    if($key == 11){  //integra
      $contador++;
      $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
        $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
        $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000076341');
        $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value["valor"]);
        $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
      }elseif($key == 14){   //prima
          $contador++;
          $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000076342');
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value["valor"]);
            $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
      }elseif($key == 13){   //profuturo
          $contador++;
          $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000076343');
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value["valor"]);
            $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
      }elseif($key == 15){   //habitat
        $contador++;
          $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,'1');
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$contador,$contador-2);
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$contador,'_SYS00000076344');
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$contador,$value["valor"]);
            $objPHPExcel->getActiveSheet()->setCellValue('M'.$contador,'Asiento de Planilla '.$mestexto.' '.$datos[0]['anio']);
      }
        
    }

   
   
$objPHPExcel->getActiveSheet()->setTitle('Detalle');

// Redirect output to a client’s web browser (Excel2007)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="sapexportar'.$mestexto.'.xlsx"');
header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
header('Cache-Control: max-age=1');

// If you're serving to IE over SSL, then the following may be needed
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header('Pragma: public'); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');


}


public function generaplame($datos)
{

   $datosjor=$datos['jor'];
   $datosremingresos=$datos['remingresos'];
   $datosremdescuentos=$datos['remdescuentos'];
   $datosremaportes=$datos['remdesaportes'];
   $datossnl=$datos['snl'];
   $datosrem5ta=$datos['rem5ta'];
   $datosremAfpIntegra=$datos['remAfpIntegra'];
   $datosremBaseImponibleCero=$datos['datosremBaseImponibleCero'];


   $objPHPExcel = new PHPExcel();
   $objPHPExcel->setActiveSheetIndex(0);

   $contador=0;
   foreach($datosjor as $key => $value) {
   $contador++;
   $cadena=$value['tipodocumento']."|".$value['numerodocumento']."|".$value['horas']."|".$value['minutos']."|".$value['horasextra']."|".$value['minutosextra']."|";
   $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
    $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
  
}

  
$objPHPExcel->getActiveSheet()->setTitle('JOR');
$objPHPExcel->setActiveSheetIndex(0);


 $objPHPExcel->createSheet();
 $objPHPExcel->setActiveSheetIndex(1);
 $contador=0;
   foreach($datosremingresos as $key => $value) {
   $contador++;
   $cadena=$value['numero']."|".$value['numerodocumento']."|".$value['codplame']."|".$value['Total']."|".$value['Total']."|";
   $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
    $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

}

 foreach($datosremdescuentos as $key => $value) {
   $contador++;
   $cadena=$value['numero']."|".$value['numerodocumento']."|".$value['codplame2']."|".$value['Total']."|".$value['Total']."|";
   $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
    $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

}

 foreach($datosremaportes as $key => $value) {
   $contador++;
   $cadena=$value['numero']."|".$value['numerodocumento']."|".$value['codplame']."|".$value['Total']."|".$value['Total']."|";
   $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
    $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

}


foreach($datosrem5ta as $key => $value) {
   $contador++;
   $cadena=$value['numero']."|".$value['numerodocumento']."|".$value['codplame']."|".$value['Total']."|".$value['Total']."|";
   $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
    $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

}

foreach($datosremAfpIntegra as $key => $value) {
   $contador++;
   $cadena=$value['numero']."|".$value['numerodocumento']."|".$value['codplame']."|".$value['Total']."|".$value['Total']."|";
   $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
    $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

}
foreach($datosremBaseImponibleCero as $key => $value) {
   $contador++;
   $cadena=$value['numero']."|".$value['numerodocumento']."|".$value['codplame']."|".$value['Total']."|".$value['Total']."|";
   $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
    $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

}

$objPHPExcel->getActiveSheet()->setTitle('REM');
$objPHPExcel->setActiveSheetIndex(1);


$objPHPExcel->createSheet();
$objPHPExcel->setActiveSheetIndex(2);
$contador=0;

   foreach($datossnl as $key => $value) {

      if($value['diasvacaciones']>0)
      {
          $contador++;
          $cadena=$value['numero']."|".$value['numerodocumento']."|23|".$value['diasvacaciones']."|";
           $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
           $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      }

      if($value['diassuspension']>0)
      {
          $contador++;
          $cadena=$value['numero']."|".$value['numerodocumento']."|01|".$value['diassuspension']."|";
           $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
           $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      } 
      if($value['diasfaltainjustif']>0)
      {
          $contador++;
          $cadena=$value['numero']."|".$value['numerodocumento']."|07|".$value['diasfaltainjustif']."|";
           $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
           $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      }
      if($value['diasdescmedico']>0)
      {
          $contador++;
          $cadena=$value['numero']."|".$value['numerodocumento']."|20|".$value['diasdescmedico']."|";
           $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
           $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      } 
      if($value['diassubsidio']>0)
      {
          $contador++;
          $cadena=$value['numero']."|".$value['numerodocumento']."|21|".$value['diassubsidio']."|";
           $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
           $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      }

      if($value['diassubsidiomaternidad']>0)
      {
          $contador++;
          $cadena=$value['numero']."|".$value['numerodocumento']."|22|".$value['diassubsidiomaternidad']."|";
           $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
           $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      }

    

      if($value['diascompensados']>0)
      {
          $contador++;
          $cadena=$value['numero']."|".$value['numerodocumento']."|27|".$value['diascompensados']."|";
           $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
           $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      }

      if($value['diaslicenxpatern']>0)
      {
          $contador++;
          $cadena=$value['numero']."|".$value['numerodocumento']."|28|".$value['diaslicenxpatern']."|";
           $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
           $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      }

       if($value['licenciasgoce']>0)
      {
          $contador++;
          $cadena=$value['numero']."|".$value['numerodocumento']."|05|".$value['licenciasgoce']."|";
           $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
           $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      }

       if($value['licenciacgoce']>0)
      {
          $contador++;
          $cadena=$value['numero']."|".$value['numerodocumento']."|26|".$value['licenciacgoce']."|";
           $objPHPExcel->getActiveSheet()->setCellValue('A'.$contador,$cadena);
           $objPHPExcel->getActiveSheet()->getStyle('A'.$contador)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
      }

 
  
   
}  
  
$objPHPExcel->getActiveSheet()->setTitle('SNL');
$objPHPExcel->setActiveSheetIndex(2);



// Redirect output to a client’s web browser (Excel2007)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="plame.xlsx"');
header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
header('Cache-Control: max-age=1');

// If you're serving to IE over SSL, then the following may be needed
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header('Pragma: public'); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');


}



}

