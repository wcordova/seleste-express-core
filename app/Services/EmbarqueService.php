<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\EmbarqueModel;

class EmbarqueService
{
    public function __construct(private readonly EmbarqueModel $embarques)
    {
    }

    /**
     * @return array{rows: list<object>, total: int}
     */
    public function listar(?int $estado, int $page, int $perPage): array
    {
        $rows  = $this->embarques->listado($estado);
        $total = count($rows);

        return [
            'rows'  => array_slice($rows, ($page - 1) * $perPage, $perPage),
            'total' => $total,
        ];
    }

    public function ficha(int $id): ?object
    {
        if ($id <= 0) {
            return null;
        }

        return $this->embarques->detalle($id);
    }

    public function crear(string $descripcion, int $actor): ServiceResult
    {
        $errores = $this->validar($descripcion);
        if ($errores !== []) {
            return ServiceResult::fail(InputRules::texto($errores), 422, $errores);
        }

        $id = $this->embarques->insert([
            'descripcion' => trim($descripcion),
            'estado'      => 0,
            'user_add'    => $actor,
        ], true);
        if ($id === false) {
            return ServiceResult::fail('Ocurrio un error al intentar crear el registro', 400);
        }

        return ServiceResult::ok((int) $id, 201);
    }

    public function actualizar(int $id, string $descripcion, int $actor): ServiceResult
    {
        if ($this->embarques->find($id) === null) {
            return ServiceResult::fail('El embarque no existe.', 404);
        }

        $errores = $this->validar($descripcion);
        if ($errores !== []) {
            return ServiceResult::fail(InputRules::texto($errores), 422, $errores);
        }

        $ok = $this->embarques->update($id, [
            'descripcion' => trim($descripcion),
            'user_update' => $actor,
            'date_update' => date('Y-m-d H:i:s'),
        ]);
        if ($ok === false) {
            return ServiceResult::fail('Ocurrio un error al intentar editar el registro', 400);
        }

        return ServiceResult::ok($id);
    }

    /**
     * estado 0 = iniciado (abierto), 1 = cerrado. Así está comentada la columna en la BD.
     */
    public function cerrar(int $id, int $actor): ServiceResult
    {
        $row = $this->embarques->find($id);
        if ($row === null) {
            return ServiceResult::fail('El embarque no existe.', 404);
        }

        if ((int) $row->estado !== 0) {
            return ServiceResult::fail('El embarque ya está cerrado.', 422, [
                'estado' => 'El embarque ya está cerrado.',
            ]);
        }

        $ok = $this->embarques->update($id, [
            'estado'      => 1,
            'user_update' => $actor,
            'date_update' => date('Y-m-d H:i:s'),
        ]);
        if ($ok === false) {
            return ServiceResult::fail('No se pudo cerrar el embarque.', 400);
        }

        return ServiceResult::ok($id);
    }

    /**
     * @return array<string, string>
     */
    private function validar(string $descripcion): array
    {
        return InputRules::errores([
            'descripcion' => [
                'rules'  => 'required|max_length[2000]',
                'errors' => [
                    'required'   => 'La descripción es obligatoria.',
                    'max_length' => 'La descripción admite hasta 2000 caracteres.',
                ],
            ],
        ], ['descripcion' => $descripcion]);
    }
}
