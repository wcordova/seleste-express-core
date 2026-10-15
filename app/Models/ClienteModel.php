<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ClienteModel extends Model
{
    protected $table          = 'neg_cliente';
    protected $primaryKey     = 'cliente';
    protected $returnType     = 'object';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'cui',
        'nombres',
        'apellidos',
        'correo',
        'telefono',
        'pais',
        'ciudad',
        'direccion1',
        'codigo_postal',
        'nit',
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
        return $this->db->table($this->table . ' a')
            ->select('a.*, b.nombre AS pais_nombre')
            ->join('cla_paises b', 'b.pais = a.pais', 'left')
            ->orderBy('a.cliente', 'ASC')
            ->get()
            ->getResult();
    }

    public function ficha(int $cliente): ?object
    {
        $row = $this->db->table($this->table . ' a')
            ->select('a.*, b.nombre AS pais_nombre, c.nombre AS ciudad_nombre')
            ->join('cla_paises b', 'b.pais = a.pais', 'left')
            ->join('cla_ciudades c', 'c.ciudad = a.ciudad', 'left')
            ->where('a.cliente', $cliente)
            ->get()
            ->getRow();

        return $row ?: null;
    }

    public function nitTomado(string $nit, ?int $excepto = null): ?object
    {
        if ($nit === '') {
            return null;
        }

        $builder = $this->where('nit', $nit);
        if ($excepto !== null) {
            $builder->where('cliente !=', $excepto);
        }

        $row = $builder->first();

        return $row ?: null;
    }
}
