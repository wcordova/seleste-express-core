<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Autorización de servidor.
 * admin = rol 1. guias = rol 1 (administrador) o 4 (envíos).
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('session') !== true) {
            return redirect()->to(site_url('login'));
        }

        $need = is_array($arguments) && isset($arguments[0]) ? (string) $arguments[0] : 'admin';
        $rol  = (int) session()->get('rol');
        $ok   = match ($need) {
            'admin' => $rol === 1,
            'guias' => $rol === 1 || $rol === 4,
            default => false,
        };

        if (! $ok) {
            return service('response')
                ->setStatusCode(403)
                ->setBody(view('errors/html/error_403'));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
