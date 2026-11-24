<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class OrdenModel extends Model
{
    public const INICIADA   = 0;
    public const COMPLETADA = 1;
    public const CANCELADA  = 3;

    public const TRACKING_ENVIADA    = 1;
    public const TRACKING_RECIBIDA   = 2;
    public const TRACKING_FINALIZADA = 3;

    protected $table          = 'neg_orden';
    protected $primaryKey     = 'orden';
    protected $returnType     = 'object';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'anio',
        'origen',
        'ciudad_origen',
        'destino',
        'ciudad_destino',
        'cliente_origen',
        'cliente_destino',
        'cobro_origen_destino',
        'estado',
        'tracking',
        'consolidado',
        'user',
        'embarque',
    ];
    protected $skipValidation = true;

    /**
     * Guías en trabajo: iniciadas y completadas que aún no salen (tracking NULL).
     *
     * @return list<object>
     */
    public function iniciadas(): array
    {
        return $this->base()
            ->groupStart()
                ->where('o.estado', self::INICIADA)
                ->orGroupStart()
                    ->where('o.estado', self::COMPLETADA)
                    ->where('o.tracking', null)
                ->groupEnd()
            ->groupEnd()
            ->orderBy('o.orden', 'DESC')->get()->getResult();
    }

    /**
     * Guías completadas en cualquier punto del envío.
     *
     * @param bool|null $consolidadas true solo consolidadas, false solo sueltas, null todas
     * @param int|null  $tracking     0 sin enviar, 1-3 tracking, null todos
     * @return list<object>
     */
    public function completadas(?bool $consolidadas = null, ?int $tracking = null): array
    {
        $builder = $this->base()->where('o.estado', self::COMPLETADA);
        if ($consolidadas === true) {
            $builder->where('o.consolidado IS NOT NULL', null, false);
        } elseif ($consolidadas === false) {
            $builder->where('o.consolidado', null);
        }
        if ($tracking === 0) {
            $builder->where('o.tracking', null);
        } elseif ($tracking !== null) {
            $builder->where('o.tracking', $tracking);
        }

        return $builder->orderBy('o.orden', 'DESC')->get()->getResult();
    }

    /**
     * @param list<int> $estados
     * @return list<object>
     */
    public function porEstados(array $estados, ?int $tracking = null, bool $sinTracking = false, bool $sinConsolidado = false): array
    {
        return $this->listado($estados, $tracking, $sinTracking, $sinConsolidado);
    }

    public static function trackingDe(object $row): ?int
    {
        if (! isset($row->tracking) || $row->tracking === null || $row->tracking === '') {
            return null;
        }

        return (int) $row->tracking;
    }

    public static function consolidadoDe(object $row): ?int
    {
        if (! isset($row->consolidado) || $row->consolidado === null || $row->consolidado === '') {
            return null;
        }

        return (int) $row->consolidado;
    }

    /**
     * Código de barra `origen-anio-orden`. El tercer tramo es el id.
     */
    public static function idDesdeCodigo(string $codigo): int
    {
        $codigo = trim($codigo);
        if (str_contains($codigo, '-')) {
            $partes = explode('-', $codigo);

            return isset($partes[2]) ? (int) $partes[2] : 0;
        }

        return (int) $codigo;
    }

    /**
     * @param list<int> $estados
     * @return list<object>
     */
    private function listado(array $estados, ?int $tracking = null, bool $sinTracking = false, bool $sinConsolidado = false): array
    {
        $builder = $this->base();

        if ($estados !== []) {
            $builder->whereIn('o.estado', $estados);
        }
        if ($sinTracking) {
            $builder->where('o.tracking', null);
        } elseif ($tracking !== null) {
            $builder->where('o.tracking', $tracking);
        }
        if ($sinConsolidado) {
            $builder->where('o.consolidado', null);
        }

        return $builder->orderBy('o.orden', 'DESC')->get()->getResult();
    }

    private function base(): \CodeIgniter\Database\BaseBuilder
    {
        return $this->db->table($this->table . ' o')
            ->select(
                'o.orden, o.anio, o.origen, o.destino, o.estado, o.tracking, o.consolidado, o.ciudad_origen, o.ciudad_destino, '
                . 'co.nombres AS origen_nombres, co.apellidos AS origen_apellidos, '
                . 'cd.nombres AS destino_nombres, cd.apellidos AS destino_apellidos, '
                . 'cio.nombre AS ciudad_origen_nombre, cid.nombre AS ciudad_destino_nombre'
            )
            ->join('neg_cliente co', 'co.cliente = o.cliente_origen', 'left')
            ->join('neg_cliente cd', 'cd.cliente = o.cliente_destino', 'left')
            ->join('cla_ciudades cio', 'cio.ciudad = o.ciudad_origen', 'left')
            ->join('cla_ciudades cid', 'cid.ciudad = o.ciudad_destino', 'left');
    }

    public function ficha(int $orden): ?object
    {
        $row = $this->db->table($this->table . ' o')
            ->select(
                'o.*, cio.nombre AS ciudad_origen_nombre, cid.nombre AS ciudad_destino_nombre'
            )
            ->join('cla_ciudades cio', 'cio.ciudad = o.ciudad_origen', 'left')
            ->join('cla_ciudades cid', 'cid.ciudad = o.ciudad_destino', 'left')
            ->where('o.orden', $orden)
            ->get()
            ->getRow();

        return $row ?: null;
    }

    /**
     * @return list<object>
     */
    public function detalle(int $orden): array
    {
        return $this->db->table('neg_detalle_orden a')
            ->select('a.*, b.nombre AS nombre_producto, c.nombre AS nombre_tipo')
            ->join('cla_productos b', 'b.producto = a.producto', 'inner')
            ->join('cla_tipo_producto c', 'c.tipo_producto = a.tipo_producto', 'inner')
            ->where('a.orden', $orden)
            ->orderBy('a.detalle', 'ASC')
            ->get()
            ->getResult();
    }

    public function item(int $orden, int $detalle): ?object
    {
        $row = $this->db->table('neg_detalle_orden')
            ->where('orden', $orden)
            ->where('detalle', $detalle)
            ->get()
            ->getRow();

        return $row ?: null;
    }

    /**
     * Alta de origen, destino y orden en una sola transacción.
     *
     * @param array<string, mixed> $origen
     * @param array<string, mixed> $destino
     * @param array<string, mixed> $orden
     */
    public function crearEncabezado(?int $origenId, array $origen, ?int $destinoId, array $destino, array $orden): int
    {
        $clientes = model(ClienteModel::class);
        $this->db->transStart();

        $idOrigen  = $this->guardarCliente($clientes, $origenId, $origen);
        $idDestino = $this->guardarCliente($clientes, $destinoId, $destino);
        if ($idOrigen <= 0 || $idDestino <= 0) {
            $this->db->transRollback();

            return 0;
        }

        $orden['cliente_origen']  = $idOrigen;
        $orden['cliente_destino'] = $idDestino;
        $orden['anio']            = (int) date('Y');
        $orden['estado']          = self::INICIADA;

        $id = (int) $this->insert($orden, true);
        if ($id <= 0) {
            $this->db->transRollback();

            return 0;
        }

        $this->registrarHistorial($id, 'INICIADO', (int) ($orden['user'] ?? 0));

        $this->db->transComplete();

        return $this->db->transStatus() === false ? 0 : $id;
    }

    /**
     * @param array<string, mixed> $origen
     * @param array<string, mixed> $destino
     * @param array<string, mixed> $orden
     */
    public function actualizarEncabezado(int $ordenId, ?int $origenId, array $origen, ?int $destinoId, array $destino, array $orden): bool
    {
        $clientes = model(ClienteModel::class);
        $this->db->transStart();

        $idOrigen  = $this->guardarCliente($clientes, $origenId, $origen);
        $idDestino = $this->guardarCliente($clientes, $destinoId, $destino);

        $orden['cliente_origen']  = $idOrigen;
        $orden['cliente_destino'] = $idDestino;
        $ok = $this->update($ordenId, $orden);

        $this->db->transComplete();

        return $this->db->transStatus() !== false && $ok && $idOrigen > 0 && $idDestino > 0;
    }

    /**
     * @param array<string, mixed> $datos
     *
     * @return int id del ítem, o 0 si no se pudo guardar
     */
    public function guardarItem(int $orden, array $datos, int $detalle = 0): int
    {
        $datos['orden'] = $orden;
        $builder        = $this->db->table('neg_detalle_orden');
        if ($detalle > 0) {
            $ok = $builder->where('detalle', $detalle)->where('orden', $orden)->update($datos);

            return $ok ? $detalle : 0;
        }

        if (! $builder->insert($datos)) {
            return 0;
        }

        return (int) $this->db->insertID();
    }

    public function eliminarItem(int $orden, int $detalle): bool
    {
        return $this->db->table('neg_detalle_orden')
            ->where('orden', $orden)
            ->where('detalle', $detalle)
            ->delete();
    }

    public function cambiarEstado(int $orden, int $estado): bool
    {
        if (! in_array($estado, [self::INICIADA, self::COMPLETADA, self::CANCELADA], true)) {
            return false;
        }

        return $this->update($orden, ['estado' => $estado]);
    }

    public function cambiarTracking(int $orden, ?int $tracking): bool
    {
        if ($tracking !== null && ! in_array($tracking, [self::TRACKING_ENVIADA, self::TRACKING_RECIBIDA, self::TRACKING_FINALIZADA], true)) {
            return false;
        }

        return $this->update($orden, ['tracking' => $tracking]);
    }

    public function asignarConsolidado(int $orden, ?int $consolidado): bool
    {
        return $this->update($orden, ['consolidado' => $consolidado]);
    }

    public function registrarHistorial(int $orden, string $estado, int $usuario): bool
    {
        return $this->db->table('neg_orden_estados')->insert([
            'orden'  => $orden,
            'estado' => $estado,
            'user'   => $usuario,
            'fecha'  => date('Y-m-d H:i:s'),
        ]);
    }

    public function montoTarifa(int $producto, string $pais): ?float
    {
        $pais = strtoupper(trim($pais));
        if ($pais !== 'GT' && $pais !== 'US') {
            return null;
        }

        $row = $this->db->table('cla_tarifas')
            ->select('monto')
            ->where('producto', $producto)
            ->where('pais', $pais)
            ->where('inactivo', 0)
            ->orderBy('tarifa', 'ASC')
            ->get()
            ->getRow();

        if ($row === null) {
            return null;
        }

        return (float) $row->monto;
    }

    /**
     * @return list<object>
     */
    public function buscarClientes(string $nombres, string $apellidos, string $pais): array
    {
        $builder = $this->db->table('neg_cliente')
            ->select('cliente, nombres, apellidos, pais, ciudad, direccion1, telefono, correo')
            ->where('inactivo', 0);

        if ($nombres !== '') {
            $builder->like('nombres', $nombres);
        }
        if ($apellidos !== '') {
            $builder->like('apellidos', $apellidos);
        }
        if ($pais !== '') {
            $builder->where('pais', $pais);
        }

        return $builder->orderBy('cliente', 'ASC')->limit(20)->get()->getResult();
    }

    /**
     * Libras: (largo × ancho × alto / 139), redondeado hacia arriba.
     */
    public static function pesoVolumetrico(float $largo, float $ancho, float $alto, string $unidad): float
    {
        return \App\Services\OrdenService::pesoVolumetrico($largo, $ancho, $alto, $unidad);
    }

    /**
     * Quetzales (moneda 1) se guardan en dólares con el tipo de cambio del día.
     *
     * @return array{0: float, 1: int}|null
     */
    public static function aDolares(float $monto, int $moneda, float $cambio): ?array
    {
        return \App\Services\OrdenService::aDolares($monto, $moneda, $cambio);
    }

    /**
     * @param array<string, mixed> $datos
     */
    private function guardarCliente(ClienteModel $clientes, ?int $id, array $datos): int
    {
        if ($id !== null && $id > 0) {
            $clientes->update($id, $datos);

            return $id;
        }

        return (int) $clientes->insert($datos, true);
    }
}
