<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\ApiController;
use App\Models\OrdenModel;
use App\Services\OrdenPdfService;

class Ordenes extends ApiController
{
    public function index()
    {
        $filtros = $this->filtros();
        if ($filtros instanceof \CodeIgniter\HTTP\ResponseInterface) {
            return $filtros;
        }

        [$page, $per] = $this->pagina();
        $lista        = service('ordenes')->listar(
            $filtros['estado'],
            trim((string) $this->request->getGet('q')),
            $page,
            $per,
            $filtros['tracking'],
            $filtros['sinTracking'],
            $filtros['consolidado'],
        );

        $data = [];
        foreach ($lista['rows'] as $row) {
            $data[] = $this->resumen($row);
        }

        return $this->ok($data, $this->meta($page, $per, $lista['total']));
    }

    public function show($id = 0)
    {
        $ficha = service('ordenes')->fichaCompleta((int) $id);
        if ($ficha === null) {
            return $this->fail('La orden no existe.', 404);
        }

        return $this->ok($this->detalle($ficha));
    }

    public function create()
    {
        $result = $this->guardar(null);
        $error  = $this->desdeResultado($result);
        if ($error !== null) {
            return $error;
        }

        return $this->mostrar((int) $result->data, 201);
    }

    public function update($id = 0)
    {
        $result = $this->guardar((int) $id);
        $error  = $this->desdeResultado($result);
        if ($error !== null) {
            return $error;
        }

        return $this->mostrar((int) $id);
    }

    public function crearItem($id = 0)
    {
        $result = service('ordenes')->guardarItem((int) $id, $this->input());
        $error  = $this->desdeResultado($result);
        if ($error !== null) {
            return $error;
        }

        return $this->mostrarItem((int) $id, (int) $result->data, 201);
    }

    public function actualizarItem($id = 0, $item = 0)
    {
        $result = service('ordenes')->guardarItem((int) $id, $this->input(), (int) $item);
        $error  = $this->desdeResultado($result);
        if ($error !== null) {
            return $error;
        }

        return $this->mostrarItem((int) $id, (int) $item);
    }

    public function eliminarItem($id = 0, $item = 0)
    {
        $result = service('ordenes')->eliminarItem((int) $id, (int) $item);
        $error  = $this->desdeResultado($result);
        if ($error !== null) {
            return $error;
        }

        return $this->ok(['eliminado' => true]);
    }

    public function completar($id = 0)
    {
        $result = service('ordenes')->completar((int) $id, $this->actor());
        $error  = $this->desdeResultado($result);
        if ($error !== null) {
            return $error;
        }

        return $this->mostrar((int) $id);
    }

    public function cancelar($id = 0)
    {
        $result = service('ordenes')->cancelar((int) $id, $this->actor());
        $error  = $this->desdeResultado($result);
        if ($error !== null) {
            return $error;
        }

        return $this->mostrar((int) $id);
    }

    public function pdf($id = 0)
    {
        $tipo = $this->request->getGet('formato') === 'etiqueta' ? OrdenPdfService::ETIQUETA : OrdenPdfService::GUIA;
        $pdf  = service('ordenPdf')->render((int) $id, $tipo);
        if ($pdf === null) {
            return $this->fail('La orden no existe.', 404);
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $pdf['filename'] . '"')
            ->setBody($pdf['body']);
    }

    private function guardar(?int $id): \App\Services\ServiceResult
    {
        $input    = $this->input();
        $origen   = is_array($input['origen'] ?? null) ? $input['origen'] : [];
        $destino  = is_array($input['destino'] ?? null) ? $input['destino'] : [];
        $cabecera = [
            'embarque'      => (int) ($input['embarque'] ?? 0),
            'cobro_destino' => ! empty($input['cobro_destino']),
        ];
        $servicio = service('ordenes');

        if ($id === null) {
            return $servicio->crear($cabecera, $origen, $destino, $this->actor());
        }

        return $servicio->actualizar($id, $cabecera, $origen, $destino, $this->actor());
    }

    /**
     * @return array{estado: ?int, tracking: ?int, sinTracking: bool, consolidado: ?bool}|\CodeIgniter\HTTP\ResponseInterface
     */
    private function filtros()
    {
        $estado = $this->estadoFiltro();
        if ($estado instanceof \CodeIgniter\HTTP\ResponseInterface) {
            return $estado;
        }

        $tracking = $this->trackingFiltro();
        if ($tracking instanceof \CodeIgniter\HTTP\ResponseInterface) {
            return $tracking;
        }

        $consolidado = $this->consolidadoFiltro();
        if ($consolidado instanceof \CodeIgniter\HTTP\ResponseInterface) {
            return $consolidado;
        }

        return [
            'estado'       => $estado,
            'tracking'     => is_array($tracking) ? null : $tracking,
            'sinTracking'  => is_array($tracking),
            'consolidado'  => $consolidado,
        ];
    }

    /**
     * 9 se acepta como alias de 3 para la app ya instalada.
     *
     * @return int|null|\CodeIgniter\HTTP\ResponseInterface
     */
    private function estadoFiltro()
    {
        $raw = $this->request->getGet('estado');
        if ($raw === null || $raw === '') {
            return null;
        }

        if ((string) $raw === '9') {
            return OrdenModel::CANCELADA;
        }

        if (! in_array((string) $raw, ['0', '1', '3'], true)) {
            return $this->fail('El estado debe ser 0 (iniciada), 1 (completada) o 3 (cancelada).', 400, [
                'estado' => 'El estado debe ser 0 (iniciada), 1 (completada) o 3 (cancelada).',
            ]);
        }

        return (int) $raw;
    }

    /**
     * 0 significa sin enviar (tracking NULL). Un arreglo marca ese caso.
     *
     * @return int|array{sin: true}|null|\CodeIgniter\HTTP\ResponseInterface
     */
    private function trackingFiltro()
    {
        $raw = $this->request->getGet('tracking');
        if ($raw === null || $raw === '') {
            return null;
        }

        if (! in_array((string) $raw, ['0', '1', '2', '3'], true)) {
            return $this->fail('El tracking debe ser 0 (sin enviar), 1 (enviado), 2 (recibido) o 3 (finalizado).', 400, [
                'tracking' => 'El tracking debe ser 0 (sin enviar), 1 (enviado), 2 (recibido) o 3 (finalizado).',
            ]);
        }

        if ((string) $raw === '0') {
            return ['sin' => true];
        }

        return (int) $raw;
    }

    /**
     * @return bool|null|\CodeIgniter\HTTP\ResponseInterface
     */
    private function consolidadoFiltro()
    {
        $raw = $this->request->getGet('consolidado');
        if ($raw === null || $raw === '') {
            return null;
        }

        $valor = strtolower(trim((string) $raw));
        if ($valor === 'si') {
            return true;
        }
        if ($valor === 'no') {
            return false;
        }

        return $this->fail('El consolidado debe ser si o no.', 400, [
            'consolidado' => 'El consolidado debe ser si o no.',
        ]);
    }

    private function mostrar(int $id, int $status = 200)
    {
        $ficha = service('ordenes')->fichaCompleta($id);
        if ($ficha === null) {
            return $this->fail('La orden no existe.', 404);
        }

        return $this->ok($this->detalle($ficha), null, $status);
    }

    private function mostrarItem(int $ordenId, int $itemId, int $status = 200)
    {
        $item = model(OrdenModel::class)->item($ordenId, $itemId);
        if ($item === null) {
            return $this->fail('El ítem no existe.', 404);
        }

        return $this->ok($this->item($item), null, $status);
    }

    /**
     * @param array{orden: object, items: list<object>, origen: ?object, destino: ?object} $ficha
     *
     * @return array<string, mixed>
     */
    private function detalle(array $ficha): array
    {
        $data          = $this->resumen($ficha['orden']);
        $data['origen_cliente']  = $ficha['origen'] !== null ? $this->cliente($ficha['origen']) : null;
        $data['destino_cliente'] = $ficha['destino'] !== null ? $this->cliente($ficha['destino']) : null;
        $data['items']           = [];
        foreach ($ficha['items'] as $item) {
            $data['items'][] = $this->item($item);
        }

        return $data;
    }

    /**
     * @return array<string, int|string|null>
     */
    private function resumen(object $row): array
    {
        return [
            'orden'                => (int) $row->orden,
            'anio'                 => $row->anio !== null ? (int) $row->anio : null,
            'origen'               => (string) ($row->origen ?? ''),
            'destino'              => (string) ($row->destino ?? ''),
            'estado'               => (int) $row->estado,
            'tracking'             => OrdenModel::trackingDe($row),
            'consolidado'          => OrdenModel::consolidadoDe($row),
            'ciudad_origen'        => (int) ($row->ciudad_origen ?? 0),
            'ciudad_destino'       => (int) ($row->ciudad_destino ?? 0),
            'cliente_origen'       => (int) ($row->cliente_origen ?? 0),
            'cliente_destino'      => (int) ($row->cliente_destino ?? 0),
            'embarque'             => $row->embarque !== null ? (int) $row->embarque : null,
            'cobro_origen_destino' => (int) ($row->cobro_origen_destino ?? 0),
            'origen_nombres'       => (string) ($row->origen_nombres ?? ''),
            'origen_apellidos'     => (string) ($row->origen_apellidos ?? ''),
            'destino_nombres'      => (string) ($row->destino_nombres ?? ''),
            'destino_apellidos'    => (string) ($row->destino_apellidos ?? ''),
        ];
    }

    /**
     * @return array<string, int|string|null>
     */
    private function cliente(object $row): array
    {
        return [
            'cliente'   => (int) $row->cliente,
            'nombres'   => (string) $row->nombres,
            'apellidos' => (string) $row->apellidos,
            'pais'      => (string) $row->pais,
            'ciudad'    => (int) $row->ciudad,
            'direccion' => (string) $row->direccion1,
            'telefono'  => $row->telefono !== null ? (string) $row->telefono : null,
            'correo'    => $row->correo !== null ? (string) $row->correo : null,
        ];
    }

    /**
     * @return array<string, float|int|string|null>
     */
    private function item(object $row): array
    {
        return [
            'detalle'           => (int) $row->detalle,
            'orden'             => (int) $row->orden,
            'tipo_producto'     => (int) $row->tipo_producto,
            'producto'          => (int) $row->producto,
            'nombre_tipo'       => isset($row->nombre_tipo) ? (string) $row->nombre_tipo : null,
            'nombre_producto'   => isset($row->nombre_producto) ? (string) $row->nombre_producto : null,
            'tarifa'            => (float) $row->tarifa,
            'moneda_tarifa'     => (int) ($row->moneda_tarifa ?? 0),
            'valor_declarado'   => (float) ($row->valor_declarado ?? 0),
            'moneda'            => (int) ($row->moneda ?? 0),
            'peso'              => (float) ($row->peso ?? 0),
            'peso_volumetrico'  => (float) ($row->peso_volumetrico ?? 0),
            'largo'             => (float) ($row->largo ?? 0),
            'ancho'             => (float) ($row->ancho ?? 0),
            'alto'              => (float) ($row->alto ?? 0),
            'unidad_medida'     => (string) ($row->unidad_medida ?? ''),
            'descripcion'       => (string) ($row->descripcion ?? ''),
            'envios_domesticos' => (float) ($row->envios_domesticos ?? 0),
            'cambio'            => (float) ($row->cambio ?? 0),
        ];
    }
}
