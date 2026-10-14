<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\ApiController;

class Clientes extends ApiController
{
    public function index()
    {
        [$page, $per] = $this->pagina();
        $lista        = service('clientes')->buscar(
            trim((string) $this->request->getGet('q')),
            strtoupper(trim((string) $this->request->getGet('pais'))),
            $page,
            $per,
        );

        $data = [];
        foreach ($lista['rows'] as $row) {
            $data[] = $this->fila($row);
        }

        return $this->ok($data, $this->meta($page, $per, $lista['total']));
    }

    public function show($id = 0)
    {
        $row = service('clientes')->ficha((int) $id);
        if ($row === null) {
            return $this->fail('El cliente no existe.', 404);
        }

        return $this->ok($this->fila($row, true));
    }

    public function create()
    {
        $result = service('clientes')->guardar(null, $this->input(), $this->actor());
        $error  = $this->desdeResultado($result);
        if ($error !== null) {
            return $error;
        }

        $row = service('clientes')->ficha((int) $result->data);

        return $this->ok($row !== null ? $this->fila($row, true) : ['cliente' => (int) $result->data], null, 201);
    }

    public function update($id = 0)
    {
        $result = service('clientes')->guardar((int) $id, $this->input(), $this->actor());
        $error  = $this->desdeResultado($result);
        if ($error !== null) {
            return $error;
        }

        $row = service('clientes')->ficha((int) $id);

        return $this->ok($row !== null ? $this->fila($row, true) : ['cliente' => (int) $id]);
    }

    /**
     * @return array<string, int|string|null>
     */
    private function fila(object $row, bool $nombresGeo = false): array
    {
        $data = [
            'cliente'       => (int) $row->cliente,
            'nombres'       => (string) $row->nombres,
            'apellidos'     => (string) $row->apellidos,
            'correo'        => $row->correo !== null ? (string) $row->correo : null,
            'telefono'      => $row->telefono !== null ? (string) $row->telefono : null,
            'pais'          => (string) $row->pais,
            'ciudad'        => (int) $row->ciudad,
            'direccion'     => (string) $row->direccion1,
            'codigo_postal' => isset($row->codigo_postal) && $row->codigo_postal !== null ? (string) $row->codigo_postal : null,
            'cui'           => isset($row->cui) && $row->cui !== null ? (string) $row->cui : null,
            'nit'           => isset($row->nit) && $row->nit !== null ? (string) $row->nit : null,
            'inactivo'      => (int) ($row->inactivo ?? 0),
        ];

        if ($nombresGeo) {
            $data['pais_nombre']   = isset($row->pais_nombre) ? (string) $row->pais_nombre : null;
            $data['ciudad_nombre'] = isset($row->ciudad_nombre) ? (string) $row->ciudad_nombre : null;
        }

        return $data;
    }
}
