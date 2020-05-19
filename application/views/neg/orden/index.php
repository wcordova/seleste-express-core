<div class="card card-table">
    <div class="card-header">Listado de Ordenes <button class="btn btn-space btn-primary mdi mdi-collection-plus" onclick="location.href='<?= site_url('neg/orden/form'); ?>'"> Nueva Órden</button>
    </div>
    <div class="card-body">
        <table id="" class="table table-striped table-hover table-fw-widget table3">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
               <?php foreach ($resultados as $key => $value): ?>
                   <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                   </tr>
               <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>