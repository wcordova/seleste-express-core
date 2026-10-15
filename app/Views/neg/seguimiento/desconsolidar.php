<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card card-border-color card-border-color-primary">
        <div class="card-header card-header-divider">Consolidado #<?= esc((string) $row->consolidado) ?></div>
        <div class="card-body">
            <div class="form-group">
                <label>No. Referencia</label>
                <input class="form-control" value="<?= esc((string) ($row->no_referencia ?? '')) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Observaciones</label>
                <textarea class="form-control" rows="3" readonly><?= esc((string) ($row->observaciones ?? '')) ?></textarea>
            </div>
            <a class="btn btn-secondary" href="<?= esc(site_url('neg/seguimiento/consolidadoDesconsolidar'), 'attr') ?>">Regresar</a>
            <?php if ($pendientes === [] && (int) $row->estado !== 9): ?>
                <form class="d-inline" method="post" action="<?= esc(site_url('neg/seguimiento/consolidado/' . $row->consolidado . '/cerrar'), 'attr') ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-primary" type="submit">Cerrar Consolidado</button>
                </form>
            <?php endif ?>
            <?php if ($pendientes !== [] && (int) $row->estado === 2): ?>
                <form class="row pt-3" method="post" action="<?= esc(site_url('neg/seguimiento/consolidado/' . $row->consolidado . '/desconsolidar'), 'attr') ?>">
                    <?= csrf_field() ?>
                    <div class="col-md-3">
                        <input class="form-control" type="text" name="orden" placeholder="Desconsolidar" aria-label="Desconsolidar" autofocus>
                    </div>
                </form>
            <?php elseif ($pendientes === []): ?>
                <p class="text-muted pt-3 mb-0"><i class="mdi mdi-check-all"></i> Todas las guías ya fueron desconsolidadas y recibidas.</p>
            <?php endif ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="card-header">Guias sin validar: <?= count($pendientes) ?></div>
            <table class="table table-sm table-striped">
                <tbody>
                    <?php foreach ($pendientes as $guia): ?>
                        <tr>
                            <td><?= esc($guia->origen . '-' . $guia->anio . '-' . $guia->orden) ?><?= (int) $guia->guia_madre === 1 ? ' (madre)' : '' ?></td>
                            <td>
                                <?php if ((int) $row->estado === 2): ?>
                                <form method="post" action="<?= esc(site_url('neg/seguimiento/consolidado/' . $row->consolidado . '/desconsolidar'), 'attr') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="orden" value="<?= esc((string) $guia->orden, 'attr') ?>">
                                    <button class="btn btn-link" type="submit" title="La guía queda recibida">Desconsolidar y recibir</button>
                                </form>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="col-lg-6">
            <div class="card-header">Guias desconsolidadas: <?= count($listas) ?></div>
            <table class="table table-sm table-striped">
                <tbody>
                    <?php foreach ($listas as $guia): ?>
                        <tr>
                            <td><?= esc($guia->origen . '-' . $guia->anio . '-' . $guia->orden) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
