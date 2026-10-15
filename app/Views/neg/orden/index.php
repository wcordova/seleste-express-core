<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card card-table">
        <div class="card-header">Listado de Guías Iniciadas
            <a class="btn btn-space btn-primary" href="<?= esc(site_url('neg/orden/form'), 'attr') ?>"><i class="mdi mdi-collection-plus"></i> Nueva Órden</a>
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
                    <?php foreach ($resultados as $row): ?>
                        <tr>
                            <td><?= esc((string) $row->orden) ?></td>
                            <td><?= $row->ciudad_origen_nombre ? esc($row->origen . ' - ' . $row->ciudad_origen_nombre) : '' ?></td>
                            <td><?= $row->origen_nombres ? esc(trim($row->origen_nombres . ' ' . $row->origen_apellidos)) : '' ?></td>
                            <td><?= $row->ciudad_destino_nombre ? esc($row->destino . ' - ' . $row->ciudad_destino_nombre) : '' ?></td>
                            <td><?= $row->destino_nombres ? esc(trim($row->destino_nombres . ' ' . $row->destino_apellidos)) : '' ?></td>
                            <td>
                                <?= esc(estado_texto((int) $row->estado)) ?>
                                <?php if ((int) $row->estado === 1): ?>
                                    · <?= esc(tracking_texto($row->tracking)) ?>
                                <?php endif ?>
                                <?php if ($row->consolidado !== null && $row->consolidado !== ''): ?>
                                    · Consolidado #<?= esc((string) $row->consolidado) ?>
                                <?php endif ?>
                            </td>
                            <td class="actions">
                                <a class="btn btn-secondary" href="<?= esc(site_url('neg/orden/form/' . $row->orden), 'attr') ?>">Editar</a>
                                <form class="d-inline" method="post" action="<?= esc(site_url('neg/orden/' . $row->orden . '/cancelar'), 'attr') ?>">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-secondary" type="submit">Cancelar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
