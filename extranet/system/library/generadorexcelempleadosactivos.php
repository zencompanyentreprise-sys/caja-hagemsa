<?php 
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';

class GeneradorExcelEmpleadosActivos {

  private $columnastexto = array( 0=>'A', 1=>'B', 2=>'C', 3=>'D', 5=>'F', 6=>'G', 7=>'H', 9=>'J', 10=>'K');
  private $columnasnumero = array();
  private $columnasfecha = array(4=>'E',8=>'I');


  public function exportarExcel($cabecera, $detalle)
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

    $currencyFormat = '#############.00';
    $dateFormat ='dd/mm/yyyy';
    $countItem=1;
    foreach ($detalle as $k_det => $val_det) {
      # code...
      
      $col=0;
      foreach ($val_det as $key => $value) {
        # code...

        if(isset($this->columnastexto[$col]))
        {
          if($this->columnastexto[$col]=="A"){
            $objPHPExcel->getActiveSheet()->setCellValueExplicit($this->columnastexto[$col].($iniciofilas+$contfilas), $countItem,PHPExcel_Cell_DataType::TYPE_STRING);
          }
          else{
            if ($key == 'activo') {
              $objPHPExcel->getActiveSheet()->setCellValueExplicit($this->columnastexto[$col].($iniciofilas+$contfilas), ($value) ? "Activo" : "Inactivo",PHPExcel_Cell_DataType::TYPE_STRING);
            } else {
              $objPHPExcel->getActiveSheet()->setCellValueExplicit($this->columnastexto[$col].($iniciofilas+$contfilas), $value,PHPExcel_Cell_DataType::TYPE_STRING);
            }
          }          
        }
        elseif(isset($this->columnasfecha[$col])) {       
          $tmp=array();
          $fechatmp='';
          if($value!='' && $value!='00/00/0000')
          {
            $tmp=explode("/", $value);
            if($tmp!=null)
            {
                $fechatmp = strtotime($tmp[1]."/".$tmp[0]."/".$tmp[2]);
            }
          
              $objPHPExcel->getActiveSheet()->setCellValue($this->columnasfecha[$col].($iniciofilas+$contfilas), PHPExcel_Shared_Date::PHPToExcel( $fechatmp ));
              $objPHPExcel->getActiveSheet()->getStyle($this->columnasfecha[$col].($iniciofilas+$contfilas))->getNumberFormat()->setFormatCode($dateFormat); // 
          }
          else
          {
              $objPHPExcel->getActiveSheet()->setCellValue($this->columnasfecha[$col].($iniciofilas+$contfilas),$fechatmp);
          }
          
        }
        else
        {
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow( $col, $iniciofilas + $contfilas, $value);
        }
        


        /*if(isset($this->columnastexto[$col]))
        {
          //$objPHPExcel->getActiveSheet()->getStyle($this->columnastexto[$col].($iniciofilas+$contfilas))->getNumberFormat()->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_TEXT ); 
          $objPHPExcel->getActiveSheet()->setCellValueExplicit($this->columnastexto[$col].($iniciofilas+$contfilas))->getNumberFormat()->setFormatCode( PHPExcel_Cell_DataType::TYPE_STRING ); 
        
        }*/

        if(isset($this->columnasnumero[$col]))
        {
          $objPHPExcel->getActiveSheet()->getStyle($this->columnasnumero[$col].($iniciofilas+$contfilas))->getNumberFormat()->setFormatCode( $currencyFormat); 
        }

        

        if(isset($this->columnasfecha[$col]))
        {
        //  $objPHPExcel->getActiveSheet()->getStyle($this->columnasfecha[$col].($iniciofilas+$contfilas))->getNumberFormat()->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_DATE_DATETIME ); 
          // $objPHPExcel->getActiveSheet()->getStyle($this->columnasfecha[$col].($iniciofilas+$contfilas))->getNumberFormat()->setFormatCode( PHPExcel_Shared_Date::PHPToExcel( gmmktime(0,0,0,date('m'),date('d'),date('Y')) )); 

        }

        
        $col++;

      }
      $countItem++;
      $contfilas++;
  
      

      
    }


   /* $MAX_ROW = $objPHPExcel->getActiveSheet()->getHighestRow();
    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,0,11 ,$MAX_ROW)->getAlignment()->setWrapText(true); // Ajustar texto
*/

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

    $objPHPExcel->getActiveSheet()->setTitle('Listado Empleados');
    $objPHPExcel->setActiveSheetIndex(0);

    // Redirect output to a client’s web browser (Excel2007)
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="listaempleadosactivos.xlsx"');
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