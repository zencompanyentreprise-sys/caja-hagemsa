<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
// define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';


class GeneradorExcelPlanilla {

  public function generarExcelPlanilla($diafinmes, $mes = 6, $anio = 2018, $columnas, $planilla)
  {
     # code...
     switch ($mes) {
       case 1:
         # code...
         $mes  = 'Enero';
         break;
       case 2:
         # code...
         $mes  = 'Febrero';
         break;
       case 3:
         # code...
         $mes  = 'Marzo';
         break;
       case 4:
         # code...
         $mes  = 'Abril';
         break;
       case 5:
         # code...
         $mes  = 'Mayo';
         break;
       case 6:
         # code...
         $mes  = 'Junio';
         break;
       case 7:
         # code...
         $mes  = 'Julio';
         break;
       case 8:
         # code...
         $mes  = 'Agosto';
         break;
       case 9:
         # code...
         $mes  = 'Setiembre';
         break;
       case 10:
         # code...
         $mes  = 'Octubre';
         break;
       case 11:
         # code...
         $mes  = 'Noviembre';
         break;
       case 12:
         # code...
         $mes  = 'Diciembre';
         break;
     }

     // if (!file_exists("/home/hagembdm/public_html/desarrollo/extranetdev/Planilla/plantilla_planilla.xlsx")) {
     //    exit("No encuentra el archivo plantilla.\n");
     // }

   // echo date('H:i:s') , " Load from Excel2007 template" , EOL;
     // $objReader = PHPExcel_IOFactory::createReader('Excel2007');
     // $objPHPExcel = $objReader->load("/home/hagembdm/public_html/desarrollo/extranet/Planilla/plantilla_planilla.xlsx");
     $objPHPExcel = new PHPExcel();
     $objPHPExcel->setActiveSheetIndex(0);

   // echo date('H:i:s') , " Add new data to the template" , EOL;

     $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,2,"RUC  20371332210");
     $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,2,4,2);
     $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,3,"Av. Peru Mz. C-32 Lte. 3 Semi-Rural Pachacutec - Cerro Colorado");
     $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,3,4,3);
     $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,4,"PLANILLA DE REMUNERACIONES");
     $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,4,4,4);
     $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,5,"MES: " . $mes . " " . $anio);
     $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,5,4,5);
     $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,6,$diafinmes . " de " . $mes . " de " . $anio);
     $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,6,4,6);
     // $objPHPExcel->getActiveSheet()->insertNewRowBefore($row,1);

     $baseFilas = 8;
     $columna = 0;
     $contadorRango = 0;
     $columnaRango = 0;
     // $objPHPExcel->getActiveSheet()->removeRow($baseRow-1,1);
     // echo $objPHPExcel->getActiveSheet()->getCellByColumnAndRow($columna,$baseFilas+1) , EOL; // Obtener el valor de la celda

     // Inmovilizar celdas
     $objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(5,10);

     // $sharedStyle1 = new PHPExcel_Style();
     // $sharedStyle1->applyFromArray(
     //    array('fill'   => array(
     //                         'type'      => PHPExcel_Style_Fill::FILL_SOLID,
     //                         'color'     => array('argb' => 'FFCCFFCC')
     //                      ),
     //         'borders' => array(
     //                         'bottom' => array('style' => PHPExcel_Style_Border::BORDER_THIN),
     //                         'right'     => array('style' => PHPExcel_Style_Border::BORDER_THIN),
     //                         'left'     => array('style' => PHPExcel_Style_Border::BORDER_THIN),
     //                         'top'     => array('style' => PHPExcel_Style_Border::BORDER_THIN)
     //                      )
     //        ));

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

           // $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango,$baseFilas+1,$columna,$baseFilas+1)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);   // Rellenar
           // $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango,$baseFilas+1,$columna,$baseFilas+1)->getFill()->getStartColor()->setARGB('29bb04'); // Color de Relleno por codigo ARGB
           // $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango,$baseFilas+1,$columna,$baseFilas+1)->getFill()->getStartColor()->setRGB(PHPExcel_Style_Color::indexedColor(4)->getRGB()); // Color de Relleno por index clase RGB

           $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango,$baseFilas+1,$columna,$baseFilas+1)->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
           $columnaRango = $columna;
           $contadorRango = $value[1];
        }
        $columna++;
     }

     // Color a los merge SOLO ultima columna 
     $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow($columnaRango,$baseFilas,$columna-1,$baseFilas);
     $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango,$baseFilas,$columna-1,$baseFilas)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);   // Rellenar
     $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango,$baseFilas,$columna-1,$baseFilas)->getFill()->getStartColor()->setRGB($columnas[$columna-1][3]); // Color de Relleno por index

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
     foreach ($planilla as $key => $value) {
        # code...
        $columna = 0;

        // columnas normales
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['ITEM']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['cuenta']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['APELLIDOS Y NOMBRES']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['tipodocumento']);
           //$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['numerodocumento']);
         
           $objPHPExcel->getActiveSheet()->setCellValueExplicit("E".$baseFilas, $value['numerodocumento'],PHPExcel_Cell_DataType::TYPE_STRING);
           $columna++;
           //$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['fechanacimiento']);
            $tmpfecha=$this->convierteFecha($value['fechanacimiento']);
           
           if($tmpfecha!='')
            { $objPHPExcel->getActiveSheet()->setCellValue("F".$baseFilas, PHPExcel_Shared_Date::PHPToExcel( $tmpfecha ));
              $objPHPExcel->getActiveSheet()->getStyle("F".$baseFilas)->getNumberFormat()->setFormatCode($dateFormat); // 
            }else{
               $objPHPExcel->getActiveSheet()->setCellValue("F".$baseFilas,$tmpfecha);
            }

           $columna++;


           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['regpens']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['tipocomision']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['aporte']/100);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['comision']/100);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['seguro']/100);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['cuspp']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['autogeneradoessalud']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['cargo']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['area']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['segurodevida']);
           
           
           $tmpfecha=$this->convierteFecha($value['fechaingreso']);
           if($tmpfecha!='')
            { $objPHPExcel->getActiveSheet()->setCellValue("Q".$baseFilas, PHPExcel_Shared_Date::PHPToExcel( $tmpfecha ));
              $objPHPExcel->getActiveSheet()->getStyle("Q".$baseFilas)->getNumberFormat()->setFormatCode($dateFormat); // 
            }else{
               $objPHPExcel->getActiveSheet()->setCellValue("Q".$baseFilas,$tmpfecha);
            }

           $columna++;
          // $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['fechacese'] == 0 ? '' : $value['fechacese'] );
             $tmpfecha=$this->convierteFecha($value['fechacese']);
           if($tmpfecha!='')
            { $objPHPExcel->getActiveSheet()->setCellValue("R".$baseFilas, PHPExcel_Shared_Date::PHPToExcel($tmpfecha));
              $objPHPExcel->getActiveSheet()->getStyle("R".$baseFilas)->getNumberFormat()->setFormatCode($dateFormat); // 
            }else{
               $objPHPExcel->getActiveSheet()->setCellValue("R".$baseFilas,$tmpfecha);
            }

           $columna++;
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['eps']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['entidadbancaria']);
           //$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['numcuentapago']);
           
           $objPHPExcel->getActiveSheet()->setCellValueExplicit("U".$baseFilas, $value['numcuentapago'],PHPExcel_Cell_DataType::TYPE_STRING);
           $columna++;
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['ct']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['remuneracionbasica']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['DATOASIGNACION']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['remuneracionbasica'] +$value['DATOASIGNACION'] );
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['TOTAL DIAS']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diaslaborados']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diasdcso']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diasferiado']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diasvacaciones']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diassuspension']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diasdescmedico']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diasfaltainjustif']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['minutospermisosgoce']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diascompensados']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diaslicenxpatern']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['licenciasgoce']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['licenciacgoce']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diassubsidio']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diassubsidiomaternidad']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['tardanza']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['horasordinarias']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['hediasimp25']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['hediasimp35']);
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['hrdbl']);

        foreach ($value['conceptosBoleta'][1][1] as $k => $v) {
           # code...
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$v);
        }

        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['totalingresosafectos']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['remuneracompessalud']);

        foreach ($value['conceptosBoleta'][1][0] as $k => $v) {
           # code...
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$v);
        }

        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['totalingresosnoafectos']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['totalingresosafmasnaf']);

        foreach ($value['conceptosBoleta'][2][0] as $k => $v) {
           # code...
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$v);
        }

        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['totaldescuentos']);

        foreach ($value['conceptosBoleta'][3][0] as $k => $v) {
           # code...
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$v);
        }

        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['totalretencion']);

        foreach ($value['conceptosBoleta'][4][0] as $k => $v) {
           # code...
           $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$v);
        }

        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['totalaportes']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['netopagar']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['montosctr']);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['montosegurovida']);

        $baseFilas++;
     }
        
      // Seleccionar el tipo de formato para algunas columnas        
     $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(20,10,20,$baseFilas)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER);
     $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(8,10,10,$baseFilas)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_PERCENTAGE_00);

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
     $objPHPExcel->getActiveSheet()->setTitle('PLANILLA'); 

   // echo date('H:i:s') , " Write to Excel2007 format" , EOL;

     $ruta= BASE_DIR . "Planilla/Planillas/".$anio."/";
     if (!file_exists($ruta)) {
         // echo $ruta;
         mkdir($ruta, 0777, true);
     }
     
     //$instante=date('is');
     $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
     $objWriter->save( BASE_DIR . 'Planilla/Planillas/' . $anio . '/planilla_' . $mes .'.xlsx');
     // $objWriter->save(str_replace('.php', '.xlsx', __FILE__));

   // echo date('H:i:s') , " File written to " , str_replace('.php', '.xlsx', pathinfo(__FILE__, PATHINFO_BASENAME)) , EOL;
   // // Echo memory peak usage
   // echo date('H:i:s') , " Peak memory usage: " , (memory_get_peak_usage(true) / 1024 / 1024) , " MB" , EOL;
   // // Echo done
   // echo date('H:i:s') , " Done writing file" , EOL;
   // echo 'File has been created in ' , getcwd() , EOL;

     return '/Planilla/Planillas/' . $anio . '/planilla_' . $mes. '.xlsx';
  }

  //09/09/2020
  private function convierteFecha($fecha)
  {
           $tmp=array();
           $fechatmp='';
           
          if($fecha!='' && $fecha!='00/00/0000' && $fecha!='0')
          {
            $tmp=explode("/", $fecha);
           
             if($tmp!=null)
              {
              $fechatmp = strtotime(intval($tmp[1])."/".intval($tmp[0])."/".intval($tmp[2]));
              }
          }
           
          
       return $fechatmp;   
       
  }

   public function generarExcelPlanillaDescargar($diafinmes, $mes = 6, $anio = 2018, $columnas, $planilla)
   {
      switch ($mes) {
         case 1:
            $mes  = 'Enero';
            break;
         case 2:
            $mes  = 'Febrero';
            break;
         case 3:
            $mes  = 'Marzo';
            break;
         case 4:
            $mes  = 'Abril';
            break;
         case 5:
            $mes  = 'Mayo';
            break;
         case 6:
            $mes  = 'Junio';
            break;
         case 7:
            $mes  = 'Julio';
            break;
         case 8:
            $mes  = 'Agosto';
            break;
         case 9:
            $mes  = 'Setiembre';
            break;
         case 10:
            $mes  = 'Octubre';
            break;
         case 11:
            $mes  = 'Noviembre';
            break;
         case 12:
            $mes  = 'Diciembre';
            break;
      }

      $objPHPExcel = new PHPExcel();
      $objPHPExcel->setActiveSheetIndex(0);

      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,2,"RUC  20371332210");
      $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,2,4,2);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,3,"Av. Peru Mz. C-32 Lte. 3 Semi-Rural Pachacutec - Cerro Colorado");
      $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,3,4,3);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,4,"PLANILLA DE REMUNERACIONES");
      $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,4,4,4);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,5,"MES: " . $mes . " " . $anio);
      $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,5,4,5);
      $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,6,$diafinmes . " de " . $mes . " de " . $anio);
      $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,6,4,6);

      $baseFilas = 8;
      $columna = 0;
      $contadorRango = 0;
      $columnaRango = 0;

      $objPHPExcel->getActiveSheet()->freezePaneByColumnAndRow(5,10);

      foreach ($columnas as $key => $value) {
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna,$baseFilas+1,$value[0]);
         $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columna,$baseFilas+1,$columna,$baseFilas+1)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);   // Rellenar
         $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columna,$baseFilas+1,$columna,$baseFilas+1)->getFill()->getStartColor()->setRGB($value[3]); // Color de Relleno por index
         
         if ($contadorRango != $value[1]) {     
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

      // Color a los merge SOLO ultima columna 
      $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow($columnaRango,$baseFilas,$columna-1,$baseFilas);
      $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango,$baseFilas,$columna-1,$baseFilas)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);   // Rellenar
      $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($columnaRango,$baseFilas,$columna-1,$baseFilas)->getFill()->getStartColor()->setRGB($columnas[$columna-1][3]); // Color de Relleno por index

      // // AJUSTES CABECERA -  TODO
      $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$baseFilas+1,$columna,$baseFilas+1)->getAlignment()->setWrapText(true); // Ajustar texto
      $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$baseFilas,$columna,$baseFilas+1)->getFont()->setBold(true); // Negrita a rango
      $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$baseFilas,$columna,$baseFilas+1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$baseFilas,$columna,$baseFilas+1)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

      $dateFormat = "dd/mm/yyyy";
      $tmpfecha = '';
      $baseFilas = 10;
      foreach ($planilla as $key => $value) {
         $columna = 0;

         // columnas normales
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['ITEM']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['cuenta']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['APELLIDOS Y NOMBRES']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['tipodocumento']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['numerodocumento']);
      
         $objPHPExcel->getActiveSheet()->setCellValueExplicit("E".$baseFilas, $value['numerodocumento'],PHPExcel_Cell_DataType::TYPE_STRING);
         $columna++;
         $tmpfecha = $this->convierteFecha($value['fechanacimiento']);
         
         if ($tmpfecha != '')
         {
            $objPHPExcel->getActiveSheet()->setCellValue("F".$baseFilas, PHPExcel_Shared_Date::PHPToExcel($tmpfecha));
            $objPHPExcel->getActiveSheet()->getStyle("F".$baseFilas)->getNumberFormat()->setFormatCode($dateFormat);
         } else{
            $objPHPExcel->getActiveSheet()->setCellValue("F".$baseFilas, $tmpfecha);
         }

         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['regpens']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['tipocomision']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['aporte']/100);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['comision']/100);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['seguro']/100);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['cuspp']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['autogeneradoessalud']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['cargo']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['area']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['nombregerencia']);

         $columna++;
         $tmpfecha = $this->convierteFecha($value['fechaingreso']);
         if ($tmpfecha != '')
         {
            $objPHPExcel->getActiveSheet()->setCellValue("Q".$baseFilas, PHPExcel_Shared_Date::PHPToExcel( $tmpfecha ));
            $objPHPExcel->getActiveSheet()->getStyle("Q".$baseFilas)->getNumberFormat()->setFormatCode($dateFormat);
         } else {
            $objPHPExcel->getActiveSheet()->setCellValue("Q".$baseFilas,$tmpfecha);
         }

         $columna++;
         $tmpfecha = $this->convierteFecha($value['fechacese']);
         if ($tmpfecha != '')
         {
            $objPHPExcel->getActiveSheet()->setCellValue("R".$baseFilas, PHPExcel_Shared_Date::PHPToExcel($tmpfecha));
            $objPHPExcel->getActiveSheet()->getStyle("R".$baseFilas)->getNumberFormat()->setFormatCode($dateFormat);
         } else {
            $objPHPExcel->getActiveSheet()->setCellValue("R".$baseFilas,$tmpfecha);
         }

         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['eps']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['entidadbancaria']);
         
         $columna++;
         $objPHPExcel->getActiveSheet()->setCellValueExplicit("U".$baseFilas, $value['numcuentapago'],PHPExcel_Cell_DataType::TYPE_STRING);
         
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['ct']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['remuneracionbasica']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['DATOASIGNACION']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['remuneracionbasica'] + $value['DATOASIGNACION'] );
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['TOTAL DIAS']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diaslaborados']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diasdcso']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diasferiado']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diasvacaciones']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diassuspension']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diasdescmedico']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diasfaltainjustif']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['minutospermisosgoce']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diascompensados']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diaslicenxpatern']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['licenciasgoce']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['licenciacgoce']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diassubsidio']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['diassubsidiomaternidad']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['tardanza']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['horasordinarias']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['hediasimp25']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['hediasimp35']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['hrdbl']);

         foreach ($value['conceptosBoleta'][1][1] as $k => $v) {
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$v);
         }

         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['totalingresosafectos']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['remuneracompessalud']);

         foreach ($value['conceptosBoleta'][1][0] as $k => $v) {
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $baseFilas,$v);
         }

         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['totalingresosnoafectos']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['totalingresosafmasnaf']);

         foreach ($value['conceptosBoleta'][2][0] as $k => $v) {
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $baseFilas,$v);
         }

         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['totaldescuentos']);

         foreach ($value['conceptosBoleta'][3][0] as $k => $v) {
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $baseFilas,$v);
         }

         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['totalretencion']);

         foreach ($value['conceptosBoleta'][4][0] as $k => $v) {
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++, $baseFilas,$v);
         }

         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['totalaportes']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['netopagar']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['montosctr']);
         $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($columna++,$baseFilas,$value['montosegurovida']);

         $baseFilas++;
      }
         
      // Seleccionar el tipo de formato para algunas columnas        
      $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(20,10,20,$baseFilas)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER);
      $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(8,10,10,$baseFilas)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_PERCENTAGE_00);

      // asignar el ancho de las columnas
      $MAX_COL = $objPHPExcel->getActiveSheet()->getHighestDataColumn();
      $MAX_COL_INDEX = PHPExcel_Cell::columnIndexFromString($MAX_COL);

      for ($index=0; $index <= $MAX_COL_INDEX; $index++) {
         $col = PHPExcel_Cell::stringFromColumnIndex($index);
         if ($col == 'A' or $col == 'B' or $col == 'C' or $col == 'D' or $col == 'E' or $col == 'U') {
            $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(TRUE);
         } else {
            $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(15); // ASignar ancho de las celdas autosize
         }
      }

      // Se asigna el nombre a la hoja
      $objPHPExcel->getActiveSheet()->setTitle('PLANILLA');
      $objPHPExcel->setActiveSheetIndex(0);

      $terminacion = date("His");

      // Redirect output to a client’s web browser (Excel2007)
      header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
      header('Content-Disposition: attachment;filename="planilla_' . $mes . $terminacion .'.xlsx"');
      header('Cache-Control: max-age=0');
      // If you're serving to IE 9, then the following may be needed
      header('Cache-Control: max-age=1');

      // If you're serving to IE over SSL, then the following may be needed
      header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
      header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT');
      header ('Cache-Control: cache, must-revalidate');
      header ('Pragma: public');

      $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
      file_put_contents('depuracion.txt', ob_get_contents());
      /* Limpiamos el búfer */
      // ob_end_clean();
      $objWriter->save('php://output');
   }

}