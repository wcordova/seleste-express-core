<div class="be-left-sidebar">
    <div class="left-sidebar-wrapper"><a class="left-sidebar-toggle" href="#">Dashboard</a>
        <div class="left-sidebar-spacer">
            <div class="left-sidebar-scroll">
                <div class="left-sidebar-content">
                    <ul class="sidebar-elements">
                        <li class="divider">Menu </li>
                        <li class="<?php if(!empty($menu) && $menu == 'init'){ echo "active"; } ?>"><a href="<?= site_url('Home/init/principal') ?>"><i class="icon mdi mdi-home"></i><span>Inicio</span></a>
                        </li>
                        <li class="parent <?php if(!empty($menu) && $menu == 'core'){ echo "active"; } ?>"><a href="#"><i class="icon mdi mdi-face"></i><span>Core</span></a>
                            <ul class="sub-menu">
                                <li class="<?php if(!empty($sub_menu) && $sub_menu == 'per'){ echo "active"; } ?>"><a href="<?= site_url('Core/personas') ?>">Personas</a>
                                </li>  
                                <li class="<?php if(!empty($sub_menu) && $sub_menu == 'user'){ echo "active"; } ?>"><a href="<?= site_url('Core/usuarios') ?>">Usuarios</a>
                                </li>  
                                <li class="<?php if(!empty($sub_menu) && $sub_menu == 'rol'){ echo "active"; } ?>"><a href="<?= site_url('Core/roles') ?>">Roles</a>
                                </li>                         
                            </ul>
                        </li>
                        <li class="parent <?php if(!empty($menu) && $menu == 'cla'){ echo "active"; } ?>"><a href="#"><i class="icon mdi mdi-assignment-o"></i><span>Clasificadores</span></a>
                            <ul class="sub-menu">
                                <li class="<?php if(!empty($sub_menu) && $sub_menu == 'tipoProd'){ echo "active"; } ?>"><a href="<?= site_url('Cla/tipo_producto') ?>">Tipo Productos</a>
                                </li>  
                                <li class="<?php if(!empty($sub_menu) && $sub_menu == 'producto'){ echo "active"; } ?>"><a href="<?= site_url('Cla/productos') ?>">Productos</a>
                                </li>
                                <li class="<?php if(!empty($sub_menu) && $sub_menu == 'pais'){ echo "active"; } ?>"><a href="<?= site_url('Cla/paises') ?>">Destinos</a>
                                </li> 
                                <li class="<?php if(!empty($sub_menu) && $sub_menu == 'tarifa'){ echo "active"; } ?>"><a href="<?= site_url('Cla/tarifas') ?>">Tarifas</a>
                                </li>                          
                            </ul>
                        </li>
                        <li class="parent <?php if(!empty($menu) && $menu == 'neg'){ echo "active"; } ?>"><a href="#"><i class="icon mdi mdi-chart-donut"></i><span>Negocio</span></a>
                            <ul class="sub-menu">
                                <li class="<?php if(!empty($sub_menu) && $sub_menu == 'env'){ echo "active"; } ?>"><a href="#">Envíos</a>
                                </li>
                                <li class="<?php if(!empty($sub_menu) && $sub_menu == 'seg'){ echo "active"; } ?>"><a href="#">Seguimiento</a>
                                </li>
                                <li class="<?php if(!empty($sub_menu) && $sub_menu == 'his'){ echo "active"; } ?>"><a href="#">Historial</a>
                                </li>
                                <li class="<?php if(!empty($sub_menu) && $sub_menu == 'rep'){ echo "active"; } ?>"><a href="#">Reportes</a>
                                </li>                            
                            </ul>
                        </li>

                        <li><a href="#"><i class="icon mdi mdi-book"></i><span>Documentation</span></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="progress-widget">
            <div class="progress-data"><span class="progress-value">2%</span><span class="name">Construcción..</span></div>
            <div class="progress">
                <div class="progress-bar progress-bar-primary" style="width: 2%;"></div>
            </div>
        </div>
    </div>
</div>