<?php
$editing     = $resultado !== null;
$codigo      = $editing ? 'E-' . $resultado->embarque : '';
$descripcion = (string) old('descripcion', $resultado->descripcion ?? '');
$dinero      = static function ($valor): string {
    return number_format((float) ($valor ?? 0), 2, '.', '');
};
?>
<div class="main-content container-fluid">
    <div class="card card-border-color card-border-color-primary">
        <div class="card-header card-header-divider"><?= esc($titulo ?? '') ?><span class="card-subtitle"><?= esc($subTitulo ?? '') ?></span></div>
        <?= view('core/_alerts') ?>
        <div class="card-body">
            <form action="<?= esc($action, 'attr') ?>" method="post" data-parsley-validate novalidate>
                <?= csrf_field() ?>
                <div class="form-group pt-2">
                    <label for="codigo">Código Embarque</label>
                    <input class="form-control" id="codigo" type="text" value="<?= esc($codigo) ?>" placeholder="Se asigna al guardar" readonly>
                </div>
                <div class="form-group pt-2">
                    <label for="descripcion">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" placeholder="Ingrese la descripcion" required maxlength="2000"><?= esc($descripcion) ?></textarea>
                </div>
                <?= view('cla/_botones', ['cancelar' => $cancelar]) ?>
            </form>
            <?php if ($editing): ?>
                <div class="row">
                    <div class="col-lg-6">
                        <ul class="list-group">
                            <li class="list-group-item">Consolidados: <span class="float-end badge rounded-pill text-bg-primary"><?= esc((string) ($resultado->cant_consolidados ?? '0')) ?></span></li>
                            <li class="list-group-item">Ordenes: <span class="float-end badge rounded-pill text-bg-primary"><?= esc((string) ($resultado->cant_ordenes ?? '0')) ?></span></li>
                            <li class="list-group-item">Envio domesticos: <span class="float-end badge rounded-pill text-bg-primary"><?= esc($dinero($resultado->envio_domesticos ?? 0)) ?></span></li>
                            <li class="list-group-item">Cobro en origen: <span class="float-end badge rounded-pill text-bg-primary"><?= esc($dinero($resultado->cobro_origen ?? 0)) ?></span></li>
                            <li class="list-group-item">Cobro en destino: <span class="float-end badge rounded-pill text-bg-primary"><?= esc($dinero($resultado->cobro_destino ?? 0)) ?></span></li>
                        </ul>
                    </div>
                </div>
            <?php endif ?>
        </div>
    </div>
</div>
