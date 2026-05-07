<?php

error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');



//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';



class Excelimportatareoplanilla {

public function cargaConceptoExcel($archivo)
{
  # code...
   $inputFileName =$archivo;

   $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
   $objReader = PHPExcel_IOFactory::createReader($inputFileType);
   $objPHPExcel = $objReader->load($inputFileName);
   // $sheet = $objPHPExcel->getSheet(0); 
   $sheet = $objPHPExcel->getActiveSheet(); 
   $highestRow = $sheet->getHighestRow(); 
   $highestColumn = $sheet->getHighestColumn();
   
   $colaboradores=array();
   for ($row = 2; $row <= $highestRow; $row++){
      if (array_key_exists(intval($sheet->getCell("A".$row)->getValue()),$colaboradores)) {
         # code...
         $colaboradores[intval($sheet->getCell("A".$row)->getValue())]['concepto'] += $sheet->getCell("B".$row)->getValue();
      } else {
         $colaboradores[intval($sheet->getCell("A".$row)->getValue())] = array('concepto' => $sheet->getCell("B".$row)->getValue());
      }
   }
   // echo "<pre>";
   // print_r($colaboradores);
   return $colaboradores;
}


public function cargarTareoExcel($archivo)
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
   
   $colaboradores=array();
   for ($row = 2; $row <= $highestRow; $row++){ 
   	    $colaboradores[intval($sheet->getCell("A".$row)->getValue())]= array(
   	    	'DIASLABORADOS' => $sheet->getCell("B".$row)->getValue() ,
   	    	'DIASDCSO' => $sheet->getCell("C".$row)->getValue() ,
            'DIASFERIADO' => $sheet->getCell("D".$row)->getValue(),
   	    	'DIASVACACIONES' => $sheet->getCell("E".$row)->getValue() ,
   	    	'DIASSUSPENSION' => $sheet->getCell("F".$row)->getValue() ,
   	    	'DIASDESCMEDICO' => $sheet->getCell("G".$row)->getValue() ,
   	    	'DIASFALTAINJUSTIF' => $sheet->getCell("H".$row)->getValue() ,
   	    	'MINUTOSPERMISOSGOCE' => $sheet->getCell("I".$row)->getValue() ,
   	    	'DIASCOMPENSADOS' => $sheet->getCell("J".$row)->getValue() ,
   	    	'DIASLICENXPATERN' => $sheet->getCell("K".$row)->getValue() ,
            'LICENCIASGOCE' => $sheet->getCell("L".$row)->getValue() ,
   	    	'LICENCIACGOCE' => $sheet->getCell("M".$row)->getValue() ,
   	    	'DIASSUBSIDIO' => $sheet->getCell("N".$row)->getValue() ,
            'DIASSUBSIDIOMATERNIDAD' => $sheet->getCell("O".$row)->getValue() ,
   	    	'TARDANZA' => $sheet->getCell("P".$row)->getValue() ,
   	    	'HORASORDINARIAS' => $sheet->getCell("Q".$row)->getValue() ,
   	    	'HEDIASIMP25' => $sheet->getCell("R".$row)->getValue() ,
   	    	'HEDIASIMP35' => $sheet->getCell("S".$row)->getValue() ,
   	    	'HRDBL' => $sheet->getCell("T".$row)->getValue() 
   	    	 );
		
    }
    
    return $colaboradores;


   }

}