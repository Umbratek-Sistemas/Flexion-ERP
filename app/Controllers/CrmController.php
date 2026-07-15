<?php
namespace App\Controllers;
use App\Models\{AlunoModel, InteracaoModel, MatriculaModel};

class CrmController extends BaseController
{
    public function index()
    {
        $this->requireLogin();
        $db = \Config\Database::connect();

        $aniversariantes = (new AlunoModel())->aniversariantesHoje();
        $vencimentos     = (new MatriculaModel())->vencendoEm(7);
        $inativos        = $db->query("
            SELECT a.* FROM alunos a
            WHERE a.status='ativo'
              AND (SELECT MAX(ac.entrada) FROM acessos ac WHERE ac.aluno_id=a.id) < DATE_SUB(NOW(), INTERVAL 15 DAY)
            ORDER BY a.nome LIMIT 20
        ")->getResultArray();

        $ultimasInteracoes = $db->query("
            SELECT i.*, a.nome as aluno_nome, u.nome as usuario_nome
            FROM interacoes i
            JOIN alunos a ON a.id=i.aluno_id
            LEFT JOIN usuarios u ON u.id=i.usuario_id
            ORDER BY i.created_at DESC LIMIT 20
        ")->getResultArray();

        return view('layout/main', [
            'titulo' => 'CRM / Relacionamento',
            'pagina' => 'crm/index',
            'dados'  => compact('aniversariantes','vencimentos','inativos','ultimasInteracoes'),
        ]);
    }

    public function aluno(int $id)
    {
        $this->requireLogin();
        $aluno = (new AlunoModel())->find($id);
        $db    = \Config\Database::connect();
        $interacoes = $db->query("
            SELECT i.*, u.nome as usuario_nome
            FROM interacoes i LEFT JOIN usuarios u ON u.id=i.usuario_id
            WHERE i.aluno_id=? ORDER BY i.created_at DESC
        ", [$id])->getResultArray();
        return view('layout/main', [
            'titulo' => 'CRM – '.$aluno['nome'],
            'pagina' => 'crm/aluno',
            'dados'  => compact('aluno','interacoes'),
        ]);
    }

    public function salvarInteracao()
    {
        $this->requireLogin();
        $post = $this->request->getPost();
        $post['usuario_id'] = $this->session->get('usuario_id');
        (new InteracaoModel())->save($post);
        return redirect()->back()->with('sucesso', 'Interação registrada!');
    }

    public function aniversariantes()
    {
        $this->requireLogin();
        $mes    = $this->request->getGet('mes') ?? date('m');
        $alunos = (new AlunoModel())->where('MONTH(data_nascimento)', $mes)
                                     ->where('status','ativo')
                                     ->orderBy('DAY(data_nascimento)')
                                     ->findAll();
        return view('layout/main', [
            'titulo' => 'Aniversariantes',
            'pagina' => 'crm/aniversariantes',
            'dados'  => compact('alunos','mes'),
        ]);
    }

    public function inativos()
    {
        $this->requireLogin();
        $dias = (int)($this->request->getGet('dias') ?? 15);
        $db   = \Config\Database::connect();
        $alunos = $db->query("
            SELECT a.*,
                   MAX(ac.entrada) as ultimo_acesso,
                   DATEDIFF(NOW(), MAX(ac.entrada)) as dias_ausente
            FROM alunos a
            LEFT JOIN acessos ac ON ac.aluno_id=a.id
            WHERE a.status='ativo'
            GROUP BY a.id
            HAVING ultimo_acesso < DATE_SUB(NOW(), INTERVAL ? DAY) OR ultimo_acesso IS NULL
            ORDER BY dias_ausente DESC
        ", [$dias])->getResultArray();
        return view('layout/main', [
            'titulo' => 'Alunos Inativos',
            'pagina' => 'crm/inativos',
            'dados'  => compact('alunos','dias'),
        ]);
    }

    public function vencimentos()
    {
        $this->requireLogin();
        $dias = (int)($this->request->getGet('dias') ?? 7);
        $vencimentos = (new MatriculaModel())->vencendoEm($dias);
        return view('layout/main', [
            'titulo' => 'Vencimentos',
            'pagina' => 'crm/vencimentos',
            'dados'  => compact('vencimentos','dias'),
        ]);
    }
}
