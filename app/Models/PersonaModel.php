<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class PersonaModel extends Model
{
    protected $table          = 'seg_personas';
    protected $primaryKey     = 'persona';
    protected $returnType     = 'object';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'nombres',
        'apellidos',
        'cui',
        'email',
        'telefono',
        'sexo',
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
        return $this->orderBy('persona', 'ASC')->findAll();
    }
}
