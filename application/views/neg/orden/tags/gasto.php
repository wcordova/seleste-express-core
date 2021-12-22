<?php 
	 
	$tipoGasto   = $this->Model_gasto->getTipoGasto();
    $gasto       = 0;
    $tipo_gasto  = 0;
    $descripcion = ''; 
    $monto       = 0;


    if (!empty($this->data["datosGasto"])) {
        $gasto         = $this->data["datosGasto"][0]->gasto;
        $tipo_gasto     = $this->data["datosGasto"][0]->tipo_gasto;
        $descripcion    = $this->data["datosGasto"][0]->descripcion;
        $monto          = $this->data["datosGasto"][0]->monto;

    }
?>
<div class="container p-0">
    <form id="formGasto" class="form-horizontal group-border-dashed" method="post">
        <input type="hidden" id="orden" name="orden" value="<?= $orden; ?>" readonly>
        <input type="hidden" id="gasto" name="gasto" value="<?= $gasto; ?>">

        <div class="form-group row">
            <div class="col-sm-7">
                <h3 class="wizard-title">Otros Gastos</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <label><b>Tipo Gasto</b></label>
                <select class="select2" name="tipo_gasto" id="tipo_gasto" required>
                    <option value="0">Seleccione una opción..</option>
                    <?php foreach ($tipoGasto as $key) : ?>
                        <?php if($tipo_gasto == $key->tipo_gasto): ?>
                            <option value="<?= $key->tipo_gasto; ?>" selected><?= $key->nombre; ?></option>
                        <?php else : ?>
                            <option value="<?= $key->tipo_gasto; ?>"><?= $key->nombre; ?></option>
                        <?php endif ?>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-6">
                <label><b>Descripcion</b></label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $descripcion; ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <label for="">Moneda</label>
                <select class="select2" id="moneda" name="moneda">
                    <option value="0">$ (dolar)</option>
                    <option value="1">Q (quetzal)</option>
                </select>
            </div>
         	<div class="col-lg-6">
         		<label><b>Monto</b></label>
         		<input type="number" class="form-control" id="monto" name="monto" value="<?= $monto?>">
         	</div>
        </div>

        <br>
        <button type="button" class="btn btn-primary btn-space" onclick="agregarGastos();">Agregar</button>
        <div class="form-group row">
            <div class="col-sm-12">
                <button class="btn btn-secondary btn-space wizard-previous" data-wizard="#wizard1">Anterior</button>
                <?php if ($orden > 0) : ?>
                    <button class="btn btn-warning btn-space wizard-next" data-wizard="#wizard1"> Siguiente paso <span class="icon-class mdi mdi-arrow-right"></span></button>
                <?php endif; ?>
            </div>
        </div>
    </form>
    
    <div id="listaGasto">
        <?php $this->load->view('neg/orden/tags/detalle_gasto', $orden); ?>
    </div>

</div>

<script src="<?= base_url('public/') ?>assets/lib/jquery/jquery.min.js" type="text/javascript"></script>

<script type="text/javascript">
	 function agregarGastos() {
        let orden = $('#orden').val();
        if (validaFormulario()) {
            $.ajax({
            	url: '<?= site_url('neg/Orden/agregarGasto') ?>',
                method: "POST",
                dataType: "json",
                data: $('#formGasto').serialize(),
                success: function(data) {
                    App.ajaxLoader();
                    notificacion("Notificación", "Gasto agregado", "primary");
                    detalleRereshGasto(orden);
                    limpiarForm();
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
        } else {
            notificacion("Notificación", "Faltan datos obligatorios", "danger");
        }
    }

    function limpiarForm() {
        $('#tipo_gasto').val('').trigger('change');
        $('#moneda').val('').trigger('change');
        $('#monto').val('');
        $('#nombre').val('');
    }


    function detalleRereshGasto(orden) {
        $.ajax({
            url: '<?= site_url('neg/Orden/mostrarDetalleGasto') ?>',
            method: "POST",
            data: {
                orden: orden
            },
            success: function(data) {
                $('#listaGasto').html(data);
            }
        });
    }

    function validaFormulario() {
        let orden      = $('#orden').val();
        let tipo_gasto = $('#tipo_gasto').val();
        let moneda     = $('#moneda').val();
        let monto      = $('#monto').val();
        

        if (orden != '' && tipo_gasto != '' && monto != '' && moneda != '') {
            return true;
        } else {
            return false;
        }
    }



</script>
