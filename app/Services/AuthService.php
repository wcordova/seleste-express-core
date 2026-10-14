<?php

declare(strict_types=1);

namespace App\Services;

use App\Libraries\PasswordHasher;
use App\Models\UserModel;

class AuthService
{
    public function __construct(
        private readonly UserModel $users,
        private readonly PasswordHasher $hasher,
    ) {
    }

    public function attempt(string $username, string $password): ?object
    {
        $user = $this->users->findActiveByName($username);
        if ($user === null) {
            return null;
        }

        $stored = (string) $user->pass;
        foreach ($this->hasher->candidatesFromPosted($password) as $plain) {
            if ($this->hasher->verify($plain, $stored)) {
                return $user;
            }
        }

        return null;
    }

    /**
     * @param object{nombres:string,apellidos:string,email:string,usuario:int|string,rol:int|string} $user
     */
    public function establishSession(object $user, string $cambio): void
    {
        $nombre = trim((string) $user->nombres . ' ' . (string) $user->apellidos);
        session()->set([
            'nombre'  => $nombre,
            'email'   => (string) $user->email,
            'usuario' => $user->usuario,
            'rol'     => $user->rol,
            'session' => true,
            'cambio'  => $cambio,
        ]);
        session()->regenerate(true);
    }

    public function destroySession(): void
    {
        session()->remove(['nombre', 'email', 'usuario', 'rol', 'session', 'cambio']);
        // En PHPUnit, Session::destroy() no llama a session_destroy(); las claves igual quedan fuera.
        session()->destroy();
    }

    public function isLoggedIn(): bool
    {
        return session()->get('session') === true;
    }
}
