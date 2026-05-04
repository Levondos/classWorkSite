<?php

class Route {
    public static function start(): void {
        $controllerName = 'Main';
        $actionName = 'index';
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $routes = explode('/', trim($path, '/'));

        if (!empty($routes[0])) {
            $controllerName = ucfirst(strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', $routes[0])));
        }

        if (!empty($routes[1])) {
            $actionName = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', $routes[1]));
        }

        $modelClass = 'Model_'.$controllerName;
        $controllerClass = 'Controller_'.$controllerName;
        $action = 'action_'.$actionName;
        $modelPath = 'application/models/'.$modelClass.'.php';
        $controllerPath = 'application/controllers/'.strtolower($controllerClass).'.php';

        if (file_exists($modelPath)) {
            require_once $modelPath;
        }

        if (!file_exists($controllerPath)) {
            self::ErrorPage404();
        }

        require_once $controllerPath;
        $controller = new $controllerClass();

        if (!method_exists($controller, $action)) {
            self::ErrorPage404();
        }

        $controller->$action();
    }

    public static function ErrorPage404(): void {
        http_response_code(404);
        require_once 'application/controllers/controller_404.php';
        $controller = new Controller_404();
        $controller->action_index();
        exit;
    }

    public static function Main(): void {
        header('Location: /');
        exit;
    }

    public static function Profile(): void {
        header('Location: /users/profile');
        exit;
    }

    public static function Register(): void {
        header('Location: /users/register');
        exit;
    }
}
