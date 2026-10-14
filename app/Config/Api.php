<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * API móvil /api/v1.
 *
 * En .env: api.tokenDays, api.loginCapacity, api.loginWindow, api.perPage.
 */
class Api extends BaseConfig
{
    /** Días de vida del bearer. 30 si no se configura. */
    public int $tokenDays = 30;

    /** Intentos de login por IP antes de responder 429. */
    public int $loginCapacity = 10;

    /** Ventana del throttle, en segundos. */
    public int $loginWindow = 60;

    public int $perPage = 20;
}
