<?php
namespace App\Controllers;
use App\Models\{PlanoModel, UsuarioModel, IntegracaoModel};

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

    public function integracoes()
    {
        $this->requireLogin();
        if (!$this->hasPermission('admin')) {
            return redirect()->to(base_url('config'))->with('erro','Acesso negado.');
        }
        $model = new IntegracaoModel();
        $gympass   = $model->getPorParceiro('gympass');
        $totalpass = $model->getPorParceiro('totalpass');
        return view('layout/main', [
            'titulo' => 'Integrações — GymPass e TotalPass',
            'pagina' => 'config/integracoes',
            'dados'  => compact('gympass', 'totalpass'),
        ]);
    }

    public function salvarIntegracao(string $parceiro)
    {
        $this->requireLogin();
        if (!$this->hasPermission('admin')) {
            return redirect()->to(base_url('config'))->with('erro','Acesso negado.');
        }
        if (!in_array($parceiro, ['gympass', 'totalpass'], true)) {
            return redirect()->to(base_url('config/integracoes'))->with('erro','Parceiro inválido.');
        }

        $model  = new IntegracaoModel();
        $existe = $model->getPorParceiro($parceiro);

        $dados = [
            'parceiro'             => $parceiro,
            'ativo'                => $this->request->getPost('ativo') ? 1 : 0,
            'api_key'              => $this->request->getPost('api_key'),
            'webhook_secret'       => $this->request->getPost('webhook_secret'),
            'id_parceiro_academia' => $this->request->getPost('id_parceiro_academia'),
        ];

        if ($existe) {
            $model->update($existe['id'], $dados);
        } else {
            $model->insert($dados);
        }

        return redirect()->to(base_url('config/integracoes'))->with('sucesso', ucfirst($parceiro) . ' atualizado com sucesso!');
    }
}
