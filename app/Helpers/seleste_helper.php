<?php

declare(strict_types=1);

if (! function_exists('assets_url')) {
    /**
     * Assets del tema Beagle, servidos desde public/assets.
     */
    function assets_url(string $path = ''): string
    {
        return base_url('assets/' . ltrim($path, '/'));
    }
}
