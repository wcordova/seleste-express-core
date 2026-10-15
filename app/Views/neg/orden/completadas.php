<?php
$filtro = static function (array $cambio) use ($tipo, $envio): string {
    $params = array_filter(array_merge(['tipo' => $tipo, 'envio' => $envio], $cambio), static fn ($v) => $v !== '');

    return site_url('neg/orden/completadas') . ($params !== [] ? '?' . http_build_query($params) : '');
};
$tipos  = ['' => 'Todas', 'consolidadas' => 'Consolidadas', 'solas' => 'Van solas'];
$envios = ['' => 'Todos', 'sin' => 'Sin enviar', 'enviada' => 'Enviadas', 'recibida' => 'Recibidas', 'finalizada' => 'Finalizadas'];
$colorTracking = [null => 'text-bg-light border', 1 => 'text-bg-info', 2 => 'text-bg-primary', 3 => 'text-bg-dark'];
?>
<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card card-table">
        <div class="card-header">Guías completadas
            <span class="badge text-bg-secondary ms-1"><?= count($resultados) ?></span>
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-3 px-3 pb-3">
                <div>
                    <div class="small text-muted mb-1">Tipo</div>
                    <div class="btn-group" role="group" aria-label="Tipo">
                        <?php foreach ($tipos as $valor => $texto): ?>
                            <a class="btn <?= $tipo === $valor ? 'btn-primary' : 'btn-secondary' ?>" href="<?= esc($filtro(['tipo' => $valor]), 'attr') ?>"><?= esc($texto) ?></a>
                        <?php endforeach ?>
                    </div>
                </div>
                <div>
                    <div class="small text-muted mb-1">Envío</div>
                    <div class="btn-group" role="group" aria-label="Envío">
                        <?php foreach ($envios as $valor => $texto): ?>
                            <a class="btn <?= $envio === $valor ? 'btn-primary' : 'btn-secondary' ?>" href="<?= esc($filtro(['envio' => $valor]), 'attr') ?>"><?= esc($texto) ?></a>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
            <table class="table table-striped table-hover table-fw-widget">
                <thead>
                    <tr>
                        <th>No. Orden</th>
                        <th>De</th>
                        <th>Para</th>
                        <th>Envío</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultados === []): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">No hay guías con estos filtros.</td></tr>
                    <?php endif ?>
                    <?php foreach ($resultados as $row): ?>
                        <?php
                        $consolidado = \App\Models\OrdenModel::consolidadoDe($row);
                        $tracking    = \App\Models\OrdenModel::trackingDe($row);
                        ?>
                        <tr>
                            <td class="fw-bold">#<?= esc((string) $row->orden) ?></td>
                            <td>
                                <?= $row->origen_nombres ? esc(trim($row->origen_nombres . ' ' . $row->origen_apellidos)) : '' ?>
                                <div class="small text-muted"><?= esc(trim($row->origen . ' · ' . $row->ciudad_origen_nombre, ' ·')) ?></div>
                            </td>
                            <td>
                                <?= $row->destino_nombres ? esc(trim($row->destino_nombres . ' ' . $row->destino_apellidos)) : '' ?>
                                <div class="small text-muted"><?= esc(trim($row->destino . ' · ' . $row->ciudad_destino_nombre, ' ·')) ?></div>
                            </td>
                            <td>
                                <span class="badge <?= $colorTracking[$tracking] ?? 'text-bg-secondary' ?>"><?= esc(tracking_texto($row->tracking)) ?></span>
                                <?php if ($consolidado !== null): ?>
                                    <span class="badge text-bg-primary"><i class="mdi mdi-layers"></i> Consolidado #<?= esc((string) $consolidado) ?></span>
                                <?php else: ?>
                                    <span class="badge text-bg-light border">Va sola</span>
                                <?php endif ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-secondary" href="<?= esc(site_url('neg/orden/form/' . $row->orden . '?paso=3'), 'attr') ?>"><i class="mdi mdi-eye"></i> Ver</a>
                                <a class="btn btn-secondary" target="_blank" rel="noopener" href="<?= esc(site_url('neg/reportes/printOrden/' . $row->orden . '/1'), 'attr') ?>" title="Guía tamaño carta"><i class="mdi mdi-file-text"></i></a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
