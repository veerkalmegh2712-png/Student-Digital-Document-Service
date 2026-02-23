<?php

class Router
{
    private $routes = [];

    public function get($path, $callback)
    {
        $this->routes["GET"][$path] = $callback;
    }

    public function post($path, $callback)
    {
        $this->routes["POST"][$path] = $callback;
    }

    public function resolve($uri, $method)
    {
        if (!isset($this->routes[$method][$uri]))
        {
            http_response_code(404);

            echo json_encode([
                "status" => "error",
                "message" => "Route not found"
            ]);

            return;
        }

        call_user_func($this->routes[$method][$uri]);
    }
}