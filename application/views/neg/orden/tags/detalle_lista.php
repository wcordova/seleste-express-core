<?php
$detalle = $this->Model_orden->getDetalleOrden($orden);
?>
<table class="table table-striped table-hover table-condensed">
    <thead>
        <tr>
            <th>Producto</th>
            <th>Tarifa x lb</th>
            <th>Valor Declarado</th>
            <th>Medidas</th>
            <th>Peso Volumetrico</th>
            <th>Peso</th>
            <th>Tarifa final</th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>

        
        <?php 
            $valorDeclarado        = 0;
            $totalTarifa           = 0;
            $pesoVolumetrico       = 0;
            $medidaPesoVolumetrico = '';
            $peso                  = 0;
            $medidaUnidadPeso      = '';
            $tarifaFinal           = 0;

            foreach ($detalle as $row) :
                $moneda = '$';
                if ($row->moneda != 0) {
                    $moneda = 'Q';
                }

                $moneda_tarifa = '$';
                if ($row->moneda_tarifa != 0) {
                    $moneda_tarifa = 'Q';
                }

                $tarifa_final = 0;
                if($row->peso_volumetrico > $row->peso){
                    $tarifa_final = $row->tarifa * $row->peso_volumetrico;
                }else{
                    $tarifa_final = $row->tarifa * $row->peso;
                }

                if ($row->tarifa > 0) {
                    $totalTarifa = ($totalTarifa + $row->tarifa);
                }
                
                if ($row->valor_declarado > 0) {
                    $valorDeclarado = ($valorDeclarado+$row->valor_declarado);
                }

                if ($row->peso_volumetrico > 0) {
                    $pesoVolumetrico = ($pesoVolumetrico+$row->peso_volumetrico);
                    $medidaPesoVolumetrico = $row->medida_peso_volumetrico;     
                }

                if ($row->peso > 0 ) {
                    $peso = ($peso + $row->peso);
                    $medidaUnidadPeso = $row->unidad_peso;
                }

                if ($tarifa_final > 0) {
                    $tarifaFinal = ($tarifaFinal + $tarifa_final);
                }
   
        ?>
                <tr>
                    <td class="cell-detail">
                        <?= $row->nombre_tipo_producto . ' - ' . $row->nombre_producto; ?>
                        <span class="cell-detail-description"><?= $row->descripcion ?></span>
                    </td>
                    <td class="text-center"><?= $moneda_tarifa . ' ' . $row->tarifa; ?></td>
                    <td class="text-center"><?= $moneda . ' ' . $row->valor_declarado; ?></td>
                    <td><?= $row->alto . ' x ' . $row->ancho . ' x ' . $row->largo . ' ' . '(' . $row->unidad_medida . ')'; ?></td>
                    <td class="text-center"><?= $row->peso_volumetrico . ' ' . $row->medida_peso_volumetrico; ?></td>
                    <td class="text-center"><?= $row->peso . ' ' . $row->unidad_peso; ?></td>
                    <td class="text-center"><?= $moneda.' '.$tarifa_final; ?></td>
                    <td class="actions">
                        <a class="icon" href="<?= site_url("neg/orden/form/{$row->orden}/{$row->detalle}"); ?>">
                            <i class="mdi mdi-edit"></i>
                        </a>
                    </td>
                    <td class="actions">
                        <span style="color: red;" class="mdi mdi-delete" onclick="eliminarItemDetalle(<?= $row->detalle; ?>, <?= $row->orden; ?>);"></span>
                    </td>
                </tr>
            <?php endforeach; ?>


            <?php if (!empty($moneda_tarifa)):  ?>
                <tr>
                    <td class="cell-detail text-center"><b> Sumatoria</b> </td>
                    <td class="text-center"><b><?= $moneda_tarifa.' '.number_format($totalTarifa, 2); ?><b></td>
                    <td class="text-center"><b><?= $moneda_tarifa.' '.number_format($valorDeclarado, 2);  ?></b></td>
                    <td></td>
                    <td class="text-center"><b><?= number_format($pesoVolumetrico, 2).' '.$medidaPesoVolumetrico; ?></b></td>
                    <td class="text-center"><b><?= number_format($peso, 2).' '.$medidaUnidadPeso; ?></b></td>
                    <td class="text-center"><b><?= $moneda.' '.number_format($tarifaFinal, 2); ?></b></td>
                    <td></td>
                    <td></td>
                </tr>
            <?php endif; ?>

          
            
    </tbody>
</table>
<script type="text/javascript">
    <?php if ($this->session->flashdata('noti_descrip') <> '') : ?>
        notificacion("Notificación", '<?= $this->session->flashdata('noti_descrip'); ?>', "primary");
    <?php endif; ?>

    function eliminarItemDetalle(detalle, orden) {
        $.ajax({
            url: '<?= site_url('neg/Orden/eliminarItemDetalle') ?>',
            method: "POST",
            data: {
                orden: orden,
                detalle: detalle
            },
            success: function(data) {
                $('#listaDetalleOrden').html(data);
                $.ajax({
                    url: '<?= site_url('neg/Orden/actualizarResumen') ?>',
                    method: "POST",
                    data: {
                        orden: orden
                    },
                    success: function(data) {
                        $('#ordenResumen').html(data);
                    }
                });
            }
        });

    }
</script>