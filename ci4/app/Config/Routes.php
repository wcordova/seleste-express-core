<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('health', 'Health::index');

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
});
