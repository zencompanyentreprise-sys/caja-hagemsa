<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL', (PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

require_once DIR_SYSTEM . 'library/fpdf181/fpdf.php';


class GeneradorCita
{
    public int $pages = 0;
    public int $inlineMargin = 15;
    public int $pageCounterX = 0;
    public int $pageCounterY = 0;

    public function Cabecera($pdf, $Cabecera)
    {
        # code...
        $tipoletra = 'Times';
        $imagen = BASE_DIR . "image/vacaciones/cabeceramemo.png";

        $ancho = 65;
        $alto = 3.5;
        $margenizquierda = 14;
        $margensuperior = 20;
        $margencabecera = 60;

        $pdf->Image($imagen, $margenizquierda, $margensuperior, 180, 30);


        return array('x' => $pdf->GetX(), 'y' => $pdf->GetY());
    }

    public function decode($text)
    {
        return mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
    }

    public function addPageHeader($pdf, $datos, $date)
    {
        $pdf->AddPage();
        $this->pages += 1;
        $pageWidth = $pdf->GetPageWidth();
        $tipoletra = 'Arial';

        $alto = 3.5;

        $pdf->SetFont($tipoletra, 'B', 12);

        $imagen = BASE_DIR . "image/logo/HAGEMSA_Logo.png";
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $pdf->Image($imagen, null, null, 50, 18);

        $pdf->SetFont($tipoletra, '', 8);
        $pdf->SetXY($pageWidth - $this->inlineMargin - 60, $y + 10);
        $pdf->Cell(30, 4, $this->decode('Número'), 1, 0);

        $pdf->Cell(30, 4, str_pad($datos[0]['discrepancia'], 12, '0', STR_PAD_LEFT), 1, 1);
        $pdf->SetX($pageWidth - $this->inlineMargin - 60);
        $pdf->Cell(30, 4, 'Fecha', 1, 0);
        $pdf->Cell(30, 4, date('d/m/Y H:i', strtotime($date)), 1, 1);
        $pdf->SetX($pageWidth - $this->inlineMargin - 60);
        $pdf->Cell(30, 4, $this->decode('Página'), 1, 0);

        $currentPage = $pdf->PageNo();
        $pages = $this->pages;

        $pdf->Cell(30, 4, "$currentPage de {nb}", 1, 1);
        $pdf->SetFont($tipoletra, 'B', 12);

        $pdf->Ln(12);
    }

    public function setPageNumber($pdf)
    {
        $pdf->Text($this->pageCounterX, $this->pageCounterY, $pdf->PageNo());
    }

    public function generaVoucher($datos, $user, $observaciones = [])
    {
        $header = $datos[0];
        $tipoletra = 'Arial';
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AliasNbPages();
        $pdf->SetMargins($this->inlineMargin, 5, $this->inlineMargin);
        $pdf->SetAutoPageBreak(true);
        $pageWidth = $pdf->GetPageWidth();

        $this->addPageHeader($pdf, $datos, $header['discrepancia_fecha']);

        $pdf->Cell(0, 6, $this->decode("REPORTE DE DISCREPANCIA EN LA RECEPCIÓN DE MATERIALES"), 0, 0, 'C');
        $pdf->Ln(12);
        $alto = 4;
        $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell(8, $alto, $this->decode("OC:"), 0, 0, 'L');
        $pdf->SetFont($tipoletra, '', 8);
        $pdf->Cell(100, $alto, $this->decode("$header[ordencompra]"), 0, 0, 'L');

        $pdf->SetX($pageWidth / 2);

        $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell(30, $alto, $this->decode("GUÍA DE REMISIÓN:"), 0, 0, 'L');
        $pdf->SetFont($tipoletra, '', 8);
        $pdf->Cell($pageWidth / 4, $alto, $this->decode("$header[guia]"), 0, 1, 'L');

        $labelWidth = 40;

        $pdf->Ln(6);
        $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell($labelWidth, $alto, $this->decode("PROVEEDOR:"), 0, 0, 'L');
        $pdf->SetFont($tipoletra, '', 8);
        $pdf->Cell(0, $alto, $this->decode("$header[razonsocial]"), 0, 1, 'L');

        $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell($labelWidth, $alto, $this->decode("COMPRADOR:"), 0, 0, 'L');
        $pdf->SetFont($tipoletra, '', 8);
        $pdf->Cell(0, $alto, $this->decode("$header[comprador]"), 0, 1, 'L');

        $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell($labelWidth, $alto, $this->decode("FECHA DE RECEPCIÓN:"), 0, 0, 'L');
        $pdf->SetFont($tipoletra, '', 8);
        $pdf->Cell(0, $alto, $this->decode(date('d/m/Y', strtotime($header['fechacita']))), 0, 1, 'L');

        $pdf->SetFont($tipoletra, 'B', 8);
        $pdf->Cell($labelWidth, $alto, $this->decode("RECIBIDO POR:"), 0, 0, 'L');
        $pdf->SetFont($tipoletra, '', 8);
        $pdf->Cell(0, $alto, $this->decode("$user"), 0, 1, 'L');
        $pdf->SetFont($tipoletra, '', 8);

        $pdf->Ln(6);

        $width = $pdf->GetPageWidth() - $this->inlineMargin * 2;

        $pdf->SetDrawColor(0, 0, 0);
        $pdf->SetLineWidth(0.3);
        $pdf->Line($this->inlineMargin, $pdf->GetY(), $pdf->GetPageWidth() - $this->inlineMargin, $pdf->GetY());
        $pdf->Ln(6);

        foreach ($datos as $idx => $datosItem) {
            $newItemY = 0;

            $pdf->SetFont($tipoletra, 'B', 8);
            $pdf->Cell($width / 5, $alto, $this->decode("ITEM: "), 0, 0, 'L');
            $pdf->SetFont($tipoletra, '', 8);
            $pdf->Cell($width / 5, $alto, $this->decode("$datosItem[iditem]"), 0, 0, 'L');

            $pdf->SetFont($tipoletra, 'B', 8);
            $pdf->Cell($width / 5, $alto, $this->decode("COD. STOCK: "), 0, 0, 'L');

            $pdf->SetFont($tipoletra, '', 8);
            $pdf->Cell($width / 5, $alto, $this->decode($datosItem["item"]), 0, 0, 'L');

            $pdf->SetFont($tipoletra, 'B', 8);
            $pdf->Cell($width / 5, $alto, $this->decode("EVIDENCIA"), 0, 1, 'L');

            $imageY = $pdf->GetY();

            $pdf->SetFont($tipoletra, 'B', 8);

            $pdf->Cell($width / 5, $alto, $this->decode("MATERIAL SOLICITADO:"), 0, 0, 'L');

            $pdf->SetFont($tipoletra, '', 8);
            $pdf->Cell($width * 2 / 5, $alto, $this->decode("$datosItem[descripcion]"), 0, 0, 'L');

            $pdf->SetFont($tipoletra, 'B', 8);
            $pdf->Cell($width / 10, $alto, $this->decode("CANT:"), 0, 0, 'L');

            $pdf->SetFont($tipoletra, '', 8);
            $pdf->Cell($width / 10, $alto, $this->decode($datosItem["cantidad"]), 0, 1, 'L');

            $pdf->SetFont($tipoletra, 'B', 8);
            $pdf->Cell($width / 5, $alto, $this->decode("MATERIAL RECIBIDO:"), 0, 0, 'L');

            $pdf->SetFont($tipoletra, '', 8);

            $lastY = $pdf->GetY();
            $lastX = $pdf->GetX();

            $pdf->MultiCell($width * 2 / 5, $alto, $this->decode("$datosItem[discrepancia_descripcion]"), 0, 'L');

            $y = $pdf->GetY();

            $pdf->SetXY($lastX + $width * 2 / 5, $lastY);

            $pdf->SetFont($tipoletra, 'B', 8);
            $pdf->Cell($width / 10, $alto, $this->decode("CANT:"), 0, 0, 'L');


            $pdf->SetFont($tipoletra, '', 8);
            $pdf->Cell($width / 10, $alto, $this->decode($datosItem["cantidad_recibidos"]), 0, 0, 'L');

            $pdf->SetY($y);
            $y = $pdf->GetY();

            if ($datosItem['image_path'] != null && $datosItem['image_path'] != '' && $datosItem['is_image']) {
                $imagenComentario = $datosItem['image_path'];
                $imageX = $pdf->GetX() + $width * 4 / 5;

                list($imgWidth, $imgHeight) = getimagesize($imagenComentario);
                $aspectRatio = $imgWidth / $imgHeight;

                $maxWidth = $width / 5;
                $maxHeight = ($width / 5) * 3 / 4;

                if ($aspectRatio > 1) {
                    // Landscape image
                    $newWidth = $maxWidth;
                    $newHeight = $maxWidth / $aspectRatio;
                } else {
                    // Portrait or square image
                    $newHeight = $maxHeight;
                    $newWidth = $maxHeight * $aspectRatio;
                }

                $pdf->Image($imagenComentario, $imageX, $imageY, $newWidth, $newHeight);

                $newItemY = $imageY + ($width / 5) * 3 / 4 + 2;
            } else {
                $hasImage = $datosItem['image_path'] != null && $datosItem['image_path'] != '';

                $oldX = $pdf->GetX();
                $oldY = $pdf->GetY();

                $imageX = $pdf->GetX() + $width * 4 / 5;

                $pdf->SetXY($imageX, $imageY);
                $pdf->Cell($width / 5, $alto, $hasImage ? "Adjunto $datosItem[image_path]" : 'No tiene', 0, 0, 'L');
                $pdf->SetXY($oldX, $oldY);
            }

            $pdf->SetFont($tipoletra, 'B', 8);
            $pdf->Cell($width / 5, $alto, $this->decode("TIPO DISCREPANCIA: "), 0, 0, 'L');
            $pdf->SetFont($tipoletra, '', 8);
            $pdf->Cell($width / 5, $alto, $this->decode("$datosItem[tipo]"), 0, 1, 'L');
            $pdf->SetFont($tipoletra, 'B', 8);

            $pdf->SetFont($tipoletra, 'B', 8);
            $pdf->Cell($width / 5, $alto, $this->decode("CATEGORIA: "), 0, 0, 'L');
            $pdf->SetFont($tipoletra, '', 8);
            $pdf->Cell($width / 5, $alto, $this->decode("$datosItem[categoria_nombre]"), 0, 1, 'L');
            $pdf->SetFont($tipoletra, 'B', 8);

            if ($datosItem['detalle'] != null) {
                $pdf->Cell($width / 5, $alto, $this->decode("DETALLE: "), 0, 0, 'L');
                $pdf->SetFont($tipoletra, '', 8);
                $pdf->Cell($width / 5, $alto, $this->decode("$datosItem[detalle]"), 0, 1, 'L');
            }
            $pdf->SetFont($tipoletra, 'B', 8);
            $pdf->Cell($width, $alto, $this->decode("COMENTARIOS:"), 0, 1, 'L');
            $pdf->SetFont($tipoletra, '', 8);
            $pdf->MultiCell($width * 4 / 5, $alto, $this->decode(strtoupper($datosItem['comentario'])), 0, 'L');


            $pdf->SetY(max($newItemY, $pdf->GetY()));
            $pdf->SetDrawColor(180, 180, 180); // Set gray color
            $pdf->SetLineWidth(0.2);
            $pdf->Line($this->inlineMargin, $pdf->GetY(), $pdf->GetPageWidth() - $this->inlineMargin, $pdf->GetY());

            $pdf->Ln();

            if (($idx + 1) % 3 == 0 && $idx + 1 != count($datos)) {
                $this->addPageHeader($pdf, $datos, $header['discrepancia_fecha']);
            }
        }

        $pdf->SetDrawColor(0, 0, 0);

        $pdf->Ln();

        $pdf->Ln(8);

        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $pdf->SetY(220);

        $x = ($pageWidth - 120) / 2;

        $pdf->SetX($x);
        $pdf->Cell(60, 4, 'PREPARADO POR', 1, 0, 'C');
        $pdf->Cell(60, 4, 'AUTORIZADO POR', 1, 1, 'C');
        $pdf->SetX($x);
        $pdf->Cell(60, 4, '', 1, 0);
        $pdf->Cell(60, 4, '', 1, 0);

        $pdf->Ln(40);

        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $pdf->Line($x, $y, $x + 50, $y);

        $x = $pageWidth - $this->inlineMargin - 50;

        $pdf->Line($x, $y, $x + 50, $y);

        $pdf->Ln();
        $pdf->Cell(50, 4, 'AUXILIAR DE ALMACEN', 0, 0, 'C');

        $x = $pageWidth - $this->inlineMargin - 50;
        $pdf->SetX($x);

        $pdf->Cell(50, 4, 'JEFE DE ALMACEN', 0, 0, 'C');

        $pdf->SetTitle('CargoGuia');
        $code = str_pad($header['discrepancia'], 5, '0', STR_PAD_LEFT);

        $pdf->Output('I', "discrepancia-$code.pdf");
    }

    function drawMark($pdf, $label, $check = false)
    {
        $pdf->Cell(20, 4, $this->decode($label), 0, 0, 'L');
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $width = 15;

        $pdf->Cell($width, 4, '', 1, 0, 'L');

        if ($check) {
            $pdf->SetDrawColor(164, 0, 0);
            $pdf->SetLineWidth(0.5);
            $pdf->Line($x, $y, $x + $width, $y + 4);
            $pdf->Line($x, $y + 4, $x + $width, $y);
            $pdf->SetLineWidth(0.2);
            $pdf->SetDrawColor(0, 0, 0);
        }
    }

    function drawMarkCheck($pdf, $label, $check = false)
    {

        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $pdf->Cell(10, 4, '', 1, 0, 'L');
        $pdf->Cell($pdf->GetStringWidth($label), 4, $this->decode($label), 0, 0, 'L');


        $width = 10;

        if ($check) {
            $pdf->SetDrawColor(164, 0, 0);
            $pdf->SetLineWidth(0.5);
            $pdf->Line($x, $y, $x + $width, $y + 4);
            $pdf->Line($x, $y + 4, $x + $width, $y);
            $pdf->SetLineWidth(0.2);
            $pdf->SetDrawColor(0, 0, 0);
        }
    }

    function drawComments($pdf, $label, $value)
    {
        $x = $pdf->GetX();
        $rest = $pdf->GetPageWidth($label) - $x - $this->inlineMargin;
        $width = $pdf->GetStringWidth($label);

        $pdf->Cell($width, 4, $this->decode($label), 0, 0, 'L');

        $gap = 5;

        $pdf->SetX($pdf->GetX() + $gap);

        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $pdf->Cell($rest - $width - $gap, 4 * 4, '', 1, 0, 'L');

        $pdf->SetXY($x, $y);

        $pdf->MultiCell($rest - $width - $gap, 4, $this->decode($value), 0, 'J');
    }

    function drawMarkLarge($pdf, $label, $check = false)
    {
        $pdf->Cell(70, 4, $this->decode($label), 0, 0, 'L');

        $x = $pdf->GetX();
        $y = $pdf->GetY();

        $pdf->Cell(20, 4, '', 1, 0, 'L');


        $width = 20;

        if ($check) {
            $pdf->SetDrawColor(164, 0, 0);
            $pdf->SetLineWidth(0.5);
            $pdf->Line($x, $y, $x + $width, $y + 4);
            $pdf->Line($x, $y + 4, $x + $width, $y);
            $pdf->SetLineWidth(0.2);
            $pdf->SetDrawColor(0, 0, 0);
        }
    }
}
