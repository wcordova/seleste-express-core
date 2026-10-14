<?php

declare(strict_types=1);

namespace App\Controllers\Neg;

use App\Models\ClienteModel;
use App\Models\OrdenModel;
use Dompdf\Dompdf;
use Picqer\Barcode\BarcodeGeneratorPNG;

class Reporte extends NegController
{
    public function orden($orden = 0, $tipo = 0)
    {
        $id = (int) $orden;
        $row = model(OrdenModel::class)->ficha($id);
        if ($row === null) {
            return redirect()->to(site_url('neg/orden'))->with('eerror', 'La guía no existe.');
        }

        $codigo = $row->origen . '-' . $row->anio . '-' . $id;
        $generator = new BarcodeGeneratorPNG();
        $de = model(ClienteModel::class)->ficha((int) $row->cliente_origen) ?? $this->clienteVacio();
        $para = model(ClienteModel::class)->ficha((int) $row->cliente_destino) ?? $this->clienteVacio();
        $html = view('neg/orden/print', [
            'orden'      => $id,
            'datosOrden' => $row,
            'de'         => $de,
            'para'       => $para,
            'detalle'    => model(OrdenModel::class)->detalle($id),
            'barCode'    => base64_encode($generator->getBarcode($codigo, $generator::TYPE_CODE_128)),
            'codigo'     => $codigo,
            'tipo'       => (int) $tipo,
        ]);

        $dompdf = new Dompdf();
        $dompdf->setPaper([0, 0, 141, 200 * 2.8346]);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="Orden #' . $id . '.pdf"')
            ->setBody($dompdf->output());
    }

    private function clienteVacio(): object
    {
        return (object) [
            'nombres'       => '',
            'apellidos'     => '',
            'telefono'      => '',
            'direccion1'    => '',
            'ciudad_nombre' => '',
            'pais_nombre'   => '',
        ];
    }
}
