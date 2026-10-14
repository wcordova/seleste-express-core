<?php
$editing  = $resultado !== null;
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
                    <label for="nombre">Nombre</label>
                    <input class="form-control" id="nombre" name="nombre" type="text" value="<?= esc($nombre) ?>" placeholder="Ingrese el nombre" required maxlength="60">
                </div>
                <?= view('cla/_estado', ['editing' => $editing, 'inactivo' => $inactivo]) ?>
                <?= view('cla/_botones', ['cancelar' => $cancelar]) ?>
            </form>
        </div>
    </div>
</div>
