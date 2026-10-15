<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\DashboardService;

class Dashboard extends BaseController
{
    public function index()
    {
        $rol  = (int) session('rol');
        $data = ['puedeVer' => $rol === 1 || $rol === 4];

        if ($data['puedeVer']) {
            $hoy     = date('Y-m-d H:i:s');
            $valor   = $this->request->getGet('periodo');
            $periodo = DashboardService::periodo(is_string($valor) ? $valor : null, $hoy);
            $service = new DashboardService(db_connect());
            $data   += $service->resumen($rol === 1, $periodo, $hoy, (float) session('cambio'));
        }

        return view('layout/shell', [
            'title'      => 'Inicio',
            'menu'       => 'init',
            'sub_menu'   => '',
            'view'       => 'dashboard/home',
            'pageScript' => $data['puedeVer'] && $rol === 1 ? 'dashboard/home_js' : null,
            'data'       => $data,
        ]);
    }
}
