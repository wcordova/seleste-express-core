<?php

/**
 * E0: no arranca CodeIgniter. Los tests leen el árbol CI3 y, si hay MySQL, hacen SELECT de solo lectura.
 */
define('SELESTE_CI3_ROOT', dirname(__DIR__, 2));

$autoload = __DIR__ . '/vendor/autoload.php';
if (!is_file($autoload)) {
	fwrite(STDERR, "Ejecutar primero: cd tests/e0 && composer install\n");
	exit(1);
}
require $autoload;
