<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

require_once __DIR__ .'/PHPExcel.php';


class GeneradorExcelGuias {

    public function generarExcelGuia($datos)
    {
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(TRUE);

        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, 2,"NRO");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1, 2,"SERIE");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, 2,"NUMERO INICIO");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, 2,"NUMERO FIN");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, 2,"FECHA CREACION");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5, 2,"FECHA ACTUALIZACION");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(6, 2,"ESTADO");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(7, 2,"EMPLEADO");
        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 2, 7, 2)->getFont()->setBold(true);

        $fila = 3;
        $datetimeFormat = "dd/mm/yyyy HH:MM:SS";
        // $dateFormat = "dd/mm/yyyy";
        // $hourFormat = "HH:MM:SS";

        foreach ($datos as $key => $value) {
            // $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, $fila, $value["dni"]);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit("A".$fila, $value['idguianumeracion'], PHPExcel_Cell_DataType::TYPE_STRING);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1, $fila, $value["serie"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, $fila, $value["numero_inicio"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, $fila, $value["numero_fin"]);
            $objPHPExcel->getActiveSheet()->getStyle("E".$fila)->getNumberFormat()->setFormatCode($datetimeFormat);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, $fila, $value["fecha_creacion"]);
            $objPHPExcel->getActiveSheet()->getStyle("F".$fila)->getNumberFormat()->setFormatCode($datetimeFormat);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5, $fila, $value["fecha_actualizacion"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(6, $fila, $value["estado_texto"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(7, $fila, $value["empleado"]);
            $fila++;
        }

        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 2, 7, $fila)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 2, 7, $fila)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        // Se asigna el nombre a la hoja
        $objPHPExcel->getActiveSheet()->setTitle('Guias');
        $objPHPExcel->setActiveSheetIndex(0);

        $terminacion = date("His");

        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="guias_' . $terminacion .'.xlsx"');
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