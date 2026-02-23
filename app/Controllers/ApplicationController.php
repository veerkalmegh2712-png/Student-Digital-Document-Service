<?php

require_once __DIR__ . "/../Services/ApplicationService.php";

class ApplicationController
{
    private $service;

    public function __construct()
    {
        $this->service =
            new ApplicationService();
    }


    public function submit()
    {
        $data =
            json_decode(
                file_get_contents("php://input"),
                true
            );

        $this->service->submitApplication(
            $data["student_id"],
            $data["document_id"],
            $data["purpose"]
        );

        echo json_encode([
            "status"=>"success"
        ]);
    }


    public function clerkPending()
    {
        echo json_encode([
            "status"=>"success",
            "data"=>
                $this->service->clerkPending()
        ]);
    }


    public function clerkApprove()
    {
        $data =
            json_decode(
                file_get_contents("php://input"),
                true
            );

        $this->service->clerkApprove(
            $data["application_id"],
            $data["clerk_id"]
        );

        echo json_encode([
            "status"=>"success"
        ]);
    }


    public function clerkReject()
    {
        $data =
            json_decode(
                file_get_contents("php://input"),
                true
            );

        $this->service->clerkReject(
            $data["application_id"]
        );

        echo json_encode([
            "status"=>"success"
        ]);
    }


    public function hodPending()
    {
        echo json_encode([
            "status"=>"success",
            "data"=>
                $this->service->hodPending()
        ]);
    }


    public function hodApprove()
    {
        $data =
            json_decode(
                file_get_contents("php://input"),
                true
            );

        $this->service->hodApprove(
            $data["application_id"],
            $data["hod_id"]
        );

        echo json_encode([
            "status"=>"success"
        ]);
    }


    public function hodReject()
    {
        $data =
            json_decode(
                file_get_contents("php://input"),
                true
            );

        $this->service->hodReject(
            $data["application_id"]
        );

        echo json_encode([
            "status"=>"success"
        ]);
    }


    public function principalPending()
    {
        echo json_encode([
            "status"=>"success",
            "data"=>
                $this->service->principalPending()
        ]);
    }


    public function principalApprove()
    {
        $data =
            json_decode(
                file_get_contents("php://input"),
                true
            );

        $file =
            $this->service->principalApprove(
                $data["application_id"],
                $data["principal_id"]
            );

        echo json_encode([
            "status"=>"success",
            "certificate"=>$file
        ]);
    }


    public function principalReject()
    {
        $data =
            json_decode(
                file_get_contents("php://input"),
                true
            );

        $this->service->principalReject(
            $data["application_id"]
        );

        echo json_encode([
            "status"=>"success"
        ]);
    }


    public function myApplications()
    {
        $student_id = $_GET["student_id"];

        echo json_encode([
            "status"=>"success",
            "data"=>
                $this->service
                    ->getStudentApplications(
                        $student_id
                    )
        ]);
    }


    public function status()
    {
        $id =
            $_GET["application_id"];

        echo json_encode([
            "status"=>"success",
            "data"=>
                $this->service
                    ->getApplicationStatus($id)
        ]);
    }

}