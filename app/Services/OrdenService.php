<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CiudadModel;
use App\Models\ClienteModel;
use App\Models\EmbarqueModel;
use App\Models\OrdenModel;

/**
 * Encabezado, ítems, tarifa y estados de la guía.
 * El tipo de cambio sale de cla_tipo_cambio, no de la sesión.
 */
class OrdenService
{
    /** Países entre los que se envía, en cualquier dirección. */
    public const PAISES = ['GT', 'US'];

    public function __construct(
        private readonly OrdenModel $ordenes,
        private readonly ClienteModel $clientes,
        private readonly CiudadModel $ciudades,
        private readonly EmbarqueModel $embarques,
        private readonly TipoCambioService $tipoCambio,
        private readonly OrdenEstadoService $estados,
    ) {
    }

    /**
     * Sin país en la petición se mantiene GT → US para no romper clientes viejos de la API.
     */
    private static function pais(mixed $valor, string $porDefecto): string
    {
        $pais = strtoupper(trim((string) ($valor ?? '')));

        return $pais === '' ? $porDefecto : $pais;
    }

    /**
     * Libras: (largo × ancho × alto / 139), redondeado hacia arriba al siguiente medio o entero.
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
     * Moneda 1 = quetzales, se divide entre el tipo de cambio y se guarda como dólares (moneda 0).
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

    public function montoTarifa(int $producto, int $ciudad): ?float
    {
        return $this->ordenes->montoTarifa($producto, $ciudad);
    }

    /**
     * @return array{rows: list<object>, total: int}
     */
    public function listar(
        ?int $estado,
        string $q,
        int $page,
        int $perPage,
        ?int $tracking = null,
        bool $sinTracking = false,
        ?bool $conConsolidado = null,
    ): array {
        $total = $this->consulta($estado, $q, $tracking, $sinTracking, $conConsolidado)->countAllResults();
        $rows  = $this->consulta($estado, $q, $tracking, $sinTracking, $conConsolidado)
            ->orderBy('o.orden', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResult();

        return ['rows' => $rows, 'total' => $total];
    }

    /**
     * @return array{orden: object, items: list<object>, origen: ?object, destino: ?object}|null
     */
    public function fichaCompleta(int $id): ?array
    {
        $row = $this->ordenes->ficha($id);
        if ($row === null) {
            return null;
        }

        return [
            'orden'   => $row,
            'items'   => $this->ordenes->detalle($id),
            'origen'  => $this->clientes->ficha((int) $row->cliente_origen),
            'destino' => $this->clientes->ficha((int) $row->cliente_destino),
        ];
    }

    /**
     * @param array<string, mixed> $post
     */
    public function crearDesdeFormulario(array $post, int $actor): ServiceResult
    {
        return $this->guardarEncabezado(
            null,
            $this->cabeceraDesdeFormulario($post),
            $this->ladoDesdeFormulario($post, 'origen'),
            $this->ladoDesdeFormulario($post, 'destino'),
            $actor,
        );
    }

    /**
     * @param array<string, mixed> $post
     */
    public function actualizarDesdeFormulario(int $id, array $post, int $actor): ServiceResult
    {
        return $this->guardarEncabezado(
            $id,
            $this->cabeceraDesdeFormulario($post),
            $this->ladoDesdeFormulario($post, 'origen'),
            $this->ladoDesdeFormulario($post, 'destino'),
            $actor,
        );
    }

    /**
     * @param array{embarque: int, cobro_destino: bool} $cabecera
     * @param array<string, mixed>                     $origen
     * @param array<string, mixed>                     $destino
     */
    public function crear(array $cabecera, array $origen, array $destino, int $actor): ServiceResult
    {
        return $this->guardarEncabezado(null, $cabecera, $origen, $destino, $actor);
    }

    /**
     * @param array{embarque: int, cobro_destino: bool} $cabecera
     * @param array<string, mixed>                     $origen
     * @param array<string, mixed>                     $destino
     */
    public function actualizar(int $id, array $cabecera, array $origen, array $destino, int $actor): ServiceResult
    {
        return $this->guardarEncabezado($id, $cabecera, $origen, $destino, $actor);
    }

    /**
     * @param array<string, mixed> $input
     */
    public function guardarItem(int $ordenId, array $input, int $detalleId = 0): ServiceResult
    {
        $row = $this->ordenes->ficha($ordenId);
        if ($row === null) {
            return ServiceResult::fail('La guía no existe.', 404);
        }

        if ((int) $row->estado !== OrdenModel::INICIADA) {
            return ServiceResult::fail('La orden solo se edita mientras está iniciada.', 422, [
                'estado' => 'La orden solo se edita mientras está iniciada.',
            ]);
        }

        if ($detalleId > 0 && $this->ordenes->item($ordenId, $detalleId) === null) {
            return ServiceResult::fail('El ítem no existe.', 404);
        }

        $errores = InputRules::errores($this->reglasItem(), $input);
        if ($errores !== []) {
            return ServiceResult::fail(InputRules::texto($errores), 422, $errores);
        }

        $cambio = $this->tipoCambio->monto();
        $tarifa = self::aDolares((float) $input['tarifa'], (int) $input['moneda_tarifa'], $cambio);
        $valor  = self::aDolares((float) $input['valor_declarado'], (int) ($input['moneda'] ?? 0), $cambio);
        if ($tarifa === null || $valor === null) {
            return ServiceResult::fail('No hay tipo de cambio para convertir quetzales.', 422, [
                'tarifa' => 'No hay tipo de cambio para convertir quetzales.',
            ]);
        }

        $unidad = (string) ($input['unidad_medida'] ?? 'in');
        if ($unidad !== 'in') {
            $unidad = 'in';
        }
        $largo = (float) $input['largo'];
        $ancho = (float) $input['ancho'];
        $alto  = (float) $input['alto'];

        $datos = [
            'tipo_producto'           => (int) $input['tipo_producto'],
            'producto'                => (int) $input['producto'],
            'moneda_tarifa'           => $tarifa[1],
            'tarifa'                  => $tarifa[0],
            'moneda'                  => $valor[1],
            'valor_declarado'         => $valor[0],
            'largo'                   => $largo,
            'ancho'                   => $ancho,
            'alto'                    => $alto,
            'unidad_medida'           => $unidad,
            'peso'                    => (float) $input['peso'],
            'unidad_peso'             => 'lb',
            'peso_volumetrico'        => self::pesoVolumetrico($largo, $ancho, $alto, $unidad),
            'descripcion'             => (string) $input['descripcion'],
            'medida_peso_volumetrico' => 'lb',
            'cambio'                  => $cambio,
            'envios_domesticos'       => (float) (($input['envios_domesticos'] ?? '') !== '' ? $input['envios_domesticos'] : 0),
        ];

        $item = $this->ordenes->guardarItem($ordenId, $datos, $detalleId);
        if ($item <= 0) {
            return ServiceResult::fail('No se pudo guardar el detalle.', 400);
        }

        return ServiceResult::ok($item, $detalleId > 0 ? 200 : 201);
    }

    public function eliminarItem(int $ordenId, int $detalleId): ServiceResult
    {
        $row = $this->ordenes->ficha($ordenId);
        if ($row === null) {
            return ServiceResult::fail('La guía no existe.', 404);
        }

        if ((int) $row->estado !== OrdenModel::INICIADA) {
            return ServiceResult::fail('La orden solo se edita mientras está iniciada.', 422);
        }

        if ($this->ordenes->item($ordenId, $detalleId) === null) {
            return ServiceResult::fail('El ítem no existe.', 404);
        }

        $this->ordenes->eliminarItem($ordenId, $detalleId);

        return ServiceResult::ok(true);
    }

    public function completar(int $ordenId, int $actor): ServiceResult
    {
        return $this->estados->completar($ordenId, $actor);
    }

    public function cancelar(int $ordenId, int $actor): ServiceResult
    {
        return $this->estados->cancelar($ordenId, $actor);
    }

    /**
     * @param array{embarque: int, cobro_destino: bool} $cabecera
     * @param array<string, mixed>                     $origen
     * @param array<string, mixed>                     $destino
     */
    private function guardarEncabezado(?int $id, array $cabecera, array $origen, array $destino, int $actor): ServiceResult
    {
        if ($id !== null) {
            $row = $this->ordenes->ficha($id);
            if ($row === null) {
                return ServiceResult::fail('La guía no existe.', 404);
            }
            if ((int) $row->estado !== OrdenModel::INICIADA) {
                return ServiceResult::fail('La orden solo se edita mientras está iniciada.', 422, [
                    'estado' => 'La orden solo se edita mientras está iniciada.',
                ]);
            }
        }

        $errores = [];
        foreach (['origen' => $origen, 'destino' => $destino] as $lado => $datos) {
            foreach (InputRules::errores($this->reglasLado(), $datos) as $campo => $mensaje) {
                $errores[$lado . '.' . $campo] = $mensaje;
            }
        }
        $embarqueErrores = InputRules::errores([
            'embarque' => 'permit_empty|is_natural',
        ], ['embarque' => $cabecera['embarque']]);
        $errores = array_merge($errores, $embarqueErrores);
        if ($errores !== []) {
            return ServiceResult::fail(InputRules::texto($errores), 422, $errores);
        }

        $paisOrigen  = self::pais($origen['pais'] ?? null, 'GT');
        $paisDestino = self::pais($destino['pais'] ?? null, $paisOrigen === 'US' ? 'GT' : 'US');
        foreach (['origen' => $paisOrigen, 'destino' => $paisDestino] as $lado => $pais) {
            if (! in_array($pais, self::PAISES, true)) {
                return ServiceResult::fail('El país de ' . $lado . ' debe ser GT o US.', 422, [
                    $lado . '.pais' => 'El país de ' . $lado . ' debe ser GT o US.',
                ]);
            }
        }
        if ($paisOrigen === $paisDestino) {
            return ServiceResult::fail('El país de origen y el de destino deben ser distintos.', 422, [
                'destino.pais' => 'El país de origen y el de destino deben ser distintos.',
            ]);
        }

        foreach (['origen' => [$origen, $paisOrigen], 'destino' => [$destino, $paisDestino]] as $lado => [$datos, $pais]) {
            if ($this->ciudades->where('ciudad', (int) $datos['ciudad'])->where('pais', $pais)->first() === null) {
                return ServiceResult::fail('La ciudad de ' . $lado . ' no pertenece a ' . $pais . '.', 422, [
                    $lado . '.ciudad' => 'La ciudad de ' . $lado . ' no pertenece a ' . $pais . '.',
                ]);
            }
        }

        $embarque = (int) $cabecera['embarque'];
        if ($embarque > 0) {
            $emb = $this->embarques->find($embarque);
            if ($emb === null) {
                return ServiceResult::fail('El embarque no existe.', 422, [
                    'embarque' => 'El embarque no existe.',
                ]);
            }
            if ((int) $emb->estado !== 0) {
                return ServiceResult::fail('Solo se puede asignar un embarque abierto.', 422, [
                    'embarque' => 'Solo se puede asignar un embarque abierto.',
                ]);
            }
        }

        $origenId  = isset($origen['id']) && (int) $origen['id'] > 0 ? (int) $origen['id'] : null;
        $destinoId = isset($destino['id']) && (int) $destino['id'] > 0 ? (int) $destino['id'] : null;
        $datosOrden = [
            'origen'               => $paisOrigen,
            'ciudad_origen'        => (int) $origen['ciudad'],
            'destino'              => $paisDestino,
            'ciudad_destino'       => (int) $destino['ciudad'],
            'cobro_origen_destino' => $cabecera['cobro_destino'] ? 1 : 0,
            'embarque'             => $embarque > 0 ? $embarque : null,
            'user'                 => $actor,
        ];

        if ($id === null) {
            $nuevo = $this->ordenes->crearEncabezado(
                $origenId,
                $this->cliente($origen, $paisOrigen, $origenId, $actor),
                $destinoId,
                $this->cliente($destino, $paisDestino, $destinoId, $actor),
                $datosOrden,
            );
            if ($nuevo <= 0) {
                return ServiceResult::fail('Error al insertar orden.', 400);
            }

            return ServiceResult::ok($nuevo, 201);
        }

        $ok = $this->ordenes->actualizarEncabezado(
            $id,
            $origenId,
            $this->cliente($origen, $paisOrigen, $origenId, $actor),
            $destinoId,
            $this->cliente($destino, $paisDestino, $destinoId, $actor),
            $datosOrden,
        );
        if (! $ok) {
            return ServiceResult::fail('Error al actualizar orden.', 400);
        }

        return ServiceResult::ok($id);
    }

    /**
     * @param array<string, mixed> $post
     *
     * @return array{embarque: int, cobro_destino: bool}
     */
    private function cabeceraDesdeFormulario(array $post): array
    {
        $cobro = $post['cobro_destino'] ?? null;

        return [
            'embarque'      => (int) ($post['embarque'] ?? 0),
            'cobro_destino' => $cobro !== null && $cobro !== '' && $cobro !== '0' && $cobro !== 0 && $cobro !== false,
        ];
    }

    /**
     * @param array<string, mixed> $post
     *
     * @return array<string, mixed>
     */
    private function ladoDesdeFormulario(array $post, string $lado): array
    {
        $id = (int) ($post[$lado . '_id'] ?? 0);

        return [
            'id'         => $id > 0 ? $id : null,
            'pais'       => $post[$lado . '_pais'] ?? null,
            'nombres'    => trim((string) ($post[$lado . '_nombres'] ?? '')),
            'apellidos'  => trim((string) ($post[$lado . '_apellidos'] ?? '')),
            'ciudad'     => (int) ($post[$lado . '_ciudad'] ?? 0),
            'direccion'  => trim((string) ($post[$lado . '_direccion'] ?? '')),
            'correo'     => trim((string) ($post[$lado . '_correo'] ?? '')),
            'telefono'   => trim((string) ($post[$lado . '_telefono'] ?? '')),
        ];
    }

    /**
     * @param array<string, mixed> $lado
     *
     * @return array<string, mixed>
     */
    private function cliente(array $lado, string $pais, ?int $id, int $actor): array
    {
        $correo = trim((string) ($lado['correo'] ?? ''));
        $datos  = [
            'nombres'    => trim((string) ($lado['nombres'] ?? '')),
            'apellidos'  => trim((string) ($lado['apellidos'] ?? '')),
            'pais'       => $pais,
            'ciudad'     => (int) ($lado['ciudad'] ?? 0),
            'correo'     => $correo === '' ? null : $correo,
            'direccion1' => trim((string) ($lado['direccion'] ?? '')),
            'telefono'   => trim((string) ($lado['telefono'] ?? '')) ?: null,
        ];

        if ($id === null) {
            $datos['user_add'] = $actor;
        } else {
            $datos['user_update'] = $actor;
            $datos['date_update'] = date('Y-m-d H:i:s');
        }

        return $datos;
    }

    /**
     * @return array<string, array<string, mixed>|string>
     */
    private function reglasLado(): array
    {
        return [
            'nombres' => [
                'rules'  => 'required|max_length[45]',
                'errors' => [
                    'required'   => 'Los nombres son obligatorios.',
                    'max_length' => 'Los nombres admiten hasta 45 caracteres.',
                ],
            ],
            'apellidos' => [
                'rules'  => 'required|max_length[45]',
                'errors' => [
                    'required'   => 'Los apellidos son obligatorios.',
                    'max_length' => 'Los apellidos admiten hasta 45 caracteres.',
                ],
            ],
            'ciudad' => [
                'rules'  => 'required|is_natural_no_zero',
                'errors' => [
                    'required'           => 'La ciudad es obligatoria.',
                    'is_natural_no_zero' => 'La ciudad no es válida.',
                ],
            ],
            'direccion' => [
                'rules'  => 'required|max_length[150]',
                'errors' => [
                    'required'   => 'La dirección es obligatoria.',
                    'max_length' => 'La dirección admite hasta 150 caracteres.',
                ],
            ],
            'correo' => [
                'rules'  => 'permit_empty|valid_email|max_length[45]',
                'errors' => ['valid_email' => 'El correo no es válido.'],
            ],
            'telefono' => 'permit_empty|max_length[18]',
        ];
    }

    /**
     * @return array<string, array<string, mixed>|string>
     */
    private function reglasItem(): array
    {
        return [
            'tipo_producto' => [
                'rules'  => 'required|is_natural_no_zero',
                'errors' => ['required' => 'El tipo de producto es obligatorio.'],
            ],
            'producto' => [
                'rules'  => 'required|is_natural_no_zero',
                'errors' => ['required' => 'El producto es obligatorio.'],
            ],
            'tarifa'            => 'required|decimal',
            'valor_declarado'   => 'required|decimal',
            'peso'              => 'required|decimal',
            'largo'             => 'required|decimal',
            'ancho'             => 'required|decimal',
            'alto'              => 'required|decimal',
            'descripcion'       => 'required|max_length[2000]',
            'envios_domesticos' => 'permit_empty|decimal',
        ];
    }

    private function consulta(
        ?int $estado,
        string $q,
        ?int $tracking = null,
        bool $sinTracking = false,
        ?bool $conConsolidado = null,
    ): \CodeIgniter\Database\BaseBuilder {
        $builder = db_connect()->table('neg_orden o')
            ->select(
                'o.orden, o.anio, o.origen, o.destino, o.estado, o.tracking, o.consolidado, o.ciudad_origen, o.ciudad_destino, '
                . 'o.cliente_origen, o.cliente_destino, o.embarque, o.cobro_origen_destino, '
                . 'co.nombres AS origen_nombres, co.apellidos AS origen_apellidos, '
                . 'cd.nombres AS destino_nombres, cd.apellidos AS destino_apellidos'
            )
            ->join('neg_cliente co', 'co.cliente = o.cliente_origen', 'left')
            ->join('neg_cliente cd', 'cd.cliente = o.cliente_destino', 'left');

        if ($estado !== null) {
            $builder->where('o.estado', $estado);
        }
        if ($sinTracking) {
            $builder->where('o.tracking', null);
        } elseif ($tracking !== null) {
            $builder->where('o.tracking', $tracking);
        }
        if ($conConsolidado === true) {
            $builder->where('o.consolidado IS NOT NULL', null, false);
        } elseif ($conConsolidado === false) {
            $builder->where('o.consolidado', null);
        }
        if ($q !== '') {
            $builder->groupStart()
                ->like('co.nombres', $q)
                ->orLike('co.apellidos', $q)
                ->orLike('cd.nombres', $q)
                ->orLike('cd.apellidos', $q)
                ->groupEnd();
        }

        return $builder;
    }
}
