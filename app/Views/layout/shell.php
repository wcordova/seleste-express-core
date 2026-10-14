<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" href="<?= esc(assets_url('img/logo-fav.png'), 'attr') ?>">
        <title>Seleste Express | <?= esc($title ?? '') ?></title>
        <?= view('layout/header_css') ?>
    </head>
    <body>
        <div class="be-wrapper be-fixed-sidebar">
            <?= view('layout/navbar') ?>
            <?= view('layout/menu', ['menu' => $menu ?? '', 'sub_menu' => $sub_menu ?? '']) ?>
            <div class="be-content">
                <?php if (! empty($view)): ?>
                    <?= view($view, $data ?? []) ?>
                <?php endif ?>
            </div>
            <?= view('layout/sidebar') ?>
        </div>
        <?= view('layout/footer_js') ?>
        <?php if (! empty($pageScript)): ?>
            <?= view($pageScript, $data ?? []) ?>
        <?php endif ?>
    </body>
</html>
