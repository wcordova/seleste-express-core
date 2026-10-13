<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class PaisModel extends Model
{
    protected $table            = 'cla_paises';
    protected $primaryKey       = 'pais';
    protected $useAutoIncrement = false;
    protected $returnType       = 'object';
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'pais',
        'nombre',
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
        return $this->orderBy('pais', 'ASC')->findAll();
    }

    /**
     * @return list<object>
     */
    public function activos(): array
    {
        return $this->where('inactivo', 0)->orderBy('pais', 'ASC')->findAll();
    }
}
