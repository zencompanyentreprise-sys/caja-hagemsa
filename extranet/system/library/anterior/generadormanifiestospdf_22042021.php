<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

require_once __DIR__ .'/fpdf181/fpdf.php';

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
//require_once __DIR__ .'/PHPExcel.php';



class GeneradorManifiestosPdf extends FPDF {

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
        $pdf->Cell($ancho,$alto,'MANIFIESTO',0,0,'C');
        $pdf->Ln();
        $pdf->Cell($ancho,$alto,utf8_decode('Nº ' . $manifiesto['idmanifiesto']),0,0,'C');
        $pdf->Ln(13);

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
    
    $pdf->SetTitle('Combustibles' . $manifiesto['idmanifiesto']);
    $pdf->Output('I','ManifiestoComb' . $manifiesto['idmanifiesto'] . '.pdf');
    }
}