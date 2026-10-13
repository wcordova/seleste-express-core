<?php

declare(strict_types=1);

if (! function_exists('ci3_url')) {
    /**
     * URL hacia la app CI3 (sigue viva). Incluye index.php como site_url() de CI3.
     */
    function ci3_url(string $path = ''): string
    {
        $base = rtrim((string) config('App')->ci3BaseURL, '/') . '/';
        $path = ltrim($path, '/');
        if ($path === '') {
            return $base;
        }

        return $base . 'index.php/' . $path;
    }
}

if (! function_exists('assets_url')) {
    /**
     * Assets Beagle servidos desde ci4/public (symlink a public/ de CI3).
     */
    function assets_url(string $path = ''): string
    {
        return base_url('assets/' . ltrim($path, '/'));
    }
}
