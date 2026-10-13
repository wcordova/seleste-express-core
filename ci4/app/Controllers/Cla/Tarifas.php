<?php

declare(strict_types=1);

namespace App\Controllers\Cla;

use App\Models\CiudadModel;
use App\Models\PaisModel;
use App\Models\ProductoModel;
use App\Models\TarifaModel;
use App\Models\TipoProductoModel;

class Tarifas extends ClaController
{
    public function index()
    {
        $paises = model(PaisModel::class)->activos();
        $tabs   = [];
        foreach ($paises as $pais) {
            $tabs[] = [
                'pais'    => $pais,
                'tarifas' => model(TarifaModel::class)->porPais((string) $pais->pais),
            ];
        }

        $activa = 'US';
        $codes  = [];
        foreach ($paises as $pais) {
            $codes[] = (string) $pais->pais;
        }
        if ($codes !== [] && ! in_array($activa, $codes, true)) {
            $activa = $codes[0];
        }

        return $this->shell('Mantenimiento de tarifas', 'tarifa', 'cla/tarifas/index', [
            'tabs'   => $tabs,
            'activa' => $activa,
        ]);
    }

    public function form($tarifa = 0)
    {
        $id  = (int) $tarifa;
        $row = null;
        if ($id > 0) {
            $row = model(TarifaModel::class)->find($id);
            if ($row === null) {
                return redirect()->to(site_url('cla/tarifas'))->with('eerror', 'La tarifa no existe.');
            }
        }

        return $this->shell('Mantenimiento de tarifas', 'tarifa', 'cla/tarifas/form', [
            'resultado'      => $row,
            'paises'         => model(PaisModel::class)->activos(),
            'tipo_productos' => model(TipoProductoModel::class)->activos(),
            'titulo'         => $id > 0 ? 'Editar tarifa' : 'Formulario de Tarifa.',
            'subTitulo'      => 'Este es el formulario para crear una nueva tarifa.',
            'action'         => $id > 0 ? site_url('cla/tarifas/' . $id) : site_url('cla/tarifas'),
            'cancelar'       => site_url('cla/tarifas'),
        ], 'cla/tarifas/form_js');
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

        $id = model(TarifaModel::class)->insert($this->payload(false));
        if ($id === false) {
            return redirect()->to(site_url('cla/tarifas/form'))->with('eerror', 'Ocurrio un error al intentar crear el registro');
        }

        return redirect()->to(site_url('cla/tarifas/form'))->with('eok', 'Registro creado satisfactoriamente');
    }

    public function update($tarifa)
    {
        $id = (int) $tarifa;
        if (model(TarifaModel::class)->find($id) === null) {
            return redirect()->to(site_url('cla/tarifas'))->with('eerror', 'La tarifa no existe.');
        }

        if (! $this->validate($this->rules(true))) {
            return $this->failBack($this->errorText());
        }

        $error = $this->referenciasValidas();
        if ($error !== null) {
            return $this->failBack($error);
        }

        $ok = model(TarifaModel::class)->update($id, $this->payload(true));
        // CI3 redirige con el id de producto; aquí se usa el id de la tarifa.
        $to = site_url('cla/tarifas/form/' . $id);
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
            'pais'          => 'required|regex_match[/^[A-Za-z]{2}$/]',
            'ciudad'        => 'permit_empty|is_natural_no_zero',
            'tipo_producto' => 'required|is_natural_no_zero',
            'producto'      => 'required|is_natural_no_zero',
            'monto'         => 'required|decimal|greater_than[0]|less_than_equal_to[99.99]',
            'descripcion'   => 'required|max_length[45]',
        ];
        if ($editing) {
            $rules['inactivo'] = 'required|in_list[0,1]';
        }

        return $rules;
    }

    private function referenciasValidas(): ?string
    {
        $pais = strtoupper(trim((string) $this->request->getPost('pais')));
        $tipo = (int) $this->request->getPost('tipo_producto');
        $prod = (int) $this->request->getPost('producto');
        $city = trim((string) $this->request->getPost('ciudad'));

        if (model(PaisModel::class)->find($pais) === null) {
            return 'El país no existe.';
        }
        if (model(TipoProductoModel::class)->find($tipo) === null) {
            return 'El tipo de producto no existe.';
        }

        $producto = model(ProductoModel::class)->find($prod);
        if ($producto === null || (int) $producto->tipo_producto !== $tipo) {
            return 'El producto no corresponde al tipo seleccionado.';
        }

        if ($city !== '') {
            $ciudad = model(CiudadModel::class)->find((int) $city);
            if ($ciudad === null || strtoupper((string) $ciudad->pais) !== $pais) {
                return 'La ciudad no corresponde al país seleccionado.';
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(bool $editing): array
    {
        $city = trim((string) $this->request->getPost('ciudad'));
        $data = [
            'tipo_producto' => (int) $this->request->getPost('tipo_producto'),
            'producto'      => (int) $this->request->getPost('producto'),
            'pais'          => strtoupper(trim((string) $this->request->getPost('pais'))),
            'ciudad'        => $city === '' ? null : (int) $city,
            'monto'         => $this->request->getPost('monto'),
            'descripcion'   => trim((string) $this->request->getPost('descripcion')),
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
