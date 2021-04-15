<?php 
$countInit = '<span class="badge badge-default float-right">'.count($this->Model_consolidado->getOrdenesList(array(0,1))).'</span>';
$countEnviados = '<span class="badge badge-primary float-right">'.count($this->Model_consolidado->getOrdenesList(array(2))).'</span>';
$countRecibidos = '<span class="badge badge-success float-right">'.count($this->Model_consolidado->getOrdenesList(array(3,4))).'</span>';
?>
<div class="card">
    <div class="card-header">Tabla de Consolidados</div>
    Consolidados <button class="btn btn-space btn-primary mdi mdi-collection-plus" onclick="location.href='<?= site_url('neg/seguimiento/createConsolidado'); ?>'"> Crear Consolidado</button>

    <div class="tab-container">
        <ul class="nav nav-tabs nav-tabs-success" role="tablist">
            <li class="nav-item"><a class="nav-link active" href="#home1" data-toggle="tab" role="tab">Iniciados <?= $countInit; ?></a></li>
            <li class="nav-item"><a class="nav-link" href="#profile1" data-toggle="tab" role="tab">Enviados <?= $countEnviados; ?></a></li>
            <li class="nav-item"><a class="nav-link" href="#messages1" data-toggle="tab" role="tab">Recibidos <?= $countRecibidos; ?></a></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane active" id="home1" role="tabpanel">
                <?php $this->load->view('neg/seguimiento/consolidado/tabInit', $consolidado); ?>
            </div>
            <div class="tab-pane" id="profile1" role="tabpanel">
                <?php $this->load->view('neg/seguimiento/consolidado/tabEnviado', $consolidado); ?>
            </div>
            <div class="tab-pane" id="messages1" role="tabpanel">
                <?php $this->load->view('neg/seguimiento/consolidado/tabRecibido', $consolidado); ?>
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
                window.location.href = '<?= site_url('neg/Seguimiento/consolidados') ?>';
            }
        });
    }
</script>