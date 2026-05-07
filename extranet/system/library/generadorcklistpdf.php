<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

//require_once __DIR__ .'/fpdf181/fpdf.php';
//require_once __DIR__ .'/fpdf181/fpdf.php';
require_once __DIR__ .'/fpdfhagemsa/pdfhagemsa.php';
//require_once __DIR__ . '/PHPExcel/IOFactory.php';
//require_once __DIR__ .'/PHPExcel.php';



class GeneradorckListpdf {

public function generapdf($entrega)
{

/* echo "<pre>";
var_dump($entrega);
echo "</pre>"; */

$imagen= BASE_DIR . "image/manifiestos/Manifiesto_Logo.png";
$imagencombustible=array();
for($x=0;$x<=100;$x=$x+5)
  {
 $imagencombustible[$x]=BASE_DIR."image/cklist/combustible".$x.".png";


  }
     

   $tipoletra = 'arial';
    // $tamañoletra = 10;

    $imagen= BASE_DIR . "image/manifiestos/Manifiesto_Logo.png";
       

    //$pdf = new FPDF('P','mm','Legal');
    $pdf = new PDF('P','mm','A4');
    $pdf->SetMargins(5,5,8);
    $pdf->SetAutoPageBreak(false);

    $pdf->AddPage();
    
    $ancho=65;
    $alto=12;

    $dhorizontal=5;
    $dvertical=5;

    $margenx=0; 
    $margeny=0;

    $pdf->Image($imagen,$dhorizontal+7,null,25,null);

    $pdf->SetXY($dhorizontal,$dvertical);

    $pdf->SetFont($tipoletra,'B',7);
    
    $pdf->Cell(40,$alto,'','1',0,'C');
    
    $pdf->SetXY($dhorizontal + 40,$dvertical);

    $pdf->Cell(120,$alto,utf8_decode('LISTA DE VERIFICACION-PRE USO DE UNIDAD'),'1',0,'C');

    $pdf->SetXY($dhorizontal + 89,$dvertical + 4 );
    $pdf->SetFont('Arial','B',9);

   
    $pdf->Cell(120,$alto,utf8_decode('Nº ').str_repeat("0",7-strlen($entrega['cabecera']['idcklist'])).$entrega['cabecera']['idcklist'],0,0);

    $pdf->SetFont($tipoletra,'B',6);
    $pdf->SetXY($dhorizontal +160,$dvertical);
    $pdf->Cell(40,4,' FF-FL-001  ','1',0,'C');  
    $pdf->SetXY($dhorizontal +160,$dvertical+4);
    $pdf->Cell(40,4,utf8_decode('Versión 06'),'1',0,'C');
    $pdf->SetXY($dhorizontal + 160,$dvertical + 8);
    $pdf->Cell(40,4,utf8_decode('Página 1 de 1'),'1',0,'C');
     
    $pdf->SetXY($dhorizontal,$dvertical + 12);
    $pdf->Cell(200,10,'','1',0,'C');
    

    $margenx=10; 
    $margeny=11;

    $pdf->SetXY($dhorizontal + 2 ,$dvertical + $margeny);
    $pdf->Cell(200,8,utf8_decode('Fecha: ').date_format(date_create($entrega['cabecera']['fechacklist']),"d-m-Y"),0,0);

    $pdf->SetXY($dhorizontal +2,$dvertical + $margeny+4);
    $pdf->Cell(200,8,utf8_decode('Placas: ').$entrega['cabecera']['placa'],0,0);

    $pdf->SetXY($dhorizontal +30,$dvertical + $margeny );
    $pdf->Cell(200,8,utf8_decode('Conductor: ').$entrega['cabecera']['operador'],0,0);

    $pdf->SetXY($dhorizontal + 30,$dvertical + $margeny+4);
    $pdf->Cell(200,8,utf8_decode('Tipo: ').$entrega['cabecera']['descripcioncarroceria'],0,0);

    $pdf->SetXY($dhorizontal + 90,$dvertical + $margeny);
    $pdf->Cell(200,8,utf8_decode('Licencia/DNI: ').$entrega['cabecera']['numerodocumento'],0,0);

    $pdf->SetXY($dhorizontal + 90,$dvertical + $margeny+4);
    $pdf->Cell(200,8,utf8_decode('Manifiesto: ').$entrega['cabecera']['manifiesto'],0,0);

    $pdf->SetXY($dhorizontal + 140,$dvertical + $margeny);
    $pdf->Cell(200,8,utf8_decode('Destino Carga: ').$entrega['cabecera']['destino'],0,0);

   

    $pdf->SetXY($dhorizontal + 140,$dvertical + $margeny+4);
    $pdf->Cell(200,8,utf8_decode('Kilometraje: ').$entrega['cabecera']['kilometraje'],0,0);

    $pdf->SetXY($dhorizontal + 170,$dvertical + $margeny+4);
    $pdf->Cell(200,8,utf8_decode('Tipo: ').$entrega['cabecera']['nombretipocklist'],0,0);


    //INICIO DE ELEMENTOS
    $margenx=0; 
    $margeny=20;
    $alto=3;
   
    $desplazamientovertical=3;
    $desplazamientoverticalizq=2.5;
    $desplazamientoverticalder=2.5;
    $pdf->SetFont('Helvetica');
    $pdf->SetFontSize(5);

       
    $cont=0;
   

   
    $posicioninicialgrupo=0;
    $posicioninicialgrupoizq=0;
    $posicioninicialgrupoder=0;

   
    $cabeceraizquierda=0;
    $cabeceraderecha=0;
    $contglobal=0;
    /* IMPRESION DE UNIDAD TIPO 1,2,5 */
  
      $margenx=38.5; 
      $margeny=23;
      $alto=2.5;
      $anchocelda=6;
      $anchoceldaobs=36;

      $pdf->SetXY($dhorizontal + $margenx,$dvertical + $margeny);
      $pdf->Cell( $anchocelda,$alto,'C','1',0,'C');

      $pdf->SetXY($dhorizontal + $margenx + 6,$dvertical + $margeny);
      $pdf->Cell( $anchocelda,$alto,'NC','1',0,'C');

      $pdf->SetXY($dhorizontal + $margenx + 12,$dvertical + $margeny);
      $pdf->Cell( $anchocelda,$alto,'NA','1',0,'C');

      $pdf->SetXY($dhorizontal + $margenx + 18,$dvertical + $margeny);
      $pdf->Cell( $anchoceldaobs,$alto,'OBS.','1',0,'C');


      $posicioninicialgrupoizq=0;
      foreach ($entrega['elemento'][1]['grupo'] as $lado => $value) {
            $margenx=0; 
            $margeny=23;
            $anchocelda=6;
            $alto=2.5;
            $pdf->SetXY($dhorizontal + $margenx , $dvertical + $margeny + $alto+$posicioninicialgrupoizq);
            $pdf->Cell($alto,$alto*count($value['detalle']),'','1',0,'L');
            $pdf->RotatedText($dhorizontal + $margenx +  2,0.5*$alto*count($value['detalle'])+35 + $posicioninicialgrupoizq  ,$value['nombregrupo'], 90);
            $posicioninicialgrupoizq+=$alto*count($value['detalle']);


             foreach ($value['detalle'] as $key1 => $value1) {
               
                //  $contglobal++;
                        $tipocantidad=$value1['tipocantidad'];
                        $pdf->SetXY($dhorizontal + $margenx + 2.5 ,$dvertical + $margeny+$desplazamientoverticalizq);
                        
                        if($tipocantidad>0)
                        {
                          $tipocantidad="(".$value1['cantidad'].")";
                        }
                        else{$tipocantidad='';}

                        $pdf->Cell(36,$alto,utf8_decode($value1['ckcaracteristicanombre']).$tipocantidad,'1',0,'L');

                          for($x=1;$x<=3;$x++)
                          {
                              $valorx='';
                             if($value1['estado']==$x)
                            {
                              $valorx="X";
                            }
                            $pdf->SetXY($dhorizontal + $margenx +32.5 +(6*$x) ,$dvertical + $margeny+$desplazamientoverticalizq);
                            $pdf->Cell(6,$alto,$valorx,'1',0,'C');

                           
                          }

                         $pdf->SetXY($dhorizontal + $margenx +56.5  ,$dvertical + $margeny+$desplazamientoverticalizq);
                         $pdf->Cell(36,$alto,utf8_decode($value1['observaciones']),'1',0,'C');

                        $desplazamientoverticalizq+=$alto;
                      
              } 



       }
         //lado derecho 
          $margenx=40+94.5; 
          $margeny=23;
          $alto=2.5;
          $anchocelda=6;
          $anchoceldaobs=40.5;

          $pdf->SetXY($dhorizontal + $margenx,$dvertical + $margeny);
          $pdf->Cell( $anchocelda,$alto,'C','1',0,'C');

          $pdf->SetXY($dhorizontal + $margenx + 6,$dvertical + $margeny);
          $pdf->Cell( $anchocelda,$alto,'NC','1',0,'C');

          $pdf->SetXY($dhorizontal + $margenx + 12,$dvertical + $margeny);
          $pdf->Cell( $anchocelda,$alto,'NA','1',0,'C');

          $pdf->SetXY($dhorizontal + $margenx + 18,$dvertical + $margeny);
          $pdf->Cell( $anchoceldaobs,$alto,'OBS.','1',0,'C');

       

          $posicioninicialgrupoder=0;
          foreach ($entrega['elemento'][2]['grupo'] as $lado => $value) {
              $margenx=95; 
              $margeny=23;
              $anchocelda=6;
              $alto=2.5;
              $pdf->SetXY($dhorizontal + $margenx+1 , $dvertical + $margeny + $alto+$posicioninicialgrupoder);
              $pdf->Cell($alto,$alto*count($value['detalle']),'','1',0,'L');
              $pdf->RotatedText($dhorizontal + $margenx +  3,$alto*count($value['detalle']) + 25 + $posicioninicialgrupoder  ,$value['nombregrupo'], 90);
              $posicioninicialgrupoder+=$alto*count($value['detalle']);

            foreach ($value['detalle'] as $key1 => $value1) {
               
                //  $contglobal++;
                         $tipocantidad=$value1['tipocantidad'];
                        $pdf->SetXY($dhorizontal + $margenx + 3.5 ,$dvertical + $margeny+$desplazamientoverticalder);
                        

                        if($tipocantidad>0)
                        {
                          $tipocantidad="(".$value1['cantidad'].")";
                        }
                        else{$tipocantidad='';}

                        $pdf->Cell(36,$alto,utf8_decode($value1['ckcaracteristicanombre']).$tipocantidad,'1',0,'L');
                  
                          for($x=1;$x<=3;$x++)
                          {
                            $valorx='';

                            if($value1['estado']==$x)
                            {  $valorx="X";
                            } 
                              $pdf->SetXY($dhorizontal + $margenx +33.5 +(6*$x) ,$dvertical + $margeny+$desplazamientoverticalder);
                              $pdf->Cell(6,$alto,$valorx,'1',0,'C');

                            
                            
                          }

                         $pdf->SetXY($dhorizontal + $margenx +57.5  ,$dvertical + $margeny+$desplazamientoverticalder);
                         $pdf->Cell(40.5,$alto,utf8_decode($value1['observaciones']),'1',0,'L');
                         
                        $desplazamientoverticalder+=$alto;
                      
           } 
             

      }

       foreach ($entrega['elemento'][3]['grupo'] as $lado => $value) {
              $margenx=95; 
              $margeny=23;
              $anchocelda=6;
              $alto=2.5;
              $pdf->SetXY($dhorizontal + $margenx+1 , $dvertical + $margeny + $alto+$posicioninicialgrupoder);
              $pdf->Cell($alto,$alto*count($value['detalle']),'','1',0,'L');
              $pdf->RotatedText($dhorizontal + $margenx +  3,$alto*count($value['detalle']) + 25 + $posicioninicialgrupoder  ,$value['nombregrupo'], 90);
              $posicioninicialgrupoder+=$alto*count($value['detalle']);

            foreach ($value['detalle'] as $key1 => $value1) {
               
                //  $contglobal++;
                         $tipocantidad=$value1['tipocantidad'];
                        $pdf->SetXY($dhorizontal + $margenx + 3.5 ,$dvertical + $margeny+$desplazamientoverticalder);
                      

                        if($tipocantidad>0)
                        {
                          $tipocantidad="(".$value1['cantidad'].")";
                        }
                        else{$tipocantidad='';}

                        $pdf->Cell(36,$alto,utf8_decode($value1['ckcaracteristicanombre']).$tipocantidad,'1',0,'L');
                        
                  
                          for($x=1;$x<=3;$x++)
                          {
                            $valorx='';

                            if($value1['estado']==$x)
                            {  $valorx="X";
                            } 
                              $pdf->SetXY($dhorizontal + $margenx +33.5 +(6*$x) ,$dvertical + $margeny+$desplazamientoverticalder);
                              $pdf->Cell(6,$alto,$valorx,'1',0,'C');

                            
                            
                          }

                         $pdf->SetXY($dhorizontal + $margenx +57.5  ,$dvertical + $margeny+$desplazamientoverticalder);
                         $pdf->Cell(40.5,$alto,utf8_decode($value1['observaciones']),'1',0,'L');
                         
                        $desplazamientoverticalder+=$alto;
                      
           } 
             

      }

      //
      //lado derecho 
          $margenx=40+94.5; 
          $margeny=23  ;
          $alto=2.5;
          $anchocelda=6;
          $anchoceldaobs=40.5;

          $pdf->SetXY($dhorizontal + $margenx ,$dvertical + $margeny + 125);
          $pdf->Cell( $anchocelda,$alto,'OK','1',0,'C');

          $pdf->SetXY($dhorizontal + $margenx + 6,$dvertical + $margeny + 125);
          $pdf->Cell( $anchocelda,$alto,'NO','1',0,'C');

          $pdf->SetXY($dhorizontal + $margenx + 12,$dvertical + $margeny + 125);
          $pdf->Cell( $anchocelda,$alto,'NA','1',0,'C');

          $pdf->SetXY($dhorizontal + $margenx + 18,$dvertical + $margeny+ 125);
          $pdf->Cell( $anchoceldaobs,$alto,'OBS.','1',0,'C');


           foreach ($entrega['elemento'][4]['grupo'] as $lado => $value) {
              $margenx=95; 
              $margeny=28;
              $anchocelda=6;
              $alto=2.5;
              $pdf->SetXY($dhorizontal + $margenx+1 , $dvertical + $margeny + $alto+$posicioninicialgrupoder);
              $pdf->Cell($alto,$alto*count($value['detalle']),'','1',0,'L');
              $pdf->RotatedText($dhorizontal + $margenx +  3,$alto*count($value['detalle']) + 33 + $posicioninicialgrupoder  ,$value['nombregrupo'], 90);
              $posicioninicialgrupoder+=$alto*count($value['detalle']);

            foreach ($value['detalle'] as $key1 => $value1) {
               
                //  $contglobal++;
                         $tipocantidad=$value1['tipocantidad'];
                        $pdf->SetXY($dhorizontal + $margenx + 3.5 ,$dvertical + $margeny+$desplazamientoverticalder);

                        if($tipocantidad>0)
                        {
                          $tipocantidad="(".$value1['cantidad'].")";
                        }
                        else{$tipocantidad='';}

                        $pdf->Cell(36,$alto,utf8_decode($value1['ckcaracteristicanombre']).$tipocantidad,'1',0,'L');

                  
                          for($x=1;$x<=3;$x++)
                          {
                            $valorx='';

                            if($value1['estado']==$x)
                            {  $valorx="X";
                            } 
                            $pdf->SetXY($dhorizontal + $margenx +33.5 +(6*$x) ,$dvertical + $margeny+$desplazamientoverticalder);
                            $pdf->Cell(6,$alto,$valorx,'1',0,'C');

                            
                            
                          }

                         $pdf->SetXY($dhorizontal + $margenx +57.5  ,$dvertical + $margeny+$desplazamientoverticalder);
                         $pdf->Cell(40.5,$alto,utf8_decode($value1['observaciones']),'1',0,'L');
                         
                        $desplazamientoverticalder+=$alto;
                      
           } 
             

      }

      $pdf->SetFont('Helvetica','B',6);
     $pdf->SetXY($dhorizontal + 100,$dvertical + $margeny + $desplazamientoverticalder );
     $pdf->Cell(200,8,utf8_decode('Color Inspeccion'),0,0);
      $pdf->SetFont('Helvetica','',6);
      $pdf->SetXY($dhorizontal + 99,$dvertical + $margeny + $desplazamientoverticalder+6);
    
    switch ($entrega['cabecera']['colorinspeccion']) {
    case "VERDE":
         $pdf->SetDrawColor(0,255,0);
        break;
    case "AMARILLO":
         $pdf->SetDrawColor(255,255,0);
        break;
    case "ROJO":
         $pdf->SetDrawColor(255,0,0);
        break;
    case "AZUL":
         $pdf->SetDrawColor(0,0,255);
        break;
    case "BLANCO":
         $pdf->SetDrawColor(255,255,255);
        break;
    case "NEGRO":
         $pdf->SetDrawColor(0,0,0);
        break;

     }


    
     $pdf->Cell(20,8,$entrega['cabecera']['colorinspeccion'],'1',0,'C');

    $pdf->SetDrawColor(0,0,0);
    $pdf->SetFont('Helvetica','B',6);

    $pdf->SetXY($dhorizontal + 100 + 22 ,$dvertical + $margeny + $desplazamientoverticalder-6);
    $pdf->Cell(36,20,utf8_decode('Unidad Limpia: '.$entrega['cabecera']['unidadlimpia']),0,0);

    $pdf->SetXY($dhorizontal + 100 + 52.5 ,$dvertical + $margeny + $desplazamientoverticalder+2);
    $pdf->Cell(40.5,20,'','1',0,'C');

    $pdf->SetXY($dhorizontal + 100 + 62 ,$dvertical + $margeny + $desplazamientoverticalder-6);
    $pdf->Cell(36,20,utf8_decode('Nivel Combustible'),0,0);



    if(isset($imagencombustible[$entrega['cabecera']['nivelcombustible']]))
    {
     
      $pdf->Image($imagencombustible[$entrega['cabecera']['nivelcombustible']],165,179,25,null);
    }

    $pdf->SetXY(175 ,179);
    $pdf->Cell(36,20,$entrega['cabecera']['nivelcombustible'],0,0);

  

    $pdf->SetFont('Helvetica','B',6);
    $pdf->SetXY($dhorizontal + 100,$dvertical + $margeny + $desplazamientoverticalder+20);
    $pdf->Cell(200,8,utf8_decode('Observaciones'),0,0);
    $pdf->SetFont('Helvetica','',8);

    $pdf->SetXY($dhorizontal + 100, $dvertical + $margeny + $desplazamientoverticalder + 26);
    $pdf->MultiCell(0, 3,utf8_decode($entrega['cabecera']['observaciongeneral']),0,'L',0);  
    /*if(strlen($entrega['cabecera']['observaciongeneral'])>80)
    {
          for($tmpcont=0;$tmpcont<=strlen($entrega['cabecera']['observaciongeneral']);$tmpcont+=80)
          { $desplazamientoverticalder+=3;
            $pdf->SetXY($dhorizontal + 100,$dvertical + $margeny + $desplazamientoverticalder+20);
            $pdf->Cell(200,8,substr(utf8_decode($entrega['cabecera']['observaciongeneral']),$tmpcont,80),0,0);
           
          }

    }
    else
    {
      $desplazamientoverticalder+=3;
      $pdf->SetXY($dhorizontal + 100,$dvertical + $margeny + $desplazamientoverticalder+20);
      $pdf->Cell(200,8,utf8_decode($entrega['cabecera']['observaciongeneral']),0,0);  
    }*/

    /************************************************EPP*********************************/
    //EPP

    
     $epp=array(
      'casco' => 'Casco',
      'guantes' => 'Guantes de Cuero',
      'lentes' => 'Lentes de Seguridad',
      'calzado' => 'Calzado de Seguridad',
      'chaleco' => 'Chaleco'

     );
       foreach ($entrega['elemento'][5]['grupo'] as $lado => $value) {
        // $epp[$key2]="xxx";
          foreach ($value['detalle'] as $key1 => $value1) {

             foreach ($epp as $key2 => $value2) {
               if($value2==$value1['ckcaracteristicanombre'])
               {
                if($value1['estado']==1) $epp[$key2]="OK";
                if($value1['estado']==2) $epp[$key2]="NO";
                if($value1['estado']==3) $epp[$key2]="NA";
                if($value1['estado']=='') $epp[$key2]="";
                //$epp[$key2]="xxx";
                
               }
             }
          }

       }
     
      $pdf->SetFont('Helvetica','',6.5);

      $pdf->RotatedText(202,150,'EPP:', 90);
      $pdf->SetXY(198 ,143.5);
      $pdf->Cell(7,7,'','1',0,'C');


      $pdf->RotatedText(202,142,'Casco', 90);
      $pdf->SetXY(198 ,133);
      $pdf->Cell(7,10.5,'','1',0,'C');


      $pdf->SetXY(198 ,128);
      $pdf->Cell(7,5,'','1',0,'C');
      $pdf->RotatedText(202,132,$epp['casco'], 90);

      $pdf->SetFont('Helvetica','',6);
      $pdf->RotatedText(202,126,'Guantes de Cuero', 90);
      $pdf->SetXY(198,108);
      $pdf->Cell(7,20,'','1',0,'C');


      $pdf->SetXY(198 ,103);
      $pdf->Cell(7,5,'','1',0,'C');
      $pdf->RotatedText(202,107,$epp['guantes'], 90);


      $pdf->RotatedText(202,101,'Lentes de Seguridad', 90);
      $pdf->SetXY(198,80.5);
      $pdf->Cell(7,22.5,'','1',0,'C');

      $pdf->SetXY(198 ,75.5);
      $pdf->Cell(7,5,'','1',0,'C');
      $pdf->RotatedText(202,80,$epp['lentes'], 90);


      $pdf->RotatedText(202,75,'Calzado de Seguridad', 90);
      $pdf->SetXY(198,53);
      $pdf->Cell(7,22.5,'','1',0,'C');

      $pdf->SetXY(198 ,48);
      $pdf->Cell(7,5,'','1',0,'C');
      $pdf->RotatedText(202,52,$epp['calzado'], 90);

      $pdf->SetFont('Helvetica','',6);
      $pdf->RotatedText(202,45,'Chaleco', 90);
      $pdf->SetXY(198,35.5);
      $pdf->Cell(7,12.5,'','1',0,'C');

      $pdf->SetFont('Helvetica','',6.5);
      $pdf->SetXY(198 ,30.5);
      $pdf->Cell(7,5,'','1',0,'C');
      $pdf->RotatedText(202,34.5,$epp['chaleco'], 90);

      $pdf->SetXY(198 ,28);
      $pdf->Cell(7,2.5,'','1',0,'C');







      //$pdf->Cell(3,3,$epp['casco'],'1',0,'C');
    

$pdf->SetFont('Helvetica','',6.5);


    /***********************  $pdf->SetXY($dhorizontal + $margenx , $dvertical + $margeny + $alto+$posicioninicialgrupoizq);
            $pdf->Cell($alto,$alto*count($value['detalle']),'','1',0,'L');
            $pdf->RotatedText($dhorizontal + $margenx +  2,0.5*$alto*count($value['detalle'])+35 + $posicioninicialgrupoizq  ,$value['nombregrupo'], 90);****************************************************/
    



$desplazamientofirmas=($desplazamientoverticalizq>=$desplazamientoverticalder)?$desplazamientoverticalizq:$desplazamientoverticalder;

if($entrega['cabecera']['idtipocklist']!=1)
{
  $pdf->SetXY($dhorizontal + 5,$dvertical  + $margeny + $desplazamientofirmas + 18);
  $pdf->Cell(50,3,$entrega['cabecera']['usuario'],'T',0,'C');

 
   
  $pdf->SetXY($dhorizontal + 150,$dvertical  + $margeny + $desplazamientofirmas + 18);
  $pdf->Cell(50,3,$entrega['cabecera']['operador'],'T',0,'C');

    $pdf->SetXY($dhorizontal + 150,$dvertical  + $margeny + $desplazamientofirmas + 21);
  $pdf->Cell(50,3,"DNI:".$entrega['cabecera']['operadordni'],'0',0,'C');

 
   
  $pdf->SetFont('Helvetica','B',6.5);
  $pdf->SetXY($dhorizontal,$dvertical + $margeny + $desplazamientofirmas + 45);
  $pdf->Cell(200,8,utf8_decode("Mediante la firma de la presente lista de verificación, se da conformidad del estado y cantidad de las herramientas, materiales y equipos asignados. El Operador es el responsable"),'1',0,'C');  
    $pdf->Ln(2); 

}
else{
  $pdf->SetXY($dhorizontal + 5,$dvertical  + $margeny + $desplazamientofirmas + 18);
  $pdf->Cell(50,3,$entrega['cabecera']['usuario'],'T',0,'C');

  $pdf->SetXY($dhorizontal + 75,$dvertical  + $margeny + $desplazamientofirmas + 18);
  $pdf->Cell(50,3,'Firma Seguridad','T',0,'C');
   
  $pdf->SetXY($dhorizontal + 150,$dvertical  + $margeny + $desplazamientofirmas + 18);
  $pdf->Cell(50,3,$entrega['cabecera']['operador'],'T',0,'C');

    $pdf->SetXY($dhorizontal + 150,$dvertical  + $margeny + $desplazamientofirmas + 21);
  $pdf->Cell(50,3,"DNI:".$entrega['cabecera']['operadordni'],'0',0,'C');

  $pdf->SetXY($dhorizontal + 35,$dvertical  + $margeny + $desplazamientofirmas + 32);
  $pdf->Cell(50,3,'Firma Operaciones','T',0,'C');
   
  $pdf->SetFont('Helvetica','B',6.5);
  $pdf->SetXY($dhorizontal,$dvertical + $margeny + $desplazamientofirmas + 45);
  $pdf->Cell(200,8,utf8_decode("Mediante la firma de la presente lista de verificación, se da conformidad del estado y cantidad de las herramientas, materiales y equipos asignados. El Operador es el responsable"),'1',0,'C');  
    $pdf->Ln(2); 

}
   $pdf->Output('I','Entrega' . $entrega['cabecera']['idcklist'] . '.pdf');
  }
}