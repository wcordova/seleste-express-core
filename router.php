<?php

/**
 * Servidor embebido de PHP cuando el document root es la raíz del repo.
 * Uso: php -S localhost:8080 router.php
 * Preferible: php spark serve --port 8080
 */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$publicFile = __DIR__ . '/public' . $uri;

if ($uri !== '/' && is_file($publicFile)) {
    $extension = strtolower(pathinfo($publicFile, PATHINFO_EXTENSION));
    $types = [
        'css'   => 'text/css',
        'js'    => 'text/javascript',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'gif'   => 'image/gif',
        'svg'   => 'image/svg+xml',
        'webp'  => 'image/webp',
        'ico'   => 'image/x-icon',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'map'   => 'application/json',
        'json'  => 'application/json',
    ];
    if (isset($types[$extension])) {
        header('Content-Type: ' . $types[$extension]);
    }
    readfile($publicFile);

    return true;
}

require __DIR__ . '/public/index.php';
