<?php

require_once __DIR__ . "/../models/User.php";

class UserRepository
{
    private $model;

    public function __construct()
    {
        $this->model = new User();
    }


    public function create($name, $email, $password, $role)
    {
        return $this->model->create(
            $name,
            $email,
            $password,
            $role
        );
    }


    public function findByEmail($email)
    {
        return $this->model->findByEmail($email);
    }


    public function findById($id)
    {
        return $this->model->findById($id);
    }

}