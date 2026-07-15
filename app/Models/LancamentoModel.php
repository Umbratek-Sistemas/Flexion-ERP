<?php
namespace App\Models;
use CodeIgniter\Model;

class LancamentoModel extends Model
{
    protected $table = 'lancamentos';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'tipo','categoria_id','descricao','valor','data_venc','data_pag',
        'status','forma_pag','aluno_id','matricula_id','observacoes'
    ];

    public function resumoMes(string $mes, string $ano): array
    {
        $db = \Config\Database::connect();
        return $db->query("
            SELECT tipo, SUM(valor) as total, COUNT(*) as qtd
            FROM lancamentos
            WHERE MONTH(data_venc)=? AND YEAR(data_venc)=? AND status != 'cancelado'
            GROUP BY tipo
        ", [$mes, $ano])->getResultArray();
    }

    public function fluxo(int $meses = 6): array
    {
        $db = \Config\Database::connect();
        return $db->query("
            SELECT DATE_FORMAT(data_pag,'%Y-%m') as periodo,
                   tipo, SUM(valor) as total
            FROM lancamentos
            WHERE status='pago'
              AND data_pag >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
            GROUP BY periodo, tipo
            ORDER BY periodo
        ", [$meses])->getResultArray();
    }
}
