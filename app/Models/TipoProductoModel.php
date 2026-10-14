<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class TipoProductoModel extends Model
{
    protected $table          = 'cla_tipo_producto';
    protected $primaryKey     = 'tipo_producto';
    protected $returnType     = 'object';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'nombre',
        'user_add',
        'user_update',
        'date_update',
        'inactivo',
    ];
    protected $skipValidation = true;

    /**
     * @return list<object>
     */
    public function listado(): array
    {
        return $this->orderBy('tipo_producto', 'ASC')->findAll();
    }

    /**
     * @return list<object>
     */
    public function activos(): array
    {
        return $this->where('inactivo', 0)->orderBy('nombre', 'ASC')->findAll();
    }
}
