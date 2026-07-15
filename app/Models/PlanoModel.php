<?php
namespace App\Models;
use CodeIgniter\Model;

class PlanoModel extends Model
{
    protected $table = 'planos';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['nome','descricao','valor','duracao_dias','ativo'];
}
