<?php
$rol      = (int) session('rol');
$menu     = $menu ?? '';
$sub_menu = $sub_menu ?? '';
?>
<div class="be-left-sidebar">
    <div class="left-sidebar-wrapper"><a class="left-sidebar-toggle" href="#">Dashboard</a>
        <div class="left-sidebar-spacer">
            <div class="left-sidebar-scroll">
                <div class="left-sidebar-content">
                    <ul class="sidebar-elements">
                        <li class="divider">Menu </li>
                        <li class="<?= $menu === 'init' ? 'active' : '' ?>"><a href="<?= site_url('dashboard') ?>"><i class="icon mdi mdi-home"></i><span>Inicio</span></a>
                        </li>
                        <?php if ($rol === 1): ?>
                            <li class="parent <?= $menu === 'core' ? 'active' : '' ?>"><a href="#"><i class="icon mdi mdi-face"></i><span>Core</span></a>
                                <ul class="sub-menu">
                                    <li class="<?= $sub_menu === 'per' ? 'active' : '' ?>"><a href="<?= esc(site_url('core/personas'), 'attr') ?>">Personas</a></li>
                                    <li class="<?= $sub_menu === 'user' ? 'active' : '' ?>"><a href="<?= esc(site_url('core/usuarios'), 'attr') ?>">Usuarios</a></li>
                                    <li class="<?= $sub_menu === 'rol' ? 'active' : '' ?>"><a href="<?= esc(site_url('core/roles'), 'attr') ?>">Roles</a></li>
                                    <li class="<?= $sub_menu === 'cliente' ? 'active' : '' ?>"><a href="<?= esc(site_url('core/cliente'), 'attr') ?>">Clientes</a></li>
                                </ul>
                            </li>
                            <li class="parent <?= $menu === 'cla' ? 'active' : '' ?>"><a href="#"><i class="icon mdi mdi-assignment-o"></i><span>Clasificadores</span></a>
                                <ul class="sub-menu">
                                    <li class="<?= $sub_menu === 'tipoProd' ? 'active' : '' ?>"><a href="<?= esc(site_url('cla/tipo_producto'), 'attr') ?>">Tipo Productos</a></li>
                                    <li class="<?= $sub_menu === 'producto' ? 'active' : '' ?>"><a href="<?= esc(site_url('cla/productos'), 'attr') ?>">Productos</a></li>
                                    <li class="<?= $sub_menu === 'pais' ? 'active' : '' ?>"><a href="<?= esc(site_url('cla/paises'), 'attr') ?>">Destinos</a></li>
                                    <li class="<?= $sub_menu === 'tarifa' ? 'active' : '' ?>"><a href="<?= esc(site_url('cla/tarifas'), 'attr') ?>">Tarifas</a></li>
                                </ul>
                            </li>
                            <li class="parent <?= $menu === 'neg' ? 'active' : '' ?>"><a href="#"><i class="icon mdi mdi-folder"></i><span>Negocio</span></a>
                                <ul class="sub-menu">
                                    <li class="<?= $sub_menu === 'emb' ? 'active' : '' ?>"><a href="<?= esc(site_url('neg/embarque'), 'attr') ?>">Embarque</a></li>
                                </ul>
                            </li>
                        <?php endif; ?>
                        <li class="parent <?= $menu === 'ord' ? 'active' : '' ?>"><a href="#"><i class="icon mdi mdi-folder"></i><span>Guías</span></a>
                            <ul class="sub-menu">
                                <?php if ($rol === 1): ?>
                                    <li class="<?= $sub_menu === 'orden' ? 'active' : '' ?>"><a href="<?= esc(site_url('neg/orden'), 'attr') ?>">Iniciadas</a></li>
                                    <li class="<?= $sub_menu === 'seg' ? 'active' : '' ?>"><a href="<?= esc(site_url('neg/seguimiento/pendientes'), 'attr') ?>">Pendientes</a></li>
                                <?php endif; ?>
                                <?php if ($rol === 4 || $rol === 1): ?>
                                    <li class="<?= $sub_menu === 'env' ? 'active' : '' ?>"><a href="<?= esc(site_url('neg/seguimiento/enviadas'), 'attr') ?>">En ruta</a></li>
                                    <li class="<?= $sub_menu === 'rec' ? 'active' : '' ?>"><a href="<?= esc(site_url('neg/seguimiento/recibidas'), 'attr') ?>">Recibidas</a></li>
                                <?php endif; ?>
                            </ul>
                        </li>
                        <li class="parent <?= $menu === 'con' ? 'active' : '' ?>"><a href="#"><i class="icon mdi mdi-folder-star"></i><span>Consolidados</span></a>
                            <ul class="sub-menu">
                            <?php if ($rol === 1): ?>
                                <li class="<?= $sub_menu === 'init' ? 'active' : '' ?>"><a href="<?= esc(site_url('neg/seguimiento/consolidadoInicializado'), 'attr') ?>">Inicializados</a></li>
                                <li class="<?= $sub_menu === 'sen' ? 'active' : '' ?>"><a href="<?= esc(site_url('neg/seguimiento/consolidadoEnviado'), 'attr') ?>">Enviados</a></li>
                            <?php endif; ?>
                            <?php if ($rol === 4 || $rol === 1): ?>
                                <li class="<?= $sub_menu === 'desc' ? 'active' : '' ?>"><a href="<?= esc(site_url('neg/seguimiento/consolidadoRecibido'), 'attr') ?>">En ruta</a></li>
                                <li class="<?= $sub_menu === 'desf' ? 'active' : '' ?>"><a href="<?= esc(site_url('neg/seguimiento/consolidadoDesconsolidar'), 'attr') ?>">Desconsolidar</a></li>
                            <?php endif; ?>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="progress-widget">
            <div class="progress-data"><span class="progress-value">E9</span><span class="name">Consolidados CI4</span></div>
            <div class="progress">
                <div class="progress-bar progress-bar-primary" style="width: 20%;"></div>
            </div>
        </div>
    </div>
</div>
