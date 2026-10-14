<?php

declare(strict_types=1);

namespace App\Services;

use App\Libraries\BanguatTipoCambio;
use App\Models\TipoCambioModel;

/**
 * Tipo de cambio del día, leído de cla_tipo_cambio (y de Banguat si responde).
 * No usa la sesión: la web y la API comparten este valor.
 */
class TipoCambioService
{
    public function __construct(
        private readonly TipoCambioModel $cambios,
        private readonly BanguatTipoCambio $banguat,
    ) {
    }

    /**
     * Misma decisión que el login web: fresco de Banguat, si no el último registro.
     *
     * @return array{cambio: string, fecha: ?string, titulo: string, alerta: string}
     */
    public function delDia(int $usuario): array
    {
        $cambio = '0.00';
        $fecha  = null;
        $titulo = 'Tipo de cambio';
        $alerta = 'color primary';

        try {
            $fresco = $this->banguat->consultar();
            if ($fresco !== null) {
                $this->cambios->registrar($fresco, $usuario);
                $cambio = $fresco['cambio'];
                $fecha  = $fresco['fecha'];
                $titulo = 'Vigente!';
            } else {
                $row = $this->cambios->latest();
                if ($row !== null && isset($row->cambio)) {
                    $cambio = (string) $row->cambio;
                    $fecha  = isset($row->fecha_cambio) ? (string) $row->fecha_cambio : null;
                    $titulo = 'Vigente!';
                } else {
                    $titulo = 'Sin tipo de cambio';
                    $alerta = 'color danger';
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'No se pudo leer cla_tipo_cambio: {msg}', ['msg' => $e->getMessage()]);
            $titulo = 'Sin tipo de cambio';
            $alerta = 'color danger';
        }

        return [
            'cambio' => $cambio,
            'fecha'  => $fecha,
            'titulo' => $titulo,
            'alerta' => $alerta,
        ];
    }

    /**
     * Último registro, sin llamar a Banguat.
     *
     * @return array{cambio: string, fecha: ?string}
     */
    public function lectura(): array
    {
        $row = $this->cambios->latest();
        if ($row === null || ! isset($row->cambio)) {
            return ['cambio' => '0.00', 'fecha' => null];
        }

        return [
            'cambio' => (string) $row->cambio,
            'fecha'  => isset($row->fecha_cambio) ? (string) $row->fecha_cambio : null,
        ];
    }

    /**
     * Monto numérico para convertir quetzales. 0 si no hay registro usable.
     */
    public function monto(): float
    {
        $row = $this->cambios->latest();
        if ($row === null || ! isset($row->cambio)) {
            return 0.0;
        }

        return (float) $row->cambio;
    }
}
