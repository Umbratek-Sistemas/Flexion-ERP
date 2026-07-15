<?php

namespace App\Controllers;

use App\Models\{AlunoModel, PlanoModel, MatriculaModel, AcessoModel};

class AlunosController extends BaseController
{
    private AlunoModel $model;

    public function __construct()
    {
        $this->model = new AlunoModel();
    }

    public function index()
    {
        $this->requireLogin();

        $busca  = $this->request->getGet('q');
        $status = $this->request->getGet('status') ?? 'ativo';
        $pagina = (int)($this->request->getGet('pagina') ?? 1);

        $query = $this->model;

        if ($busca) {
            $query = $query->groupStart()
                ->like('nome', $busca)
                ->orLike('email', $busca)
                ->orLike('cpf', $busca)
                ->orLike('codigo', $busca)
            ->groupEnd();
        }

        if ($status !== 'todos') {
            $query = $query->where('status', $status);
        }

        $total  = $query->countAllResults(false);
        $alunos = $query->orderBy('nome')->paginate(15, 'default', $pagina);
        $pager  = $this->model->pager;

        return view('layout/main', [
            'titulo' => 'Alunos',
            'pagina' => 'alunos/index',
            'dados'  => compact('alunos', 'total', 'busca', 'status', 'pager'),
        ]);
    }

    public function novo()
    {
        $this->requireLogin();
        $planos = (new PlanoModel())->where('ativo', 1)->findAll();
        return view('layout/main', [
            'titulo' => 'Novo Aluno',
            'pagina' => 'alunos/form',
            'dados'  => ['aluno' => null, 'planos' => $planos],
        ]);
    }

    public function salvar()
    {
        $this->requireLogin();

        $dados = $this->request->getPost();
        $dados['codigo'] = 'ALU' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);

        if (!$this->model->save($dados)) {
            return redirect()->back()->withInput()->with('erros', $this->model->errors());
        }

        $alunoId = $this->model->getInsertID();

        // Cria matrícula se plano selecionado
        if (!empty($dados['plano_id'])) {
            $plano    = (new PlanoModel())->find($dados['plano_id']);
            $matModel = new MatriculaModel();
            $matModel->save([
                'aluno_id'    => $alunoId,
                'plano_id'    => $dados['plano_id'],
                'data_inicio' => date('Y-m-d'),
                'data_fim'    => date('Y-m-d', strtotime("+{$plano['duracao_dias']} days")),
                'valor'       => $plano['valor'],
            ]);
        }

        return redirect()
            ->to(base_url("alunos/ver/{$alunoId}"))
            ->with('sucesso', 'Aluno cadastrado com sucesso!');
    }

    public function ver(int $id)
    {
        $this->requireLogin();

        $aluno = $this->model->find($id);
        if (!$aluno) {
            return redirect()->to(base_url('alunos'))->with('erro', 'Aluno não encontrado.');
        }

        $db = \Config\Database::connect();

        $matriculas = (new MatriculaModel())
            ->where('aluno_id', $id)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $acessos = (new AcessoModel())
            ->where('aluno_id', $id)
            ->orderBy('entrada', 'DESC')
            ->limit(20)
            ->findAll();

        $interacoes = $db->query("
            SELECT i.*, u.nome AS usuario_nome
            FROM interacoes i
            LEFT JOIN usuarios u ON u.id = i.usuario_id
            WHERE i.aluno_id = ?
            ORDER BY i.created_at DESC
            LIMIT 20
        ", [$id])->getResultArray();

        $fichas = $db->query("
            SELECT f.*, u.nome AS professor_nome
            FROM fichas_treino f
            LEFT JOIN usuarios u ON u.id = f.professor_id
            WHERE f.aluno_id = ?
            ORDER BY f.created_at DESC
        ", [$id])->getResultArray();

        $avaliacoes = $db->query("
            SELECT av.*, u.nome AS professor_nome
            FROM avaliacoes av
            LEFT JOIN usuarios u ON u.id = av.professor_id
            WHERE av.aluno_id = ?
            ORDER BY av.data_avaliacao DESC
        ", [$id])->getResultArray();

        $lancamentos = $db->query("
            SELECT l.*, c.nome AS categoria_nome
            FROM lancamentos l
            JOIN categorias_financeiro c ON c.id = l.categoria_id
            WHERE l.aluno_id = ?
            ORDER BY l.data_venc DESC
            LIMIT 12
        ", [$id])->getResultArray();

        return view('layout/main', [
            'titulo' => 'Perfil do Aluno',
            'pagina' => 'alunos/ver',
            'dados'  => compact(
                'aluno', 'matriculas', 'acessos',
                'interacoes', 'fichas', 'avaliacoes', 'lancamentos'
            ),
        ]);
    }

    public function editar(int $id)
    {
        $this->requireLogin();
        $aluno  = $this->model->find($id);
        $planos = (new PlanoModel())->where('ativo', 1)->findAll();
        return view('layout/main', [
            'titulo' => 'Editar Aluno',
            'pagina' => 'alunos/form',
            'dados'  => compact('aluno', 'planos'),
        ]);
    }

    public function atualizar(int $id)
    {
        $this->requireLogin();
        $this->model->update($id, $this->request->getPost());
        return redirect()
            ->to(base_url("alunos/ver/{$id}"))
            ->with('sucesso', 'Aluno atualizado!');
    }

    public function excluir(int $id)
    {
        $this->requireLogin();
        $this->model->update($id, ['status' => 'cancelado']);
        return redirect()->to(base_url('alunos'))->with('sucesso', 'Aluno desativado.');
    }

    public function buscar()
    {
        $q = $this->request->getGet('q');
        $alunos = $this->model
            ->groupStart()
                ->like('nome', $q)
                ->orLike('codigo', $q)
                ->orLike('cpf', $q)
            ->groupEnd()
            ->where('status', 'ativo')
            ->limit(10)
            ->find();
        return $this->response->setJSON($alunos);
    }

    public function registrarAcesso()
    {
        $alunoId = $this->request->getPost('aluno_id');
        (new AcessoModel())->insert(['aluno_id' => $alunoId, 'canal' => 'recepcao']);
        return $this->jsonSuccess([], 'Acesso registrado!');
    }
}
