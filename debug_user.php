<?php
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/config/db.php';

try {
    $db = Database::getInstance();
    $stmt = $db->query("SELECT * FROM usuarios");
    $users = $stmt->fetchAll();
    
    foreach ($users as $u) {
        echo "ID: " . $u['id'] . "\n";
        echo "Email: [" . $u['email'] . "] (Len: " . strlen($u['email']) . ")\n";
        echo "Rol: " . $u['rol'] . "\n";
        echo "Activo: " . $u['activo'] . "\n";
        echo "Must Change: " . $u['must_change_password'] . "\n";
        echo "Hash: " . $u['password_hash'] . "\n";
        echo "-------------------\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
