<?php

require_once __DIR__ . "/../Repositories/DocumentRepository.php";

class DocumentController
{
    private $repo;

    public function __construct()
    {
        $this->repo =
            new DocumentRepository();
    }


    public function upload()
    {
        echo json_encode([
            "status"=>"success"
        ]);
    }


    public function myDocuments()
    {
        $student_id =
            $_GET["student_id"];

        echo json_encode([
            "status"=>"success",
            "data"=>
                $this->repo->getByStudent(
                    $student_id
                )
        ]);
    }

}