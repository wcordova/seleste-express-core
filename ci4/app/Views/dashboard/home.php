<div class="main-content container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-border-color card-border-color-primary">
                <div class="card-header">Bienvenido</div>
                <div class="card-body">
                    <p>Esta es la puerta CI4 (etapa <strong>E10</strong>). El seguimiento, los consolidados y el PDF de la guía ya están aquí. El tipo de cambio sigue leyendo la última fila, sin consultar Banguat.</p>
                    <p>UI: tema <strong>Beagle</strong> + Bootstrap 4. No hay Material Design.</p>
                    <p>Hola, <?= esc((string) session('nombre')) ?>.</p>
                    <p><a class="btn btn-secondary" href="<?= esc(site_url('neg/orden'), 'attr') ?>">Ir a Guías</a>
                       <a class="btn btn-primary" href="<?= site_url('health') ?>">Salud</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
