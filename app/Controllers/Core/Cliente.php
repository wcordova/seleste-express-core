<?php

declare(strict_types=1);

namespace App\Controllers\Core;

use App\Models\ClienteModel;
use App\Models\PaisModel;

class Cliente extends CoreController
{
    public function index()
    {
        return $this->shell('Mantenimiento de Cliente', 'cliente', 'core/cliente/index', [
            'resultados' => model(ClienteModel::class)->listado(),
        ], 'core/cliente/index_js');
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
        $result = service('clientes')->guardar(null, $this->desdeFormulario(), (int) session()->get('usuario'));
        if (! $result->ok) {
            return $this->failBack($result->error);
        }

        return redirect()->to(site_url('core/cliente/form'))->with('eok', 'Registro creado satisfactoriamente');
    }

    public function update($cliente)
    {
        $id     = (int) $cliente;
        $result = service('clientes')->guardar($id, $this->desdeFormulario(), (int) session()->get('usuario'));
        if (! $result->ok) {
            if ($result->status === 404) {
                return redirect()->to(site_url('core/cliente'))->with('eerror', $result->error);
            }

            return $this->failBack($result->error);
        }

        return redirect()->to(site_url('core/cliente/form/' . $id))->with('eok', 'Registro editado satisfactoriamente');
    }

    /**
     * El formulario web usa nombre/apellido/direccion/cpostal.
     * El servicio habla el mismo idioma que la API.
     *
     * @return array<string, mixed>
     */
    private function desdeFormulario(): array
    {
        return [
            'nombres'       => $this->request->getPost('nombre'),
            'apellidos'     => $this->request->getPost('apellido'),
            'correo'        => $this->request->getPost('correo'),
            'direccion'     => $this->request->getPost('direccion'),
            'cui'           => $this->request->getPost('cui'),
            'nit'           => $this->request->getPost('nit'),
            'codigo_postal' => $this->request->getPost('cpostal'),
            'telefono'      => $this->request->getPost('telefono'),
            'pais'          => $this->request->getPost('pais'),
            'ciudad'        => $this->request->getPost('ciudad'),
            'inactivo'      => $this->request->getPost('inactivo') !== null ? 1 : 0,
        ];
    }
}
