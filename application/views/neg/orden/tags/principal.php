<?php 
    $departamentos = $this->Model_ciudades->cargarCuidades('GT');
    $ciudades = $this->Model_ciudades->cargarCuidades('US');

?>
<div class="container p-0">
    <form class="form-horizontal group-border-dashed" action="#" data-parsley-namespace="data-parsley-" data-parsley-validate="" novalidate="">
        <div class="form-group row">
            <div class="col-sm-7">
                <h3 class="wizard-title">Información de envío</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <h4>De</h4>

                <label><b>Nombres</b></label>
                <input class="form-control" type="text" id="de_nombres" name="de_nombres" placeholder="Ingrese los nombres">

                <label><b>Apellidos</b></label>
                <input class="form-control" type="text" id="de_apellidos" name="de_apellidos" placeholder="Ingrese los apellidos">
            
                <label><b>Departamento</b></label> <img width="16px" src="<?= base_url('public/') ?>img/gt.ico" alt="GT">
                <select class="select2" name="de_pais" id="de_pais" placeholder="">
                    <option value="0">Seleccione una opción..</option>
                    <?php foreach ($departamentos as $key): ?>
                        <option value="<?= $key->ciudad; ?>"><?= $key->nombre; ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Correo</label>
                <input class="form-control" type="email" id="de_correo" name="de_correo" required="" parsley-type="email" placeholder="Ingrese el e-mail">            

            </div>
            <div class="col-lg-6">
                <h4>A</h4>

                <label><b>Nombres</b></label>
                <input class="form-control" type="text" id="a_nombres" name="a_nombres" placeholder="Ingrese los nombres">

                <label><b>Apellidos</b></label>
                <input class="form-control" type="text" id="a_apellidos" name="a_apellidos" placeholder="Ingrese los apellidos">

                <label><b>Ciudad</b></label> <img width="16px" src="<?= base_url('public/') ?>img/us.ico" alt="USA">
                <select class="select2" name="a_pais" id="a_pais">
                    <option value="0">Seleccione una opción..</option>
                    <?php foreach ($ciudades as $key): ?>
                        <option value="<?= $key->ciudad; ?>"><?= $key->nombre; ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Correo</label>
                <input class="form-control" type="email" id="a_correo" name="a_correo" required="" parsley-type="email" placeholder="Ingrese el e-mail">

            </div>
        </div>

        <div class="form-group row">
            <div class="col-sm-12">
                <button class="btn btn-secondary btn-space">Cancelar</button>
                <button class="btn btn-primary btn-space wizard-next" data-wizard="#wizard1">Siguiente paso</button>
            </div>
        </div>

    </form>
</div>