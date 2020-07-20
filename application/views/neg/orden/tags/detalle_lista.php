<?php 
    $detalle = $this->Model_orden->getDetalleOrden($orden);
?>
<table class="table table-striped table-hover table-condensed">
    <thead>
        <tr>
            <th>Producto</th>
            <th>Tarifa</th>
            <th>Valor Declarado</th>
            <th>Medidas</th>
            <th>Peso Volumetrico</th>
            <th>Peso</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($detalle as $row): 
            $moneda = '$';
            if($row->moneda != 0){
                $moneda = 'Q';
            }
            ?>
            <tr>
                <td><?= $row->nombre_tipo_producto.' - '.$row->nombre_producto; ?></td>
                <td><?= $row->tarifa; ?></td>
                <td><?= $moneda.' '.$row->valor_declarado; ?></td>
                <td><?= $row->alto.' x '.$row->ancho.' x '.$row->largo.' '.$row->unidad_medida; ?></td>
                <td><?= $row->peso_volumetrico.' lb';?></td>
                <td><?= $row->peso.' '.$row->unidad_peso; ?></td>
                <td>
                    <span style="color: red;" class="mdi mdi-delete" onclick="eliminarItemDetalle(<?= $row->detalle; ?>, <?= $row->orden; ?>);"></span>
                </td>
            </tr>
        <?php endforeach; ?>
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
            data: { orden: orden, detalle: detalle },
            success: function(data) {
                $('#listaDetalleOrden').html(data);
            }
        });
    }
</script>