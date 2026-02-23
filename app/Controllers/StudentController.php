<?php

require_once __DIR__ . "/../Repositories/StudentRepository.php";

class StudentController
{
    private $repo;

    public function __construct()
    {
        $this->repo = new StudentRepository();
    }


    public function create()
    {
        $data =
            json_decode(
                file_get_contents("php://input"),
                true
            );

        $this->repo->create(
            $data["user_id"],
            $data["roll_no"],
            $data["branch"],
            $data["year"],
            $data["phone"]
        );

        echo json_encode([
            "status"=>"success"
        ]);
    }


    public function profile()
    {
        $user_id = $_GET["user_id"];

        $student =
            $this->repo->findByUserId(
                $user_id
            );

        echo json_encode([
            "status"=>"success",
            "data"=>$student
        ]);
    }

}