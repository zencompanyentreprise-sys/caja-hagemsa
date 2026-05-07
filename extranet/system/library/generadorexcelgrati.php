<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
// define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';


class GeneradorExcelGrati {

  public function generarExcelGrati($columnas,$grati)
  {
    
     $objPHPExcel = new PHPExcel();
     $objPHPExcel->setActiveSheetIndex(0);

 

     $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,2,"RUC  20371332210");
     $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,2,4,2);
     $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,3,"Av. Peru Mz. C-32 Lte. 3 Semi-Rural Pachacutec - Cerro Colorado");
     $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,3,4,3);
     $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,4,"GRATIFICACIONES");
     $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,4,4,4);
     
     $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,5,4,5);
     
     $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,6,4,6);
     

     $baseFilas = 8;
     $columna = 0;
     $contadorRango = 0;
     $columnaRango = 0;
     
     // Inmovilizar celdas
     $objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(5,10);

    

     // Cabeceras de las columnas
     foreach ($columnas as $key => $value) {
        # code...
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna,$baseFilas+1,$value[0]);
        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columna,$baseFilas+1,$columna,$baseFilas+1)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);   // Rellenar
        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columna,$baseFilas+1,$columna,$baseFilas+1)->getFill()->getStartColor()->setRGB($value[3]); // Color de Relleno por index
       
        if ($contadorRango != $value[1]) {
           # code...         
           $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow($columnaRango,$baseFilas,$columna-1,$baseFilas);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columnaRango,$baseFilas,$columnas[$key-1][2]);

           // Color a los merge
           $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango,$baseFilas,$columna-1,$baseFilas)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);   // Rellenar
           $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango,$baseFilas,$columna-1,$baseFilas)->getFill()->getStartColor()->setRGB($columnas[$key-1][3]); // Color de Relleno por index

           

           $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango,$baseFilas+1,$columna,$baseFilas+1)->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
           $columnaRango = $columna;
           $contadorRango = $value[1];
        }
        $columna++;
     }

    // AJUSTES CABECERA -  TODO
     $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$baseFilas+1,$columna,$baseFilas+1)->getAlignment()->setWrapText(true); // Ajustar texto
     $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$baseFilas,$columna,$baseFilas+1)->getFont()->setBold(true); // Negrita a rango
     $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$baseFilas,$columna,$baseFilas+1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
     $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$baseFilas,$columna,$baseFilas+1)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

     // $objPHPExcel->getActiveSheet()->getRowDimension($baseFilas+1)->setRowHeight(40); // ASignar altura de las celdas
     // $objPHPExcel->getActiveSheet()->getRowDimension($baseFilas+1)->setRowHeight(-1); // ASignar altura de las celdas autosize
     // $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(100); // ASignar ancho de las celdas autosize
     // $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
     // $objPHPExcel->getActiveSheet()->getRowDimension($baseFilas+1)->setAutoSize(true);
     $dateFormat="dd/mm/yyyy";
     $tmpfecha='';
     $baseFilas = 10;
     $item=1;
     $columna=0;
     $objPHPExcel->getActiveSheet()->getStyle('I')->getNumberFormat()->setFormatCode("0.00");
     $objPHPExcel->getActiveSheet()->getStyle('J')->getNumberFormat()->setFormatCode("0.00");
     $objPHPExcel->getActiveSheet()->getStyle('K')->getNumberFormat()->setFormatCode("0.00");
     $objPHPExcel->getActiveSheet()->getStyle('L')->getNumberFormat()->setFormatCode("0.00");
     $objPHPExcel->getActiveSheet()->getStyle('T')->getNumberFormat()->setFormatCode("0.00");
     $objPHPExcel->getActiveSheet()->getStyle('U')->getNumberFormat()->setFormatCode("0.00");
     $objPHPExcel->getActiveSheet()->getStyle('V')->getNumberFormat()->setFormatCode("0.00");
     $objPHPExcel->getActiveSheet()->getStyle('W')->getNumberFormat()->setFormatCode("0.00");
     $objPHPExcel->getActiveSheet()->getStyle('X')->getNumberFormat()->setFormatCode("0.00");
     $objPHPExcel->getActiveSheet()->getStyle('Y')->getNumberFormat()->setFormatCode("0.00");
     foreach ($grati as $key => $value) {
        # code...
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna,$baseFilas,$item++);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+1,$baseFilas,$value['cuenta']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+2,$baseFilas,$value['apellidosynombres']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+3,$baseFilas,$value['doctipo']);
        
        $objPHPExcel->getActiveSheet()->setCellValueExplicit("E".$baseFilas, $value['numerodocumento'],PHPExcel_Cell_DataType::TYPE_STRING);
        
        //$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+4,$baseFilas,$value['numerodocumento'],PHPExcel_Cell_DataType::TYPE_STRING);

        $tmpfecha=$this->convierteFecha($value['fechaingreso']);
           if($tmpfecha!='')
            { 
               $objPHPExcel->getActiveSheet()->setCellValue("F".$baseFilas, PHPExcel_Shared_Date::PHPToExcel( $tmpfecha ));
              $objPHPExcel->getActiveSheet()->getStyle("F".$baseFilas)->getNumberFormat()->setFormatCode($dateFormat);
            }else{
               $objPHPExcel->getActiveSheet()->setCellValue("F".$baseFilas,$tmpfecha);
            }

        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+6,$baseFilas,$value['cargo']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+7,$baseFilas,$value['area']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+8,$baseFilas,round($value['rembasica'],2));
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+9,$baseFilas,round($value['asigfamiliar'],2));        
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+10,$baseFilas,round($value['totalbonos'],2));
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+11,$baseFilas, round($value['totalingresos'],2));
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+12,$baseFilas, $value['diasmes1']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+13,$baseFilas, $value['diasmes2']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+14,$baseFilas, $value['diasmes3']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+15,$baseFilas, $value['diasmes4']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+16,$baseFilas, $value['diasmes5']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+17,$baseFilas, $value['diasmes6']);          
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+18,$baseFilas,$value['totaldias']);
        $bonoextraordinario=0;
        if($value['bonoessalud']!=0){
         $bonoextraordinario=$value['bonoessalud'];
        }
        else{
         $bonoextraordinario=$value['bonoeps'];
        }
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+19,$baseFilas, round($value['grati'],2));
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+20,$baseFilas, round($bonoextraordinario,2));        
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+21,$baseFilas, round($value['gratibono'],2));
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+22,$baseFilas, round($value['adelantos'],2));
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+23,$baseFilas, round($value['retencion'],2));
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna+24,$baseFilas, $value['gratineto']);

        $baseFilas++;

     }
        
      // Seleccionar el tipo de formato para algunas columnas        
   /*  $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(20,10,20,$baseFilas)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER);
     $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(8,10,10,$baseFilas)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_PERCENTAGE_00);
*/
     // asignar el ancho de las columnas
     $MAX_COL = $objPHPExcel->getActiveSheet()->getHighestDataColumn();
     $MAX_COL_INDEX = PHPExcel_Cell::columnIndexFromString($MAX_COL);
     for($index=0 ; $index <= $MAX_COL_INDEX ; $index++){
        $col = PHPExcel_Cell::stringFromColumnIndex($index);
        // do something, like set the column width...
        if ($col == 'A' or $col == 'B' or $col == 'C' or $col == 'D' or $col == 'E' or $col == 'U') {
           # code...
           $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(TRUE);
           // echo "col " , $col , EOL;
        // } elseif ($col == 'U') {
        //   $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(23); // ASignar ancho de las celdas autosize
        } else {
           $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(15); // ASignar ancho de las celdas autosize
        }
        
     }

     // Se asigna el nombre a la hoja
     $objPHPExcel->getActiveSheet()->setTitle('GRATIFICACIONES'); 

  // echo date('H:i:s') , " Write to Excel2007 format" , EOL;

   // Redirect output to a client’s web browser (Excel2007)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="gratificaciones.xlsx"');
header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
header('Cache-Control: max-age=1');

// If you're serving to IE over SSL, then the following may be needed
header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header ('Pragma: public'); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
  }

  //09/09/2020 -> mm/dd/yyyy dd/mm/yyyy
  private function convierteFecha($fecha)
  {
           $tmp=array(); 
           $fechatmp='';
           
          if($fecha!='' && $fecha!='0000-00-00' && $fecha!='0')
          {
            $tmp=explode("-", $fecha);
           
             if($tmp!=null)
              {
              $fechatmp = strtotime(intval($tmp[1])."/".intval($tmp[2])."/".intval($tmp[0]));
              //$fechatmp = strtotime(intval($tmp[1])."/".intval($tmp[0])."/".intval($tmp[2]));
              }
          }
           
          
       return $fechatmp;   
       
  }

}