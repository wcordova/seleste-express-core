<?php

declare(strict_types=1);

namespace App\Controllers\Cla;

use App\Models\CiudadModel;
use App\Models\PaisModel;

class Ciudades extends ClaController
{
    public function porPais($pais)
    {
        $code = strtoupper(trim((string) $pais));
        if (model(PaisModel::class)->find($code) === null) {
            return $this->response->setJSON([]);
        }

        return $this->response->setJSON(model(CiudadModel::class)->activasPorPais($code));
    }

    public function estado($ciudad)
    {
        $id  = (int) $ciudad;
        $row = model(CiudadModel::class)->find($id);
        if ($row === null) {
            return $this->response->setStatusCode(404)->setJSON([
                'ok'   => false,
                'csrf' => csrf_hash(),
            ]);
        }

        $inactivo = (int) $row->inactivo === 0 ? 1 : 0;
        $ok       = model(CiudadModel::class)->update($id, [
            'inactivo'    => $inactivo,
            'user_update' => $this->actor(),
            'date_update' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'ok'       => $ok !== false,
            'inactivo' => $inactivo,
            'csrf'     => csrf_hash(),
        ]);
    }
}
