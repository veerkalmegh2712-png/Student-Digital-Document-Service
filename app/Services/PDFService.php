<?php

use Dompdf\Dompdf;

class PDFService
{

    public function generate($html, $filePath)
    {
        $dompdf = new Dompdf();

        $dompdf->loadHtml($html);

        $dompdf->render();

        file_put_contents(
            $filePath,
            $dompdf->output()
        );
    }

}