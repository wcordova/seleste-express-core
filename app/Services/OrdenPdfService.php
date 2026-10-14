<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ClienteModel;
use App\Models\OrdenModel;
use Dompdf\Dompdf;
use Picqer\Barcode\BarcodeGeneratorPNG;

/**
 * PDF de la guía. Lo usan la pantalla web (Neg\Reporte) y GET /api/v1/ordenes/{id}/pdf.
 */
class OrdenPdfService
{
    public function __construct(
        private readonly OrdenModel $ordenes,
        private readonly ClienteModel $clientes,
    ) {
    }

    /**
     * @return array{body: string, filename: string}|null
     */
    public function render(int $orden, int $tipo = 0): ?array
    {
        $row = $this->ordenes->ficha($orden);
        if ($row === null) {
            return null;
        }

        $codigo    = $row->origen . '-' . $row->anio . '-' . $orden;
        $generator = new BarcodeGeneratorPNG();
        $de        = $this->clientes->ficha((int) $row->cliente_origen) ?? $this->clienteVacio();
        $para      = $this->clientes->ficha((int) $row->cliente_destino) ?? $this->clienteVacio();
        $html      = view('neg/orden/print', [
            'orden'      => $orden,
            'datosOrden' => $row,
            'de'         => $de,
            'para'       => $para,
            'detalle'    => $this->ordenes->detalle($orden),
            'barCode'    => base64_encode($generator->getBarcode($codigo, $generator::TYPE_CODE_128)),
            'codigo'     => $codigo,
            'tipo'       => $tipo,
        ]);

        $dompdf = new Dompdf();
        $dompdf->setPaper([0, 0, 141, 200 * 2.8346]);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->render();

        return [
            'body'     => $dompdf->output(),
            'filename' => 'Orden #' . $orden . '.pdf',
        ];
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
