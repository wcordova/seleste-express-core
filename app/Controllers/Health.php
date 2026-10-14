<?php

namespace App\Controllers;

/**
 * Página de salud. Pública, sin sesión.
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
            'app'           => 'seleste-express',
            'ui'            => 'beagle',
            'database'      => $database,
            'database_name' => 'selesteexdb',
        ]);
    }
}
