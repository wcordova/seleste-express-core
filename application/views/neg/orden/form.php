<?php 

?>
<div class="main-content container-fluid">
    <div class="row wizard-row">
        <div class="col-md-12 fuelux">
            <div class="block-wizard">
                <div class="wizard wizard-ux" id="wizard1">
                    <div class="steps-container">
                        <ul class="steps">
                            <li class="active" data-step="1">Paso 1<span class="chevron"></span></li>
                            <li data-step="2">Paso 2<span class="chevron"></span></li>
                            <li data-step="3">Paso 3<span class="chevron"></span></li>
                        </ul>
                    </div>
                    <div class="actions">
                        <button class="btn btn-xs btn-prev btn-secondary" type="button"><i class="icon mdi mdi-chevron-left"></i> Anterior</button>
                        <button class="btn btn-xs btn-next btn-secondary" type="button" data-last="Finish">Siguiente<i class="icon mdi mdi-chevron-right"></i></button>
                    </div>
                    <div class="step-content">
                        <div class="step-pane active" data-step="1">
                           <?php $this->load->view('neg/orden/tags/principal', $info); ?> 
                        </div>
                        <div class="step-pane" data-step="2">
                            <?php $this->load->view('neg/orden/tags/detalle', $info, FALSE); ?>
                        </div>
                        <div class="step-pane" data-step="3">
                            <?php $this->load->view('neg/orden/tags/adicional', $info, FALSE); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?= base_url('public/') ?>assets/lib/jquery/jquery.min.js" type="text/javascript"></script>
<script type="text/javascript">
    $(document).ready(function(){
        //-initialize the javascript
        App.wizard();   
    });
</script>