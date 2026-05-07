<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

require_once __DIR__ .'/fpdf181/fpdf.php';


class GeneradorPdfVacaciones {

  public function Cabecera($pdf,$Cabecera)
    {
        # code...
        $tipoletra = 'Times';
        $imagen= BASE_DIR . "image/vacaciones/cabeceramemo.png";

        $ancho=65;
        $alto=3.5;
        $margenizquierda=14;
        $margensuperior=20;
        $margencabecera=60;

        $pdf->Image($imagen,$margenizquierda,$margensuperior,180,30);
       
        

        return array('x' => $pdf->GetX(), 'y'  => $pdf->GetY());
    }

    public function generaMemorando($vacaciones = array())
    {

       
        $tipoletra = 'arial';
                   

        $pdf = new FPDF('P','mm','A4');
        $pdf->AliasNbPages();
        $pdf->SetMargins(13,5,8);
        $pdf->SetAutoPageBreak(true);

        $pdf->AddPage();
        

        $ancho=65;
        $alto=3.5;

        $_posicion=$this->Cabecera($pdf,$vacaciones);   

        $pdf->SetXY(30,60);

        $pdf->SetFont($tipoletra,'B',14);

        $pdf->Cell(160 ,$alto,utf8_decode('MEMORANDUM VAC Nº ')." ".str_pad($vacaciones['cabecera']['referencia'], 8, "0", STR_PAD_LEFT)." - RRHH",0,0,'C');
        $pdf->line(60,65,160,65);

        $pdf->ln(10);

         $alto=6;
        $pdf->SetFont($tipoletra,'',10);
         $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        $pdf->Cell(30,$alto,utf8_decode("DE"),0,0,'L');
        $pdf->Cell(15,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" ADOLFO PAUL ALVAREZ RODRIGUEZ"),0,0,'L');
        $pdf->ln(5);
         $pdf->Cell(45,$alto,utf8_decode(""),0,0,'L',false);
         $pdf->SetFont($tipoletra,'B',10);
         $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" JEFE DE RECURSOS HUMANOS"),0,0,'L');
        $pdf->ln(10);
        
        $pdf->SetFont($tipoletra,'',10);  
         $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        $pdf->Cell(30,$alto,utf8_decode("PARA"),0,0,'L');
         $pdf->Cell(15,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" ".$vacaciones['cabecera']['empleado']),0,0,'L');
        $pdf->ln(5);
         $pdf->Cell(45,$alto,utf8_decode(""),0,0,'L',false);
         $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
         $pdf->SetFont($tipoletra,'B',10);

        $pdf->Cell(80,$alto,utf8_decode(" ".$vacaciones['cabecera']['empleadocargo']),0,0,'L');
         

        $pdf->ln(10);
        $pdf->SetFont($tipoletra,'',10); 
        $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L'); 
        $pdf->Cell(30,$alto,utf8_decode("ASUNTO"),0,0,'L');
        $pdf->Cell(15,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" GOCE DE VACACIONES"),0,0,'L');
        
        $pdf->ln(10);
        $pdf->SetFont($tipoletra,'',10);  
        $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        $pdf->Cell(30,$alto,utf8_decode("FECHA"),0,0,'L');
        $pdf->Cell(15,$alto,utf8_decode(":"),0,0,'L');
        $pdf->Cell(80,$alto,utf8_decode(" ".$vacaciones['detalle']['fechadocumento']),0,0,'L');
         
         $pdf->line(29,116,193,116);
         $pdf->SetFont($tipoletra,'',11);  
         $pdf->ln(10);
         $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
         $pdf->Cell(100,$alto,utf8_decode("Mediante la presente y de acuerdo al record vacacional alcanzado, se le otorga   ".$vacaciones['detalle']['dias']. " días  de "));
          $pdf->ln(5);
         $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
         $pdf->Cell(100,$alto,utf8_decode("vacaciones del periodo ". explode("/", $vacaciones['cabecera']['fechainicioperiodo'])[2]." - ".explode("/", $vacaciones['cabecera']['fechafinperiodo'])[2]).".");

          $pdf->ln(10);

         $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
         $pdf->SetFont($tipoletra,'',10);  
         
         $pdf->Cell(67,$alto,utf8_decode("Los mismos que serán efectivos desde el  "));
         $pdf->SetFont($tipoletra,'B',10);   
         $pdf->Cell(50,$alto,utf8_decode($vacaciones['detalle']['fechainicio'] . " al "));
         $pdf->Cell(30,$alto,utf8_decode($vacaciones['detalle']['fechafin']."."));

          $pdf->ln(10);
          $pdf->SetFont($tipoletra,'',10);
          $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
           $pdf->Cell(45,$alto,utf8_decode("Debiendo reincorporarse el "));

          $pdf->SetFont($tipoletra,'B',10);
          $pdf->Cell(30,$alto,utf8_decode($vacaciones['cabecera']['fechareincorporacion']."."));

          $pdf->ln(15);
          $pdf->SetFont($tipoletra,'',10);
          $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
           $pdf->Cell(45,$alto,utf8_decode("Sin otro particular, quedo de usted."));


          $pdf->ln(15);
          $pdf->SetFont($tipoletra,'',10);
          $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
          $pdf->Cell(45,$alto,utf8_decode("Atentamente."));




        $tipoletra = 'Times';
        $imagen= BASE_DIR . "image/vacaciones/adolfofirma.jpeg";

        $ancho=65;
        $alto=3.5;
        $margenizquierda=14;
        $margensuperior=200;
        $margencabecera=60;

         $pdf->ln(15);
          $pdf->Cell(15,$alto,utf8_decode(""),0,0,'L');
        $pdf->Image($imagen,$pdf->GetX() ,$pdf->GetY());

       // $pdf->line(150,215,195,215);
        $pdf->SetXY(120,215);

        $pdf->SetFont($tipoletra,'',9);
        $pdf->Cell(70,$alto,utf8_decode($vacaciones['cabecera']['empleado']),'T',0,'C'); 
        $pdf->SetXY(120,218);
        $pdf->SetFont($tipoletra,'B',8);
        $pdf->Cell(70,$alto,utf8_decode("DOC: ".$vacaciones['cabecera']['numerodocumento']),0,0,'C'); 
       


        
 
        $pdf->SetTitle('Vacaciones' . 'Memo');
        $pdf->Output('I','Vacaciones' . '-Memo' . '.pdf');
    }
}