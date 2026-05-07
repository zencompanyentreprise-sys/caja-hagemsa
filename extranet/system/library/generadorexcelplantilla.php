<?php 
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';


class GeneradorExcelPlantilla {

  public function plantillaIndicador($tabla){
    // Creamos un objeto PHPExcel
    //print_r($tabla);
    $objPHPExcel = new PHPExcel();
    $objReader = PHPExcel_IOFactory::createReader('Excel2007');
    $objPHPExcel = $objReader->load('/home2/hagemrzh/public_html/desarrollo/extranetdev/Planilla/plantilla/INDICADOR_GUIAS.xlsx');
    
    //echo "<pre>"; 
    
    //var_dump($objPHPExcel);
    
    //echo "</pre>";
    // Indicamos que se pare en la hoja uno del libro
    $objPHPExcel->setActiveSheetIndex(5);
    
    $fila=3;
    //Modificamos los valoresde las celdas A2, B2 Y C2
    foreach($tabla as $key => $indicador){
      $objPHPExcel->getActiveSheet()->SetCellValue("D".$fila, $indicador['sap']);
      $objPHPExcel->getActiveSheet()->SetCellValue("E".$fila, $indicador['manifiesto']);  
      $fila++;
     }
    
    /*
        $objPHPExcel->getActiveSheet()->SetCellValue("E".$fila,"1");
      $objPHPExcel->getActiveSheet()->SetCellValue("F".$fila, "11");  
      $fila++;
      $objPHPExcel->getActiveSheet()->SetCellValue("E".$fila,"1");
      $objPHPExcel->getActiveSheet()->SetCellValue("F".$fila, "11");
    */
     
    
      
    //Guardamos los cambios
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    
    
    
    //$objWriter->save( BASE_DIR . 'Planilla/planilla/formato_planilla.xlsx');

    // return '/Planilla/planilla/formato_planilla.xlsx';
    
    $objWriter->save("formato_plantilla.xlsx");
    $objWriter->save('php://output');


  }
}