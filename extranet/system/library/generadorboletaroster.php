<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL', (PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

require_once __DIR__ . '/fpdf181/fpdf.php';



class GeneradorBoletaRoster
{
    public function generapdf($employeeDetail)
    {
        // Create instance of the PDF class
        $pdf = new FPDF('P', 'mm', 'A4');
        // Set font
        $pdf->SetFont('Arial', 'B', 8);

        $height = $pdf->GetPageHeight();
        $pdf->AddPage();


        $this->_writeAt($pdf, 0, $employeeDetail);

        $y = $height / 2;
        $pdf->Line(0, $y, $pdf->GetPageWidth(), $y);

        $this->_writeAt($pdf, $y, $employeeDetail);

        $pdf->Output('I', "descanso_empleado_$employeeDetail[document_number].pdf");
    }

    public function _writeAt($pdf, $y, $employeeDetail)
    {
        $pdf->setXY(0, $y);

        $width = $pdf->GetPageWidth();

        $imagen = BASE_DIR . "image/logo/HAGEMSA_Logo.png";
        // Add the logo
        $pdf->Image($imagen, 10, $y + 10, 25); // Adjust the path and size as needed

        // Set font
        $pdf->SetFont('Arial', 'B', 8);

        $pdf->SetXY(10, $y + 20);
        // Add the RUC text
        $pdf->Cell(25, 10, 'RUC: 20371332210', 0, 1, 'C');

        $id = $employeeDetail['id'];
        $id_str = str_pad("$id", 10, '0', STR_PAD_LEFT);

        $pdf->SetXY($width - $pdf->GetStringWidth(utf8_decode("N°: $id_str")) - 10, 20 + $y);

        $pdf->SetFont('Arial', '', 10);

        $pdf->Cell(0, 10, utf8_decode("N°: $id_str"), 0, 1, 'C');

        $pdf->SetFont('Arial', 'B', 10);

        $pdf->SetY($y + 10);

        // Add the title
        $pdf->Cell(0, 20, utf8_decode('PAPELETA DE DESCANSO DE TRANSPORTES HAGEMSA'), 0, 1, 'C');

        // Add the current date
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 10, 'Fecha: ' . date('d/m/Y'), 0, 1, 'L');

        // Set font for the details
        $pdf->SetFont('Arial', '', 10);

        $fields = [
            [
                'label' => 'APELLIDOS',
                'field' => 'last_names',
            ],
            [
                'label' => 'NOMBRES',
                'field' => 'name',
            ],
            [
                'label' => 'CARGO',
                'field' => 'position',
            ],
            [
                'label' => 'CUENTA',
                'field' => 'account',
            ],
            [
                'label' => 'DESDE',
                'field' => 'start_date',
            ],
            [
                'label' => 'HASTA',
                'field' => 'end_date',
            ],
            [
                'label' => 'FUNDAMENTO',
                'field' => 'reason',
            ],
        ];


        // Add employee details
        foreach ($fields as $field) {
            $label = $field['label'];
            $value = $employeeDetail[$field['field']] ?? '---';
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell(30, 8, utf8_decode("$label:"), 0, 0);
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell(0, 8, utf8_decode($value), 0, 1);
        }

        // Add bottom margin
        $pdf->Cell(0, 6, '', 0, 1);

        // Add lines for signatures
        $pdf->Cell(60, 10, '_____________________', 0, 0, 'C');
        $pdf->Cell(60, 10, '_____________________', 0, 0, 'C');
        $pdf->Cell(60, 10, '_____________________', 0, 1, 'C');

        $y = $pdf->GetY();

        $fullName = "$employeeDetail[last_names], $employeeDetail[name]";

        $pdf->SetFontSize(8);
        $pdf->Cell(60, 4, $fullName, 0, 0, 'C');
        $pdf->Ln();
        $pdf->Cell(60, 4, $employeeDetail['document_number'], 0, 0, 'C');

        $pdf->SetXY(70, $y);


        $pdf->SetFontSize(10);
        $pdf->Cell(60, 8, 'R.R.H.H.', 0, 0, 'C');
        $pdf->Cell(60, 8, 'JEFE INMEDIATO', 0, 1, 'C');
    }
}
