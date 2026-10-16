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

    public function completadas()
    {
        $tipo   = (string) $this->request->getGet('tipo');
        $envio  = (string) $this->request->getGet('envio');
        $grupos = ['consolidadas' => true, 'solas' => false];
        $envios = ['sin' => 0, 'enviada' => OrdenModel::TRACKING_ENVIADA, 'recibida' => OrdenModel::TRACKING_RECIBIDA, 'finalizada' => OrdenModel::TRACKING_FINALIZADA];
        $tipo   = array_key_exists($tipo, $grupos) ? $tipo : '';
        $envio  = array_key_exists($envio, $envios) ? $envio : '';

        return $this->shell('Ordenes de Envío', 'ordcom', 'neg/orden/completadas', [
            'resultados' => model(OrdenModel::class)->completadas($grupos[$tipo] ?? null, $envios[$envio] ?? null),
            'tipo'       => $tipo,
            'envio'      => $envio,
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
            if ((int) $row->estado !== OrdenModel::INICIADA && $paso !== 3) {
                return redirect()->to(site_url('neg/orden/form/' . $id . '?paso=3'));
            }
        }

        $origen   = $row !== null ? model(ClienteModel::class)->ficha((int) $row->cliente_origen) : null;
        $destino  = $row !== null ? model(ClienteModel::class)->ficha((int) $row->cliente_destino) : null;
        $embarque = ($row !== null && (int) $row->embarque > 0) ? model(EmbarqueModel::class)->find((int) $row->embarque) : null;
        $itemId  = (int) ($this->request->getGet('detalle') ?? 0);
        $item    = ($row !== null && $itemId > 0) ? model(OrdenModel::class)->item($id, $itemId) : null;

        return $this->shell('Ordenes de Envío', 'orden', 'neg/orden/form', [
            'orden'      => $row,
            'origen'     => $origen,
            'destino'    => $destino,
            'embarque'   => $embarque,
            'items'      => $row !== null ? model(OrdenModel::class)->detalle($id) : [],
            'item'       => $item,
            'paso'       => $paso,
            'ciudadesGt' => model(CiudadModel::class)->porPais('GT'),
            'ciudadesUs' => model(CiudadModel::class)->porPais('US'),
            'embarques'  => model(EmbarqueModel::class)->where('estado', 0)->orderBy('embarque', 'ASC')->findAll(),
            'tipos'      => $row !== null
                ? model(TipoProductoModel::class)->activosPorPais((string) $row->destino)
                : [],
            'productos'  => model(ProductoModel::class)->where('inactivo', 0)->orderBy('nombre', 'ASC')->findAll(),
            'cambio'     => service('tipoCambio')->monto(),
        ], 'ord', 'neg/orden/form_js');
    }

    public function create()
    {
        $result = service('ordenes')->crearDesdeFormulario($this->posted(), $this->actor());
        if (! $result->ok) {
            return $this->failBack($result->error);
        }

        return redirect()->to(site_url('neg/orden/form/' . $result->data . '?paso=2'))
            ->with('eok', 'Datos registrados con éxito.');
    }

    public function update($orden = 0)
    {
        $id     = (int) $orden;
        $result = service('ordenes')->actualizarDesdeFormulario($id, $this->posted(), $this->actor());
        if (! $result->ok) {
            if ($result->status === 404) {
                return redirect()->to(site_url('neg/orden'))->with('eerror', $result->error);
            }

            return $this->failBack($result->error);
        }

        return redirect()->to(site_url('neg/orden/form/' . $id . '?paso=2'))
            ->with('eok', 'Datos actualizados con éxito.');
    }

    public function guardarDetalle($orden = 0, $detalle = 0)
    {
        $id     = (int) $orden;
        $item   = (int) $detalle;
        $result = service('ordenes')->guardarItem($id, $this->posted(), $item);
        if (! $result->ok) {
            if ($result->status === 404 && $result->error === 'La guía no existe.') {
                return redirect()->to(site_url('neg/orden'))->with('eerror', $result->error);
            }

            return redirect()->to(site_url('neg/orden/form/' . $id . '?paso=2'))->with('eerror', $result->error);
        }

        return redirect()->to(site_url('neg/orden/form/' . $id . '?paso=2'))
            ->with('eok', $item > 0 ? 'Detalle actualizado.' : 'Detalle agregado.');
    }

    public function eliminarDetalle($orden = 0, $detalle = 0)
    {
        $id     = (int) $orden;
        $result = service('ordenes')->eliminarItem($id, (int) $detalle);
        if (! $result->ok) {
            $to = $result->error === 'La guía no existe.'
                ? site_url('neg/orden')
                : site_url('neg/orden/form/' . $id . '?paso=2');

            return redirect()->to($to)->with('eerror', $result->error);
        }

        return redirect()->to(site_url('neg/orden/form/' . $id . '?paso=2'))->with('eok', 'Item eliminado');
    }

    public function completar($orden = 0)
    {
        $id     = (int) $orden;
        $result = service('ordenes')->completar($id, $this->actor());
        if (! $result->ok) {
            return redirect()->to(site_url('neg/orden'))->with('eerror', $result->error);
        }

        return redirect()->to(site_url('neg/orden'))->with('eok', 'Guía completada.');
    }

    public function cancelar($orden = 0)
    {
        $id     = (int) $orden;
        $result = service('ordenes')->cancelar($id, $this->actor());
        if (! $result->ok) {
            return redirect()->to(site_url('neg/orden'))->with('eerror', $result->error);
        }

        return redirect()->to(site_url('neg/orden'))->with('eok', 'Guía cancelada.');
    }

    public function clientes()
    {
        $ciudad = (int) ($this->request->getGet('ciudad') ?? 0);
        if ($ciudad > 0) {
            return $this->response->setJSON(service('clientes')->buscarParaOrden(
                strtoupper(trim((string) $this->request->getGet('pais'))),
                $ciudad,
                trim((string) $this->request->getGet('q')),
            ));
        }

        $out = service('clientes')->buscarFormulario(
            trim((string) $this->request->getGet('nombres')),
            trim((string) $this->request->getGet('apellidos')),
            strtoupper(trim((string) $this->request->getGet('pais')))
        );

        return $this->response->setJSON($out);
    }

    public function tarifa($producto = 0, $ciudad = 0)
    {
        return $this->response->setJSON([
            'monto' => service('ordenes')->montoTarifa((int) $producto, (int) $ciudad),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function posted(): array
    {
        $post = $this->request->getPost();

        return is_array($post) ? $post : [];
    }
}
