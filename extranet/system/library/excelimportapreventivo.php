<?php

error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');



//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';



class Excelimportapreventivo {

  public function CargarPreventivoExcel($archivo)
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

   $preventivo=array();
   $col=0;

   for ($row = 2; $row <= $highestRow; $row++){
     if($sheet->getCell("B".$row)->getValue()!=null && $sheet->getCell("I".$row)->getValue()!=null && $sheet->getCell("J".$row)->getValue()!=null){
              $preventivo[$col]= array(
               'tipovehiculo'     => $sheet->getCell("A".$row)->getValue() ,
               'placa'            => $sheet->getCell("B".$row)->getValue() ,
               'cuenta'           => $sheet->getCell("C".$row)->getValue(),
               'semana'           => $sheet->getCell("D".$row)->getValue(),
               'mes'              => $sheet->getCell("E".$row)->getValue(),
               'tipomantenimiento'=> $sheet->getCell("F".$row)->getValue(),
               'tiempoejecucion'  => $sheet->getCell("G".$row)->getValue(),
               'status'           => $sheet->getCell("H".$row)->getValue(),
               'fechainicio'      => date_format(date_create(str_replace('/', '-', $sheet->getCell("I".$row)->getValue())), 'Y-m-d'),
               'fechafin'         => date_format(date_create(str_replace('/', '-', $sheet->getCell("J".$row)->getValue())), 'Y-m-d')
              );
            $col++;
       }
    }
    return $preventivo;


   }

}
