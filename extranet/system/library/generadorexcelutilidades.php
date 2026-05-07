<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

require_once __DIR__ .'/PHPExcel.php';


class GeneradorExcelUtilidades {

    public function generarExcelUtilidades($columnas, $datos) {
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);

        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, 1, "TRANSPORTES HAGEMSA S.A.C.");
        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0, 1, 4, 1);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, 2, "RUC  20371332210");
        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0, 2, 4, 2);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, 3, "Av. Peru Mz. C-32 Lte. 3 Semi-Rural Pachacutec - Cerro Colorado");
        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0, 3, 4, 3);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, 4, "UTILIDADES DEL PERIODO " . $datos[0]["anio"]);
        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0, 4, 4, 4);
        
        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0, 5, 4, 5);
        
        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0, 6, 4, 6);

        $baseFilas = 8;
        $columna = 0;
        $contadorRango = 0;
        $columnaRango = 0;
        
        // Inmovilizar celdas
        $objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(5, 10);

        // Cabeceras de las columnas
        foreach ($columnas as $key => $value) {
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna, $baseFilas+1, $value[0]);
            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columna, $baseFilas+1, $columna, $baseFilas+1)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);   // Rellenar
            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columna, $baseFilas+1, $columna, $baseFilas+1)->getFill()->getStartColor()->setRGB($value[3]); // Color de Relleno por index
        
            if ($contadorRango != $value[1]) {
                $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow($columnaRango, $baseFilas, $columna-1, $baseFilas);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columnaRango, $baseFilas, $columnas[$key-1][2]);

                // Color a los merge
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango, $baseFilas, $columna-1, $baseFilas)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);   // Rellenar
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango, $baseFilas, $columna-1, $baseFilas)->getFill()->getStartColor()->setRGB($columnas[$key-1][3]); // Color de Relleno por index

                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango, $baseFilas+1, $columna, $baseFilas+1)->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
                $columnaRango = $columna;
                $contadorRango = $value[1];
            }
            $columna++;
        }

        // AJUSTES CABECERA -  TODO
        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, $baseFilas+1, $columna, $baseFilas+1)->getAlignment()->setWrapText(true); // Ajustar texto
        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, $baseFilas, $columna, $baseFilas+1)->getFont()->setBold(true); // Negrita a rango
        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, $baseFilas, $columna, $baseFilas+1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, $baseFilas, $columna, $baseFilas+1)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        // asignar el ancho de las columnas
        $MAX_COL = $objPHPExcel->getActiveSheet()->getHighestDataColumn();
        $MAX_COL_INDEX = PHPExcel_Cell::columnIndexFromString($MAX_COL);

        for ($index=0; $index <= $MAX_COL_INDEX; $index++) {
            $col = PHPExcel_Cell::stringFromColumnIndex($index);
            // if ($col == 'A' or $col == 'B' or $col == 'C' or $col == 'D' or $col == 'E' or $col == 'U') {
                $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(True);
            // }
            // else {
            //     $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(15); // ASignar ancho de las celdas autosize
            // }
        }

        $fila = 10;
        $dateFormat = "dd-mm-yyyy";
        $hourFormat = "HH:MM:SS";
        $item = 1;
        $columna = 0;

        foreach ($datos as $key => $value) {
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $item);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["cuenta"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["apellidosynombres"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["doctipo"]);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit("E".$fila, strval($value['numerodocumento']), PHPExcel_Cell_DataType::TYPE_STRING);
            $columna = 5;
            $fecha_ingreso = explode("-", $value["fechaingreso"]);
            $fecha_ingreso = $fecha_ingreso[2] . "-" . $fecha_ingreso[1] . "-" . $fecha_ingreso[0];
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, PHPExcel_Shared_Date::PHPToExcel($fecha_ingreso));
            $objPHPExcel->getActiveSheet()->getStyle("F".$fila)->getNumberFormat()->setFormatCode($dateFormat);
            $fecha_cese = explode("-", $value["fechacese"]);
            $fecha_cese = $fecha_cese[2] . "-" . $fecha_cese[1] . "-" . $fecha_cese[0];
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, PHPExcel_Shared_Date::PHPToExcel($fecha_cese));
            $objPHPExcel->getActiveSheet()->getStyle("G".$fila)->getNumberFormat()->setFormatCode($dateFormat);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["cargo"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["area"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["m_mes1"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["m_mes2"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["m_mes3"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["m_mes4"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["m_mes5"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["m_mes6"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["m_mes7"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["m_mes8"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["m_mes9"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["m_mes10"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["m_mes11"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["m_mes12"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["grati_mes7"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["grati_mes12"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["m_liquidacion"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["total_ingreso"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["d_mes1"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["d_mes2"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["d_mes3"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["d_mes4"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["d_mes5"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["d_mes6"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["d_mes7"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["d_mes8"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["d_mes9"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["d_mes10"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["d_mes11"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["d_mes12"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["total_dias"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["porcentaje_pingresos"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["utilidad_sueldo"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["porcentaje_pdias"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["utilidad_dias"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["total"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["descuentos"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["retencion_judicial"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $fila, $value["utilidad_neta"]);
            $fila++;
            $item++;
            $columna = 0;
        }

        // $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 2, 4, $fila)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        // $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 2, 4, $fila)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        

        // Se asigna el nombre a la hoja
        $objPHPExcel->getActiveSheet()->setTitle('Utilidades');
        $objPHPExcel->setActiveSheetIndex(0);

        $terminacion = date("His");

        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="utilidades_' . $terminacion . '.xlsx');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');

        header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT');
        header ('Cache-Control: cache, must-revalidate');
        header ('Pragma: public');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        file_put_contents('depuracion.txt', ob_get_contents());
        $objWriter->save('php://output');
    }
}