<?php
namespace App\Controllers;

use App\Libraries\GympassService;
use App\Libraries\TotalPassService;
use App\Libraries\CheckinParceiroInterface;
use App\Models\{AlunoModel, AcessoModel, CheckinParceiroModel, IntegracaoModel};

/**
 * Endpoints públicos que recebem a notificação de check-in em tempo real
 * do GymPass/Wellhub e da TotalPass. NÃO exigem login (são chamados pelos
 * servidores do parceiro, não por um usuário do sistema) — a autenticidade
 * é garantida pela validação de assinatura/token feita em cada Service.
 *
 * URLs a cadastrar no credenciamento de cada parceiro:
 *   GymPass:   {base_url}/webhooks/gympass
 *   TotalPass: {base_url}/webhooks/totalpass
 */
class WebhookController extends BaseController
{
    public function gympass()
    {
        return $this->processar('gympass', new GympassService());
    }

    public function totalpass()
    {
        return $this->processar('totalpass', new TotalPassService());
    }

    private function processar(string $parceiro, CheckinParceiroInterface $service)
    {
        $integracaoModel = new IntegracaoModel();
        if (!$integracaoModel->estaAtivo($parceiro)) {
            return $this->response->setStatusCode(403)->setJSON([
                'status' => 'error', 'message' => 'Integração não está ativa.',
            ]);
        }

        $corpoBruto = $this->request->getBody();
        $headers    = $this->normalizarHeaders();

        if (!$service->validarOrigem($corpoBruto, $headers)) {
            log_message('warning', "Webhook {$parceiro}: assinatura/token inválido.");
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error', 'message' => 'Assinatura inválida.',
            ]);
        }

        $payload = json_decode($corpoBruto, true) ?? [];
        $dados   = $service->extrairDadosCheckin($payload);

        $externalId  = $dados['external_id'];
        $identificador = $dados['identificador_aluno'];

        if (empty($externalId) || empty($identificador)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error', 'message' => 'Payload de check-in incompleto.',
            ]);
        }

        $checkinModel = new CheckinParceiroModel();

        // Idempotência: o parceiro pode reenviar o mesmo evento.
        if ($checkinModel->jaProcessado($parceiro, $externalId)) {
            return $this->response->setJSON([
                'status' => 'success', 'message' => 'Check-in já processado anteriormente.',
            ]);
        }

        $checkinId = $checkinModel->insert([
            'parceiro'             => $parceiro,
            'external_id'          => $externalId,
            'identificador_aluno'  => $identificador,
            'payload'              => json_encode($dados['dados_extra']),
            'status'               => 'pendente_vinculo',
            'recebido_em'          => date('Y-m-d H:i:s'),
        ], true);

        $alunoModel = new AlunoModel();
        $aluno = $alunoModel->buscarPorIdentificadorParceiro($parceiro, $identificador);

        if (!$aluno) {
            $checkinModel->update($checkinId, [
                'mensagem' => 'Nenhum aluno encontrado com esse identificador. Vincule manualmente.',
            ]);
            // Respondemos "success" ao parceiro para não gerar reenvios — o
            // problema é nosso cadastro, não a entrega do evento.
            return $this->response->setJSON([
                'status' => 'success', 'message' => 'Check-in recebido, aguardando vínculo manual do aluno.',
            ]);
        }

        if ($aluno['status'] !== 'ativo') {
            $checkinModel->update($checkinId, [
                'aluno_id' => $aluno['id'],
                'status'   => 'erro',
                'mensagem' => "Aluno com status '{$aluno['status']}' — acesso não liberado.",
                'processado_em' => date('Y-m-d H:i:s'),
            ]);
            return $this->response->setJSON([
                'status' => 'error', 'message' => 'Aluno inativo/suspenso. Acesso não liberado.',
            ]);
        }

        // Nota: alunos GymPass/TotalPass geralmente NÃO possuem uma matrícula
        // paga na academia — o pagamento é feito diretamente à plataforma do
        // benefício. Por isso, diferente do check-in manual da recepção,
        // aqui não exigimos `matriculas` ativa: basta o cadastro do aluno
        // estar com status 'ativo' (não suspenso/cancelado/inadimplente
        // localmente) para liberar o acesso.

        // Confirma o check-in de volta no parceiro (quando o fluxo exigir).
        $confirmado = $service->confirmarCheckin($identificador, $externalId);
        if (!$confirmado) {
            $checkinModel->update($checkinId, [
                'aluno_id' => $aluno['id'],
                'status'   => 'erro',
                'mensagem' => 'Falha ao confirmar check-in na API do parceiro.',
                'processado_em' => date('Y-m-d H:i:s'),
            ]);
            return $this->response->setStatusCode(502)->setJSON([
                'status' => 'error', 'message' => 'Falha ao confirmar check-in no parceiro.',
            ]);
        }

        $acessoId = (new AcessoModel())->insert([
            'aluno_id'            => $aluno['id'],
            'canal'               => $parceiro,
            'checkin_parceiro_id' => $checkinId,
            'validado_auto'       => 1,
        ], true);

        $checkinModel->marcarValidado($checkinId, $aluno['id'], $acessoId);

        return $this->response->setJSON([
            'status' => 'success', 'message' => "Bem-vindo, {$aluno['nome']}! Acesso liberado via " . ucfirst($parceiro) . '.',
        ]);
    }

    private function normalizarHeaders(): array
    {
        $headers = [];
        foreach ($this->request->headers() as $nome => $header) {
            $headers[strtolower($nome)] = $header->getValue();
        }
        return $headers;
    }
}
