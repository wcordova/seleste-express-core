<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table          = 'cla_productos';
    protected $primaryKey     = 'producto';
    protected $returnType     = 'object';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'tipo_producto',
        'nombre',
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
    public function listado(): array
    {
        return $this->db->table($this->table . ' p')
            ->select('p.producto, p.tipo_producto, p.nombre, p.descripcion, p.inactivo, t.nombre AS tipo_nombre')
            ->join('cla_tipo_producto t', 't.tipo_producto = p.tipo_producto', 'left')
            ->orderBy('p.producto', 'ASC')
            ->get()
            ->getResult();
    }

    /**
     * @return list<object>
     */
    public function activosPorTipo(int $tipoProducto): array
    {
        return $this->select('producto, nombre')
            ->where('tipo_producto', $tipoProducto)
            ->where('inactivo', 0)
            ->orderBy('nombre', 'ASC')
            ->findAll();
    }
}
