<?php
$id          = (int) ($orden->orden ?? 0);
$paso        = (int) ($paso ?? 1);
$cobro       = (string) old('cobro_destino', ($orden !== null && (int) $orden->cobro_origen_destino === 1) ? '1' : '');
$embarqueSel = (string) old('embarque', $orden !== null ? (string) ($orden->embarque ?? '') : '');
$itemId      = (int) ($item->detalle ?? 0);
$accion      = $id > 0 ? site_url('neg/orden/' . $id) : site_url('neg/orden');

$paises          = ['GT' => 'Guatemala', 'US' => 'Estados Unidos'];
$ciudadesPorPais = ['GT' => $ciudadesGt, 'US' => $ciudadesUs];
$paisOrigen      = (string) old('origen_pais', $orden->origen ?? 'GT');
$paisOrigen      = isset($paises[$paisOrigen]) ? $paisOrigen : 'GT';
$paisDestino     = (string) old('destino_pais', $orden->destino ?? ($paisOrigen === 'US' ? 'GT' : 'US'));
$paisDestino     = isset($paises[$paisDestino]) && $paisDestino !== $paisOrigen ? $paisDestino : ($paisOrigen === 'US' ? 'GT' : 'US');
?>
<div class="main-content container-fluid">
    <div class="row wizard-row">
        <div class="col-md-12 fuelux">
            <div class="block-wizard">
                <div class="wizard wizard-ux" id="wizard1">
                    <div class="steps-container">
                        <ul class="steps">
                            <li class="<?= $paso === 1 ? 'active' : 'complete' ?>" data-step="1">Paso 1<span class="chevron"></span></li>
                            <li class="<?= $paso === 2 ? 'active' : ($id > 0 && $paso > 2 ? 'complete' : '') ?>" data-step="2">Paso 2<span class="chevron"></span></li>
                            <li class="<?= $paso === 3 ? 'active' : '' ?>" data-step="3">Paso 3<span class="chevron"></span></li>
                        </ul>
                    </div>
                    <div class="step-content">
                        <div class="step-pane <?= $paso === 1 ? 'active' : '' ?>" data-step="1">
                            <?= view('core/_alerts') ?>
                            <form class="form-horizontal" method="post" action="<?= esc($accion, 'attr') ?>" id="formEncabezado" novalidate data-parsley-excluded="input, select">
                                <?= csrf_field() ?>
                                <h3 class="wizard-title">Información de envío <?= $id > 0 ? 'Guía #' . esc((string) $id) : '' ?></h3>
                                <div class="row g-3">
                                    <?= view('neg/orden/_lado', [
                                        'lado'     => 'origen',
                                        'titulo'   => 'De',
                                        'rol'      => 'Remitente',
                                        'pais'     => $paisOrigen,
                                        'paises'   => $paises,
                                        'ciudades' => $ciudadesPorPais,
                                        'cliente'  => $origen,
                                    ]) ?>
                                    <?= view('neg/orden/_lado', [
                                        'lado'     => 'destino',
                                        'titulo'   => 'Para',
                                        'rol'      => 'Destinatario',
                                        'pais'     => $paisDestino,
                                        'paises'   => $paises,
                                        'ciudades' => $ciudadesPorPais,
                                        'cliente'  => $destino,
                                    ]) ?>
                                </div>
                                <div class="row g-3 pt-2">
                                    <div class="col-lg-6">
                                        <label for="embarque"><b>Embarque</b></label>
                                        <select class="form-control" name="embarque" id="embarque">
                                            <option value="0">Seleccione una opción..</option>
                                            <?php foreach ($embarques as $key): ?>
                                                <option value="<?= esc((string) $key->embarque, 'attr') ?>" <?= (string) $key->embarque === (string) $embarqueSel ? 'selected' : '' ?>><?= esc('E-' . $key->embarque) ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                    <div class="col-lg-6">
                                        <label><b>Cobrar en destino</b></label>
                                        <div class="switch-button switch-button-success">
                                            <input type="checkbox" name="cobro_destino" id="swt5" value="1" <?= $cobro === '1' ? 'checked' : '' ?>><span><label for="swt5"></label></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row pt-3">
                                    <div class="col-sm-12">
                                        <a class="btn btn-secondary" href="<?= esc(site_url('neg/orden'), 'attr') ?>">Cancelar</a>
                                        <button class="btn btn-primary" type="submit">Guardar y continuar</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <?php if ($id > 0): ?>
                            <div class="step-pane <?= $paso === 2 ? 'active' : '' ?>" data-step="2">
                                <?= $paso === 2 ? view('core/_alerts') : '' ?>
                                <form method="post" action="<?= esc(site_url('neg/orden/' . $id . '/detalle' . ($itemId > 0 ? '/' . $itemId : '')), 'attr') ?>" id="formDetalle">
                                    <?= csrf_field() ?>
                                    <h3 class="wizard-title">Detalle de envío</h3>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label for="tipo_producto">Tipo Producto</label>
                                            <select class="form-control" name="tipo_producto" id="tipo_producto">
                                                <option value="">Seleccione una opción..</option>
                                                <?php foreach ($tipos as $key): ?>
                                                    <option value="<?= esc((string) $key->tipo_producto, 'attr') ?>" <?= (string) ($item->tipo_producto ?? '') === (string) $key->tipo_producto ? 'selected' : '' ?>><?= esc($key->nombre) ?></option>
                                                <?php endforeach ?>
                                            </select>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="producto">Producto</label>
                                            <select class="form-control" name="producto" id="producto" data-ciudad="<?= esc((string) ($orden->ciudad_destino ?? ''), 'attr') ?>">
                                                <option value="">Seleccione una opción..</option>
                                                <?php foreach ($productos as $key): ?>
                                                    <option value="<?= esc((string) $key->producto, 'attr') ?>" data-tipo="<?= esc((string) $key->tipo_producto, 'attr') ?>" <?= (string) ($item->producto ?? '') === (string) $key->producto ? 'selected' : '' ?>><?= esc($key->nombre) ?></option>
                                                <?php endforeach ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label for="moneda_tarifa">Moneda Tarifa</label>
                                            <select class="form-control" name="moneda_tarifa" id="moneda_tarifa">
                                                <option value="0">$ (dolar)</option>
                                                <option value="1">Q (quetzal)</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="tarifa">Tarifa</label>
                                            <input class="form-control" type="number" step="0.01" name="tarifa" id="tarifa" value="<?= esc((string) ($item->tarifa ?? '0')) ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label for="moneda">Moneda Valor Declarado</label>
                                            <select class="form-control" name="moneda" id="moneda">
                                                <option value="0">$ (dolar)</option>
                                                <option value="1">Q (quetzal)</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="valor_declarado">Valor declarado</label>
                                            <input class="form-control" type="number" step="0.01" name="valor_declarado" id="valor_declarado" value="<?= esc((string) ($item->valor_declarado ?? '0')) ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label for="peso">Peso</label>
                                            <input class="form-control" type="number" step="0.01" name="peso" id="peso" value="<?= esc((string) ($item->peso ?? '0')) ?>">
                                        </div>
                                        <div class="col-lg-6">
                                            <label>Unidad</label>
                                            <select class="form-control" name="unidad_peso"><option value="lb">Libras</option></select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <label for="largo">Largo</label>
                                            <input class="form-control" type="number" step="0.01" name="largo" id="largo" value="<?= esc((string) ($item->largo ?? '0')) ?>">
                                        </div>
                                        <div class="col-lg-3">
                                            <label for="ancho">Ancho</label>
                                            <input class="form-control" type="number" step="0.01" name="ancho" id="ancho" value="<?= esc((string) ($item->ancho ?? '0')) ?>">
                                        </div>
                                        <div class="col-lg-3">
                                            <label for="alto">Alto</label>
                                            <input class="form-control" type="number" step="0.01" name="alto" id="alto" value="<?= esc((string) ($item->alto ?? '0')) ?>">
                                        </div>
                                        <div class="col-lg-3">
                                            <label for="unidad_medida">Unidad</label>
                                            <select class="form-control" name="unidad_medida" id="unidad_medida">
                                                <option value="in">pulgadas/libras</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <label for="peso_volumetrico">Peso volumétrico <span class="badge text-bg-primary" id="unidad_peso_vol">lb</span></label>
                                            <input class="form-control" type="number" step="0.01" id="peso_volumetrico" value="<?= esc((string) ($item->peso_volumetrico ?? '0')) ?>" readonly>
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="envios_domesticos">Envíos domésticos ($)</label>
                                            <input class="form-control" type="number" step="0.01" name="envios_domesticos" id="envios_domesticos" value="<?= esc((string) ($item->envios_domesticos ?? '0')) ?>">
                                        </div>
                                    </div>
                                    <div class="form-group pt-2">
                                        <label for="descripcion">Descripción</label>
                                        <textarea class="form-control" name="descripcion" id="descripcion" rows="4" required><?= esc((string) ($item->descripcion ?? '')) ?></textarea>
                                    </div>
                                    <button class="btn btn-primary" type="submit"><?= $itemId > 0 ? 'Actualizar' : 'Agregar' ?></button>
                                    <a class="btn btn-secondary" href="<?= esc(site_url('neg/orden/form/' . $id . '?paso=1'), 'attr') ?>">Anterior</a>
                                    <a class="btn btn-warning" href="<?= esc(site_url('neg/orden/form/' . $id . '?paso=3'), 'attr') ?>">Siguiente paso</a>
                                </form>
                                <table class="table table-striped table-hover mt-3">
                                    <thead>
                                        <tr>
                                            <th>Tipo</th>
                                            <th>Producto</th>
                                            <th>Tarifa</th>
                                            <th>Peso vol.</th>
                                            <th>Descripción</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($items as $linea): ?>
                                            <tr>
                                                <td><?= esc((string) $linea->nombre_tipo) ?></td>
                                                <td><?= esc((string) $linea->nombre_producto) ?></td>
                                                <td><?= esc(number_format((float) $linea->tarifa, 2, '.', '')) ?></td>
                                                <td><?= esc((string) $linea->peso_volumetrico) ?> lb</td>
                                                <td><?= esc((string) $linea->descripcion) ?></td>
                                                <td>
                                                    <a href="<?= esc(site_url('neg/orden/form/' . $id . '?paso=2&detalle=' . $linea->detalle), 'attr') ?>">Editar</a>
                                                    <form class="d-inline" method="post" action="<?= esc(site_url('neg/orden/' . $id . '/detalle/' . $linea->detalle . '/eliminar'), 'attr') ?>">
                                                        <?= csrf_field() ?>
                                                        <button class="btn btn-link" type="submit">Eliminar</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="step-pane <?= $paso === 3 ? 'active' : '' ?>" data-step="3">
                                <?= $paso === 3 ? view('core/_alerts') : '' ?>
                                <h3 class="wizard-title">Resumen Guía #<?= esc((string) $id) ?></h3>
                                <p>De <?= esc(trim((string) ($origen->nombres ?? '') . ' ' . (string) ($origen->apellidos ?? ''))) ?>
                                    a <?= esc(trim((string) ($destino->nombres ?? '') . ' ' . (string) ($destino->apellidos ?? ''))) ?>.</p>
                                <p>Ítems: <?= count($items) ?>. Cobro en destino: <?= (int) $orden->cobro_origen_destino === 1 ? 'sí' : 'no' ?>.</p>
                                <p><a href="<?= esc(site_url('neg/reportes/printOrden/' . $id), 'attr') ?>">Imprimir PDF</a></p>
                                <a class="btn btn-secondary" href="<?= esc(site_url('neg/orden/form/' . $id . '?paso=2'), 'attr') ?>">Anterior</a>
                                <form class="d-inline" method="post" action="<?= esc(site_url('neg/orden/' . $id . '/completar'), 'attr') ?>">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-primary" type="submit">Completar guía</button>
                                </form>
                            </div>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
