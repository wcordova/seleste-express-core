<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/svg+xml" href="<?= esc(assets_url('img/logo-seleste.svg'), 'attr') ?>">
        <title>Seleste Express | <?= esc($title ?? '') ?></title>
        <?= view('layout/header_css') ?>
    </head>
    <body>
        <div class="be-wrapper be-fixed-sidebar be-collapsible-sidebar be-collapsible-sidebar-hide-logo">
            <script>
                if (window.localStorage && localStorage.getItem('seleste.sidebar') === 'collapsed') {
                    document.currentScript.parentNode.classList.add('be-collapsible-sidebar-collapsed');
                }
            </script>
            <?= view('layout/navbar', ['title' => $title ?? '']) ?>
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
