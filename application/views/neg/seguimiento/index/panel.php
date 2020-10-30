<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">Listado de Ordenes</div>
            <div class="tab-container">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item"><a class="nav-link active" href="#completadas" data-toggle="tab" role="tab">Completadas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#enviadas" data-toggle="tab" role="tab">Enviadas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#recibidas" data-toggle="tab" role="tab">Recibidas</a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="completadas" role="tabpanel">
                        <?php $this->load->view('neg/seguimiento/index/pendientes', $pendiente); ?>
                    </div>
                    <div class="tab-pane" id="enviadas" role="tabpanel">
                        <?php $this->load->view('neg/seguimiento/index/enviados', $enviado); ?>
                    </div>
                    <div class="tab-pane" id="recibidas" role="tabpanel">
                        <?php $this->load->view('neg/seguimiento/index/recibidos', $recibido); ?>
                    </div>
                </div>
            </div>
        </div>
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
                window.location.href = '<?= site_url('neg/Seguimiento') ?>';
            }
        });
    }
</script>