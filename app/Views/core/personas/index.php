<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card card-table">
        <div class="card-header">Listado de Personas
            <a class="btn btn-space btn-primary" href="<?= esc(site_url('core/personas/form'), 'attr') ?>"><i class="mdi mdi-collection-plus"></i> Agregar</a>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover table-fw-widget table3">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Sexo</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados as $row): ?>
                        <tr class="<?= (int) $row->inactivo === 0 ? 'primary' : 'danger' ?>">
                            <td><?= esc($row->persona) ?></td>
                            <td><?= esc(trim($row->nombres . ' ' . $row->apellidos)) ?></td>
                            <td><?= esc((string) ($row->email ?? '')) ?></td>
                            <td><?= esc((string) ($row->telefono ?? '')) ?></td>
                            <td><?= esc((string) ($row->sexo ?? '')) ?></td>
                            <td><?= (int) $row->inactivo === 0 ? 'Activo' : 'Inactivo' ?></td>
                            <td class="actions">
                                <a class="icon" href="<?= esc(site_url('core/personas/form/' . $row->persona), 'attr') ?>"><i class="mdi mdi-edit"></i></a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
