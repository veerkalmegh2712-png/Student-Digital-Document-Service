<?php

require_once __DIR__ . "/../models/Student.php";

class StudentRepository
{
    private $model;

    public function __construct()
    {
        $this->model = new Student();
    }


    public function create($user_id, $roll_no, $branch, $year, $phone)
    {
        return $this->model->create(
            $user_id,
            $roll_no,
            $branch,
            $year,
            $phone
        );
    }


    public function findByUserId($user_id)
    {
        return $this->model->findByUserId($user_id);
    }

}