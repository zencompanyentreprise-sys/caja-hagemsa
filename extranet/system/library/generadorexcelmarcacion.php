<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

require_once __DIR__ .'/PHPExcel.php';


class GeneradorExcelMarcacion {

    public function generarExcelMarcacion($fechaini, $fechafin, $datos)
    {
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(15);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(TRUE);

        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, 2,"DNI");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1, 2,"CUENTA");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, 2,"FECHA");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, 2,"HORA");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, 2,"SEDE MARCACION");
        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 2, 4, 2)->getFont()->setBold(true);

        $fila = 3;
        $dateFormat = "dd/mm/yyyy";
        $hourFormat = "HH:MM:SS";

        foreach ($datos as $key => $value) {
            // $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, $fila, $value["dni"]);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit("A".$fila, $value['dni'], PHPExcel_Cell_DataType::TYPE_STRING);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1, $fila, $value["cuenta"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, $fila, $value["fecha"]);
            $objPHPExcel->getActiveSheet()->getStyle("C".$fila)->getNumberFormat()->setFormatCode($dateFormat);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, $fila, $value["hora"]);
            $objPHPExcel->getActiveSheet()->getStyle("D".$fila)->getNumberFormat()->setFormatCode($hourFormat);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, $fila, $value["sede"]);
            $fila++;
        }

        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 2, 4, $fila)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 2, 4, $fila)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        // Se asigna el nombre a la hoja
        $objPHPExcel->getActiveSheet()->setTitle('Marcacion');
        $objPHPExcel->setActiveSheetIndex(0);

        // $terminacion = date("His");

        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="marcacion_' . $fechaini . '_' . $fechafin .'.xlsx"');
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