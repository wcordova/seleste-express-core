<?php
$persona   = (int) ($resultado->persona ?? 0);
$nombres   = (string) old('nombres', $resultado->nombres ?? '');
$apellidos = (string) old('apellidos', $resultado->apellidos ?? '');
$cui       = (string) old('cui', $resultado->cui ?? '');
$email     = (string) old('email', $resultado->email ?? '');
$telefono  = (string) old('telefono', $resultado->telefono ?? '');
$sexo      = (string) old('sexo', $resultado->sexo ?? '');
$inactivo  = (string) old('inactivo', (string) ($resultado->inactivo ?? '0'));
?>
<div class="main-content container-fluid">
    <div class="card card-border-color card-border-color-primary">
        <div class="card-header card-header-divider"><?= esc($titulo ?? '') ?><span class="card-subtitle"><?= esc($subTitulo ?? '') ?></span></div>
        <?= view('core/_alerts') ?>
        <div class="card-body">
            <form action="<?= esc($action, 'attr') ?>" method="post" data-parsley-validate novalidate>
                <?= csrf_field() ?>
                <div class="form-group pt-2">
                    <label for="nombres">Nombres</label>
                    <input class="form-control" id="nombres" name="nombres" type="text" value="<?= esc($nombres) ?>" placeholder="Ingrese el nombre" required>
                </div>
                <div class="form-group">
                    <label for="apellidos">Apellidos</label>
                    <input class="form-control" id="apellidos" name="apellidos" value="<?= esc($apellidos) ?>" type="text" placeholder="Ingrese el apellido" required>
                </div>
                <div class="form-group">
                    <label for="cui">DPI/CUI/Pasaporte</label>
                    <input type="text" class="form-control" id="cui" name="cui" value="<?= esc($cui) ?>" placeholder="Ingrese el número de identificación">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= esc($email) ?>" placeholder="Ingrese el correo electronico" required>
                </div>
                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" value="<?= esc($telefono) ?>" placeholder="Ingrese el número de teléfono" required>
                </div>
                <div class="form-group">
                    <label>Sexo</label>
                    <div class="form-check mt-1">
                        <label class="custom-control custom-radio">
                            <input class="custom-control-input" type="radio" name="sexo" value="M" <?= $sexo === 'M' ? 'checked' : '' ?>><span class="custom-control-label">Masculino</span>
                        </label>
                        <label class="custom-control custom-radio">
                            <input class="custom-control-input" type="radio" name="sexo" value="F" <?= $sexo === 'F' ? 'checked' : '' ?>><span class="custom-control-label">Femenino</span>
                        </label>
                    </div>
                </div>
                <?php if ($persona > 0): ?>
                    <div class="form-group">
                        <label>Estado</label>
                        <div class="form-check mt-1">
                            <label class="custom-control custom-radio">
                                <input class="custom-control-input" type="radio" name="inactivo" value="0" <?= $inactivo === '0' ? 'checked' : '' ?>><span class="custom-control-label">Activo</span>
                            </label>
                            <label class="custom-control custom-radio">
                                <input class="custom-control-input" type="radio" name="inactivo" value="1" <?= $inactivo === '1' ? 'checked' : '' ?>><span class="custom-control-label">Inactivo</span>
                            </label>
                        </div>
                    </div>
                <?php endif ?>
                <div class="row pt-3">
                    <div class="col-12 text-right">
                        <button class="btn btn-space btn-primary" type="submit">Guardar</button>
                        <a class="btn btn-space btn-secondary" href="<?= esc(site_url('core/personas'), 'attr') ?>">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
