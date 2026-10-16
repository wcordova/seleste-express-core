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

    /**
     * Tipos activos con al menos una tarifa vigente para el país de destino.
     *
     * @return list<object>
     */
    public function activosPorPais(string $pais): array
    {
        return $this->db->table($this->table . ' t')
            ->distinct()
            ->select('t.tipo_producto, t.nombre')
            ->join('cla_tarifas r', 'r.tipo_producto = t.tipo_producto', 'inner')
            ->where('t.inactivo', 0)
            ->where('r.inactivo', 0)
            ->where('r.pais', $pais)
            ->orderBy('t.nombre', 'ASC')
            ->get()
            ->getResult();
    }
}
