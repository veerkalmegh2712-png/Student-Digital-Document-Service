<?php

require_once __DIR__ . "/../models/Application.php";

class ApplicationRepository
{
    private $model;

    public function __construct()
    {
        $this->model = new Application();
    }


    public function create($student_id, $document_id, $purpose)
    {
        return $this->model->create(
            $student_id,
            $document_id,
            $purpose
        );
    }


    public function getByStudent($student_id)
    {
        return $this->model->getByStudent($student_id);
    }


    public function getClerkPending()
    {
        return $this->model->getClerkPending();
    }


    public function getHodPending()
    {
        return $this->model->getHodPending();
    }


    public function getPrincipalPending()
    {
        return $this->model->getPrincipalPending();
    }


    public function clerkApprove($application_id, $clerk_id)
    {
        return $this->model->clerkApprove(
            $application_id,
            $clerk_id
        );
    }


    public function hodApprove($application_id, $hod_id)
    {
        return $this->model->hodApprove(
            $application_id,
            $hod_id
        );
    }


    public function principalApprove($application_id, $principal_id)
    {
        return $this->model->principalApprove(
            $application_id,
            $principal_id
        );
    }


    public function updateStatus($application_id, $status)
    {
        return $this->model->updateStatus(
            $application_id,
            $status
        );
    }


    public function saveCertificateFile($application_id, $file)
    {
        return $this->model->saveCertificateFile(
            $application_id,
            $file
        );
    }


    public function getFullApplication($application_id)
    {
        return $this->model->getFullApplication(
            $application_id
        );
    }


    public function getApplicationStatus($application_id)
    {
        return $this->model->getApplicationStatus(
            $application_id
        );
    }

}