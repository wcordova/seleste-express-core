<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class CiudadModel extends Model
{
    protected $table          = 'cla_ciudades';
    protected $primaryKey     = 'ciudad';
    protected $returnType     = 'object';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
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
    public function porPais(string $pais): array
    {
        return $this->where('pais', $pais)->orderBy('nombre', 'ASC')->findAll();
    }

    /**
     * @return list<object>
     */
    public function activasPorPais(string $pais): array
    {
        return $this->select('ciudad, nombre')
            ->where('pais', $pais)
            ->where('inactivo', 0)
            ->orderBy('nombre', 'ASC')
            ->findAll();
    }
}
