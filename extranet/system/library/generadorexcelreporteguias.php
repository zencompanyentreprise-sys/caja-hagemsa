<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

require_once __DIR__ .'/PHPExcel.php';


class GeneradorExcelReporteGuiaDespacho {

    public function GenerarExcelReporteGuiaDespacho($datos)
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
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setAutoSize(TRUE);
        $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setAutoSize(TRUE);

        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, 2,"GUIA CLIENTE");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1, 2,"NUMERO ENTREGA");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, 2,"Nº SOL SERVICIO");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, 2,"FECHA SOL SERVICIO");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, 2,"CRITICIDAD");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5, 2,"TIPO UNIDAD");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(6, 2,"CONFIG UNIDAD");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(7, 2,"Nº RECOJO");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(8, 2,"FECHA RECOJO");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(9, 2,"SOCIEDAD");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(10, 2,"BULTOS");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(11, 2,"ORIGEN");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(12, 2,"DESTINO");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(13, 2,"Nº DESPACHO");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(14, 2,"FECHA DESPACHO");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(15, 2,"CONDUCTOR");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(16, 2,"PLACA");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(17, 2,"ESTADO");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(18, 2,"CUMPLIMIENTO LLEGADA");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(19, 2,"MOTIVO LLEGADA");
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(20, 2,"ETA");


        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0, 2, 7, 2)->getFont()->setBold(true);

        $fila = 3;
        $datetimeFormat = "dd/mm/yyyy HH:MM:SS";
        // $dateFormat = "dd/mm/yyyy";
        // $hourFormat = "HH:MM:SS";

        foreach ($datos as $key => $value) {
            // $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, $fila, $value["dni"]);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit("A".$fila, $value['numero'], PHPExcel_Cell_DataType::TYPE_STRING);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1, $fila, $value["entregaentrante"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, $fila, $value["idsolservicio"]);
            $objPHPExcel->getActiveSheet()->getStyle("D".$fila)->getNumberFormat()->setFormatCode($datetimeFormat);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, $fila, $value["fechaservicio"]);

            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, $fila, $value["criticidad"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5, $fila, $value["tipounidad"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(6, $fila, $value["confivehicular"]);

            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(7, $fila, $value["idrecojo"]);
            $objPHPExcel->getActiveSheet()->getStyle("I".$fila)->getNumberFormat()->setFormatCode($datetimeFormat);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(8, $fila, $value["fecharecojo"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(9, $fila, $value["sociedad"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(10, $fila, $value["bulto"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(11, $fila, $value["origen"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(12, $fila, $value["destino"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(13, $fila, $value["iddespacho"]);
            $objPHPExcel->getActiveSheet()->getStyle("O".$fila)->getNumberFormat()->setFormatCode($datetimeFormat);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(14, $fila, $value["fechasalida"]);

            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(15, $fila, $value["conductor"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(16, $fila, $value["placa"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(17, $fila, ($value['estadosolservicio']==2)? $value['estadodespacho'] : $value['estadosolservicio']);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(18, $fila, $value["cumplimientollegada"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(19, $fila, $value["motivollegada"]);
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(20, $fila, $value["eta"]);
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
