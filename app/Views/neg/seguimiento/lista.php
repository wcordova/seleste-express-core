<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card card-table">
        <div class="card-header">
            <?= esc($titulo) ?>
            <form class="row" method="post" action="<?= esc($accion, 'attr') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="lista" value="<?= esc($lista, 'attr') ?>">
                <input type="hidden" name="tracking" value="<?= esc((string) $avanzar, 'attr') ?>">
                <div class="col-md-3">
                    <input class="form-control" type="text" name="orden" placeholder="<?= esc($placeholder, 'attr') ?>" aria-label="<?= esc($placeholder, 'attr') ?>">
                </div>
            </form>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover table-fw-widget">
                <thead>
                    <tr>
                        <th>No. Orden</th>
                        <th>Origen</th>
                        <th>De</th>
                        <th>Destino</th>
                        <th>A</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filas as $row): ?>
                        <tr>
                            <td><?= esc((string) $row->orden) ?></td>
                            <td><?= $row->ciudad_origen_nombre ? esc($row->origen . ' - ' . $row->ciudad_origen_nombre) : '' ?></td>
                            <td><?= $row->origen_nombres ? esc(trim($row->origen_nombres . ' ' . $row->origen_apellidos)) : '' ?></td>
                            <td><?= $row->ciudad_destino_nombre ? esc($row->destino . ' - ' . $row->ciudad_destino_nombre) : '' ?></td>
                            <td><?= $row->destino_nombres ? esc(trim($row->destino_nombres . ' ' . $row->destino_apellidos)) : '' ?></td>
                            <?php $enConsolidado = \App\Models\OrdenModel::consolidadoDe($row); ?>
                            <td>
                                <?= esc(tracking_texto($row->tracking)) ?>
                                <?php if ($enConsolidado !== null): ?>
                                    <span class="badge text-bg-primary"><i class="mdi mdi-layers"></i> Consolidado #<?= esc((string) $enConsolidado) ?></span>
                                <?php endif ?>
                            </td>
                            <td class="actions">
                                <?php $trackingFila = \App\Models\OrdenModel::trackingDe($row); ?>
                                <?php if ($enConsolidado !== null && $trackingFila === null): ?>
                                    <span class="text-muted small">Se envía con el consolidado</span>
                                <?php elseif ($enConsolidado !== null && $trackingFila === \App\Models\OrdenModel::TRACKING_ENVIADA): ?>
                                    <span class="text-muted small">Se recibe al desconsolidar</span>
                                <?php else: ?>
                                <form class="d-inline" method="post" action="<?= esc($accion, 'attr') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="lista" value="<?= esc($lista, 'attr') ?>">
                                    <input type="hidden" name="orden" value="<?= esc((string) $row->orden, 'attr') ?>">
                                    <input type="hidden" name="tracking" value="<?= esc((string) $avanzar, 'attr') ?>">
                                    <button class="btn btn-secondary" type="submit"><?= esc($placeholder) ?></button>
                                </form>
                                <?php endif ?>
                                <?php if ($regresar !== null && ! ($enConsolidado !== null && $regresar === \App\Models\OrdenModel::TRACKING_ENVIADA)): ?>
                                    <form class="d-inline" method="post" action="<?= esc($accion, 'attr') ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="lista" value="<?= esc($lista, 'attr') ?>">
                                        <input type="hidden" name="orden" value="<?= esc((string) $row->orden, 'attr') ?>">
                                        <input type="hidden" name="tracking" value="<?= esc((string) $regresar, 'attr') ?>">
                                        <input type="hidden" name="regresa" value="1">
                                        <button class="btn btn-secondary" type="submit">Regresar</button>
                                    </form>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
