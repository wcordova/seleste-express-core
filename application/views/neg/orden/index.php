<div class="card card-table">
    <div class="card-header">Listado de Ordenes <button class="btn btn-space btn-primary mdi mdi-collection-plus" onclick="location.href='<?= site_url('neg/orden/form'); ?>'"> Nueva Órden</button>
    </div>
    <div class="card-body">
        <table id="" class="table table-striped table-hover table-fw-widget table3">
            <thead>
                <tr>
                    <th>No. Orden</th>
                    <th>Origen</th>
                    <th>De</th>
                    <th>Destino</th>
                    <th>A</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultados as $row): 
                    $ciudad_destino = $this->Model_ciudades->getData($row->ciudad_destino);
                    $ciudad_origen = $this->Model_ciudades->getData($row->ciudad_origen);
                    $cliente_origen = $this->Model_cliente->getData($row->cliente_origen);
                    $cliente_destino = $this->Model_cliente->getData($row->cliente_destino);
                ?>
                   <tr>
                        <th style="width:8%"><?= $row->orden; ?></th>
                        <th>
                            <?= $row->origen.' - '.$ciudad_origen->nombre; ?>
                        </th>
                        <th>
                            <?= $cliente_origen->nombres.' '.$cliente_origen->apellidos; ?>
                        </th>
                        <th>
                            <?= $row->destino.' - '.$ciudad_destino->nombre; ?>
                        </th>
                        <th>
                            <?= $cliente_destino->nombres.' '.$cliente_destino->apellidos; ?>
                        </th>
                        <td class="actions">
                            <a class="icon" href="<?= site_url('neg/orden/form/'.$row->orden); ?>"><i class="mdi mdi-edit"></i></a>                          
                        </td>
                   </tr>
               <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>