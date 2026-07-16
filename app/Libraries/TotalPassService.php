<?php
namespace App\Libraries;

use App\Models\IntegracaoModel;

/**
 * Integração com a TotalPass (Integração Completa / Validação Automática).
 *
 * Fluxo real (conforme central de ajuda de parceiros TotalPass):
 *  1. O aluno faz check-in pelo app do TotalPass, dentro de um raio de
 *     ~150m da academia (geolocalização validada pelo próprio TotalPass).
 *  2. Com a "Integração Completa" ativa, o TotalPass envia automaticamente
 *     os dados do check-in para o sistema de gestão parceiro — não é
 *     necessário confirmar manualmente pelo Portal de Academias.
 *  3. O identificador do aluno costuma ser o CPF cadastrado no perfil
 *     TotalPass (chamado de "Token" na documentação deles).
 *
 * IMPORTANTE: a TotalPass fornece a API Key (formato
 * XXXXXXXX-XXXX-XXXX-XXXX-XXXXXXXXXXXX) e a URL/segredo do webhook somente
 * após o credenciamento da academia como parceiro integrado. Os pontos
 * abaixo estão marcados com TODO — ajuste conforme a documentação que a
 * TotalPass fornecer no processo de ativação.
 */
class TotalPassService implements CheckinParceiroInterface
{
    private array $config;

    public function __construct()
    {
        $this->config = (new IntegracaoModel())->getPorParceiro('totalpass') ?? [];
    }

    public function validarOrigem(string $corpoBruto, array $headers): bool
    {
        $apiKey = $this->config['api_key'] ?? null;
        if (empty($apiKey)) {
            log_message('warning', 'TotalPassService: api_key não configurada — requisição não validada.');
            return false;
        }

        // TODO: confirmar o header exato usado pela TotalPass para autenticar o
        // webhook (ex.: 'Authorization', 'X-TotalPass-Key'). Mantemos as duas
        // opções mais prováveis por enquanto.
        $chaveRecebida = $headers['x-totalpass-key']
            ?? $headers['authorization']
            ?? $headers['Authorization']
            ?? null;

        if (!$chaveRecebida) {
            return false;
        }

        $chaveRecebida = str_ireplace('Bearer ', '', $chaveRecebida);

        return hash_equals($apiKey, $chaveRecebida);
    }

    public function extrairDadosCheckin(array $payload): array
    {
        // TODO: validar contra o payload real recebido em produção/sandbox.
        return [
            'external_id'         => (string) ($payload['checkin_id'] ?? $payload['id'] ?? ''),
            'identificador_aluno' => (string) ($payload['token'] ?? $payload['cpf'] ?? $payload['user_token'] ?? ''),
            'dados_extra'         => $payload,
        ];
    }

    public function confirmarCheckin(string $identificadorAluno, string $externalId): bool
    {
        // Na "Integração Completa" a validação já é feita pela própria TotalPass
        // antes de nos notificar (checagem de geolocalização + assinatura ativa).
        // Não há chamada de confirmação adicional a fazer — apenas registramos
        // o acesso no nosso sistema.
        return true;
    }
}
