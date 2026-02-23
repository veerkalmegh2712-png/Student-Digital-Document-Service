<?php

// ========================================
// ERROR REPORTING
// ========================================

error_reporting(E_ALL);
ini_set("display_errors", 1);


// ========================================
// DEFINE BASE PATH
// ========================================

define(
    "BASE_PATH",
    dirname(__DIR__)
);


// ========================================
// LOAD CORE FILES
// ========================================

require_once BASE_PATH . "/app/core/Database.php";
require_once BASE_PATH . "/app/core/Router.php";
require_once BASE_PATH . "/app/core/Session.php";
require_once BASE_PATH . "/app/core/Controller.php";
require_once BASE_PATH . "/app/core/Model.php";


// ========================================
// LOAD HELPERS
// ========================================

require_once BASE_PATH . "/app/helpers/helpers.php";
require_once BASE_PATH . "/app/helpers/response.php";
require_once BASE_PATH . "/app/helpers/constants.php";


// ========================================
// LOAD MIDDLEWARE
// ========================================

require_once BASE_PATH . "/app/middleware/AuthMiddleware.php";
require_once BASE_PATH . "/app/middleware/RoleMiddleware.php";


// ========================================
// LOAD CONTROLLERS
// ========================================

require_once BASE_PATH . "/app/Controllers/TestController.php";
require_once BASE_PATH . "/app/Controllers/AuthController.php";
require_once BASE_PATH . "/app/Controllers/StudentController.php";
require_once BASE_PATH . "/app/Controllers/ApplicationController.php";
require_once BASE_PATH . "/app/Controllers/DocumentController.php";
require_once BASE_PATH . "/app/Controllers/CertificateController.php";
require_once BASE_PATH . "/app/Controllers/NotificationController.php";


// ========================================
// START SESSION
// ========================================

Session::start();


// ========================================
// CREATE ROUTER
// ========================================

$router = new Router();


// ========================================
// LOAD ROUTES
// ========================================

require_once BASE_PATH . "/config/routes.php";


// ========================================
// GET REQUEST URI
// ========================================

$uri =
    parse_url(
        $_SERVER["REQUEST_URI"],
        PHP_URL_PATH
    );


// REMOVE BASE FOLDER
$base = "/college-portal/public";

if (strpos($uri, $base) === 0)
{
    $uri = substr($uri, strlen($base));
}


// DEFAULT ROUTE
if ($uri == "")
{
    $uri = "/";
}


// GET METHOD
$method =
    $_SERVER["REQUEST_METHOD"];


// ========================================
// RESOLVE ROUTE
// ========================================

$router->resolve($uri, $method);