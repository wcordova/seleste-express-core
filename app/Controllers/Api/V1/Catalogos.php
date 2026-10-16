<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\ApiController;
use App\Models\CiudadModel;
use App\Models\ProductoModel;
use App\Models\TipoProductoModel;

class Catalogos extends ApiController
{
    public function ciudades()
    {
        $pais = strtoupper(trim((string) $this->request->getGet('pais')));
        if ($pais !== 'GT' && $pais !== 'US') {
            return $this->fail('Indique pais=GT o pais=US.', 400, [
                'pais' => 'Indique pais=GT o pais=US.',
            ]);
        }

        $rows = model(CiudadModel::class)->activasPorPais($pais);
        $data = [];
        foreach ($rows as $row) {
            $data[] = [
                'ciudad' => (int) $row->ciudad,
                'nombre' => (string) $row->nombre,
                'pais'   => $pais,
            ];
        }

        return $this->ok($data, $this->meta(1, count($data), count($data)));
    }

    public function tiposProducto()
    {
        $pais = strtoupper(trim((string) $this->request->getGet('pais')));
        if ($pais !== 'GT' && $pais !== 'US') {
            return $this->fail('Indique pais=GT o pais=US (país de destino).', 400, [
                'pais' => 'Indique pais=GT o pais=US (país de destino).',
            ]);
        }

        $data = [];
        foreach (model(TipoProductoModel::class)->activosPorPais($pais) as $row) {
            $data[] = [
                'tipo_producto' => (int) $row->tipo_producto,
                'nombre'        => (string) $row->nombre,
                'pais'          => $pais,
            ];
        }

        return $this->ok($data, $this->meta(1, count($data), count($data)));
    }

    public function productos()
    {
        $tipo = (int) $this->request->getGet('tipo');
        if ($tipo <= 0) {
            return $this->fail('Indique el tipo de producto.', 422, [
                'tipo' => 'Indique el tipo de producto.',
            ]);
        }

        $data = [];
        foreach (model(ProductoModel::class)->activosPorTipo($tipo) as $row) {
            $data[] = [
                'producto'      => (int) $row->producto,
                'nombre'        => (string) $row->nombre,
                'tipo_producto' => $tipo,
            ];
        }

        return $this->ok($data, $this->meta(1, count($data), count($data)));
    }

    public function tarifa($producto = 0, $ciudad = 0)
    {
        $monto = service('ordenes')->montoTarifa((int) $producto, (int) $ciudad);
        if ($monto === null) {
            return $this->fail('No hay tarifa para ese producto y destino.', 404);
        }

        return $this->ok([
            'producto' => (int) $producto,
            'ciudad'   => (int) $ciudad,
            'monto'    => $monto,
        ]);
    }

    public function tipoCambio()
    {
        return $this->ok(service('tipoCambio')->lectura());
    }
}
