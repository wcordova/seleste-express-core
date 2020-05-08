<div class="card card-table">
    <div class="card-header">Listado de Paises <button class="btn btn-space btn-primary mdi mdi-collection-plus" onclick="location.href='<?= site_url('Cla/paises/form'); ?>'"> Agregar</button>
    </div>
    <div class="card-body">
        <table id="tablePaises" class="table table-striped table-hover table-fw-widget">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultados as $row) : ?>
                    <tr class="<?php if ($row->inactivo == 0) {
                                    echo "primary";
                                } else {
                                    echo "danger";
                                } ?>">
                        <td><?= $row->pais; ?></td>
                        <td><?= $row->nombre; ?></td>
                        <td id="estado"><?php if ($row->inactivo == 0) {
                                echo "Activo";
                            } else {
                                echo "Inactivo";
                            } ?></td>
                        <td class="actions">
                            <a class="icon" href="<?= site_url('Cla/paises/form/' . $row->pais); ?>"><i class="mdi mdi-edit"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>