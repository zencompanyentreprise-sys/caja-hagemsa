<?php

error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');



//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';



class Excelimportaguia {

  public function CargarGuiaExcel($archivo)
   {

   //$inputFileName = __DIR__ . '/'.$archivo;
    $inputFileName =$archivo;


   //$archivo = "libro1.xlsx";
   $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
   $objReader = PHPExcel_IOFactory::createReader($inputFileType);
   $objPHPExcel = $objReader->load($inputFileName);
   $sheet = $objPHPExcel->getActiveSheet();
   $highestRow = $sheet->getHighestRow();
   $highestColumn = $sheet->getHighestColumn();

   $guias=array();
   $col=0;

   for ($row = 2; $row <= $highestRow; $row++){
     if($sheet->getCell("B".$row)->getValue()!=null){
              $guias[$col]= array(
               'entregaentrante' => $sheet->getCell("A".$row)->getValue() ,
               'numero'            => $sheet->getCell("B".$row)->getValue() ,
               'sociedad'             => $sheet->getCell("C".$row)->getValue()
                   );
            $col++;
       }
    }
    return $guias;


   }

}
