<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Misma regla que RoleFilter, en JSON.
 * admin = rol 1. guias = rol 1 (administrador) o 4 (envíos).
 */
class ApiRoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $ctx = service('apiContext');
        if (! $ctx->autenticado()) {
            return service('response')->setStatusCode(401)->setJSON([
                'error'    => 'Token ausente.',
                'mensajes' => (object) [],
            ]);
        }

        $need = is_array($arguments) && isset($arguments[0]) ? (string) $arguments[0] : 'admin';
        $ok   = match ($need) {
            'admin' => $ctx->rol === 1,
            'guias' => $ctx->rol === 1 || $ctx->rol === 4,
            default => false,
        };

        if (! $ok) {
            return service('response')->setStatusCode(403)->setJSON([
                'error'    => 'No tiene permiso para esta acción.',
                'mensajes' => (object) [],
            ]);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
