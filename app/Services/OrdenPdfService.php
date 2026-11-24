<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ClienteModel;
use App\Models\EmbarqueModel;
use App\Models\OrdenModel;
use Dompdf\Dompdf;
use Picqer\Barcode\BarcodeGeneratorPNG;

/**
 * PDF de la guía. Lo usan la pantalla web (Neg\Reporte) y GET /api/v1/ordenes/{id}/pdf.
 * Tipo 0: etiqueta térmica sin precios. Tipo 1: guía tamaño carta con detalle y precios.
 */
class OrdenPdfService
{
    public const ETIQUETA = 0;
    public const GUIA     = 1;

    /** Ancho y alto de la etiqueta de la impresora térmica portátil, en puntos. */
    private const PAPEL_ETIQUETA = [0, 0, 141, 200 * 2.8346];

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
        $de        = $this->conCiudadEnvio(
            $this->clientes->ficha((int) $row->cliente_origen) ?? $this->clienteVacio(),
            (string) ($row->ciudad_origen_nombre ?? ''),
            (string) ($row->origen ?? ''),
        );
        $para = $this->conCiudadEnvio(
            $this->clientes->ficha((int) $row->cliente_destino) ?? $this->clienteVacio(),
            (string) ($row->ciudad_destino_nombre ?? ''),
            (string) ($row->destino ?? ''),
        );
        $guia     = $tipo === self::GUIA;
        $embarque = (int) $row->embarque > 0 ? model(EmbarqueModel::class)->find((int) $row->embarque) : null;
        $html     = view($guia ? 'neg/orden/guia' : 'neg/orden/print', [
            'orden'      => $orden,
            'datosOrden' => $row,
            'de'         => $de,
            'para'       => $para,
            'detalle'    => $this->ordenes->detalle($orden),
            'embarque'   => $embarque,
            'barCode'    => base64_encode($generator->getBarcode($codigo, $generator::TYPE_CODE_128)),
            'codigo'     => $codigo,
        ]);

        $dompdf = new Dompdf();
        $dompdf->setPaper($guia ? 'letter' : self::PAPEL_ETIQUETA);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->render();

        return [
            'body'     => $dompdf->output(),
            'filename' => ($guia ? 'Guía #' : 'Etiqueta #') . $orden . '.pdf',
        ];
    }

    private function clienteVacio(): object
    {
        return (object) [
            'nombres'       => '',
            'apellidos'     => '',
            'telefono'      => '',
            'correo'        => '',
            'nit'           => '',
            'direccion1'    => '',
            'ciudad_nombre' => '',
            'pais_nombre'   => '',
        ];
    }

    private function conCiudadEnvio(object $cliente, string $ciudad, string $pais): object
    {
        $nombres = ['GT' => 'Guatemala', 'US' => 'Estados Unidos'];
        $cliente->ciudad_nombre = $ciudad;
        $cliente->pais_nombre   = $nombres[$pais] ?? $pais;

        return $cliente;
    }
}
