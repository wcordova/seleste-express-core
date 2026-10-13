<div class="main-content container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-border-color card-border-color-primary">
                <div class="card-header">Bienvenido</div>
                <div class="card-body">
                    <p>Esta es la puerta CI4 (etapa <strong>E7</strong>). Personas, usuarios, roles, clasificadores, clientes, embarques y guías iniciadas ya están aquí. El PDF y el seguimiento siguen en CodeIgniter 3.</p>
                    <p>UI: tema <strong>Beagle</strong> + Bootstrap 4. No hay Material Design.</p>
                    <p>Hola, <?= esc((string) session('nombre')) ?>.</p>
                    <p><a class="btn btn-secondary" href="<?= esc(site_url('neg/orden'), 'attr') ?>">Ir a Guías</a>
                       <a class="btn btn-primary" href="<?= site_url('health') ?>">Salud</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
