<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ApiTokenModel;
use App\Models\UserModel;
use Config\Api;

/**
 * Emite y valida bearers. El texto plano se devuelve una sola vez; en BD queda SHA-256.
 */
class ApiTokenService
{
    public function __construct(
        private readonly ApiTokenModel $tokens,
        private readonly UserModel $users,
        private readonly ApiContext $context,
    ) {
    }

    /**
     * @return array{token: string, expira: string, id: int}
     */
    public function emitir(int $usuario, ?string $dispositivo): array
    {
        $plano = bin2hex(random_bytes(32));
        $dias  = config(Api::class)->tokenDays;
        if ($dias < 1) {
            $dias = 30;
        }

        $expira = date('Y-m-d H:i:s', strtotime('+' . $dias . ' days'));
        $id     = (int) $this->tokens->insert([
            'usuario'     => $usuario,
            'token_hash'  => hash('sha256', $plano),
            'dispositivo' => $this->dispositivo($dispositivo),
            'expira'      => $expira,
            'revocado'    => 0,
            'date_add'    => date('Y-m-d H:i:s'),
        ], true);

        return [
            'token'  => $plano,
            'expira' => $expira,
            'id'     => $id,
        ];
    }

    /**
     * @return array{ok: true}|array{ok: false, error: string}
     */
    public function autenticar(string $plano): array
    {
        $this->context->clear();
        $row = $this->tokens->porHash(hash('sha256', $plano));
        if ($row === null) {
            return ['ok' => false, 'error' => 'Token inválido.'];
        }

        if ((int) $row->revocado === 1) {
            return ['ok' => false, 'error' => 'El token fue revocado.'];
        }

        $expira = strtotime((string) $row->expira);
        if ($expira === false || $expira < time()) {
            return ['ok' => false, 'error' => 'El token expiró.'];
        }

        $user = $this->users->findActiveById((int) $row->usuario);
        if ($user === null) {
            return ['ok' => false, 'error' => 'El usuario ya no está activo.'];
        }

        $this->tokens->update((int) $row->token, [
            'last_used' => date('Y-m-d H:i:s'),
        ]);

        $this->context->usuarioId = (int) $user->usuario;
        $this->context->rol       = (int) $user->rol;
        $this->context->tokenId   = (int) $row->token;
        $this->context->nombre    = trim((string) $user->nombres . ' ' . (string) $user->apellidos);
        $this->context->email     = (string) ($user->email ?? '');

        return ['ok' => true];
    }

    public function revocar(int $tokenId): void
    {
        if ($tokenId <= 0) {
            return;
        }

        $this->tokens->update($tokenId, ['revocado' => 1]);
    }

    private function dispositivo(?string $dispositivo): ?string
    {
        $dispositivo = trim((string) $dispositivo);

        if ($dispositivo === '') {
            return null;
        }

        return substr($dispositivo, 0, 120);
    }
}
