<?php
$nombre = (string) session('nombre');
$titulo = (string) ($title ?? '');
?>
<nav class="navbar navbar-expand fixed-top be-top-header">
    <div class="container-fluid">
        <div class="be-navbar-header">
            <a class="navbar-brand seleste-brand" href="<?= site_url('dashboard') ?>" title="SelesteExpress">
                <img class="seleste-brand-mark" src="<?= esc(assets_url('img/logo-seleste.png'), 'attr') ?>" alt="" width="34" height="34">
                <span class="seleste-brand-name">Seleste<strong>Express</strong></span>
            </a>
            <a class="be-toggle-left-sidebar" href="#" role="button" title="Mostrar/ocultar menú" aria-label="Mostrar u ocultar el menú lateral"><span class="icon mdi mdi-menu"></span></a>
        </div>
        <div class="be-right-navbar">
            <ul class="nav navbar-nav float-end be-user-nav">
                <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false"><img src="<?= esc(assets_url('img/avatar.png'), 'attr') ?>" alt="Avatar"><span class="user-name"><?= esc($nombre !== '' ? $nombre : 'Usuario') ?></span></a>
                    <div class="dropdown-menu" role="menu">
                        <div class="user-info">
                            <div class="user-name"><?= esc($nombre) ?></div>
                            <div class="user-position online">Activo</div>
                        </div><a class="dropdown-item" href="<?= site_url('logout') ?>"><span class="icon mdi mdi-power"></span>Salir</a>
                    </div>
                </li>
            </ul>
            <div class="page-title"><span><?= esc($titulo !== '' ? $titulo : 'Inicio') ?></span></div>
            <ul class="nav navbar-nav float-end be-icons-nav">
                <li class="nav-item dropdown"><a class="nav-link be-toggle-right-sidebar" href="#" role="button" aria-expanded="false"><span class="icon mdi mdi-settings"></span></a></li>
            </ul>
        </div>
    </div>
</nav>
