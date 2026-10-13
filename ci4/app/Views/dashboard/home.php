<div class="main-content container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-border-color card-border-color-primary">
                <div class="card-header">Bienvenido</div>
                <div class="card-body">
                    <p>Esta es la puerta CI4 (etapa <strong>E4</strong>). Personas, usuarios, roles y clasificadores ya están aquí. Clientes, embarques, guías y PDF siguen en CodeIgniter 3.</p>
                    <p>UI: tema <strong>Beagle</strong> + Bootstrap 4. No hay Material Design.</p>
                    <p>Hola, <?= esc((string) session('nombre')) ?>.</p>
                    <p><a class="btn btn-secondary" href="<?= esc(ci3_url('neg/orden'), 'attr') ?>">Ir a Guías (CI3)</a>
                       <a class="btn btn-primary" href="<?= site_url('health') ?>">Salud</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
