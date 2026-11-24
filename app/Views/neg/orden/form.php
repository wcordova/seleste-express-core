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
                                        'orden'    => $orden,
                                    ]) ?>
                                    <?= view('neg/orden/_lado', [
                                        'lado'     => 'destino',
                                        'titulo'   => 'Para',
                                        'rol'      => 'Destinatario',
                                        'pais'     => $paisDestino,
                                        'paises'   => $paises,
                                        'ciudades' => $ciudadesPorPais,
                                        'cliente'  => $destino,
                                        'orden'    => $orden,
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
                                <h3 class="wizard-title">Detalle de envío · Guía #<?= esc((string) $id) ?></h3>

                                <div class="card card-border-color card-border-color-primary">
                                    <div class="card-header card-header-divider">
                                        Ítems de la guía <span class="badge text-bg-primary"><?= count($items) ?></span>
                                    </div>
                                    <div class="card-body p-0">
                                        <?php if ($items === []): ?>
                                            <p class="text-muted p-3 mb-0">Aún no hay ítems. Agregue el primero con el formulario de abajo.</p>
                                        <?php else: ?>
                                            <table class="table table-striped table-hover mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Producto</th>
                                                        <th>Descripción</th>
                                                        <th class="text-end">Peso</th>
                                                        <th class="text-end">Peso vol.</th>
                                                        <th class="text-end">Tarifa</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($items as $linea): ?>
                                                        <tr class="<?= (int) $linea->detalle === $itemId ? 'table-warning' : '' ?>">
                                                            <td><?= esc((string) $linea->nombre_producto) ?> <div class="small text-muted"><?= esc((string) $linea->nombre_tipo) ?></div></td>
                                                            <td><?= esc((string) $linea->descripcion) ?></td>
                                                            <td class="text-end"><?= esc((string) $linea->peso) ?> lb</td>
                                                            <td class="text-end"><?= esc((string) $linea->peso_volumetrico) ?> lb</td>
                                                            <td class="text-end">$ <?= esc(number_format((float) $linea->tarifa, 2, '.', '')) ?></td>
                                                            <td class="text-nowrap">
                                                                <a class="btn btn-sm btn-secondary" href="<?= esc(site_url('neg/orden/form/' . $id . '?paso=2&detalle=' . $linea->detalle), 'attr') ?>"><i class="mdi mdi-edit"></i> Editar</a>
                                                                <form class="d-inline" method="post" action="<?= esc(site_url('neg/orden/' . $id . '/detalle/' . $linea->detalle . '/eliminar'), 'attr') ?>" onsubmit="return confirm('¿Eliminar este ítem?');">
                                                                    <?= csrf_field() ?>
                                                                    <button class="btn btn-sm btn-danger" type="submit"><i class="mdi mdi-delete"></i></button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach ?>
                                                </tbody>
                                            </table>
                                        <?php endif ?>
                                    </div>
                                </div>

                                <form method="post" action="<?= esc(site_url('neg/orden/' . $id . '/detalle' . ($itemId > 0 ? '/' . $itemId : '')), 'attr') ?>" id="formDetalle">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="unidad_peso" value="lb">
                                    <input type="hidden" name="unidad_medida" id="unidad_medida" value="in">

                                    <div class="card card-border-color <?= $itemId > 0 ? 'card-border-color-warning' : 'card-border-color-success' ?>">
                                        <div class="card-header card-header-divider">
                                            <?= $itemId > 0 ? 'Editar ítem' : 'Agregar ítem' ?>
                                        </div>
                                        <div class="card-body">
                                            <h5 class="mt-0"><b>1. ¿Qué se envía?</b></h5>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label" for="tipo_producto">Tipo de producto</label>
                                                    <div class="input-group">
                                                        <select class="form-control" name="tipo_producto" id="tipo_producto" required>
                                                            <option value="">Seleccione el tipo..</option>
                                                            <?php foreach ($tipos as $key): ?>
                                                                <option value="<?= esc((string) $key->tipo_producto, 'attr') ?>" <?= (string) ($item->tipo_producto ?? '') === (string) $key->tipo_producto ? 'selected' : '' ?>><?= esc($key->nombre) ?></option>
                                                            <?php endforeach ?>
                                                        </select>
                                                        <button class="btn btn-outline-primary" type="button" id="btn-nuevo-tipo" title="Agregar tipo de producto">
                                                            <i class="mdi mdi-plus"></i>
                                                        </button>
                                                    </div>
                                                    <div class="form-text">Si no está en la lista, créelo aquí; quedará guardado para próximas guías.</div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label" for="producto">Producto</label>
                                                    <select class="form-control" name="producto" id="producto" required data-pais="<?= esc((string) ($orden->destino ?? ''), 'attr') ?>">
                                                        <option value="">Primero elija el tipo..</option>
                                                        <?php foreach ($productos as $key): ?>
                                                            <option value="<?= esc((string) $key->producto, 'attr') ?>" data-tipo="<?= esc((string) $key->tipo_producto, 'attr') ?>" <?= (string) ($item->producto ?? '') === (string) $key->producto ? 'selected' : '' ?>><?= esc($key->nombre) ?></option>
                                                        <?php endforeach ?>
                                                    </select>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label" for="descripcion">Descripción del contenido</label>
                                                    <textarea class="form-control" name="descripcion" id="descripcion" rows="2" required placeholder="Ej. 2 pares de zapatos, ropa de niño"><?= esc((string) ($item->descripcion ?? '')) ?></textarea>
                                                </div>
                                            </div>

                                            <h5 class="mt-4"><b>2. Peso y medidas</b></h5>
                                            <div class="row g-3">
                                                <div class="col-6 col-md-3">
                                                    <label class="form-label" for="peso">Peso</label>
                                                    <div class="input-group">
                                                        <input class="form-control" type="number" step="0.01" min="0" inputmode="decimal" name="peso" id="peso" value="<?= esc((string) ($item->peso ?? '0')) ?>">
                                                        <span class="input-group-text">lb</span>
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-2">
                                                    <label class="form-label" for="largo">Largo</label>
                                                    <div class="input-group">
                                                        <input class="form-control" type="number" step="0.01" min="0" inputmode="decimal" name="largo" id="largo" value="<?= esc((string) ($item->largo ?? '0')) ?>">
                                                        <span class="input-group-text">in</span>
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-2">
                                                    <label class="form-label" for="ancho">Ancho</label>
                                                    <div class="input-group">
                                                        <input class="form-control" type="number" step="0.01" min="0" inputmode="decimal" name="ancho" id="ancho" value="<?= esc((string) ($item->ancho ?? '0')) ?>">
                                                        <span class="input-group-text">in</span>
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-2">
                                                    <label class="form-label" for="alto">Alto</label>
                                                    <div class="input-group">
                                                        <input class="form-control" type="number" step="0.01" min="0" inputmode="decimal" name="alto" id="alto" value="<?= esc((string) ($item->alto ?? '0')) ?>">
                                                        <span class="input-group-text">in</span>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <label class="form-label" for="peso_volumetrico">Peso volumétrico</label>
                                                    <div class="input-group">
                                                        <input class="form-control bg-light" type="number" step="0.01" id="peso_volumetrico" value="<?= esc((string) ($item->peso_volumetrico ?? '0')) ?>" readonly tabindex="-1">
                                                        <span class="input-group-text" id="unidad_peso_vol">lb</span>
                                                    </div>
                                                    <div class="form-text">Se calcula con largo × ancho × alto.</div>
                                                </div>
                                            </div>

                                            <h5 class="mt-4"><b>3. Cobro y valor</b></h5>
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label class="form-label" for="tarifa">Tarifa</label>
                                                    <div class="input-group">
                                                        <select class="form-select flex-grow-0 w-auto" name="moneda_tarifa" id="moneda_tarifa" aria-label="Moneda de la tarifa">
                                                            <option value="0">$</option>
                                                            <option value="1">Q</option>
                                                        </select>
                                                        <input class="form-control" type="number" step="0.01" min="0" inputmode="decimal" name="tarifa" id="tarifa" value="<?= esc((string) ($item->tarifa ?? '0')) ?>">
                                                    </div>
                                                    <div class="form-text" id="tarifa-ayuda">Se completa al elegir el producto, según el país de destino (<?= esc((string) ($orden->destino ?? '')) ?>).</div>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label" for="valor_declarado">Valor declarado</label>
                                                    <div class="input-group">
                                                        <select class="form-select flex-grow-0 w-auto" name="moneda" id="moneda" aria-label="Moneda del valor declarado">
                                                            <option value="0">$</option>
                                                            <option value="1">Q</option>
                                                        </select>
                                                        <input class="form-control" type="number" step="0.01" min="0" inputmode="decimal" name="valor_declarado" id="valor_declarado" value="<?= esc((string) ($item->valor_declarado ?? '0')) ?>">
                                                    </div>
                                                    <div class="form-text">Los quetzales se convierten a dólares al guardar.</div>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label" for="envios_domesticos">Envíos domésticos</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">$</span>
                                                        <input class="form-control" type="number" step="0.01" min="0" inputmode="decimal" name="envios_domesticos" id="envios_domesticos" value="<?= esc((string) ($item->envios_domesticos ?? '0')) ?>">
                                                    </div>
                                                    <div class="form-text">Cargos por otros envíos dentro de USA.</div>
                                                </div>
                                            </div>

                                            <div class="pt-4">
                                                <button class="btn btn-success" type="submit"><i class="mdi <?= $itemId > 0 ? 'mdi-check' : 'mdi-plus' ?>"></i> <?= $itemId > 0 ? 'Guardar cambios' : 'Agregar ítem' ?></button>
                                                <?php if ($itemId > 0): ?>
                                                    <a class="btn btn-link" href="<?= esc(site_url('neg/orden/form/' . $id . '?paso=2'), 'attr') ?>">Cancelar edición</a>
                                                <?php endif ?>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                                <div class="d-flex justify-content-between pt-2">
                                    <a class="btn btn-secondary" href="<?= esc(site_url('neg/orden/form/' . $id . '?paso=1'), 'attr') ?>"><i class="mdi mdi-arrow-left"></i> Anterior</a>
                                    <a class="btn btn-primary <?= $items === [] ? 'disabled' : '' ?>" href="<?= esc(site_url('neg/orden/form/' . $id . '?paso=3'), 'attr') ?>" <?= $items === [] ? 'aria-disabled="true" title="Agregue al menos un ítem"' : '' ?>>Siguiente: resumen <i class="mdi mdi-arrow-right"></i></a>
                                </div>
                            </div>
                            <?php
                            $paisesNombre = ['GT' => 'Guatemala', 'US' => 'Estados Unidos'];
                            $dinero       = static fn (float $m): string => '$ ' . number_format($m, 2);
                            $total        = 0.0;
                            $totalPeso    = 0.0;
                            $totalCobrado = 0.0;
                            $totalValor   = 0.0;
                            $totalDomest  = 0.0;
                            $lineas       = [];
                            foreach ($items as $linea) {
                                $peso     = (float) $linea->peso;
                                $vol      = (float) $linea->peso_volumetrico;
                                $base     = max($peso, $vol);
                                $importe  = (float) $linea->tarifa * $base;
                                $total        += $importe;
                                $totalPeso    += $peso;
                                $totalCobrado += $base;
                                $totalValor   += (float) $linea->valor_declarado;
                                $totalDomest  += (float) $linea->envios_domesticos;
                                $lineas[] = [$linea, $base, $vol > $peso, $importe];
                            }
                            $parte = static function (?object $c, string $titulo, string $icono, string $pais, string $ciudadEnvio) use ($paisesNombre): string {
                                $nombre   = trim((string) ($c->nombres ?? '') . ' ' . (string) ($c->apellidos ?? ''));
                                $lugar    = trim($ciudadEnvio . ', ' . ($paisesNombre[$pais] ?? $pais), ', ');
                                $contacto = array_filter([(string) ($c->telefono ?? ''), (string) ($c->correo ?? '')]);
                                ob_start(); ?>
                                <div class="col-md-6">
                                    <div class="border rounded p-3 h-100">
                                        <div class="text-muted small text-uppercase"><i class="mdi <?= esc($icono, 'attr') ?>"></i> <?= esc($titulo) ?></div>
                                        <div class="fs-5 fw-bold mt-1"><?= esc($nombre !== '' ? $nombre : 'Sin cliente') ?></div>
                                        <div><?= esc((string) ($c->direccion1 ?? '')) ?></div>
                                        <div class="text-muted"><?= esc($lugar) ?></div>
                                        <?php if ($contacto !== []): ?>
                                            <div class="small mt-1"><i class="mdi mdi-phone"></i> <?= esc(implode(' · ', $contacto)) ?></div>
                                        <?php endif ?>
                                    </div>
                                </div>
                                <?php return (string) ob_get_clean();
                            };
                            $iniciada = (int) $orden->estado === 0;
                            ?>
                            <div class="step-pane <?= $paso === 3 ? 'active' : '' ?>" data-step="3">
                                <?= $paso === 3 ? view('core/_alerts') : '' ?>
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                                    <h3 class="wizard-title mb-0">Resumen · Guía #<?= esc((string) $id) ?></h3>
                                    <span class="badge <?= $iniciada ? 'text-bg-warning' : 'text-bg-success' ?> fs-6"><?= $iniciada ? 'Iniciada · pendiente de completar' : 'Completada' ?></span>
                                </div>

                                <div class="card card-border-color card-border-color-primary">
                                    <div class="card-header card-header-divider d-flex justify-content-between align-items-center">
                                        <span>Envío <?= esc(($paisesNombre[$orden->origen] ?? $orden->origen) . ' → ' . ($paisesNombre[$orden->destino] ?? $orden->destino)) ?></span>
                                        <?php if ($iniciada): ?>
                                            <a class="btn btn-sm btn-secondary" href="<?= esc(site_url('neg/orden/form/' . $id . '?paso=1'), 'attr') ?>"><i class="mdi mdi-edit"></i> Editar</a>
                                        <?php endif ?>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <?= $parte($origen, 'De · Remitente', 'mdi-account-arrow-right', (string) $orden->origen, (string) ($orden->ciudad_origen_nombre ?? '')) ?>
                                            <?= $parte($destino, 'Para · Destinatario', 'mdi-account-arrow-left', (string) $orden->destino, (string) ($orden->ciudad_destino_nombre ?? '')) ?>
                                        </div>
                                        <div class="row g-3 mt-1 text-center">
                                            <div class="col-6 col-md-3">
                                                <div class="text-muted small">Fecha</div>
                                                <div class="fw-bold"><?= empty($orden->fecha_creado) ? '—' : esc(date('d/m/Y', strtotime((string) $orden->fecha_creado))) ?></div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="text-muted small">Embarque</div>
                                                <div class="fw-bold"><?= $embarque !== null ? esc('E-' . $embarque->embarque) : '<span class="text-muted">Sin asignar</span>' ?></div>
                                                <?php if ($embarque !== null && (string) $embarque->descripcion !== ''): ?>
                                                    <div class="small text-muted"><?= esc((string) $embarque->descripcion) ?></div>
                                                <?php endif ?>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="text-muted small">Cobro</div>
                                                <div class="fw-bold"><?= (int) $orden->cobro_origen_destino === 1 ? 'En destino' : 'En origen' ?></div>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <div class="text-muted small">Ítems</div>
                                                <div class="fw-bold"><?= count($items) ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card card-border-color card-border-color-primary">
                                    <div class="card-header card-header-divider d-flex justify-content-between align-items-center">
                                        <span>Contenido</span>
                                        <?php if ($iniciada): ?>
                                            <a class="btn btn-sm btn-secondary" href="<?= esc(site_url('neg/orden/form/' . $id . '?paso=2'), 'attr') ?>"><i class="mdi mdi-edit"></i> Editar ítems</a>
                                        <?php endif ?>
                                    </div>
                                    <div class="card-body p-0">
                                        <?php if ($lineas === []): ?>
                                            <p class="text-danger p-3 mb-0"><i class="mdi mdi-alert"></i> La guía no tiene ítems. Agregue al menos uno en el paso 2.</p>
                                        <?php else: ?>
                                            <table class="table table-striped mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Producto</th>
                                                        <th class="text-end">Peso</th>
                                                        <th class="text-end">Peso vol.</th>
                                                        <th class="text-end">Se cobra</th>
                                                        <th class="text-end">Tarifa / lb</th>
                                                        <th class="text-end">Valor declarado</th>
                                                        <th class="text-end">Importe</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($lineas as [$linea, $base, $porVolumen, $importe]): ?>
                                                        <tr>
                                                            <td>
                                                                <b><?= esc((string) $linea->nombre_producto) ?></b> <span class="text-muted small"><?= esc((string) $linea->nombre_tipo) ?></span>
                                                                <div class="small text-muted"><?= esc((string) $linea->descripcion) ?></div>
                                                            </td>
                                                            <td class="text-end text-nowrap <?= $porVolumen ? 'text-muted' : 'fw-bold' ?>"><?= esc(number_format((float) $linea->peso, 2)) ?> lb</td>
                                                            <td class="text-end text-nowrap <?= $porVolumen ? 'fw-bold' : 'text-muted' ?>"><?= esc(number_format((float) $linea->peso_volumetrico, 2)) ?> lb</td>
                                                            <td class="text-end text-nowrap"><?= esc(number_format($base, 2)) ?> lb</td>
                                                            <td class="text-end"><?= esc($dinero((float) $linea->tarifa)) ?></td>
                                                            <td class="text-end"><?= esc($dinero((float) $linea->valor_declarado)) ?></td>
                                                            <td class="text-end fw-bold"><?= esc($dinero($importe)) ?></td>
                                                        </tr>
                                                    <?php endforeach ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr class="table-light">
                                                        <th>Totales</th>
                                                        <th class="text-end"><?= esc(number_format($totalPeso, 2)) ?> lb</th>
                                                        <th></th>
                                                        <th class="text-end"><?= esc(number_format($totalCobrado, 2)) ?> lb</th>
                                                        <th></th>
                                                        <th class="text-end"><?= esc($dinero($totalValor)) ?></th>
                                                        <th class="text-end fs-5"><?= esc($dinero($total)) ?></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                            <div class="small text-muted px-3 py-2">
                                                Importe = tarifa × el mayor entre peso real y volumétrico (en negrita el que se cobra).
                                                <?php if ($totalDomest > 0): ?>
                                                    Envíos domésticos en USA: <b><?= esc($dinero($totalDomest)) ?></b> (no incluidos en el total).
                                                <?php endif ?>
                                            </div>
                                        <?php endif ?>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2">
                                    <?php if ($iniciada): ?>
                                        <a class="btn btn-secondary" href="<?= esc(site_url('neg/orden/form/' . $id . '?paso=2'), 'attr') ?>"><i class="mdi mdi-arrow-left"></i> Anterior</a>
                                    <?php else: ?>
                                        <a class="btn btn-secondary" href="<?= esc(site_url((int) $orden->estado === 1 ? 'neg/orden/completadas' : 'neg/orden'), 'attr') ?>"><i class="mdi mdi-arrow-left"></i> Volver al listado</a>
                                    <?php endif ?>
                                    <div class="d-flex gap-2">
                                        <a class="btn btn-secondary" target="_blank" rel="noopener" href="<?= esc(site_url('neg/reportes/printOrden/' . $id), 'attr') ?>" title="Térmica de 50 mm sin precios, para la impresora portátil"><i class="mdi mdi-label"></i> Etiqueta</a>
                                        <a class="btn btn-secondary" target="_blank" rel="noopener" href="<?= esc(site_url('neg/reportes/printOrden/' . $id . '/1'), 'attr') ?>" title="Tamaño carta con detalle y precios, para compartir"><i class="mdi mdi-file-text"></i> Guía (carta)</a>
                                        <?php if ($iniciada): ?>
                                            <?php
                                            $confirmarHtml = '<p class="mb-2">' . esc(trim(($origen->nombres ?? '') . ' ' . ($origen->apellidos ?? ''))) . ' → ' . esc(trim(($destino->nombres ?? '') . ' ' . ($destino->apellidos ?? ''))) . '</p>'
                                                . '<p class="mb-2">' . count($lineas) . (count($lineas) === 1 ? ' ítem' : ' ítems') . ' · <b>' . esc($dinero($total)) . '</b> · ' . ((int) $orden->cobro_origen_destino === 1 ? 'se paga en destino' : 'pagada en origen') . '</p>'
                                                . '<p class="text-muted mb-0">Después de completarla ya no se podrá editar.</p>';
                                            ?>
                                            <form class="d-inline" method="post" action="<?= esc(site_url('neg/orden/' . $id . '/completar'), 'attr') ?>"
                                                  data-confirmar="Después de completarla ya no se podrá editar."
                                                  data-confirmar-titulo="¿Completar la guía #<?= esc((string) $id, 'attr') ?>?"
                                                  data-confirmar-html="<?= esc($confirmarHtml, 'attr') ?>"
                                                  data-confirmar-boton="Sí, completar"
                                                  data-confirmar-tipo="positivo">
                                                <?= csrf_field() ?>
                                                <button class="btn btn-success" type="submit" <?= $lineas === [] ? 'disabled' : '' ?>><i class="mdi mdi-check-all"></i> Completar guía</button>
                                            </form>
                                        <?php endif ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
