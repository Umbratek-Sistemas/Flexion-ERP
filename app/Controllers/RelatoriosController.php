<?php
namespace App\Controllers;

class RelatoriosController extends BaseController
{
    public function index()
    {
        $this->requireLogin();
        return view('layout/main',['titulo'=>'Relatórios','pagina'=>'relatorios/index','dados'=>[]]);
    }

    public function alunos()
    {
        $this->requireLogin();
        $db  = \Config\Database::connect();
        $por_status = $db->query("SELECT status, COUNT(*) as total FROM alunos GROUP BY status")->getResultArray();
        $por_mes    = $db->query("SELECT DATE_FORMAT(created_at,'%b/%y') as mes, COUNT(*) as total FROM alunos WHERE created_at >= DATE_SUB(NOW(),INTERVAL 12 MONTH) GROUP BY YEAR(created_at),MONTH(created_at) ORDER BY created_at")->getResultArray();
        $por_plano  = $db->query("SELECT p.nome, COUNT(m.id) as total FROM matriculas m JOIN planos p ON p.id=m.plano_id WHERE m.status='ativa' GROUP BY m.plano_id ORDER BY total DESC")->getResultArray();
        return view('layout/main',['titulo'=>'Relatório de Alunos','pagina'=>'relatorios/alunos','dados'=>compact('por_status','por_mes','por_plano')]);
    }

    public function financeiro()
    {
        $this->requireLogin();
        $ano = $this->request->getGet('ano') ?? date('Y');
        $db  = \Config\Database::connect();
        $mensal = $db->query("SELECT MONTH(data_pag) as m, tipo, SUM(valor) as total FROM lancamentos WHERE status='pago' AND YEAR(data_pag)=? GROUP BY m,tipo ORDER BY m",[$ano])->getResultArray();
        $categorias = $db->query("SELECT c.nome,l.tipo,SUM(l.valor) as total FROM lancamentos l JOIN categorias_financeiro c ON c.id=l.categoria_id WHERE l.status='pago' AND YEAR(l.data_pag)=? GROUP BY l.categoria_id,l.tipo ORDER BY total DESC",[$ano])->getResultArray();
        return view('layout/main',['titulo'=>'Relatório Financeiro','pagina'=>'relatorios/financeiro','dados'=>compact('mensal','categorias','ano')]);
    }

    public function acesso()
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $por_hora = $db->query("SELECT HOUR(entrada) as hora, COUNT(*) as total FROM acessos WHERE entrada >= DATE_SUB(NOW(),INTERVAL 30 DAY) GROUP BY hora ORDER BY hora")->getResultArray();
        $por_dia  = $db->query("SELECT DAYNAME(entrada) as dia, COUNT(*) as total FROM acessos WHERE entrada >= DATE_SUB(NOW(),INTERVAL 30 DAY) GROUP BY DAYOFWEEK(entrada) ORDER BY DAYOFWEEK(entrada)")->getResultArray();
        return view('layout/main',['titulo'=>'Relatório de Acesso','pagina'=>'relatorios/acesso','dados'=>compact('por_hora','por_dia')]);
    }

    public function turmas()
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $turmas = $db->query("SELECT t.nome, m.nome as modalidade, t.vagas, COUNT(ta.aluno_id) as inscritos FROM turmas t JOIN modalidades m ON m.id=t.modalidade_id LEFT JOIN turma_alunos ta ON ta.turma_id=t.id WHERE t.ativa=1 GROUP BY t.id ORDER BY inscritos DESC")->getResultArray();
        return view('layout/main',['titulo'=>'Relatório de Turmas','pagina'=>'relatorios/turmas','dados'=>compact('turmas')]);
    }
}
