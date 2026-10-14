<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\ApiController;
use App\Libraries\PasswordHasher;
use App\Models\UserModel;
use App\Services\AuthService;
use App\Services\InputRules;
use Config\Api;

class Auth extends ApiController
{
    public function login()
    {
        $api = config(Api::class);
        // ::1 (localhost en IPv6) lleva ":" y la caché de CI4 rechaza esa clave.
        $key = 'api-login-' . hash('sha256', $this->request->getIPAddress());
        if (service('throttler')->check($key, max(1, $api->loginCapacity), max(1, $api->loginWindow)) === false) {
            return $this->fail('Demasiados intentos. Espere un momento.', 429);
        }

        $input   = $this->input();
        $errores = InputRules::errores([
            'username'    => 'required|max_length[30]',
            'password'    => 'required|max_length[255]',
            'dispositivo' => 'permit_empty|max_length[120]',
        ], $input);
        if ($errores !== []) {
            return $this->fail(InputRules::texto($errores), 422, $errores);
        }

        $auth = new AuthService(model(UserModel::class), new PasswordHasher());

        try {
            $user = $auth->attempt((string) $input['username'], (string) $input['password']);
        } catch (\Throwable $e) {
            log_message('error', 'Login API BD: {msg}', ['msg' => $e->getMessage()]);

            return $this->fail('No se pudo validar el usuario.', 500);
        }

        if ($user === null) {
            return $this->fail('Credenciales inválidas.', 401);
        }

        $rol = (int) $user->rol;
        if ($rol !== 1 && $rol !== 4) {
            return $this->fail('Este rol no puede usar la aplicación.', 403);
        }

        $cambio = service('tipoCambio')->delDia((int) $user->usuario);
        $emitido = service('apiTokens')->emitir(
            (int) $user->usuario,
            isset($input['dispositivo']) ? (string) $input['dispositivo'] : null,
        );

        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setStatusCode(200)
            ->setJSON([
                'data' => [
                    'token'  => $emitido['token'],
                    'expira' => $emitido['expira'],
                    'usuario' => [
                        'usuario' => (int) $user->usuario,
                        'nombre'  => trim((string) $user->nombres . ' ' . (string) $user->apellidos),
                        'email'   => (string) ($user->email ?? ''),
                        'rol'     => $rol,
                    ],
                    'tipo_cambio' => [
                        'cambio' => $cambio['cambio'],
                        'fecha'  => $cambio['fecha'],
                    ],
                ],
            ]);
    }

    public function logout()
    {
        $ctx = service('apiContext');
        service('apiTokens')->revocar($ctx->tokenId);
        $ctx->clear();

        return $this->ok(['revocado' => true]);
    }

    public function me()
    {
        $ctx    = service('apiContext');
        $cambio = service('tipoCambio')->lectura();

        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON([
                'data' => [
                    'usuario' => [
                        'usuario' => $ctx->usuarioId,
                        'nombre'  => $ctx->nombre,
                        'email'   => $ctx->email,
                        'rol'     => $ctx->rol,
                    ],
                    'tipo_cambio' => $cambio,
                ],
            ]);
    }
}
