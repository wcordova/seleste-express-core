<?php 

    $gastos = $this->Model_gasto->getGastos($orden);
?>

<table class="table table-striped table-hover table-condensed">
    <thead>
        <tr>
            <th>Tipo Gasto</th>
            <th>Descripcion</th>
            <th>Moneda</th>
            <th>Monto</th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        
        <?php foreach ($gastos as $value) : ?> 
            <tr> 
                <td><?= $value->nombre; ?></td>
                <td><?= $value->descripcion; ?></td>
                <td class="text-center">
                    <?php if ($value->moneda == 0 && $value->moneda != '') : ?>
                        <b><?= "Q" ?></b> 
                    <?php elseif($value->moneda == 1) : ?>
                        <b><center><?= "$" ?></b>
                    <?php endif; ?>
                </td>
                <td><?= $value->monto; ?></td>
                <td class="actions">
                    <a class="icon" href="<?= site_url("neg/orden/form/{$value->orden}/0/{$value->gasto}"); ?>">
                        <i class="mdi mdi-edit"></i>
                    </a>
                </td>
                <td class="actions">
                    <span style="color: red;" class="mdi mdi-delete" onclick="eliminarGasto(<?= $value->orden; ?>, <?= $value->gasto; ?>);"></span>
                </td>
            </tr>
        <?php endforeach ?>
        
    </tbody>
</table>

<script type="text/javascript">
    <?php if ($this->session->flashdata('noti_descrip') <> '') : ?>
        notificacion("Notificación", '<?= $this->session->flashdata('noti_descrip'); ?>', "primary");
    <?php endif; ?>
    
    function eliminarGasto(orden, gasto) {
        $.ajax({
            url: '<?= site_url('neg/Orden/eliminarGasto') ?>',
            method: "POST",
            data: {
                orden: orden,
                gasto: gasto
            },
            success: function(data) {
                $('#listaGasto').html(data);
               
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