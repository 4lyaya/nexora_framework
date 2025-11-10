<?php

namespace Nexora\Core;

class Request
{
    public array $get;
    public array $post;
    public array $server;
    public array $headers;

    public function __construct()
    {
        $this->get = $_GET;
        $this->post = $_POST;
        $this->server = $_SERVER;
        $this->headers = getallheaders();
    }

    public function method(): string
    {
        return $this->server['REQUEST_METHOD'] ?? 'GET';
    }

    public function uri(): string
    {
        return parse_url($this->server['REQUEST_URI'], PHP_URL_PATH);
    }

    public function input(string $key, $default = null)
    {
        return $this->post[$key] ?? $this->get[$key] ?? $default;
    }
}

class Response
{
    public static function json($data, int $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public static function view(string $view, array $data = [])
    {
        extract($data);
        include "../app/Views/{$view}.php";
    }

    public static function redirect(string $url)
    {
        header("Location: {$url}");
        exit;
    }
}

class Router
{
    protected static array $routes = [];

    public static function get(string $uri, string $action, array $middlewares = [])
    {
        self::$routes['GET'][$uri] = [
            'action' => $action,
            'middlewares' => $middlewares,
        ];
    }

    public static function post(string $uri, string $action, array $middlewares = [])
    {
        self::$routes['POST'][$uri] = [
            'action' => $action,
            'middlewares' => $middlewares,
        ];
    }

    public static function dispatch()
    {
        $request = new Request();
        $uri = $request->uri();
        $method = $request->method();

        $route = self::$routes[$method][$uri] ?? null;

        if (!$route) {
            http_response_code(404);
            echo "404 Not Found: {$uri}";
            return;
        }

        [$controllerName, $methodName] = explode('@', $route['action']);
        $controllerClass = "App\\Controllers\\{$controllerName}";
        $middlewares = $route['middlewares'];

        if (!class_exists($controllerClass)) {
            http_response_code(500);
            echo "Controller {$controllerClass} not found.";
            return;
        }

        if (!method_exists($controllerClass, $methodName)) {
            http_response_code(500);
            echo "Method {$methodName} not found in {$controllerClass}.";
            return;
        }

        // Handler utama controller
        $handler = function () use ($controllerClass, $methodName, $request) {
            $controller = new $controllerClass();
            $controller->$methodName($request);
        };

        // Jalankan middleware chain
        foreach (array_reverse($middlewares) as $middleware) {
            if (!class_exists($middleware)) {
                echo "Middleware {$middleware} not found.";
                return;
            }

            $instance = new $middleware();
            $next = $handler;
            $handler = function () use ($instance, $next, $request) {
                $instance->handle($request, $next);
            };
        }

        $handler();
    }
}
