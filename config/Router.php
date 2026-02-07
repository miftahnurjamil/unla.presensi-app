<?php

namespace Config;

class Router
{
    private $routes = [];

    public function post($path, $handler)
    {
        $this->addRoute('POST', $path, $handler);
    }

    public function get($path, $handler)
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function put($path, $handler)
    {
        $this->addRoute('PUT', $path, $handler);
    }

    public function delete($path, $handler)
    {
        $this->addRoute('DELETE', $path, $handler);
    }

    private function addRoute($method, $path, $handler)
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler
        ];
    }

    public function dispatch($method, $path)
    {
        $path = parse_url($path, PHP_URL_PATH);
        $path = str_replace('/soa-kehadiran-php/api', '', $path);

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $path) {
                [$controller, $action] = explode('@', $route['handler']);
                $controllerClass = 'App\\Controllers\\' . $controller;
                
                if (class_exists($controllerClass)) {
                    $instance = new $controllerClass();
                    return $instance->$action();
                }
            }
        }

        header('Content-Type: application/json');
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
        exit;
    }
}
