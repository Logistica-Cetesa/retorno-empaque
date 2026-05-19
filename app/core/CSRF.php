<?php
// ============================================================
// app/core/CSRF.php
// ============================================================

class CSRF
{
    private const TOKEN_KEY = '_csrf_token';

    public static function generate(): string
    {
        if (empty($_SESSION[self::TOKEN_KEY])) {
            $_SESSION[self::TOKEN_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::TOKEN_KEY];
    }

    public static function validate(): bool
    {
        $token = $_POST['_csrf_token']
            ?? $_SERVER['HTTP_X_CSRF_TOKEN']
            ?? '';
        if (empty($_SESSION[self::TOKEN_KEY]))
            return false;
        $valid = hash_equals($_SESSION[self::TOKEN_KEY], $token);
        // Rotar token tras validación exitosa (Comentado para AJAX)
        /*
        if ($valid) {
            unset($_SESSION[self::TOKEN_KEY]);
        }
        */
        return $valid;
    }

    /** Campo hidden listo para insertar en formularios */
    public static function hiddenField(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . self::generate() . '">';
    }
}
