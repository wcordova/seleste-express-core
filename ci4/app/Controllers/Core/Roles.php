<?php

declare(strict_types=1);

namespace App\Controllers\Core;

use App\Models\RolModel;

class Roles extends CoreController
{
    public function index()
    {
        return $this->shell('Mantenimiento de Roles', 'rol', 'core/roles/index', [
            'resultados' => model(RolModel::class)->listado(),
        ]);
    }

    public function form($rol = 0)
    {
        $id  = (int) $rol;
        $row = null;
        if ($id > 0) {
            $row = model(RolModel::class)->find($id);
            if ($row === null) {
                return redirect()->to(site_url('core/roles'))->with('eerror', 'El rol no existe.');
            }
        }

        return $this->shell('Formulario de Rol.', 'rol', 'core/roles/form', [
            'resultado' => $row,
            'titulo'    => $id > 0 ? 'Editar rol' : 'Formulario de Rol.',
            'subTitulo' => 'Este es el formulario para crear un rol.',
            'action'    => $id > 0 ? site_url('core/roles/' . $id) : site_url('core/roles'),
        ]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return $this->failBack($this->errorText());
        }

        $id = model(RolModel::class)->insert($this->payload(false));
        if ($id === false) {
            return redirect()->to(site_url('core/roles/form'))->with('eerror', 'Ocurrio un error al intentar crear el registro');
        }

        return redirect()->to(site_url('core/roles/form'))->with('eok', 'Registro creado satisfactoriamente');
    }

    public function update($rol)
    {
        $id = (int) $rol;
        if (model(RolModel::class)->find($id) === null) {
            return redirect()->to(site_url('core/roles'))->with('eerror', 'El rol no existe.');
        }

        if (! $this->validate($this->rules(true))) {
            return $this->failBack($this->errorText());
        }

        $ok = model(RolModel::class)->update($id, $this->payload(true));
        $to = site_url('core/roles/form/' . $id);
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
            'nombre'      => 'required|max_length[50]',
            'descripcion' => 'required|max_length[2000]',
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
        $data = [
            'nombre'      => trim((string) $this->request->getPost('nombre')),
            'descripcion' => trim((string) $this->request->getPost('descripcion')),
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
