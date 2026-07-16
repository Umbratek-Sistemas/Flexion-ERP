<?php
namespace App\Models;
use CodeIgniter\Model;

class AcessoModel extends Model
{
    protected $table = 'acessos';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['aluno_id','entrada','saida','canal','checkin_parceiro_id','validado_auto'];

    public function dentroAgora(): array
    {
        return $this->select('acessos.*, alunos.nome, alunos.foto')
                    ->join('alunos','alunos.id = acessos.aluno_id')
                    ->where('DATE(entrada)', date('Y-m-d'))
                    ->where('saida IS NULL')
                    ->orderBy('entrada','DESC')
                    ->findAll();
    }
}
