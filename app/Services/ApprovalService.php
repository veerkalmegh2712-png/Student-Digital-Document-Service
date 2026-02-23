<?php

require_once __DIR__ . "/ApplicationService.php";

class ApprovalService
{
    private $appService;

    public function __construct()
    {
        $this->appService = new ApplicationService();
    }


    public function approveClerk($application_id, $clerk_id)
    {
        return $this->appService->clerkApprove(
            $application_id,
            $clerk_id
        );
    }


    public function approveHod($application_id, $hod_id)
    {
        return $this->appService->hodApprove(
            $application_id,
            $hod_id
        );
    }


    public function approvePrincipal($application_id, $principal_id)
    {
        return $this->appService->principalApprove(
            $application_id,
            $principal_id
        );
    }

}