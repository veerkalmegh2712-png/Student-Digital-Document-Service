<?php

require_once __DIR__ . "/../models/Staff.php";

class StaffRepository
{
    private $model;

    public function __construct()
    {
        $this->model = new Staff();
    }


    public function create($user_id, $role)
    {
        return $this->model->create(
            $user_id,
            $role
        );
    }

}