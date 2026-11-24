<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('health', 'Health::index');

$routes->get('api/docs', 'Api\Docs::ui');
$routes->get('api/openapi.yaml', 'Api\Docs::spec');

$routes->group('api/v1', static function (RouteCollection $routes): void {
    $routes->post('auth/login', 'Api\V1\Auth::login');

    $routes->group('', ['filter' => 'apiauth'], static function (RouteCollection $routes): void {
        $routes->post('auth/logout', 'Api\V1\Auth::logout');
        $routes->get('auth/me', 'Api\V1\Auth::me');

        $routes->group('', ['filter' => 'apirole:guias'], static function (RouteCollection $routes): void {
            $routes->get('dashboard', 'Api\V1\Dashboard::index');
            $routes->get('ciudades', 'Api\V1\Catalogos::ciudades');
            $routes->get('tipos-producto', 'Api\V1\Catalogos::tiposProducto');
            $routes->get('productos', 'Api\V1\Catalogos::productos');
            $routes->get('tarifa/(:num)/(:alpha)', 'Api\V1\Catalogos::tarifa/$1/$2');
            $routes->get('tipo-cambio', 'Api\V1\Catalogos::tipoCambio');

            $routes->get('clientes', 'Api\V1\Clientes::index');
            $routes->get('clientes/(:num)', 'Api\V1\Clientes::show/$1');
            $routes->post('clientes', 'Api\V1\Clientes::create');
            $routes->put('clientes/(:num)', 'Api\V1\Clientes::update/$1');

            $routes->get('embarques', 'Api\V1\Embarques::index');
            $routes->post('embarques', 'Api\V1\Embarques::create', ['filter' => 'apirole:admin']);
            $routes->put('embarques/(:num)', 'Api\V1\Embarques::update/$1', ['filter' => 'apirole:admin']);
            $routes->post('embarques/(:num)/cerrar', 'Api\V1\Embarques::cerrar/$1', ['filter' => 'apirole:admin']);

            $routes->get('ordenes', 'Api\V1\Ordenes::index');
            $routes->get('ordenes/(:num)', 'Api\V1\Ordenes::show/$1');
            $routes->post('ordenes', 'Api\V1\Ordenes::create');
            $routes->put('ordenes/(:num)', 'Api\V1\Ordenes::update/$1');
            $routes->post('ordenes/(:num)/items', 'Api\V1\Ordenes::crearItem/$1');
            $routes->put('ordenes/(:num)/items/(:num)', 'Api\V1\Ordenes::actualizarItem/$1/$2');
            $routes->delete('ordenes/(:num)/items/(:num)', 'Api\V1\Ordenes::eliminarItem/$1/$2');
            $routes->post('ordenes/(:num)/completar', 'Api\V1\Ordenes::completar/$1');
            $routes->post('ordenes/(:num)/cancelar', 'Api\V1\Ordenes::cancelar/$1');
            $routes->get('ordenes/(:num)/pdf', 'Api\V1\Ordenes::pdf/$1');
        });
    });
});

$routes->group('', ['filter' => 'guest'], static function (RouteCollection $routes): void {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::attempt');
});

$routes->get('logout', 'Auth::logout', ['filter' => 'auth']);
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('/', 'Home::index');

$routes->group('core', ['filter' => ['auth', 'role:admin']], static function (RouteCollection $routes): void {
    $routes->get('personas', 'Core\Personas::index');
    $routes->get('personas/form', 'Core\Personas::form');
    $routes->get('personas/form/(:num)', 'Core\Personas::form/$1');
    $routes->post('personas', 'Core\Personas::create');
    $routes->post('personas/(:num)', 'Core\Personas::update/$1');

    $routes->get('roles', 'Core\Roles::index');
    $routes->get('roles/form', 'Core\Roles::form');
    $routes->get('roles/form/(:num)', 'Core\Roles::form/$1');
    $routes->post('roles', 'Core\Roles::create');
    $routes->post('roles/(:num)', 'Core\Roles::update/$1');

    $routes->get('usuarios', 'Core\Usuarios::index');
    $routes->get('usuarios/form', 'Core\Usuarios::form');
    $routes->get('usuarios/form/(:num)', 'Core\Usuarios::form/$1');
    $routes->post('usuarios', 'Core\Usuarios::create');
    $routes->post('usuarios/(:num)', 'Core\Usuarios::update/$1');

    $routes->get('cliente', 'Core\Cliente::index');
    $routes->get('cliente/form', 'Core\Cliente::form');
    $routes->get('cliente/form/(:num)', 'Core\Cliente::form/$1');
    $routes->post('cliente', 'Core\Cliente::create');
    $routes->post('cliente/(:num)', 'Core\Cliente::update/$1');
});

$routes->group('cla', ['filter' => ['auth', 'role:admin']], static function (RouteCollection $routes): void {
    $routes->get('tipo_producto', 'Cla\TipoProducto::index');
    $routes->get('tipo_producto/form', 'Cla\TipoProducto::form');
    $routes->get('tipo_producto/form/(:num)', 'Cla\TipoProducto::form/$1');
    $routes->post('tipo_producto', 'Cla\TipoProducto::create');
    $routes->post('tipo_producto/(:num)', 'Cla\TipoProducto::update/$1');

    $routes->get('productos/tipo/(:num)', 'Cla\Productos::porTipo/$1');
    $routes->get('productos', 'Cla\Productos::index');
    $routes->get('productos/form', 'Cla\Productos::form');
    $routes->get('productos/form/(:num)', 'Cla\Productos::form/$1');
    $routes->post('productos', 'Cla\Productos::create');
    $routes->post('productos/(:num)', 'Cla\Productos::update/$1');

    $routes->get('paises', 'Cla\Paises::index');
    $routes->get('paises/form', 'Cla\Paises::form');
    $routes->get('paises/form/(:alpha)', 'Cla\Paises::form/$1');
    $routes->post('paises', 'Cla\Paises::create');
    $routes->post('paises/(:alpha)', 'Cla\Paises::update/$1');

    $routes->get('ciudades/(:alpha)', 'Cla\Ciudades::porPais/$1');
    $routes->post('ciudades/(:num)/estado', 'Cla\Ciudades::estado/$1');

    $routes->get('tarifas', 'Cla\Tarifas::index');
    $routes->get('tarifas/form', 'Cla\Tarifas::form');
    $routes->get('tarifas/form/(:num)', 'Cla\Tarifas::form/$1');
    $routes->post('tarifas', 'Cla\Tarifas::create');
    $routes->post('tarifas/(:num)', 'Cla\Tarifas::update/$1');
});

$routes->group('neg', ['filter' => ['auth', 'role:admin']], static function (RouteCollection $routes): void {
    $routes->get('embarque', 'Neg\Embarque::index');
    $routes->get('embarque/form', 'Neg\Embarque::form');
    $routes->get('embarque/form/(:num)', 'Neg\Embarque::form/$1');
    $routes->post('embarque', 'Neg\Embarque::create');
    $routes->post('embarque/(:num)', 'Neg\Embarque::update/$1');

    $routes->get('orden', 'Neg\Orden::index');
    $routes->get('orden/completadas', 'Neg\Orden::completadas');
    $routes->get('orden/form', 'Neg\Orden::form');
    $routes->get('orden/form/(:num)', 'Neg\Orden::form/$1');
    $routes->get('orden/clientes', 'Neg\Orden::clientes');
    $routes->get('orden/tarifa/(:num)/(:alpha)', 'Neg\Orden::tarifa/$1/$2');
    $routes->post('orden/tipo-producto', 'Neg\Orden::crearTipoProducto');
    $routes->post('orden', 'Neg\Orden::create');
    $routes->post('orden/(:num)', 'Neg\Orden::update/$1');
    $routes->post('orden/(:num)/detalle', 'Neg\Orden::guardarDetalle/$1');
    $routes->post('orden/(:num)/detalle/(:num)', 'Neg\Orden::guardarDetalle/$1/$2');
    $routes->post('orden/(:num)/detalle/(:num)/eliminar', 'Neg\Orden::eliminarDetalle/$1/$2');
    $routes->post('orden/(:num)/completar', 'Neg\Orden::completar/$1');
    $routes->post('orden/(:num)/cancelar', 'Neg\Orden::cancelar/$1');

    $routes->get('seguimiento/pendientes', 'Neg\Seguimiento::pendientes');
    $routes->get('seguimiento/consolidadoInicializado', 'Neg\Consolidado::inicializados');
    $routes->get('seguimiento/consolidadoEnviado', 'Neg\Consolidado::enviados');
    $routes->post('seguimiento/consolidado', 'Neg\Consolidado::crear');
    $routes->get('seguimiento/consolidado/(:num)', 'Neg\Consolidado::form/$1');
    $routes->post('seguimiento/consolidado/(:num)', 'Neg\Consolidado::actualizar/$1');
    $routes->post('seguimiento/consolidado/(:num)/asignar', 'Neg\Consolidado::asignar/$1');
    $routes->post('seguimiento/consolidado/(:num)/quitar', 'Neg\Consolidado::quitar/$1');
    $routes->post('seguimiento/consolidado/(:num)/madre', 'Neg\Consolidado::madre/$1');

    $routes->get('reportes/printOrden/(:num)', 'Neg\Reporte::orden/$1');
    $routes->get('reportes/printOrden/(:num)/(:num)', 'Neg\Reporte::orden/$1/$2');
});

$routes->group('neg', ['filter' => ['auth', 'role:guias']], static function (RouteCollection $routes): void {
    $routes->get('seguimiento/enviadas', 'Neg\Seguimiento::enviadas');
    $routes->get('seguimiento/recibidas', 'Neg\Seguimiento::recibidas');
    $routes->post('seguimiento/estado', 'Neg\Seguimiento::estado');
    $routes->get('seguimiento/consolidadoRecibido', 'Neg\Consolidado::enRuta');
    $routes->get('seguimiento/consolidadoDesconsolidar', 'Neg\Consolidado::desconsolidarLista');
    $routes->get('seguimiento/consolidado/(:num)/validar', 'Neg\Consolidado::validar/$1');
    $routes->post('seguimiento/consolidado/(:num)/desconsolidar', 'Neg\Consolidado::desconsolidar/$1');
    $routes->post('seguimiento/consolidado/(:num)/cerrar', 'Neg\Consolidado::cerrar/$1');
    $routes->post('seguimiento/consolidado/estado', 'Neg\Consolidado::estado');
});
