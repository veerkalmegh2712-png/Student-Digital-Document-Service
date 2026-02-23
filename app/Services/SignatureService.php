<?php

require_once __DIR__ . "/../Repositories/SignatureRepository.php";

class SignatureService
{
    private $repo;

    public function __construct()
    {
        $this->repo = new SignatureRepository();
    }


    public function save($staff_id, $file)
    {
        return $this->repo->save(
            $staff_id,
            $file
        );
    }

}