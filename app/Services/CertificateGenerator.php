<?php

require_once __DIR__ . "/../Repositories/ApplicationRepository.php";
require_once dirname(__DIR__,2) . "/vendor/autoload.php";

use Dompdf\Dompdf;

class CertificateGenerator
{
    private $repo;

    public function __construct()
    {
        $this->repo = new ApplicationRepository();
    }


    public function generateBonafide($application_id)
    {
        $data = $this->repo->getFullApplication(
            $application_id
        );

        if (!$data)
        {
            throw new Exception("Application not found");
        }

        $html = "
        <h2 style='text-align:center'>Bonafide Certificate</h2>

        <p>
        This is to certify that <b>{$data['student_name']}</b>
        is a bonafide student.
        </p>

        <p>
        Branch: {$data['branch']}<br>
        Year: {$data['year']}<br>
        Purpose: {$data['purpose']}
        </p>
        ";

        $dompdf = new Dompdf();

        $dompdf->loadHtml($html);

        $dompdf->setPaper("A4");

        $dompdf->render();

        $fileName =
            "certificate_" .
            $application_id .
            "_" .
            time() .
            ".pdf";

        $path =
            dirname(__DIR__,2)
            . "/public/storage/generated/";

        if (!is_dir($path))
        {
            mkdir($path,0777,true);
        }

        file_put_contents(
            $path . $fileName,
            $dompdf->output()
        );

        return $fileName;
    }

}