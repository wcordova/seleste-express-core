<div class="main-content container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-border-color card-border-color-primary">
                <div class="card-header">Bienvenido</div>
                <div class="card-body">
                    <p>Hola, <?= esc((string) session('nombre')) ?>.</p>
                    <p><a class="btn btn-primary" href="<?= esc(site_url('neg/orden'), 'attr') ?>">Ir a Guías</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
