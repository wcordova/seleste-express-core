<?php
$editing       = $resultado !== null;
$nombre        = (string) old('nombre', $resultado->nombre ?? '');
$descripcion   = (string) old('descripcion', $resultado->descripcion ?? '');
$tipoProducto  = (string) old('tipo_producto', (string) ($resultado->tipo_producto ?? ''));
$inactivo      = (string) old('inactivo', (string) ($resultado->inactivo ?? '0'));
?>
<div class="main-content container-fluid">
    <div class="card card-border-color card-border-color-primary">
        <div class="card-header card-header-divider"><?= esc($titulo ?? '') ?><span class="card-subtitle"><?= esc($subTitulo ?? '') ?></span></div>
        <?= view('core/_alerts') ?>
        <div class="card-body">
            <form action="<?= esc($action, 'attr') ?>" method="post" data-parsley-validate novalidate>
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="tipo_producto">Tipo de Producto</label>
                    <select name="tipo_producto" id="tipo_producto" class="form-control" required>
                        <option value="">Seleccione una opción..</option>
                        <?php foreach ($tipo_productos as $row): ?>
                            <option value="<?= esc($row->tipo_producto, 'attr') ?>" <?= (string) $row->tipo_producto === $tipoProducto ? 'selected' : '' ?>><?= esc($row->nombre) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="form-group pt-2">
                    <label for="nombre">Nombre</label>
                    <input class="form-control" id="nombre" name="nombre" type="text" value="<?= esc($nombre) ?>" placeholder="Ingrese el nombre" required maxlength="60">
                </div>
                <div class="form-group pt-2">
                    <label for="descripcion">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" placeholder="Ingrese la descripcion" maxlength="2000"><?= esc($descripcion) ?></textarea>
                </div>
                <?= view('cla/_estado', ['editing' => $editing, 'inactivo' => $inactivo]) ?>
                <?= view('cla/_botones', ['cancelar' => $cancelar]) ?>
            </form>
        </div>
    </div>
</div>
