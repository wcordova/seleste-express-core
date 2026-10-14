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
        $result = service('embarques')->crear((string) $this->request->getPost('descripcion'), $this->actor());
        if (! $result->ok) {
            return $this->failBack($result->error);
        }

        return redirect()->to(site_url('neg/embarque/form/' . $result->data))->with('eok', 'Registro creado satisfactoriamente');
    }

    public function update($embarque)
    {
        $id     = (int) $embarque;
        $result = service('embarques')->actualizar($id, (string) $this->request->getPost('descripcion'), $this->actor());
        if (! $result->ok) {
            if ($result->status === 404) {
                return redirect()->to(site_url('neg/embarque'))->with('eerror', $result->error);
            }

            return $this->failBack($result->error);
        }

        return redirect()->to(site_url('neg/embarque/form/' . $id))->with('eok', 'Registro editado satisfactoriamente');
    }
}
