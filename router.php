<?php
/**
 * Router para el servidor embebido de PHP (equivale al .htaccess de CI3).
 * Uso: php -S localhost:8000 router.php
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path !== '/' && is_file(__DIR__ . $path)) {
	return false;
}

if (getenv('CI_ENV')) {
	$_SERVER['CI_ENV'] = getenv('CI_ENV');
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/index.php';
