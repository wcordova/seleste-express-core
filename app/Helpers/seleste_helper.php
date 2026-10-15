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

if (! function_exists('estado_texto')) {
    /**
     * Ciclo de vida de la orden: 0 iniciado, 1 completado, 3 cancelado.
     */
    function estado_texto(int $estado): string
    {
        return match ($estado) {
            0       => 'Iniciado',
            1       => 'Completado',
            3       => 'Cancelado',
            default => (string) $estado,
        };
    }
}

if (! function_exists('tracking_texto')) {
    /**
     * Avance del envío. NULL es sin enviar.
     */
    function tracking_texto(mixed $tracking): string
    {
        if ($tracking === null || $tracking === '') {
            return 'Sin enviar';
        }

        return match ((int) $tracking) {
            1       => 'Enviada',
            2       => 'Recibida',
            3       => 'Finalizada',
            default => (string) $tracking,
        };
    }
}
