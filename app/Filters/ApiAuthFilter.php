<?php

declare(strict_types=1);

namespace App\Filters;

use App\Services\ApiTokenService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Authorization: Bearer. 401 JSON si falta, expiró o fue revocado.
 * No abre sesión PHP: el usuario queda en ApiContext.
 */
class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine('Authorization');
        if (! preg_match('/^Bearer\s+(\S+)$/i', $header, $coincide)) {
            return $this->denegar('Token ausente.');
        }

        /** @var ApiTokenService $tokens */
        $tokens = service('apiTokens');
        $resultado = $tokens->autenticar($coincide[1]);
        if ($resultado['ok'] !== true) {
            return $this->denegar($resultado['error']);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }

    private function denegar(string $mensaje): ResponseInterface
    {
        return service('response')
            ->setStatusCode(401)
            ->setJSON([
                'error'    => $mensaje,
                'mensajes' => (object) [],
            ]);
    }
}
