<?php
// ============================================================
// app/core/Router.php
// ============================================================

class Router
{
    private array $routes = [
        // module => controller class
        'auth' => 'AuthController',
        'cliente' => 'ClientePortalController',
        'logistica' => 'LogisticaController',
        'admin' => 'AdminController',
        'profile' => 'ProfileController',
        'solicitud_publica' => 'PublicRequestController',
    ];

    public function dispatch(): void
    {
        $module = $_GET['module'] ?? 'auth';
        $action = $_GET['action'] ?? 'index';

        // Sanitize
        $module = preg_replace('/[^a-z_]/', '', strtolower($module));
        $action = preg_replace('/[^a-zA-Z_]/', '', $action);

        $controllerClass = $this->routes[$module] ?? null;

        if (!$controllerClass || !class_exists($controllerClass)) {
            http_response_code(404);
            echo '404 – Módulo no encontrado';
            return;
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $action)) {
            http_response_code(404);
            echo '404 – Acción no encontrada';
            return;
        }

        $controller->$action();
    }
}
