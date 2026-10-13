<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class OrdenModel extends Model
{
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
        'user',
        'embarque',
    ];
    protected $skipValidation = true;

    /**
     * Guías iniciadas y completadas (estados 0 y 1), sin una consulta por fila.
     *
     * @return list<object>
     */
    public function iniciadas(): array
    {
        return $this->listado([0, 1]);
    }

    /**
     * @param list<int> $estados
     * @return list<object>
     */
    public function porEstados(array $estados): array
    {
        return $this->listado($estados);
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
    private function listado(array $estados): array
    {
        return $this->db->table($this->table . ' o')
            ->select(
                'o.orden, o.anio, o.origen, o.destino, o.estado, o.ciudad_origen, o.ciudad_destino, '
                . 'co.nombres AS origen_nombres, co.apellidos AS origen_apellidos, '
                . 'cd.nombres AS destino_nombres, cd.apellidos AS destino_apellidos, '
                . 'cio.nombre AS ciudad_origen_nombre, cid.nombre AS ciudad_destino_nombre'
            )
            ->join('neg_cliente co', 'co.cliente = o.cliente_origen', 'left')
            ->join('neg_cliente cd', 'cd.cliente = o.cliente_destino', 'left')
            ->join('cla_ciudades cio', 'cio.ciudad = o.ciudad_origen', 'left')
            ->join('cla_ciudades cid', 'cid.ciudad = o.ciudad_destino', 'left')
            ->whereIn('o.estado', $estados)
            ->orderBy('o.orden', 'DESC')
            ->get()
            ->getResult();
    }

    public function ficha(int $orden): ?object
    {
        $row = $this->find($orden);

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
        $orden['estado']          = 0;

        $id = (int) $this->insert($orden, true);
        if ($id <= 0) {
            $this->db->transRollback();

            return 0;
        }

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
     */
    public function guardarItem(int $orden, array $datos, int $detalle = 0): bool
    {
        $datos['orden'] = $orden;
        $builder        = $this->db->table('neg_detalle_orden');
        if ($detalle > 0) {
            return $builder->where('detalle', $detalle)->where('orden', $orden)->update($datos);
        }

        return $builder->insert($datos);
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
        return $this->update($orden, ['estado' => $estado]);
    }

    public function montoTarifa(int $producto, int $ciudad): ?float
    {
        $row = $this->db->table('cla_tarifas')
            ->select('monto')
            ->where('producto', $producto)
            ->where('ciudad', $ciudad)
            ->where('inactivo', 0)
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
        if ($largo <= 0 || $ancho <= 0 || $alto <= 0) {
            return 0.0;
        }

        $divisor = $unidad === 'in' ? 139.0 : 5000.0;
        $factor  = $unidad === 'in' ? 1.0 : 0.5;

        return $factor * ceil((($largo * $ancho * $alto) / $divisor) / $factor);
    }

    /**
     * Quetzales se guardan en dólares con el tipo de cambio de la sesión.
     *
     * @return array{0: float, 1: int}|null
     */
    public static function aDolares(float $monto, int $moneda, float $cambio): ?array
    {
        if ($moneda === 1) {
            if ($cambio <= 0) {
                return null;
            }

            return [round($monto / $cambio, 2), 0];
        }

        return [round($monto, 2), 0];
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
