<?php
// ============================================================
// app/core/Auth.php
// ============================================================

class Auth
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'secure' => false,   // true en HTTPS
                'httponly' => true,
                'samesite' => 'Strict',
            ]);
            session_start();
        }
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nombre'] = $user['nombre'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_rol'] = $user['rol'];
        $_SESSION['cliente_id'] = $user['cliente_id'];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function isLoggedIn(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    public static function rol(): string
    {
        return $_SESSION['user_rol'] ?? '';
    }

    public static function userId(): int
    {
        return (int) ($_SESSION['user_id'] ?? 0);
    }

    public static function clienteId(): ?int
    {
        return isset($_SESSION['cliente_id']) ? (int) $_SESSION['cliente_id'] : null;
    }

    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            header('Location: ' . APP_URL . '?module=auth&action=login');
            exit;
        }
    }

    public static function requireRole(string ...$roles): void
    {
        self::requireLogin();
        if (!in_array(self::rol(), $roles, true)) {
            http_response_code(403);
            include ROOT_PATH . '/app/views/errors/403.php';
            exit;
        }
    }

    /** Redirige al dashboard apropiado según rol */
    public static function redirectToDashboard(): void
    {
        $map = [
            'admin' => 'admin&action=clientes',
            'logistica' => 'logistica&action=bandeja',
            'cliente' => 'cliente&action=misSolicitudes',
        ];
        $mod = $map[self::rol()] ?? 'auth&action=login';
        header('Location: ' . APP_URL . '?module=' . $mod);
        exit;
    }
}
