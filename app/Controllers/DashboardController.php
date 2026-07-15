<?php

namespace App\Controllers;

use App\Models\{AlunoModel, LancamentoModel, AcessoModel, MatriculaModel};

class DashboardController extends BaseController
{
    public function index()
    {
        $this->requireLogin();

        $alunoM     = new AlunoModel();
        $lancM      = new LancamentoModel();
        $acessoM    = new AcessoModel();
        $matriculaM = new MatriculaModel();
        $db         = \Config\Database::connect();

        // KPIs
        $totalAlunos = $alunoM->where('status', 'ativo')->countAllResults();
        $novosHoje   = $alunoM->where('DATE(created_at)', date('Y-m-d'))->countAllResults();

        $receitaMes = $lancM
            ->where('tipo', 'receita')
            ->where('status', 'pago')
            ->where('MONTH(data_pag)', date('m'))
            ->where('YEAR(data_pag)', date('Y'))
            ->selectSum('valor')
            ->first()['valor'] ?? 0;

        $despesaMes = $lancM
            ->where('tipo', 'despesa')
            ->where('status', 'pago')
            ->where('MONTH(data_pag)', date('m'))
            ->where('YEAR(data_pag)', date('Y'))
            ->selectSum('valor')
            ->first()['valor'] ?? 0;

        $acessosHoje = $acessoM
            ->where('DATE(entrada)', date('Y-m-d'))
            ->countAllResults();

        $matriculasVencendo = $matriculaM
            ->where('status', 'ativa')
            ->where('data_fim <=', date('Y-m-d', strtotime('+7 days')))
            ->where('data_fim >=', date('Y-m-d'))
            ->countAllResults();

        $contasVencer = $lancM
            ->where('tipo', 'despesa')
            ->where('status', 'pendente')
            ->where('data_venc <=', date('Y-m-d', strtotime('+7 days')))
            ->countAllResults();

        // Receita últimos 6 meses
        $receitaMeses = $db->query("
            SELECT DATE_FORMAT(data_pag,'%b/%y') AS mes,
                   SUM(valor) AS total
            FROM lancamentos
            WHERE tipo='receita'
              AND status='pago'
              AND data_pag >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY YEAR(data_pag), MONTH(data_pag)
            ORDER BY data_pag
        ")->getResultArray();

        // Últimos acessos
        $ultimosAcessos = $db->query("
            SELECT a.nome, ac.entrada, ac.saida, ac.canal
            FROM acessos ac
            JOIN alunos a ON a.id = ac.aluno_id
            ORDER BY ac.entrada DESC
            LIMIT 10
        ")->getResultArray();

        // Aniversariantes do mês
        $aniversariantes = $alunoM
            ->where('MONTH(data_nascimento)', date('m'))
            ->where('DAY(data_nascimento) >=', date('d'))
            ->where('status', 'ativo')
            ->orderBy('DAY(data_nascimento)')
            ->limit(5)
            ->find();

        // Status alunos (para gráfico)
        $statusAlunos = $db->query("
            SELECT status, COUNT(*) AS total
            FROM alunos
            GROUP BY status
        ")->getResultArray();

        $data = compact(
            'totalAlunos', 'novosHoje', 'receitaMes', 'despesaMes',
            'acessosHoje', 'matriculasVencendo', 'contasVencer',
            'receitaMeses', 'ultimosAcessos', 'aniversariantes', 'statusAlunos'
        );

        return view('layout/main', [
            'titulo' => 'Dashboard',
            'pagina' => 'dashboard/index',
            'dados'  => $data
        ]);
    }
}
