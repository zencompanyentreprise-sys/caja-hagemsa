<?php 
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';


class GeneradorExcelCargos {

  public function exportarExcel($cabecera,$detalle)
  {
    # code...
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);
 
    foreach ($cabecera as $k_cab => $val_cab) {
      # code...
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( $k_cab , 1 , $val_cab);
    }

    // obtengo el numero maximo de columnas
    $MAX_COL = $objPHPExcel->getActiveSheet()->getHighestDataColumn();
    $MAX_COL_INDEX = PHPExcel_Cell::columnIndexFromString($MAX_COL);

    // Inmovilizar celdas
    $objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,2);
    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,1,$k_cab,1)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);   // Rellenar
    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,1,$k_cab,1)->getFill()->getStartColor()->setRGB('BFBDBD'); // Color de Relleno por index
    // $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,1,$k_cab,1)->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
    $styleArray = array(
         'borders' => array(
             'allborders' => array(
                 'style' => PHPExcel_Style_Border::BORDER_THIN
             )
         )
    );
    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,1,$k_cab,1)->applyFromArray($styleArray);
    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,1,$k_cab,1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,1,$k_cab,1)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->getRowDimension(1)->setRowHeight(35); // ASignar altura de las celdas


    $iniciofilas = 2;
    $contfilas=0;
    foreach ($detalle as $k_det => $val_det) {
      # code...
      $col=0;
      foreach ($val_det as $key => $value) {
        # code...
       $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( $col++, $iniciofilas + $contfilas, $value); 

      }
      $contfilas++;
      /*$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 0, $k_det + $filas, $val_det['datos']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 1, $k_det + $filas, $val_det['numerodocumento']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 2, $k_det + $filas, $val_det['nombrecontingencia']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 3, $k_det + $filas, $val_det['fechadocumento']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 4, $k_det + $filas, $val_det['fechadocumentoini']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 5, $k_det + $filas, $val_det['fechadocumentofin']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 6, $k_det + $filas, $val_det['tiempolicencia']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 7, $k_det + $filas, $val_det['citt_cm']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 8, $k_det + $filas, $val_det['totaldias']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 9, $k_det + $filas, $val_det['diassubsidio']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 10, $k_det + $filas, $val_det['estado']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 11, $k_det + $filas, $val_det['plazotramite']);
     */
     
      

      
    }

    $MAX_ROW = $objPHPExcel->getActiveSheet()->getHighestRow();
    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,0,11 ,$MAX_ROW)->getAlignment()->setWrapText(true); // Ajustar texto


    // asignar el ancho de las columnas


    // for($index=0 ; $index <= $MAX_COL_INDEX ; $index++){
    //   $col = PHPExcel_Cell::stringFromColumnIndex($index);
    //   // do something, like set the column width...
    //   if ($col == 'N' or $col == 'O' or $col == 'P' or $col == 'Q' or $col == 'R') {
    //     # code...
    //     $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(35); // ASignar ancho de las celdas 
    //   } else {
    //     $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(TRUE);
    //   }
    // }

    for($index=0 ; $index <= $MAX_COL_INDEX ; $index++){
      $col = PHPExcel_Cell::stringFromColumnIndex($index);
     
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(TRUE);
      
    }

    $objPHPExcel->getActiveSheet()->setTitle('Asistencia Social');
    $objPHPExcel->setActiveSheetIndex(0);

    // Redirect output to a client’s web browser (Excel2007)
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="cargosDocumentos.xlsx"');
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