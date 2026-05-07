<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';


class GeneradorExcelAsistencia {

  public function exportarExcelReporte($cabecera, $detalle)
  {
   /* echo "<pre>";
    var_dump($detalle);
    echo "</pre>";*/
    # code...
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0 , 1 , "Nº");
    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1 , 1 , "Datos");
    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2 , 1 , "DNI");
    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3 , 1 , "CARGO");
    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4 , 1 , "Fecha I.");
    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5 , 1 , "Fecha R.");
    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(6 , 1 , "Cuenta");

    foreach ($cabecera as $k => $val) {
      # code...
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( $k + 7 , 1 , $val);
    }

    $filas = 0;
    foreach ($detalle as $key => $value) {
      # code...
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 0 , $filas + 2 , $filas + 1 );
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 1 , $filas + 2 , $value['infocolaborador']['datoscolaborador']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 2 , $filas + 2 , $value['infocolaborador']['dnicolaborador']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 3 , $filas + 2 , $value['infocolaborador']['cargo']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 4 , $filas + 2 , $value['infocolaborador']['fechaingreso']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 5 , $filas + 2 ,($value['infocolaborador']['fechacese']=='0000-00-00')?'':$value['infocolaborador']['fechacese']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 6 , $filas + 2 , $value['infocolaborador']['nombrecuenta']);


      $columnas = 0;
      
      foreach ($value['fechas'] as $fecha => $data) {
        // $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( $columnas + 3 , $filas + 2 , $data['estado']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(array_search($fecha, $cabecera) + 7 , $filas + 2 , $data['estado']."-".$data['comentario']);

        $columnas++;
      }
      $filas++;
    }

    // asignar el ancho de las columnas
    $MAX_COL = $objPHPExcel->getActiveSheet()->getHighestDataColumn();
    $MAX_COL_INDEX = PHPExcel_Cell::columnIndexFromString($MAX_COL);
    for($index=0 ; $index <= $MAX_COL_INDEX ; $index++){
      $col = PHPExcel_Cell::stringFromColumnIndex($index);
      // do something, like set the column width...
      if ($col == 'A' or $col == 'B' or $col == 'C' or $col == 'D' or $col == 'E'     ) {
        # code...
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(TRUE);
      } elseif ( $col == 'F') {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(18); // ASignar ancho de las celdas autosize
      } else {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(10); // ASignar ancho de las celdas autosize
      }
    }

    $objPHPExcel->getActiveSheet()->setTitle('Asistencias');
    $objPHPExcel->setActiveSheetIndex(0);

    // // Redirect output to a client’s web browser (Excel2007)
    // header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    // header('Content-Disposition: attachment;filename="asistencia.xlsx"');
    // header('Cache-Control: max-age=0');
    // // If you're serving to IE 9, then the following may be needed
    // header('Cache-Control: max-age=1');

    // // If you're serving to IE over SSL, then the following may be needed
    // header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
    // header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
    // header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
    // header ('Pragma: public'); // HTTP/1.0

    // $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    // file_put_contents('depuracion.txt', ob_get_contents());
    // /* Limpiamos el búfer */
    // ob_end_clean();
    // $objWriter->save('php://output');

    // Redirect output to a client’s web browser (Excel5)
       // Redirect output to a client’s web browser (Excel2007)
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="asistencia.xlsx"');
    header('Cache-Control: max-age=0');
    // If you're serving to IE 9, then the following may be needed
    header('Cache-Control: max-age=1');

    // If you're serving to IE over SSL, then the following may be needed
    header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
    header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
    header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
    header ('Pragma: public'); // HTTP/1.0

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    file_put_contents('depuracion.txt', ob_get_contents());
    /* Limpiamos el búfer */
   // ob_end_clean();
    $objWriter->save('php://output');

  }
}