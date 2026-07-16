<?php
namespace App\Libraries;

/**
 * Contrato comum para integrações de check-in de benefícios (GymPass/Wellhub, TotalPass, etc).
 *
 * Cada parceiro tem seu próprio formato de payload de webhook e seu próprio
 * fluxo de autenticação/confirmação — a interface só garante que o
 * WebhookController consiga tratar qualquer parceiro de forma uniforme.
 */
interface CheckinParceiroInterface
{
    /**
     * Valida se a requisição realmente veio do parceiro (assinatura HMAC,
     * header de API Key, etc). Deve ser chamado ANTES de processar o payload.
     */
    public function validarOrigem(string $corpoBruto, array $headers): bool;

    /**
     * Extrai do payload os dados relevantes do check-in de forma padronizada:
     * ['external_id' => ..., 'identificador_aluno' => ..., 'dados_extra' => [...]]
     */
    public function extrairDadosCheckin(array $payload): array;

    /**
     * Confirma/valida o check-in diretamente na API do parceiro, quando o
     * fluxo exigir uma chamada de confirmação (ex.: Wellhub Access Control API).
     * Retorna true se a confirmação foi aceita (ou se o parceiro não exige
     * confirmação ativa, apenas o webhook).
     */
    public function confirmarCheckin(string $identificadorAluno, string $externalId): bool;
}
