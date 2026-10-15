<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\ApiController;
use App\Services\DashboardService;

/**
 * Versión reducida del dashboard web para la app: indicadores del mes (solo
 * administrador), guías por etapa, consolidados y las guías más estancadas.
 */
class Dashboard extends ApiController
{
    private const LIMITE_ESTANCADAS = 5;

    public function index()
    {
        $esAdmin = service('apiContext')->rol === 1;
        $hoy     = date('Y-m-d H:i:s');
        $periodo = DashboardService::periodo(null, $hoy);
        $datos   = (new DashboardService(db_connect()))->resumen($esAdmin, $periodo, $hoy, service('tipoCambio')->monto());

        $respuesta = [
            'periodo'        => $datos['periodo'],
            'etiqueta'       => $datos['etiqueta'],
            'flujo'          => array_map(static fn (array $e): array => [
                'clave'  => $e['clave'],
                'nombre' => $e['nombre'],
                'total'  => $e['total'],
            ], $datos['flujo']),
            'consolidados'   => array_map(static fn (array $c): array => [
                'nombre' => $c['nombre'],
                'total'  => $c['total'],
            ], $datos['consolidados']),
            'estancadas'     => array_slice($datos['estancadas'], 0, self::LIMITE_ESTANCADAS),
            'dias_estancada' => $datos['diasEstancada'],
            'mes'            => null,
        ];

        if ($esAdmin) {
            $respuesta['mes'] = [
                'ingresos_usd'       => round($datos['ingresos']['usd'], 2),
                'ingresos_gtq'       => round($datos['ingresos']['gtq'], 2),
                'ingresos_variacion' => $datos['ingresos']['variacion'] === null ? null : round($datos['ingresos']['variacion'], 1),
                'guias'              => $datos['guiasMes']['total'],
                'guias_variacion'    => $datos['guiasMes']['variacion'] === null ? null : round($datos['guiasMes']['variacion'], 1),
                'por_cobrar_usd'     => round($datos['porCobrar']['usd'], 2),
                'por_cobrar_guias'   => $datos['porCobrar']['guias'],
            ];
        }

        return $this->ok($respuesta);
    }
}
