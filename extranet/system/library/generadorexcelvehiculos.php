<?php 
    error_reporting(E_ALL);
    ini_set('display_errors', TRUE);
    ini_set('display_startup_errors', TRUE);
    define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

    //require_once __DIR__ . '/PHPExcel/IOFactory.php';
    require_once __DIR__ .'/PHPExcel.php';


    class GeneradorExcelVehiculos {

        public function generarExcelVehiculos($cabecera, $datos)
        {
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);

            foreach ($cabecera as $k_cab => $val_cab) {
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($k_cab, 1, $val_cab);
            }

            $MAX_COL = $objPHPExcel->getActiveSheet()->getHighestDataColumn();
            $MAX_COL_INDEX = PHPExcel_Cell::columnIndexFromString($MAX_COL);

            // Inmovilizar celdas
            $objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(0,2);
            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 1, $k_cab, 1)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);   // Rellenar
            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 1, $k_cab, 1)->getFill()->getStartColor()->setRGB('BFBDBD'); // Color de Relleno por index
            // $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,1,$k_cab,1)->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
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
            $objPHPExcel->getActiveSheet()->getRowDimension(1)->setRowHeight(35); // ASignar altura de las celdas

            $contfilas = 1;
            foreach ($datos as $k_det => $val_det) {
                $col = 0;
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $contfilas);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['placa']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['nombre']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['aniofab']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['color']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['descripcionmarca']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['descripcionmodelo']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['descripcioncarroceria']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['descripcionestadovehiculo']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['motor']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['seriechasis']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['eje']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['ruedas']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['gps']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['radiobase']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['zonaregistral']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['denominacion']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['largo']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['ancho']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['alto']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['pesobruto']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['pesoneto']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['cargautil']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['fechavencimientoIV6']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['fechavencimientoIV12']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['nrodocMTC']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['fechavencimientoMTC']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['nrodocSOAT']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['fechavencimientoSOAT']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['nrodocpoliza']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['fechavencimientopoliza']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['nroressubdir']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['fechaemisionressubdir']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['nrocertboni']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['fechavencimientoboni']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['nroresdir']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['fechaemisionresdir']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['fechavencimientoresdir']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['nrocertmat']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['fechavencimientocertmat']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['nrodocherme']);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col++, $k_det + 2, $val_det['fechavencimientoherme']);




                $contfilas++;
            }

            // $MAX_ROW = $objPHPExcel->getActiveSheet()->getHighestRow();
            // $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,0,11 ,$MAX_ROW)->getAlignment()->setWrapText(true); // Ajustar texto

            $objPHPExcel->getActiveSheet()->setTitle('Vehiculos');
            $objPHPExcel->setActiveSheetIndex(0);

            // Redirect output to a client’s web browser (Excel2007)
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="Vehiculos_'.date('Y-m-d').'.xlsx"');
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