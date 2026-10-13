<?php
$editing      = $resultado !== null;
$pais         = (string) old('pais', $resultado->pais ?? '');
$ciudad       = (string) old('ciudad', (string) ($resultado->ciudad ?? ''));
$tipoProducto = (string) old('tipo_producto', (string) ($resultado->tipo_producto ?? ''));
$producto     = (string) old('producto', (string) ($resultado->producto ?? ''));
$monto        = (string) old('monto', (string) ($resultado->monto ?? ''));
$descripcion  = (string) old('descripcion', $resultado->descripcion ?? '');
$inactivo     = (string) old('inactivo', (string) ($resultado->inactivo ?? '0'));
?>
<div class="main-content container-fluid">
    <div class="card card-border-color card-border-color-primary">
        <div class="card-header card-header-divider"><?= esc($titulo ?? '') ?><span class="card-subtitle"><?= esc($subTitulo ?? '') ?></span></div>
        <?= view('core/_alerts') ?>
        <div class="card-body">
            <form action="<?= esc($action, 'attr') ?>" method="post" data-parsley-validate novalidate>
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="pais">País</label>
                            <select name="pais" id="pais" class="select2" required>
                                <option value="">Seleccione una opción..</option>
                                <?php foreach ($paises as $row): ?>
                                    <option value="<?= esc($row->pais, 'attr') ?>" <?= (string) $row->pais === $pais ? 'selected' : '' ?>><?= esc($row->nombre) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="ciudad">Ciudad</label>
                            <select name="ciudad" id="ciudad" class="select2">
                                <option value="">Seleccione una opción..</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="tipo_producto">Tipo de Producto</label>
                            <select name="tipo_producto" id="tipo_producto" class="select2" required>
                                <option value="">Seleccione una opción..</option>
                                <?php foreach ($tipo_productos as $row): ?>
                                    <option value="<?= esc($row->tipo_producto, 'attr') ?>" <?= (string) $row->tipo_producto === $tipoProducto ? 'selected' : '' ?>><?= esc($row->nombre) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="producto">Producto</label>
                            <select name="producto" id="producto" class="select2" required>
                                <option value="">Seleccione una opción..</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <label for="monto">Tarifa</label>
                        <input type="number" class="form-control text-right" placeholder="$0" id="monto" name="monto" value="<?= esc($monto) ?>" min="0.01" max="99.99" step="0.01" required>
                    </div>
                </div>
                <div class="form-group pt-2">
                    <label for="descripcion">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" placeholder="Ingrese la descripcion" required maxlength="45"><?= esc($descripcion) ?></textarea>
                </div>
                <?= view('cla/_estado', ['editing' => $editing, 'inactivo' => $inactivo]) ?>
                <?= view('cla/_botones', ['cancelar' => $cancelar]) ?>
            </form>
        </div>
    </div>
</div>
