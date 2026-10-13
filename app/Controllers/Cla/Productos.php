<?php

declare(strict_types=1);

namespace App\Controllers\Cla;

use App\Models\ProductoModel;
use App\Models\TipoProductoModel;

class Productos extends ClaController
{
    public function index()
    {
        return $this->shell('Mantenimiento de productos', 'producto', 'cla/productos/index', [
            'resultados' => model(ProductoModel::class)->listado(),
        ]);
    }

    public function form($producto = 0)
    {
        $id  = (int) $producto;
        $row = null;
        if ($id > 0) {
            $row = model(ProductoModel::class)->find($id);
            if ($row === null) {
                return redirect()->to(site_url('cla/productos'))->with('eerror', 'El producto no existe.');
            }
        }

        return $this->shell('Mantenimiento de productos', 'producto', 'cla/productos/form', [
            'resultado'      => $row,
            'tipo_productos' => model(TipoProductoModel::class)->activos(),
            'titulo'         => $id > 0 ? 'Editar producto' : 'Formulario de Producto.',
            'subTitulo'      => 'Este es el formulario para crear un nuevo producto.',
            'action'         => $id > 0 ? site_url('cla/productos/' . $id) : site_url('cla/productos'),
            'cancelar'       => site_url('cla/productos'),
        ]);
    }

    public function porTipo($tipoProducto)
    {
        $tipo = (int) $tipoProducto;
        if (model(TipoProductoModel::class)->find($tipo) === null) {
            return $this->response->setJSON([]);
        }

        return $this->response->setJSON(model(ProductoModel::class)->activosPorTipo($tipo));
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return $this->failBack($this->errorText());
        }

        $tipo = (int) $this->request->getPost('tipo_producto');
        if (model(TipoProductoModel::class)->find($tipo) === null) {
            return $this->failBack('El tipo de producto no existe.');
        }

        $id = model(ProductoModel::class)->insert($this->payload(false));
        if ($id === false) {
            return redirect()->to(site_url('cla/productos/form'))->with('eerror', 'Ocurrio un error al intentar crear el registro');
        }

        return redirect()->to(site_url('cla/productos/form'))->with('eok', 'Registro creado satisfactoriamente');
    }

    public function update($producto)
    {
        $id = (int) $producto;
        if (model(ProductoModel::class)->find($id) === null) {
            return redirect()->to(site_url('cla/productos'))->with('eerror', 'El producto no existe.');
        }

        if (! $this->validate($this->rules(true))) {
            return $this->failBack($this->errorText());
        }

        $tipo = (int) $this->request->getPost('tipo_producto');
        if (model(TipoProductoModel::class)->find($tipo) === null) {
            return $this->failBack('El tipo de producto no existe.');
        }

        $ok = model(ProductoModel::class)->update($id, $this->payload(true));
        $to = site_url('cla/productos/form/' . $id);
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
            'tipo_producto' => 'required|is_natural_no_zero',
            'nombre'        => 'required|max_length[60]',
            'descripcion'   => 'permit_empty|max_length[2000]',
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
        $descripcion = trim((string) $this->request->getPost('descripcion'));
        $data        = [
            'tipo_producto' => (int) $this->request->getPost('tipo_producto'),
            'nombre'        => trim((string) $this->request->getPost('nombre')),
            'descripcion'   => $descripcion === '' ? null : $descripcion,
        ];

        if ($editing) {
            $data['inactivo']    = (int) $this->request->getPost('inactivo');
            $data['user_update'] = $this->actor();
            $data['date_update'] = date('Y-m-d H:i:s');
        } else {
            $data['inactivo'] = 0;
            $data['user_add'] = $this->actor();
        }

        return $data;
    }
}
