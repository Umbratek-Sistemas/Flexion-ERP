<?php
namespace App\Controllers;
use App\Models\{AvaliacaoModel, AlunoModel};

class AvaliacoesController extends BaseController
{
    private AvaliacaoModel $model;
    public function __construct() { $this->model = new AvaliacaoModel(); }

    public function index()
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $avaliacoes = $db->query("
            SELECT av.*, a.nome as aluno_nome, u.nome as professor_nome
            FROM avaliacoes av
            JOIN alunos a ON a.id = av.aluno_id
            LEFT JOIN usuarios u ON u.id = av.professor_id
            ORDER BY av.data_avaliacao DESC LIMIT 50
        ")->getResultArray();
        return view('layout/main',['titulo'=>'Avaliações Físicas','pagina'=>'avaliacoes/index','dados'=>compact('avaliacoes')]);
    }

    public function nova(int $alunoId)
    {
        $this->requireLogin();
        $aluno = (new AlunoModel())->find($alunoId);
        $ultima = $this->model->where('aluno_id',$alunoId)->orderBy('data_avaliacao','DESC')->first();
        return view('layout/main',['titulo'=>'Nova Avaliação','pagina'=>'avaliacoes/form','dados'=>compact('aluno','ultima')]);
    }

    public function salvar()
    {
        $this->requireLogin();
        $post = $this->request->getPost();
        $peso = (float)($post['peso'] ?? 0);
        $alt  = (float)($post['altura'] ?? 0);
        if ($peso > 0 && $alt > 0) {
            $post['imc'] = round($peso / ($alt * $alt), 2);
        }
        $post['professor_id'] = $this->session->get('usuario_id');
        $this->model->save($post);
        $id = $this->model->getInsertID();
        return redirect()->to(base_url("avaliacoes/ver/{$id}"))->with('sucesso','Avaliação salva!');
    }

    public function ver(int $id)
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $avaliacao = $db->query("
            SELECT av.*, a.nome as aluno_nome, a.id as aluno_id, u.nome as professor_nome
            FROM avaliacoes av JOIN alunos a ON a.id=av.aluno_id
            LEFT JOIN usuarios u ON u.id=av.professor_id WHERE av.id=?
        ",[$id])->getRowArray();
        return view('layout/main',['titulo'=>'Avaliação Física','pagina'=>'avaliacoes/ver','dados'=>compact('avaliacao')]);
    }

    public function comparar(int $alunoId)
    {
        $this->requireLogin();
        $aluno      = (new AlunoModel())->find($alunoId);
        $historico  = $this->model->historicoPorAluno($alunoId);
        return view('layout/main',['titulo'=>'Evolução','pagina'=>'avaliacoes/comparar','dados'=>compact('aluno','historico')]);
    }

    public function excluir(int $id)
    {
        $this->requireLogin();
        $this->model->delete($id);
        return redirect()->to(base_url('avaliacoes'))->with('sucesso','Avaliação excluída.');
    }

    public function imprimir(int $id)
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $avaliacao = $db->query("SELECT av.*,a.nome as aluno_nome,a.data_nascimento,a.sexo,u.nome as professor_nome FROM avaliacoes av JOIN alunos a ON a.id=av.aluno_id LEFT JOIN usuarios u ON u.id=av.professor_id WHERE av.id=?",[$id])->getRowArray();
        return view('avaliacoes/imprimir',compact('avaliacao'));
    }
}
