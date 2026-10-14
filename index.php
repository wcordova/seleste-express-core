<?php

/**
 * Si el document root del servidor es la raíz del repo, arranca el front de public/.
 * Con `php spark serve` el document root ya es public/ y este archivo no interviene.
 */
require __DIR__ . '/public/index.php';
