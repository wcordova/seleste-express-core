<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card card-table">
        <div class="card-header">Listado de Embarques
            <a class="btn btn-space btn-primary" href="<?= esc(site_url('neg/embarque/form'), 'attr') ?>"><i class="mdi mdi-collection-plus"></i> Nuevo Embarque</a>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover table-fw-widget table3">
                <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Descripción</th>
                        <th>Cantidad de consolidados</th>
                        <th>Cantidad de ordenes</th>
                        <th>Usuario creación</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados as $row): ?>
                        <tr>
                            <td><?= esc('E' . $row->embarque) ?></td>
                            <td><?= esc((string) ($row->descripcion ?? '')) ?></td>
                            <td><?= esc((string) ($row->cant_consolidados ?? '0')) ?></td>
                            <td><?= esc((string) ($row->cant_ordenes ?? '0')) ?></td>
                            <td><?= esc((string) ($row->usuario ?? '')) ?></td>
                            <td class="actions">
                                <a class="icon" href="<?= esc(site_url('neg/embarque/form/' . $row->embarque), 'attr') ?>"><i class="mdi mdi-edit"></i></a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
