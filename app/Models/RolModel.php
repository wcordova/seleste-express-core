<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class RolModel extends Model
{
    protected $table          = 'seg_roles';
    protected $primaryKey     = 'rol';
    protected $returnType     = 'object';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'nombre',
        'descripcion',
        'inactivo',
        'user_add',
        'user_update',
        'date_update',
    ];
    protected $skipValidation = true;

    /**
     * @return list<object>
     */
    public function listado(): array
    {
        return $this->orderBy('rol', 'ASC')->findAll();
    }
}
