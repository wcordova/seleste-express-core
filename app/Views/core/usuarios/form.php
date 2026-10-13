<?php
$usuario      = (int) ($resultado->usuario ?? 0);
$personaId    = (string) old('persona', (string) ($resultado->persona ?? ''));
$rolId        = (string) old('rol', (string) ($resultado->rol ?? ''));
$name         = (string) old('name', $resultado->name ?? '');
$fechaExpira  = (string) old('fecha_expira', isset($resultado->fecha_expira) && $resultado->fecha_expira ? date('d/m/Y', strtotime((string) $resultado->fecha_expira)) : date('d/m/Y'));
$inactivo     = (string) old('inactivo', (string) ($resultado->inactivo ?? '0'));
?>
<div class="main-content container-fluid">
    <div class="card card-border-color card-border-color-primary">
        <div class="card-header card-header-divider"><?= esc($titulo ?? '') ?><span class="card-subtitle"><?= esc($subTitulo ?? '') ?></span></div>
        <?= view('core/_alerts') ?>
        <div class="card-body">
            <form action="<?= esc($action, 'attr') ?>" method="post" data-parsley-validate novalidate>
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="persona">Seleccione una persona</label>
                    <select name="persona" id="persona" class="select2 form-control" required>
                        <option value="">Seleccione</option>
                        <?php foreach ($personas as $row): ?>
                            <option value="<?= esc($row->persona, 'attr') ?>" <?= (string) $row->persona === $personaId ? 'selected' : '' ?>><?= esc(trim($row->nombres . ' ' . $row->apellidos)) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="rol">Seleccione un rol</label>
                    <select name="rol" id="rol" class="select2 form-control" required>
                        <option value="">Seleccione</option>
                        <?php foreach ($roles as $row): ?>
                            <option value="<?= esc($row->rol, 'attr') ?>" <?= (string) $row->rol === $rolId ? 'selected' : '' ?>><?= esc($row->nombre) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="form-group pt-2">
                    <label for="name">User name</label>
                    <input class="form-control" id="name" name="name" type="text" value="<?= esc($name) ?>" placeholder="Ingrese el name" required>
                </div>
                <div class="form-group">
                    <label for="pass"><?= $usuario === 0 ? 'Contraseña' : 'Nueva contraseña' ?></label>
                    <input class="form-control" id="pass" name="pass" type="text" value="" placeholder="<?= $usuario === 0 ? 'Ingrese una contraseña' : 'Vacío = no cambiar' ?>" <?= $usuario === 0 ? 'required' : '' ?> autocomplete="new-password">
                </div>
                <div class="form-group">
                    <label for="fecha_expira">Fecha expiración</label>
                    <div class="col-12 col-sm-7 col-md-5 col-lg-4 col-xl-3 pl-0">
                        <div class="input-group date datetimepicker" data-min-view="2" data-date-format="dd/mm/yyyy">
                            <input class="form-control" id="fecha_expira" name="fecha_expira" type="text" value="<?= esc($fechaExpira) ?>">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button"><i class="icon-th mdi mdi-calendar"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if ($usuario > 0): ?>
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
                        <a class="btn btn-space btn-secondary" href="<?= esc(site_url('core/usuarios'), 'attr') ?>">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php if ($usuario === 0): ?>
<script src="<?= esc(base_url('js/generarPass.js'), 'attr') ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof generar_contrasena === 'function' && document.getElementById('pass')) {
            document.getElementById('pass').value = generar_contrasena();
        }
    });
</script>
<?php endif ?>
