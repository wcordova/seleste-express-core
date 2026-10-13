<?php

declare(strict_types=1);

namespace App\Libraries;

/**
 * Tipo de cambio del día en Banguat, por HTTP XML. Sin NuSOAP.
 */
class BanguatTipoCambio
{
    public const URL = 'https://www.banguat.gob.gt/variables/ws/TipoCambio.asmx';

    /** @var callable|null */
    private $transporte;

    public function __construct(?callable $transporte = null)
    {
        $this->transporte = $transporte;
    }

    /**
     * @return array{cambio: string, fecha: string, comentario: string}|null
     */
    public function consultar(): ?array
    {
        try {
            $xml = $this->transporte !== null
                ? ($this->transporte)()
                : $this->pedir();
        } catch (\Throwable $e) {
            log_message('error', 'TipoCambioDia no respondió: {msg}', ['msg' => $e->getMessage()]);

            return null;
        }

        if (! is_string($xml) || $xml === '') {
            log_message('error', 'TipoCambioDia no devolvió XML.');

            return null;
        }

        $dato = self::interpretar($xml);
        if ($dato === null) {
            log_message('error', 'TipoCambioDia devolvió un XML sin referencia usable.');
        }

        return $dato;
    }

    /**
     * @return array{cambio: string, fecha: string, comentario: string}|null
     */
    public static function interpretar(string $xml): ?array
    {
        $previo = libxml_use_internal_errors(true);
        $doc    = simplexml_load_string($xml);
        libxml_clear_errors();
        libxml_use_internal_errors($previo);

        if ($doc === false) {
            return null;
        }

        $referencias = $doc->xpath('//*[local-name()="referencia"]');
        $fechas      = $doc->xpath('//*[local-name()="fecha"]');
        if ($referencias === false || $fechas === false || $referencias === [] || $fechas === []) {
            return null;
        }

        $cambio = (float) (string) $referencias[0];
        if ($cambio <= 0) {
            return null;
        }

        $fecha = self::fecha((string) $fechas[0]);
        if ($fecha === null) {
            return null;
        }

        $comentario = substr((string) $fechas[0] . ' ' . number_format($cambio, 5, '.', ''), 0, 100);

        return [
            'cambio'     => number_format($cambio, 4, '.', ''),
            'fecha'      => $fecha,
            'comentario' => $comentario,
        ];
    }

    private function pedir(): ?string
    {
        $sobre = '<?xml version="1.0" encoding="utf-8"?>'
            . '<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">'
            . '<soap:Body><TipoCambioDia xmlns="http://www.banguat.gob.gt/variables/ws/"/></soap:Body>'
            . '</soap:Envelope>';

        $contexto = stream_context_create([
            'http' => [
                'method'        => 'POST',
                'header'        => "Content-Type: text/xml; charset=utf-8\r\n"
                    . "SOAPAction: \"http://www.banguat.gob.gt/variables/ws/TipoCambioDia\"\r\n",
                'content'       => $sobre,
                'timeout'       => 5,
                'ignore_errors' => true,
            ],
        ]);

        $cuerpo = file_get_contents(self::URL, false, $contexto);

        return $cuerpo === false ? null : $cuerpo;
    }

    private static function fecha(string $texto): ?string
    {
        $texto = trim($texto);
        $dmy   = \DateTime::createFromFormat('!d/m/Y', $texto);
        if ($dmy instanceof \DateTime) {
            return $dmy->format('Y-m-d');
        }

        $iso = \DateTime::createFromFormat('!Y-m-d', $texto);

        return $iso instanceof \DateTime ? $iso->format('Y-m-d') : null;
    }
}
