<?php

require_once __DIR__ . "/../Repositories/NotificationRepository.php";

class NotificationService
{
    private $repo;

    public function __construct()
    {
        $this->repo = new NotificationRepository();
    }


    public function send($user_id, $message)
    {
        return $this->repo->create(
            $user_id,
            $message
        );
    }


    public function getUserNotifications($user_id)
    {
        return $this->repo->getByUser(
            $user_id
        );
    }

}