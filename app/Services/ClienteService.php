<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CiudadModel;
use App\Models\ClienteModel;
use App\Models\PaisModel;

class ClienteService
{
    public function __construct(
        private readonly ClienteModel $clientes,
        private readonly PaisModel $paises,
        private readonly CiudadModel $ciudades,
    ) {
    }

    /**
     * @return array{rows: list<object>, total: int}
     */
    public function buscar(string $q, string $pais, int $page, int $perPage): array
    {
        $total = $this->consulta($q, $pais)->countAllResults();
        $rows  = $this->consulta($q, $pais)
            ->orderBy('cliente', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResult();

        return ['rows' => $rows, 'total' => $total];
    }

    public function ficha(int $id): ?object
    {
        if ($id <= 0) {
            return null;
        }

        return $this->clientes->ficha($id);
    }

    /**
     * Clientes activos de una ciudad para el paso 1 de la orden.
     * Cada palabra de `$q` debe aparecer en nombres, apellidos, teléfono o NIT.
     *
     * @return list<array<string, int|string>>
     */
    public function buscarParaOrden(string $pais, int $ciudad, string $q): array
    {
        $filas = db_connect()->table('neg_cliente')
            ->select('cliente, nombres, apellidos, pais, ciudad, direccion1, telefono, correo, nit')
            ->where('inactivo', 0)
            ->where('pais', $pais)
            ->where('ciudad', $ciudad);

        foreach (preg_split('/\s+/', $q, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $palabra) {
            $filas->groupStart()
                ->like('nombres', $palabra)
                ->orLike('apellidos', $palabra)
                ->orLike('telefono', $palabra)
                ->orLike('nit', $palabra)
                ->groupEnd();
        }

        $out = [];
        foreach ($filas->orderBy('nombres', 'ASC')->orderBy('apellidos', 'ASC')->limit(50)->get()->getResult() as $fila) {
            $out[] = [
                'cliente'    => (int) $fila->cliente,
                'nombres'    => (string) $fila->nombres,
                'apellidos'  => (string) $fila->apellidos,
                'ciudad'     => (int) $fila->ciudad,
                'direccion1' => (string) $fila->direccion1,
                'telefono'   => (string) ($fila->telefono ?? ''),
                'correo'     => (string) ($fila->correo ?? ''),
                'nit'        => (string) ($fila->nit ?? ''),
            ];
        }

        return $out;
    }

    /**
     * Búsqueda del formulario web (nombres y apellidos por separado).
     *
     * @return list<array<string, int|string>>
     */
    public function buscarFormulario(string $nombres, string $apellidos, string $pais): array
    {
        $filas = db_connect()->table('neg_cliente')
            ->select('cliente, nombres, apellidos, pais, ciudad, direccion1, telefono, correo')
            ->where('inactivo', 0);

        if ($nombres !== '') {
            $filas->like('nombres', $nombres);
        }
        if ($apellidos !== '') {
            $filas->like('apellidos', $apellidos);
        }
        if ($pais !== '') {
            $filas->where('pais', $pais);
        }

        $out = [];
        foreach ($filas->orderBy('cliente', 'ASC')->limit(20)->get()->getResult() as $fila) {
            $out[] = [
                'cliente'    => (int) $fila->cliente,
                'nombres'    => (string) $fila->nombres,
                'apellidos'  => (string) $fila->apellidos,
                'ciudad'     => (int) $fila->ciudad,
                'direccion1' => (string) $fila->direccion1,
                'telefono'   => (string) ($fila->telefono ?? ''),
                'correo'     => (string) ($fila->correo ?? ''),
            ];
        }

        return $out;
    }

    /**
     * Alta o edición. $id null crea.
     *
     * @param array<string, mixed> $datos
     */
    public function guardar(?int $id, array $datos, int $actor): ServiceResult
    {
        if ($id !== null && $this->clientes->find($id) === null) {
            return ServiceResult::fail('El cliente no existe.', 404);
        }

        $errores = InputRules::errores($this->reglas(), $datos);
        if ($errores !== []) {
            return ServiceResult::fail(InputRules::texto($errores), 422, $errores);
        }

        $pais   = strtoupper(trim((string) ($datos['pais'] ?? '')));
        $ciudad = (int) ($datos['ciudad'] ?? 0);
        if ($this->paises->find($pais) === null) {
            return ServiceResult::fail('El país no existe.', 422, ['pais' => 'El país no existe.']);
        }

        $ciudadRow = $this->ciudades->find($ciudad);
        if ($ciudadRow === null || strtoupper((string) $ciudadRow->pais) !== $pais) {
            return ServiceResult::fail(
                'La ciudad no corresponde al país seleccionado.',
                422,
                ['ciudad' => 'La ciudad no corresponde al país seleccionado.']
            );
        }

        $nit = $this->vacio((string) ($datos['nit'] ?? ''));
        $ya  = $this->clientes->nitTomado((string) ($nit ?? ''), $id);
        if ($ya !== null) {
            $mensaje = 'Ya existe el cliente ' . $ya->nombres . ' ' . $ya->apellidos . ' con el mismo nit.';

            return ServiceResult::fail($mensaje, 422, ['nit' => $mensaje]);
        }

        $payload = [
            'nombres'       => trim((string) ($datos['nombres'] ?? '')),
            'apellidos'     => trim((string) ($datos['apellidos'] ?? '')),
            'correo'        => $this->vacio((string) ($datos['correo'] ?? '')),
            'direccion1'    => trim((string) ($datos['direccion'] ?? '')),
            'cui'           => $this->vacio((string) ($datos['cui'] ?? '')),
            'nit'           => $nit,
            'codigo_postal' => $this->vacio((string) ($datos['codigo_postal'] ?? '')),
            'telefono'      => $this->vacio((string) ($datos['telefono'] ?? '')),
            'pais'          => $pais,
            'ciudad'        => $ciudad,
            'inactivo'      => ! empty($datos['inactivo']) ? 1 : 0,
        ];

        if ($id === null) {
            $payload['user_add'] = $actor;
            $nuevo               = $this->clientes->insert($payload, true);
            if ($nuevo === false) {
                return ServiceResult::fail('Ocurrio un error al intentar crear el registro', 400);
            }

            return ServiceResult::ok((int) $nuevo, 201);
        }

        $payload['user_update'] = $actor;
        $payload['date_update'] = date('Y-m-d H:i:s');
        if ($this->clientes->update($id, $payload) === false) {
            return ServiceResult::fail('Ocurrio un error al intentar editar el registro', 400);
        }

        return ServiceResult::ok($id);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function reglas(): array
    {
        return [
            'nombres' => [
                'rules'  => 'required|max_length[45]',
                'errors' => [
                    'required'   => 'Los nombres son obligatorios.',
                    'max_length' => 'Los nombres admiten hasta 45 caracteres.',
                ],
            ],
            'apellidos' => [
                'rules'  => 'required|max_length[45]',
                'errors' => [
                    'required'   => 'Los apellidos son obligatorios.',
                    'max_length' => 'Los apellidos admiten hasta 45 caracteres.',
                ],
            ],
            'correo' => [
                'rules'  => 'permit_empty|valid_email|max_length[45]',
                'errors' => [
                    'valid_email' => 'El correo no es válido.',
                    'max_length'  => 'El correo admite hasta 45 caracteres.',
                ],
            ],
            'direccion' => [
                'rules'  => 'required|max_length[150]',
                'errors' => [
                    'required'   => 'La dirección es obligatoria.',
                    'max_length' => 'La dirección admite hasta 150 caracteres.',
                ],
            ],
            'cui'           => 'permit_empty|max_length[15]',
            'nit'           => 'permit_empty|max_length[15]',
            'codigo_postal' => 'permit_empty|max_length[8]',
            'telefono'      => 'permit_empty|max_length[18]',
            'pais'          => [
                'rules'  => 'required|regex_match[/^[A-Za-z]{2}$/]',
                'errors' => [
                    'required'    => 'El país es obligatorio.',
                    'regex_match' => 'El país debe ser un código de 2 letras.',
                ],
            ],
            'ciudad' => [
                'rules'  => 'required|is_natural_no_zero',
                'errors' => [
                    'required'           => 'La ciudad es obligatoria.',
                    'is_natural_no_zero' => 'La ciudad no es válida.',
                ],
            ],
        ];
    }

    private function vacio(string $valor): ?string
    {
        $valor = trim($valor);

        return $valor === '' ? null : $valor;
    }

    private function consulta(string $q, string $pais): \CodeIgniter\Database\BaseBuilder
    {
        $builder = db_connect()->table('neg_cliente')->where('inactivo', 0);
        if ($pais !== '') {
            $builder->where('pais', strtoupper($pais));
        }
        if ($q !== '') {
            $builder->groupStart()
                ->like('nombres', $q)
                ->orLike('apellidos', $q)
                ->orLike('nit', $q)
                ->groupEnd();
        }

        return $builder;
    }
}
