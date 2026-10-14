<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card-header">Listado de tarifas
        <a class="btn btn-space btn-primary" href="<?= esc(site_url('cla/tarifas/form'), 'attr') ?>"><i class="mdi mdi-collection-plus"></i> Agregar</a>
    </div>
    <div class="tab-container">
        <ul class="nav nav-tabs nav-tabs-classic" role="tablist">
            <?php foreach ($tabs as $tab): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $tab['pais']->pais === $activa ? 'active' : '' ?>" href="#pais-<?= esc($tab['pais']->pais, 'attr') ?>" data-bs-toggle="tab" role="tab"><?= esc($tab['pais']->pais) ?></a>
                </li>
            <?php endforeach ?>
        </ul>
        <div class="tab-content">
            <?php foreach ($tabs as $tab): ?>
                <div class="tab-pane <?= $tab['pais']->pais === $activa ? 'active' : '' ?>" id="pais-<?= esc($tab['pais']->pais, 'attr') ?>" role="tabpanel">
                    <h4><?= esc($tab['pais']->nombre) ?></h4>
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Ciudad</th>
                                <th>Tarifa</th>
                                <th>Descripción</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($tab['tarifas'] === []): ?>
                                <tr>
                                    <td colspan="5">No existen datos</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($tab['tarifas'] as $result): ?>
                                    <tr class="<?= (int) $result->inactivo === 0 ? 'primary' : 'danger' ?>">
                                        <td class="cell-detail"><span><?= esc((string) ($result->des_producto ?? '')) ?></span><span class="cell-detail-description"><?= esc((string) ($result->des_tipo_producto ?? '')) ?></span></td>
                                        <td class="cell-detail"><span><?= esc($result->des_ciudad !== null && $result->des_ciudad !== '' ? (string) $result->des_ciudad : 'Resto del país') ?></span></td>
                                        <td class="cell-detail"><span><?= esc('$' . number_format((float) $result->monto, 2, '.', '')) ?></span></td>
                                        <td class="cell-detail"><?= esc((string) ($result->descripcion ?? '')) ?></td>
                                        <td class="actions">
                                            <a class="icon" href="<?= esc(site_url('cla/tarifas/form/' . $result->tarifa), 'attr') ?>"><i class="mdi mdi-edit"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            <?php endif ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</div>
