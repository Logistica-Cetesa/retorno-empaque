<?php
// Script para asignar cliente al usuario comercial demo
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/config/db.php';

try {
    $db = Database::getInstance();
    $stmt = $db->prepare("UPDATE usuarios SET cliente_id = 1 WHERE email = 'cliente@demo.co'");
    $stmt->execute();
    echo "Usuario cliente@demo.co asignado a la empresa ID 1.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
