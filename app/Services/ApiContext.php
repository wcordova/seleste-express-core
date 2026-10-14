<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Usuario del bearer en la petición actual.
 * Es un servicio compartido: el filtro lo llena y el controlador lo lee.
 */
final class ApiContext
{
    public int $usuarioId = 0;

    public int $rol = 0;

    public int $tokenId = 0;

    public string $nombre = '';

    public string $email = '';

    public function clear(): void
    {
        $this->usuarioId = 0;
        $this->rol       = 0;
        $this->tokenId   = 0;
        $this->nombre    = '';
        $this->email     = '';
    }

    public function autenticado(): bool
    {
        return $this->usuarioId > 0 && $this->tokenId > 0;
    }
}
