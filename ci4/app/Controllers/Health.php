<?php

namespace App\Controllers;

/**
 * Página de salud. Pública (sin Auth). CI3 sigue vivo.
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
            $database = 'unavailable';
        }

        return $this->response->setJSON([
            'app'           => 'seleste-express-ci4',
            'stage'         => 'E2',
            'ci3'           => 'still-live',
            'ui'            => 'beagle',
            'database'      => $database,
            'database_name' => 'selesteexdb',
        ]);
    }
}
