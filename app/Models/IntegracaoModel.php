<?php
namespace App\Models;
use CodeIgniter\Model;

class IntegracaoModel extends Model
{
    protected $table         = 'integracoes_parceiros';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'parceiro', 'ativo', 'api_key', 'webhook_secret',
        'id_parceiro_academia', 'config_extra',
    ];

    /**
     * Retorna a configuração de um parceiro específico ('gympass' | 'totalpass').
     */
    public function getPorParceiro(string $parceiro): ?array
    {
        return $this->where('parceiro', $parceiro)->first();
    }

    public function estaAtivo(string $parceiro): bool
    {
        $config = $this->getPorParceiro($parceiro);
        return (bool) ($config['ativo'] ?? false);
    }
}
