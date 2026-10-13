<?php
$nombre    = (string) old('nombre', $resultado->nombres ?? '');
$apellido  = (string) old('apellido', $resultado->apellidos ?? '');
$correo    = (string) old('correo', $resultado->correo ?? '');
$direccion = (string) old('direccion', $resultado->direccion1 ?? '');
$cui       = (string) old('cui', $resultado->cui ?? '');
$nit       = (string) old('nit', $resultado->nit ?? '');
$cpostal   = (string) old('cpostal', $resultado->codigo_postal ?? '');
$telefono  = (string) old('telefono', $resultado->telefono ?? '');
$pais      = (string) old('pais', $resultado->pais ?? '');
$inactivo  = old('inactivo', null);
if ($inactivo === null) {
    $marcado = $resultado !== null && (int) $resultado->inactivo === 1;
} else {
    $marcado = true;
}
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
                    <input class="form-control" id="nombre" name="nombre" type="text" value="<?= esc($nombre) ?>" placeholder="Ingrese el nombre" required maxlength="45">
                </div>
                <div class="form-group pt-2">
                    <label for="apellido">Apellido</label>
                    <input class="form-control" id="apellido" name="apellido" type="text" value="<?= esc($apellido) ?>" placeholder="Ingrese el apellido" required maxlength="45">
                </div>
                <div class="form-group pt-2">
                    <label for="correo">Correo</label>
                    <input class="form-control" id="correo" name="correo" type="email" value="<?= esc($correo) ?>" placeholder="Ingrese el correo" maxlength="45">
                </div>
                <div class="form-group pt-2">
                    <label for="direccion">Dirección</label>
                    <input class="form-control" id="direccion" name="direccion" type="text" value="<?= esc($direccion) ?>" placeholder="Ingrese la direccion" required maxlength="150">
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group pt-2">
                            <label for="cui">Cui</label>
                            <input class="form-control" id="cui" name="cui" type="text" value="<?= esc($cui) ?>" placeholder="Ingrese el Cui" maxlength="15">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group pt-2">
                            <label for="nit">Nit</label>
                            <input class="form-control" id="nit" name="nit" type="text" value="<?= esc($nit) ?>" placeholder="Ingrese el nit" maxlength="15">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group pt-2">
                            <label for="cpostal">Codigo Postal</label>
                            <input class="form-control" id="cpostal" name="cpostal" type="text" value="<?= esc($cpostal) ?>" placeholder="Ingrese el codigo postal" maxlength="8">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group pt-2">
                            <label for="telefono">Telefono</label>
                            <input class="form-control" id="telefono" name="telefono" type="text" value="<?= esc($telefono) ?>" placeholder="Ingrese el numero de Telefono" maxlength="18">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group pt-2">
                            <label for="pais">Pais</label>
                            <select name="pais" id="pais" class="select2" required>
                                <option value="">Seleccione un pais...</option>
                                <?php foreach ($paises as $row): ?>
                                    <option value="<?= esc($row->pais, 'attr') ?>" <?= (string) $row->pais === $pais ? 'selected' : '' ?>><?= esc($row->nombre) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group pt-2">
                            <label for="ciudad">Ciudad</label>
                            <select name="ciudad" id="ciudad" class="select2" required>
                                <option value="">Seleccione una ciudad...</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-check mt-1">
                        <input class="form-check-input" type="checkbox" id="inactivo" name="inactivo" value="1" <?= $marcado ? 'checked' : '' ?>>
                        <label class="form-check-label" for="inactivo">Inactivo</label>
                    </div>
                </div>
                <?= view('cla/_botones', ['cancelar' => $cancelar]) ?>
            </form>
        </div>
    </div>
</div>
