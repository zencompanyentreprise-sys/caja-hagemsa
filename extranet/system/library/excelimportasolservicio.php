<?php

error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');



//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';



class Excelimportasolservicio {

  public function CargarSolServicioExcel($archivo,$idcliente)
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

   $solservicio=array();
   $col=0;

   for ($row = 2; $row <= $highestRow; $row++){
     if($sheet->getCell("A".$row)->getValue()!=null){
         if($idcliente == 956){
            $solservicio[$col]= array(
                'idcliente'      => $idcliente,
               'fechaservicio'       =>($sheet->getCell("A".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("A".$row)->getValue())), 'Y-m-d'):null,
                'origen'     => $sheet->getCell("B".$row)->getValue(),
               'destino'=> $sheet->getCell("C".$row)->getValue(),
               'criticidad'     => $sheet->getCell("D".$row)->getValue(),
               'tipounidad'     => $sheet->getCell("E".$row)->getValue(),
               'configuracion'     => $sheet->getCell("F".$row)->getValue(),
               'tipomaterial'     => $sheet->getCell("G".$row)->getValue(),
               'perfilcarga'     => $sheet->getCell("H".$row)->getValue(),
               'comentario'     => $sheet->getCell("I".$row)->getValue(),
               'asunto'     => $sheet->getCell("J".$row)->getValue()
            );
         }
         

              
            $col++;
       }
    }
    return $solservicio;


   }

}
