<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

require_once __DIR__ .'/fpdf181/fpdf.php';

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
//require_once __DIR__ .'/PHPExcel.php';



class Generadorboletaspdf {

public function generaBoletas($cuenta,$idplanilla, $diafinmes, $mes, $anio, $planillatodo)
{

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

  $planilla=$planillatodo['planilla'];
  $conceptos=$planillatodo['conceptos'];


  /*
  echo "<pre>";
  var_dump($planilla);
  echo "<hr>";
  var_dump($conceptos);
  echo "</pre>";
  echo "<hr>";echo "<hr>";
  echo($conceptos[44]['cabecera']) ;
  echo "<hr>";
  echo($conceptos[66]['cabecera']) ;
  return ;
  */
  $imagen="http://extranet.hagemsa.org/image/planillas/firmawilfredo.png";
     

  $pdf = new FPDF('L','mm','A4');
  $pdf->SetMargins(8,5,1);
  $pdf->SetAutoPageBreak(false);
  //for($x=1;$x<=1;$x++)
  $generado=1;
  $registro=1;
  foreach ($planilla as $key => $value) 
  {

    unset($value['conceptosBoleta'][2][0][40]); // NO debe mostrar el concepto dominical -.. lo mostrara en la cabecera
    // $value['conceptosBoleta'][1][1]);
    
    $detalleboleta=array();
     for($xx=0;$xx<=31;$xx++)
     {
        list($key11, $val11) = each($value['conceptosBoleta'][1][1]);
        if(isset($key11))
        {
          if($key11!=29 && $key11!=30 && $key11!=20)
          {
         $detalleboleta[$xx]["col1"]=$conceptos[$key11]['cabecera'];
         $detalleboleta[$xx]["col2"]=$val11;   
           if($xx>=0 && $xx<=4)
           {
            list($key30, $val30) = each($value['conceptosBoleta'][3][0]);
            $detalleboleta[$xx]["col3"]=$conceptos[$key30]['cabecera'];   
            $detalleboleta[$xx]["col4"]=$val30;
           }
           elseif($xx>=5 && $xx<=25)
           {
            list($key20, $val20) = each($value['conceptosBoleta'][2][0]);
            $detalleboleta[$xx]["col3"]=$conceptos[$key20]['cabecera'];   
            $detalleboleta[$xx]["col4"]=$val20;
            $detalleboleta[$xx]["col5"]="";
            
           }
           elseif($xx>=26 && $xx<=27)
           {
            list($key40, $val40) = each($value['conceptosBoleta'][4][0]);
             
              $detalleboleta[$xx]["col3"]=$conceptos[$key40]['cabecera'];   
              $detalleboleta[$xx]["col4"]= "";
              $detalleboleta[$xx]["col5"]=$val40; 
           }
           elseif($xx==28)
           {
              $detalleboleta[$xx]["col3"]="SCTR Salud" ;   
              $detalleboleta[$xx]["col4"]= "" ;   
              $detalleboleta[$xx]["col5"]= $value['montosctr']; //montosegurovida
          }
          elseif($xx==29)
          {
              $detalleboleta[$xx]["col3"]="SCTR Pension";   
              $detalleboleta[$xx]["col4"]="";
              $detalleboleta[$xx]["col5"]=$value['montosctr']; 
          }
          }
           
        }
        else
        {

          

          list($key10, $val10) = each($value['conceptosBoleta'][1][0]);
          if(isset($key10))
          {
            $detalleboleta[$xx]["col1"]=$conceptos[$key10]['cabecera'];
            $detalleboleta[$xx]["col2"]=$val10;
          } 
          //////
          if($xx>=5 && $xx<=25)
           {
            list($key20, $val20) = each($value['conceptosBoleta'][2][0]);
            if (isset($key20)) {
              # code...
              $detalleboleta[$xx]["col3"]=$conceptos[$key20]['cabecera'];   
              $detalleboleta[$xx]["col4"]=$val20;
              $detalleboleta[$xx]["col5"]="";
            } else {
              $detalleboleta[$xx]["col3"]= "";   
              $detalleboleta[$xx]["col4"]= "";
              $detalleboleta[$xx]["col5"]= "";
            }
            
           }
           elseif($xx>=26 && $xx<=27)
           {
            list($key40, $val40) = each($value['conceptosBoleta'][4][0]);
            if (isset($key40)) {
              # code...
              $detalleboleta[$xx]["col3"]= $conceptos[$key40]['cabecera'];   
              $detalleboleta[$xx]["col4"]="";
              $detalleboleta[$xx]["col5"]=$val40; 
            } else {
              $detalleboleta[$xx]["col3"]= "";   
              $detalleboleta[$xx]["col4"]= "";
              $detalleboleta[$xx]["col5"]= ""; 
            }
              
           }
           elseif($xx==28)
           {
              $detalleboleta[$xx]["col3"]="SCTR Salud";   
              $detalleboleta[$xx]["col4"]="";   
              $detalleboleta[$xx]["col5"]=$value['montosctr']; //montosegurovida
          }
          elseif($xx==29)
          {
              $detalleboleta[$xx]["col3"]="SCTR Pension";   
              $detalleboleta[$xx]["col4"]="";
              $detalleboleta[$xx]["col5"]=$value['montosctr']; 
          }

        }


         
      
      
     }

  
    //  echo "<pre>";
    // var_dump($detalleboleta);
    //  echo "</pre>";
     
    
  $pdf->AddPage();
  $pdf->SetFont('Times','B',9);
  $ancho=136;
  $alto=4;
  $separacion=8;
  //Linea 1

  $pdf->Cell($ancho,$alto,'TRANSPORTES HAGEMSA S.A.C.','LTR');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell($ancho,$alto,'TRANSPORTES HAGEMSA S.A.C.','LTR');
  $pdf->Ln();
  //Linea 2
  $ancho=136;
  $alto=4;
  $pdf->Cell($ancho,$alto,'RUC 20371332210','LR');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell($ancho,$alto,'RUC 20371332210','LR');
  $pdf->Ln();
  //Linea 3 //
  $ancho=136;
  $alto=3;
  $pdf->SetFont('');
  $pdf->Cell($ancho,$alto,'Av. Peru Mz. C-32 Lte. 3 Semi-Rural Pachacutec - Cerro Colorado','LR');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell($ancho,$alto,'Av. Peru Mz. C-32 Lte. 3 Semi-Rural Pachacutec - Cerro Colorado','LR');

  $pdf->Ln();

  //Linea 4 //
  $ancho=136;
  $alto=4;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell($ancho,$alto,'BOLETA DE PAGO - REMUNERACIONES','LR',0,'C');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell($ancho,$alto,'BOLETA DE PAGO - REMUNERACIONES','LR',0,'C');
  $pdf->Ln();


  //Linea 5 //
  $ancho=136;
  $alto=4;
  $pdf->SetFont('Times','B',8);
  $pdf->SetFont('');
  $pdf->Cell($ancho,$alto,'MES : '. strtoupper($mes) .' '. $anio,'LR',0,'C');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell($ancho,$alto,'MES : '. strtoupper($mes) .' '. $anio,'LR',0,'C');
  $pdf->Ln();
  //Linea 6 //
  /*
  $ancho=136;
  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell($ancho,$alto,' ','LR',0,'C');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell($ancho,$alto,' ','LR',0,'C');
  $pdf->Ln();
  */
  //Linea 7 //

  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell(30,$alto,'Apellidos y Nomb.','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,utf8_decode($value['APELLIDOS Y NOMBRES']),0,0);
  $pdf->Cell(26,$alto,' ',0,0);
  $pdf->Cell(17,$alto,'','R',0);
  //$pdf->Cell(17,$alto,$value['cuenta'],'R',0);
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(30,$alto,'Apellidos y Nomb.','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,utf8_decode($value['APELLIDOS Y NOMBRES']),0,0);
  $pdf->Cell(26,$alto,' ',0,0);
  $pdf->Cell(17,$alto,'','R',0);
  //$pdf->Cell(17,$alto,$value['cuenta'],'R',0);
  $pdf->Ln();

  //Linea 8 //

  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell(30,$alto,'DNI','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['numerodocumento'],0,0);
  $pdf->Cell(26,$alto,'Fecha Cese ',0,0);
  $pdf->Cell(17,$alto,($value['fechacese']=='00/00/0000'?'':$value['fechacese']),'R',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(30,$alto,'DNI','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['numerodocumento'],0,0);
  $pdf->Cell(26,$alto,'Fecha Cese ',0,0);
  $pdf->Cell(17,$alto,($value['fechacese']=='00/00/0000'?'':$value['fechacese']),'R',0,'R');
  $pdf->Ln();

  //Linea 9

  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell(30,$alto,'Cargo','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,substr(utf8_decode($value['cargo']),0,28),0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Labor'),0,0);
  $pdf->Cell(17,$alto,$value['diaslaborados'],'R',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(30,$alto,'Cargo','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,substr(utf8_decode($value['cargo']),0,28),0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Labor'),0,0);
  $pdf->Cell(17,$alto,$value['diaslaborados'],'R',0,'R');
  $pdf->Ln();

  //Linea 10

  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell(30,$alto,'Fecha Ingreso','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['fechaingreso'],0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Descanso'),0,0);
  $pdf->Cell(17,$alto,$value['diasdcso'],'R',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(30,$alto,'Fecha Ingreso','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['fechaingreso'],0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Descanso'),0,0);
  $pdf->Cell(17,$alto,$value['diasdcso'],'R',0,'R');
  $pdf->Ln();

  //Linea 11

  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell(30,$alto,'Autogenerado','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['autogeneradoessalud'],0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Vacaciones'),0,0);
  $pdf->Cell(17,$alto,$value['diasvacaciones'],'R',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(30,$alto,'Autogenerado','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['autogeneradoessalud'],0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Vacaciones'),0,0);
  $pdf->Cell(17,$alto,$value['diasvacaciones'],'R',0,'R');
  $pdf->Ln();


  //Linea 12
  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell(30,$alto,'Sist. Pensiones','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['regpens'],0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Suspension'),0,0);
  $pdf->Cell(17,$alto,$value['diassuspension'],'R',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(30,$alto,'Sist. Pensiones','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['regpens'],0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Suspension'),0,0);
  $pdf->Cell(17,$alto,$value['diassuspension'],'R',0,'R');
  $pdf->Ln();


  //Linea 13
  $ancho=100;
  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell(30,$alto,utf8_decode('N° CUSPP'),'L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,utf8_decode($value['cuspp']),0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Desc Med'),0,0);
  $pdf->Cell(17,$alto,$value['diasdescmedico'],'R',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(30,$alto,utf8_decode('N° CUSPP'),'L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,utf8_decode($value['cuspp']),0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Desc Med'),0,0);
  $pdf->Cell(17,$alto,$value['diasdescmedico'],'R',0,'R');
  $pdf->Ln();

  //Linea 14
  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell(30,$alto,'Remuneracion Basica','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,'S./.'.$value['remuneracionbasica'],0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Falt Injust'),0,0);
  $pdf->Cell(17,$alto,$value['diasfaltainjustif'],'R',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(30,$alto,'Remuneracion Basica','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,'S./.'.$value['remuneracionbasica'],0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Falt Injust'),0,0);
  $pdf->Cell(17,$alto,$value['diasfaltainjustif'],'R',0,'R');
  $pdf->Ln();

  //Linea 15
  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell(30,$alto,utf8_decode('Días Lic x pater'),'L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['diaslicenxpatern'],0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Compensat.'),0,0);
  $pdf->Cell(17,$alto,$value['diascompensados'],'R',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(30,$alto,utf8_decode('Días Lic x pater'),'L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['diaslicenxpatern'],0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Compensat.'),0,0);
  $pdf->Cell(17,$alto,$value['diascompensados'],'R',0,'R');
  $pdf->Ln();

  //Linea 16
  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell(30,$alto,utf8_decode('Días Subsidio'),'L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['diassubsidio'],0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Feriado'),0,0);
  $pdf->Cell(17,$alto,$value['diasferiado'],'R',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(30,$alto,utf8_decode('Días Subsidio'),'L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['diassubsidio'],0,0);
  $pdf->Cell(26,$alto,utf8_decode('Días Feriado'),0,0);
  $pdf->Cell(17,$alto,$value['diasferiado'],'R',0,'R');
  $pdf->Ln();

  //Linea 17
  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell(30,$alto,'Tardanzas (Min)','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['tardanza'],0,0);
  $pdf->Cell(26,$alto,'Licencia s/goce',0,0);
  $pdf->Cell(17,$alto,$value['licenciasgoce'],'R',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(30,$alto,'Tardanzas (Min)','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['tardanza'],0,0);
  $pdf->Cell(26,$alto,'Licencia s/goce',0,0);
  $pdf->Cell(17,$alto,$value['licenciasgoce'],'R',0,'R');
  $pdf->Ln();

  //Linea 17
  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell(30,$alto,'Permiso S/Goce (Min)','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['minutospermisosgoce'],0,0);
  $pdf->Cell(26,$alto,'Licencia c/goce',0,0);
  $pdf->Cell(17,$alto,$value['licenciacgoce'],'R',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(30,$alto,'Permiso S/Goce (Min)','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,$value['minutospermisosgoce'],0,0);
  $pdf->Cell(26,$alto,'Licencia c/goce',0,0);
  $pdf->Cell(17,$alto,$value['licenciacgoce'],'R',0,'R');
  $pdf->Ln();

  //Nueva Linea
  $alto=3;
  $pdf->SetFont('Times','B',9);
  $pdf->SetFont('');
  $pdf->Cell(30,$alto,'Descuento Dominical','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,'S./.' . $value['dominical'],0,0);
  $pdf->Cell(26,$alto,' ',0,0);
  $pdf->Cell(17,$alto,'','R',0);
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(30,$alto,'Descuento Dominical','L',0);
  $pdf->Cell(5,$alto,':',0,0,'C');
  $pdf->Cell(58,$alto,'S./.' . $value['dominical'],0,0);
  $pdf->Cell(26,$alto,' ',0,0);
  $pdf->Cell(17,$alto,'','R',0);
  $pdf->Ln();
  /////////////////////////////////////////


  //Linea 18

  $alto=3;
  $pdf->SetFont('Times','B',8);
  $pdf->Cell(116,$alto,'TRABAJADOR','1',0,'C');
  $pdf->Cell(20,$alto,'APORTES','TR',0,'C');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(116,$alto,'TRABAJADOR','1',0,'C');
  $pdf->Cell(20,$alto,'APORTES','TR',0,'C');
  $pdf->Ln();

  //Linea 19
  $alto=4;
  $pdf->Cell(58,$alto,'INGRESOS','LBR',0,'C');
  $pdf->Cell(58,$alto,'DESCUENTOS','BR',0,'C');
  $pdf->Cell(20,$alto,'EMPLEADOR','BR',0,'C');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(58,$alto,'INGRESOS','LBR',0,'C');
  $pdf->Cell(58,$alto,'DESCUENTOS','BR',0,'C');
  $pdf->Cell(20,$alto,'EMPLEADOR','BR',0,'C');
  $pdf->Ln();

  ////////////////*/////////////////////////
  /*
  */

  $alto=3;
   for($y=0;$y<=30;$y++){
   //foreach ($value['conceptosBoleta'] as $key1 => $value1) {
      
      $pdf->SetFont('Times','B',8);
      $pdf->SetFont('');
      $pdf->Cell(41,$alto,substr(mb_convert_case($detalleboleta[$y]['col1'], MB_CASE_TITLE, "utf8"),0,30),'LR',0,'L');
      $pdf->Cell(17,$alto,isset($detalleboleta[$y]['col2']) ? $detalleboleta[$y]['col2'] : '','R',0,'R');
      $pdf->Cell(41,$alto,substr(mb_convert_case(isset($detalleboleta[$y]['col3']) ? $detalleboleta[$y]['col3'] : '', MB_CASE_TITLE, "utf8"),0,30),'R',0,'L');
      $pdf->Cell(17,$alto,isset($detalleboleta[$y]['col4']) ? $detalleboleta[$y]['col4'] : '','R',0,'R');
      $pdf->Cell(20,$alto,isset($detalleboleta[$y]['col5']) ? $detalleboleta[$y]['col5'] : '','R',0,'R');
      $pdf->Cell($separacion,$alto,'');
      $pdf->Cell(41,$alto,substr(mb_convert_case($detalleboleta[$y]['col1'], MB_CASE_TITLE, "utf8"),0,30),'LR',0,'L');
      $pdf->Cell(17,$alto,isset($detalleboleta[$y]['col2']) ? $detalleboleta[$y]['col2'] : '','R',0,'R');
      $pdf->Cell(41,$alto,substr(mb_convert_case(isset($detalleboleta[$y]['col3']) ? $detalleboleta[$y]['col3'] : '', MB_CASE_TITLE, "utf8"),0,30),'R',0,'L');
      $pdf->Cell(17,$alto,isset($detalleboleta[$y]['col4']) ? $detalleboleta[$y]['col4'] : '','R',0,'R');
      $pdf->Cell(20,$alto,isset($detalleboleta[$y]['col5']) ? $detalleboleta[$y]['col5'] : '','R',0,'R');
      $pdf->Ln();

    }
    //
   
    //Linea 21
  $alto=3;
  $pdf->SetFont('Times','B',8);
  $pdf->Cell(41,$alto,'TOTALES','1',0,'R');
  $pdf->Cell(17,$alto, $value['totalingresosafmasnaf'],'1',0,'R');
  $pdf->Cell(41,$alto,'','1',0,'L');
  $pdf->Cell(17,$alto,$value['totaldescuentos'] + $value['totalretencion'] ,'1',0,'R');
  $pdf->Cell(20,$alto,$value['totalaportes']+2*$value['montosctr'],'1',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(41,$alto,'TOTALES','1',0,'R');
  $pdf->Cell(17,$alto, $value['totalingresosafmasnaf'],'1',0,'R');
  $pdf->Cell(41,$alto,'','1',0,'L');
  $pdf->Cell(17,$alto,$value['totaldescuentos'] + $value['totalretencion'] ,'1',0,'R');
  $pdf->Cell(20,$alto,$value['totalaportes']+2*$value['montosctr'],'1',0,'R');
  $pdf->Ln();


   //Linea 
  $alto=3;
  $pdf->SetFont('Times','B',8);
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Ln();

   //Linea 
  $alto=4;
  $pdf->SetFont('Times','B',9);
  $pdf->Cell(29,$alto,'','L',0,'R');
  $pdf->Cell(29,$alto,'NETO A PAGAR','0',0,'R');
  $pdf->Cell(29,$alto,'S./.','0',0,'R');
  $pdf->Cell(29,$alto,$value['netopagar'],'1',0,'R');
  $pdf->Cell(20,$alto,'','R',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(29,$alto,'','L',0,'R');
  $pdf->Cell(29,$alto,'NETO A PAGAR','0',0,'R');
  $pdf->Cell(29,$alto,'S./.','0',0,'R');
  $pdf->Cell(29,$alto,$value['netopagar'],'1',0,'R');
  $pdf->Cell(20,$alto,'','R',0,'R');
  $pdf->Ln();
  //Linea  BLANCO
  $alto=3;
  $pdf->SetFont('Times','B',8);
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Ln();

  $alto=3;
  $pdf->SetFont('Times','B',8);
  $pdf->SetFont('');
  $pdf->Cell(136,$alto,''.$diafinmes.' de '.$mes.' '.$anio,'LR',0,'L');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(136,$alto,''.$diafinmes.' de '.$mes.' '.$anio,'LR',0,'L');
  $pdf->Ln();

  //Linea  BLANCO
  $alto=3;
  $pdf->SetFont('Times','B',8);
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Ln();

  //Linea  BLANCO
  $alto=3;
  $pdf->SetFont('Times','B',8);
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Ln();

  //Linea  BLANCO
  $alto=3;
  $pdf->SetFont('Times','B',8);
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Ln();
  $pdf->Image($imagen,40,170,40);
  $pdf->Line(100,180,130,180);

  //Linea  BLANCO
  $alto=2;
  $pdf->SetFont('Times','B',8);
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Ln();
  $pdf->Image($imagen,40,170,40);
  $pdf->Line(100,180,130,180);
  //Linea  BLANCO
 /* $alto=3;
  $pdf->SetFont('Times','B',8);
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Ln();
  $pdf->Image($imagen,40,170,40);
  $pdf->Line(100,180,130,180);
  */
  //Linea  BLANCO
  $alto=2;
  $pdf->SetFont('Times','B',8);
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(136,$alto,'','LR',0,'R');
  $pdf->Ln();



  //Imagen
  $pdf->Image($imagen,40,170,40);
  $pdf->Image($imagen,180,170,40);
  $pdf->Line(100,180,140,180);
  $pdf->Line(240,180,280,180);
  $pdf->Text(109,184,"TRABAJADOR");
  $pdf->Text(249,184,"TRABAJADOR");

  //Linea Blanco
  $alto=2;
  $pdf->SetFont('Times','B',8);
  $pdf->Cell(136,$alto,$pdf->PageNo(),'LBR',0,'R');
  $pdf->Cell($separacion,$alto,'');
  $pdf->Cell(136,$alto,$pdf->PageNo(),'LBR',0,'R');
  $pdf->Ln();


  if ($registro % 90 == 0) {
    // echo "entro";
    $ruta= BASE_DIR . "Planilla/Boletas/".$anio."/".$mes."/";
    if (!file_exists($ruta)) {
        // echo $ruta;
        mkdir($ruta, 0777, true);
    }
    $archivo= $anio.$mes."_".$cuenta."_".$generado.".pdf";
    $pdf->Output('F', $ruta.$archivo); 
    //$pdf->Output('I',true); 

    $pdf = new FPDF('L','mm','A4');
    $pdf->SetMargins(8,5,1);
    $pdf->SetAutoPageBreak(false);
    $generado++;
  }

    $registro++;

  }

  $ruta= BASE_DIR . "Planilla/Boletas/".$anio."/".$mes."/";
  if (!file_exists($ruta)) {
      // echo $ruta;
      mkdir($ruta, 0777, true);
  }
   $archivo= $anio.$mes."_".$cuenta."_".$generado.".pdf";
  $pdf->Output('F', $ruta.$archivo);
  //$pdf->Image($imagen,20,20,-300);
  //$pdf->Image($imagen,50,50,-300);
  //}

  // $ruta="/home/hagembdm/public_html/extranet/Planilla/Boletas/";
  // $archivo= $idplanilla.".pdf";
  // $pdf->Output('F', $ruta.$archivo); 
  // //$pdf->Output('I',true); 

  }
}