<?php
namespace App\Controllers;
use App\Models\{PlanoModel, UsuarioModel};

class ConfigController extends BaseController
{
    public function index()
    {
        $this->requireLogin();
        return view('layout/main',['titulo'=>'Configurações','pagina'=>'config/index','dados'=>[]]);
    }

    public function planos()
    {
        $this->requireLogin();
        $planos = (new PlanoModel())->orderBy('valor')->findAll();
        return view('layout/main',['titulo'=>'Planos','pagina'=>'config/planos','dados'=>compact('planos')]);
    }

    public function salvarPlano()
    {
        $this->requireLogin();
        (new PlanoModel())->save($this->request->getPost());
        return redirect()->to(base_url('config/planos'))->with('sucesso','Plano salvo!');
    }

    public function excluirPlano(int $id)
    {
        $this->requireLogin();
        (new PlanoModel())->update($id,['ativo'=>0]);
        return redirect()->to(base_url('config/planos'))->with('sucesso','Plano desativado.');
    }

    public function usuarios()
    {
        $this->requireLogin();
        if (!$this->hasPermission('admin')) {
            return redirect()->to(base_url('dashboard'))->with('erro','Acesso negado.');
        }
        $usuarios = (new UsuarioModel())->orderBy('nome')->findAll();
        return view('layout/main',['titulo'=>'Usuários','pagina'=>'config/usuarios','dados'=>compact('usuarios')]);
    }

    public function salvarUsuario()
    {
        $this->requireLogin();
        $post = $this->request->getPost();
        if (empty($post['senha'])) unset($post['senha']);
        (new UsuarioModel())->save($post);
        return redirect()->to(base_url('config/usuarios'))->with('sucesso','Usuário salvo!');
    }

    public function academia()
    {
        $this->requireLogin();
        return redirect()->to(base_url('config'))->with('sucesso','Configurações salvas!');
    }
}
