<?php
namespace App\Models;
use CodeIgniter\Model;

class FichaTreinoModel extends Model
{
    protected $table = 'fichas_treino';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['aluno_id','professor_id','nome','objetivo','validade','ativa','observacoes'];
}
