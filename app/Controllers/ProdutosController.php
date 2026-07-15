<?php
namespace App\Controllers;
use App\Models\{ProdutoModel, VendaModel, AlunoModel};

class ProdutosController extends BaseController
{
    private ProdutoModel $model;
    public function __construct() { $this->model = new ProdutoModel(); }

    public function index()
    {
        $this->requireLogin();
        $busca = $this->request->getGet('q');
        $cat   = $this->request->getGet('categoria');
        $db    = \Config\Database::connect();

        $query = $this->model->select('produtos.*, cp.nome as categoria')
                             ->join('categorias_produto cp','cp.id=produtos.categoria_id');
        if ($busca) $query->like('produtos.nome',$busca);
        if ($cat)   $query->where('produtos.categoria_id',$cat);
        $produtos = $query->where('produtos.ativo',1)->orderBy('produtos.nome')->findAll();

        $categorias = $db->query("SELECT * FROM categorias_produto ORDER BY nome")->getResultArray();
        $estoqueBaixo = count($this->model->estoqueBaixo());

        return view('layout/main', [
            'titulo' => 'Produtos',
            'pagina' => 'produtos/index',
            'dados'  => compact('produtos','categorias','busca','cat','estoqueBaixo'),
        ]);
    }

    public function novo()
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $categorias = $db->query("SELECT * FROM categorias_produto ORDER BY nome")->getResultArray();
        return view('layout/main', [
            'titulo' => 'Novo Produto',
            'pagina' => 'produtos/form',
            'dados'  => ['produto'=>null,'categorias'=>$categorias],
        ]);
    }

    public function salvar()
    {
        $this->requireLogin();
        $dados = $this->request->getPost();
        if (empty($dados['codigo'])) {
            $dados['codigo'] = 'PRD'.str_pad(rand(1,9999),5,'0',STR_PAD_LEFT);
        }
        $this->model->save($dados);
        return redirect()->to(base_url('produtos'))->with('sucesso','Produto cadastrado!');
    }

    public function editar(int $id)
    {
        $this->requireLogin();
        $produto = $this->model->find($id);
        $db = \Config\Database::connect();
        $categorias = $db->query("SELECT * FROM categorias_produto ORDER BY nome")->getResultArray();
        return view('layout/main', [
            'titulo' => 'Editar Produto',
            'pagina' => 'produtos/form',
            'dados'  => compact('produto','categorias'),
        ]);
    }

    public function atualizar(int $id)
    {
        $this->requireLogin();
        $this->model->update($id, $this->request->getPost());
        return redirect()->to(base_url('produtos'))->with('sucesso','Produto atualizado!');
    }

    public function excluir(int $id)
    {
        $this->requireLogin();
        $this->model->update($id, ['ativo'=>0]);
        return redirect()->to(base_url('produtos'))->with('sucesso','Produto desativado.');
    }

    public function vitrine()
    {
        $this->requireLogin();
        $produtos = $this->model->vitrine();
        $alunos   = (new AlunoModel())->getAtivos();
        return view('layout/main', [
            'titulo' => 'Vitrine / PDV',
            'pagina' => 'produtos/vitrine',
            'dados'  => compact('produtos','alunos'),
        ]);
    }

    public function vender()
    {
        $this->requireLogin();
        $post  = $this->request->getPost();
        $itens = $post['itens'] ?? [];

        if (empty($itens)) {
            return redirect()->back()->with('erro','Nenhum item selecionado.');
        }

        $db       = \Config\Database::connect();
        $total    = 0;
        $linhas   = [];
        foreach ($itens as $item) {
            $prod = $this->model->find($item['produto_id']);
            if (!$prod || $prod['estoque'] < $item['qtd']) {
                return redirect()->back()->with('erro',"Estoque insuficiente para {$prod['nome']}.");
            }
            $sub   = $prod['preco_venda'] * $item['qtd'];
            $total += $sub;
            $linhas[] = ['produto_id'=>$prod['id'],'quantidade'=>$item['qtd'],'preco_unit'=>$prod['preco_venda'],'subtotal'=>$sub];
        }

        $vendaModel = new VendaModel();
        $vendaModel->save([
            'aluno_id'   => $post['aluno_id'] ?: null,
            'usuario_id' => $this->session->get('usuario_id'),
            'total'      => $total,
            'desconto'   => $post['desconto'] ?? 0,
            'forma_pag'  => $post['forma_pag'],
        ]);
        $vendaId = $vendaModel->getInsertID();

        foreach ($linhas as $l) {
            $l['venda_id'] = $vendaId;
            $db->table('venda_itens')->insert($l);
            $db->table('produtos')->where('id',$l['produto_id'])->set('estoque','estoque-'.$l['quantidade'],false)->update();
        }

        // Lança receita financeira
        $db->table('lancamentos')->insert([
            'tipo'         => 'receita',
            'categoria_id' => 3, // Produto
            'descricao'    => "Venda #{$vendaId}",
            'valor'        => $total - ($post['desconto'] ?? 0),
            'data_venc'    => date('Y-m-d'),
            'data_pag'     => date('Y-m-d'),
            'status'       => 'pago',
            'forma_pag'    => $post['forma_pag'],
            'aluno_id'     => $post['aluno_id'] ?: null,
        ]);

        return redirect()->to(base_url('produtos/vitrine'))->with('sucesso',"Venda #{$vendaId} finalizada! Total: R$ ".number_format($total,2,',','.'));
    }

    public function vendas()
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $vendas = $db->query("
            SELECT v.*, a.nome as aluno_nome, u.nome as vendedor
            FROM vendas v
            LEFT JOIN alunos a ON a.id=v.aluno_id
            LEFT JOIN usuarios u ON u.id=v.usuario_id
            ORDER BY v.created_at DESC LIMIT 50
        ")->getResultArray();
        return view('layout/main', [
            'titulo' => 'Histórico de Vendas',
            'pagina' => 'produtos/vendas',
            'dados'  => compact('vendas'),
        ]);
    }

    public function estoqueBaixo()
    {
        $this->requireLogin();
        $produtos = $this->model->estoqueBaixo();
        return view('layout/main', [
            'titulo' => 'Estoque Baixo',
            'pagina' => 'produtos/estoque_baixo',
            'dados'  => compact('produtos'),
        ]);
    }
}
