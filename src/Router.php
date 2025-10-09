<?php

class Router
{
    private $routes = [];

    public function add($route, $controller)
    {
        $this->routes[$route] = $controller;
    }

    public function dispatch($uri)
    {
        if (array_key_exists($uri, $this->routes)) {
            // For simplicity, we'll just include the controller file.
            // A more robust solution would use a controller class and method.
            require $this->routes[$uri];
        } else {
            header("HTTP/1.0 404 Not Found");
            echo "404 Not Found";
        }
    }
}