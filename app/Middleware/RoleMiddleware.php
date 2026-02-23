<?php

require_once __DIR__ . "/../core/Session.php";
require_once __DIR__ . "/../helpers/response.php";

class RoleMiddleware
{

    public static function handle($allowedRoles = [])
    {
        Session::start();

        if (!isset($_SESSION["role"]))
        {
            Response::error("Unauthorized. No role found.", 401);
        }

        $userRole = $_SESSION["role"];

        if (!in_array($userRole, $allowedRoles))
        {
            Response::error("Forbidden. Access denied.", 403);
        }
    }

}