<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card card-table">
        <div class="card-header">Guías iniciadas y completadas
            <a class="btn btn-space btn-primary" href="<?= esc(site_url('neg/orden/form'), 'attr') ?>"><i class="mdi mdi-collection-plus"></i> Nueva Órden</a>
            <span class="card-subtitle">Las guías que ya salieron están en <a href="<?= esc(site_url('neg/orden/completadas'), 'attr') ?>">Completadas</a>.</span>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover table-fw-widget">
                <thead>
                    <tr>
                        <th>No. Orden</th>
                        <th>De</th>
                        <th>Para</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados as $row): ?>
                        <?php
                        $iniciada    = (int) $row->estado === 0;
                        $consolidado = \App\Models\OrdenModel::consolidadoDe($row);
                        $tracking    = \App\Models\OrdenModel::trackingDe($row);
                        $cancelable  = $consolidado === null && $tracking === null;
                        ?>
                        <tr>
                            <td class="fw-bold">#<?= esc((string) $row->orden) ?></td>
                            <td>
                                <?= $row->origen_nombres ? esc(trim($row->origen_nombres . ' ' . $row->origen_apellidos)) : '' ?>
                                <div class="small text-muted"><?= esc(trim($row->origen . ' · ' . $row->ciudad_origen_nombre, ' ·')) ?></div>
                            </td>
                            <td>
                                <?= $row->destino_nombres ? esc(trim($row->destino_nombres . ' ' . $row->destino_apellidos)) : '' ?>
                                <div class="small text-muted"><?= esc(trim($row->destino . ' · ' . $row->ciudad_destino_nombre, ' ·')) ?></div>
                            </td>
                            <td>
                                <?php if ($iniciada): ?>
                                    <span class="badge text-bg-warning">Iniciada</span>
                                <?php else: ?>
                                    <span class="badge text-bg-success">Completada</span>
                                    <span class="badge <?= $tracking === null ? 'text-bg-light border' : 'text-bg-info' ?>"><?= esc(tracking_texto($row->tracking)) ?></span>
                                <?php endif ?>
                                <?php if ($consolidado !== null): ?>
                                    <span class="badge text-bg-primary"><i class="mdi mdi-layers"></i> Consolidado #<?= esc((string) $consolidado) ?></span>
                                <?php endif ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <?php if ($iniciada): ?>
                                    <a class="btn btn-secondary" href="<?= esc(site_url('neg/orden/form/' . $row->orden), 'attr') ?>"><i class="mdi mdi-edit"></i> Editar</a>
                                <?php else: ?>
                                    <a class="btn btn-secondary" href="<?= esc(site_url('neg/orden/form/' . $row->orden . '?paso=3'), 'attr') ?>"><i class="mdi mdi-eye"></i> Ver</a>
                                <?php endif ?>
                                <?php if ($cancelable): ?>
                                    <form class="d-inline" method="post" action="<?= esc(site_url('neg/orden/' . $row->orden . '/cancelar'), 'attr') ?>"
                                          data-confirmar="La guía saldrá de este listado y no se podrá recuperar."
                                          data-confirmar-titulo="¿Cancelar la guía #<?= esc((string) $row->orden, 'attr') ?>?"
                                          data-confirmar-boton="Sí, cancelar guía"
                                          data-confirmar-tipo="peligro">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-outline-danger" type="submit"><i class="mdi mdi-close"></i> Cancelar</button>
                                    </form>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
