<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card card-table">
        <div class="card-header">Listado de Tipo Productos
            <a class="btn btn-space btn-primary" href="<?= esc(site_url('cla/tipo_producto/form'), 'attr') ?>"><i class="mdi mdi-collection-plus"></i> Agregar</a>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover table-fw-widget table3">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados as $row): ?>
                        <tr class="<?= (int) $row->inactivo === 0 ? 'primary' : 'danger' ?>">
                            <td><?= esc($row->tipo_producto) ?></td>
                            <td><?= esc($row->nombre) ?></td>
                            <td><?= (int) $row->inactivo === 0 ? 'Activo' : 'Inactivo' ?></td>
                            <td class="actions">
                                <a class="icon" href="<?= esc(site_url('cla/tipo_producto/form/' . $row->tipo_producto), 'attr') ?>"><i class="mdi mdi-edit"></i></a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
