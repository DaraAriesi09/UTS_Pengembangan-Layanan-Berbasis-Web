<?php

declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function get(string $path, string $controller, string $method): void
    {
        $this->routes['GET'][$path] = ['controller' => $controller, 'method' => $method];
    }

    public function post(string $path, string $controller, string $method): void
    {
        $this->routes['POST'][$path] = ['controller' => $controller, 'method' => $method];
    }

    public function dispatch(): void
    {
        $httpMethod = $_SERVER['REQUEST_METHOD'];
        $uri        = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $basePath   = dirname($_SERVER['SCRIPT_NAME']);
        $uri        = str_replace($basePath, '', $uri);
        $uri        = '/' . ltrim($uri, '/');
        $uri        = $uri === '' ? '/' : $uri;

        $route = $this->routes[$httpMethod][$uri] ?? null;

        if ($route === null) {
            http_response_code(404);
            echo '<h1>404 – Halaman tidak ditemukan</h1>';
            return;
        }

        $controllerClass = $route['controller'];
        $method          = $route['method'];

        require_once __DIR__ . '/../app/Controllers/' . $controllerClass . '.php';

        $obj = new $controllerClass();
        $obj->$method();
    }
}
