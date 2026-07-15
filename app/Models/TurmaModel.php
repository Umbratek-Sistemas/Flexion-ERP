<?php
namespace App\Models;
use CodeIgniter\Model;

class TurmaModel extends Model
{
    protected $table = 'turmas';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['nome','modalidade_id','professor_id','vagas','dias_semana','horario_ini','horario_fim','sala','ativa'];

    public function comDetalhes(): array
    {
        return $this->select('turmas.*, m.nome as modalidade, m.cor, u.nome as professor,
                              (SELECT COUNT(*) FROM turma_alunos ta WHERE ta.turma_id = turmas.id) as inscritos')
                    ->join('modalidades m','m.id = turmas.modalidade_id')
                    ->join('usuarios u','u.id = turmas.professor_id','left')
                    ->where('turmas.ativa',1)
                    ->orderBy('turmas.horario_ini')
                    ->findAll();
    }
}
