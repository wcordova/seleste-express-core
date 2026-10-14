<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class TarifaModel extends Model
{
    protected $table          = 'cla_tarifas';
    protected $primaryKey     = 'tarifa';
    protected $returnType     = 'object';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'tipo_producto',
        'producto',
        'pais',
        'ciudad',
        'monto',
        'descripcion',
        'user_add',
        'user_update',
        'date_update',
        'inactivo',
    ];
    protected $skipValidation = true;

    /**
     * @return list<object>
     */
    public function porPais(string $pais): array
    {
        return $this->db->table($this->table . ' a')
            ->select('a.tarifa, a.producto, a.monto, a.descripcion, a.inactivo, b.nombre AS des_tipo_producto, c.nombre AS des_producto, d.nombre AS des_ciudad')
            ->join('cla_tipo_producto b', 'b.tipo_producto = a.tipo_producto', 'inner')
            ->join('cla_productos c', 'c.producto = a.producto', 'inner')
            ->join('cla_ciudades d', 'd.ciudad = a.ciudad', 'left')
            ->where('a.pais', $pais)
            ->orderBy('a.tipo_producto', 'ASC')
            ->orderBy('a.producto', 'ASC')
            ->get()
            ->getResult();
    }
}
