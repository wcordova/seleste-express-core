<?php

declare(strict_types=1);

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        return view('layout/shell', [
            'title'    => 'Bienvenido',
            'menu'     => 'init',
            'sub_menu' => '',
            'view'     => 'dashboard/home',
        ]);
    }
}
