<?php

error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');



//require_once __DIR__ . '/PHPExcel/IOFactory.php';
require_once __DIR__ .'/PHPExcel.php';



class Excelimportaacreditacion {

  public function CargarAcreditacionExcel($archivo,$idmina)
   {

   //$inputFileName = __DIR__ . '/'.$archivo;
    $inputFileName =$archivo;

   //$archivo = "libro1.xlsx";
   $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
   $objReader = PHPExcel_IOFactory::createReader($inputFileType);
   $objPHPExcel = $objReader->load($inputFileName);
   $sheet = $objPHPExcel->getActiveSheet();
   $highestRow = $sheet->getHighestRow();
   $highestColumn = $sheet->getHighestColumn();

   $acreditacion=array();
   $col=0;

   for ($row = 2; $row <= $highestRow; $row++){
     if($sheet->getCell("A".$row)->getValue()!=null){
         if($idmina == 1){
            $acreditacion[$col]= array(
                'idmina'            => $idmina,
               'dni'     => $sheet->getCell("A".$row)->getValue(),
               'examenmedico'           =>($sheet->getCell("B".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("B".$row)->getValue())), 'Y-m-d'):null,
                'manejodefensivo'         => ($sheet->getCell("C".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("C".$row)->getValue())), 'Y-m-d'):null,
               'licenciamtc'=> ($sheet->getCell("D".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("D".$row)->getValue())), 'Y-m-d'):null,
               'sctr'           => ($sheet->getCell("E".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("E".$row)->getValue())), 'Y-m-d'):null,
               'vidaley'              => ($sheet->getCell("F".$row)->getValue() != "")?date_format(date_create(str_replace('/', '-', $sheet->getCell("F".$row)->getValue())), 'Y-m-d'):null
            );
         }elseif($idmina == 2){
             $acreditacion[$col]= array(
                'idmina'            => $idmina,
               'dni'     => $sheet->getCell("A".$row)->getValue(),
               'sctrsalud'  => ($sheet->getCell("B".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("B".$row)->getValue())), 'Y-m-d'):null,
               'sctrpension'           => ($sheet->getCell("C".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("C".$row)->getValue())), 'Y-m-d'):null,
               'planilla'      => ($sheet->getCell("D".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("D".$row)->getValue())), 'Y-m-d'):null,
               'cklpreinicio'         => ($sheet->getCell("E".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("E".$row)->getValue())), 'Y-m-d'):null,
               'licenciaconductor'         => ($sheet->getCell("F".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("F".$row)->getValue())), 'Y-m-d'):null,
               'examenmedico'           =>($sheet->getCell("G".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("G".$row)->getValue())), 'Y-m-d'):null,
                'seguridadelectrica'         => ($sheet->getCell("H".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("H".$row)->getValue())), 'Y-m-d'):null,
               'manipulacionsustanciasquimicas'         => ($sheet->getCell("I".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("I".$row)->getValue())), 'Y-m-d'):null,
               'gestionriesgotransportista'         => ($sheet->getCell("J".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("J".$row)->getValue())), 'Y-m-d'):null,
               'manejodefensivoteorico'         => ($sheet->getCell("K".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("K".$row)->getValue())), 'Y-m-d'):null,
               'mecanicabasica'         => ($sheet->getCell("L".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("L".$row)->getValue())), 'Y-m-d'):null,
               'reglastransito'         => ($sheet->getCell("M".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("M".$row)->getValue())), 'Y-m-d'):null,
               'unidadtransportecargo'         => ($sheet->getCell("N".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("N".$row)->getValue())), 'Y-m-d'):null,
               'fatigasomnolencia'         => ($sheet->getCell("O".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("O".$row)->getValue())), 'Y-m-d'):null,
               'respuestaemergencia'         => ($sheet->getCell("P".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("P".$row)->getValue())), 'Y-m-d'):null,
            );
             
         }elseif($idmina == 3){
            $acreditacion[$col]= array(
                'idmina'            => $idmina,
               'dni'     => $sheet->getCell("A".$row)->getValue(),
               'examenmedico'           =>($sheet->getCell("B".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("B".$row)->getValue())), 'Y-m-d'):null,
                'sctr'           => ($sheet->getCell("C".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("C".$row)->getValue())), 'Y-m-d'):null,
                'reglasparavivir'         => ($sheet->getCell("D".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("D".$row)->getValue())), 'Y-m-d'):null
            );
         }elseif($idmina == 4){
             $acreditacion[$col]= array(
                'idmina'            => $idmina,
               'dni'     => $sheet->getCell("A".$row)->getValue(),
               'examenmedico'           => ($sheet->getCell("K".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("K".$row)->getValue())), 'Y-m-d'):null,
                'licenciaa4especial'         => ($sheet->getCell("C".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("C".$row)->getValue())), 'Y-m-d'):null,
               'licenciamtc'=> ($sheet->getCell("D".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("D".$row)->getValue())), 'Y-m-d'):null,
               'sctr'           => ($sheet->getCell("E".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("E".$row)->getValue())), 'Y-m-d'):null,
                'vidaley'              => ($sheet->getCell("F".$row)->getValue() != "")?date_format(date_create(str_replace('/', '-', $sheet->getCell("F".$row)->getValue())), 'Y-m-d'):null,
                'materialespeligrosos'         => ($sheet->getCell("G".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("G".$row)->getValue())), 'Y-m-d'):null,
               'tareasseguras'         => ($sheet->getCell("H".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("H".$row)->getValue())), 'Y-m-d'):null,
               'tormentaselectricas'         => ($sheet->getCell("I".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("I".$row)->getValue())), 'Y-m-d'):null,
                'fatigasomnolencia'         => ($sheet->getCell("J".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("J".$row)->getValue())), 'Y-m-d'):null,
               'manejoteorico'         => ($sheet->getCell("K".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("K".$row)->getValue())), 'Y-m-d'):null
            );
             
         }elseif($idmina == 5){
             $acreditacion[$col]= array(
                'idmina'            => $idmina,
               'dni'     => $sheet->getCell("A".$row)->getValue(),
               'examenmedico'           =>($sheet->getCell("B".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("B".$row)->getValue())), 'Y-m-d'):null,
               'manejodefensivoteorico'         => ($sheet->getCell("C".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("C".$row)->getValue())), 'Y-m-d'):null
            );
         
         }
         
         
         
         /*
              $acreditacion[$col]= array(
                  'idmina'            => $idmina,
               'dni'     => $sheet->getCell("A".$row)->getValue(),
               
               'sctr'           => ($sheet->getCell("C".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("C".$row)->getValue())), 'Y-m-d'):null,
               'examenmedico'           =>($sheet->getCell("D".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("D".$row)->getValue())), 'Y-m-d'):null,
               'vidaley'              => ($sheet->getCell("E".$row)->getValue() != "")?date_format(date_create(str_replace('/', '-', $sheet->getCell("E".$row)->getValue())), 'Y-m-d'):null,
               'licenciamtc'=> ($sheet->getCell("F".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("F".$row)->getValue())), 'Y-m-d'):null,
               'sctrsalud'  => ($sheet->getCell("G".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("G".$row)->getValue())), 'Y-m-d'):null,
               'sctrpension'           => ($sheet->getCell("H".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("H".$row)->getValue())), 'Y-m-d'):null,
               'planilla'      => ($sheet->getCell("I".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("I".$row)->getValue())), 'Y-m-d'):null,
               'cklpreinicio'         => ($sheet->getCell("J".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("J".$row)->getValue())), 'Y-m-d'):null,
               'licenciaconductor'         => ($sheet->getCell("K".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("K".$row)->getValue())), 'Y-m-d'):null,
               'licenciaa4especial'         => ($sheet->getCell("L".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("L".$row)->getValue())), 'Y-m-d'):null,
               'manejodefensivo'         => ($sheet->getCell("M".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("M".$row)->getValue())), 'Y-m-d'):null,
               'seguridadelectrica'         => ($sheet->getCell("N".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("N".$row)->getValue())), 'Y-m-d'):null,
               'manipulacionsustanciasquimicas'         => ($sheet->getCell("O".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("O".$row)->getValue())), 'Y-m-d'):null,
               'gestionriesgotransportista'         => ($sheet->getCell("P".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("P".$row)->getValue())), 'Y-m-d'):null,
               'manejodefensivoteorico'         => ($sheet->getCell("Q".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("Q".$row)->getValue())), 'Y-m-d'):null,
               'mecanicabasica'         => ($sheet->getCell("R".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("R".$row)->getValue())), 'Y-m-d'):null,
               'reglastransito'         => ($sheet->getCell("S".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("S".$row)->getValue())), 'Y-m-d'):null,
               'unidadtransportecargo'         => ($sheet->getCell("T".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("T".$row)->getValue())), 'Y-m-d'):null,
               'fatigasomnolencia'         => ($sheet->getCell("U".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("U".$row)->getValue())), 'Y-m-d'):null,
               'reglasparavivir'         => ($sheet->getCell("V".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("V".$row)->getValue())), 'Y-m-d'):null,
               'materialespeligrosos'         => ($sheet->getCell("W".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("W".$row)->getValue())), 'Y-m-d'):null,
               'tareasseguras'         => ($sheet->getCell("X".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("X".$row)->getValue())), 'Y-m-d'):null,
               'tormentaselectricas'         => ($sheet->getCell("Y".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("Y".$row)->getValue())), 'Y-m-d'):null,
               'manejoteorico'         => ($sheet->getCell("Z".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("Z".$row)->getValue())), 'Y-m-d'):null,
               'primerosauxilios'         => ($sheet->getCell("AA".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("AA".$row)->getValue())), 'Y-m-d'):null,
               'prevencionproteccionincendios'         => ($sheet->getCell("AB".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("AB".$row)->getValue())), 'Y-m-d'):null,
               'matpel1'         => ($sheet->getCell("AC".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("AC".$row)->getValue())), 'Y-m-d'):null,
               'matpel2'         => ($sheet->getCell("AD".$row)->getValue() != "")? date_format(date_create(str_replace('/', '-', $sheet->getCell("AD".$row)->getValue() ) ), 'Y-m-d'):null
              );
              */
              
            $col++;
       }
    }
    return $acreditacion;

   }
   
   function TratarValor($celdavalor){
       
       if($celdavalor != ""){
           if(is_numeric($celdavalor)){
               $excelTS=$celdavalor+0.193056;
                $unixDT=($excelTS - 25569) * 86400;
                
                $gmtDate= gmdate("d-m-Y H:i:s", $unixDT);
                
                $mDate = new DateTime($gmtDate);

                return date_format($mDate,'Y-m-d');

               
           }else{
              return date_format(date_create(str_replace('/', '-', $celdavalor)), 'Y-m-d');
           }

       }else{
           return null;
       }       
       
       
   }

}
