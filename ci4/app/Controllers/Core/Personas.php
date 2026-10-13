<?php

declare(strict_types=1);

namespace App\Controllers\Core;

use App\Models\PersonaModel;

class Personas extends CoreController
{
    public function index()
    {
        return $this->shell('Mantenimiento de Personas', 'per', 'core/personas/index', [
            'resultados' => model(PersonaModel::class)->listado(),
        ]);
    }

    public function form($persona = 0)
    {
        $id  = (int) $persona;
        $row = null;
        if ($id > 0) {
            $row = model(PersonaModel::class)->find($id);
            if ($row === null) {
                return redirect()->to(site_url('core/personas'))->with('eerror', 'La persona no existe.');
            }
        }

        return $this->shell('Formulario de Persona.', 'per', 'core/personas/form', [
            'resultado' => $row,
            'titulo'    => $id > 0 ? 'Editar persona' : 'Formulario de Persona.',
            'subTitulo' => 'Este es el formulario para crear una nueva persona.',
            'action'    => $id > 0 ? site_url('core/personas/' . $id) : site_url('core/personas'),
        ]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return $this->failBack($this->errorText());
        }

        $id = model(PersonaModel::class)->insert($this->payload(false));
        if ($id === false) {
            return redirect()->to(site_url('core/personas/form'))->with('eerror', 'Ocurrio un error al intentar crear el registro');
        }

        return redirect()->to(site_url('core/personas/form'))->with('eok', 'Registro creado satisfactoriamente');
    }

    public function update($persona)
    {
        $id = (int) $persona;
        if (model(PersonaModel::class)->find($id) === null) {
            return redirect()->to(site_url('core/personas'))->with('eerror', 'La persona no existe.');
        }

        if (! $this->validate($this->rules(true))) {
            return $this->failBack($this->errorText());
        }

        $ok = model(PersonaModel::class)->update($id, $this->payload(true));
        $to = site_url('core/personas/form/' . $id);
        if ($ok === false) {
            return redirect()->to($to)->with('eerror', 'Ocurrio un error al intentar editar el registro');
        }

        return redirect()->to($to)->with('eok', 'Registro editado satisfactoriamente');
    }

    /**
     * @return array<string, string>
     */
    private function rules(bool $editing = false): array
    {
        $rules = [
            'nombres'   => 'required|max_length[45]',
            'apellidos' => 'required|max_length[45]',
            'cui'       => 'permit_empty|max_length[18]',
            'email'     => 'required|valid_email|max_length[60]',
            'telefono'  => 'required|max_length[15]',
            'sexo'      => 'required|in_list[M,F]',
        ];
        if ($editing) {
            $rules['inactivo'] = 'required|in_list[0,1]';
        }

        return $rules;
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(bool $editing): array
    {
        $cui = trim((string) $this->request->getPost('cui'));
        $data = [
            'nombres'   => trim((string) $this->request->getPost('nombres')),
            'apellidos' => trim((string) $this->request->getPost('apellidos')),
            'cui'       => $cui === '' ? null : $cui,
            'email'     => trim((string) $this->request->getPost('email')),
            'telefono'  => trim((string) $this->request->getPost('telefono')),
            'sexo'      => (string) $this->request->getPost('sexo'),
        ];

        if ($editing) {
            $data['inactivo']    = (int) $this->request->getPost('inactivo');
            $data['user_update'] = (int) session()->get('usuario');
            $data['date_update'] = date('Y-m-d H:i:s');
        } else {
            $data['inactivo'] = 0;
            $data['user_add'] = (int) session()->get('usuario');
        }

        return $data;
    }

    private function errorText(): string
    {
        return 'Revise el formulario. ' . implode(' ', $this->validator->getErrors());
    }
}
