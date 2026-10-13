<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card card-border-color card-border-color-primary">
        <div class="card-header card-header-divider">Consolidado #<?= esc((string) $row->consolidado) ?></div>
        <div class="card-body">
            <form method="post" action="<?= esc(site_url('neg/seguimiento/consolidado/' . $row->consolidado), 'attr') ?>">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="embarque">Embarque</label>
                    <select class="form-control" name="embarque" id="embarque">
                        <option value="0">Seleccione una opción..</option>
                        <?php foreach ($embarques as $key): ?>
                            <option value="<?= esc((string) $key->embarque, 'attr') ?>" <?= (string) ($row->embarque ?? '') === (string) $key->embarque ? 'selected' : '' ?>><?= esc('E-' . $key->embarque) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="referencia">No. Referencia</label>
                    <input class="form-control" id="referencia" value="<?= esc((string) ($row->no_referencia ?? '')) ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="observaciones">Observaciones</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="3"><?= esc((string) ($row->observaciones ?? '')) ?></textarea>
                </div>
                <button class="btn btn-primary" type="submit">Guardar</button>
                <a class="btn btn-secondary" href="<?= esc(site_url('neg/seguimiento/consolidadoInicializado'), 'attr') ?>">Cancel</a>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="card-header">Guias completadas (disponibles): <?= count($disponibles) ?></div>
            <table class="table table-sm table-striped">
                <tbody>
                    <?php foreach ($disponibles as $guia): ?>
                        <tr>
                            <td><?= esc($guia->origen . '-' . $guia->anio . '-' . $guia->orden) ?></td>
                            <td><?= $guia->origen_nombres ? esc(trim($guia->origen_nombres . ' ' . $guia->origen_apellidos)) : '' ?></td>
                            <td>
                                <form method="post" action="<?= esc(site_url('neg/seguimiento/consolidado/' . $row->consolidado . '/asignar'), 'attr') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="orden" value="<?= esc((string) $guia->orden, 'attr') ?>">
                                    <button class="btn btn-link" type="submit">Asignar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="col-lg-6">
            <div class="card-header">Guias asignadas: <?= count($asignadas) ?></div>
            <table class="table table-sm table-striped">
                <tbody>
                    <?php foreach ($asignadas as $guia): ?>
                        <tr>
                            <td><?= esc($guia->origen . '-' . $guia->anio . '-' . $guia->orden) ?><?= (int) $guia->guia_madre === 1 ? ' (madre)' : '' ?></td>
                            <td>
                                <form class="d-inline" method="post" action="<?= esc(site_url('neg/seguimiento/consolidado/' . $row->consolidado . '/quitar'), 'attr') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="orden" value="<?= esc((string) $guia->orden, 'attr') ?>">
                                    <button class="btn btn-link" type="submit">Quitar</button>
                                </form>
                                <form class="d-inline" method="post" action="<?= esc(site_url('neg/seguimiento/consolidado/' . $row->consolidado . '/madre'), 'attr') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="orden" value="<?= esc((string) $guia->orden, 'attr') ?>">
                                    <button class="btn btn-link" type="submit">Guía madre</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
