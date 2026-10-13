<?php
$rol         = (int) ($resultado->rol ?? 0);
$nombre      = (string) old('nombre', $resultado->nombre ?? '');
$descripcion = (string) old('descripcion', $resultado->descripcion ?? '');
$inactivo    = (string) old('inactivo', (string) ($resultado->inactivo ?? '0'));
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
                    <input class="form-control" id="nombre" name="nombre" type="text" value="<?= esc($nombre) ?>" placeholder="Ingrese el nombre" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <input class="form-control" id="descripcion" name="descripcion" value="<?= esc($descripcion) ?>" type="text" placeholder="Ingrese la descripción" required>
                </div>
                <?php if ($rol > 0): ?>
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
                        <a class="btn btn-space btn-secondary" href="<?= esc(site_url('core/roles'), 'attr') ?>">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
