<?php

namespace App\Controllers;

/**
 * E1: página de salud. No hay pantallas de negocio ni Beagle todavía (eso es E2).
 * La app CI3 sigue siendo el front de operación.
 */
class Health extends BaseController
{
    public function index()
    {
        $database = 'unavailable';

        try {
            $db  = \Config\Database::connect();
            $row = $db->query('SELECT 1 AS ok')->getRow();
            if ($row !== null && (int) $row->ok === 1) {
                $database = 'ok';
            }
        } catch (\Throwable $e) {
            // Cuidado: no devolver el mensaje SQL (puede llevar host/usuario).
            $database = 'unavailable';
        }

        return $this->response->setJSON([
            'app'       => 'seleste-express-ci4',
            'stage'     => 'E1',
            'ci3'       => 'still-live',
            'ui'        => 'beagle-later-e2',
            'database'  => $database,
            'database_name' => 'selesteexdb',
        ]);
    }
}
