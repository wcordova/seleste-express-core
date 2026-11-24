<?php
/**
 * Un lado del paso 1 (De / Para): país, ciudad del envío y cliente del país.
 *
 * @var string      $lado          origen | destino
 * @var string      $titulo        De | Para
 * @var string      $rol           Remitente | Destinatario
 * @var string      $pais          GT | US (país actual del lado)
 * @var array<string, string>       $paises    código => nombre
 * @var array<string, list<object>> $ciudades  código de país => ciudades
 * @var object|null $cliente
 * @var object|null $orden
 */
$valor = static fn (string $campo, $actual): string => (string) old($lado . '_' . $campo, $actual ?? '');

$clienteId = (int) old($lado . '_id', $cliente->cliente ?? 0);
$ciudadOrden = $lado === 'origen'
    ? ($orden->ciudad_origen ?? '')
    : ($orden->ciudad_destino ?? '');
$ciudadSel = $valor('ciudad', $ciudadOrden);
$nombrePais = $paises[$pais] ?? $pais;
?>
<div class="col-lg-6">
    <div class="card card-border-color card-border-color-primary orden-lado" data-lado="<?= esc($lado, 'attr') ?>">
        <div class="card-header card-header-divider">
            <?= esc($titulo) ?> <span class="card-subtitle"><?= esc($rol) ?></span>
        </div>
        <div class="card-body">
            <input type="hidden" name="<?= esc($lado, 'attr') ?>_id" id="<?= esc($lado, 'attr') ?>_id" value="<?= $clienteId > 0 ? esc((string) $clienteId, 'attr') : '' ?>">

            <div class="row g-2">
                <div class="col-sm-5">
                    <label class="form-label" for="<?= esc($lado, 'attr') ?>_pais"><b>1. País</b></label>
                    <select class="form-control lado-pais" name="<?= esc($lado, 'attr') ?>_pais" id="<?= esc($lado, 'attr') ?>_pais">
                        <?php foreach ($paises as $codigo => $nombre): ?>
                            <option value="<?= esc($codigo, 'attr') ?>" <?= $codigo === $pais ? 'selected' : '' ?>><?= esc($nombre) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-sm-7">
                    <label class="form-label" for="<?= esc($lado, 'attr') ?>_ciudad"><b class="lado-ciudad-label"><?= $pais === 'GT' ? '2. Departamento del envío' : '2. Ciudad del envío' ?></b></label>
                    <select class="select2 form-control lado-ciudad" name="<?= esc($lado, 'attr') ?>_ciudad" id="<?= esc($lado, 'attr') ?>_ciudad">
                        <option value=""></option>
                        <?php foreach ($ciudades[$pais] ?? [] as $c): ?>
                            <option value="<?= esc((string) $c->ciudad, 'attr') ?>" <?= $ciudadSel === (string) $c->ciudad ? 'selected' : '' ?>><?= esc($c->nombre) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>

            <div class="lado-cliente mt-3">
                <label class="form-label"><b>3. Cliente</b> <span class="text-muted small">(de <?= esc($nombrePais) ?>)</span></label>

                <div class="lado-seleccionado" hidden>
                    <div class="border rounded p-3 bg-light">
                        <div class="fw-bold lado-sel-nombre"></div>
                        <div class="text-muted small lado-sel-direccion"></div>
                        <div class="text-muted small lado-sel-contacto"></div>
                    </div>
                    <div class="mt-2">
                        <button type="button" class="btn btn-sm btn-secondary lado-cambiar"><i class="mdi mdi-swap-horizontal"></i> Cambiar cliente</button>
                        <button type="button" class="btn btn-sm btn-secondary lado-editar"><i class="mdi mdi-edit"></i> Editar datos</button>
                    </div>
                </div>

                <div class="lado-buscar" hidden>
                    <input type="search" class="form-control lado-q" placeholder="Buscar por nombre, teléfono o NIT" autocomplete="off">
                    <div class="list-group mt-2 lado-lista" style="max-height: 260px; overflow-y: auto;"></div>
                    <div class="text-muted small mt-2 lado-vacio" hidden></div>
                    <button type="button" class="btn btn-sm btn-success mt-2 lado-nuevo"><i class="mdi mdi-account-add"></i> Crear cliente nuevo</button>
                </div>

                <div class="lado-datos" hidden>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge text-bg-primary lado-datos-titulo">Cliente nuevo</span>
                        <button type="button" class="btn btn-sm btn-link lado-volver">Volver a la lista</button>
                    </div>
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <label class="form-label" for="<?= esc($lado, 'attr') ?>_nombres">Nombres</label>
                            <input class="form-control" type="text" id="<?= esc($lado, 'attr') ?>_nombres" name="<?= esc($lado, 'attr') ?>_nombres" maxlength="45" value="<?= esc($valor('nombres', $cliente->nombres ?? ''), 'attr') ?>">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="<?= esc($lado, 'attr') ?>_apellidos">Apellidos</label>
                            <input class="form-control" type="text" id="<?= esc($lado, 'attr') ?>_apellidos" name="<?= esc($lado, 'attr') ?>_apellidos" maxlength="45" value="<?= esc($valor('apellidos', $cliente->apellidos ?? ''), 'attr') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="<?= esc($lado, 'attr') ?>_direccion">Dirección</label>
                            <input class="form-control" type="text" id="<?= esc($lado, 'attr') ?>_direccion" name="<?= esc($lado, 'attr') ?>_direccion" maxlength="150" value="<?= esc($valor('direccion', $cliente->direccion1 ?? ''), 'attr') ?>">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="<?= esc($lado, 'attr') ?>_telefono">Teléfono</label>
                            <input class="form-control" type="text" id="<?= esc($lado, 'attr') ?>_telefono" name="<?= esc($lado, 'attr') ?>_telefono" maxlength="18" inputmode="tel" value="<?= esc($valor('telefono', $cliente->telefono ?? ''), 'attr') ?>">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="<?= esc($lado, 'attr') ?>_correo">Correo</label>
                            <input class="form-control" type="email" id="<?= esc($lado, 'attr') ?>_correo" name="<?= esc($lado, 'attr') ?>_correo" maxlength="45" value="<?= esc($valor('correo', $cliente->correo ?? ''), 'attr') ?>">
                        </div>
                    </div>
                    <div class="text-muted small mt-2 lado-aviso-edicion" hidden>Los cambios también se guardan en la ficha del cliente.</div>
                </div>
            </div>

            <div class="text-danger small mt-2 lado-error" hidden></div>
        </div>
    </div>
</div>
