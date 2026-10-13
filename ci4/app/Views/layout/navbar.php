<?php $nombre = (string) session('nombre'); ?>
<nav class="navbar navbar-expand fixed-top be-top-header">
    <div class="container-fluid">
        <div class="be-navbar-header"><a class="navbar-brand" href="<?= site_url('dashboard') ?>"></a>
        </div>
        <div class="be-right-navbar">
            <ul class="nav navbar-nav float-right be-user-nav">
                <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button" aria-expanded="false"><img src="<?= esc(assets_url('img/avatar.png'), 'attr') ?>" alt="Avatar"><span class="user-name"><?= esc($nombre !== '' ? $nombre : 'Usuario') ?></span></a>
                    <div class="dropdown-menu" role="menu">
                        <div class="user-info">
                            <div class="user-name"><?= esc($nombre) ?></div>
                            <div class="user-position online">Activo</div>
                        </div><a class="dropdown-item" href="<?= site_url('logout') ?>"><span class="icon mdi mdi-power"></span>Salir</a>
                    </div>
                </li>
            </ul>
            <div class="page-title"><span>Dashboard</span></div>
            <ul class="nav navbar-nav float-right be-icons-nav">
                <li class="nav-item dropdown"><a class="nav-link be-toggle-right-sidebar" href="#" role="button" aria-expanded="false"><span class="icon mdi mdi-settings"></span></a></li>
            </ul>
        </div>
    </div>
</nav>
