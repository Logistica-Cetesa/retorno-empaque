<?php
// router.php  –  Usado SOLO con el servidor integrado de PHP
// Ejecutar desde la raíz del proyecto:
//   php -S localhost:8080 router.php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

$serveFile = function (string $filePath) {
    if (file_exists($filePath) && is_file($filePath)) {
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'css' => 'text/css',
            'js' => 'application/javascript',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'webp' => 'image/webp',
            default => 'application/octet-stream',
        };
        header('Content-Type: ' . $mime);
        readfile($filePath);
        return true;
    }
    return false;
};

// Servir archivos estáticos desde /public/
$publicFile = __DIR__ . '/public' . $uri;
if ($uri !== '/' && str_starts_with($uri, '/assets/')) {
    if ($serveFile($publicFile)) {
        return;
    }
}

// Servir archivos desde /uploads/
if (str_starts_with($uri, '/uploads/')) {
    $uploadFile = __DIR__ . $uri;
    if ($serveFile($uploadFile)) {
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
