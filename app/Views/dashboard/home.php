<?php
$usd = static fn (float $v): string => '$' . number_format($v, 2);
$gtq = static fn (float $v): string => 'Q' . number_format($v, 2);
$variacion = static function (?float $v): string {
    if ($v === null) {
        return '<span class="dash-delta text-muted">Sin datos del mes anterior</span>';
    }
    $clase = $v >= 0 ? 'dash-delta-up' : 'dash-delta-down';
    $icono = $v >= 0 ? 'mdi-trending-up' : 'mdi-trending-down';

    return '<span class="dash-delta ' . $clase . '"><i class="mdi ' . $icono . '"></i> '
        . esc(($v >= 0 ? '+' : '') . number_format($v, 1)) . '% vs mes anterior</span>';
};
?>
<div class="main-content container-fluid dashboard">
    <div class="dash-header">
        <div>
            <h2 class="dash-title">Hola, <?= esc((string) session('nombre')) ?></h2>
            <?php if ($puedeVer): ?>
                <p class="dash-subtitle">
                    <?= $esAdmin ? 'Resumen de ' . esc($etiqueta) . ' y estado actual de los envíos.' : 'Estado actual de los envíos en ruta.' ?>
                </p>
            <?php endif ?>
        </div>
        <?php if ($puedeVer && $esAdmin): ?>
            <div class="dash-header-actions">
                <div class="dash-acciones">
                    <a class="btn btn-space btn-primary" href="<?= esc(site_url('neg/embarque/form'), 'attr') ?>">
                        <i class="mdi mdi-collection-plus"></i> Nuevo Embarque
                    </a>
                    <a class="btn btn-space btn-primary" href="<?= esc(site_url('neg/orden/form'), 'attr') ?>">
                        <i class="mdi mdi-collection-plus"></i> Nueva Guía
                    </a>
                </div>
                <form class="dash-periodo" method="get" action="<?= esc(site_url('dashboard'), 'attr') ?>">
                    <label class="dash-periodo-label" for="periodoTexto">Periodo</label>
                    <div class="input-group date" id="periodoPicker" data-date-format="MM yyyy" data-link-field="periodo" data-link-format="yyyy-mm">
                        <input class="form-control" id="periodoTexto" type="text" value="<?= esc($etiqueta, 'attr') ?>" readonly>
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button" aria-label="Elegir mes"><i class="icon-th mdi mdi-calendar"></i></button>
                        </div>
                    </div>
                    <input type="hidden" id="periodo" name="periodo" value="<?= esc($periodo, 'attr') ?>" data-max="<?= esc($maxPeriodo, 'attr') ?>">
                </form>
            </div>
        <?php endif ?>
    </div>

    <?php if (! $puedeVer): ?>
        <div class="card">
            <div class="card-body">Tu rol no tiene indicadores asignados todavía.</div>
        </div>
    <?php else: ?>

        <?php if ($esAdmin): ?>
            <div class="row">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card dash-kpi">
                        <div class="card-body">
                            <div class="dash-kpi-icon bg-primary"><i class="mdi mdi-money"></i></div>
                            <div class="dash-kpi-label">Ingresos · <?= esc($etiqueta) ?></div>
                            <div class="dash-kpi-value"><?= esc($usd($ingresos['usd'])) ?></div>
                            <div class="dash-kpi-sub"><?= esc($gtq($ingresos['gtq'])) ?></div>
                            <?= $variacion($ingresos['variacion']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card dash-kpi">
                        <div class="card-body">
                            <div class="dash-kpi-icon bg-success"><i class="mdi mdi-assignment-check"></i></div>
                            <div class="dash-kpi-label">Guías completadas · <?= esc($etiqueta) ?></div>
                            <div class="dash-kpi-value"><?= esc((string) $guiasMes['total']) ?></div>
                            <div class="dash-kpi-sub"><?= esc(number_format($guiasMes['libras'], 2)) ?> lb · ticket <?= esc($usd($guiasMes['ticket'])) ?></div>
                            <?= $variacion($guiasMes['variacion']) ?>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <?php $enRuta = array_values(array_filter($flujo, static fn (array $e): bool => $e['clave'] === 'en_ruta'))[0]['total'] ?? 0; ?>
                    <div class="card dash-kpi">
                        <div class="card-body">
                            <div class="dash-kpi-icon bg-info"><i class="mdi mdi-airplane"></i></div>
                            <div class="dash-kpi-label">Guías en ruta · ahora</div>
                            <div class="dash-kpi-value"><?= esc((string) $enRuta) ?></div>
                            <div class="dash-kpi-sub"><?= esc((string) $consolidados[1]['total']) ?> consolidados en ruta</div>
                            <span class="dash-delta text-muted">No depende del periodo</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card dash-kpi">
                        <div class="card-body">
                            <div class="dash-kpi-icon bg-warning"><i class="mdi mdi-balance-wallet"></i></div>
                            <div class="dash-kpi-label">Por cobrar en destino · ahora</div>
                            <div class="dash-kpi-value"><?= esc($usd($porCobrar['usd'])) ?></div>
                            <div class="dash-kpi-sub"><?= esc($gtq($porCobrar['gtq'])) ?></div>
                            <span class="dash-delta text-muted"><?= esc((string) $porCobrar['guias']) ?> <?= $porCobrar['guias'] === 1 ? 'guía sin finalizar' : 'guías sin finalizar' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif ?>

        <div class="row">
            <div class="<?= $esAdmin ? 'col-12 col-lg-5' : 'col-12 col-lg-6' ?>">
                <div class="card">
                    <div class="card-header">Flujo de guías <span class="dash-ahora">Ahora</span><span class="card-subtitle">Guías activas en cada etapa, sin importar el periodo</span></div>
                    <div class="card-body">
                        <?php $maxFlujo = max(1, ...array_column($flujo, 'total')); ?>
                        <?php foreach ($flujo as $etapa): ?>
                            <a class="dash-etapa" href="<?= esc(site_url($etapa['url']), 'attr') ?>">
                                <div class="dash-etapa-head">
                                    <span><?= esc($etapa['nombre']) ?></span>
                                    <strong><?= esc((string) $etapa['total']) ?></strong>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" style="width: <?= esc((string) round($etapa['total'] / $maxFlujo * 100), 'attr') ?>%"></div>
                                </div>
                            </a>
                        <?php endforeach ?>
                        <div class="dash-consolidados">
                            <?php foreach ($consolidados as $c): ?>
                                <a class="dash-consolidado" href="<?= esc(site_url($c['url']), 'attr') ?>">
                                    <strong><?= esc((string) $c['total']) ?></strong>
                                    <span>Consolidados <?= esc(mb_strtolower($c['nombre'])) ?></span>
                                </a>
                            <?php endforeach ?>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($esAdmin): ?>
                <div class="col-12 col-lg-7">
                    <div class="card">
                        <div class="card-header">Ingresos de los 12 meses hasta <?= esc($etiqueta) ?> <span class="card-subtitle">USD, por mes de creación de la guía</span></div>
                        <div class="card-body">
                            <div class="dash-chart"><canvas id="chartTendencia"></canvas></div>
                        </div>
                    </div>
                </div>
            <?php endif ?>

            <div class="<?= $esAdmin ? 'col-12 col-lg-7' : 'col-12 col-lg-6' ?>">
                <div class="card card-table">
                    <div class="card-header">Guías estancadas <span class="dash-ahora">Ahora</span><span class="card-subtitle">Sin movimiento en <?= esc((string) $diasEstancada) ?> días o más</span></div>
                    <div class="card-body">
                        <?php if ($estancadas === []): ?>
                            <div class="dash-vacio"><i class="mdi mdi-check-circle"></i> No hay guías estancadas.</div>
                        <?php else: ?>
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Guía</th>
                                        <th>Para</th>
                                        <th>Etapa</th>
                                        <th class="text-end">Días</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($estancadas as $g): ?>
                                        <tr>
                                            <td class="fw-bold">
                                                <?php if ($esAdmin): ?>
                                                    <a href="<?= esc(site_url('neg/orden/form/' . $g['orden']), 'attr') ?>"><?= esc($g['codigo']) ?></a>
                                                <?php else: ?>
                                                    <?= esc($g['codigo']) ?>
                                                <?php endif ?>
                                            </td>
                                            <td>
                                                <?= esc($g['destino']) ?>
                                                <div class="small text-muted"><?= esc($g['ciudad']) ?></div>
                                            </td>
                                            <td><?= esc($g['etapa']) ?><div class="small text-muted">desde <?= esc($g['ultimo']) ?></div></td>
                                            <td class="text-end"><span class="badge <?= $g['dias'] >= $diasEstancada * 2 ? 'text-bg-danger' : 'text-bg-warning' ?>"><?= esc((string) $g['dias']) ?></span></td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <?php if ($esAdmin): ?>
                <div class="col-12 col-lg-5">
                    <div class="card">
                        <div class="card-header">Ingresos por tipo de producto <span class="card-subtitle"><?= esc($etiqueta) ?></span></div>
                        <div class="card-body">
                            <?php if ($porTipo['montos'] === []): ?>
                                <div class="dash-vacio"><i class="mdi mdi-chart-donut"></i> Sin guías completadas en <?= esc($etiqueta) ?>.</div>
                            <?php else: ?>
                                <div class="dash-chart"><canvas id="chartTipos"></canvas></div>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            <?php endif ?>
        </div>
    <?php endif ?>
</div>
