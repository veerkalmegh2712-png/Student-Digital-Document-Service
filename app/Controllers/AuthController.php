<?php

require_once __DIR__ . "/../Repositories/UserRepository.php";
require_once __DIR__ . "/../core/Security.php";
require_once __DIR__ . "/../core/Session.php";

class AuthController
{
    private $repo;

    public function __construct()
    {
        $this->repo = new UserRepository();
    }


    public function register()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data)
        {
            echo json_encode(["status"=>"error","message"=>"Invalid JSON"]);
            return;
        }

        $password =
            password_hash(
                $data["password"],
                PASSWORD_BCRYPT
            );

        $this->repo->create(
            $data["name"],
            $data["email"],
            $password,
            $data["role"]
        );

        echo json_encode([
            "status"=>"success",
            "message"=>"User registered"
        ]);
    }


    public function login()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        $user =
            $this->repo->findByEmail(
                $data["email"]
            );

        if (!$user)
        {
            echo json_encode([
                "status"=>"error",
                "message"=>"User not found"
            ]);
            return;
        }

        if (!password_verify(
            $data["password"],
            $user["password"]
        ))
        {
            echo json_encode([
                "status"=>"error",
                "message"=>"Invalid password"
            ]);
            return;
        }

        Session::start();

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["role"] = $user["role"];

        echo json_encode([
            "status"=>"success",
            "user"=>$user
        ]);
    }

}