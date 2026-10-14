<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\ApiController;

class Embarques extends ApiController
{
    public function index()
    {
        $raw = $this->request->getGet('estado');
        $estado = null;
        if ($raw !== null && $raw !== '') {
            if ($raw !== '0' && $raw !== '1' && $raw !== 0 && $raw !== 1) {
                return $this->fail('El estado debe ser 0 (abierto) o 1 (cerrado).', 400, [
                    'estado' => 'El estado debe ser 0 (abierto) o 1 (cerrado).',
                ]);
            }
            $estado = (int) $raw;
        }

        [$page, $per] = $this->pagina();
        $lista        = service('embarques')->listar($estado, $page, $per);
        $data         = [];
        foreach ($lista['rows'] as $row) {
            $data[] = $this->fila($row);
        }

        return $this->ok($data, $this->meta($page, $per, $lista['total']));
    }

    public function create()
    {
        $input  = $this->input();
        $result = service('embarques')->crear((string) ($input['descripcion'] ?? ''), $this->actor());
        $error  = $this->desdeResultado($result);
        if ($error !== null) {
            return $error;
        }

        $row = service('embarques')->ficha((int) $result->data);

        return $this->ok($row !== null ? $this->fila($row) : ['embarque' => (int) $result->data], null, 201);
    }

    public function update($id = 0)
    {
        $input  = $this->input();
        $result = service('embarques')->actualizar((int) $id, (string) ($input['descripcion'] ?? ''), $this->actor());
        $error  = $this->desdeResultado($result);
        if ($error !== null) {
            return $error;
        }

        $row = service('embarques')->ficha((int) $id);

        return $this->ok($row !== null ? $this->fila($row) : ['embarque' => (int) $id]);
    }

    public function cerrar($id = 0)
    {
        $result = service('embarques')->cerrar((int) $id, $this->actor());
        $error  = $this->desdeResultado($result);
        if ($error !== null) {
            return $error;
        }

        $row = service('embarques')->ficha((int) $id);

        return $this->ok($row !== null ? $this->fila($row) : ['embarque' => (int) $id]);
    }

    /**
     * @return array<string, int|string|null>
     */
    private function fila(object $row): array
    {
        return [
            'embarque'          => (int) $row->embarque,
            'descripcion'       => (string) ($row->descripcion ?? ''),
            'estado'            => (int) $row->estado,
            'usuario'           => isset($row->usuario) ? (string) ($row->usuario ?? '') : null,
            'cant_consolidados' => (int) ($row->cant_consolidados ?? 0),
            'cant_ordenes'      => (int) ($row->cant_ordenes ?? 0),
        ];
    }
}
