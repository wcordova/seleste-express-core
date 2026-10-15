<?php
$paises = [];
foreach ($resultados as $row) {
    $paises[$row->pais] = $row->pais_nombre ?? $row->pais;
}
asort($paises);
?>
<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card card-table">
        <div class="card-header">Lista de cliente
            <a class="btn btn-space btn-primary" href="<?= esc(site_url('core/cliente/form'), 'attr') ?>"><i class="mdi mdi-collection-plus"></i> Agregar</a>
        </div>
        <div class="card-body">
            <div class="row g-2 px-3 pt-3" id="clientes-filtros">
                <div class="col-md-6">
                    <label class="form-label" for="filtro-texto">Buscar</label>
                    <input type="search" class="form-control" id="filtro-texto" placeholder="Nombre, NIT, CUI, teléfono o correo" autocomplete="off">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="filtro-pais">País</label>
                    <select class="form-control" id="filtro-pais">
                        <option value="">Todos</option>
                        <?php foreach ($paises as $nombre): ?>
                            <option value="<?= esc($nombre, 'attr') ?>"><?= esc($nombre) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="filtro-estado">Estado</label>
                    <select class="form-control" id="filtro-estado">
                        <option value="">Todos</option>
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>
            </div>
            <table class="table table-striped table-hover table-fw-widget table3" id="tabla-clientes">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>País</th>
                        <th>Nit</th>
                        <th>Cui</th>
                        <th>Telefono</th>
                        <th>correo</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados as $row): ?>
                        <?php $activo = (int) $row->inactivo !== 1 ?>
                        <tr>
                            <td><?= esc($row->cliente) ?></td>
                            <td><?= esc(trim($row->nombres . ' ' . $row->apellidos)) ?></td>
                            <td><?= esc((string) ($row->pais_nombre ?? $row->pais)) ?></td>
                            <td><?= esc((string) ($row->nit ?? '')) ?></td>
                            <td><?= esc((string) ($row->cui ?? '')) ?></td>
                            <td><?= esc((string) ($row->telefono ?? '')) ?></td>
                            <td><?= esc((string) ($row->correo ?? '')) ?></td>
                            <td><span class="badge <?= $activo ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= $activo ? 'Activo' : 'Inactivo' ?></span></td>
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
