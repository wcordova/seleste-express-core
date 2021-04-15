<div class="card card-table">
    <div class="card-header">
        Consolidados <button class="btn btn-space btn-primary mdi mdi-collection-plus" onclick="location.href='<?= site_url('neg/seguimiento/createConsolidado'); ?>'"> Crear Consolidado</button>
        <div class="row">
            <div class="col-xs-2">
                <input type="text" class="form-control" placeholder="Enviar">
            </div>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover table-fw-widget table3">
            <thead>
                <tr>
                    <th>No. Orden</th>
                    <th>Origen</th>
                    <th>De</th>
                    <th>Destino</th>
                    <th>A</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                
            </tbody>
        </table>
    </div>
</div>
<script type="text/javascript">
    function cambiarEstadoOrden(orden, estado, regresa = 0) {
        $.ajax({
            url: '<?= site_url('neg/Seguimiento/cambiarEstadoOrden') ?>',
            method: "POST",
            data: {
                orden: orden,
                estado: estado,
                regresa: regresa
            },
            success: function(data) {
                window.location.href = '<?= site_url('neg/Seguimiento/consolidados') ?>';
            }
        });
    }
   
</script>