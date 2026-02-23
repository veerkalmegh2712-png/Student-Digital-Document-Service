<?php

require_once __DIR__ . "/../Repositories/ApplicationRepository.php";

class CertificateController
{

    public function download()
    {
        $id =
            $_GET["application_id"];

        $repo =
            new ApplicationRepository();

        $data =
            $repo->getFullApplication($id);

        $file =
            dirname(__DIR__,2)
            . "/public/storage/generated/"
            . $data["certificate_file"];

        header("Content-Type: application/pdf");

        readfile($file);
    }

}