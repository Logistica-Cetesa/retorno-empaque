<?php
// Script temporal para restaurar el acceso a los usuarios
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/config/db.php';

try {
    $db = Database::getInstance();
    
    // Admin1234
    $hashAdmin = password_hash('Admin1234', PASSWORD_BCRYPT, ['cost' => 12]);
    // Log12345
    $hashLog = password_hash('Log12345', PASSWORD_BCRYPT, ['cost' => 12]);
    
    $updates = [
        ['email' => 'admin@retorno.co', 'pass' => 'Admin1234', 'rol' => 'admin'],
        ['email' => 'auxflota@cetesa.com.co', 'pass' => 'Admin1234', 'rol' => 'admin'],
        ['email' => 'logistica@retorno.co', 'pass' => 'Log12345', 'rol' => 'logistica'],
        ['email' => 'cliente@demo.co', 'pass' => 'Admin1234', 'rol' => 'comercial'],
    ];

    foreach ($updates as $u) {
        $hash = password_hash($u['pass'], PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $db->prepare("UPDATE usuarios SET password_hash = ?, activo = 1, must_change_password = 0 WHERE email = ?");
        $stmt->execute([$hash, $u['email']]);
        echo "Actualizado: {$u['email']} con contraseña: {$u['pass']}\n";
    }

    echo "\nTodos los usuarios han sido actualizados exitosamente.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
