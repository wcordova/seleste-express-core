<?php

declare(strict_types=1);

namespace App\Controllers\Core;

use App\Libraries\PasswordHasher;
use App\Models\PersonaModel;
use App\Models\RolModel;
use App\Models\UserModel;

class Usuarios extends CoreController
{
    public function index()
    {
        return $this->shell('Mantenimiento de usuarios', 'user', 'core/usuarios/index', [
            'resultados' => model(UserModel::class)->directorio(),
        ]);
    }

    public function form($usuario = 0)
    {
        $id  = (int) $usuario;
        $row = null;
        if ($id > 0) {
            $row = model(UserModel::class)->find($id);
            if ($row === null) {
                return redirect()->to(site_url('core/usuarios'))->with('eerror', 'El usuario no existe.');
            }
        }

        return $this->shell('Formulario de usuario', 'user', 'core/usuarios/form', [
            'resultado' => $row,
            'personas'  => model(PersonaModel::class)->listado(),
            'roles'     => model(RolModel::class)->listado(),
            'titulo'    => $id > 0 ? 'Editar usuario' : 'Formulario de usuario',
            'subTitulo' => 'La contraseña nueva se guarda con hash moderno. Si la deja vacía al editar, no cambia.',
            'action'    => $id > 0 ? site_url('core/usuarios/' . $id) : site_url('core/usuarios'),
        ]);
    }

    public function create()
    {
        $users = model(UserModel::class);
        if (! $this->validate($this->rules(true))) {
            return $this->failBack($this->errorText());
        }

        $name = trim((string) $this->request->getPost('name'));
        if ($users->nameTaken($name)) {
            return $this->failBack('Ese nombre de usuario ya existe.');
        }

        $fecha = $this->fechaExpira((string) $this->request->getPost('fecha_expira'));
        if ($fecha === null) {
            return $this->failBack('La fecha de expiración no es válida. Use dd/mm/aaaa.');
        }

        if (! $this->referenciasExisten()) {
            return $this->failBack('La persona o el rol no existen.');
        }

        $id = $users->insert($this->payload($fecha, true));
        if ($id === false) {
            return redirect()->to(site_url('core/usuarios/form'))->with('eerror', 'Ocurrio un error al intentar crear el registro');
        }

        return redirect()->to(site_url('core/usuarios/form'))->with('eok', 'Registro creado satisfactoriamente');
    }

    public function update($usuario)
    {
        $id    = (int) $usuario;
        $users = model(UserModel::class);
        if ($users->find($id) === null) {
            return redirect()->to(site_url('core/usuarios'))->with('eerror', 'El usuario no existe.');
        }

        if (! $this->validate($this->rules(false))) {
            return $this->failBack($this->errorText());
        }

        $name = trim((string) $this->request->getPost('name'));
        if ($users->nameTaken($name, $id)) {
            return $this->failBack('Ese nombre de usuario ya existe.');
        }

        $fecha = $this->fechaExpira((string) $this->request->getPost('fecha_expira'));
        if ($fecha === null) {
            return $this->failBack('La fecha de expiración no es válida. Use dd/mm/aaaa.');
        }

        if (! $this->referenciasExisten()) {
            return $this->failBack('La persona o el rol no existen.');
        }

        $ok = $users->update($id, $this->payload($fecha, false));
        $to = site_url('core/usuarios/form/' . $id);
        if ($ok === false) {
            return redirect()->to($to)->with('eerror', 'Ocurrio un error al intentar editar el registro');
        }

        return redirect()->to($to)->with('eok', 'Registro editado satisfactoriamente');
    }

    /**
     * @return array<string, string>
     */
    private function rules(bool $creating): array
    {
        return [
            'persona'      => 'required|is_natural_no_zero',
            'rol'          => 'required|is_natural_no_zero',
            'name'         => 'required|max_length[30]|regex_match[/^[A-Za-z0-9._-]+$/]',
            'pass'         => $creating ? 'required|min_length[4]|max_length[72]' : 'permit_empty|min_length[4]|max_length[72]',
            'fecha_expira' => 'required|max_length[10]',
            'inactivo'     => $creating ? 'permit_empty|in_list[0,1]' : 'required|in_list[0,1]',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(string $fecha, bool $creating): array
    {
        $data = [
            'persona'      => (int) $this->request->getPost('persona'),
            'rol'          => (int) $this->request->getPost('rol'),
            'name'         => trim((string) $this->request->getPost('name')),
            'fecha_expira' => $fecha,
        ];

        $pass = (string) $this->request->getPost('pass');
        if ($creating || $pass !== '') {
            $data['pass'] = (new PasswordHasher())->hash($pass);
        }

        if ($creating) {
            $data['inactivo']      = 0;
            $data['user_add']      = (int) session()->get('usuario');
            $data['tipo_asociado'] = 1;
        } else {
            $data['inactivo']    = (int) $this->request->getPost('inactivo');
            $data['user_update'] = (string) session()->get('usuario');
            $data['date_update'] = date('Y-m-d H:i:s');
        }

        return $data;
    }

    private function referenciasExisten(): bool
    {
        $persona = (int) $this->request->getPost('persona');
        $rol     = (int) $this->request->getPost('rol');

        return model(PersonaModel::class)->find($persona) !== null
            && model(RolModel::class)->find($rol) !== null;
    }

    private function fechaExpira(string $raw): ?string
    {
        $raw = trim($raw);
        foreach (['d/m/Y', 'Y-m-d'] as $format) {
            $dt = \DateTime::createFromFormat('!' . $format, $raw);
            if ($dt instanceof \DateTime && $dt->format($format) === $raw) {
                return $dt->format('Y-m-d');
            }
        }

        return null;
    }

    private function errorText(): string
    {
        return 'Revise el formulario. ' . implode(' ', $this->validator->getErrors());
    }
}
