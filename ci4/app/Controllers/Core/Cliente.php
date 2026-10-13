<?php

declare(strict_types=1);

namespace App\Controllers\Core;

use App\Models\CiudadModel;
use App\Models\ClienteModel;
use App\Models\PaisModel;

class Cliente extends CoreController
{
    public function index()
    {
        return $this->shell('Mantenimiento de Cliente', 'cliente', 'core/cliente/index', [
            'resultados' => model(ClienteModel::class)->listado(),
        ]);
    }

    public function form($cliente = 0)
    {
        $id  = (int) $cliente;
        $row = null;
        if ($id > 0) {
            $row = model(ClienteModel::class)->find($id);
            if ($row === null) {
                return redirect()->to(site_url('core/cliente'))->with('eerror', 'El cliente no existe.');
            }
        }

        return $this->shell('Formulario de Cliente.', 'cliente', 'core/cliente/form', [
            'resultado' => $row,
            'paises'    => model(PaisModel::class)->activos(),
            'titulo'    => $id > 0 ? 'Editar cliente' : 'Formulario de Cliente.',
            'subTitulo' => 'Este es el formulario para crear un nuevo cliente.',
            'action'    => $id > 0 ? site_url('core/cliente/' . $id) : site_url('core/cliente'),
            'cancelar'  => site_url('core/cliente'),
        ], 'core/cliente/form_js');
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return $this->failBack($this->errorText());
        }

        $error = $this->referenciasValidas();
        if ($error !== null) {
            return $this->failBack($error);
        }

        $nit = trim((string) $this->request->getPost('nit'));
        $ya  = model(ClienteModel::class)->nitTomado($nit);
        if ($ya !== null) {
            return redirect()->to(site_url('core/cliente/form'))->withInput()->with(
                'eerror',
                'Ya existe el cliente ' . $ya->nombres . ' ' . $ya->apellidos . ' con el mismo nit.'
            );
        }

        $id = model(ClienteModel::class)->insert($this->payload());
        if ($id === false) {
            return redirect()->to(site_url('core/cliente/form'))->with('eerror', 'Ocurrio un error al intentar crear el registro');
        }

        return redirect()->to(site_url('core/cliente/form'))->with('eok', 'Registro creado satisfactoriamente');
    }

    public function update($cliente)
    {
        $id = (int) $cliente;
        if (model(ClienteModel::class)->find($id) === null) {
            return redirect()->to(site_url('core/cliente'))->with('eerror', 'El cliente no existe.');
        }

        if (! $this->validate($this->rules())) {
            return $this->failBack($this->errorText());
        }

        $error = $this->referenciasValidas();
        if ($error !== null) {
            return $this->failBack($error);
        }

        $nit = trim((string) $this->request->getPost('nit'));
        $ya  = model(ClienteModel::class)->nitTomado($nit, $id);
        if ($ya !== null) {
            return redirect()->to(site_url('core/cliente/form/' . $id))->withInput()->with(
                'eerror',
                'Ya existe el cliente ' . $ya->nombres . ' ' . $ya->apellidos . ' con el mismo nit.'
            );
        }

        $ok = model(ClienteModel::class)->update($id, $this->payload(true));
        $to = site_url('core/cliente/form/' . $id);
        if ($ok === false) {
            return redirect()->to($to)->with('eerror', 'Ocurrio un error al intentar editar el registro');
        }

        return redirect()->to($to)->with('eok', 'Registro editado satisfactoriamente');
    }

    /**
     * @return array<string, string>
     */
    private function rules(): array
    {
        return [
            'nombre'    => 'required|max_length[45]',
            'apellido'  => 'required|max_length[45]',
            'correo'    => 'permit_empty|valid_email|max_length[45]',
            'direccion' => 'required|max_length[150]',
            'cui'       => 'permit_empty|max_length[15]',
            'nit'       => 'permit_empty|max_length[15]',
            'cpostal'   => 'permit_empty|max_length[8]',
            'telefono'  => 'permit_empty|max_length[18]',
            'pais'      => 'required|regex_match[/^[A-Za-z]{2}$/]',
            'ciudad'    => 'required|is_natural_no_zero',
        ];
    }

    private function referenciasValidas(): ?string
    {
        $pais   = strtoupper(trim((string) $this->request->getPost('pais')));
        $ciudad = (int) $this->request->getPost('ciudad');
        if (model(PaisModel::class)->find($pais) === null) {
            return 'El país no existe.';
        }

        $row = model(CiudadModel::class)->find($ciudad);
        if ($row === null || strtoupper((string) $row->pais) !== $pais) {
            return 'La ciudad no corresponde al país seleccionado.';
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(bool $editing = false): array
    {
        $vacio = static function (string $campo): ?string {
            $valor = trim($campo);

            return $valor === '' ? null : $valor;
        };

        $data = [
            'nombres'       => trim((string) $this->request->getPost('nombre')),
            'apellidos'     => trim((string) $this->request->getPost('apellido')),
            'correo'        => $vacio((string) $this->request->getPost('correo')),
            'direccion1'    => trim((string) $this->request->getPost('direccion')),
            'cui'           => $vacio((string) $this->request->getPost('cui')),
            'nit'           => $vacio((string) $this->request->getPost('nit')),
            'codigo_postal' => $vacio((string) $this->request->getPost('cpostal')),
            'telefono'      => $vacio((string) $this->request->getPost('telefono')),
            'pais'          => strtoupper(trim((string) $this->request->getPost('pais'))),
            'ciudad'        => (int) $this->request->getPost('ciudad'),
            'inactivo'      => $this->request->getPost('inactivo') !== null ? 1 : 0,
        ];

        if ($editing) {
            $data['user_update'] = (int) session()->get('usuario');
            $data['date_update'] = date('Y-m-d H:i:s');
        } else {
            $data['user_add'] = (int) session()->get('usuario');
        }

        return $data;
    }

    private function errorText(): string
    {
        return 'Revise el formulario. ' . implode(' ', $this->validator->getErrors());
    }
}
