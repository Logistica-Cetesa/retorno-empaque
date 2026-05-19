<?php
// ============================================================
// app/core/Controller.php  –  Controlador base
// ============================================================

abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewPath = ROOT_PATH . '/app/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            die('Vista no encontrada: ' . $view);
        }
        include ROOT_PATH . '/app/views/layout/header.php';
        include $viewPath;
        include ROOT_PATH . '/app/views/layout/footer.php';
    }

    protected function renderPartial(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewPath = ROOT_PATH . '/app/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            die('Vista no encontrada: ' . $view);
        }
        include $viewPath;
    }

    protected function redirect(string $module, string $action = 'index', array $params = []): void
    {
        $url = APP_URL . 'public/index.php?module=' . $module . '&action=' . $action;
        foreach ($params as $k => $v) {
            $url .= '&' . urlencode($k) . '=' . urlencode((string) $v);
        }
        header('Location: ' . $url);
        exit;
    }

    protected function jsonResponse(array $data, int $code = 200): void
    {
        if (ob_get_length()) ob_clean();
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function flashMessage(string $type, string $msg): void
    {
        $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
    }

    protected function postParam(string $key, mixed $default = ''): mixed
    {
        return $_POST[$key] ?? $default;
    }

    protected function getParam(string $key, mixed $default = ''): mixed
    {
        return $_GET[$key] ?? $default;
    }

    protected function validateCsrf(): void
    {
        if (!CSRF::validate()) {
            http_response_code(403);
            die('Token CSRF inválido. Por favor recarga la página.');
        }
    }
}
