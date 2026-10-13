<?php

declare(strict_types=1);

namespace App\Controllers\Neg;

use App\Models\EmbarqueModel;

class Embarque extends NegController
{
    public function index()
    {
        return $this->shell('Embarque', 'emb', 'neg/embarque/index', [
            'resultados' => model(EmbarqueModel::class)->listado(),
        ]);
    }

    public function form($embarque = 0)
    {
        $id  = (int) $embarque;
        $row = null;
        if ($id > 0) {
            $row = model(EmbarqueModel::class)->detalle($id);
            if ($row === null) {
                return redirect()->to(site_url('neg/embarque'))->with('eerror', 'El embarque no existe.');
            }
        }

        return $this->shell('Mantenimiento de embarques', 'emb', 'neg/embarque/form', [
            'resultado' => $row,
            'titulo'    => $id > 0 ? 'Editar embarque' : 'Mantenimiento de embarques',
            'subTitulo' => 'Llene la información del embarque.',
            'action'    => $id > 0 ? site_url('neg/embarque/' . $id) : site_url('neg/embarque'),
            'cancelar'  => site_url('neg/embarque'),
        ]);
    }

    public function create()
    {
        if (! $this->validate(['descripcion' => 'required|max_length[2000]'])) {
            return $this->failBack($this->errorText());
        }

        $id = model(EmbarqueModel::class)->insert([
            'descripcion' => trim((string) $this->request->getPost('descripcion')),
            'estado'      => 0,
            'user_add'    => $this->actor(),
        ]);
        if ($id === false) {
            return redirect()->to(site_url('neg/embarque/form'))->with('eerror', 'Ocurrio un error al intentar crear el registro');
        }

        return redirect()->to(site_url('neg/embarque/form/' . $id))->with('eok', 'Registro creado satisfactoriamente');
    }

    public function update($embarque)
    {
        $id = (int) $embarque;
        if (model(EmbarqueModel::class)->find($id) === null) {
            return redirect()->to(site_url('neg/embarque'))->with('eerror', 'El embarque no existe.');
        }

        if (! $this->validate(['descripcion' => 'required|max_length[2000]'])) {
            return $this->failBack($this->errorText());
        }

        $ok = model(EmbarqueModel::class)->update($id, [
            'descripcion' => trim((string) $this->request->getPost('descripcion')),
            'user_update' => $this->actor(),
            'date_update' => date('Y-m-d H:i:s'),
        ]);
        $to = site_url('neg/embarque/form/' . $id);
        if ($ok === false) {
            return redirect()->to($to)->with('eerror', 'Ocurrio un error al intentar editar el registro');
        }

        return redirect()->to($to)->with('eok', 'Registro editado satisfactoriamente');
    }
}
