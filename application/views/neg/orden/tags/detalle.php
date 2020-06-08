<?php 
    $datosTipoProducto = $this->Model_tipo_producto->getData();

    $tipo_producto = 0;
    $producto = 0;

?>
<div class="container p-0">
    <?php if ($this->session->flashdata('eok') <> '') : ?>
        <div class="alert alert-success alert-dismissible" role="alert">
            <div class="icon"><span class="mdi mdi-check"></span></div>
            <div class="message">
                <button class="close" type="button" data-dismiss="alert" aria-label="Close">
                    <span class="mdi mdi-close" aria-hidden="true"></span></button>
                <strong>Ok!</strong> <?php echo $this->session->flashdata('eok'); ?>
            </div>
        </div>
    <?php endif ?>

    <?php if ($this->session->flashdata('eerror') <> '') : ?>
        <div class="alert alert-danger alert-dismissible" role="alert">
            <div class="icon"><span class="mdi mdi-close-circle-o"></span></div>
            <div class="message">
                <button class="close" type="button" data-dismiss="alert" aria-label="Close">
                    <span class="mdi mdi-close" aria-hidden="true"></span></button>
                <strong>Error!</strong> <?php $this->session->flashdata('eerror'); ?>
            </div>
        </div>
    <?php endif ?>

    <form class="form-horizontal group-border-dashed" method="post" data-parsley-namespace="data-parsley-">
        <input type="hidden" id="orden" name="orden" value="<?= $orden; ?>" readonly>        
        <div class="form-group row">
            <div class="col-sm-7">
                <h3 class="wizard-title">Detalle de envío</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <label><b>Tipo Producto</b></label>
                <select class="select2" name="tipo_producto" id="tipo_producto" onchange="cargarProducto(this.value);">
                <option value="0">Seleccione una opción..</option>
                    <?php foreach ($datosTipoProducto as $key): ?>
                        <option value="<?= $key->tipo_producto; ?>"><?= $key->nombre; ?></option>
                    <?php endforeach; ?>
                </select>              
            </div>
            <div class="col-lg-6">
                <label><b>Producto</b></label>
                <select class="select2" name="producto" id="producto">
                    <option value="0">Seleccione una opción..</option>
                </select>               
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <label><b>Tarifa</b></label>
                <input type="number" class="form-control" id="tarifa" name="tarifa">             
            </div>
            <div class="col-lg-6">
                <label><b>Valor declarado</b></label>
                <input type="number" class="form-control" id="valor_declarado" name="valor_declarado">                
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <label><b>Largo</b></label>
                <input type="number" class="form-control" id="largo" name="largo">                
            </div>
            <div class="col-lg-4">
                <label><b>Ancho</b></label>
                <input type="number" class="form-control" id="ancho" name="ancho">                
            </div>
            <div class="col-lg-4">
                <label><b>Alto</b></label>
                <input type="number" class="form-control" id="alto" name="alto">                
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <label><b>Unidad</b></label>
                <input type="number" class="form-control">                
            </div>
            <div class="col-lg-4">
                <label><b>Peso</b></label>
                <input type="number" class="form-control" id="peso" name="peso">                
            </div>
            <div class="col-lg-4">
                <label><b>Peso volumetrico</b></label>
                <input type="number" class="form-control" id="peso_volumetrico" name="peso_volumetrico">                
            </div>
        </div>

        <br>
        <button class="btn btn-primary btn-space">Agregar</button>

        <div id="listaDetalle">
            <table class="table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Tarifa</th>
                        <th>Medidas</th>
                        <th>Peso Volumetrico</th>
                        <th>Peso</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
         
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="form-group row">
            <div class="col-sm-12">
                <button type="button" onclick="location.href='<?= site_url('neg/orden'); ?>'" class="btn btn-secondary btn-space">Cancelar</button>
                <?php if($orden > 0): ?>
                    <button class="btn btn-warning btn-space wizard-next" data-wizard="#wizard1"> Siguiente paso <span class="icon-class mdi mdi-arrow-right"></span></button>
                <?php endif; ?>
            </div>
        </div>
        

    </form>
</div>
<script src="<?= base_url('public/') ?>assets/lib/jquery/jquery.min.js" type="text/javascript"></script>
<script type="text/javascript">
    $(document).ready(function(){
        cargarProducto('<?= $tipo_producto; ?>');
    });    

    function cargarProducto(value) {
        let tipo_producto = '<?= $producto ?>';
        $.ajax({
            url: '<?= site_url('cla/productos/getProductos') ?>',
            method: "POST",
            dataType: "json",
            data: { tipo_producto: value },               
            success: function(data) {
                $('#producto').empty();
                App.ajaxLoader();
                if (data == 0) {
                    $("#producto").append('<option value>No existen registros que mostrar..</option>');
                } else {
                    $("#producto").append('<option value>Seleccione una opción..</option>');
                    data.forEach(function(datosOpcion) {
                        if (datosOpcion.producto == tipo_producto) {
                            $("#producto").append('<option value="' + datosOpcion.producto + '" selected>' + datosOpcion.nombre + '</option>');
                        } else {
                            $("#producto").append('<option value="' + datosOpcion.producto + '">' + datosOpcion.nombre + '</option>');
                        }
                    });
                }
            }
        });
    }
</script>