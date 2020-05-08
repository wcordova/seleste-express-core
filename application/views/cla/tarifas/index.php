<div class="">
    <div class="card-header">Listado de tarifas <button class="btn btn-space btn-primary mdi mdi-collection-plus" onclick="location.href='<?= site_url('Cla/tarifas/form'); ?>'"> Agregar</button>
    </div>
    <div class="main-content container-fluid">
        <div class="tab-container">
            <ul class="nav nav-tabs nav-tabs-classic" role="tablist">
                <?php foreach ($paises as $pais) : ?>
                    <li class="nav-item"><a class="nav-link <?php if ($pais->pais == 'US') { echo "active"; } ?>" href="#<?= $pais->pais ?>" data-toggle="tab" role="tab"><?= $pais->pais ?></a></li>
                <?php endforeach; ?>
            </ul>
            <div class="tab-content">
                <?php foreach ($paises as $pais) : 
                        $resultados = $this->Model_tarifas->getDatosPorPais($pais->pais);
                ?>
                    <div class="tab-pane <?php if ($pais->pais == 'US') { echo "active";  } ?>" id="<?= $pais->pais ?>" role="tabpanel">
                        <h4><?= $pais->nombre ?></h4>
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>                                    
                                    <th style="width:17%;">Producto</th>
                                    <th style="width:20%;">Ciudad</th>
                                    <th style="width:15%;">Tarifas</th>
                                    <th style="width:20%;">Asociado</th>
                                    <th style="width:10%;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($resultados)):                                            
                                    foreach ($resultados as $result): 
                                        $ciudad = "Resto del país";
                                        if ($result->des_ciudad != null) {
                                            $ciudad = $result->des_ciudad;
                                        }   
                                        
                                        $porcentaje = ($result->monto_asociado / $result->monto) * 100;

                                    ?>
                                        <tr class="primary">                                            
                                            <td class="cell-detail"><span><?= $result->des_producto; ?></span><span class="cell-detail-description"><?= $result->des_tipo_producto; ?></span></td>
                                            <td class="cell-detail"><span><?= $ciudad; ?></span><span class="cell-detail-description"><?= $result->descripcion; ?></span></td>                                            
                                            <td class="cell-detail"><span><?= '$'.$result->monto; ?></span></td>
                                            <td class="milestone"><span class="completed"><?= $result->monto_asociado.' / '.$result->monto; ?></span><span class="version"><?= '$'.$result->monto_asociado; ?></span>
                                                <div class="progress">
                                                    <div class="progress-bar progress-bar-primary" style="width: <?= $porcentaje.'%;'; ?>"></div>
                                                </div>
                                            </td>
                                            <td class="actions">
                                                <a class="icon" href="<?= site_url('Cla/tarifas/form/' . $result->tarifa); ?>"><i class="mdi mdi-edit"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6">No existen datos</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>

                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>