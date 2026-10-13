<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'seg_usuarios';
    protected $primaryKey       = 'usuario';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'persona',
        'name',
        'pass',
        'fecha_expira',
        'user_add',
        'user_update',
        'date_update',
        'inactivo',
        'rol',
        'tipo_asociado',
    ];
    protected $validationRules   = [];
    protected $skipValidation    = true;

    public function findActiveByName(string $name): ?object
    {
        if ($name === '') {
            return null;
        }

        $row = $this->select('seg_usuarios.usuario, seg_usuarios.name, seg_usuarios.pass, seg_usuarios.rol, per.nombres, per.apellidos, per.email')
            ->join('seg_personas per', 'seg_usuarios.persona = per.persona', 'inner')
            ->where('seg_usuarios.name', $name)
            ->where('seg_usuarios.inactivo', 0)
            ->first();

        return $row ?: null;
    }
}
