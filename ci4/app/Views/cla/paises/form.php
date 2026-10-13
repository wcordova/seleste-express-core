<?php
$editing  = $resultado !== null;
$pais     = (string) old('pais', $resultado->pais ?? '');
$nombre   = (string) old('nombre', $resultado->nombre ?? '');
$inactivo = (string) old('inactivo', (string) ($resultado->inactivo ?? '0'));
?>
<div class="main-content container-fluid">
    <div class="card card-border-color card-border-color-primary">
        <div class="card-header card-header-divider"><?= esc($titulo ?? '') ?><span class="card-subtitle"><?= esc($subTitulo ?? '') ?></span></div>
        <?= view('core/_alerts') ?>
        <div class="card-body">
            <form action="<?= esc($action, 'attr') ?>" method="post" data-parsley-validate novalidate>
                <?= csrf_field() ?>
                <div class="form-group pt-2">
                    <label for="pais">Abreviatura País</label>
                    <input type="text" class="form-control" id="pais" name="pais" maxlength="2" value="<?= esc($pais) ?>" <?= $editing ? 'readonly' : 'required' ?>>
                </div>
                <div class="form-group pt-2">
                    <label for="nombre">Nombre</label>
                    <input class="form-control" id="nombre" name="nombre" type="text" value="<?= esc($nombre) ?>" placeholder="Ingrese el nombre" required maxlength="100">
                </div>
                <?= view('cla/_estado', ['editing' => $editing, 'inactivo' => $inactivo]) ?>
                <?= view('cla/_botones', ['cancelar' => $cancelar]) ?>
            </form>
        </div>
        <?php if ($editing): ?>
            <div class="card-body">
                <table class="table table-striped table-hover table-fw-widget table3">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ciudades as $row): ?>
                            <tr class="<?= (int) $row->inactivo === 0 ? 'primary' : 'danger' ?>">
                                <td><?= esc($row->nombre) ?></td>
                                <td class="estado"><?= (int) $row->inactivo === 0 ? 'Activo' : 'Inactivo' ?></td>
                                <td class="actions">
                                    <div class="switch-button switch-button-xs">
                                        <input type="checkbox" onchange="cambiarEstado(this);" value="<?= (int) $row->ciudad ?>" <?= (int) $row->inactivo === 0 ? 'checked' : '' ?> id="swt<?= (int) $row->ciudad ?>"><span>
                                            <label for="swt<?= (int) $row->ciudad ?>"></label></span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php endif ?>
    </div>
</div>
