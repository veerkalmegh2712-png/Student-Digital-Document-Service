<?php

require_once __DIR__ . "/../core/Controller.php";
require_once __DIR__ . "/../core/Session.php";
require_once __DIR__ . "/../Services/NotificationService.php";

class NotificationController extends Controller
{
    private $notificationService;


    public function __construct()
    {
        $this->notificationService = new NotificationService();
    }


    /**
     * Get logged-in user's notifications
     */
    public function myNotifications()
{
    $user_id = $_GET["user_id"] ?? null;

    if (!$user_id)
    {
        return $this->json([
            "status" => "error",
            "message" => "user_id required"
        ]);
    }

    $model = new Notification();

    $data = $model->getByUser($user_id);

    return $this->json([
        "status" => "success",
        "data" => $data
    ]);
}

}
