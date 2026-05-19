<?php
echo "Script cargado...\n";
require_once dirname(__DIR__) . '/config/env.php';

class Database {
    private static ?PDO $instance = null;
    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            // Usar credenciales del usuario
            self::$instance = new PDO($dsn, 'pma_admin', 'TuClave#2025');
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }
        return self::$instance;
    }
}

try {
    echo "Conectando...\n";
    $db = Database::getInstance();
    $stmt = $db->query("DESCRIBE obras");
    echo "Columnas de obras:\n";
    foreach ($stmt->fetchAll() as $row) {
        echo "- " . $row['Field'] . "\n";
    }
} catch (Throwable $e) {
    echo "Error atrapado: " . $e->getMessage() . "\n";
}
exit;
