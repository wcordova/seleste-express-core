<?php

declare(strict_types=1);

namespace App\Controllers\Neg;

use App\Models\CiudadModel;
use App\Models\ClienteModel;
use App\Models\EmbarqueModel;
use App\Models\OrdenModel;
use App\Models\ProductoModel;
use App\Models\TipoProductoModel;

class Orden extends NegController
{
    public function index()
    {
        return $this->shell('Ordenes de Envío', 'orden', 'neg/orden/index', [
            'resultados' => model(OrdenModel::class)->iniciadas(),
        ], 'ord');
    }

    public function form($orden = 0)
    {
        $id   = (int) $orden;
        $paso = (int) ($this->request->getGet('paso') ?? ($id > 0 ? 2 : 1));
        if ($paso < 1 || $paso > 3) {
            $paso = 1;
        }

        $row = null;
        if ($id > 0) {
            $row = model(OrdenModel::class)->ficha($id);
            if ($row === null) {
                return redirect()->to(site_url('neg/orden'))->with('eerror', 'La guía no existe.');
            }
        }

        $origen  = $row !== null ? model(ClienteModel::class)->find((int) $row->cliente_origen) : null;
        $destino = $row !== null ? model(ClienteModel::class)->find((int) $row->cliente_destino) : null;
        $itemId  = (int) ($this->request->getGet('detalle') ?? 0);
        $item    = ($row !== null && $itemId > 0) ? model(OrdenModel::class)->item($id, $itemId) : null;

        return $this->shell('Ordenes de Envío', 'orden', 'neg/orden/form', [
            'orden'      => $row,
            'origen'     => $origen,
            'destino'    => $destino,
            'items'      => $row !== null ? model(OrdenModel::class)->detalle($id) : [],
            'item'       => $item,
            'paso'       => $paso,
            'ciudadesGt' => model(CiudadModel::class)->porPais('GT'),
            'ciudadesUs' => model(CiudadModel::class)->porPais('US'),
            'embarques'  => model(EmbarqueModel::class)->where('estado', 0)->orderBy('embarque', 'ASC')->findAll(),
            'tipos'      => model(TipoProductoModel::class)->where('inactivo', 0)->orderBy('nombre', 'ASC')->findAll(),
            'productos'  => model(ProductoModel::class)->where('inactivo', 0)->orderBy('nombre', 'ASC')->findAll(),
            'cambio'     => (float) session()->get('cambio'),
        ], 'ord', 'neg/orden/form_js');
    }

    public function create()
    {
        $error = $this->validarEncabezado();
        if ($error !== null) {
            return $this->failBack($error);
        }

        $id = model(OrdenModel::class)->crearEncabezado(
            $this->idCliente('origen_id'),
            $this->cliente('origen', 'GT'),
            $this->idCliente('destino_id'),
            $this->cliente('destino', 'US'),
            $this->encabezado()
        );

        if ($id <= 0) {
            return $this->failBack('Error al insertar orden.');
        }

        return redirect()->to(site_url('neg/orden/form/' . $id . '?paso=2'))
            ->with('eok', 'Datos registrados con éxito.');
    }

    public function update($orden = 0)
    {
        $id  = (int) $orden;
        $row = model(OrdenModel::class)->ficha($id);
        if ($row === null) {
            return redirect()->to(site_url('neg/orden'))->with('eerror', 'La guía no existe.');
        }

        $error = $this->validarEncabezado();
        if ($error !== null) {
            return $this->failBack($error);
        }

        $ok = model(OrdenModel::class)->actualizarEncabezado(
            $id,
            $this->idCliente('origen_id'),
            $this->cliente('origen', 'GT'),
            $this->idCliente('destino_id'),
            $this->cliente('destino', 'US'),
            $this->encabezado()
        );

        if (! $ok) {
            return $this->failBack('Error al actualizar orden.');
        }

        return redirect()->to(site_url('neg/orden/form/' . $id . '?paso=2'))
            ->with('eok', 'Datos actualizados con éxito.');
    }

    public function guardarDetalle($orden = 0, $detalle = 0)
    {
        $id  = (int) $orden;
        $row = model(OrdenModel::class)->ficha($id);
        if ($row === null) {
            return redirect()->to(site_url('neg/orden'))->with('eerror', 'La guía no existe.');
        }

        $rules = [
            'tipo_producto'     => 'required|is_natural_no_zero',
            'producto'          => 'required|is_natural_no_zero',
            'tarifa'            => 'required|decimal',
            'valor_declarado'   => 'required|decimal',
            'peso'              => 'required|decimal',
            'largo'             => 'required|decimal',
            'ancho'             => 'required|decimal',
            'alto'              => 'required|decimal',
            'descripcion'       => 'required|max_length[2000]',
            'envios_domesticos' => 'permit_empty|decimal',
        ];
        if (! $this->validate($rules)) {
            return redirect()->to(site_url('neg/orden/form/' . $id . '?paso=2'))->with('eerror', $this->errorText());
        }

        $cambio = (float) session()->get('cambio');
        $tarifa = OrdenModel::aDolares((float) $this->request->getPost('tarifa'), (int) $this->request->getPost('moneda_tarifa'), $cambio);
        $valor  = OrdenModel::aDolares((float) $this->request->getPost('valor_declarado'), (int) $this->request->getPost('moneda'), $cambio);
        if ($tarifa === null || $valor === null) {
            return redirect()->to(site_url('neg/orden/form/' . $id . '?paso=2'))
                ->with('eerror', 'No hay tipo de cambio para convertir quetzales.');
        }

        $unidad = (string) $this->request->getPost('unidad_medida');
        if ($unidad !== 'in') {
            $unidad = 'in';
        }
        $largo = (float) $this->request->getPost('largo');
        $ancho = (float) $this->request->getPost('ancho');
        $alto  = (float) $this->request->getPost('alto');

        $datos = [
            'tipo_producto'           => (int) $this->request->getPost('tipo_producto'),
            'producto'                => (int) $this->request->getPost('producto'),
            'moneda_tarifa'           => $tarifa[1],
            'tarifa'                  => $tarifa[0],
            'moneda'                  => $valor[1],
            'valor_declarado'         => $valor[0],
            'largo'                   => $largo,
            'ancho'                   => $ancho,
            'alto'                    => $alto,
            'unidad_medida'           => $unidad,
            'peso'                    => (float) $this->request->getPost('peso'),
            'unidad_peso'             => 'lb',
            'peso_volumetrico'        => OrdenModel::pesoVolumetrico($largo, $ancho, $alto, $unidad),
            'descripcion'             => (string) $this->request->getPost('descripcion'),
            'medida_peso_volumetrico' => 'lb',
            'cambio'                  => $cambio,
            'envios_domesticos'       => (float) ($this->request->getPost('envios_domesticos') ?: 0),
        ];

        $item = (int) $detalle;
        if (! model(OrdenModel::class)->guardarItem($id, $datos, $item)) {
            return redirect()->to(site_url('neg/orden/form/' . $id . '?paso=2'))->with('eerror', 'No se pudo guardar el detalle.');
        }

        return redirect()->to(site_url('neg/orden/form/' . $id . '?paso=2'))
            ->with('eok', $item > 0 ? 'Detalle actualizado.' : 'Detalle agregado.');
    }

    public function eliminarDetalle($orden = 0, $detalle = 0)
    {
        $id = (int) $orden;
        model(OrdenModel::class)->eliminarItem($id, (int) $detalle);

        return redirect()->to(site_url('neg/orden/form/' . $id . '?paso=2'))->with('eok', 'Item eliminado');
    }

    public function completar($orden = 0)
    {
        $id = (int) $orden;
        if (model(OrdenModel::class)->ficha($id) === null) {
            return redirect()->to(site_url('neg/orden'))->with('eerror', 'La guía no existe.');
        }
        model(OrdenModel::class)->cambiarEstado($id, 1);

        return redirect()->to(site_url('neg/orden'))->with('eok', 'Guía completada.');
    }

    public function cancelar($orden = 0)
    {
        $id = (int) $orden;
        if (model(OrdenModel::class)->ficha($id) === null) {
            return redirect()->to(site_url('neg/orden'))->with('eerror', 'La guía no existe.');
        }
        model(OrdenModel::class)->cambiarEstado($id, 9);

        return redirect()->to(site_url('neg/orden'))->with('eok', 'Guía cancelada.');
    }

    public function clientes()
    {
        $filas = model(OrdenModel::class)->buscarClientes(
            trim((string) $this->request->getGet('nombres')),
            trim((string) $this->request->getGet('apellidos')),
            strtoupper(trim((string) $this->request->getGet('pais')))
        );

        $out = [];
        foreach ($filas as $fila) {
            $out[] = [
                'cliente'    => (int) $fila->cliente,
                'nombres'    => (string) $fila->nombres,
                'apellidos'  => (string) $fila->apellidos,
                'ciudad'     => (int) $fila->ciudad,
                'direccion1' => (string) $fila->direccion1,
                'telefono'   => (string) ($fila->telefono ?? ''),
                'correo'     => (string) ($fila->correo ?? ''),
            ];
        }

        return $this->response->setJSON($out);
    }

    public function tarifa($producto = 0, $ciudad = 0)
    {
        $monto = model(OrdenModel::class)->montoTarifa((int) $producto, (int) $ciudad);

        return $this->response->setJSON(['monto' => $monto]);
    }

    private function validarEncabezado(): ?string
    {
        $rules = [];
        foreach (['origen', 'destino'] as $lado) {
            $rules[$lado . '_nombres']    = 'required|max_length[45]';
            $rules[$lado . '_apellidos']  = 'required|max_length[45]';
            $rules[$lado . '_ciudad']     = 'required|is_natural_no_zero';
            $rules[$lado . '_direccion']  = 'required|max_length[150]';
            $rules[$lado . '_correo']     = 'permit_empty|valid_email|max_length[45]';
            $rules[$lado . '_telefono']   = 'permit_empty|max_length[18]';
        }
        $rules['embarque'] = 'permit_empty|is_natural';

        if (! $this->validate($rules)) {
            return $this->errorText();
        }

        $ciudades = model(CiudadModel::class);
        if ($ciudades->where('ciudad', (int) $this->request->getPost('origen_ciudad'))->where('pais', 'GT')->first() === null) {
            return 'El departamento de origen no pertenece a GT.';
        }
        if ($ciudades->where('ciudad', (int) $this->request->getPost('destino_ciudad'))->where('pais', 'US')->first() === null) {
            return 'La ciudad de destino no pertenece a US.';
        }

        $embarque = (int) $this->request->getPost('embarque');
        if ($embarque > 0 && model(EmbarqueModel::class)->find($embarque) === null) {
            return 'El embarque no existe.';
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function cliente(string $lado, string $pais): array
    {
        $correo = trim((string) $this->request->getPost($lado . '_correo'));

        $datos = [
            'nombres'    => trim((string) $this->request->getPost($lado . '_nombres')),
            'apellidos'  => trim((string) $this->request->getPost($lado . '_apellidos')),
            'pais'       => $pais,
            'ciudad'     => (int) $this->request->getPost($lado . '_ciudad'),
            'correo'     => $correo === '' ? null : $correo,
            'direccion1' => trim((string) $this->request->getPost($lado . '_direccion')),
            'telefono'   => trim((string) $this->request->getPost($lado . '_telefono')) ?: null,
        ];

        if ($this->idCliente($lado . '_id') === null) {
            $datos['user_add'] = $this->actor();
        } else {
            $datos['user_update'] = $this->actor();
            $datos['date_update'] = date('Y-m-d H:i:s');
        }

        return $datos;
    }

    /**
     * @return array<string, mixed>
     */
    private function encabezado(): array
    {
        $embarque = (int) $this->request->getPost('embarque');

        return [
            'origen'               => 'GT',
            'ciudad_origen'        => (int) $this->request->getPost('origen_ciudad'),
            'destino'              => 'US',
            'ciudad_destino'       => (int) $this->request->getPost('destino_ciudad'),
            'cobro_origen_destino' => $this->request->getPost('cobro_destino') !== null ? 1 : 0,
            'embarque'             => $embarque > 0 ? $embarque : null,
            'user'                 => $this->actor(),
        ];
    }

    private function idCliente(string $campo): ?int
    {
        $id = (int) $this->request->getPost($campo);

        return $id > 0 ? $id : null;
    }
}
