<?php
namespace App\Models;
use CodeIgniter\Model;

class AvaliacaoModel extends Model
{
    protected $table = 'avaliacoes';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'aluno_id','professor_id','data_avaliacao',
        'peso','altura','imc','gordura_corporal','massa_muscular',
        'circ_pescoco','circ_torax','circ_cintura','circ_quadril',
        'circ_braco_d','circ_braco_e','circ_coxa_d','circ_coxa_e','circ_panturrilha',
        'dc_tricipital','dc_subescapular','dc_abdominal','dc_suprailiaca','dc_coxa',
        'pa_sistolica','pa_diastolica','fc_repouso','flexibilidade','observacoes'
    ];

    public function historicoPorAluno(int $alunoId): array
    {
        return $this->select('avaliacoes.*, u.nome as professor_nome')
                    ->join('usuarios u','u.id = avaliacoes.professor_id','left')
                    ->where('aluno_id', $alunoId)
                    ->orderBy('data_avaliacao','DESC')
                    ->findAll();
    }
}
