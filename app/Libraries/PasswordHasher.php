<?php

declare(strict_types=1);

namespace App\Libraries;

/**
 * Verificación dual: SHA-1 legado (CI3) y password_hash para cuentas nuevas.
 * No reescribe hashes existentes de un golpe. Desde E3, `seg_usuarios.pass` es
 * varchar(255) y las cuentas nuevas o editadas guardan password_hash.
 */
class PasswordHasher
{
    public function verify(string $plain, string $stored): bool
    {
        if ($plain === '' || $stored === '') {
            return false;
        }

        if ($this->isModernHash($stored)) {
            return password_verify($plain, $stored);
        }

        return hash_equals($stored, sha1($plain));
    }

    public function hash(string $plain): string
    {
        return password_hash($plain, PASSWORD_DEFAULT);
    }

    /**
     * CI3 manda Base64 desde JS; si el JS no corre, llega texto plano.
     *
     * @return list<string>
     */
    public function candidatesFromPosted(string $posted): array
    {
        $candidates = [$posted];
        $decoded    = base64_decode($posted, true);
        if (is_string($decoded) && $decoded !== '' && $decoded !== $posted) {
            $candidates[] = $decoded;
        }

        return array_values(array_unique($candidates));
    }

    private function isModernHash(string $stored): bool
    {
        return str_starts_with($stored, '$2y$')
            || str_starts_with($stored, '$2a$')
            || str_starts_with($stored, '$2b$')
            || str_starts_with($stored, '$argon2');
    }
}
