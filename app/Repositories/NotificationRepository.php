<?php

require_once __DIR__ . "/../models/Notification.php";

class NotificationRepository
{
    private $model;

    public function __construct()
    {
        $this->model = new Notification();
    }


    public function create($user_id, $message)
    {
        return $this->model->create(
            $user_id,
            $message
        );
    }


    public function getByUser($user_id)
    {
        return $this->model->getByUser($user_id);
    }

}