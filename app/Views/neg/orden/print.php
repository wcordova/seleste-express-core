<?php
$conPrecios = (int) $tipo > 0;
$dinero     = static fn (int $moneda, float $monto): string => ($moneda === 0 ? '$' : 'Q') . number_format($monto, 2);
$libras     = static fn (float $peso): string => number_format($peso, 2) . ' lb';
$lineas     = static fn (object $c): array => array_values(array_filter([
    trim($c->nombres . ' ' . $c->apellidos),
    (string) $c->telefono,
    (string) $c->direccion1,
    trim($c->ciudad_nombre . ', ' . $c->pais_nombre, ', '),
], static fn (string $l): bool => $l !== ''));
$total   = 0.0;
$cobrado = 0.0;
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<style>
		body { width: 100%; margin: 0; }
		* { font-size: 11px; font-family: 'DejaVu Sans', serif; margin: 0; padding: 0; }
		h1 { font-size: 17px; }
		.ticket { margin: 8px; }
		.centrado { text-align: center; }
		.derecha { text-align: right; }
		.chico { font-size: 9px; }
		.etiqueta { font-size: 8px; font-weight: bold; letter-spacing: 1px; color: #444; }
		.separador { border-top: 1px dashed black; margin: 5px 0; }
		.bloque { margin-bottom: 4px; }
		table { width: 100%; border-collapse: collapse; }
		td { vertical-align: top; padding: 1px 0; }
		tr.item td { border-top: 1px solid #999; padding-top: 3px; }
		tr.total td { border-top: 1px solid black; padding-top: 3px; font-weight: bold; font-size: 12px; }
		tr.peso td { font-size: 11px; }
		img { width: 100%; height: 34px; }
	</style>
</head>
<body>
	<div class="ticket">
		<div class="centrado">
			<h1>Guía #<?= esc((string) $orden) ?></h1>
			<img src="data:image/png;base64,<?= esc($barCode, 'attr') ?>" alt="">
			<div><b><?= esc($codigo) ?></b></div>
			<div class="chico">
				<?= esc(implode(' · ', array_filter([
					empty($datosOrden->fecha_creado) ? '' : date('d/m/Y H:i', strtotime((string) $datosOrden->fecha_creado)),
					(int) $datosOrden->embarque > 0 ? 'Embarque E-' . $datosOrden->embarque : '',
				]))) ?>
			</div>
		</div>

		<div class="separador"></div>
		<div class="bloque">
			<div class="etiqueta">DE</div>
			<?php foreach ($lineas($de) as $i => $linea) : ?>
				<div><?= $i === 0 ? '<b>' . esc($linea) . '</b>' : esc($linea) ?></div>
			<?php endforeach; ?>
		</div>
		<div class="bloque">
			<div class="etiqueta">PARA</div>
			<?php foreach ($lineas($para) as $i => $linea) : ?>
				<div><?= $i === 0 ? '<b>' . esc($linea) . '</b>' : esc($linea) ?></div>
			<?php endforeach; ?>
		</div>

		<div class="separador"></div>
		<div class="etiqueta">CONTENIDO (<?= count($detalle) ?>)</div>
		<table>
			<?php foreach ($detalle as $row) : ?>
				<?php
				$peso    = (float) $row->peso;
				$vol     = (float) $row->peso_volumetrico;
				$base    = max($peso, $vol);
				$importe = (float) $row->tarifa * $base;
				$total   += $importe;
				$cobrado += $base;
				?>
				<tr class="item">
					<td<?= $conPrecios ? '' : ' colspan="2"' ?>>
						<b><?= esc($row->nombre_tipo . ' - ' . $row->nombre_producto) ?></b>
						<?php if ((string) $row->descripcion !== '') : ?>
							<div class="chico"><?= esc((string) $row->descripcion) ?></div>
						<?php endif; ?>
						<div class="chico">
							<?= esc($libras($peso)) ?> · vol. <?= esc($libras($vol)) ?>
							<?php if ($conPrecios) : ?>
								<br>Valor decl. <?= esc($dinero((int) $row->moneda, (float) $row->valor_declarado)) ?>
							<?php endif; ?>
						</div>
					</td>
					<?php if ($conPrecios) : ?>
						<td class="derecha"><?= esc($dinero((int) $row->moneda_tarifa, $importe)) ?></td>
					<?php endif; ?>
				</tr>
			<?php endforeach; ?>
			<tr class="total peso">
				<td>Peso cobrado</td>
				<td class="derecha"><?= esc($libras($cobrado)) ?></td>
			</tr>
			<?php if ($conPrecios) : ?>
				<tr class="total">
					<td>TOTAL</td>
					<td class="derecha">$<?= esc(number_format($total, 2)) ?></td>
				</tr>
			<?php endif; ?>
		</table>

		<div class="separador"></div>
		<div class="bloque">
			<div class="etiqueta">PAGO</div>
			<?php if ((int) $datosOrden->cobro_origen_destino === 1) : ?>
				<b>Se paga en destino<?= $conPrecios ? ': $' . esc(number_format($total, 2)) : '' ?></b>
			<?php else : ?>
				<b>Pagada en origen</b>
			<?php endif; ?>
		</div>

		<div class="separador"></div>
		<div class="centrado">
			<b>¡GRACIAS POR CONTAR CON NOSOTROS!</b>
			<h1>Seleste Express</h1>
			<div class="chico">Tus encomiendas en buenas manos.</div>
		</div>
	</div>
</body>
</html>
