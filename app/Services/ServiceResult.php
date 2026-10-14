<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Resultado de un caso de uso. La web lo vuelve flash; la API, JSON.
 */
final class ServiceResult
{
    /**
     * @param array<string, string> $mensajes
     */
    private function __construct(
        public readonly bool $ok,
        public readonly mixed $data,
        public readonly string $error,
        public readonly array $mensajes,
        public readonly int $status,
    ) {
    }

    public static function ok(mixed $data = null, int $status = 200): self
    {
        return new self(true, $data, '', [], $status);
    }

    /**
     * @param array<string, string> $mensajes
     */
    public static function fail(string $error, int $status = 400, array $mensajes = []): self
    {
        return new self(false, null, $error, $mensajes, $status);
    }
}
