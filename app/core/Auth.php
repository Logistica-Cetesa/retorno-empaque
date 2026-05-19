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
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    public static function login(array $user): void
    {
        // Workaround para bug crasheo servidor PHP nativo en Windows
        if (php_sapi_name() !== 'cli-server') {
            session_regenerate_id(true);
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nombre'] = $user['nombre'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_rol'] = $user['rol'];
        $_SESSION['cliente_id'] = $user['cliente_id'];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (php_sapi_name() !== 'cli-server') {
            @session_destroy();
        }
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

    /** If the user must change their password, redirect to profile and block everything else. */
    public static function checkForcePasswordChange(): void
    {
        if (!empty($_SESSION['force_password_change'])) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'msg' => '🔒 Debes cambiar tu contraseña temporal antes de continuar.',
            ];
            header('Location: ' . APP_URL . '?module=profile&action=index');
            exit;
        }
    }

    /** Redirige al dashboard apropiado según rol */
    public static function redirectToDashboard(): void
    {
        $rol = self::rol();
        $mod = match ($rol) {
            'admin' => 'admin&action=clientes',
            'logistica' => 'logistica&action=bandeja',
            'comercial' => 'cliente&action=misSolicitudes',
            'supervisor' => 'logistica&action=bandeja',
            default => 'profile&action=index',
        };
        header('Location: ' . APP_URL . '?module=' . $mod);
        exit;
    }
}
