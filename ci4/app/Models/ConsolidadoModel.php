<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ConsolidadoModel extends Model
{
    protected $table          = 'neg_consolidado';
    protected $primaryKey     = 'consolidado';
    protected $returnType     = 'object';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'anio',
        'no_referencia',
        'cantidad_guias',
        'user',
        'observaciones',
        'embarque',
        'estado',
    ];
    protected $skipValidation = true;

    /**
     * @param list<int> $estados
     * @return list<object>
     */
    public function porEstados(array $estados): array
    {
        return $this->whereIn('estado', $estados)->orderBy('consolidado', 'DESC')->findAll();
    }

    /**
     * @return list<object>
     */
    public function asignadas(int $consolidado, ?int $desconsolidado = null): array
    {
        $builder = $this->db->table('neg_consolidado_orden a')
            ->select('b.orden, b.anio, b.origen, b.destino, b.estado, a.guia_madre, a.desconsolidado, co.nombres AS origen_nombres, co.apellidos AS origen_apellidos, cio.nombre AS ciudad_origen_nombre')
            ->join('neg_orden b', 'b.orden = a.orden', 'inner')
            ->join('neg_cliente co', 'co.cliente = b.cliente_origen', 'left')
            ->join('cla_ciudades cio', 'cio.ciudad = b.ciudad_origen', 'left')
            ->where('a.consolidado', $consolidado);
        if ($desconsolidado !== null) {
            $builder->where('a.desconsolidado', $desconsolidado);
        }

        return $builder->orderBy('b.orden', 'ASC')->get()->getResult();
    }

    public function asignar(int $consolidado, int $orden, int $usuario): bool
    {
        $ok = $this->db->table('neg_consolidado_orden')->insert([
            'consolidado'    => $consolidado,
            'orden'          => $orden,
            'user'           => $usuario,
            'guia_madre'     => 0,
            'desconsolidado' => 0,
        ]);
        if ($ok) {
            $this->recontar($consolidado);
        }

        return (bool) $ok;
    }

    public function quitar(int $consolidado, int $orden): bool
    {
        $ok = $this->db->table('neg_consolidado_orden')
            ->where('consolidado', $consolidado)
            ->where('orden', $orden)
            ->delete();
        if ($ok) {
            $this->recontar($consolidado);
        }

        return (bool) $ok;
    }

    public function marcarMadre(int $consolidado, int $orden, string $referencia): bool
    {
        $this->db->table('neg_consolidado_orden')
            ->where('consolidado', $consolidado)
            ->update(['guia_madre' => 0]);
        $ok = $this->db->table('neg_consolidado_orden')
            ->where('consolidado', $consolidado)
            ->where('orden', $orden)
            ->update(['guia_madre' => 1]);

        return $ok && $this->update($consolidado, ['no_referencia' => $referencia]);
    }

    public function desconsolidar(int $consolidado, int $orden): bool
    {
        return $this->db->table('neg_consolidado_orden')
            ->where('consolidado', $consolidado)
            ->where('orden', $orden)
            ->where('desconsolidado', 0)
            ->update(['desconsolidado' => 1]);
    }

    /**
     * Misma cuenta que el trigger AFTER INSERT/DELETE. No toca `neg_orden.estado`:
     * eso lo hace el trigger (11 al asignar, 1 al quitar).
     */
    public function recontar(int $consolidado): void
    {
        $total = $this->db->table('neg_consolidado_orden')
            ->where('consolidado', $consolidado)
            ->countAllResults();
        $this->update($consolidado, ['cantidad_guias' => $total]);
    }
}
