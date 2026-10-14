<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ApiTokenModel extends Model
{
    protected $table          = 'seg_api_tokens';
    protected $primaryKey     = 'token';
    protected $returnType     = 'object';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'usuario',
        'token_hash',
        'dispositivo',
        'expira',
        'last_used',
        'revocado',
        'date_add',
    ];
    protected $skipValidation = true;

    public function porHash(string $hash): ?object
    {
        if ($hash === '') {
            return null;
        }

        $row = $this->where('token_hash', $hash)->first();

        return $row ?: null;
    }
}
