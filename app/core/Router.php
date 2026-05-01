<?php

class Router {
    private static $routes = [];

    public static function get($path, $handler) {
        self::$routes['GET'][$path] = $handler;
    }

    public static function post($path, $handler, $middleware = null) {
        self::$routes['POST'][$path] = [
            "handler" => $handler,
            "middleware" => $middleware
        ];
    }

    public static function put($path, $handler) {
        self::$routes['PUT'][$path] =  $handler;
    }
    public static function delete($path, $handler) {
        self::$routes['DELETE'][$path] = $handler;
    }
    public static function resolve() {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri = rtrim($uri, '/') ?: '/';
    $method = $_SERVER['REQUEST_METHOD'];

    foreach (self::$routes[$method] ?? [] as $route => $routeData) {

        // 1. نحول route ل regex
        $routePattern = preg_replace('#\{id\}#', '([0-9]+)', $route);

        // 2. نعمل match
        if (preg_match("#^$routePattern$#", $uri, $matches)) {

            // 3. نشيل full match
            array_shift($matches);

            // 4. نحدد handler
            $handler = is_array($routeData) ? $routeData['handler'] : $routeData;

            // 5. middleware لو موجود
            if (is_array($routeData) && $routeData['middleware']) {
                call_user_func($routeData['middleware']);
            }

            // 6. ننفذ ال handler مع params
            return call_user_func_array($handler, $matches);
        }
    }

    // 7. لو مفيش match
    http_response_code(404);
    echo json_encode(["error" => "Not Found"]);
}
}
// public static function resolve() {
// $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// $uri = rtrim($uri, '/') ?: '/';
// $method = $_SERVER['REQUEST_METHOD'];

// foreach (self::$routes[$method] ?? [] as $route => $handler) {

//     $routePattern = preg_replace('#\{id\}#', '([0-9]+)', $route);

//     if (preg_match("#^$routePattern$#", $uri, $matches)) {
//         array_shift($matches);

//         return call_user_func_array($handler, $matches);
//     }
// }

// http_response_code(404);
// echo json_encode(["error" => "Not Found"]);
// }   

// public static function resolve() {
//     // $uri = $_SERVER['REQUEST_URI'];
//     $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
//     $uri = rtrim($uri, '/') ?: '/'; // يشيل الـ trailing slash
//     $method = $_SERVER['REQUEST_METHOD'];

//     $handler = self::$routes[$method][$uri] ?? null;

//     if (!$handler) {
//         http_response_code(404);
//         echo "Not Found";
//         return;
//     }

//     call_user_func($handler);
// }