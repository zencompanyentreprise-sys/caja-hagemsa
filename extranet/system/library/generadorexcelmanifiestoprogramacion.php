<?php
// ob_start();
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
ini_set('memory_limit', '512M');  //Modificar de acuerdo a lo que necesiten ..si excede memoria
define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';


class GeneradorExcelManifiestoProgramacion {

  public function exportarExcelManifiestoProgramacion($detalle)
  {
    # code...
    $cabecera = array( "Nº" , "ESTADO", "FECHA CREACIÓN" , "CUENTA" , "CUENTA SERVICIO", "SEDE");
    $i = 0 ;
    $idmanifiesto = 0;
    $operador = 0 ;
    foreach ($detalle['manifiestoOperador'] as $k_ope => $val_ope) {
      # code...
      if ($idmanifiesto != $val_ope['idmanifiesto'] ) {
        # code...       
        $i = 0;
        $idmanifiesto = $val_ope['idmanifiesto'];
      }
      $operadores[$val_ope['idmanifiesto']][$i] = $val_ope;
      $i++;
      if ($operador < $i) {
        # code...
        $operador = $i;
      }
    }

    $i = 0 ;
    $idmanifiesto = 0;
    $vehiculo = 0;
    foreach ($detalle['manifiestoVehiculo'] as $k_veh => $val_veh) {
      # code...
      if ($idmanifiesto != $val_veh['idmanifiesto'] ) {
        # code...       
        $i = 0;
        $idmanifiesto = $val_veh['idmanifiesto'];
      }
      $vehiculos[$val_veh['idmanifiesto']][$i] = $val_veh;
      $i++;
      if ($vehiculo < $i) {
        # code...
        $vehiculo = $i;
      }
    }

/*    echo "<pre>";
    var_dump($vehiculos);
    echo $vehiculo;
    echo "</pre>";*/

    $i=0;
    if ($vehiculo == 0) {
      # code...
      array_push($cabecera,"PLACA");
      array_push($cabecera,"TIPO");
    } else {
      for ($i=1; $i <= $vehiculo; $i++) { 
        # code...
        array_push($cabecera,"PLACA " . $i);
        array_push($cabecera,"TIPO " . $i);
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
              , "TIPO SERVICIO" , "EJES", "GUIAS EN BLANCO" , "CLIENTE" ,"OBSERVACION CARGA"
              , "GUIA TRANSPORTISTA" , "GUIA CLIENTE" , "OBSERVACION MANIFIESTO","VIAJE VACIO");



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

    $estados_array = array(0=>'Anulado', 1=>'Abierto', 2=>'Ruta', 3=>'Cerrado', 4=>'Interrumpido');
    $filas = 2;
    foreach ($detalle['manifiesto'] as $k_det => $val_det) {
      # code...
      $estado = $estados_array[$val_det['estado']];
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 0, $k_det + $filas, $val_det['idmanifiesto']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 1, $k_det + $filas, $estado);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 2, $k_det + $filas, $val_det['fechacreacion']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 3, $k_det + $filas, $val_det['cuenta']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 4, $k_det + $filas, $val_det['cuentaservicio']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 5, $k_det + $filas, $val_det['grupo']);
      
      $filatmp=0;
      if (isset($vehiculos[$val_det['idmanifiesto']])) {
        # code...
        foreach ($vehiculos[$val_det['idmanifiesto']] as $k_veh => $val_veh) {
          # code...
          $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 6 +  $k_veh*2, $k_det + $filas, $val_veh['placa']);        
          $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(7 +  $k_veh*2, $k_det + $filas, $val_veh['carroceria']);        
        }
      }
 
      if (isset($operadores[$val_det['idmanifiesto']])) {
        # code...
        foreach ($operadores[$val_det['idmanifiesto']] as $k_ope => $val_ope) {
          # code...
          $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 9 + $vehiculo + $k_ope, $k_det + $filas, $val_ope['apellidos'] . ' ' . $val_ope['nombres']);
        }
      }

      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 10 + $vehiculo + $operador, $k_det + $filas, $val_det['nombreruta']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 11 + $vehiculo + $operador, $k_det + $filas, $val_det['fechamanifiesto']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 12 + $vehiculo + $operador, $k_det + $filas, $val_det['horasalida']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 13 + $vehiculo + $operador, $k_det + $filas, $val_det['tiposervicio']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 14 + $vehiculo + $operador, $k_det + $filas, $val_det['ejes']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 15 + $vehiculo + $operador, $k_det + $filas, $val_det['guiablanco']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 16 + $vehiculo + $operador, $k_det + $filas, $val_det['empresa']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 17 + $vehiculo + $operador, $k_det + $filas, $val_det['observaciondetalle']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 18 + $vehiculo + $operador, $k_det + $filas, $val_det['guia']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 19 + $vehiculo + $operador, $k_det + $filas, $val_det['guiacliente']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 20 + $vehiculo + $operador, $k_det + $filas, $val_det['observacion']);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( 21 + $vehiculo + $operador, $k_det + $filas, ($val_det['viajevacio'] == 1)?'SI' :'NO' );
    }

    $MAX_ROW = $objPHPExcel->getActiveSheet()->getHighestRow();
    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(12 + $vehiculo + $operador,1,17 + $vehiculo + $operador,$MAX_ROW)->getAlignment()->setWrapText(true); // Ajustar texto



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
      if ($index == (12 + $vehiculo + $operador) or $index == (13 + $vehiculo + $operador) or $index == (14 + $vehiculo + $operador) or $index == (15 + $vehiculo + $operador) or $index == (16 + $vehiculo + $operador) or $index == (17 + $vehiculo + $operador)) {
        # code...
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(35); // ASignar ancho de las celdas 
      } else {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(TRUE);
      }
    }

    $objPHPExcel->getActiveSheet()->setTitle('ManifiestoGeneral');
    $objPHPExcel->setActiveSheetIndex(0);

    // ob_clean();
    // Redirect output to a client’s web browser (Excel2007)
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="manifiestos.xlsx"');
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