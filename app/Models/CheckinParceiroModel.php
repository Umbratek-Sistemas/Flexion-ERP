<?php
namespace App\Models;
use CodeIgniter\Model;

class CheckinParceiroModel extends Model
{
    protected $table         = 'checkins_parceiros';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'parceiro', 'external_id', 'identificador_aluno', 'aluno_id',
        'acesso_id', 'payload', 'status', 'mensagem',
        'recebido_em', 'processado_em',
    ];

    /**
     * Evita processar o mesmo check-in duas vezes (webhooks podem reenviar).
     */
    public function jaProcessado(string $parceiro, string $externalId): bool
    {
        return (bool) $this->where('parceiro', $parceiro)
            ->where('external_id', $externalId)
            ->first();
    }

    public function pendentes(): array
    {
        return $this->select('checkins_parceiros.*')
            ->where('status', 'pendente_vinculo')
            ->orderBy('recebido_em', 'DESC')
            ->findAll();
    }

    public function marcarValidado(int $id, int $alunoId, int $acessoId): bool
    {
        return $this->update($id, [
            'aluno_id'      => $alunoId,
            'acesso_id'     => $acessoId,
            'status'        => 'validado',
            'mensagem'      => 'Check-in validado automaticamente.',
            'processado_em' => date('Y-m-d H:i:s'),
        ]);
    }
}
