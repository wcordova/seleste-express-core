<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class EmbarqueModel extends Model
{
    protected $table          = 'neg_embarque';
    protected $primaryKey     = 'embarque';
    protected $returnType     = 'object';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'descripcion',
        'estado',
        'user_add',
        'user_update',
        'date_update',
    ];
    protected $skipValidation = true;

    /**
     * @return list<object>
     */
    public function listado(?int $estado = null): array
    {
        $consulta = $this->resumen();
        if ($estado !== null) {
            $consulta->where('a.estado', $estado);
        }

        return $consulta->orderBy('a.embarque', 'ASC')->get()->getResult();
    }

    public function detalle(int $embarque): ?object
    {
        $row = $this->resumen()->where('a.embarque', $embarque)->get()->getRow();

        return $row ?: null;
    }

    private function resumen()
    {
        return $this->db->table($this->table . ' a')
            ->select(
                'a.embarque, a.descripcion, a.estado, a.user_add, u.name AS usuario, '
                . 'COUNT(b.consolidado) AS cant_consolidados, '
                . 'COUNT(c.orden) AS cant_ordenes, '
                . 'SUM(CASE WHEN e.cobro_origen_destino = 0 THEN d.tarifa ELSE 0 END) AS cobro_origen, '
                . 'SUM(CASE WHEN e.cobro_origen_destino = 1 THEN d.tarifa ELSE 0 END) AS cobro_destino, '
                . 'SUM(CASE WHEN d.envios_domesticos > 0 THEN d.envios_domesticos ELSE 0 END) AS envio_domesticos',
                false
            )
            ->join('neg_consolidado b', 'b.embarque = a.embarque', 'left')
            ->join('neg_consolidado_orden c', 'c.consolidado = b.consolidado', 'left')
            ->join('neg_detalle_orden d', 'd.orden = c.orden', 'left')
            ->join('neg_orden e', 'e.orden = c.orden', 'left')
            ->join('seg_usuarios u', 'u.usuario = a.user_add', 'left')
            ->groupBy('a.embarque')
            ->groupBy('a.descripcion')
            ->groupBy('a.estado')
            ->groupBy('a.user_add')
            ->groupBy('u.name');
    }
}
