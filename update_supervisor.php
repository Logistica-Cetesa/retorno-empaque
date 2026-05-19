<?php
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/config/db.php';

try {
    $db = Database::getInstance();
    
    // Primero asegurar que el ENUM soporta 'supervisor'
    $db->exec("ALTER TABLE usuarios MODIFY COLUMN rol ENUM('admin', 'logistica', 'comercial', 'supervisor') NOT NULL");

    // Check if exists
    $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = 'supervisor@retorno.co'");
    $stmt->execute();
    if ($stmt->fetch()) {
        echo "El usuario supervisor@retorno.co ya existe.\n";
    } else {
        $hash = password_hash('Admin1234', PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $db->prepare("INSERT INTO usuarios (nombre, email, password_hash, rol, activo, must_change_password) VALUES ('Supervisor', 'supervisor@retorno.co', ?, 'supervisor', 1, 0)");
        $stmt->execute([$hash]);
        echo "Usuario supervisor@retorno.co insertado exitosamente.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
