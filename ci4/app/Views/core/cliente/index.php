<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card card-table">
        <div class="card-header">Lista de cliente
            <a class="btn btn-space btn-primary" href="<?= esc(site_url('core/cliente/form'), 'attr') ?>"><i class="mdi mdi-collection-plus"></i> Agregar</a>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover table-fw-widget table3">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Nit</th>
                        <th>Cui</th>
                        <th>Telefono</th>
                        <th>correo</th>
                        <th>Activo</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados as $row): ?>
                        <tr>
                            <td><?= esc($row->cliente) ?></td>
                            <td><?= esc(trim($row->nombres . ' ' . $row->apellidos)) ?></td>
                            <td><?= esc((string) ($row->nit ?? '')) ?></td>
                            <td><?= esc((string) ($row->cui ?? '')) ?></td>
                            <td><?= esc((string) ($row->telefono ?? '')) ?></td>
                            <td><?= esc((string) ($row->correo ?? '')) ?></td>
                            <td><?= (int) $row->inactivo === 1 ? 'No' : 'Sí' ?></td>
                            <td class="actions">
                                <a class="icon" href="<?= esc(site_url('core/cliente/form/' . $row->cliente), 'attr') ?>"><i class="mdi mdi-edit"></i></a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
