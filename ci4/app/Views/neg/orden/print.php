<!DOCTYPE html>
<html>
<head>
	<style>
		body { width: 100%; margin: 0; }
		* { font-size: 12px; font-family: 'DejaVu Sans', serif; margin: 0; padding: 0; }
		h1 { font-size: 18px; }
		.ticket { margin: 8px; }
		td, th, tr, table { border-top: 1px solid black; border-collapse: collapse; margin: 0 auto; }
		td.tarifa { text-align: right; font-size: 11px; }
		td.nombre_producto { font-size: 11px; }
		td.valor_declarado { text-align: center; }
		th { text-align: center; }
		.centrado { text-align: center; }
		.derecha { text-align: right; }
		img { width: 100%; }
	</style>
</head>
<body>
	<div class="ticket">
		<div class="centrado">
			<h1>Guia #<?= esc($orden) ?></h1>
			<h2><?= esc($codigo) ?></h2>
			<img src="data:image/png;base64,<?= esc($barCode, 'attr') ?>" alt="">
		</div>
		<div id="de">
			<b><?= esc($de->nombres . ' ' . $de->apellidos) ?></b><br>
			<span><?= esc($de->telefono) ?></span><br>
			<span><?= esc($de->direccion1) ?></span><br>
			<span><?= esc($de->ciudad_nombre . ', ' . $de->pais_nombre) ?></span>
		</div>
		<div id="para" class="derecha">
			<b><?= esc($para->nombres . ' ' . $para->apellidos) ?></b><br>
			<span><?= esc($para->telefono) ?></span><br>
			<span><?= esc($para->direccion1) ?></span><br>
			<span><?= esc($para->ciudad_nombre . ', ' . $para->pais_nombre) ?></span>
		</div>
		<br>
		<?php if ((int) $tipo > 0) : ?>
			<table>
				<thead>
					<tr>
						<th>Des.</th>
						<th>Valor</th>
						<th>Tarifa</th>
					</tr>
				</thead>
				<tbody>
					<?php $total = 0.0; ?>
					<?php foreach ($detalle as $row) : ?>
						<?php
						$moneda = (int) $row->moneda === 0 ? '$' : 'Q';
						$monedaTarifa = (int) $row->moneda_tarifa === 0 ? '$' : 'Q';
						$base = (float) $row->peso_volumetrico > (float) $row->peso
							? (float) $row->peso_volumetrico
							: (float) $row->peso;
						$tarifaFinal = (float) $row->tarifa * $base;
						$total += $tarifaFinal;
						?>
						<tr>
							<td><?= esc($row->nombre_tipo . ' - ' . $row->nombre_producto) ?></td>
							<td class="valor_declarado"><?= esc($moneda . $row->valor_declarado) ?></td>
							<td class="tarifa"><?= esc($monedaTarifa . number_format($tarifaFinal, 2)) ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
				<tr>
					<td></td>
					<td class="valor_declarado"><strong>TOTAL</strong></td>
					<td class="tarifa">$<?= esc(number_format($total, 2)) ?></td>
				</tr>
			</table>
		<?php endif; ?>
		<div>
			<p>
				<b>Información de Pago</b><br>
				<?php if ((int) $datosOrden->cobro_origen_destino === 1) : ?>
					<span>Esta guía se paga en destino.</span>
				<?php else : ?>
					<span>Esta guía se pagó en origen.</span>
				<?php endif; ?>
			</p>
			<div class="centrado">- - - - - - - - - - - - - - - - - - - -</div>
			<div class="centrado"><b>GRACIAS POR CONTAR CON NOSOTROS.</b></div>
			<div class="centrado">
				<h1>Seleste Express</h1>
				<p>Tus encomiendas en buenas manos.</p>
			</div>
		</div>
	</div>
</body>
</html>
