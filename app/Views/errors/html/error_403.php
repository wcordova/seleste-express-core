<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleste Express | Sin permiso</title>
    <link rel="stylesheet" href="<?= esc(assets_url('css/app.css'), 'attr') ?>" type="text/css"/>
</head>
<body class="be-splash-screen">
    <div class="be-wrapper be-error be-login">
        <div class="be-content">
            <div class="main-content container-fluid">
                <div class="error-container">
                    <div class="error-number">403</div>
                    <div class="error-description">No tiene permiso para esta sección.</div>
                    <div class="error-goback-button">
                        <a class="btn btn-primary" href="<?= site_url('dashboard') ?>">Volver al inicio</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
