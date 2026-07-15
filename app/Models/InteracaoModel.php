<?php
namespace App\Models;
use CodeIgniter\Model;

class InteracaoModel extends Model
{
    protected $table = 'interacoes';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['aluno_id','usuario_id','tipo','descricao'];
    protected $useCreatedAt = true;
    protected $createdField = 'created_at';
}
