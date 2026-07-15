<?php
namespace App\Controllers;
use App\Models\{TurmaModel, AlunoModel};

class TurmasController extends BaseController
{
    private TurmaModel $model;
    public function __construct() { $this->model = new TurmaModel(); }

    public function index()
    {
        $this->requireLogin();
        $turmas = $this->model->comDetalhes();
        $db = \Config\Database::connect();
        $modalidades = $db->query("SELECT * FROM modalidades ORDER BY nome")->getResultArray();
        return view('layout/main',['titulo'=>'Turmas','pagina'=>'turmas/index','dados'=>compact('turmas','modalidades')]);
    }

    public function nova()
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $modalidades = $db->query("SELECT * FROM modalidades")->getResultArray();
        $professores = $db->query("SELECT id,nome FROM usuarios WHERE perfil='professor' AND ativo=1")->getResultArray();
        return view('layout/main',['titulo'=>'Nova Turma','pagina'=>'turmas/form','dados'=>['turma'=>null,'modalidades'=>$modalidades,'professores'=>$professores]]);
    }

    public function salvar()
    {
        $this->requireLogin();
        $dados = $this->request->getPost();
        $dados['dias_semana'] = implode(',', (array)($dados['dias_semana'] ?? []));
        $this->model->save($dados);
        return redirect()->to(base_url('turmas'))->with('sucesso','Turma criada!');
    }

    public function editar(int $id)
    {
        $this->requireLogin();
        $turma = $this->model->find($id);
        $db = \Config\Database::connect();
        $modalidades = $db->query("SELECT * FROM modalidades")->getResultArray();
        $professores = $db->query("SELECT id,nome FROM usuarios WHERE perfil='professor' AND ativo=1")->getResultArray();
        return view('layout/main',['titulo'=>'Editar Turma','pagina'=>'turmas/form','dados'=>compact('turma','modalidades','professores')]);
    }

    public function atualizar(int $id)
    {
        $this->requireLogin();
        $dados = $this->request->getPost();
        $dados['dias_semana'] = implode(',', (array)($dados['dias_semana'] ?? []));
        $this->model->update($id, $dados);
        return redirect()->to(base_url('turmas'))->with('sucesso','Turma atualizada!');
    }

    public function ver(int $id)
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $turma = $db->query("SELECT t.*,m.nome as modalidade,m.cor,u.nome as professor FROM turmas t JOIN modalidades m ON m.id=t.modalidade_id LEFT JOIN usuarios u ON u.id=t.professor_id WHERE t.id=?",[$id])->getRowArray();
        $inscritos = $db->query("SELECT a.id,a.nome,a.telefone,ta.data_inscricao FROM turma_alunos ta JOIN alunos a ON a.id=ta.aluno_id WHERE ta.turma_id=? ORDER BY a.nome",[$id])->getResultArray();
        return view('layout/main',['titulo'=>'Turma','pagina'=>'turmas/ver','dados'=>compact('turma','inscritos')]);
    }

    public function inscrever()
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $db->table('turma_alunos')->ignore(true)->insert(['turma_id'=>$this->request->getPost('turma_id'),'aluno_id'=>$this->request->getPost('aluno_id')]);
        return redirect()->back()->with('sucesso','Aluno inscrito!');
    }

    public function removerAluno()
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $db->table('turma_alunos')->where('turma_id',$this->request->getPost('turma_id'))->where('aluno_id',$this->request->getPost('aluno_id'))->delete();
        return redirect()->back()->with('sucesso','Aluno removido.');
    }

    public function excluir(int $id)
    {
        $this->requireLogin();
        $this->model->update($id,['ativa'=>0]);
        return redirect()->to(base_url('turmas'))->with('sucesso','Turma desativada.');
    }
}
