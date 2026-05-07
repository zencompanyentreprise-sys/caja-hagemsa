<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';


class GeneradorExcelProgramacion {

  public function exportarExcelProgramacion($detalle)
  {
    # code...
    $cabecera = array( "Nº" , "FECHA CREACIÓN" , "CUENTA" , "CUENTA SERVICIO", "SEDE");
    $i = 0 ;
    $idprogramacion = 0;
    $operador = 0 ;
    foreach ($detalle['programacionOperador'] as $k_ope => $val_ope) {
      # code...
      if ($idprogramacion != $val_ope['idprogramacion'] ) {
        # code...       
        $i = 0;
        $idprogramacion = $val_ope['idprogramacion'];
      }
      $operadores[$val_ope['idprogramacion']][$i] = $val_ope;
      $i++;
      if ($operador < $i) {
        # code...
        $operador = $i;
      }
    }

    $i = 0 ;
    $idprogramacion = 0;
    $vehiculo = 0;
    foreach ($detalle['programacionVehiculo'] as $k_veh => $val_veh) {
      # code...
      if ($idprogramacion != $val_veh['idprogramacion'] ) {
        # code...       
        $i = 0;
        $idprogramacion = $val_veh['idprogramacion'];
      }
      $vehiculos[$val_veh['idprogramacion']][$i] = $val_veh;
      $i++;
      if ($vehiculo < $i) {
        # code...
        $vehiculo = $i;
      }
    }

    $i=0;
    if ($vehiculo == 0) {
      # code...
      array_push($cabecera,"PLACA");
    } else {
      for ($i=1; $i <= $vehiculo; $i++) { 
        # code...
        array_push($cabecera,"PLACA " . $i);
      }
      $vehiculo--;
    }

    $i=0;
    if ($operador == 0) {
      # code...
      array_push($cabecera,"OPERADOR");
    } else {
      for ($i=1; $i <= $operador; $i++) { 
        # code...
        array_push($cabecera,"OPERADOR " . $i);
      }
      $operador--;
    }

    array_push($cabecera, "RUTA" , "FECHA SALIDA" , "HORA SALIDA"
              , "TIPO SERVICIO" , "EJES","Manifiesto", "OBSERVACION MANIFIESTO");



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


    $filas = 2;
    foreach ($detalle['programacion'] as $k_det => $val_det) {
      # code...
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 0, $k_det + $filas, $val_det['idprogramacion']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 1, $k_det + $filas, $val_det['fechacreacion']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 2, $k_det + $filas, $val_det['cuenta']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 3, $k_det + $filas, $val_det['cuentaservicio']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 4, $k_det + $filas, $val_det['grupo']);

      if (isset($vehiculos[$val_det['idprogramacion']])) {
        # code...
        foreach ($vehiculos[$val_det['idprogramacion']] as $k_veh => $val_veh) {
          # code...
          $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 5 + $k_veh, $k_det + $filas, $val_veh['placa']);        
        }
      }

      if (isset($operadores[$val_det['idprogramacion']])) {
        # code...
        foreach ($operadores[$val_det['idprogramacion']] as $k_ope => $val_ope) {
          # code...
          $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 6 + $vehiculo + $k_ope, $k_det + $filas, $val_ope['apellidos'] . ' ' . $val_ope['nombres']);
        }
      }

      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 7 + $vehiculo + $operador, $k_det + $filas, $val_det['nombreruta']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 8 + $vehiculo + $operador, $k_det + $filas, $val_det['fechaprogramacion']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 9 + $vehiculo + $operador, $k_det + $filas, $val_det['horasalida']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 10 + $vehiculo + $operador, $k_det + $filas, $val_det['tiposervicio']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 11 + $vehiculo + $operador, $k_det + $filas, $val_det['ejes']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 12 + $vehiculo + $operador, $k_det + $filas, $val_det['idmanifiesto']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 13 + $vehiculo + $operador, $k_det + $filas, $val_det['observacion']);
    }

    $MAX_ROW = $objPHPExcel->getActiveSheet()->getHighestRow();
    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(13 + $vehiculo + $operador,1,12 + $vehiculo + $operador,$MAX_ROW)->getAlignment()->setWrapText(true); // Ajustar texto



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
      // do something, like set the column width...
      if ($index == (12 + $vehiculo + $operador)) {
        # code...
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(35); // ASignar ancho de las celdas 
      } else {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(TRUE);
      }
    }

    $objPHPExcel->getActiveSheet()->setTitle('Programación');
    $objPHPExcel->setActiveSheetIndex(0);

    // Redirect output to a client’s web browser (Excel2007)
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="programacion.xlsx"');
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