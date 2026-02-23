<?php

require_once __DIR__ . "/../core/Session.php";
require_once __DIR__ . "/../helpers/response.php";

class AuthMiddleware
{

    public static function handle()
    {
        Session::start();

        if (!isset($_SESSION["user_id"]))
        {
            Response::error("Unauthorized access. Please login.", 401);
        }
    }

}