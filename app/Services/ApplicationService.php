<?php

require_once __DIR__ . "/../Repositories/ApplicationRepository.php";
require_once __DIR__ . "/CertificateGenerator.php";

class ApplicationService
{
    private $repo;

    public function __construct()
    {
        $this->repo = new ApplicationRepository();
    }


    public function submitApplication($student_id, $document_id, $purpose)
    {
        return $this->repo->create(
            $student_id,
            $document_id,
            $purpose
        );
    }


    public function clerkPending()
    {
        return $this->repo->getClerkPending();
    }


    public function clerkApprove($application_id, $clerk_id)
    {
        return $this->repo->clerkApprove(
            $application_id,
            $clerk_id
        );
    }


    public function clerkReject($application_id)
    {
        return $this->repo->updateStatus(
            $application_id,
            "rejected_clerk"
        );
    }


    public function hodPending()
    {
        return $this->repo->getHodPending();
    }


    public function hodApprove($application_id, $hod_id)
    {
        return $this->repo->hodApprove(
            $application_id,
            $hod_id
        );
    }


    public function hodReject($application_id)
    {
        return $this->repo->updateStatus(
            $application_id,
            "rejected_hod"
        );
    }


    public function principalPending()
    {
        return $this->repo->getPrincipalPending();
    }


    public function principalApprove($application_id, $principal_id)
    {
        $this->repo->principalApprove(
            $application_id,
            $principal_id
        );

        $generator = new CertificateGenerator();

        $file = $generator->generateBonafide(
            $application_id
        );

        $this->repo->saveCertificateFile(
            $application_id,
            $file
        );

        return $file;
    }


    public function principalReject($application_id)
    {
        return $this->repo->updateStatus(
            $application_id,
            "rejected_principal"
        );
    }


    public function getStudentApplications($student_id)
    {
        return $this->repo->getByStudent($student_id);
    }


    public function getApplicationStatus($application_id)
    {
        return $this->repo->getApplicationStatus(
            $application_id
        );
    }

}