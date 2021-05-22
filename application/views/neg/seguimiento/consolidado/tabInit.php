<div class="card card-table">
    <div class="card-header">
        <div class="row">
            <div class="col-xs-2">
                <input type="text" class="form-control" placeholder="Enviar" onchange="cambiarEstadoConsolidado(this.value, 1, 0, 0);">
            </div>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover table-fw-widget table3">
            <thead>
                <tr>
                    <th>No. Consolidado</th>
                    <th>Año</th>
                    <th>No Referencia</th>
                    <th>Cantidad de guias</th>
                    <th>Fecha Creación</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($iniciados as $row) : ?>
                    <tr>
                        <td><a href="<?= site_url('neg/seguimiento/seguimientoConsolidado/' . $row->consolidado); ?>"><?= $row->consolidado; ?></a></td>
                        <td><?= $row->anio; ?></td>
                        <td><?= $row->no_referencia; ?></td>
                        <td><?= $row->cantidad_guias; ?></td>
                        <td><?= $row->fecha_creacion; ?></td>
                        <td><?= ($row->estado == 0) ? 'Iniciado' : 'Enviado'; ?></td>
                        <td class="actions">
                            <button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown">Acciones <span class="icon-dropdown mdi mdi-chevron-down"></span></button>
                            <div class="dropdown-menu" role="menu">
                                <a class="dropdown-item" href="<?= site_url('neg/seguimiento/seguimientoConsolidado/' . $row->consolidado); ?>">Editar</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>