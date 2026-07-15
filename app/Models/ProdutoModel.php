<?php
namespace App\Models;
use CodeIgniter\Model;

class ProdutoModel extends Model
{
    protected $table = 'produtos';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['categoria_id','codigo','nome','descricao','foto','preco_custo','preco_venda','estoque','estoque_min','ativo'];

    public function estoqueBaixo(): array
    {
        return $this->select('produtos.*, cp.nome as categoria')
                    ->join('categorias_produto cp','cp.id = produtos.categoria_id')
                    ->where('produtos.ativo',1)
                    ->where('produtos.estoque <= produtos.estoque_min')
                    ->orderBy('produtos.estoque')
                    ->findAll();
    }

    public function vitrine(): array
    {
        return $this->select('produtos.*, cp.nome as categoria')
                    ->join('categorias_produto cp','cp.id = produtos.categoria_id')
                    ->where('produtos.ativo',1)
                    ->where('produtos.estoque >',0)
                    ->orderBy('cp.nome')->orderBy('produtos.nome')
                    ->findAll();
    }
}
