<?php

error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');



//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';



class Excelimportarseguimiento {
 
public function cargaSeguimientoExcel($archivo)
   {
   
   //$inputFileName = __DIR__ . '/'.$archivo;
    $inputFileName  = $archivo;
  
   $inputFileType   = PHPExcel_IOFactory::identify($inputFileName);
   $objReader       = PHPExcel_IOFactory::createReader($inputFileType);
   $objPHPExcel     = $objReader->load($inputFileName);
   $sheet           = $objPHPExcel->getActiveSheet(); 
   $highestRow      = $sheet->getHighestRow(); 
   $highestColumn   = $sheet->getHighestColumn();
   $seguimiento    = array();
   $col=0;
   for ($row = 2; $row <= $highestRow; $row++){ 
       if($sheet->getCell("A".$row)->getValue()!=null){
           $excelDate  = $sheet->getCell("B".$row)->getValue();
           $stringDate = \PHPExcel_Style_NumberFormat::toFormattedString($excelDate, 'YYYY-MM-DD');
           $excelHour  = $sheet->getCell("C".$row)->getValue();
           $stringHour = \PHPExcel_Style_NumberFormat::toFormattedString($excelHour, 'H:i:s');
              $seguimiento[$col]= array(
               'IDMANIFIESTO'  => $sheet->getCell("A".$row)->getValue() ,
               'FECHA'         => $stringDate ,
               'HORA'          => $stringHour ,
               'OBSERVACIONES' => $sheet->getCell("D".$row)->getValue()
                   );
            $col++;
       }
    }    
    return $seguimiento;
   }
}