<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

require_once __DIR__ .'/fpdf181/fpdf.php';

//require_once __DIR__ . '/PHPExcel/IOFactory.php';
//require_once __DIR__ .'/PHPExcel.php';

class GeneradorSolicitudServicioPdf {

    public function generaSolicitudServicio($solicitudservicio)
    {
        // echo "<pre>";
        // print_r($solicitudservicio);
        // echo "<pre>";
        // die();
        $tipoletra = 'arial';
        // $tamañoletra = 10;

        // $imagen= BASE_DIR . "image/manifiestos/Manifiesto_Logo.png";
        $imagen= BASE_DIR . "image/logo/HAGEMSA_Logo.png";
           

        $pdf = new FPDF('P','mm','A4');
        $pdf->SetMargins(13,5,8);
        $pdf->SetAutoPageBreak(false);

        $pdf->AddPage();
        
        $ancho=65;
        $alto=3.5;

        $pdf->Image($imagen,null,null,40,20);
        $pdf->SetXY(55,5);
        $pdf->SetFont($tipoletra,'B',8);
        $pdf->Cell($ancho,$alto,'TRANSPORTES HAGEMSA S.A.C.',0,0,'L');
        $pdf->Ln();
        $pdf->SetX(55);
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

        $pdf->Ln(2);

        $ancho=0;
        $alto=6;
        $pdf->SetFont($tipoletra,'B',16);
        $pdf->Cell($ancho,$alto,'SOLICITUD DE SERVICIO',0,0,'C');
        $pdf->Ln();
        $pdf->Cell($ancho,$alto,utf8_decode('Nº S-' . $solicitudservicio['idsolicitudservicio']),0,0,'C');
        $pdf->Ln(8);

        $ancho=30;
        $alto=4.3;
        $separacion=8;
        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,'Fecha',0,0,'L');
        $pdf->Cell( $pdf->GetStringWidth($solicitudservicio['fechasolicitud']) ,$alto, ': ' . $solicitudservicio['fechasolicitud'],0,0,'L');
        $pdf->SetX($pdf->GetX() + $separacion);
        $pdf->Cell(10 ,$alto,'Hora',0,0,'L');
        $pdf->Cell(5      ,$alto, ': ' . $solicitudservicio['horasalida'] . ' horas',0,0,'L');
        $pdf->Ln();

        $pdf->Cell($ancho ,$alto,'Ruta',0,0,'L');
        $pdf->Cell(5      ,$alto, ': ' . utf8_decode($solicitudservicio['nombreruta']),0,0,'L');
        $pdf->Ln();

        
        $pdf->Cell($ancho ,$alto,'Tipo Servicio',0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->Cell( $pdf->GetStringWidth($solicitudservicio['tiposervicio']) ,$alto, ': ' . utf8_decode($solicitudservicio['tiposervicio']),0,0,'L');
        $pdf->Ln();

        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,'Cuenta Servicio',0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->Cell( $pdf->GetStringWidth($solicitudservicio['cuentaservicio']) ,$alto, ': ' . $solicitudservicio['cuentaservicio'],0,0,'L');
        $pdf->Ln();

        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,utf8_decode('Viáticos'),0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->MultiCell( 0 ,$alto, ': ' . utf8_decode($solicitudservicio['viatico']),0,'L');
        // $pdf->Cell( 0 ,$alto, ': ' . utf8_decode($solicitudservicio['viatico']),0,0,'L');
        // $pdf->Ln();
        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,'Combustibles',0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->Cell( 0 ,$alto, ': ' . utf8_decode($solicitudservicio['combustible']),0,0,'L');
        $pdf->Ln();
        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,utf8_decode('Observación'),0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->MultiCell(0     ,$alto, ': ' . utf8_decode($solicitudservicio['observacion']),0,'L');
        // $pdf->Cell( 0 ,$alto, ': ' . utf8_decode($solicitudservicio['observacion']),0,0,'L');
        // $pdf->Ln();

        if ($solicitudservicio['idempleado'] > 0) {
            # code...
            $pdf->Ln(2);
            $pdf->SetFont($tipoletra,'B',11);
            $pdf->Cell( 0,$alto,'Operadores:',0,0,'L');
            $pdf->Ln();
            $pdf->SetFont($tipoletra,'',10);
            $pdf->Cell( 0,$alto, utf8_decode('DNI: ' . $solicitudservicio['documentoempleado'] . ' - ' . $solicitudservicio['datosempleado'] . ' - ' . $solicitudservicio['cargoempleado']) ,0,0,'L');
            $pdf->Ln();
        }


        if ($solicitudservicio['idvehiculo'] > 0) {
            # code...
            $pdf->SetFont($tipoletra,'B',11);
            $pdf->Cell( 0,$alto,utf8_decode('Vehículo:'),0,0,'L');
            $pdf->Ln();
            $pdf->SetFont($tipoletra,'B',12);
            $pdf->Cell( 0,$alto, utf8_decode($solicitudservicio['placa'] . ' | ' . $solicitudservicio['carroceria'] . ' - Ejes: ' . $solicitudservicio['eje']) ,0,0,'L');
            $pdf->Ln();
        }

        // $pdf->Ln(5);

        $pdf->SetFont($tipoletra,'B',9);
        $pdf->SetXY(100,280);
        $pdf->Cell(40  ,$alto,'   FIRMA CHOFER   ','T',0,'C');
        $pdf->SetXY(150,280);
        $pdf->Cell( $pdf->GetStringWidth(utf8_decode($solicitudservicio['usuario'])) ,$alto,utf8_decode($solicitudservicio['usuario']),'T',0,'C');
        $pdf->SetXY(150,280 + $alto);
        $pdf->Cell( $pdf->GetStringWidth(utf8_decode($solicitudservicio['usuario'])) ,$alto,'   FIRMA SOLICITANTE   ',0,0,'C');

        $pdf->SetTitle('Solicitud-' . $solicitudservicio['idsolicitudservicio']);
        $pdf->Output('I','Solicitud-' . $solicitudservicio['idsolicitudservicio'] . '.pdf');
    }

    public function generaSolicitudServicioCombustible($solicitudservicio)
    {

        // echo "<pre>";
        // print_r($solicitudservicio);
        // echo "<pre>";
        // die();
        $tipoletra = 'arial';
        // $tamañoletra = 10;

        // $imagen= BASE_DIR . "image/manifiestos/Manifiesto_Logo.png";
        $imagen= BASE_DIR . "image/logo/HAGEMSA_Logo.png";
           

        $pdf = new FPDF('P','mm','A4');
        $pdf->SetMargins(13,5,8);
        $pdf->SetAutoPageBreak(false);

        $pdf->AddPage();
        
        $ancho=65;
        $alto=3.5;

        $pdf->Image($imagen,null,null,40,20);
        $pdf->SetXY(55,5);
        $pdf->SetFont($tipoletra,'B',8);
        $pdf->Cell($ancho,$alto,'TRANSPORTES HAGEMSA S.A.C.',0,0,'L');
        $pdf->Ln();
        $pdf->SetX(55);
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

        $pdf->Ln(2);

        $ancho=0;
        $alto=6;
        $pdf->SetFont($tipoletra,'B',16);
        $pdf->Cell($ancho,$alto,'SOLICITUD DE SERVICIO',0,0,'C');
        $pdf->Ln();
        $pdf->Cell($ancho,$alto,utf8_decode('Nº S-' . $solicitudservicio['idsolicitudservicio']),0,0,'C');
        $pdf->Ln(8);

        $ancho=30;
        $alto=4.3;
        $separacion=8;
        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,'Fecha',0,0,'L');
        $pdf->Cell( $pdf->GetStringWidth($solicitudservicio['fechasolicitud']) ,$alto, ': ' . $solicitudservicio['fechasolicitud'],0,0,'L');
        $pdf->SetX($pdf->GetX() + $separacion);
        $pdf->Cell(10 ,$alto,'Hora',0,0,'L');
        $pdf->Cell(5      ,$alto, ': ' . $solicitudservicio['horasalida'] . ' horas',0,0,'L');
        $pdf->Ln();

        $pdf->Cell($ancho ,$alto,'Ruta',0,0,'L');
        $pdf->Cell(5      ,$alto, ': ' . utf8_decode($solicitudservicio['nombreruta']),0,0,'L');
        $pdf->Ln();

        
        $pdf->Cell($ancho ,$alto,'Tipo Servicio',0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->Cell( $pdf->GetStringWidth($solicitudservicio['tiposervicio']) ,$alto, ': ' . utf8_decode($solicitudservicio['tiposervicio']),0,0,'L');
        $pdf->Ln();

        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,'Cuenta Servicio',0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->Cell( $pdf->GetStringWidth($solicitudservicio['cuentaservicio']) ,$alto, ': ' . $solicitudservicio['cuentaservicio'],0,0,'L');
        $pdf->Ln();

        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,utf8_decode('Viáticos'),0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->MultiCell( 0 ,$alto, ': ' . utf8_decode($solicitudservicio['viatico']),0,'L');
        // $pdf->Cell( 0 ,$alto, ': ' . utf8_decode($solicitudservicio['viatico']),0,0,'L');
        // $pdf->Ln();
        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,'Combustibles',0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->Cell( 0 ,$alto, ': ' . utf8_decode($solicitudservicio['combustible']),0,0,'L');
        $pdf->Ln();
        $pdf->SetFont($tipoletra,'B',11);
        $pdf->Cell($ancho ,$alto,utf8_decode('Observación'),0,0,'L');
        $pdf->SetFont($tipoletra,'',11);
        $pdf->MultiCell(0     ,$alto, ': ' . utf8_decode($solicitudservicio['observacion']),0,'L');
        // $pdf->Cell( 0 ,$alto, ': ' . utf8_decode($solicitudservicio['observacion']),0,0,'L');
        // $pdf->Ln();

        if ($solicitudservicio['idempleado'] > 0) {
            # code...
            $pdf->Ln(2);
            $pdf->SetFont($tipoletra,'B',11);
            $pdf->Cell( 0,$alto,'Operadores:',0,0,'L');
            $pdf->Ln();
            $pdf->SetFont($tipoletra,'',10);
            $pdf->Cell( 0,$alto, utf8_decode('DNI: ' . $solicitudservicio['documentoempleado'] . ' - ' . $solicitudservicio['datosempleado'] . ' - ' . $solicitudservicio['cargoempleado']) ,0,0,'L');
            $pdf->Ln();
        }


        if ($solicitudservicio['idvehiculo'] > 0) {
            # code...
            $pdf->SetFont($tipoletra,'B',11);
            $pdf->Cell( 0,$alto,utf8_decode('Vehículo:'),0,0,'L');
            $pdf->Ln();
            $pdf->SetFont($tipoletra,'B',12);
            $pdf->Cell( 0,$alto, utf8_decode($solicitudservicio['placa'] . ' | ' . $solicitudservicio['carroceria'] . ' - Ejes: ' . $solicitudservicio['eje']) ,0,0,'L');
            $pdf->Ln();
        }

        $pdf->SetFont($tipoletra,'B',9);
        $pdf->SetXY(100,249);
        $pdf->Cell(40  ,$alto,'   FIRMA CHOFER   ','T',0,'C');
        $pdf->SetXY(150,249);
        $pdf->Cell( $pdf->GetStringWidth(utf8_decode($solicitudservicio['usuario'])) ,$alto,utf8_decode($solicitudservicio['usuario']),'T',0,'C');
        $pdf->SetXY(150,249 + $alto);
        $pdf->Cell( $pdf->GetStringWidth(utf8_decode($solicitudservicio['usuario'])) ,$alto,'   FIRMA SOLICITANTE   ',0,0,'C');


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
        { $desplazamiento+=$nuevoalto;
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
        
        $pdf->SetTitle('SolicitudComb-' . $solicitudservicio['idsolicitudservicio']);
        $pdf->Output('I','SolicitudComb-' . $solicitudservicio['idsolicitudservicio'] . '.pdf');
    }
}