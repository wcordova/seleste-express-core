<?php

declare(strict_types=1);

namespace App\Controllers\Cla;

use App\Models\CiudadModel;
use App\Models\PaisModel;

class Paises extends ClaController
{
    public function index()
    {
        return $this->shell('Mantenimiento de Paises', 'pais', 'cla/paises/index', [
            'resultados' => model(PaisModel::class)->listado(),
        ]);
    }

    public function form($pais = '')
    {
        $code = strtoupper(trim((string) $pais));
        $row  = null;
        if ($code !== '') {
            $row = model(PaisModel::class)->find($code);
            if ($row === null) {
                return redirect()->to(site_url('cla/paises'))->with('eerror', 'El país no existe.');
            }
        }

        return $this->shell('Mantenimiento de Paises', 'pais', 'cla/paises/form', [
            'resultado' => $row,
            'ciudades'  => $row === null ? [] : model(CiudadModel::class)->porPais($code),
            'titulo'    => $row === null ? 'Formulario de País.' : 'Editar país',
            'subTitulo' => 'Este es el formulario para crear un nuevo pais.',
            'action'    => $row === null ? site_url('cla/paises') : site_url('cla/paises/' . $code),
            'cancelar'  => site_url('cla/paises'),
        ], $row === null ? '' : 'cla/paises/ciudades_js');
    }

    public function create()
    {
        $data = [
            'pais'   => strtoupper(trim((string) $this->request->getPost('pais'))),
            'nombre' => trim((string) $this->request->getPost('nombre')),
        ];
        if (! $this->validateData($data, [
            'pais'   => 'required|regex_match[/^[A-Z]{2}$/]|is_unique[cla_paises.pais]',
            'nombre' => 'required|max_length[100]',
        ])) {
            return $this->failBack($this->errorText());
        }

        $ok = model(PaisModel::class)->insert([
            'pais'     => $data['pais'],
            'nombre'   => $data['nombre'],
            'inactivo' => 0,
            'user_add' => $this->actor(),
        ]);
        if ($ok === false) {
            return redirect()->to(site_url('cla/paises/form'))->with('eerror', 'Ocurrio un error al intentar crear el registro');
        }

        return redirect()->to(site_url('cla/paises/form'))->with('eok', 'Registro creado satisfactoriamente');
    }

    public function update($pais)
    {
        $code = strtoupper(trim((string) $pais));
        if (model(PaisModel::class)->find($code) === null) {
            return redirect()->to(site_url('cla/paises'))->with('eerror', 'El país no existe.');
        }

        if (! $this->validate([
            'nombre'   => 'required|max_length[100]',
            'inactivo' => 'required|in_list[0,1]',
        ])) {
            return $this->failBack($this->errorText());
        }

        $ok = model(PaisModel::class)->update($code, [
            'nombre'      => trim((string) $this->request->getPost('nombre')),
            'inactivo'    => (int) $this->request->getPost('inactivo'),
            'user_update' => $this->actor(),
            'date_update' => date('Y-m-d H:i:s'),
        ]);
        $to = site_url('cla/paises/form/' . $code);
        if ($ok === false) {
            return redirect()->to($to)->with('eerror', 'Ocurrio un error al intentar editar el registro');
        }

        return redirect()->to($to)->with('eok', 'Registro editado satisfactoriamente');
    }
}
