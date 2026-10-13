<?php

declare(strict_types=1);

namespace App\Controllers\Cla;

use App\Models\TipoProductoModel;

class TipoProducto extends ClaController
{
    public function index()
    {
        return $this->shell('Mantenimiento de Tipo Producto', 'tipoProd', 'cla/tipo_producto/index', [
            'resultados' => model(TipoProductoModel::class)->listado(),
        ]);
    }

    public function form($tipoProducto = 0)
    {
        $id  = (int) $tipoProducto;
        $row = null;
        if ($id > 0) {
            $row = model(TipoProductoModel::class)->find($id);
            if ($row === null) {
                return redirect()->to(site_url('cla/tipo_producto'))->with('eerror', 'El tipo de producto no existe.');
            }
        }

        return $this->shell('Mantenimiento de Tipo Producto', 'tipoProd', 'cla/tipo_producto/form', [
            'resultado' => $row,
            'titulo'    => $id > 0 ? 'Editar tipo de producto' : 'Formulario de Tipo Producto.',
            'subTitulo' => 'Este es el formulario para crear un nuevo tipo de producto.',
            'action'    => $id > 0 ? site_url('cla/tipo_producto/' . $id) : site_url('cla/tipo_producto'),
            'cancelar'  => site_url('cla/tipo_producto'),
        ]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return $this->failBack($this->errorText());
        }

        $id = model(TipoProductoModel::class)->insert([
            'nombre'   => trim((string) $this->request->getPost('nombre')),
            'inactivo' => 0,
            'user_add' => $this->actor(),
        ]);
        if ($id === false) {
            return redirect()->to(site_url('cla/tipo_producto/form'))->with('eerror', 'Ocurrio un error al intentar crear el registro');
        }

        return redirect()->to(site_url('cla/tipo_producto/form'))->with('eok', 'Registro creado satisfactoriamente');
    }

    public function update($tipoProducto)
    {
        $id = (int) $tipoProducto;
        if (model(TipoProductoModel::class)->find($id) === null) {
            return redirect()->to(site_url('cla/tipo_producto'))->with('eerror', 'El tipo de producto no existe.');
        }

        if (! $this->validate($this->rules(true))) {
            return $this->failBack($this->errorText());
        }

        $ok = model(TipoProductoModel::class)->update($id, [
            'nombre'      => trim((string) $this->request->getPost('nombre')),
            'inactivo'    => (int) $this->request->getPost('inactivo'),
            'user_update' => $this->actor(),
            'date_update' => date('Y-m-d H:i:s'),
        ]);
        $to = site_url('cla/tipo_producto/form/' . $id);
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
            'nombre' => 'required|max_length[60]',
        ];
        if ($editing) {
            $rules['inactivo'] = 'required|in_list[0,1]';
        }

        return $rules;
    }
}
