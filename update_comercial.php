<?php
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/config/db.php';

try {
    $db = Database::getInstance();
    
    // Primero, verificamos si ya existe comercial@retorno.co para evitar duplicados
    $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = 'comercial@retorno.co'");
    $stmt->execute();
    if ($stmt->fetch()) {
        echo "El usuario comercial@retorno.co ya existe.\n";
        // Si ya existe, podemos eliminar el viejo si aún quedara
        $db->exec("DELETE FROM usuarios WHERE email = 'cliente@demo.co'");
    } else {
        $stmt = $db->prepare("UPDATE usuarios SET email = 'comercial@retorno.co', nombre = 'Comercial', rol = 'comercial' WHERE email = 'cliente@demo.co'");
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            echo "Usuario cliente@demo.co actualizado a comercial@retorno.co exitosamente.\n";
        } else {
            // Si por alguna razón no existía cliente@demo.co pero necesitamos el comercial, lo creamos
            $hash = password_hash('Admin1234', PASSWORD_BCRYPT, ['cost' => 12]);
            $stmt = $db->prepare("INSERT INTO usuarios (nombre, email, password_hash, rol, activo, must_change_password) VALUES ('Comercial', 'comercial@retorno.co', ?, 'comercial', 1, 0)");
            $stmt->execute([$hash]);
            echo "Usuario comercial@retorno.co insertado mediante fallback.\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
