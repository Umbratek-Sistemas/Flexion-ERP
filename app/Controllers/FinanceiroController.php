<?php

namespace App\Controllers;

use App\Models\LancamentoModel;

class FinanceiroController extends BaseController
{
    private LancamentoModel $model;

    public function __construct()
    {
        $this->model = new LancamentoModel();
    }

    public function index()
    {
        $this->requireLogin();

        $tipo   = $this->request->getGet('tipo')   ?? 'todos';
        $status = $this->request->getGet('status') ?? 'todos';
        $mes    = $this->request->getGet('mes')    ?? date('m');
        $ano    = $this->request->getGet('ano')    ?? date('Y');

        $query = $this->model
            ->select('lancamentos.*, c.nome AS categoria_nome, a.nome AS aluno_nome')
            ->join('categorias_financeiro c', 'c.id = lancamentos.categoria_id')
            ->join('alunos a', 'a.id = lancamentos.aluno_id', 'left')
            ->where('MONTH(lancamentos.data_venc)', $mes)
            ->where('YEAR(lancamentos.data_venc)', $ano);

        if ($tipo   !== 'todos') $query->where('lancamentos.tipo', $tipo);
        if ($status !== 'todos') $query->where('lancamentos.status', $status);

        $lancamentos = $query->orderBy('lancamentos.data_venc')->findAll();

        $receitas  = array_sum(array_column(array_filter($lancamentos, fn($l) => $l['tipo']==='receita' && $l['status']==='pago'), 'valor'));
        $despesas  = array_sum(array_column(array_filter($lancamentos, fn($l) => $l['tipo']==='despesa' && $l['status']==='pago'), 'valor'));
        $pendentes = array_sum(array_column(array_filter($lancamentos, fn($l) => $l['status']==='pendente'), 'valor'));

        $db = \Config\Database::connect();
        $categorias = $db->query("SELECT * FROM categorias_financeiro ORDER BY tipo, nome")->getResultArray();

        return view('layout/main', [
            'titulo' => 'Financeiro',
            'pagina' => 'financeiro/index',
            'dados'  => compact('lancamentos','receitas','despesas','pendentes','categorias','tipo','status','mes','ano'),
        ]);
    }

    public function novo()
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $categorias = $db->query("SELECT * FROM categorias_financeiro ORDER BY tipo, nome")->getResultArray();
        return view('layout/main', [
            'titulo' => 'Novo Lançamento',
            'pagina' => 'financeiro/form',
            'dados'  => ['lancamento' => null, 'categorias' => $categorias],
        ]);
    }

    public function salvar()
    {
        $this->requireLogin();
        $dados = $this->request->getPost();

        // Se status=pago e não tem data_pag, usa hoje
        if (($dados['status'] ?? '') === 'pago' && empty($dados['data_pag'])) {
            $dados['data_pag'] = date('Y-m-d');
        }

        $this->model->save($dados);
        return redirect()->to(base_url('financeiro'))->with('sucesso', 'Lançamento criado!');
    }

    public function editar(int $id)
    {
        $this->requireLogin();
        $lancamento = $this->model->find($id);
        $db = \Config\Database::connect();
        $categorias = $db->query("SELECT * FROM categorias_financeiro ORDER BY tipo, nome")->getResultArray();
        return view('layout/main', [
            'titulo' => 'Editar Lançamento',
            'pagina' => 'financeiro/form',
            'dados'  => compact('lancamento', 'categorias'),
        ]);
    }

    public function atualizar(int $id)
    {
        $this->requireLogin();
        $dados = $this->request->getPost();

        // Se status=pago e não tem data_pag, usa hoje
        if (($dados['status'] ?? '') === 'pago' && empty($dados['data_pag'])) {
            $dados['data_pag'] = date('Y-m-d');
        }

        $this->model->update($id, $dados);
        return redirect()->to(base_url('financeiro'))->with('sucesso', 'Lançamento atualizado!');
    }

    public function pagar(int $id)
    {
        $this->requireLogin();
        $this->model->update($id, [
            'status'    => 'pago',
            'data_pag'  => $this->request->getPost('data_pag') ?? date('Y-m-d'),
            'forma_pag' => $this->request->getPost('forma_pag') ?? 'dinheiro',
        ]);
        return redirect()->back()->with('sucesso', 'Pagamento registrado!');
    }

    public function excluir(int $id)
    {
        $this->requireLogin();
        $this->model->update($id, ['status' => 'cancelado']);
        return redirect()->to(base_url('financeiro'))->with('sucesso', 'Lançamento cancelado.');
    }

    public function fluxoCaixa()
    {
        $this->requireLogin();

        $db = \Config\Database::connect();

        // Usa COALESCE(data_pag, data_venc) para incluir lançamentos pagos
        // mesmo quando data_pag não foi preenchida explicitamente.
        // Filtra apenas status='pago' nos últimos 12 meses.
        $fluxo = $db->query("
            SELECT
                DATE_FORMAT(COALESCE(data_pag, data_venc), '%Y-%m') AS periodo,
                tipo,
                SUM(valor) AS total
            FROM lancamentos
            WHERE status = 'pago'
              AND COALESCE(data_pag, data_venc) >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
            GROUP BY periodo, tipo
            ORDER BY periodo
        ")->getResultArray();

        return view('layout/main', [
            'titulo' => 'Fluxo de Caixa',
            'pagina' => 'financeiro/fluxo',
            'dados'  => compact('fluxo'),
        ]);
    }

    public function relatorio()
    {
        $this->requireLogin();
        $ano = $this->request->getGet('ano') ?? date('Y');
        $db  = \Config\Database::connect();

        $porMes = $db->query("
            SELECT
                MONTH(COALESCE(data_pag, data_venc)) AS mes,
                tipo,
                SUM(valor) AS total
            FROM lancamentos
            WHERE status = 'pago'
              AND YEAR(COALESCE(data_pag, data_venc)) = ?
            GROUP BY mes, tipo
            ORDER BY mes
        ", [$ano])->getResultArray();

        $porCategoria = $db->query("
            SELECT c.nome, l.tipo, SUM(l.valor) AS total
            FROM lancamentos l
            JOIN categorias_financeiro c ON c.id = l.categoria_id
            WHERE l.status = 'pago'
              AND YEAR(COALESCE(l.data_pag, l.data_venc)) = ?
            GROUP BY l.categoria_id, l.tipo
            ORDER BY total DESC
        ", [$ano])->getResultArray();

        return view('layout/main', [
            'titulo' => 'Relatório Financeiro',
            'pagina' => 'financeiro/relatorio',
            'dados'  => ['porMes' => $porMes, 'porCategoria' => $porCategoria, 'ano' => $ano, 'categorias' => $porCategoria],
        ]);
    }
}
