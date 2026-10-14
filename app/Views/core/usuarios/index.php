<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card card-table">
        <div class="card-header">Listado de usuarios
            <a class="btn btn-space btn-primary" href="<?= esc(site_url('core/usuarios/form'), 'attr') ?>"><i class="mdi mdi-collection-plus"></i> Agregar</a>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover table-fw-widget table3">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Persona</th>
                        <th>Rol</th>
                        <th>Fecha expira</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados as $row): ?>
                        <?php $fecha = $row->fecha_expira ? date('d/m/Y', strtotime((string) $row->fecha_expira)) : '' ?>
                        <tr class="<?= (int) $row->inactivo === 0 ? 'primary' : 'danger' ?>">
                            <td><?= esc($row->usuario) ?></td>
                            <td><?= esc($row->name) ?></td>
                            <td><?= esc(trim($row->nombres . ' ' . $row->apellidos)) ?></td>
                            <td><?= esc($row->nombreRol) ?></td>
                            <td><?= esc($fecha) ?></td>
                            <td><?= (int) $row->inactivo === 0 ? 'Activo' : 'Inactivo' ?></td>
                            <td class="actions">
                                <a class="icon" href="<?= esc(site_url('core/usuarios/form/' . $row->usuario), 'attr') ?>"><i class="mdi mdi-edit"></i></a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
