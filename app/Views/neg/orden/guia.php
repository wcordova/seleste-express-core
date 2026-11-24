<?php
$dinero  = static fn (int $moneda, float $monto): string => ($moneda === 0 ? '$' : 'Q') . number_format($monto, 2);
$libras  = static fn (float $peso): string => number_format($peso, 2) . ' lb';
$estados = [0 => 'Iniciada', 1 => 'Completada', 3 => 'Cancelada'];
$paises  = ['GT' => 'Guatemala', 'US' => 'Estados Unidos'];
$fecha   = empty($datosOrden->fecha_creado) ? '' : date('d/m/Y H:i', strtotime((string) $datosOrden->fecha_creado));
$filas   = [];
$total   = 0.0;
$peso    = 0.0;
$cobrado = 0.0;
$valor   = 0.0;
$domest  = 0.0;
foreach ($detalle as $row) {
    $base     = max((float) $row->peso, (float) $row->peso_volumetrico);
    $importe  = (float) $row->tarifa * $base;
    $total   += $importe;
    $peso    += (float) $row->peso;
    $cobrado += $base;
    $valor   += (float) $row->valor_declarado;
    $domest  += (float) $row->envios_domesticos;
    $filas[]  = [$row, $base, $importe];
}
$parte = static function (string $titulo, object $c): string {
    $lineas = array_filter([
        (string) $c->direccion1,
        trim(($c->ciudad_nombre ?? '') . ', ' . ($c->pais_nombre ?? ''), ', '),
        (string) $c->telefono,
        (string) ($c->correo ?? ''),
        (string) ($c->nit ?? '') !== '' ? 'NIT ' . $c->nit : '',
    ]);
    $html = '<div class="etiqueta">' . esc($titulo) . '</div>'
        . '<div class="nombre">' . esc(trim($c->nombres . ' ' . $c->apellidos)) . '</div>';
    foreach ($lineas as $linea) {
        $html .= '<div class="gris">' . esc($linea) . '</div>';
    }

    return $html;
};
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<style>
		@page { margin: 40px 48px; }
		* { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1a1a1a; }
		body, div, table { margin: 0; padding: 0; }
		table { width: 100%; border-collapse: collapse; }
		td, th { vertical-align: top; }
		.gris { color: #6b6b6b; }
		.derecha { text-align: right; }
		.centro { text-align: center; }
		.etiqueta { font-size: 7.5px; letter-spacing: 1.5px; text-transform: uppercase; color: #8a8a8a; margin-bottom: 4px; }
		.marca { font-size: 20px; font-weight: bold; letter-spacing: -0.5px; }
		.lema { color: #6b6b6b; margin-top: 2px; }
		.numero { font-size: 22px; font-weight: bold; }
		.codigo { font-size: 9px; letter-spacing: 1px; color: #6b6b6b; }
		.barras { width: 190px; height: 34px; margin-top: 6px; }
		.linea { border-top: 1px solid #1a1a1a; margin: 16px 0; }
		.linea-fina { border-top: 1px solid #e3e3e3; margin: 16px 0; }
		.datos td { width: 25%; padding-right: 12px; }
		.dato { font-size: 11px; font-weight: bold; }
		.nombre { font-size: 13px; font-weight: bold; margin-bottom: 3px; }
		.partes td { width: 50%; }
		.partes td.de { padding-right: 24px; }
		.items th { font-size: 7.5px; letter-spacing: 1px; text-transform: uppercase; color: #8a8a8a; font-weight: normal; text-align: left; padding: 0 6px 6px 0; border-bottom: 1px solid #1a1a1a; }
		.items td { padding: 8px 6px 8px 0; border-bottom: 1px solid #e3e3e3; }
		.items th.derecha, .items td.derecha { text-align: right; padding-right: 0; padding-left: 6px; }
		.producto { font-weight: bold; }
		.chico { font-size: 8.5px; }
		.cobrado { font-weight: bold; }
		.resumen { width: 46%; margin-left: 54%; }
		.resumen td { padding: 4px 0; }
		.resumen tr.total td { border-top: 1px solid #1a1a1a; padding-top: 8px; font-size: 14px; font-weight: bold; }
		.pago { margin-top: 18px; padding: 10px 12px; background: #f4f4f4; }
		.pie { position: fixed; bottom: -16px; left: 0; right: 0; font-size: 8px; color: #8a8a8a; }
	</style>
</head>
<body>
	<table>
		<tr>
			<td>
				<div class="marca">Seleste Express</div>
				<div class="lema">Tus encomiendas en buenas manos.</div>
			</td>
			<td class="derecha">
				<div class="etiqueta">Guía de envío</div>
				<div class="numero">#<?= esc((string) $orden) ?></div>
				<div class="codigo"><?= esc($codigo) ?></div>
				<img class="barras" src="data:image/png;base64,<?= esc($barCode, 'attr') ?>" alt="">
			</td>
		</tr>
	</table>

	<div class="linea"></div>

	<table class="datos">
		<tr>
			<td>
				<div class="etiqueta">Fecha</div>
				<div class="dato"><?= esc($fecha !== '' ? $fecha : '—') ?></div>
			</td>
			<td>
				<div class="etiqueta">Ruta</div>
				<div class="dato"><?= esc(($paises[$datosOrden->origen] ?? $datosOrden->origen) . ' → ' . ($paises[$datosOrden->destino] ?? $datosOrden->destino)) ?></div>
			</td>
			<td>
				<div class="etiqueta">Embarque</div>
				<div class="dato"><?= $embarque !== null ? esc('E-' . $embarque->embarque) : '—' ?></div>
				<?php if ($embarque !== null && (string) $embarque->descripcion !== '') : ?>
					<div class="gris chico"><?= esc((string) $embarque->descripcion) ?></div>
				<?php endif; ?>
			</td>
			<td>
				<div class="etiqueta">Estado</div>
				<div class="dato"><?= esc($estados[(int) $datosOrden->estado] ?? '—') ?></div>
			</td>
		</tr>
	</table>

	<div class="linea-fina"></div>

	<table class="partes">
		<tr>
			<td class="de"><?= $parte('Remitente', $de) ?></td>
			<td><?= $parte('Destinatario', $para) ?></td>
		</tr>
	</table>

	<div class="linea-fina"></div>

	<div class="etiqueta">Contenido · <?= count($filas) ?> <?= count($filas) === 1 ? 'ítem' : 'ítems' ?></div>
	<table class="items">
		<thead>
			<tr>
				<th style="width: 4%">#</th>
				<th>Producto</th>
				<th>Medidas</th>
				<th class="derecha">Peso</th>
				<th class="derecha">Peso vol.</th>
				<th class="derecha">Tarifa / lb</th>
				<th class="derecha">Valor decl.</th>
				<th class="derecha">Importe</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($filas as $i => [$row, $base, $importe]) : ?>
				<?php $porVolumen = (float) $row->peso_volumetrico > (float) $row->peso; ?>
				<tr>
					<td class="gris"><?= $i + 1 ?></td>
					<td>
						<div class="producto"><?= esc((string) $row->nombre_producto) ?></div>
						<div class="gris chico"><?= esc(implode(' · ', array_filter([(string) $row->nombre_tipo, (string) $row->descripcion]))) ?></div>
					</td>
					<td class="gris">
						<?php if ((float) $row->largo > 0) : ?>
							<?= esc(rtrim(rtrim(number_format((float) $row->largo, 2), '0'), '.') . ' × ' . rtrim(rtrim(number_format((float) $row->ancho, 2), '0'), '.') . ' × ' . rtrim(rtrim(number_format((float) $row->alto, 2), '0'), '.') . ' ' . $row->unidad_medida) ?>
						<?php else : ?>
							—
						<?php endif; ?>
					</td>
					<td class="derecha <?= $porVolumen ? 'gris' : 'cobrado' ?>"><?= esc($libras((float) $row->peso)) ?></td>
					<td class="derecha <?= $porVolumen ? 'cobrado' : 'gris' ?>"><?= esc($libras((float) $row->peso_volumetrico)) ?></td>
					<td class="derecha"><?= esc($dinero((int) $row->moneda_tarifa, (float) $row->tarifa)) ?></td>
					<td class="derecha"><?= esc($dinero((int) $row->moneda, (float) $row->valor_declarado)) ?></td>
					<td class="derecha cobrado"><?= esc($dinero((int) $row->moneda_tarifa, $importe)) ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<div class="gris chico" style="margin-top: 6px">El importe es la tarifa por el mayor entre peso real y volumétrico (en negrita el que se cobra).</div>

	<table class="resumen" style="margin-top: 14px">
		<tr>
			<td class="gris">Peso real</td>
			<td class="derecha"><?= esc($libras($peso)) ?></td>
		</tr>
		<tr>
			<td class="gris">Peso cobrado</td>
			<td class="derecha"><?= esc($libras($cobrado)) ?></td>
		</tr>
		<tr>
			<td class="gris">Valor declarado</td>
			<td class="derecha">$<?= esc(number_format($valor, 2)) ?></td>
		</tr>
		<?php if ($domest > 0) : ?>
			<tr>
				<td class="gris">Envíos domésticos USA <span class="chico">(no incluidos)</span></td>
				<td class="derecha">$<?= esc(number_format($domest, 2)) ?></td>
			</tr>
		<?php endif; ?>
		<tr class="total">
			<td>Total</td>
			<td class="derecha">$<?= esc(number_format($total, 2)) ?></td>
		</tr>
	</table>

	<div class="pago">
		<div class="etiqueta">Pago</div>
		<?php if ((int) $datosOrden->cobro_origen_destino === 1) : ?>
			<b>Se paga en destino</b> <span class="gris">· El destinatario paga $<?= esc(number_format($total, 2)) ?> al recibir.</span>
		<?php else : ?>
			<b>Pagada en origen</b> <span class="gris">· El remitente pagó el envío.</span>
		<?php endif; ?>
	</div>

	<div class="pie">
		<table>
			<tr>
				<td>Gracias por contar con nosotros · Seleste Express</td>
				<td class="derecha">Guía #<?= esc((string) $orden) ?> · Generada el <?= esc(date('d/m/Y H:i')) ?></td>
			</tr>
		</table>
	</div>
</body>
</html>
