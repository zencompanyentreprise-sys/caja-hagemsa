<?php
// ob_start();
    error_reporting(E_ALL);
    ini_set('display_errors', TRUE);
    ini_set('display_startup_errors', TRUE);
    ini_set('memory_limit', '512M');  //Modificar de acuerdo a lo que necesiten ..si excede memoria
    define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

    //require_once __DIR__ . '/PHPExcel/IOFactory.php';
    require_once __DIR__ .'/PHPExcel.php';


    class GeneradorProduccionCostosExcel {

        public function exportarProduccionCostosExcel($datos) {
            $cabecera = array(
                "MANIFIESTO",
                "CUENTA SERVICIO",
                "CLIENTE",
                "PLACA - VEHICULO",
                "PLACA - CARRETA",
                "TIPO UNIDAD",
                "DNI",
                "CONDUCTOR",
                "RUTA",
                "FECHA Y HORA SALIDA",
                "FECHA Y HORA SALIDA REAL",
                "IMPORTE VIATICOS",
                "CANTIDAD VIATICOS",
                "ESTADO",
                "USUARIO CREADOR",
                "USUARIO MODIFICADOR",
                "GRUPO CREADOR",
                "CANTIDAD DETALLES"
            );

            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);

            foreach ($cabecera as $k_cab => $val_cab) {
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($k_cab, 1, $val_cab);
            }

            $MAX_COL = $objPHPExcel->getActiveSheet()->getHighestDataColumn();
            $MAX_COL_INDEX = PHPExcel_Cell::columnIndexFromString($MAX_COL);

            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 1, $k_cab, 1)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);   // Rellenar
            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 1, $k_cab, 1)->getFill()->getStartColor()->setRGB('BFBDBD'); // Color de Relleno por index

            $styleArray = array(
                'borders' => array(
                    'allborders' => array(
                        'style' => PHPExcel_Style_Border::BORDER_THIN
                    )
                )
            );
            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 1, $k_cab, 1)->applyFromArray($styleArray);
            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 1, $k_cab, 1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 1, $k_cab, 1)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

            $estados_array = array(
                0=>'Anulado',
                1=>'Abierto',
                2=>'Ruta',
                3=>'Cerrado',
                4=>'Interrumpido'
            );
            $filas = 2;
            foreach ($datos as $key => $value) {
                $estado = $estados_array[$value['estado']];
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, $key + $filas, $value['idmanifiesto']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1, $key + $filas, $value['cuenta_servicio']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, $key + $filas, $value['empresa']);
                if (strstr($value['placa'], "/")) {
                    $a_placa = explode("/", $value['placa']);
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, $key + $filas, $a_placa[0]);
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, $key + $filas, $a_placa[1]);
                } else {
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, $key + $filas, $value['placa']);
                }
                // $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, $key + $filas, $value['placa']);
                if (strstr($value['tipo_unidad'], "/")) {
                    $a_tipo_unidad = explode("/", $value['tipo_unidad']);
                    // $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5, $key + $filas, $a_tipo_unidad[0]);
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5, $key + $filas, $a_tipo_unidad[1]);
                } else {
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5, $key + $filas, $value['tipo_unidad']);
                }
                // $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(6, $key + $filas, $value['tipo_unidad']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(6, $key + $filas, $value['numerodocumento']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(7, $key + $filas, $value['conductor']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(8, $key + $filas, $value['nombreruta']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(9, $key + $filas, $value['fecha_hora_salida']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(10, $key + $filas, $value['fecha_hora_salida_real']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(11, $key + $filas, $value['importe']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(12, $key + $filas, $value['cantidad']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(13, $key + $filas, $estado);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(14, $key + $filas, $value['usuariocreador']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(15, $key + $filas, $value['usuariomodificador']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(16, $key + $filas, $value['grupocreador']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(17, $key + $filas, $value['cantidad_detalles']);
            }

            // $MAX_ROW = $objPHPExcel->getActiveSheet()->getHighestRow();
            // $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 1, 12, $MAX_ROW)->getAlignment()->setWrapText(true);

            for($index = 0; $index <= $MAX_COL_INDEX; $index++){
                if ($index != 2) { // Evita la columna "B" para ser seteada por tamaño
                    $col = PHPExcel_Cell::stringFromColumnIndex($index);
                    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(TRUE);
                }
            }

            $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(45);

            $objPHPExcel->getActiveSheet()->setTitle('Produccion-Costos');
            $objPHPExcel->setActiveSheetIndex(0);

            // ob_clean();
            // Redirect output to a client’s web browser (Excel2007)
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="reporte_produccion_costos.xlsx"');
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
?>