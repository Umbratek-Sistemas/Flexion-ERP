<?php
namespace App\Models;
use CodeIgniter\Model;

class VendaModel extends Model
{
    protected $table = 'vendas';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['aluno_id','usuario_id','total','desconto','forma_pag','status'];
    protected $useCreatedAt = true;
    protected $createdField = 'created_at';
}
