<?php
namespace App\Models;
use CodeIgniter\Model;

class AlunoModel extends Model
{
    protected $table = 'alunos';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'codigo','nome','cpf','rg','data_nascimento','sexo',
        'telefone','email','endereco','cidade','estado','cep',
        'foto','objetivo','observacoes','status','data_matricula','indicado_por',
        'gympass_id','totalpass_token'
    ];

    protected $validationRules = [
        'nome' => 'required|min_length[3]|max_length[150]',
    ];

    public function getAtivos(): array
    {
        return $this->where('status','ativo')->orderBy('nome')->findAll();
    }

    public function aniversariantesHoje(): array
    {
        return $this->where('DAY(data_nascimento)', date('d'))
                    ->where('MONTH(data_nascimento)', date('m'))
                    ->where('status','ativo')->findAll();
    }

    /**
     * Localiza o aluno pelo identificador usado no parceiro (gympass_id ou totalpass_token).
     */
    public function buscarPorIdentificadorParceiro(string $parceiro, string $identificador): ?array
    {
        $campo = $parceiro === 'gympass' ? 'gympass_id' : 'totalpass_token';

        $aluno = $this->where($campo, $identificador)->first();

        // Fallback: TotalPass costuma usar o CPF como token de identificação.
        if (!$aluno && $parceiro === 'totalpass') {
            $aluno = $this->where('cpf', $identificador)->first();
        }

        return $aluno;
    }
}
