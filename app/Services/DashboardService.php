<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\OrdenModel;
use CodeIgniter\Database\BaseConnection;

/**
 * Indicadores del dashboard. Ingresos = tarifa × max(peso, peso volumétrico)
 * de guías completadas, por mes de creación; los envíos domésticos no entran.
 * Sin tabla de pagos, "por cobrar en destino" son guías con cobro en destino
 * que aún no se finalizan.
 */
class DashboardService
{
    public const DIAS_ESTANCADA = 7;
    private const MESES_TENDENCIA = 12;
    private const LIMITE_ESTANCADAS = 10;

    private const MESES = [
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril', 5 => 'mayo', 6 => 'junio',
        7 => 'julio', 8 => 'agosto', 9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre',
    ];

    public function __construct(
        private readonly BaseConnection $db,
    ) {
    }

    /**
     * Mes `Y-m` válido y no futuro; si no, el mes de `$hoy`.
     */
    public static function periodo(?string $valor, string $hoy): string
    {
        $actual = substr($hoy, 0, 7);
        if ($valor === null || preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $valor) !== 1 || $valor > $actual) {
            return $actual;
        }

        return $valor;
    }

    /**
     * @return array<string, mixed>
     */
    public function resumen(bool $esAdmin, string $periodo, string $hoy, float $cambioDia): array
    {
        $datos = [
            'esAdmin'      => $esAdmin,
            'periodo'      => $periodo,
            'etiqueta'     => $this->etiquetaMes($periodo),
            'maxPeriodo'   => substr($hoy, 0, 7),
            'flujo'        => $this->flujo($esAdmin),
            'consolidados' => $this->consolidados($esAdmin),
            'estancadas'   => $this->estancadas($esAdmin, $hoy),
            'diasEstancada' => self::DIAS_ESTANCADA,
        ];

        if ($esAdmin) {
            $datos += $this->finanzas($periodo, $cambioDia);
        }

        return $datos;
    }

    public static function importe(object $linea): float
    {
        return (float) $linea->tarifa * max((float) $linea->peso, (float) $linea->peso_volumetrico);
    }

    /**
     * Guías activas por etapa (foto actual, no depende del periodo).
     *
     * @return list<array{clave: string, nombre: string, total: int, url: string}>
     */
    private function flujo(bool $esAdmin): array
    {
        $filas = $this->db->table('neg_orden')
            ->select('estado, tracking, consolidado')
            ->whereIn('estado', [OrdenModel::INICIADA, OrdenModel::COMPLETADA])
            ->groupStart()
                ->where('tracking', null)
                ->orWhere('tracking <', OrdenModel::TRACKING_FINALIZADA)
            ->groupEnd()
            ->get()->getResult();

        $c = ['iniciadas' => 0, 'sueltas' => 0, 'consolidadas' => 0, 'en_ruta' => 0, 'recibidas' => 0];
        foreach ($filas as $f) {
            $c[$this->etapa($f)]++;
        }

        $etapas = [
            ['clave' => 'iniciadas', 'nombre' => 'Iniciadas', 'url' => 'neg/orden'],
            ['clave' => 'sueltas', 'nombre' => 'Completadas sin enviar', 'url' => 'neg/seguimiento/pendientes'],
            ['clave' => 'consolidadas', 'nombre' => 'Consolidadas sin enviar', 'url' => 'neg/seguimiento/consolidadoInicializado'],
            ['clave' => 'en_ruta', 'nombre' => 'En ruta', 'url' => 'neg/seguimiento/enviadas'],
            ['clave' => 'recibidas', 'nombre' => 'Recibidas', 'url' => 'neg/seguimiento/recibidas'],
        ];
        if (! $esAdmin) {
            $etapas = array_slice($etapas, 3);
        }

        return array_map(static fn (array $e): array => $e + ['total' => $c[$e['clave']]], $etapas);
    }

    /**
     * @return list<array{nombre: string, total: int, url: string}>
     */
    private function consolidados(bool $esAdmin): array
    {
        $filas = $this->db->table('neg_consolidado')
            ->select('estado')
            ->selectCount('consolidado', 'total')
            ->whereIn('estado', [0, 1, 2])
            ->groupBy('estado')
            ->get()->getResult();

        $c = [0 => 0, 1 => 0, 2 => 0];
        foreach ($filas as $f) {
            $c[(int) $f->estado] = (int) $f->total;
        }

        $lista = [
            ['nombre' => 'Inicializados', 'total' => $c[0], 'url' => 'neg/seguimiento/consolidadoInicializado'],
            ['nombre' => 'En ruta', 'total' => $c[1], 'url' => $esAdmin ? 'neg/seguimiento/consolidadoEnviado' : 'neg/seguimiento/consolidadoRecibido'],
            ['nombre' => 'Por desconsolidar', 'total' => $c[2], 'url' => 'neg/seguimiento/consolidadoDesconsolidar'],
        ];

        return $esAdmin ? $lista : array_slice($lista, 1);
    }

    /**
     * Guías activas sin movimiento en DIAS_ESTANCADA días, más antiguas primero.
     *
     * @return list<array<string, mixed>>
     */
    private function estancadas(bool $esAdmin, string $hoy): array
    {
        $builder = $this->db->table('neg_orden o')
            ->select('o.orden, o.origen, o.anio, o.estado, o.tracking, o.consolidado, o.fecha_creado, '
                . 'cd.nombres AS destino_nombres, cd.apellidos AS destino_apellidos, cid.nombre AS ciudad_destino_nombre')
            ->join('neg_cliente cd', 'cd.cliente = o.cliente_destino', 'left')
            ->join('cla_ciudades cid', 'cid.ciudad = o.ciudad_destino', 'left');

        if ($esAdmin) {
            $builder->whereIn('o.estado', [OrdenModel::INICIADA, OrdenModel::COMPLETADA])
                ->groupStart()
                    ->where('o.tracking', null)
                    ->orWhere('o.tracking <', OrdenModel::TRACKING_FINALIZADA)
                ->groupEnd();
        } else {
            $builder->where('o.estado', OrdenModel::COMPLETADA)
                ->whereIn('o.tracking', [OrdenModel::TRACKING_ENVIADA, OrdenModel::TRACKING_RECIBIDA]);
        }

        $guias = $builder->get()->getResult();
        if ($guias === []) {
            return [];
        }

        $ultimos = [];
        $filas   = $this->db->table('neg_orden_estados')
            ->select('orden')
            ->selectMax('fecha', 'ultimo')
            ->whereIn('orden', array_map(static fn (object $g): int => (int) $g->orden, $guias))
            ->groupBy('orden')
            ->get()->getResult();
        foreach ($filas as $f) {
            $ultimos[(int) $f->orden] = (string) $f->ultimo;
        }

        $hoyTs = strtotime($hoy);
        $lista = [];
        foreach ($guias as $g) {
            $ultimo = $ultimos[(int) $g->orden] ?? (string) $g->fecha_creado;
            if ($ultimo === '') {
                continue;
            }
            $dias = (int) floor(($hoyTs - strtotime($ultimo)) / 86400);
            if ($dias < self::DIAS_ESTANCADA) {
                continue;
            }
            $lista[] = [
                'orden'   => (int) $g->orden,
                'codigo'  => trim((string) $g->origen . '-' . (string) $g->anio . '-' . (string) $g->orden, '-'),
                'etapa'   => $this->nombreEtapa($this->etapa($g)),
                'destino' => trim((string) $g->destino_nombres . ' ' . (string) $g->destino_apellidos),
                'ciudad'  => (string) $g->ciudad_destino_nombre,
                'ultimo'  => substr($ultimo, 0, 10),
                'dias'    => $dias,
            ];
        }

        usort($lista, static fn (array $a, array $b): int => $b['dias'] <=> $a['dias']);

        return array_slice($lista, 0, self::LIMITE_ESTANCADAS);
    }

    /**
     * @return array<string, mixed>
     */
    private function finanzas(string $periodo, float $cambioDia): array
    {
        $meses = [];
        for ($i = self::MESES_TENDENCIA - 1; $i >= 0; $i--) {
            $meses[] = date('Y-m', strtotime($periodo . '-01 -' . $i . ' months'));
        }
        $anterior = $meses[self::MESES_TENDENCIA - 2];
        $desde    = $meses[0] . '-01 00:00:00';
        $hasta    = date('Y-m-d 00:00:00', strtotime($periodo . '-01 +1 month'));

        $serie = array_fill_keys($meses, ['usd' => 0.0, 'gtq' => 0.0, 'guias' => 0, 'libras' => 0.0]);
        $tipos = [];

        $lineas = $this->db->table('neg_detalle_orden d')
            ->select('o.fecha_creado, d.tarifa, d.peso, d.peso_volumetrico, d.cambio, t.nombre AS tipo_nombre')
            ->join('neg_orden o', 'o.orden = d.orden', 'inner')
            ->join('cla_tipo_producto t', 't.tipo_producto = d.tipo_producto', 'left')
            ->where('o.estado', OrdenModel::COMPLETADA)
            ->where('o.fecha_creado >=', $desde)
            ->where('o.fecha_creado <', $hasta)
            ->get()->getResult();

        foreach ($lineas as $l) {
            $mes = substr((string) $l->fecha_creado, 0, 7);
            if (! isset($serie[$mes])) {
                continue;
            }
            $usd    = self::importe($l);
            $cambio = (float) $l->cambio > 0 ? (float) $l->cambio : $cambioDia;
            $serie[$mes]['usd']    += $usd;
            $serie[$mes]['gtq']    += $usd * $cambio;
            $serie[$mes]['libras'] += max((float) $l->peso, (float) $l->peso_volumetrico);
            if ($mes === $periodo) {
                $tipo         = (string) ($l->tipo_nombre ?? 'Sin tipo');
                $tipos[$tipo] = ($tipos[$tipo] ?? 0.0) + $usd;
            }
        }

        $guias = $this->db->table('neg_orden')
            ->select('fecha_creado')
            ->where('estado', OrdenModel::COMPLETADA)
            ->where('fecha_creado >=', $desde)
            ->where('fecha_creado <', $hasta)
            ->get()->getResult();
        foreach ($guias as $g) {
            $mes = substr((string) $g->fecha_creado, 0, 7);
            if (isset($serie[$mes])) {
                $serie[$mes]['guias']++;
            }
        }

        arsort($tipos);
        $actual = $serie[$periodo];
        $previo = $serie[$anterior];

        return [
            'ingresos' => [
                'usd'       => $actual['usd'],
                'gtq'       => $actual['gtq'],
                'variacion' => $this->variacion($actual['usd'], $previo['usd']),
                'anterior'  => $previo['usd'],
            ],
            'guiasMes' => [
                'total'     => $actual['guias'],
                'variacion' => $this->variacion((float) $actual['guias'], (float) $previo['guias']),
                'libras'    => $actual['libras'],
                'ticket'    => $actual['guias'] > 0 ? $actual['usd'] / $actual['guias'] : 0.0,
            ],
            'porCobrar' => $this->porCobrarDestino($cambioDia),
            'tendencia' => [
                'meses'    => array_map(fn (string $m): string => $this->etiquetaMes($m, true), $meses),
                'ingresos' => array_map(static fn (array $s): float => round($s['usd'], 2), array_values($serie)),
                'guias'    => array_map(static fn (array $s): int => $s['guias'], array_values($serie)),
            ],
            'porTipo' => [
                'nombres' => array_keys($tipos),
                'montos'  => array_map(static fn (float $v): float => round($v, 2), array_values($tipos)),
            ],
        ];
    }

    /**
     * @return array{usd: float, gtq: float, guias: int}
     */
    private function porCobrarDestino(float $cambioDia): array
    {
        $lineas = $this->db->table('neg_detalle_orden d')
            ->select('d.orden, d.tarifa, d.peso, d.peso_volumetrico, d.cambio')
            ->join('neg_orden o', 'o.orden = d.orden', 'inner')
            ->where('o.estado', OrdenModel::COMPLETADA)
            ->where('o.cobro_origen_destino', 1)
            ->groupStart()
                ->where('o.tracking', null)
                ->orWhere('o.tracking <', OrdenModel::TRACKING_FINALIZADA)
            ->groupEnd()
            ->get()->getResult();

        $usd    = 0.0;
        $gtq    = 0.0;
        $ordenes = [];
        foreach ($lineas as $l) {
            $monto  = self::importe($l);
            $cambio = (float) $l->cambio > 0 ? (float) $l->cambio : $cambioDia;
            $usd   += $monto;
            $gtq   += $monto * $cambio;
            $ordenes[(int) $l->orden] = true;
        }

        return ['usd' => $usd, 'gtq' => $gtq, 'guias' => count($ordenes)];
    }

    private function variacion(float $actual, float $previo): ?float
    {
        if ($previo <= 0) {
            return null;
        }

        return ($actual - $previo) / $previo * 100;
    }

    private function etapa(object $guia): string
    {
        if ((int) $guia->estado === OrdenModel::INICIADA) {
            return 'iniciadas';
        }

        return match (OrdenModel::trackingDe($guia)) {
            OrdenModel::TRACKING_ENVIADA  => 'en_ruta',
            OrdenModel::TRACKING_RECIBIDA => 'recibidas',
            default                       => OrdenModel::consolidadoDe($guia) === null ? 'sueltas' : 'consolidadas',
        };
    }

    private function nombreEtapa(string $clave): string
    {
        return match ($clave) {
            'iniciadas'    => 'Iniciada',
            'sueltas'      => 'Completada sin enviar',
            'consolidadas' => 'Consolidada sin enviar',
            'en_ruta'      => 'En ruta',
            'recibidas'    => 'Recibida',
            default        => $clave,
        };
    }

    private function etiquetaMes(string $periodo, bool $corto = false): string
    {
        $mes  = self::MESES[(int) substr($periodo, 5, 2)] ?? '';
        $anio = substr($periodo, 0, 4);

        return $corto ? ucfirst(substr($mes, 0, 3)) . ' ' . substr($anio, 2) : ucfirst($mes) . ' ' . $anio;
    }
}
