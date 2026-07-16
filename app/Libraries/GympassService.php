<?php
namespace App\Libraries;

use App\Models\IntegracaoModel;
use CodeIgniter\HTTP\CURLRequest;

/**
 * Integração com a Wellhub (GymPass) Access Control API.
 *
 * Fluxo real (conforme documentação pública do Wellhub Developers Portal):
 *  1. O aluno faz check-in pelo app do GymPass/Wellhub.
 *  2. O Wellhub notifica nosso sistema via webhook (evento de check-in),
 *     assinado com HMAC-SHA1 no header `X-Gympass-Signature`.
 *  3. Nosso sistema confirma o check-in de volta na Access Control API do
 *     Wellhub, usando o token Bearer fornecido no credenciamento, dentro da
 *     janela de expiração do check-in.
 *
 * IMPORTANTE: a URL exata da Access Control API e o nome definitivo de
 * alguns campos do payload só são fornecidos pelo Wellhub após o
 * credenciamento da academia (portal de parceiros). Os pontos abaixo estão
 * marcados com TODO — ajuste assim que tiver a credencial e a doc completa
 * em mãos (https://developers.gympass.com/product/access-control-api).
 */
class GympassService implements CheckinParceiroInterface
{
    // TODO: confirmar o endpoint definitivo da Access Control API com o Wellhub.
    private string $baseUrl = 'https://api.wellhub.com/access-control/v1';

    private array $config;

    public function __construct()
    {
        $this->config = (new IntegracaoModel())->getPorParceiro('gympass') ?? [];
    }

    public function validarOrigem(string $corpoBruto, array $headers): bool
    {
        $secret = $this->config['webhook_secret'] ?? null;
        if (empty($secret)) {
            log_message('warning', 'GympassService: webhook_secret não configurado — assinatura não validada.');
            return false;
        }

        // Header case-insensitive
        $assinaturaRecebida = $headers['x-gympass-signature'] ?? $headers['X-Gympass-Signature'] ?? null;
        if (!$assinaturaRecebida) {
            return false;
        }

        $assinaturaCalculada = hash_hmac('sha1', $corpoBruto, $secret);

        return hash_equals($assinaturaCalculada, $assinaturaRecebida);
    }

    public function extrairDadosCheckin(array $payload): array
    {
        // Nomes de campo baseados no padrão de eventos de check-in do Wellhub.
        // TODO: validar contra o payload real recebido em produção/sandbox.
        return [
            'external_id'          => (string) ($payload['check_in_id'] ?? $payload['id'] ?? ''),
            'identificador_aluno'  => (string) ($payload['gympass_id'] ?? $payload['user_id'] ?? ''),
            'dados_extra'          => $payload,
        ];
    }

    public function confirmarCheckin(string $identificadorAluno, string $externalId): bool
    {
        $token = $this->config['api_key'] ?? null;
        if (empty($token)) {
            log_message('error', 'GympassService: api_key (token de acesso) não configurado.');
            return false;
        }

        try {
            /** @var CURLRequest $client */
            $client = \Config\Services::curlrequest();
            $response = $client->request('POST', "{$this->baseUrl}/checkins/{$externalId}/confirm", [
                'headers' => [
                    'Authorization' => "Bearer {$token}",
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'gympass_id' => $identificadorAluno,
                ],
                'http_errors' => false,
                'timeout'     => 8,
            ]);

            $status = $response->getStatusCode();
            if ($status >= 200 && $status < 300) {
                return true;
            }

            log_message('error', "GympassService: falha ao confirmar check-in ({$status}): " . $response->getBody());
            return false;
        } catch (\Throwable $e) {
            log_message('error', 'GympassService: erro ao confirmar check-in — ' . $e->getMessage());
            return false;
        }
    }
}
