<?php
// router.php  –  Usado SOLO con el servidor integrado de PHP
// Ejecutar desde la raíz del proyecto:
//   php -S localhost:8080 router.php
//
// Permite servir archivos estáticos de /public/ y /uploads/
// sin necesitar Apache ni Nginx.

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Servir archivos estáticos desde /public/
$publicFile = __DIR__ . '/public' . $uri;
if ($uri !== '/' && file_exists($publicFile) && !is_dir($publicFile)) {
    return false; // Deja que el built-in server lo sirva
}

// Servir uploads directamente
if (str_starts_with($uri, '/uploads/')) {
    $uploadFile = __DIR__ . $uri;
    if (file_exists($uploadFile) && is_file($uploadFile)) {
        $ext = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            default => 'application/octet-stream',
        };
        header('Content-Type: ' . $mime);
        readfile($uploadFile);
        return;
    }
    http_response_code(404);
    echo 'Archivo no encontrado';
    return;
}

// Todo lo demás → front controller en /public/index.php
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/public/index.php';
$_SERVER['SCRIPT_NAME'] = '/index.php';
include __DIR__ . '/public/index.php';
