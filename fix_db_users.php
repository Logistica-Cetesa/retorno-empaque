<?php
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/config/db.php';

try {
    $db = Database::getInstance();
    
    // 1. Trim all emails
    $stmt = $db->query("SELECT id, email FROM usuarios");
    $users = $stmt->fetchAll();
    foreach ($users as $u) {
        $trimmed = trim($u['email']);
        if ($trimmed !== $u['email']) {
            $upd = $db->prepare("UPDATE usuarios SET email = ? WHERE id = ?");
            $upd->execute([$trimmed, $u['id']]);
            echo "Email recortado para ID {$u['id']}: [{$trimmed}]\n";
        }
    }

    // 2. Fix roles (comercial)
    $stmt = $db->prepare("UPDATE usuarios SET rol = 'comercial' WHERE email = 'cliente@demo.co'");
    $stmt->execute();
    echo "Rol actualizado para cliente@demo.co a 'comercial'.\n";

    // 3. Reset password for cliente@demo.co again just in case
    $hash = password_hash('Admin1234', PASSWORD_BCRYPT, ['cost' => 12]);
    $stmt = $db->prepare("UPDATE usuarios SET password_hash = ?, activo = 1, must_change_password = 0 WHERE email = 'cliente@demo.co'");
    $stmt->execute([$hash]);
    echo "Contraseña restaurada para cliente@demo.co: Admin1234\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
