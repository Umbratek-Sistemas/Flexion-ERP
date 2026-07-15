<?php
namespace App\Models;
use CodeIgniter\Model;

class MatriculaModel extends Model
{
    protected $table = 'matriculas';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['aluno_id','plano_id','data_inicio','data_fim','valor','desconto','status'];

    public function getAtivaPorAluno(int $alunoId): ?array
    {
        return $this->where('aluno_id', $alunoId)->where('status','ativa')->orderBy('data_fim','DESC')->first();
    }

    public function vencendoEm(int $dias = 7): array
    {
        return $this->select('matriculas.*, alunos.nome, alunos.telefone, alunos.email')
                    ->join('alunos','alunos.id = matriculas.aluno_id')
                    ->where('matriculas.status','ativa')
                    ->where('data_fim <=', date('Y-m-d', strtotime("+{$dias} days")))
                    ->where('data_fim >=', date('Y-m-d'))
                    ->orderBy('data_fim')
                    ->findAll();
    }
}
