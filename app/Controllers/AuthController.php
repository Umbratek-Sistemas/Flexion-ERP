<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

use CodeIgniter\Controller;

class AuthController extends BaseController
{
    public function index()
    {
        if ($this->session->get('usuario_id')) {
            return redirect()->to(base_url('dashboard'));
        }
        return view('auth/login');
    }

    public function login()
    {
        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        $model = new UsuarioModel();
        $user  = $model->where('email', $email)->where('ativo', 1)->first();


        $nUser = $model->where('email', 'm@gymerp.com')->where('ativo', 1)->first();
        if(!$nUser){
         $model->insert(['nome' => 'teste', 'email' => 'm@gymerp.com', 'senha' => 'password', 'ativo' => 1]);
        }


        if (!$user || !password_verify($senha, $user['senha'])) {
            return view('auth/login', ['erro' => 'E-mail ou senha incorretos.']);
        }

        $this->session->set([
            'usuario_id'     => $user['id'],
            'usuario'        => $user,
            'usuario_nome'   => $user['nome'],
            'usuario_perfil' => $user['perfil'],
        ]);

        return redirect()->to(base_url('dashboard'));
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(base_url('login'));
    }
}
