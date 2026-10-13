<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Libraries\PasswordHasher;
use App\Models\TipoCambioModel;
use App\Models\UserModel;
use App\Services\AuthService;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login', [
            'error' => session()->getFlashdata('ilogin'),
        ]);
    }

    public function attempt()
    {
        $rules = [
            'username' => 'required|max_length[30]',
            'password' => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            session()->setFlashdata('ilogin', 'Credenciales Invalidas');

            return redirect()->to(site_url('login'));
        }

        $username = (string) $this->request->getPost('username');
        $password = (string) $this->request->getPost('password');

        $auth = new AuthService(model(UserModel::class), new PasswordHasher());

        try {
            $user = $auth->attempt($username, $password);
        } catch (\Throwable $e) {
            log_message('error', 'Login BD: {msg}', ['msg' => $e->getMessage()]);
            session()->setFlashdata('ilogin', 'No se pudo validar el usuario. Revise la conexión a la base.');

            return redirect()->to(site_url('login'));
        }

        if ($user === null) {
            session()->setFlashdata('ilogin', 'Credenciales Invalidas');

            return redirect()->to(site_url('login'));
        }

        $cambio = '0.00';
        $titulo = 'Tipo de cambio';
        $alerta = 'color primary';

        try {
            $cambios = model(TipoCambioModel::class);
            $fresco  = service('banguat')->consultar();
            if ($fresco !== null) {
                $cambios->registrar($fresco, (int) $user->usuario);
                $cambio = $fresco['cambio'];
                $titulo = 'Vigente!';
            } else {
                $row = $cambios->latest();
                if ($row !== null && isset($row->cambio)) {
                    $cambio = (string) $row->cambio;
                    $titulo = 'Vigente!';
                } else {
                    $titulo = 'Sin tipo de cambio';
                    $alerta = 'color danger';
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'No se pudo leer cla_tipo_cambio: {msg}', ['msg' => $e->getMessage()]);
            $titulo = 'Sin tipo de cambio';
            $alerta = 'color danger';
        }

        $auth->establishSession($user, $cambio);
        session()->setFlashdata('noti_titulo', $titulo);
        session()->setFlashdata('noti_descrip', 'Cambio al día: Q ' . $cambio);
        session()->setFlashdata('noti_alert', $alerta);

        return redirect()->to(site_url('dashboard'));
    }

    public function logout()
    {
        $auth = new AuthService(model(UserModel::class), new PasswordHasher());
        $auth->destroySession();

        return redirect()->to(site_url('login'));
    }
}
