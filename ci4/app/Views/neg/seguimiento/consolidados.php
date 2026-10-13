<?php
$etiqueta = static function (int $estado): string {
    return match ($estado) {
        0 => 'Iniciado',
        1 => 'Enviado',
        2 => 'Recibido',
        9 => 'Cerrado',
        default => (string) $estado,
    };
};
?>
<div class="main-content container-fluid">
    <?= view('core/_alerts') ?>
    <div class="card card-table">
        <div class="card-header">
            <?= esc($titulo) ?>
            <?php if ($crear): ?>
                <form class="d-inline" method="post" action="<?= esc(site_url('neg/seguimiento/consolidado'), 'attr') ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-space btn-primary" type="submit">Crear Consolidado</button>
                </form>
            <?php endif ?>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover table-fw-widget">
                <thead>
                    <tr>
                        <th>No. Consolidado</th>
                        <th>Año</th>
                        <th>No Referencia</th>
                        <th>Cantidad de guias</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filas as $row): ?>
                        <tr>
                            <td><?= esc((string) $row->consolidado) ?></td>
                            <td><?= esc((string) $row->anio) ?></td>
                            <td><?= esc((string) ($row->no_referencia ?? '')) ?></td>
                            <td><?= esc((string) $row->cantidad_guias) ?></td>
                            <td><?= esc($etiqueta((int) $row->estado)) ?></td>
                            <td class="actions">
                                <?php if ($lista === 'neg/seguimiento/consolidadoInicializado'): ?>
                                    <a class="btn btn-secondary" href="<?= esc(site_url('neg/seguimiento/consolidado/' . $row->consolidado), 'attr') ?>">Editar</a>
                                <?php endif ?>
                                <?php if ($lista === 'neg/seguimiento/consolidadoDesconsolidar'): ?>
                                    <a class="btn btn-secondary" href="<?= esc(site_url('neg/seguimiento/consolidado/' . $row->consolidado . '/validar'), 'attr') ?>"><?= (int) $row->estado === 2 ? 'Desconsolidar' : 'Ver' ?></a>
                                <?php endif ?>
                                <?php if ($avanzar !== null): ?>
                                    <form class="d-inline" method="post" action="<?= esc($accion, 'attr') ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="lista" value="<?= esc($lista, 'attr') ?>">
                                        <input type="hidden" name="consolidado" value="<?= esc((string) $row->consolidado, 'attr') ?>">
                                        <input type="hidden" name="estado" value="<?= esc((string) $avanzar, 'attr') ?>">
                                        <button class="btn btn-secondary" type="submit"><?= $avanzar === 2 ? 'Recibir' : 'Enviar' ?></button>
                                    </form>
                                <?php endif ?>
                                <?php if ($regresar !== null): ?>
                                    <form class="d-inline" method="post" action="<?= esc($accion, 'attr') ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="lista" value="<?= esc($lista, 'attr') ?>">
                                        <input type="hidden" name="consolidado" value="<?= esc((string) $row->consolidado, 'attr') ?>">
                                        <input type="hidden" name="estado" value="<?= esc((string) $regresar, 'attr') ?>">
                                        <input type="hidden" name="regresa" value="1">
                                        <button class="btn btn-secondary" type="submit">Regresar</button>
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
