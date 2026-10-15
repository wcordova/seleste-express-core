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
        $ya = $this->db->table('neg_consolidado_orden')
            ->where('consolidado', $consolidado)
            ->where('orden', $orden)
            ->countAllResults();
        if ($ya > 0) {
            return false;
        }

        $this->db->transStart();
        $ok = $this->db->table('neg_consolidado_orden')->insert([
            'consolidado'    => $consolidado,
            'orden'          => $orden,
            'user'           => $usuario,
            'guia_madre'     => 0,
            'desconsolidado' => 0,
        ]);
        if ($ok) {
            $this->recontar($consolidado);
            $resultado = service('ordenEstado')->vincularConsolidado($orden, $consolidado, $usuario);
            $ok        = $resultado->ok;
        }
        if (! $ok) {
            $this->db->transRollback();

            return false;
        }
        $this->db->transComplete();

        return $this->db->transStatus() !== false;
    }

    public function quitar(int $consolidado, int $orden, int $usuario): bool
    {
        $this->db->transStart();
        $this->db->table('neg_consolidado_orden')
            ->where('consolidado', $consolidado)
            ->where('orden', $orden)
            ->delete();
        if ($this->db->affectedRows() < 1) {
            $this->db->transRollback();

            return false;
        }

        $this->recontar($consolidado);
        $resultado = service('ordenEstado')->liberarConsolidado($orden, $consolidado, $usuario);
        if (! $resultado->ok) {
            $this->db->transRollback();

            return false;
        }
        $this->db->transComplete();

        return $this->db->transStatus() !== false;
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

    public function desconsolidar(int $consolidado, int $orden, int $usuario): bool
    {
        $this->db->transStart();
        $this->db->table('neg_consolidado_orden')
            ->where('consolidado', $consolidado)
            ->where('orden', $orden)
            ->where('desconsolidado', 0)
            ->update(['desconsolidado' => 1]);
        if ($this->db->affectedRows() < 1) {
            $this->db->transRollback();

            return false;
        }

        $resultado = service('ordenEstado')->registrarDesconsolidado($orden, $consolidado, $usuario);
        if (! $resultado->ok) {
            $this->db->transRollback();

            return false;
        }
        $this->db->transComplete();

        return $this->db->transStatus() !== false;
    }

    /**
     * Cuenta las guías del consolidado. `neg_orden.consolidado` lo actualiza el servicio.
     */
    public function recontar(int $consolidado): void
    {
        $total = $this->db->table('neg_consolidado_orden')
            ->where('consolidado', $consolidado)
            ->countAllResults();
        $this->update($consolidado, ['cantidad_guias' => $total]);
    }
}
