<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

require_once __DIR__ .'/fpdf181/fpdf.php';

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
//require_once __DIR__ .'/PHPExcel.php';



class GeneradorManifiestosPdf extends FPDF {

    private $tipomanifiesto='';

    public function Cabecera($pdf, $manifiesto)
    {
        # code...
        $tipoletra = 'arial';
        $imagen= BASE_DIR . "image/manifiestos/Manifiesto_Logo.png";

        $ancho=65;
        $alto=3.5;

        $pdf->Image($imagen,null,null,40,20);
        $pdf->SetXY(55,5);
        $pdf->SetFont($tipoletra,'B',8);
        $pdf->Cell($ancho,$alto,'TRANSPORTES HAGEMSA S.A.C.',0,0,'L');
        $pdf->SetX($pdf->GetX() + 50);
        $pdf->SetFont($tipoletra,'B',12);
        $pdf->Cell(0   ,$alto,utf8_decode('Página '.$pdf->PageNo().'/{nb}'),0,0,'C');
        $pdf->Ln();
        $pdf->SetX(55);
        $pdf->SetFont($tipoletra,'B',8);
        $pdf->Cell($ancho,$alto,'RUC: 20371332210',0,0,'L');
        $pdf->Ln();
        $pdf->SetX(55);
        $pdf->SetFont($tipoletra,'',7.5);
        $pdf->Cell($ancho,$alto,utf8_decode('Av. Perú C-32 Lte.3 A.H. Semi-Rural - Pachacutec'),0,0,'L');
        $pdf->Ln();
        $pdf->SetX(55);
        $pdf->Cell($ancho,$alto,utf8_decode('Cerro Colorado - AREQUIPA'),0,0,'L');
        $pdf->Ln();
        $pdf->SetX(55);
        $pdf->Cell($ancho,$alto,utf8_decode('Tel: 446060 - Fax: 445999'),0,0,'L');
        $pdf->Ln();
        $pdf->SetX(55);
        $pdf->Cell($ancho,$alto,utf8_decode('Cel: 959528778'),0,0,'L');
        $pdf->Ln();
        $pdf->Ln(4);




        $ancho=0;
        $alto=6;
        $pdf->SetFont($tipoletra,'B',16);
        $pdf->Cell($ancho,$alto,utf8_decode('MANIFIESTO Nº '. $manifiesto['idmanifiesto']),0,0,'C');
       
        /**/
         //////////////


         $posx=$pdf->GetX();
         $posy=$pdf->GetY();
         $pdf->SetFont($tipoletra,'',7);
         $pdf->SetXY(13,36);
         $alto1=2.5;
         foreach ($manifiesto['operador_movimientos'] as $key => $value) {
            
            $pdf->Cell(10,$alto1,$value['idmanifiesto'],0,0,'L');
            $pdf->Cell(15,$alto1,substr($value['fechamanifiesto'],0,10),0,0,'L');
            $pdf->Cell(15,$alto1,$value['horasalida'],0,0,'L');
            $pdf->Cell(50,$alto1,substr($value['nombreruta'],0,30),0,0,'L');
            $pdf->Cell(30,$alto1,$value['tiposervicio'],0,0,'L');
            $pdf->Cell(50,$alto1,utf8_decode(substr($value['viatico'],0,30)),0,0,'L');
            
 
            $pdf->Ln();

         }



         $pdf->SetXY($posx,$posy);

       /**/
        $pdf->Ln(20);

        $ancho=30;
        $alto=4.3;
        $separacion=8;
        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,'Fecha',0,0,'L');
        $pdf->Cell( $pdf->GetStringWidth($manifiesto['fechamanifiesto']) ,$alto, ': ' . $manifiesto['fechamanifiesto'],0,0,'L');
        $pdf->SetX($pdf->GetX() + $separacion);
        $pdf->Cell(10 ,$alto,'Hora',0,0,'L');
        $pdf->Cell(5      ,$alto, ': ' . $manifiesto['horasalida'] . ' horas',0,0,'L');
        $pdf->Ln();

        $pdf->Cell($ancho ,$alto,'Ruta',0,0,'L');
        $pdf->Cell(5      ,$alto, ': ' . utf8_decode($manifiesto['nombreruta']),0,0,'L');
        $pdf->Ln();

        
        $pdf->Cell($ancho ,$alto,'Tipo Servicio',0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->Cell( $pdf->GetStringWidth($manifiesto['tiposervicio']) ,$alto, ': ' . utf8_decode($manifiesto['tiposervicio']),0,0,'L');
        $pdf->SetX($pdf->GetX() + $separacion);
        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell(10    ,$alto,'Otros',0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->MultiCell(0     ,$alto, ': ' . utf8_decode($manifiesto['tiposerviciootros']),0,'L');
        // $pdf->Cell(0     ,$alto, ': ' . $manifiesto['tiposerviciootros'],0,0,'L');
        // $pdf->Ln();
       


        if($this->tipomanifiesto=='combustible')
        {
          if (isset($manifiesto['vehiculo'][0])) {
         $listadoplaca=array('BDX-757','BED-809','BED-826','BED-830','BED-863','BED-864','BED-865','BED-887',
'BED-888','BED-920','BEE-734','BEE-735','BEE-842','BEF-850','BEF-863','BEF-864','BEF-868','BEF-877',
'BEF-878','BEF-887','BEF-888','BEF-914','BCQ-850','BCQ-918','BCR-752','BCS-871','BCS-922','BCT-779',
'BCT-780','BCT-785','BCT-874','BCT-880','BCT-786','BCS-872','BDX-730','BDW-835','BJZ-743','BJX-787',
'BJX-863','BKF-915','BRQ-729','BRQ-730','BRQ-773','BRQ-795','BRQ-877','BRR-849','BRS-815','BRS-816','BRT-819','BRT-925','BSJ-840','BSJ-858','BSJ-919','BSJ-935','BSJ-944','BSK-716','BSK-745','BSK-761','BSK-781','BSK-938','V8P-798','V8P-902');

         foreach ($manifiesto['vehiculo'] as $key => $vehiculo) {
             
             if(in_array($vehiculo['placa'],$listadoplaca))
            {
             $pdf->SetFont($tipoletra,'',11);

            $posx=$pdf->GetX();
            $posy=$pdf->GetY();

            $pdf->SetXY(120,10);
            $pdf->Cell(40,$alto,'UREA (Litros)',1,0,'C');
            $pdf->Ln();
            $pdf->SetXY(162,15+$alto);
            $pdf->Cell(40    ,$alto*3,'',1,0,'C');
            $pdf->SetXY($posx,$posy);
             }
          }
          
        }

     }

        //////////////




        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,'Cuenta Servicio',0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->Cell( $pdf->GetStringWidth($manifiesto['cuentaservicio']) ,$alto, ': ' . $manifiesto['cuentaservicio'],0,0,'L');
        $pdf->SetX($pdf->GetX() + $separacion);
        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($pdf->GetStringWidth(utf8_decode('Guías en Blanco')) ,$alto,utf8_decode('Guías en Blanco'),0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->Cell(0     ,$alto, ': ' . utf8_decode($manifiesto['guiablanco']),0,0,'L');
        $pdf->Ln();

        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,utf8_decode('Viáticos'),0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->MultiCell( 0 ,$alto, ': ' . utf8_decode($manifiesto['viatico']),0,'L');
        // $pdf->Cell( 0 ,$alto, ': ' . utf8_decode($manifiesto['viatico']),0,0,'L');
        // $pdf->Ln();
        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,'Combustibles',0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->Cell( 0 ,$alto, ': ' . utf8_decode($manifiesto['combustible']),0,0,'L');
        $pdf->Ln();
        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,utf8_decode('Observación'),0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->MultiCell(0     ,$alto, ': ' . utf8_decode($manifiesto['observacion']),0,'L');
        // $pdf->Cell( 0 ,$alto, ': ' . utf8_decode($manifiesto['observacion']),0,0,'L');
        // $pdf->Ln();

        if (isset($manifiesto['operador'][0])) {
          # code...
          $pdf->Ln(2);
          $pdf->SetFont($tipoletra,'B',11);
          $pdf->Cell( 0,$alto,'Operadores:',0,0,'L');
          $pdf->Ln();
          $pdf->SetFont($tipoletra,'',10);
          foreach ($manifiesto['operador'] as $k_op => $operador) {
            # code...
            $pdf->Cell( 0,$alto, utf8_decode('DNI: ' . $operador['numerodocumento'] . ' - ' . $operador['nombres'] . ' ' . $operador['apellidos'] . ' - Brev: ' . $operador['brevete'] . ' - ' . $operador['cargo']) ,0,0,'L');
            $pdf->Ln(); 
          }
          $pdf->Ln(2);
        }

        if (isset($manifiesto['vehiculo'][0])) {
          # code...
           
          $pdf->SetFont($tipoletra,'B',11);
          $pdf->Cell( 0,$alto,utf8_decode('Vehículo:'),0,0,'L');
          $pdf->Ln();
          $pdf->SetFont($tipoletra,'B',12);
          foreach ($manifiesto['vehiculo'] as $k_ve => $vehiculo) {
            # code...
            $pdf->Cell( 0,$alto, utf8_decode($vehiculo['placa'] . ' | ' . $vehiculo['carroceria'] . ' - MTC: ' . $vehiculo['mtc'] . ' - Ejes: ' . $vehiculo['eje']) ,0,0,'L');
            $pdf->Ln();


           
            
           

          }
        }

        $pdf->Ln(5);

        return array('x' => $pdf->GetX(), 'y'  => $pdf->GetY());
    }

    public function generaManifiesto($manifiesto)
    {

        // echo "<pre>";
        // print_r($manifiesto);
        // echo "<pre>";
        // die();
        $tipoletra = 'arial';
        // $tamañoletra = 10;

        $imagen= BASE_DIR . "image/manifiestos/Manifiesto_Logo.png";
           

        $pdf = new FPDF('P','mm','A4');
        $pdf->AliasNbPages();
        $pdf->SetMargins(13,5,8);
        $pdf->SetAutoPageBreak(true);

        $pdf->AddPage();

        $ancho=65;
        $alto=3.5;

        $this->Cabecera($pdf,$manifiesto);    

        if (isset($manifiesto['detalle'][0])) {  
          # code...
          $alto=4;
          $pdf->SetFont($tipoletra,'B',9);
          $pdf->Cell(40  ,$alto,utf8_decode('Nº G.R.T.'),1,0,'C');
          $pdf->Cell(85  ,$alto,utf8_decode('DESCRIPCIÓN (G.R.R.)'),1,0,'C');
          $pdf->Cell(15  ,$alto,utf8_decode('BULTOS'),1,0,'C');
          $pdf->Cell(15  ,$alto,utf8_decode('KILOS'),1,0,'C');
          $pdf->Cell(0  ,$alto,utf8_decode('EMPRESA'),1,0,'L');
          $pdf->Ln();

          $altomax = 0;

          foreach ($manifiesto['detalle'] as $key => $value) {   

            $text=utf8_decode($value['descripcion'] . (($value['observacion'] != '' ? ' / ' . $value['observacion'] : '' )));
            $wrap=$pdf->WordWrap($text,80);
            $altomax = $pdf->GetY() + (4+$wrap['count']*$alto);

            
            $x = $pdf->GetX();
            $y = $pdf->GetY();
            
            if ($altomax > 270) {
                # code... Si excede del limite de hoja se termina la hoja y...
                $pdf->SetFont($tipoletra,'B',9);
                $pdf->SetXY(90,280);
                $pdf->Cell(40  ,$alto,'   FIRMA CHOFER   ','T',0,'C');
                $pdf->SetXY(140,280);
                $pdf->Cell( $pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])) ,$alto,utf8_decode($manifiesto['usuario']),'T',0,'C');
                $pdf->SetXY(140,280 + $alto);
                $pdf->Cell( $pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])) ,$alto,'   FIRMA DESPACHADOR   ',0,0,'C');

                #..crea una nueva hoja
                $pdf->AddPage();
                
                // $ancho=65;
                // $alto=3.5;

                // $pdf->SetFont($tipoletra,'B',8);
                // $pdf->SetXY(170, 5);
                // $pdf->Cell(0   ,$alto,utf8_decode('Página '.$pdf->PageNo().'/{nb}'),0,0,'C');

                $xy = $this->Cabecera($pdf,$manifiesto);
                $x = $xy['x'];
                $y = $xy['y'];

                $pdf->SetXY($x, $y);

                $alto=4;
                $pdf->SetFont($tipoletra,'B',9);
                $pdf->Cell(40  ,$alto,utf8_decode('Nº G.R.T.'),1,0,'C');
                $pdf->Cell(85  ,$alto,utf8_decode('DESCRIPCIÓN (G.R.R.)'),1,0,'C');
                $pdf->Cell(15  ,$alto,utf8_decode('BULTOS'),1,0,'C');
                $pdf->Cell(15  ,$alto,utf8_decode('KILOS'),1,0,'C');
                $pdf->Cell(0  ,$alto,utf8_decode('EMPRESA'),1,0,'L');
                $pdf->Ln();

                // $y = 30;
            }   
            
            $x = $pdf->GetX();
            $y = $pdf->GetY();

            $pdf->SetFont($tipoletra,'',9);

            $text=utf8_decode($value['guia']);
            $wrap=$pdf->WordWrap($text,37);
            // echo $wrap['texto'],EOL;
            $pdf->MultiCell(40  ,$alto,$wrap['text'],0,'C');
            // $pdf->Write($alto,$wrap['texto']);
            $x = $x + 40;
            $pdf->SetXY($x, $y);

            // $pdf->Cell(40  ,$alto,utf8_decode($value['guia']),0,0,'C');

            $text=utf8_decode($value['descripcion'] . (($value['observacion'] != '' ? ' / ' . $value['observacion'] : '' )));
            $wrap=$pdf->WordWrap($text,80);
            // echo $wrap['texto'],EOL;
            $pdf->MultiCell(85  ,$alto,$wrap['text'],0,'L');
            // $altomax = $pdf->GetY();
            // $pdf->Write($alto,$wrap['texto']);
            $x = $x + 85;
            $pdf->SetXY($x, $y);

            $pdf->Cell(15  ,$alto,utf8_decode($value['bultos']),0,0,'C');
            $pdf->Cell(15  ,$alto,utf8_decode($value['kilos']),0,0,'C');
            $pdf->Cell(0   ,$alto,utf8_decode($value['empresa']),0,0,'L');
            // $pdf->Cell(0   ,$alto,utf8_decode('linea ' . $altomax),0,0,'C');
            
            $pdf->Ln((4+$wrap['count']*$alto));
            // $pdf->Ln();
          }
        }

        $pdf->SetFont($tipoletra,'B',9);
        $pdf->SetXY(90,280);
        $pdf->Cell(40  ,$alto,'   FIRMA CHOFER   ','T',0,'C');
        $pdf->SetXY(140,280);
        $pdf->Cell( $pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])) ,$alto,utf8_decode($manifiesto['usuario']),'T',0,'C');
        $pdf->SetXY(140,280 + $alto);
        $pdf->Cell( $pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])) ,$alto,'   FIRMA DESPACHADOR   ',0,0,'C');


        $pdf->SetTitle('Manifiesto' . $manifiesto['idmanifiesto']);
        $pdf->Output('I','Manifiesto' . $manifiesto['idmanifiesto'] . '.pdf');
    }

  public function generaManifiestoCombustible($manifiesto)
  {

    // echo "<pre>";
    // print_r($manifiesto);
    // echo "<pre>";
    // die();
    $this->tipomanifiesto='combustible';
    $tipoletra = 'arial';
    // $tamañoletra = 10;

    $imagen= BASE_DIR . "image/manifiestos/Manifiesto_Logo.png";
       

    $pdf = new FPDF('P','mm','A4');
    $pdf->AliasNbPages();
    $pdf->SetMargins(13,5,8);
    $pdf->SetAutoPageBreak(true);

    $pdf->AddPage();

    $ancho=65;
    $alto=3.5;
    
    $this->Cabecera($pdf,$manifiesto); 

    if (isset($manifiesto['detalle'][0])) {
        # code...
        $alto=4;
        $pdf->SetFont($tipoletra,'B',9);
        $pdf->Cell(40  ,$alto,utf8_decode('Nº G.R.T.'),1,0,'C');
        $pdf->Cell(85  ,$alto,utf8_decode('DESCRIPCIÓN (G.R.R.)'),1,0,'C');
        $pdf->Cell(15  ,$alto,utf8_decode('BULTOS'),1,0,'C');
        $pdf->Cell(15  ,$alto,utf8_decode('KILOS'),1,0,'C');
        $pdf->Cell(0  ,$alto,utf8_decode('EMPRESA'),1,0,'C');
        $pdf->Ln();

        $altomax = 0;

        foreach ($manifiesto['detalle'] as $key => $value) {
            $text=utf8_decode($value['descripcion'] . (($value['observacion'] != '' ? ' / ' . $value['observacion'] : '' )));
            $wrap=$pdf->WordWrap($text,80);
            $altomax = $pdf->GetY() + (4+$wrap['count']*$alto);


            $x = $pdf->GetX();
            $y = $pdf->GetY();

            if ($altomax > 240) {
                # code... Si excede del limite de hoja se termina la hoja y...
                $pdf->SetFont($tipoletra,'B',9);
                $pdf->SetXY(90,249);
                $pdf->Cell(40  ,$alto,'   FIRMA CHOFER   ','T',0,'C');
                $pdf->SetXY(140,249);
                $pdf->Cell( $pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])) ,$alto,utf8_decode($manifiesto['usuario']),'T',0,'C');
                $pdf->SetXY(140,249 + $alto);
                $pdf->Cell( $pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])) ,$alto,'   FIRMA DESPACHADOR   ',0,0,'C');


                $pdf->SetFont($tipoletra,'B',12);
                $pdf->SetTextColor(255,0,0);
                $pdf->SetXY(8,258);
                $pdf->Cell(196  ,6,'   C O M B U S T I B L E   ','1',0,'C');

                $pdf->SetTextColor(0,0,0);
                $pdf->SetFont($tipoletra,'B',9);
                $pdf->SetXY(8,260+ $alto);
                $pdf->Cell(22  ,$alto,'   Fecha   ','1',0,'C');
                $pdf->SetXY(107,260+ $alto);
                $pdf->Cell(25  ,$alto,'   Fecha   ','1',0,'C');

                $pdf->SetXY(30,260+ $alto);
                $pdf->Cell(25  ,$alto,utf8_decode('   Estación   '),'1',0,'C');
                $pdf->SetXY(132,260+ $alto);
                $pdf->Cell(25  ,$alto,utf8_decode('   Estación   '),'1',0,'C');

                $pdf->SetXY(55,260+ $alto);
                $pdf->Cell(25  ,$alto,'   Vendedor   ','1',0,'C');
                $pdf->SetXY(157,260+ $alto);
                $pdf->Cell(25  ,$alto,'   Vendedor   ','1',0,'C');

                $pdf->SetXY(80,260+ $alto);
                $pdf->Cell(25  ,$alto,'   Firma   ','1',0,'C');
                $pdf->SetXY(182,260+ $alto);
                $pdf->Cell(22  ,$alto,'   Firma   ','1',0,'C');

                $contemp=0;
                $nuevoalto=2*$alto;
                $desplazamiento=260;
                for($contemp=1;$contemp<=3;$contemp++)
                { 
                    $desplazamiento+=$nuevoalto;
                    $pdf->SetXY(8,$desplazamiento);
                    $pdf->Cell(22  ,$nuevoalto,'      ','1',0,'C');
                    $pdf->SetXY(107,$desplazamiento);
                    $pdf->Cell(25  ,$nuevoalto,'      ','1',0,'C');

                    $pdf->SetXY(30,$desplazamiento);
                    $pdf->Cell(25  ,$nuevoalto,utf8_decode('      '),'1',0,'C');
                    $pdf->SetXY(132,$desplazamiento);
                    $pdf->Cell(25  ,$nuevoalto,utf8_decode('      '),'1',0,'C');

                    $pdf->SetXY(55,$desplazamiento);
                    $pdf->Cell(25  ,$nuevoalto,'      ','1',0,'C');
                    $pdf->SetXY(157,$desplazamiento);
                    $pdf->Cell(25  ,$nuevoalto,'      ','1',0,'C');

                    $pdf->SetXY(80,$desplazamiento);
                    $pdf->Cell(25  ,$nuevoalto,'      ','1',0,'C');
                    $pdf->SetXY(182,$desplazamiento);
                    $pdf->Cell(22  ,$nuevoalto,'      ','1',0,'C');
                }

                #..crea una nueva hoja
                $pdf->AddPage();
                
                // $ancho=65;
                // $alto=3.5;

                // $pdf->SetFont($tipoletra,'B',8);
                // $pdf->SetXY(170, 5);
                // $pdf->Cell(0   ,$alto,utf8_decode('Página '.$pdf->PageNo().'/{nb}'),0,0,'C');

                $xy = $this->Cabecera($pdf,$manifiesto);
                $x = $xy['x'];
                $y = $xy['y'];

                $pdf->SetXY($x, $y);

                $alto=4;
                $pdf->SetFont($tipoletra,'B',9);
                $pdf->Cell(40  ,$alto,utf8_decode('Nº G.R.T.'),1,0,'C');
                $pdf->Cell(85  ,$alto,utf8_decode('DESCRIPCIÓN (G.R.R.)'),1,0,'C');
                $pdf->Cell(15  ,$alto,utf8_decode('BULTOS'),1,0,'C');
                $pdf->Cell(15  ,$alto,utf8_decode('KILOS'),1,0,'C');
                $pdf->Cell(0  ,$alto,utf8_decode('EMPRESA'),1,0,'C');
                $pdf->Ln();

                // $y = 30;
            }   

            $x = $pdf->GetX();
            $y = $pdf->GetY();

            $pdf->SetFont($tipoletra,'',9);

            $text=utf8_decode($value['guia']);
            $wrap=$pdf->WordWrap($text,37);
            // echo $wrap['texto'],EOL;
            $pdf->MultiCell(40  ,$alto,$wrap['text'],0,'C');
            // $pdf->Write($alto,$wrap['texto']);
            $x = $x + 40;
            $pdf->SetXY($x, $y);

            // $pdf->Cell(40  ,$alto,utf8_decode($value['guia']),0,0,'C');

            $text=utf8_decode($value['descripcion'] . (($value['observacion'] != '' ? ' / ' . $value['observacion'] : '' )));
            $wrap=$pdf->WordWrap($text,80);
            // echo $wrap['texto'],EOL;
            $pdf->MultiCell(85  ,$alto,$wrap['text'],0,'L');
            // $altomax = $pdf->GetY();
            // $pdf->Write($alto,$wrap['texto']);
            $x = $x + 85;
            $pdf->SetXY($x, $y);

            $pdf->Cell(15  ,$alto,utf8_decode($value['bultos']),0,0,'C');
            $pdf->Cell(15  ,$alto,utf8_decode($value['kilos']),0,0,'C');
            $pdf->Cell(0   ,$alto,utf8_decode($value['empresa']),0,0,'C');
            // $pdf->Cell(0   ,$alto,utf8_decode('linea ' . $altomax),0,0,'C');

            $pdf->Ln((4+$wrap['count']*$alto));
            // $pdf->Ln();
        }
    }

    $pdf->SetFont($tipoletra,'B',9);
    $pdf->SetXY(90,249);
    $pdf->Cell(40  ,$alto,'   FIRMA CHOFER   ','T',0,'C');
    $pdf->SetXY(140,249);
    $pdf->Cell( $pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])) ,$alto,utf8_decode($manifiesto['usuario']),'T',0,'C');
    $pdf->SetXY(140,249 + $alto);
    $pdf->Cell( $pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])) ,$alto,'   FIRMA DESPACHADOR   ',0,0,'C');


    $pdf->SetFont($tipoletra,'B',12);
    $pdf->SetTextColor(255,0,0);
    $pdf->SetXY(8,258);
    $pdf->Cell(196  ,6,'   C O M B U S T I B L E   ','1',0,'C');

    $pdf->SetTextColor(0,0,0);
    $pdf->SetFont($tipoletra,'B',9);
    $pdf->SetXY(8,260+ $alto);
    $pdf->Cell(22  ,$alto,'   Fecha   ','1',0,'C');
    $pdf->SetXY(107,260+ $alto);
    $pdf->Cell(25  ,$alto,'   Fecha   ','1',0,'C');

    $pdf->SetXY(30,260+ $alto);
    $pdf->Cell(25  ,$alto,utf8_decode('   Estación   '),'1',0,'C');
    $pdf->SetXY(132,260+ $alto);
    $pdf->Cell(25  ,$alto,utf8_decode('   Estación   '),'1',0,'C');

    $pdf->SetXY(55,260+ $alto);
    $pdf->Cell(25  ,$alto,'   Vendedor   ','1',0,'C');
    $pdf->SetXY(157,260+ $alto);
    $pdf->Cell(25  ,$alto,'   Vendedor   ','1',0,'C');

    $pdf->SetXY(80,260+ $alto);
    $pdf->Cell(25  ,$alto,'   Firma   ','1',0,'C');
    $pdf->SetXY(182,260+ $alto);
    $pdf->Cell(22  ,$alto,'   Firma   ','1',0,'C');

   $contemp=0;
   $nuevoalto=2*$alto;
   $desplazamiento=260;
    for($contemp=1;$contemp<=2;$contemp++)
    { 
        $desplazamiento+=$nuevoalto;
        $pdf->SetXY(8,$desplazamiento);
        $pdf->Cell(22  ,$nuevoalto,'      ','1',0,'C');
        $pdf->SetXY(107,$desplazamiento);
        $pdf->Cell(25  ,$nuevoalto,'      ','1',0,'C');

        $pdf->SetXY(30,$desplazamiento);
        $pdf->Cell(25  ,$nuevoalto,utf8_decode('      '),'1',0,'C');
        $pdf->SetXY(132,$desplazamiento);
        $pdf->Cell(25  ,$nuevoalto,utf8_decode('      '),'1',0,'C');

        $pdf->SetXY(55,$desplazamiento);
        $pdf->Cell(25  ,$nuevoalto,'      ','1',0,'C');
        $pdf->SetXY(157,$desplazamiento);
        $pdf->Cell(25  ,$nuevoalto,'      ','1',0,'C');

        $pdf->SetXY(80,$desplazamiento);
        $pdf->Cell(25  ,$nuevoalto,'      ','1',0,'C');
        $pdf->SetXY(182,$desplazamiento);
        $pdf->Cell(22  ,$nuevoalto,'      ','1',0,'C');
    }
    
    
    $pdf->SetTitle('Combustibles' . $manifiesto['idmanifiesto']);
    $pdf->Output('I','ManifiestoComb' . $manifiesto['idmanifiesto'] . '.pdf');
  }

  public function CabeceraNuevo($pdf, $manifiesto, $tipoletra, $imagen)
  {

     /*echo "<pre>";
     var_dump($manifiesto);
     echo "</pre>";
*/
      $ancho = 50;
      $alto = 2.5;

      $pdf->Image($imagen, null, null, 20, 10);
    if(isset($manifiesto['qr'])){
        $pdf->SetXY(125, 5);
        $pdf->Image($manifiesto['qr'], null, null, 20,20);
        $pdf->SetXY(270, 5);
        $pdf->Image($manifiesto['qr'], null, null, 20,20);
    }

      $pdf->SetXY(152, 5);
      $pdf->Image($imagen, null, null, 20, 10);

      $pdf->SetXY(30, 6);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'TRANSPORTES HAGEMSA S.A.C.', 0, 0, 'L');
      

      $pdf->SetXY(173.5, 6);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'TRANSPORTES HAGEMSA S.A.C.', 0, 0, 'L');
      

      $pdf->Ln();
      $pdf->SetX(30);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'RUC: 20371332210', 0, 0, 'L');

      $pdf->SetX(173.5);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'RUC: 20371332210', 0, 0, 'L');

      $pdf->Ln();
      $pdf->SetX(30);
      $pdf->SetFont($tipoletra, '', 7);
      $pdf->Cell($ancho, $alto, utf8_decode('Av. Perú C-32 Lte.3 A.H. Semi-Rural - Pachacutec'), 0, 0, 'L');

      $pdf->SetX(173.5);
      $pdf->SetFont($tipoletra, '', 7);
      $pdf->Cell($ancho, $alto, utf8_decode('Av. Perú C-32 Lte.3 A.H. Semi-Rural - Pachacutec'), 0, 0, 'L');

      $pdf->Ln();
      $pdf->SetX(30);
      $pdf->Cell($ancho, $alto, utf8_decode('Cerro Colorado - AREQUIPA'), 0, 0, 'L');

      $pdf->SetX(173.5);
      $pdf->Cell($ancho, $alto, utf8_decode('Cerro Colorado - AREQUIPA'), 0, 0, 'L');
      
      $pdf->Ln();
      $pdf->SetX(30);
      $pdf->Cell($ancho, $alto, utf8_decode('Tel: 446060 - Fax: 445999'), 0, 0, 'L');

      $pdf->SetX(173.5);
      $pdf->Cell($ancho, $alto, utf8_decode('Tel: 446060 - Fax: 445999'), 0, 0, 'L');

      $pdf->Ln();
      $pdf->SetX(30);
      $pdf->Cell($ancho, $alto, utf8_decode('Cel: 959528778'), 0, 0, 'L');
      
      $pdf->SetX(173.5);
      $pdf->Cell($ancho, $alto, utf8_decode('Cel: 959528778'), 0, 0, 'L');
      
      $pdf->Ln(4);

      $ancho = 138;
      $alto = 3;
      $pdf->SetFont($tipoletra, 'B', 9);
      $pdf->Cell($ancho, $alto, utf8_decode('MANIFIESTO '.(($manifiesto['viajevacio']==1)?'(VACIO)' :'') .' Nº '. $manifiesto['idmanifiesto']. (($manifiesto['regularizar']==1)? ' - [* REGULARIZADO *]':'')), 0, 0, 'C');
      
      $pdf->SetX(152);
      $pdf->Cell($ancho, $alto, utf8_decode('MANIFIESTO '.(($manifiesto['viajevacio']==1)?'(VACIO)' :'').' Nº '. $manifiesto['idmanifiesto'].(($manifiesto['regularizar']==1)? ' - [* REGULARIZADO *]':'')), 0, 0, 'C');
      $pdf->Ln(3);

      $posy = $pdf->GetY();
      $pdf->SetFont($tipoletra, '', 5.5);
      $alto1 = 2;
      foreach ($manifiesto['operador_movimientos'] as $key => $value) {
        $viatico = '';
          if(is_null($value['CODIGO']) ){ 
              $viatico = 'S/V';
              
          }else{
                  if($value['estadoviatico']==3 || $value['estadoviatico']==4){ 
                      $viatico = $value['CODIGO'].'-E';
                  }else{
                      $viatico = $value['CODIGO'];
                  }
            }
            $pdf->Cell(12, $alto1, $viatico , 0, 0, 'L');
            $numeromanifiesto ='';
            if(is_null($value['idmanifiesto'])){
                $numeromanifiesto ='S/M';
                
            }else{
                if($value['estadomanifiesto']==0){ 
                    $numeromanifiesto =$value['idmanifiesto'] .'-A';
                    
                }else{ 
                    $numeromanifiesto =$value['idmanifiesto'];
                }
            } 
            
            
            
            $pdf->Cell(10, $alto1, $numeromanifiesto , 0, 0, 'L');
            $pdf->Cell(13, $alto1, substr($value['fechasolicitud'], 0, 10), 0, 0, 'L');
            $pdf->Cell(12, $alto1, $value['horasalida'], 0, 0, 'L');
            $pdf->Cell(45, $alto1, substr($value['nombreruta'], 0, 30), 0, 'L');
            // $pdf->SetXY(93.5, $pdf->GetY() - $alto1);
            $pdf->Cell(15, $alto1, substr($value['tiporecurso'], 0 , 18), 0, 0, 'L');
            $pdf->Cell(33, $alto1, utf8_decode(substr($value['observacion'], 0, 25)), 0, 0, 'L');
            
            // $text = substr($value['viatico'], 0, 30);
            // $wrap = $pdf->WordWrap($text, 33);
            // $pdf->SetXY(152, ($wrap['count'] > 1) ? $pdf->GetY() - $alto1 * $wrap['count'] : $pdf->GetY() - $alto1);
            $pdf->SetX(152);
            $pdf->Cell(12, $alto1, $viatico , 0, 0, 'L');
            $pdf->Cell(10, $alto1, $numeromanifiesto , 0, 0, 'L');
            $pdf->Cell(13, $alto1, substr($value['fechasolicitud'], 0, 10), 0, 0, 'L');
            $pdf->Cell(12, $alto1, $value['horasalida'], 0, 0, 'L');
            $pdf->Cell(45, $alto1, substr($value['nombreruta'], 0, 30), 0, 0, 'L');
            // $pdf->SetXY(237, $pdf->GetY() - $alto1);
            $pdf->Cell(15, $alto1, substr($value['tiporecurso'], 0, 18), 0, 0, 'L');
            $pdf->Cell(33, $alto1, utf8_decode(substr($value['observacion'], 0, 25)), 0, 0, 'L');
            $pdf->Ln();
    
            $posy += $alto1;
      }

      
      $pdf->SetXY(8.5, $posy);

      $pdf->Ln(3);

      $ancho = 30;
      $alto = 3;
      $separacion = 9;
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'Fecha', 0, 0, 'L');
      $pdf->Cell($ancho, $alto, ': ' . $manifiesto['fechamanifiesto'], 0, 0, 'L');
      $pdf->SetX($pdf->GetX() + $separacion);
      $pdf->Cell($ancho, $alto, 'Hora', 0, 0, 'L');
      $pdf->Cell($ancho, $alto, ': ' . $manifiesto['horasalida'] . ' horas', 0, 0, 'L');
      
      $pdf->SetX(152);
      $pdf->Cell($ancho, $alto, 'Fecha', 0, 0, 'L');
      $pdf->Cell($ancho, $alto, ': ' . $manifiesto['fechamanifiesto'], 0, 0, 'L');
      $pdf->SetX($pdf->GetX() + $separacion);
      $pdf->Cell($ancho, $alto, 'Hora', 0, 0, 'L');
      $pdf->Cell($ancho, $alto, ': ' . $manifiesto['horasalida'] . ' horas', 0, 0, 'L');
      $pdf->Ln();

      $pdf->Cell($ancho, $alto, 'Ruta', 0, 0, 'L');
      //$pdf->Cell($ancho, $alto, ': ' . utf8_decode($manifiesto['nombreruta']), 0, 0, 'L');
      
      //$pdf->SetX(152);
      //$pdf->Cell($ancho, $alto, 'Ruta', 0, 0, 'L');
      //$pdf->Cell($ancho, $alto, ': ' . utf8_decode($manifiesto['nombreruta']), 0, 0, 'L');
      
      
      $pdf->MultiCell($ancho * 3 + 18, $alto, ': ' . utf8_decode($manifiesto['nombreruta']), 0, 'L');
      
      $text = ': ' . utf8_decode($manifiesto['nombreruta']);
      $wrap = $pdf->WordWrap($text, $ancho * 3 + 18);

      $pdf->SetXY(152, $pdf->GetY() - $alto * $wrap["count"]);
      $pdf->Cell($ancho, $alto, utf8_decode('Ruta'), 0, 0, 'L');
      $pdf->MultiCell($ancho * 3 + 18, $alto, ': ' . utf8_decode($manifiesto['nombreruta']), 0, 'L');

      //$pdf->Ln();
      
      
      

      $pdf->Cell($ancho, $alto, 'Tipo Servicio', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      // $pdf->Cell($pdf->GetStringWidth($manifiesto['tiposervicio']), $alto, ': ' . utf8_decode($manifiesto['tiposervicio']), 1, 0, 'L');
      $pdf->Cell($ancho, $alto, ': ' . utf8_decode($manifiesto['tiposervicio']), 0, 0, 'L');
      $pdf->SetX($pdf->GetX() + $separacion);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'Cuenta Servicio', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->Cell($ancho, $alto, ': ' . $manifiesto['cuentaservicio'], 0, 0, 'L');

      $pdf->SetX(152);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'Tipo Servicio', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      // $pdf->Cell($pdf->GetStringWidth($manifiesto['tiposervicio']), $alto, ': ' . utf8_decode($manifiesto['tiposervicio']), 1, 0, 'L');
      $pdf->Cell($ancho, $alto, ': ' . utf8_decode($manifiesto['tiposervicio']), 0, 0, 'L');
      $pdf->SetX($pdf->GetX() + $separacion);

      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'Cuenta Servicio', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->Cell($ancho, $alto, ': ' . $manifiesto['cuentaservicio'], 0, 0, 'L');
      $pdf->Ln();

      if ($this->tipomanifiesto == 'combustible')
      {
        if (isset($manifiesto['vehiculo'][0])) {
                 $listadoplaca=array('BDX-757','BED-809','BED-826','BED-830','BED-863','BED-864','BED-865','BED-887',
'BED-888','BED-920','BEE-734','BEE-735','BEE-842','BEF-850','BEF-863','BEF-864','BEF-868','BEF-877',
'BEF-878','BEF-887','BEF-888','BEF-914','BCQ-850','BCQ-918','BCR-752','BCS-871','BCS-922','BCT-779',
'BCT-780','BCT-785','BCT-874','BCT-880','BCT-786','BCS-872','BDX-730','BDW-835','BJZ-743','BJX-787',
'BJX-863','BKF-915','BRQ-729','BRQ-730','BRQ-773','BRQ-795','BRQ-877','BRR-849','BRS-815','BRS-816','BRT-819','BRT-925','BSJ-840','BSJ-858','BSJ-919','BSJ-935','BSJ-944','BSK-716','BSK-745','BSK-761','BSK-781','BSK-938','V8P-798','V8P-902');
                 
          foreach ($manifiesto['vehiculo'] as $key => $vehiculo) {
            if(in_array($vehiculo['placa'],$listadoplaca))
            {
              $pdf->SetFont($tipoletra, '' , 8);

              $posx = $pdf->GetX();
              $posy = $pdf->GetY();

              $pdf->SetXY(90, 5);
              $pdf->Cell($ancho, $alto, 'UREA (Litros)', 1, 0, 'C');
              $pdf->Ln();
              $pdf->SetXY(90, 8);
              $pdf->Cell($ancho, $alto * 3 + 1.5, '', 1, 0, 'C');
              
              $pdf->SetXY(235, 5);
              $pdf->Cell($ancho, $alto, 'UREA (Litros)', 1, 0, 'C');
              $pdf->Ln();
              $pdf->SetXY(235, 8);
              $pdf->Cell($ancho, $alto * 3 + 1.5, '', 1, 0, 'C');
              $pdf->SetXY($posx, $posy);
            }
          }
        }
      }
      
      $mensajeviatico ='';
      if($manifiesto['viatico']<1){
          $mensajeviatico = '[*SIN VIATICO*]';
      }else{
          if(isset($manifiesto['viaticoinfo'][0])){
              $mensajeviatico = "[**CON VIATICO**]";
          }else{
            $mensajeviatico = '[*** VIATICO SIN ALIMENTACION ***]';
          }
      }
      /*
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, utf8_decode('Viático sistema'), 0, 0, 'L');
      $pdf->MultiCell($ancho * 3 + 18, $alto, ': '.$mensajeviatico, 0, 'L');
      
      $pdf->SetXY(152, $pdf->GetY() - $alto);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, utf8_decode('Viático sistema'), 0, 0, 'L');
      $pdf->MultiCell($ancho * 3 + 18, $alto, ': '.$mensajeviatico, 0, 'L');
      */
      
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, utf8_decode('Viático Sistema'), 0, 0, 'L');
      $pdf->MultiCell($ancho * 4 + 18, $alto, ': '.$manifiesto['viaticoseleccion'] , 0, 'L');
      
      $pdf->SetXY(152, $pdf->GetY() - $alto);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, utf8_decode('Viático sistema'), 0, 0, 'L');
      $pdf->MultiCell($ancho * 4 + 18, $alto, ': '.$manifiesto['viaticoseleccion'] , 0, 'L');
      
      
      

      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'Combustibles', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->Cell($ancho, $alto, ': ' . utf8_decode($manifiesto['combustiblecomentario']), 0, 0, 'L');
      
      $pdf->SetX($pdf->GetX() + $separacion);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'Ref. ruta', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->Cell($ancho, $alto, ': ' . (($manifiesto['tiemporuta']> 0)? ($manifiesto['tiemporuta'].' dias'): ('')) , 0, 0, 'L');
      
      

      $pdf->SetX(152);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'Combustibles', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->Cell($ancho, $alto, ': ' . utf8_decode($manifiesto['combustiblecomentario']), 0, 0, 'L');
      
      $pdf->SetX($pdf->GetX() + $separacion);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'Ref. ruta', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->Cell($ancho, $alto, ': ' .( ($manifiesto['tiemporuta']> 0)? ($manifiesto['tiemporuta'].' dias'): ('') ), 0, 0, 'L');
      
      

      $pdf->Ln();
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, utf8_decode('Observación'), 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->MultiCell($ancho * 3 + 18, $alto, ': ' . utf8_decode($manifiesto['observacion'])." ".utf8_decode($manifiesto['comentario']). " | ".utf8_decode($manifiesto['viaticocomentario']), 0, 'L');
      
      $text = ': ' . utf8_decode($manifiesto['observacion'])." ".utf8_decode($manifiesto['comentario']);
      $wrap = $pdf->WordWrap($text, $ancho * 3 + 18);
      
      $pdf->SetXY(152, $pdf->GetY() - $alto * $wrap["count"]);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, utf8_decode('Observación'), 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->MultiCell($ancho * 3 + 18, $alto, ': ' . utf8_decode($manifiesto['observacion'])." ".utf8_decode($manifiesto['comentario'])." ".utf8_decode($manifiesto['viaticocomentario']), 0, 'L');
      
      //comentario viatico
      /*$pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, '', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->MultiCell($ancho * 3 + 18, $alto, ': ' . utf8_decode($manifiesto['viaticocomentario']), 0, 'L');

      $pdf->SetXY(152, $pdf->GetY() - $alto);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto,'', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->MultiCell($ancho * 3 + 18, $alto, ': ' . utf8_decode($manifiesto['viaticocomentario']), 0, 'L');
*/


      if (isset($manifiesto['operador'][0])) {
        $pdf->Ln(2);
        $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell($ancho, $alto, 'Operadores:', 0, 0, 'L');

        $pdf->SetX(152);
        $pdf->Cell($ancho, $alto, 'Operadores:', 0, 0, 'L');

        $pdf->Ln();
        $pdf->SetFont($tipoletra, '', 8);
        foreach ($manifiesto['operador'] as $k_op => $operador) {
          $pdf->Cell(138, $alto, utf8_decode('DNI: ' . $operador['numerodocumento'] . ' - ' . $operador['nombres'] . ' ' . $operador['apellidos'] . ' - Brev: ' . $operador['brevete'] . ' - ' . $operador['cargo']), 0, 0, 'L');
          $pdf->SetX(152);
          $pdf->Cell(138, $alto, utf8_decode('DNI: ' . $operador['numerodocumento'] . ' - ' . $operador['nombres'] . ' ' . $operador['apellidos'] . ' - Brev: ' . $operador['brevete'] . ' - ' . $operador['cargo']), 0, 0, 'L');
          $pdf->Ln(); 
        }
        $pdf->Ln();
      }

      if (isset($manifiesto['vehiculo'][0])) {
        $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell($ancho, $alto, utf8_decode('Vehículo:'), 0, 0, 'L');
        $pdf->SetX(152);
        $pdf->Cell($ancho, $alto, utf8_decode('Vehículo:'), 0, 0, 'L');

        $pdf->Ln();
        $pdf->SetFont($tipoletra, 'B', 8.5);
        foreach ($manifiesto['vehiculo'] as $k_ve => $vehiculo) {
          $pdf->Cell(138, $alto, utf8_decode( (($vehiculo['pex'] ==1)? '*PEX* | ' : ''). $vehiculo['placa'] . ' | ' . $vehiculo['carroceria'] . ' - MTC: ' . $vehiculo['mtc'] . ' - Ejes: ' . $vehiculo['eje']), 0, 0, 'L');
          $pdf->SetX(152);
          $pdf->Cell(138, $alto, utf8_decode( (($vehiculo['pex'] ==1)? '*PEX* | ' : ''). $vehiculo['placa'] . ' | ' . $vehiculo['carroceria'] . ' - MTC: ' . $vehiculo['mtc'] . ' - Ejes: ' . $vehiculo['eje']), 0, 0, 'L');
          $pdf->Ln();
        }
      }
      $pdf->Ln(2);

      return array("x" => $pdf->GetX(), "y" => $pdf->GetY());
  }

  public function generaManifiestoNuevo($manifiesto)
  {
    $tipoletra = 'arial';

    $imagen = BASE_DIR . "image/manifiestos/Manifiesto_Logo.png";

    

    $pdf = new FPDF('L', 'mm', 'A4'); // x = 297 , y = 210
    $pdf->AliasNbPages();
    $pdf->SetMargins(8.5, 5);
    $pdf->SetAutoPageBreak(true);

    $pdf->AddPage();

    $ancho = 20;
    $alto = 3;

    $this->CabeceraNuevo($pdf, $manifiesto, $tipoletra, $imagen);

    if (isset($manifiesto['detalle'][0])) {
      $pdf->SetFont($tipoletra, 'B' , 7);
      $pdf->Cell($ancho, $alto, utf8_decode('Nº G.R.T.'), 1, 0, 'C');
      $pdf->Cell($ancho * 3, $alto, utf8_decode('DESCRIPCIÓN (G.R.R.)'), 1, 0, 'C');
      $pdf->Cell($ancho, $alto, utf8_decode('BULTOS'), 1, 0, 'C');
      $pdf->Cell($ancho, $alto, utf8_decode('KILOS'), 1, 0, 'C');
      $pdf->Cell($ancho - 2, $alto, utf8_decode('EMPRESA'), 1, 0, 'C');

      $pdf->SetX(152);
      $pdf->Cell($ancho, $alto, utf8_decode('Nº G.R.T.'), 1, 0, 'C');
      $pdf->Cell($ancho * 3, $alto, utf8_decode('DESCRIPCIÓN (G.R.R.)'), 1, 0, 'C');
      $pdf->Cell($ancho, $alto, utf8_decode('BULTOS'), 1, 0, 'C');
      $pdf->Cell($ancho, $alto, utf8_decode('KILOS'), 1, 0, 'C');
      $pdf->Cell($ancho - 2, $alto, utf8_decode('EMPRESA'), 1, 0, 'C');
      $pdf->Ln();

      $altomax = 0;
      $saltos = 0;
      $posy_tmp = $pdf->GetY();
      foreach ($manifiesto['detalle'] as $key => $value) {
        $pdf->SetY($posy_tmp);
        $saltos = 0;
        $text = utf8_decode($value['descripcion'] . (($value['observacion'] != '' ? ' / ' . $value['observacion'] : '' )));
        $wrap = $pdf->WordWrap($text, $ancho * 3);
        $altomax = $pdf->GetY() + (4 + $wrap['count'] * $alto);

        $x = $pdf->GetX();
        $y = $pdf->GetY();
        
        if ($altomax > 185) {
          # code... Si excede del limite de hoja se termina la hoja y...
          $pdf->SetFont($tipoletra, 'B', 7);
          $pdf->SetXY(28.5, 180);
          $pdf->Cell($ancho * 2, $alto, '   FIRMA CHOFER   ', 'T', 0, 'C');
          $pdf->SetXY(98, 180);
          $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, utf8_decode($manifiesto['usuario']), 'T', 0, 'C');

          $pdf->SetXY(172, 180);
          $pdf->Cell($ancho * 2, $alto, '   FIRMA CHOFER   ', 'T', 0, 'C');
          $pdf->SetXY(242, 180);
          $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, utf8_decode($manifiesto['usuario']), 'T', 0, 'C');

          $pdf->Ln();
          $pdf->SetX(98);
          $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, '   FIRMA DESPACHADOR   ', 0, 0, 'C');

          $pdf->SetX(242);
          $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, '   FIRMA DESPACHADOR   ', 0, 0, 'C');
          
          $pdf->Ln();

          
            if($manifiesto['usuarioaprobador'] > 0){
                $pdf->SetFont($tipoletra, '', 7);
                $pdf->SetXY(9, 185);
                $pdf->Cell($pdf->GetStringWidth('*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado'])), $alto,'*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado']), '0', 0, 'C');
                
                $pdf->SetX(152);
                $pdf->Cell($pdf->GetStringWidth('*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado'])), $alto,'*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado']), '0', 0, 'C');
            }
            

             $viajecondicion='';
            if($manifiesto['viajevacio'] == 1){
                $viajecondicion = 'VACIO';
            }else if($manifiesto['viajevacio'] == 2){
                $viajecondicion = 'VACIO A CARGAR';
            }else{
                $viajecondicion='CARGADO';
            }
    
            $texto = utf8_decode('*** Yo '.$manifiesto['usuario'].' declaro que el manifiesto está saliendo '.$viajecondicion.', cumpliendo con todas las normativas de seguridad y transporte aplicables. Así como haber proporcionado toda la documentación necesaria e informar al conductor sobre cualquier característica especial de la carga que pueda requerir un manejo específico. Por lo tanto, asumo las responsabilidades y consecuencias económicas y administrativas por enviar la unidad de transporte cargada sin guías. ***');
            $pdf->SetFont($tipoletra, '', 6);
            $pdf->MultiCell(($ancho * 6)+20 , $alto,$texto , 0, 'L');
              
              $wrap = $pdf->WordWrap($texto, ($ancho * 6) +18);
              
            $pdf->SetXY(152, $pdf->GetY() - $alto * $wrap["count"]);
            
            $pdf->MultiCell(($ancho * 6)+20 , $alto, $texto, 0, 'L');
        
        $pdf->Ln();
    
    $pdf->SetTextColor(0, 0, 0);
    
    $pdf->SetFont($tipoletra,'',5);
    $pdf->Cell(30, 2,'S/V: Sin viatico              V-:Viatico                  VA-:Aumento de viatico              -E: Viatico entregado', 0, 0, 'L');
        $pdf->SetX(120);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho + 8, $alto, utf8_decode('Página ' . $pdf->PageNo() . '/{nb}'), 0, 0, 'C');
      
    $pdf->SetX(152);
    $pdf->SetFont($tipoletra,'',5);
    $pdf->Cell(30, 2,'S/V: Sin viatico              V-:Viatico                  VA-:Aumento de viatico              -E: Viatico entregado', 0, 0, 'L');
        $pdf->SetX(264);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho + 8, $alto, utf8_decode('Página ' . $pdf->PageNo() . '/{nb}'), 0, 0, 'C');
    
    $pdf->Ln();    
    $pdf->SetFont($tipoletra,'',5);
    $pdf->Cell(30, 2, 'S/M: Sin manifiesto      -A: Manifiesto anulado', 0, 0, 'L');
    $pdf->SetX(152);
    $pdf->Cell(30, 2, 'S/M: Sin manifiesto      -A: Manifiesto anulado', 0, 0, 'L');

          $pdf->AddPage();

          $xy = $this->CabeceraNuevo($pdf, $manifiesto, $tipoletra, $imagen);
          $x = $xy['x'];
          $y = $xy['y'];

          $pdf->SetXY($x, $y);

          $pdf->SetFont($tipoletra, 'B' , 7);
          $pdf->Cell($ancho, $alto, utf8_decode('Nº G.R.T.'), 1, 0, 'C');
          $pdf->Cell($ancho * 3, $alto, utf8_decode('DESCRIPCIÓN (G.R.R.)'), 1, 0, 'C');
          $pdf->Cell($ancho, $alto, utf8_decode('BULTOS'), 1, 0, 'C');
          $pdf->Cell($ancho, $alto, utf8_decode('KILOS'), 1, 0, 'C');
          $pdf->Cell($ancho - 2, $alto, utf8_decode('EMPRESA'), 1, 0, 'C');

          $pdf->SetX(152);
          $pdf->Cell($ancho, $alto, utf8_decode('Nº G.R.T.'), 1, 0, 'C');
          $pdf->Cell($ancho * 3, $alto, utf8_decode('DESCRIPCIÓN (G.R.R.)'), 1, 0, 'C');
          $pdf->Cell($ancho, $alto, utf8_decode('BULTOS'), 1, 0, 'C');
          $pdf->Cell($ancho, $alto, utf8_decode('KILOS'), 1, 0, 'C');
          $pdf->Cell($ancho - 2, $alto, utf8_decode('EMPRESA'), 1, 0, 'C');
          $pdf->Ln();
        }   
        
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $pdf->SetFont($tipoletra, '', 7);

        $text = utf8_decode($value['guia']);
        $wrap = $pdf->WordWrap($text, $ancho);
        $pdf->MultiCell($ancho, $alto, $wrap['text'], 0, 'C');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        $x = $x + $ancho;
        $pdf->SetXY($x, $y);

        $text = utf8_decode($value['descripcion'] . (($value['observacion'] != '' ? ' / ' . $value['observacion'] : '' )));
        $wrap = $pdf->WordWrap($text, $ancho * 3);
        $pdf->MultiCell($ancho * 3, $alto, $wrap['text'], 0, 'L');
        
        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        $x = $x + $ancho * 3;
        $pdf->SetXY($x, $y);

        $pdf->Cell($ancho, $alto, utf8_decode($value['bultos']), 0, 0, 'C');
        $pdf->Cell($ancho, $alto, utf8_decode($value['kilos']), 0, 0, 'C');

        $text = utf8_decode($value['empresa']);
        $wrap = $pdf->WordWrap($text, $ancho);
        $pdf->MultiCell($ancho - 2, $alto, $text, 0, 'L');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        $x = 152;
        $pdf->SetXY($x, $y);
        $text = utf8_decode($value['guia']);
        $wrap = $pdf->WordWrap($text, $ancho);
        $pdf->MultiCell($ancho, $alto, $wrap['text'], 0, 'C');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        $x = $x + $ancho;
        $pdf->SetXY($x, $y);

        $text = utf8_decode($value['descripcion'] . (($value['observacion'] != '' ? ' / ' . $value['observacion'] : '' )));
        $wrap = $pdf->WordWrap($text, $ancho * 3);
        $pdf->MultiCell($ancho * 3, $alto, $wrap['text'], 0, 'L');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        $x = $x + $ancho * 3;
        $pdf->SetXY($x, $y);
        $pdf->Cell($ancho, $alto, utf8_decode($value['bultos']), 0, 0, 'C');
        $pdf->Cell($ancho, $alto, utf8_decode($value['kilos']), 0, 0, 'C');
        
        $text = utf8_decode($value['empresa']);
        $wrap = $pdf->WordWrap($text, $ancho);
        $pdf->MultiCell($ancho - 2, $alto, $text, 0, 'L');
        
        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }
      }
    }

    $pdf->SetFont($tipoletra, 'B', 7);
    $pdf->SetXY(28.5, 180);
    $pdf->Cell($ancho * 2, $alto, '   FIRMA CHOFER   ', 'T', 0, 'C');
    $pdf->SetXY(98, 180);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, utf8_decode($manifiesto['usuario']), 'T', 0, 'C');

    $pdf->SetXY(172, 180);
    $pdf->Cell($ancho * 2, $alto, '   FIRMA CHOFER   ', 'T', 0, 'C');
    $pdf->SetXY(242, 180);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, utf8_decode($manifiesto['usuario']), 'T', 0, 'C');

    $pdf->Ln();
    $pdf->SetX(98);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, '   FIRMA DESPACHADOR   ', 0, 0, 'C');

    $pdf->SetX(242);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, '   FIRMA DESPACHADOR   ', 0, 0, 'C');

    $pdf->Ln();
    if($manifiesto['usuarioaprobador'] > 0){
        $pdf->SetFont($tipoletra, '', 7);
        $pdf->SetXY(9, 185);
        $pdf->Cell($pdf->GetStringWidth('*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado'])), $alto,'*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado']), '0', 0, 'C');
        
        $pdf->SetX(152);
        $pdf->Cell($pdf->GetStringWidth('*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado'])), $alto,'*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado']), '0', 0, 'C');
    }
    
    $viajecondicion='';
    if($manifiesto['viajevacio'] == 1){
        $viajecondicion = 'VACIO';
    }else if($manifiesto['viajevacio'] == 2){
        $viajecondicion = 'VACIO A CARGAR';
    }else{
        $viajecondicion='CARGADO';
    }
    
    $texto = utf8_decode('*** Yo '.$manifiesto['usuario'].' declaro que el manifiesto está saliendo '.$viajecondicion.', cumpliendo con todas las normativas de seguridad y transporte aplicables. Así como haber proporcionado toda la documentación necesaria e informar al conductor sobre cualquier característica especial de la carga que pueda requerir un manejo específico.Por lo tanto, asumo las responsabilidades y consecuencias económicas y administrativas por enviar la unidad de transporte cargada sin guías. ***'); 
   
      $pdf->SetFont($tipoletra, '', 6);
      $pdf->MultiCell(($ancho * 6)+20 , $alto,$texto , 0, 'L');
      
      $wrap = $pdf->WordWrap($texto, ($ancho * 6)+18 );
      
    $pdf->SetXY(152, $pdf->GetY() - $alto * $wrap["count"]);
    
    $pdf->MultiCell(($ancho * 6)+20 , $alto, $texto, 0, 'L');
    
    $pdf->Ln();
    
    $pdf->SetTextColor(0, 0, 0);
    
    $pdf->SetFont($tipoletra,'',5);
    $pdf->Cell(30, 2,'S/V: Sin viatico              V-:Viatico                  VA-:Aumento de viatico              -E: Viatico entregado', 0, 0, 'L');
        $pdf->SetX(120);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho + 8, $alto, utf8_decode('Página ' . $pdf->PageNo() . '/{nb}'), 0, 0, 'C');
      
    $pdf->SetX(152);
    $pdf->SetFont($tipoletra,'',5);
    $pdf->Cell(30, 2,'S/V: Sin viatico              V-:Viatico                  VA-:Aumento de viatico              -E: Viatico entregado', 0, 0, 'L');
        $pdf->SetX(264);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho + 8, $alto, utf8_decode('Página ' . $pdf->PageNo() . '/{nb}'), 0, 0, 'C');
    
    $pdf->Ln();    
    $pdf->SetFont($tipoletra,'',5);
    $pdf->Cell(30, 2, 'S/M: Sin manifiesto      -A: Manifiesto anulado', 0, 0, 'L');
    $pdf->SetX(152);
    $pdf->Cell(30, 2, 'S/M: Sin manifiesto      -A: Manifiesto anulado', 0, 0, 'L');
    $pdf->SetTitle('Manifiesto' . $manifiesto['idmanifiesto']);
    $pdf->Output('I', 'Manifiesto' . $manifiesto['idmanifiesto'] . '.pdf');
  }

  public function generaManifiestoCombustibleNuevo($manifiesto)
  {
    $this->tipomanifiesto = 'combustible';
    $tipoletra = 'arial';

    $imagen= BASE_DIR . "image/manifiestos/Manifiesto_Logo.png";
       

    $pdf = new FPDF('L','mm','A4');
    $pdf->AliasNbPages();
    $pdf->SetMargins(8.5, 5);
    $pdf->SetAutoPageBreak(true);

    $pdf->AddPage();

    $ancho = 20;
    $alto = 3;
    
    $this->CabeceraNuevo($pdf, $manifiesto, $tipoletra, $imagen); 

    if (isset($manifiesto['detalle'][0])) {
      $pdf->SetFont($tipoletra, 'B' , 7);
      $pdf->Cell($ancho, $alto, utf8_decode('Nº G.R.T.'), 1, 0, 'C');
      $pdf->Cell($ancho * 3, $alto, utf8_decode('DESCRIPCIÓN (G.R.R.)'), 1, 0, 'C');
      $pdf->Cell($ancho, $alto, utf8_decode('BULTOS'), 1, 0, 'C');
      $pdf->Cell($ancho, $alto, utf8_decode('KILOS'), 1, 0, 'C');
      $pdf->Cell($ancho - 2, $alto, utf8_decode('EMPRESA'), 1, 0, 'C');

      $pdf->SetX(152);
      $pdf->Cell($ancho, $alto, utf8_decode('Nº G.R.T.'), 1, 0, 'C');
      $pdf->Cell($ancho * 3, $alto, utf8_decode('DESCRIPCIÓN (G.R.R.)'), 1, 0, 'C');
      $pdf->Cell($ancho, $alto, utf8_decode('BULTOS'), 1, 0, 'C');
      $pdf->Cell($ancho, $alto, utf8_decode('KILOS'), 1, 0, 'C');
      $pdf->Cell($ancho - 2, $alto, utf8_decode('EMPRESA'), 1, 0, 'C');
      $pdf->Ln();

      $altomax = 0;
      $saltos = 0;
      $posy_tmp = $pdf->GetY();
      foreach ($manifiesto['detalle'] as $key => $value) {
        $pdf->SetY($posy_tmp);
        $saltos = 0;
        $text = utf8_decode($value['descripcion'] . (($value['observacion'] != '' ? ' / ' . $value['observacion'] : '' )));
        $wrap = $pdf->WordWrap($text, $ancho * 3);
        $altomax = $pdf->GetY() + (4 + $wrap['count'] * $alto);

        $x = $pdf->GetX();
        $y = $pdf->GetY();

        if ($altomax > 170) {
          # code... Si excede del limite de hoja se termina la hoja y...
          $pdf->SetFont($tipoletra, 'B', 7);
          $pdf->SetXY(28.5, 165);
          $pdf->Cell($ancho * 2, $alto,'   FIRMA CHOFER   ', 'T', 0, 'C');
          $pdf->SetXY(98, 165);
          $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, utf8_decode($manifiesto['usuario']), 'T', 0, 'C');

          $pdf->SetXY(172, 165);
          $pdf->Cell($ancho * 2, $alto, '   FIRMA CHOFER   ', 'T', 0, 'C');
          $pdf->SetXY(242, 165);
          $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, utf8_decode($manifiesto['usuario']), 'T', 0, 'C');

          $pdf->Ln();
          $pdf->SetX(98);
          $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, '   FIRMA DESPACHADOR   ', 0, 0, 'C');

          $pdf->SetX(242);
          $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, '   FIRMA DESPACHADOR   ', 0, 0, 'C');
          
          $pdf->Ln();
        if($manifiesto['usuarioaprobador'] > 0){
            $pdf->SetFont($tipoletra, '', 7);
            $pdf->SetXY(9, 172);
            $pdf->Cell($pdf->GetStringWidth('*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado'])), $alto,'*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado']), '0', 0, 'C');
            
            $pdf->SetX(152);
            $pdf->Cell($pdf->GetStringWidth('*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado'])), $alto,'*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado']), '0', 0, 'C');
        }

          $pdf->Ln(4);
          $pdf->SetFont($tipoletra,'B', 8);
          $pdf->SetTextColor(255, 0, 0);
          $pdf->Cell(138, $alto + 1, '   C O M B U S T I B L E   ', '1', 0, 'C');

          $pdf->SetX(152);
          $pdf->Cell(138, $alto + 1, '   C O M B U S T I B L E   ', '1', 0, 'C');
          $pdf->Ln();

          $pdf->SetTextColor(0, 0, 0);
          $pdf->SetFont($tipoletra, 'B', 7);
          $pdf->Cell(15, $alto, '   Fecha   ', '1', 0, 'C');
          $pdf->Cell(19, $alto, utf8_decode('   Estación   '), '1', 0, 'C');
          $pdf->Cell(19, $alto, '   Vendedor   ', '1', 0, 'C');
          $pdf->Cell(15, $alto, '   Firma   ', '1', 0, 'C');

          $pdf->SetX($pdf->GetX() + 2);
          $pdf->Cell(15, $alto, '   Fecha   ', '1', 0, 'C');
          $pdf->Cell(19, $alto, utf8_decode('   Estación   '), '1', 0, 'C');
          $pdf->Cell(19, $alto, '   Vendedor   ', '1', 0, 'C');
          $pdf->Cell(15, $alto, '   Firma   ', '1', 0, 'C');
          
          $pdf->SetX(152);
          $pdf->Cell(15, $alto, '   Fecha   ', '1', 0, 'C');
          $pdf->Cell(19, $alto, utf8_decode('   Estación   '), '1', 0, 'C');
          $pdf->Cell(19, $alto, '   Vendedor   ', '1', 0, 'C');
          $pdf->Cell(15, $alto, '   Firma   ', '1', 0, 'C');

          $pdf->SetX($pdf->GetX() + 2);
          $pdf->Cell(15, $alto, '   Fecha   ', '1', 0, 'C');
          $pdf->Cell(19, $alto, utf8_decode('   Estación   '), '1', 0, 'C');
          $pdf->Cell(19, $alto, '   Vendedor   ', '1', 0, 'C');
          $pdf->Cell(15, $alto, '   Firma   ', '1', 0, 'C');
          $pdf->Ln();

          $contemp = 0;
          $nuevoalto = 1.5 * $alto;
          for ($contemp = 1; $contemp <= 3; $contemp++)
          { 
            $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
            $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
            $pdf->Cell(19, $nuevoalto, utf8_decode('      '), '1', 0, 'C');
            $pdf->Cell(15, $nuevoalto, utf8_decode('      '), '1', 0, 'C');

            $pdf->SetX($pdf->GetX() + 2);
            $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
            $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
            $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
            $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');

            $pdf->SetX(152);
            $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
            $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
            $pdf->Cell(19, $nuevoalto, utf8_decode('      '), '1', 0, 'C');
            $pdf->Cell(15, $nuevoalto, utf8_decode('      '), '1', 0, 'C');

            $pdf->SetX($pdf->GetX() + 2);
            $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
            $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
            $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
            $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
            $pdf->Ln();
          }
          $pdf->SetTextColor(0, 0, 0);
    
    $pdf->SetFont($tipoletra,'',5);
    $pdf->Cell(30, 2,'S/V: Sin viatico              V-:Viatico                  VA-:Aumento de viatico                  -E: Viatico entregado', 0, 0, 'L');
    $pdf->SetX(152);
    $pdf->Cell(30, 2,'S/V: Sin viatico              V-:Viatico                  VA-:Aumento de viatico                  -E: Viatico entregado', 0, 0, 'L');
    
    $pdf->Ln();    
    $pdf->Cell(30, 2, 'S/M: Sin manifiesto      -A: Manifiesto anulado', 0, 0, 'L');
     $pdf->SetX(120);
    $pdf->SetFont($tipoletra, 'B', 8);
    $pdf->Cell($ancho + 8, $alto, utf8_decode('Página ' . $pdf->PageNo() . '/{nb}'), 0, 0, 'C');
    $pdf->SetX(152);
    $pdf->SetFont($tipoletra,'',5);
    $pdf->Cell(30, 2, 'S/M: Sin manifiesto      -A: Manifiesto anulado', 0, 0, 'L');
     $pdf->SetX(264);
    $pdf->SetFont($tipoletra, 'B', 8);
    $pdf->Cell($ancho + 8, $alto, utf8_decode('Página ' . $pdf->PageNo() . '/{nb}'), 0, 0, 'C');

          $pdf->AddPage();

          $xy = $this->CabeceraNuevo($pdf, $manifiesto, $tipoletra, $imagen);
          $x = $xy['x'];
          $y = $xy['y'];

          $pdf->SetXY($x, $y);

          $pdf->SetFont($tipoletra, 'B' , 7);
          $pdf->Cell($ancho, $alto, utf8_decode('Nº G.R.T.'), 1, 0, 'C');
          $pdf->Cell($ancho * 3, $alto, utf8_decode('DESCRIPCIÓN (G.R.R.)'), 1, 0, 'C');
          $pdf->Cell($ancho, $alto, utf8_decode('BULTOS'), 1, 0, 'C');
          $pdf->Cell($ancho, $alto, utf8_decode('KILOS'), 1, 0, 'C');
          $pdf->Cell($ancho - 2, $alto, utf8_decode('EMPRESA'), 1, 0, 'C');

          $pdf->SetX(152);
          $pdf->Cell($ancho, $alto, utf8_decode('Nº G.R.T.'), 1, 0, 'C');
          $pdf->Cell($ancho * 3, $alto, utf8_decode('DESCRIPCIÓN (G.R.R.)'), 1, 0, 'C');
          $pdf->Cell($ancho, $alto, utf8_decode('BULTOS'), 1, 0, 'C');
          $pdf->Cell($ancho, $alto, utf8_decode('KILOS'), 1, 0, 'C');
          $pdf->Cell($ancho - 2, $alto, utf8_decode('EMPRESA'), 1, 0, 'C');
          $pdf->Ln();
        } 
        
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $pdf->SetFont($tipoletra, '', 7);

        $text = utf8_decode($value['guia']);
        $wrap = $pdf->WordWrap($text, $ancho);
        $pdf->MultiCell($ancho, $alto, $wrap['text'], 0, 'C');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        $x = $x + $ancho;
        $pdf->SetXY($x, $y);

        $text = utf8_decode($value['descripcion'] . (($value['observacion'] != '' ? ' / ' . $value['observacion'] : '' )));
        $wrap = $pdf->WordWrap($text, $ancho * 3);
        $pdf->MultiCell($ancho * 3, $alto, $wrap['text'], 0, 'L');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        $x = $x + $ancho * 3;
        $pdf->SetXY($x, $y);

        $pdf->Cell($ancho, $alto, utf8_decode($value['bultos']), 0, 0, 'C');
        $pdf->Cell($ancho, $alto, utf8_decode($value['kilos']), 0, 0, 'C');

        $text = utf8_decode($value['empresa']);
        $wrap = $pdf->WordWrap($text, $ancho);
        $pdf->MultiCell($ancho - 2, $alto, $text, 0, 'L');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        $x = 152;
        $pdf->SetXY($x, $y);
        $text = utf8_decode($value['guia']);
        $wrap = $pdf->WordWrap($text, $ancho);
        $pdf->MultiCell($ancho, $alto, $wrap['text'], 0, 'C');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        $x = $x + $ancho;
        $pdf->SetXY($x, $y);

        $text = utf8_decode($value['descripcion'] . (($value['observacion'] != '' ? ' / ' . $value['observacion'] : '' )));
        $wrap = $pdf->WordWrap($text, $ancho * 3);
        $pdf->MultiCell($ancho * 3, $alto, $wrap['text'], 0, 'L');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        $x = $x + $ancho * 3;
        $pdf->SetXY($x, $y);
        $pdf->Cell($ancho, $alto, utf8_decode($value['bultos']), 0, 0, 'C');
        $pdf->Cell($ancho, $alto, utf8_decode($value['kilos']), 0, 0, 'C');

        $text = utf8_decode($value['empresa']);
        $wrap = $pdf->WordWrap($text, $ancho);
        $pdf->MultiCell($ancho - 2, $alto, utf8_decode($value['empresa']), 0, 'L');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }
      }
    }

    $pdf->SetFont($tipoletra, 'B', 7);
    $pdf->SetXY(28.5, 165);
    $pdf->Cell($ancho * 2, $alto,'   FIRMA CHOFER   ', 'T', 0, 'C');
    $pdf->SetXY(90, 165);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, utf8_decode($manifiesto['usuario']), 'T', 0, 'C');

    $pdf->SetXY(172, 165);
    $pdf->Cell($ancho * 2, $alto, '   FIRMA CHOFER   ', 'T', 0, 'C');
    $pdf->SetXY(234, 165);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, utf8_decode($manifiesto['usuario']), 'T', 0, 'C');
    
    $pdf->Ln();
    $pdf->SetX(90);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, '   FIRMA DESPACHADOR   ', 0, 0, 'C');

    $pdf->SetX(234);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($manifiesto['usuario'])), $alto, '   FIRMA DESPACHADOR   ', 0, 0, 'C');

  $pdf->Ln();
        if($manifiesto['usuarioaprobador'] > 0){
            $pdf->SetFont($tipoletra, '', 7);
            $pdf->SetXY(9, 172);
            $pdf->Cell($pdf->GetStringWidth('*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado'])), $alto,'*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado']), '0', 0, 'C');
            
            $pdf->SetX(152);
            $pdf->Cell($pdf->GetStringWidth('*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado'])), $alto,'*APROBADO POR: '.utf8_decode($manifiesto['nombreaprobado']), '0', 0, 'C');
        }
        
    $pdf->Ln(4);
    $pdf->SetFont($tipoletra,'B', 8);
    $pdf->SetTextColor(255, 0, 0);
    $pdf->Cell(138, $alto + 1, '   C O M B U S T I B L E   ', '1', 0, 'C');

    $pdf->SetX(152);
    $pdf->Cell(138, $alto + 1, '   C O M B U S T I B L E   ', '1', 0, 'C');
    $pdf->Ln();

    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont($tipoletra, 'B', 7);
    $pdf->Cell(15, $alto, '   Fecha   ', '1', 0, 'C');
    $pdf->Cell(19, $alto, utf8_decode('   Estación   '), '1', 0, 'C');
    $pdf->Cell(19, $alto, '   Vendedor   ', '1', 0, 'C');
    $pdf->Cell(15, $alto, '   Firma   ', '1', 0, 'C');

    $pdf->SetX($pdf->GetX() + 2);
    $pdf->Cell(15, $alto, '   Fecha   ', '1', 0, 'C');
    $pdf->Cell(19, $alto, utf8_decode('   Estación   '), '1', 0, 'C');
    $pdf->Cell(19, $alto, '   Vendedor   ', '1', 0, 'C');
    $pdf->Cell(15, $alto, '   Firma   ', '1', 0, 'C');
    
    $pdf->SetX(152);
    $pdf->Cell(15, $alto, '   Fecha   ', '1', 0, 'C');
    $pdf->Cell(19, $alto, utf8_decode('   Estación   '), '1', 0, 'C');
    $pdf->Cell(19, $alto, '   Vendedor   ', '1', 0, 'C');
    $pdf->Cell(15, $alto, '   Firma   ', '1', 0, 'C');

    $pdf->SetX($pdf->GetX() + 2);
    $pdf->Cell(15, $alto, '   Fecha   ', '1', 0, 'C');
    $pdf->Cell(19, $alto, utf8_decode('   Estación   '), '1', 0, 'C');
    $pdf->Cell(19, $alto, '   Vendedor   ', '1', 0, 'C');
    $pdf->Cell(15, $alto, '   Firma   ', '1', 0, 'C');
    $pdf->Ln();

    $contemp = 0;
    $nuevoalto = 1.5 * $alto;
    for ($contemp = 1; $contemp <= 3; $contemp++)
    { 
      $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, utf8_decode('      '), '1', 0, 'C');
      $pdf->Cell(15, $nuevoalto, utf8_decode('      '), '1', 0, 'C');

      $pdf->SetX($pdf->GetX() + 2);
      $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');

      $pdf->SetX(152);
      $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, utf8_decode('      '), '1', 0, 'C');
      $pdf->Cell(15, $nuevoalto, utf8_decode('      '), '1', 0, 'C');

      $pdf->SetX($pdf->GetX() + 2);
      $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Ln();
    }
    
        //$pdf->Ln();
    
    $pdf->SetTextColor(0, 0, 0);
    
    $pdf->SetFont($tipoletra,'',5);
    $pdf->Cell(30, 2,'S/V: Sin viatico              V-:Viatico                  VA-:Aumento de viatico                  -E: Viatico entregado', 0, 0, 'L');
    $pdf->SetX(152);
    $pdf->Cell(30, 2,'S/V: Sin viatico              V-:Viatico                  VA-:Aumento de viatico                  -E: Viatico entregado', 0, 0, 'L');
    
    $pdf->Ln();    
    $pdf->Cell(30, 2, 'S/M: Sin manifiesto      -A: Manifiesto anulado', 0, 0, 'L');
     $pdf->SetX(120);
    $pdf->SetFont($tipoletra, 'B', 8);
    $pdf->Cell($ancho + 8, $alto, utf8_decode('Página ' . $pdf->PageNo() . '/{nb}'), 0, 0, 'C');
    $pdf->SetX(152);
    $pdf->SetFont($tipoletra,'',5);
    $pdf->Cell(30, 2, 'S/M: Sin manifiesto      -A: Manifiesto anulado', 0, 0, 'L');
     $pdf->SetX(264);
    $pdf->SetFont($tipoletra, 'B', 8);
    $pdf->Cell($ancho + 8, $alto, utf8_decode('Página ' . $pdf->PageNo() . '/{nb}'), 0, 0, 'C');

    
    $pdf->SetTitle('Combustibles' . $manifiesto['idmanifiesto']);
    $pdf->Output('I','ManifiestoComb' . $manifiesto['idmanifiesto'] . '.pdf');
  }

  public function generaValeCombustible($combustible)
  {
    $this->tipomanifiesto = 'combustible';
    $tipoletra = 'arial';

    $imagen= BASE_DIR . "image/manifiestos/Manifiesto_Logo.png";
       

    $pdf = new FPDF('L','mm','A4');
    $pdf->AliasNbPages();
    $pdf->SetMargins(8.5, 5);
    $pdf->SetAutoPageBreak(true);

    $pdf->AddPage();

    $ancho = 20;
    $alto = 3;
 
    $this->CabeceraVale($pdf,$combustible,$tipoletra,$imagen);
    $pdf->Ln(5);
    $pdf->SetFont($tipoletra, 'B' , 10);
      $pdf->Cell(120, 4, utf8_decode('VALE DE COMBUSTIBLE Nro.  '.$combustible['idcombustible'] ), 1, 0, 'C');
      $pdf->SetX(152);
      $pdf->Cell(120, 4, utf8_decode('VALE DE COMBUSTIBLE Nro.  '.$combustible['idcombustible']), 1, 0, 'C');
      $pdf->Ln();
    $this->InformacionValeCombustible($pdf,$combustible,$tipoletra,$imagen);
    if($combustible['idmanifiesto'] > 0){
        $this->InformacionManifiestoCombustible($pdf, $combustible, $tipoletra, $imagen);
    }
    
    //detalle

      $pdf->SetFont($tipoletra, 'B' , 7);
      $pdf->Cell($ancho, $alto, utf8_decode('Full'), 1, 0, 'C');
      $pdf->Cell($ancho * 3, $alto, utf8_decode('Cantidad'), 1, 0, 'C');
      
      $pdf->SetX(152);
      $pdf->Cell($ancho, $alto, utf8_decode('Full'), 1, 0, 'C');
      $pdf->Cell($ancho * 3, $alto, utf8_decode('Cantidad'), 1, 0, 'C');
      $pdf->Ln();

      $altomax = 0;
      $saltos = 0;
      $posy_tmp = $pdf->GetY();       
        
        
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $pdf->SetFont($tipoletra, '', 7);

        $text = utf8_decode($combustible['full']);
        $wrap = $pdf->WordWrap($text, $ancho);
        $pdf->MultiCell($ancho, $alto, $wrap['text'], 0, 'C');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        $x = $x + $ancho;
        $pdf->SetXY($x, $y);

        $text = utf8_decode($combustible['cantidad']);
        $wrap = $pdf->WordWrap($text, $ancho * 3);
        $pdf->MultiCell($ancho * 3, $alto, $wrap['text'], 0, 'L');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        $x = $x + $ancho * 3;
        $pdf->SetXY($x, $y);

        $x = 152;
        $pdf->SetXY($x, $y);
        $text = utf8_decode($combustible['full']);
        $wrap = $pdf->WordWrap($text, $ancho);
        $pdf->MultiCell($ancho, $alto, $wrap['text'], 0, 'C');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        $x = $x + $ancho;
        $pdf->SetXY($x, $y);

        $text = utf8_decode($combustible['cantidad']);
        $wrap = $pdf->WordWrap($text, $ancho * 3);
        $pdf->MultiCell($ancho * 3, $alto, $wrap['text'], 0, 'L');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }

        //observacion
    $pdf->SetXY(20, 120);
        $pdf->SetFont($tipoletra, '', 12);
      $pdf->MultiCell($ancho * 5 + 18, $alto*2,utf8_decode('Observación'). ': ' . utf8_decode($combustible['observacion']), 1, 'L');
      

      $pdf->SetXY(152,120);
      $pdf->SetFont($tipoletra, '', 12);
      $pdf->MultiCell($ancho * 5 + 18, $alto*2,utf8_decode('Observación'). ': ' . utf8_decode($combustible['observacion']), 1, 'L');

    $pdf->SetFont($tipoletra, 'B', 7);
    $pdf->SetXY(28.5, 180);
    $pdf->Cell($ancho * 2, $alto,'   FIRMA CHOFER   ', 'T', 0, 'C');
    $pdf->SetXY(98, 180);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($combustible['usuario'])), $alto, utf8_decode($combustible['usuario']), 'T', 0, 'C');

    $pdf->SetXY(172, 180);
    $pdf->Cell($ancho * 2, $alto, '   FIRMA CHOFER   ', 'T', 0, 'C');
    $pdf->SetXY(242, 180);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($combustible['usuario'])), $alto, utf8_decode($combustible['usuario']), 'T', 0, 'C');

    $pdf->Ln();
    $pdf->SetX(98);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($combustible['usuario'])), $alto, '   FIRMA DESPACHADOR   ', 0, 0, 'C');

    $pdf->SetX(242);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($combustible['usuario'])), $alto, '   FIRMA DESPACHADOR   ', 0, 0, 'C');

    $pdf->Ln(4);
    $pdf->SetFont($tipoletra,'B', 8);
    $pdf->SetTextColor(255, 0, 0);
    $pdf->Cell(138, $alto + 1, '   C O M B U S T I B L E   ', '1', 0, 'C');

    $pdf->SetX(152);
    $pdf->Cell(138, $alto + 1, '   C O M B U S T I B L E   ', '1', 0, 'C');
    $pdf->Ln();

    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont($tipoletra, 'B', 7);
    $pdf->Cell(15, $alto, '   Fecha   ', '1', 0, 'C');
    $pdf->Cell(19, $alto, utf8_decode('   Estación   '), '1', 0, 'C');
    $pdf->Cell(19, $alto, '   Vendedor   ', '1', 0, 'C');
    $pdf->Cell(15, $alto, '   Firma   ', '1', 0, 'C');

    $pdf->SetX($pdf->GetX() + 2);
    $pdf->Cell(15, $alto, '   Fecha   ', '1', 0, 'C');
    $pdf->Cell(19, $alto, utf8_decode('   Estación   '), '1', 0, 'C');
    $pdf->Cell(19, $alto, '   Vendedor   ', '1', 0, 'C');
    $pdf->Cell(15, $alto, '   Firma   ', '1', 0, 'C');
    
    $pdf->SetX(152);
    $pdf->Cell(15, $alto, '   Fecha   ', '1', 0, 'C');
    $pdf->Cell(19, $alto, utf8_decode('   Estación   '), '1', 0, 'C');
    $pdf->Cell(19, $alto, '   Vendedor   ', '1', 0, 'C');
    $pdf->Cell(15, $alto, '   Firma   ', '1', 0, 'C');

    $pdf->SetX($pdf->GetX() + 2);
    $pdf->Cell(15, $alto, '   Fecha   ', '1', 0, 'C');
    $pdf->Cell(19, $alto, utf8_decode('   Estación   '), '1', 0, 'C');
    $pdf->Cell(19, $alto, '   Vendedor   ', '1', 0, 'C');
    $pdf->Cell(15, $alto, '   Firma   ', '1', 0, 'C');
    $pdf->Ln();

    $contemp = 0;
    $nuevoalto = 1.5 * $alto;
    for ($contemp = 1; $contemp <= 3; $contemp++)
    { 
      $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, utf8_decode('      '), '1', 0, 'C');
      $pdf->Cell(15, $nuevoalto, utf8_decode('      '), '1', 0, 'C');

      $pdf->SetX($pdf->GetX() + 2);
      $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');

      $pdf->SetX(152);
      $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, utf8_decode('      '), '1', 0, 'C');
      $pdf->Cell(15, $nuevoalto, utf8_decode('      '), '1', 0, 'C');

      $pdf->SetX($pdf->GetX() + 2);
      $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(19, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Cell(15, $nuevoalto, '      ', '1', 0, 'C');
      $pdf->Ln();
    }
    
    $pdf->SetTitle('Combustibles' . $combustible['idcombustible']);
    $pdf->Output('I','Combustibles' . $combustible['idcombustible'] . '.pdf');
  }
  
  public function CabeceraVale($pdf,$combustible,$tipoletra,$imagen){
    $ancho = 50;
      $alto = 2.5;

      $pdf->Image($imagen, null, null, 20, 10);
      $pdf->SetXY(152, 5);
      $pdf->Image($imagen, null, null, 20, 10);
      
      if(isset($combustible['qr'])){
          $pdf->SetXY(120, 5);
            $pdf->Image($combustible['qr'], null, null, 20,20);
            $pdf->SetXY(264, 5);
            $pdf->Image($combustible['qr'], null, null, 20,20);
        }

      $pdf->SetXY(30, 6);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'TRANSPORTES HAGEMSA S.A.C.', 0, 0, 'L');

      $pdf->SetXY(173.5, 6);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'TRANSPORTES HAGEMSA S.A.C.', 0, 0, 'L');

      $pdf->Ln();
      $pdf->SetX(30);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'RUC: 20371332210', 0, 0, 'L');

      $pdf->SetX(173.5);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'RUC: 20371332210', 0, 0, 'L');

      $pdf->Ln();
      $pdf->SetX(30);
      $pdf->SetFont($tipoletra, '', 7);
      $pdf->Cell($ancho, $alto, utf8_decode('Av. Perú C-32 Lte.3 A.H. Semi-Rural - Pachacutec'), 0, 0, 'L');

      $pdf->SetX(173.5);
      $pdf->SetFont($tipoletra, '', 7);
      $pdf->Cell($ancho, $alto, utf8_decode('Av. Perú C-32 Lte.3 A.H. Semi-Rural - Pachacutec'), 0, 0, 'L');

      $pdf->Ln();
      $pdf->SetX(30);
      $pdf->Cell($ancho, $alto, utf8_decode('Cerro Colorado - AREQUIPA'), 0, 0, 'L');

      $pdf->SetX(173.5);
      $pdf->Cell($ancho, $alto, utf8_decode('Cerro Colorado - AREQUIPA'), 0, 0, 'L');
      
      $pdf->Ln();
      $pdf->SetX(30);
      $pdf->Cell($ancho, $alto, utf8_decode('Tel: 446060 - Fax: 445999'), 0, 0, 'L');

      $pdf->SetX(173.5);
      $pdf->Cell($ancho, $alto, utf8_decode('Tel: 446060 - Fax: 445999'), 0, 0, 'L');

      $pdf->Ln();
      $pdf->SetX(30);
      $pdf->Cell($ancho, $alto, utf8_decode('Cel: 959528778'), 0, 0, 'L');
      
      $pdf->SetX(173.5);
      $pdf->Cell($ancho, $alto, utf8_decode('Cel: 959528778'), 0, 0, 'L');
      $pdf->Ln(7);
  }

public function InformacionValeViatico($pdf,$combustible,$tipoletra,$imagen)
  {
      $pdf->Ln(3);
      $ancho = 30;
      $alto = 3;
      $separacion = 9;
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'Fecha Inicio', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->Cell($ancho, $alto, ': ' . $combustible['fechasolicitud'], 0, 0, 'L');
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'Fecha Fin', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->Cell($ancho, $alto, ': ' . $combustible['fechafinviatico'], 0, 0, 'L');
      $pdf->SetX($pdf->GetX() + $separacion);
      
      $pdf->SetX(152);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'Fecha', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->Cell($ancho, $alto, ': ' . $combustible['fechasolicitud'], 0, 0, 'L');
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'Fecha Fin', 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
      $pdf->Cell($ancho, $alto, ': ' . $combustible['fechafinviatico'], 0, 0, 'L');
      $pdf->SetX($pdf->GetX() + $separacion);
      $pdf->Ln();
      
      $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell($ancho, $alto, 'Ruta:', 0, 0, 'L');

        $pdf->SetX(152);
        $pdf->Cell($ancho, $alto, 'Ruta:', 0, 0, 'L');

        $pdf->Ln();
        $pdf->SetFont($tipoletra, '', 8);

          $pdf->Cell(138, $alto, utf8_decode($combustible['nombreruta']), 0, 0, 'L');
          $pdf->SetX(152);
          $pdf->Cell(138, $alto, utf8_decode($combustible['nombreruta']), 0, 0, 'L');

        
        $pdf->Ln();



      if (isset($combustible['operador'])) {
        $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell($ancho, $alto, 'Operadores:', 0, 0, 'L');

        $pdf->SetX(152);
        $pdf->Cell($ancho, $alto, 'Operadores:', 0, 0, 'L');

        $pdf->Ln();
        $pdf->SetFont($tipoletra, '', 8);

          $pdf->Cell(138, $alto, utf8_decode('DNI: ' . $combustible['operador']['numerodocumento'] . ' - ' . $combustible['operador']['nombres'] . ' ' . $combustible['operador']['apellidos'] . ' - Brev: ' . $combustible['operador']['brevete'] . ' - ' . $combustible['operador']['cargo']), 0, 0, 'L');
          $pdf->SetX(152);
          $pdf->Cell(138, $alto, utf8_decode('DNI: ' . $combustible['operador']['numerodocumento'] . ' - ' . $combustible['operador']['nombres'] . ' ' . $combustible['operador']['apellidos'] . ' - Brev: ' . $combustible['operador']['brevete'] . ' - ' . $combustible['operador']['cargo']), 0, 0, 'L');

        
        $pdf->Ln();
      }

      if (isset($combustible['vehiculo'])) {
        $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell($ancho, $alto, utf8_decode('Vehículo:'), 0, 0, 'L');
        $pdf->SetX(152);
        $pdf->Cell($ancho, $alto, utf8_decode('Vehículo:'), 0, 0, 'L');

        $pdf->Ln();
        $pdf->SetFont($tipoletra, '', 8.5);
        $textounidad = '';
            foreach($combustible['vehiculo'] as $key => $valor){
                $textounidad .= $valor['placa'] . ' - '. $valor['descripcioncarroceria'] . ' - '. $valor['eje'] . ' | ';
                
            }
          $pdf->Cell(138, $alto, utf8_decode($textounidad), 0, 0, 'L');
          $pdf->SetX(152);
          $pdf->Cell(138, $alto, utf8_decode($textounidad), 0, 0, 'L');
      }
      return array("x" => $pdf->GetX(), "y" => $pdf->GetY());
  }

  public function InformacionValeCombustible($pdf,$combustible,$tipoletra,$imagen)
  {
      $pdf->Ln(3);
      $ancho = 30;
      $alto = 3;
      $separacion = 9;
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, 'Fecha', 0, 0, 'L');
      $pdf->Cell($ancho, $alto, ': ' . $combustible['fechasolicitud'], 0, 0, 'L');
      $pdf->SetX($pdf->GetX() + $separacion);
      
      $pdf->SetX(152);
      $pdf->Cell($ancho, $alto, 'Fecha', 0, 0, 'L');
      $pdf->Cell($ancho, $alto, ': ' . $combustible['fechasolicitud'], 0, 0, 'L');
      $pdf->SetX($pdf->GetX() + $separacion);
      $pdf->Ln();
      
      $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell($ancho, $alto, 'Ruta:', 0, 0, 'L');

        $pdf->SetX(152);
        $pdf->Cell($ancho, $alto, 'Ruta:', 0, 0, 'L');

        $pdf->Ln();
        $pdf->SetFont($tipoletra, '', 8);

          $pdf->Cell(138, $alto, utf8_decode($combustible['nombreruta']), 0, 0, 'L');
          $pdf->SetX(152);
          $pdf->Cell(138, $alto, utf8_decode($combustible['nombreruta']), 0, 0, 'L');

        
        $pdf->Ln();



      if (isset($combustible['operador'])) {
        $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell($ancho, $alto, 'Operadores:', 0, 0, 'L');

        $pdf->SetX(152);
        $pdf->Cell($ancho, $alto, 'Operadores:', 0, 0, 'L');

        $pdf->Ln();
        $pdf->SetFont($tipoletra, '', 8);
          $pdf->Cell(138, $alto, utf8_decode('DNI: ' . $combustible['operador']['numerodocumento'] . ' - ' . $combustible['operador']['nombres'] . ' ' . $combustible['operador']['apellidos'] . ' - Brev: ' . $combustible['operador']['brevete'] . ' - ' . $combustible['operador']['cargo']), 0, 0, 'L');
          $pdf->SetX(152);
          $pdf->Cell(138, $alto, utf8_decode('DNI: ' . $combustible['operador']['numerodocumento'] . ' - ' . $combustible['operador']['nombres'] . ' ' . $combustible['operador']['apellidos'] . ' - Brev: ' . $combustible['operador']['brevete'] . ' - ' . $combustible['operador']['cargo']), 0, 0, 'L');

        
        $pdf->Ln();
      }

      if (isset($combustible['vehiculo'])) {
        $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell($ancho, $alto, utf8_decode('Vehículo:'), 0, 0, 'L');
        $pdf->SetX(152);
        $pdf->Cell($ancho, $alto, utf8_decode('Vehículo:'), 0, 0, 'L');

        $pdf->Ln();
        $pdf->SetFont($tipoletra, '', 8.5);
        $pdf->Cell(138, $alto, utf8_decode($combustible['vehiculo']['placa'].' - '.$combustible['vehiculo']['descripcioncarroceria'].' - '.$combustible['vehiculo']['eje']), 0, 0, 'L');
          $pdf->SetX(152);
          $pdf->Cell(138, $alto, utf8_decode($combustible['vehiculo']['placa'].' - '.$combustible['vehiculo']['descripcioncarroceria'].' - '.$combustible['vehiculo']['eje']), 0, 0, 'L');
          $pdf->Ln();
        
      }
      $pdf->Ln(1);
      
      return array("x" => $pdf->GetX(), "y" => $pdf->GetY());
  }

  public function InformacionManifiesto($pdf, $manifiesto, $tipoletra, $imagen){
    $pdf->Ln();

      $ancho = 20;
      $alto = 3;
      $separacion = 9;
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho*1.6, $alto, utf8_decode('Manifiesto Asignado Nº: '), 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
            $pdf->Cell($ancho*2, $alto,' '.$manifiesto['idmanifiesto'], 0, 0, 'L');
        $pdf->SetFont($tipoletra, 'B', 8);
            $pdf->Cell($ancho*1.1, $alto,utf8_decode('Cuenta Servicio: '), 0, 0, 'L');
        $pdf->SetFont($tipoletra, '', 8);
            $pdf->Cell($ancho, $alto,' '.  $manifiesto['manifiesto'][0]['cuenta'], 0, 0, 'L');
      
      $pdf->SetX(152);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho*1.6, $alto, utf8_decode('Manifiesto Asignado Nº: '), 0, 0, 'L');
      $pdf->SetFont($tipoletra, '', 8);
            $pdf->Cell($ancho*2, $alto,' '. $manifiesto['idmanifiesto'], 0, 0, 'L');
            $pdf->SetFont($tipoletra, 'B', 8);
            $pdf->Cell($ancho*1.1, $alto,utf8_decode('Cuenta Servicio: '), 0, 0, 'L');
            $pdf->SetFont($tipoletra, '', 8);
            $pdf->Cell($ancho, $alto,' '. $manifiesto['manifiesto'][0]['cuenta'], 0, 0, 'L');
      
      $pdf->Ln(3);
  }
  
  public function InformacionManifiestoCombustible($pdf, $manifiesto, $tipoletra, $imagen){
    $pdf->Ln(1);

      $ancho = 40;
      $alto = 3;
      $separacion = 9;
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, utf8_decode('MANIFIESTO ASIGNADO Nº '), 0, 0, 'L');
            $pdf->Cell($ancho, $alto, ' : ' . $manifiesto['idmanifiesto'], 0, 0, 'L');
      
      $pdf->SetX(152);
      $pdf->Cell($ancho, $alto, utf8_decode('MANIFIESTO ASIGNADO Nº'), 0, 0, 'L');
            $pdf->Cell($ancho, $alto, ' : ' . $manifiesto['idmanifiesto'], 0, 0, 'L');
      $pdf->Ln(3);
      
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho, $alto, utf8_decode('CUENTA SERVICIO '), 0, 0, 'L');
            $pdf->Cell($ancho, $alto, ' : ' . $manifiesto['manifiesto']['cuenta'], 0, 0, 'L');
      
      $pdf->SetX(152);
      $pdf->Cell($ancho, $alto, utf8_decode('CUENTA SERVICIO '), 0, 0, 'L');
        $pdf->Cell($ancho, $alto, ' : ' . $manifiesto['manifiesto']['cuenta'], 0, 0, 'L');
      $pdf->Ln(3);

      $posy = $pdf->GetY();
      $pdf->SetFont($tipoletra, '', 5.5);
      $alto1 = 2;
      foreach ($manifiesto['operador_movimientos'] as $key => $value) {
        $pdf->Cell(10, $alto1, $value['idmanifiesto'], 0, 0, 'L');
        $pdf->Cell(15, $alto1, substr($value['fechamanifiesto'], 0, 10), 0, 0, 'L');
        $pdf->Cell(15, $alto1, $value['horasalida'], 0, 0, 'L');
        $pdf->Cell(45, $alto1, substr($value['nombreruta'], 0, 30), 0, 'L');
        // $pdf->SetXY(93.5, $pdf->GetY() - $alto1);
        $pdf->Cell(25, $alto1, substr($value['tiposervicio'], 0 , 18), 0, 0, 'L');
        $pdf->Cell(33, $alto1, utf8_decode(substr($value['viatico'], 0, 25)), 0, 0, 'L');
        
        // $text = substr($value['viatico'], 0, 30);
        // $wrap = $pdf->WordWrap($text, 33);
        // $pdf->SetXY(152, ($wrap['count'] > 1) ? $pdf->GetY() - $alto1 * $wrap['count'] : $pdf->GetY() - $alto1);
        $pdf->SetX(152);
        $pdf->Cell(10, $alto1, $value['idmanifiesto'], 0, 0, 'L');
        $pdf->Cell(15, $alto1, substr($value['fechamanifiesto'], 0, 10), 0, 0, 'L');
        $pdf->Cell(15, $alto1, $value['horasalida'], 0, 0, 'L');
        $pdf->Cell(45, $alto1, substr($value['nombreruta'], 0, 30), 0, 0, 'L');
        // $pdf->SetXY(237, $pdf->GetY() - $alto1);
        $pdf->Cell(25, $alto1, substr($value['tiposervicio'], 0, 18), 0, 0, 'L');
        $pdf->Cell(33, $alto1, utf8_decode(substr($value['viatico'], 0, 25)), 0, 0, 'L');
        $pdf->Ln();

        $posy += $alto1;
      }
      $pdf->SetXY(8.5, $posy);
  }


  public function generaViatico($viatico)
  {
    $this->tipomanifiesto = 'combustible';
    $tipoletra = 'arial';

    $imagen= BASE_DIR . "image/manifiestos/Manifiesto_Logo.png";
       

    $pdf = new FPDF('L','mm','A4');
    $pdf->AliasNbPages();
    $pdf->SetMargins(8.5, 5);
    $pdf->SetAutoPageBreak(true);

    $pdf->AddPage();

    $ancho = 20;
    $alto = 3;
 
    $this->CabeceraVale($pdf,$viatico,$tipoletra,$imagen);

    $posy = $pdf->GetY();
    $pdf->SetFont($tipoletra,'',6);
    $alto1 = 2;
        foreach ($viatico['operador_movimientos'] as $key => $value) {
            $numeroviatico = '';
          if(is_null($value['CODIGO']) ){ 
              $numeroviatico = 'S/V';
              
          }else{
                  if($value['estadoviatico']==3 || $value['estadoviatico']==4){ 
                      $numeroviatico = $value['CODIGO'].'-E';
                  }else{
                      $numeroviatico = $value['CODIGO'];
                  }
            }
            $pdf->Cell(12, $alto1, $numeroviatico , 0, 0, 'L');
            $numeromanifiesto ='';
            if(is_null($value['idmanifiesto'])){
                $numeromanifiesto ='S/M';
                
            }else{
                if($value['estadomanifiesto']==0){ 
                    $numeromanifiesto =$value['idmanifiesto'] .'-A';
                    
                }else{ 
                    $numeromanifiesto =$value['idmanifiesto'];
                }
            } 
            
            
            
            $pdf->Cell(10, $alto1, $numeromanifiesto , 0, 0, 'L');
            $pdf->Cell(13, $alto1, substr($value['fechasolicitud'], 0, 10), 0, 0, 'L');
            $pdf->Cell(12, $alto1, $value['horasalida'], 0, 0, 'L');
            $pdf->Cell(45, $alto1, substr($value['nombreruta'], 0, 30), 0, 'L');
            // $pdf->SetXY(93.5, $pdf->GetY() - $alto1);
            $pdf->Cell(15, $alto1, substr($value['tiporecurso'], 0 , 18), 0, 0, 'L');
            $pdf->Cell(33, $alto1, utf8_decode(substr($value['observacion'], 0, 25)), 0, 0, 'L');
            
            // $text = substr($value['viatico'], 0, 30);
            // $wrap = $pdf->WordWrap($text, 33);
            // $pdf->SetXY(152, ($wrap['count'] > 1) ? $pdf->GetY() - $alto1 * $wrap['count'] : $pdf->GetY() - $alto1);
            $pdf->SetX(152);
            $pdf->Cell(12, $alto1, $numeroviatico , 0, 0, 'L');
            $pdf->Cell(10, $alto1, $numeromanifiesto , 0, 0, 'L');
            $pdf->Cell(13, $alto1, substr($value['fechasolicitud'], 0, 10), 0, 0, 'L');
            $pdf->Cell(12, $alto1, $value['horasalida'], 0, 0, 'L');
            $pdf->Cell(45, $alto1, substr($value['nombreruta'], 0, 30), 0, 0, 'L');
            // $pdf->SetXY(237, $pdf->GetY() - $alto1);
            $pdf->Cell(15, $alto1, substr($value['tiporecurso'], 0, 18), 0, 0, 'L');
            $pdf->Cell(33, $alto1, utf8_decode(substr($value['observacion'], 0, 25)), 0, 0, 'L');
            $pdf->Ln();
    
            $posy += $alto1;
        }

    $pdf->Ln(5);
    $pdf->SetFont($tipoletra, 'B' , 10);
      $pdf->Cell(130, 4, utf8_decode('VIATICO Nro. '.$viatico['idviatico']. (($viatico['idmanifiesto'] > 0)? ' (DE MANIFIESTO '.$viatico['idmanifiesto'].')':' (SIN MANIFIESTO)'). (($viatico['aumento'] > 0)? ' - AUMENTO':' ')  ), 1, 0, 'C');
      $pdf->SetX(152);
      $pdf->Cell(130, 4, utf8_decode('VIATICO Nro.  '.$viatico['idviatico']. (($viatico['idmanifiesto'] > 0)? ' (DE MANIFIESTO '.$viatico['idmanifiesto'].')':' (SIN MANIFIESTO)'). (($viatico['aumento'] > 0)? ' - AUMENTO':' ') ), 1, 0, 'C');
      $pdf->Ln();
    $this->InformacionValeViatico($pdf,$viatico,$tipoletra,$imagen);
    if($viatico['idmanifiesto'] > 0){
        $this->InformacionManifiesto($pdf, $viatico, $tipoletra, $imagen);
    }

    $pdf->Ln(2);
    //detalle

      $pdf->SetFont($tipoletra, 'B' , 8);
      $pdf->Cell($ancho * 1, $alto, utf8_decode('Dia / Cant'), 1, 0, 'C');
      $pdf->Cell($ancho * 3.5, $alto, utf8_decode('Concepto'), 1, 0, 'C');
      $pdf->Cell($ancho * 1, $alto, utf8_decode('Monto'), 1, 0, 'C');
      $pdf->Cell($ancho * 1, $alto, utf8_decode('SubTotal'), 1, 0, 'C');
      
      $pdf->SetX(152);
      $pdf->Cell($ancho * 1, $alto, utf8_decode('Dia / Cant'), 1, 0, 'C');
      $pdf->Cell($ancho * 3.5, $alto, utf8_decode('Concepto'), 1, 0, 'C');
      $pdf->Cell($ancho * 1, $alto, utf8_decode('Monto'), 1, 0, 'C');
      $pdf->Cell($ancho * 1, $alto, utf8_decode('SubTotal'), 1, 0, 'C');
      $pdf->Ln();


foreach ($viatico['detalle'] as $key => $value) {
    $pdf->Ln();
$pdf->SetFont($tipoletra, '' , 8);
      $altomax = 0;
      $saltos = 0;
      $posy_tmp = $pdf->GetY();       
        
        
        $x = 8;
        $y = $pdf->GetY();
        $pdf->SetXY($x, $y);

        $pdf->Cell($ancho*1, $alto, utf8_decode($value['diascantidad']), 0, 0, 'C');
        $text = utf8_decode($value['descripcion']);
        $wrap = $pdf->WordWrap($text, $ancho * 3.5);
        $pdf->MultiCell($ancho*3.5, $alto, $wrap['text'], 0, 'L');
        
        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }
        
        $x = $x + $ancho * 4.5;
        $pdf->SetXY($x, $y);
                $pdf->Cell($ancho*1, $alto, utf8_decode($value['monto']), 0, 0, 'C');
        $pdf->Cell($ancho*1, $alto, utf8_decode($value['subtotal']), 0, 0, 'C');
        
        $x = $x + $ancho * 1;
        $pdf->SetXY($x, $y);

        $x = 152;
        $pdf->SetXY($x, $y);

$pdf->Cell($ancho*1, $alto, utf8_decode($value['diascantidad']), 0, 0, 'C');
        $text = utf8_decode($value['descripcion']);
        $wrap = $pdf->WordWrap($text, $ancho*3.5);
        $pdf->MultiCell($ancho*3.5, $alto, $wrap['text'], 0, 'L');

        if ($wrap["count"] > $saltos) {
          $saltos = $wrap["count"];
          $posy_tmp = $pdf->GetY();
        }
        $x = $x + $ancho * 4.5;
        $pdf->SetXY($x, $y);
                $pdf->Cell($ancho*1, $alto, utf8_decode($value['monto']), 0, 0, 'C');
        $pdf->Cell($ancho*1, $alto, utf8_decode($value['subtotal']), 0, 0, 'C');

    }
    //total
    
    $x = 8;
        $y = $pdf->GetY();
        $pdf->SetXY($x, $y);

    $pdf->Ln();
    $pdf->Ln();
        $pdf->Cell($ancho*4.5, $alto, utf8_decode(''), 0, 0, 'C');
        $pdf->Cell($ancho*1, $alto, utf8_decode('Total'), 1, 0, 'C');
        $pdf->Cell($ancho*1, $alto, utf8_decode($viatico['monto']), 1, 0, 'C');
        
    $x = 152;
    $y = $pdf->GetY();
        $pdf->SetXY($x, $y);
        $pdf->Cell($ancho*4.5, $alto, utf8_decode(''), 0, 0, 'C');
        $pdf->Cell($ancho*1, $alto, utf8_decode('Total'), 1, 0, 'C');
        $pdf->Cell($ancho*1, $alto, utf8_decode($viatico['monto']), 1, 0, 'C');
        
        
    $pdf->SetFont($tipoletra, 'B' , 10);
    $x = 8;
    $y = $pdf->GetY();
    $pdf->SetXY($x, $y);
    $pdf->Ln();
    $pdf->Cell($ancho*6, $alto*2,$viatico['numeroletras'] , 0, 0, 'C');
    
    $x = 152;
    $y = $pdf->GetY();
    $pdf->SetXY($x, $y);
    $pdf->Cell($ancho*6, $alto*2,$viatico['numeroletras'] , 0, 0, 'C');
    
    //observacion
    $pdf->SetXY(20, 105);
        $pdf->SetFont($tipoletra, '', 9);
      $pdf->MultiCell($ancho * 5 + 18, $alto*2,utf8_decode('Observación'). ': ' . utf8_decode($viatico['observacion']), 0, 'L');
      

      $pdf->SetXY(152,105);
      $pdf->SetFont($tipoletra, '', 9);
      $pdf->MultiCell($ancho * 5 + 18, $alto*2,utf8_decode('Observación'). ': ' . utf8_decode($viatico['observacion']), 0, 'L');
      
      $pdf->Ln();
      
      //observacion de aprobacion
    $pdf->SetXY(20,130);
        $pdf->SetFont($tipoletra, 'B', 10);
      $pdf->MultiCell($ancho * 5 + 18, $alto*2,utf8_decode('Observación de aprobación'). ': ' . utf8_decode($viatico['mensajeconfirma']), 1, 'L');
    
    $pdf->SetXY(152,130);
        $pdf->SetFont($tipoletra, '', 10);
      $pdf->MultiCell($ancho * 5 + 18, $alto*2,utf8_decode('Observación de aprobación'). ': ' . utf8_decode($viatico['mensajeconfirma']), 1, 'L');
    

    $pdf->SetFont($tipoletra, 'B', 7);
    $pdf->SetXY(28.5, 180);
    $pdf->Cell($ancho * 2, $alto,'   FIRMA CHOFER   ', 'T', 0, 'C');
    $pdf->SetXY(98, 180);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($viatico['usuario'])), $alto, utf8_decode($viatico['usuario']), 'T', 0, 'C');

    $pdf->SetXY(172, 180);
    $pdf->Cell($ancho * 2, $alto, '   FIRMA CHOFER   ', 'T', 0, 'C');
    $pdf->SetXY(242, 180);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($viatico['usuario'])), $alto, utf8_decode($viatico['usuario']), 'T', 0, 'C');

    $pdf->Ln();
    $pdf->SetX(98);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($viatico['usuario'])), $alto, '   FIRMA DESPACHADOR   ', 0, 0, 'C');

    $pdf->SetX(242);
    $pdf->Cell($pdf->GetStringWidth(utf8_decode($viatico['usuario'])), $alto, '   FIRMA DESPACHADOR   ', 0, 0, 'C');

    if($viatico['usuarioconfirma'] > 0){
    $pdf->SetFont($tipoletra, '', 7);
    $pdf->SetXY(9, 187);
    $pdf->Cell($pdf->GetStringWidth('*APROBADO POR: '.utf8_decode($viatico['nombreconfirma'])), $alto,'*APROBADO POR: '.utf8_decode($viatico['nombreconfirma']), '0', 0, 'C');
    
    $pdf->SetX(152);
    $pdf->Cell($pdf->GetStringWidth('*APROBADO POR: '.utf8_decode($viatico['nombreconfirma'])), $alto,'*APROBADO POR: '.utf8_decode($viatico['nombreconfirma']), '0', 0, 'C');
}
    $pdf->SetY(190);
    $pdf->SetFont($tipoletra,'B', 8);
    $pdf->SetTextColor(255, 0, 0);
    $pdf->Cell(138, $alto + 1, '   V I A T I C O   ', '1', 0, 'C');

    $pdf->SetX(152);
    $pdf->Cell(138, $alto + 1, '   V I A T I C O   ', '1', 0, 'C');
    
    $pdf->Ln(6);
    
    $pdf->SetTextColor(0, 0, 0);
    
    $pdf->SetFont($tipoletra,'',5);
    $pdf->Cell(30, 2,'S/V: Sin viatico              V-:Viatico                  VA-:Aumento de viatico              -E: Viatico entregado', 0, 0, 'L');
    $pdf->SetX(152);
    $pdf->Cell(30, 2,'S/V: Sin viatico              V-:Viatico                  VA-:Aumento de viatico              -E: Viatico entregado', 0, 0, 'L');
    
          
    
    $pdf->Ln();    
    $pdf->Cell(30, 2, 'S/M: Sin manifiesto      -A: Manifiesto anulado', 0, 0, 'L');
    
    $pdf->SetX(120);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho + 8, $alto, utf8_decode('Página ' . $pdf->PageNo() . '/{nb}'), 0, 0, 'C');
      
    $pdf->SetX(152);
    $pdf->SetFont($tipoletra,'',5);
    $pdf->Cell(30, 2, 'S/M: Sin manifiesto      -A: Manifiesto anulado', 0, 0, 'L');
    
    $pdf->SetX(264);
      $pdf->SetFont($tipoletra, 'B', 8);
      $pdf->Cell($ancho + 8, $alto, utf8_decode('Página ' . $pdf->PageNo() . '/{nb}'), 0, 0, 'C');


    
    $pdf->SetTitle('Viaticos' . $viatico['idviatico']);
    $pdf->Output('I','Viaticos' . $viatico['idviatico'] . '.pdf');
  }


}