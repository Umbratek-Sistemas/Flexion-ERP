<?php
namespace App\Controllers;
use App\Models\{AcessoModel, AlunoModel, MatriculaModel, CheckinParceiroModel};

class AcessoController extends BaseController
{
    public function index()
    {
        $this->requireLogin();
        $acessoModel = new AcessoModel();
        $dentro      = $acessoModel->dentroAgora();
        $acessosHoje = $acessoModel->where('DATE(entrada)', date('Y-m-d'))->countAllResults();
        $pendentesCount = (new CheckinParceiroModel())->where('status', 'pendente_vinculo')->countAllResults();
        return view('layout/main', [
            'titulo' => 'Controle de Acesso',
            'pagina' => 'acesso/index',
            'dados'  => compact('dentro', 'acessosHoje', 'pendentesCount'),
        ]);
    }

    public function registrar()
    {
        $this->requireLogin();

        // Suporta FormData e JSON
        $codigo = $this->request->getPost('codigo');
        if (empty($codigo)) {
            $json   = $this->request->getJSON(true);
            $codigo = $json['codigo'] ?? '';
        }
        $codigo = trim((string) $codigo);

        if (empty($codigo)) {
            return $this->jsonError('Informe o código do aluno.', 422);
        }

        $aluno = (new AlunoModel())
            ->groupStart()
                ->where('codigo', $codigo)
                ->orWhere('cpf', $codigo)
            ->groupEnd()
            ->first();

        if (!$aluno) {
            return $this->jsonError('Aluno não encontrado.', 404);
        }
        if ($aluno['status'] !== 'ativo') {
            return $this->jsonError("Acesso negado: aluno {$aluno['status']}.", 403);
        }

        $mat = (new MatriculaModel())->getAtivaPorAluno($aluno['id']);
        if (!$mat || $mat['data_fim'] < date('Y-m-d')) {
            return $this->jsonError('Matrícula vencida ou inexistente.', 403);
        }

        (new AcessoModel())->insert(['aluno_id' => $aluno['id'], 'canal' => 'recepcao']);

        return $this->jsonSuccess([
            'nome'  => $aluno['nome'],
            'foto'  => $aluno['foto'],
            'plano' => $mat['valor'],
        ], "Bem-vindo, {$aluno['nome']}!");
    }

    public function saida(int $id)
    {
        $this->requireLogin();
        (new AcessoModel())->update($id, ['saida' => date('Y-m-d H:i:s')]);
        return $this->jsonSuccess([], 'Saída registrada.');
    }

    public function historico()
    {
        $this->requireLogin();
        $data = $this->request->getGet('data') ?? date('Y-m-d');
        $db   = \Config\Database::connect();
        $registros = $db->query("
            SELECT ac.*, a.nome, a.codigo, a.foto
            FROM acessos ac
            JOIN alunos a ON a.id = ac.aluno_id
            WHERE DATE(ac.entrada) = ?
            ORDER BY ac.entrada DESC
        ", [$data])->getResultArray();
        return view('layout/main', [
            'titulo' => 'Histórico de Acesso',
            'pagina' => 'acesso/historico',
            'dados'  => compact('registros', 'data'),
        ]);
    }

    public function historicoAluno(int $id)
    {
        $this->requireLogin();
        $aluno = (new AlunoModel())->find($id);
        $db    = \Config\Database::connect();
        $registros = $db->query(
            "SELECT * FROM acessos WHERE aluno_id = ? ORDER BY entrada DESC LIMIT 60",
            [$id]
        )->getResultArray();
        return view('layout/main', [
            'titulo' => 'Acessos do Aluno',
            'pagina' => 'acesso/historico_aluno',
            'dados'  => compact('aluno', 'registros'),
        ]);
    }

    /**
     * Check-ins recebidos via webhook (GymPass/TotalPass) cujo aluno
     * ainda não foi localizado no cadastro — precisam de vínculo manual.
     */
    public function pendentes()
    {
        $this->requireLogin();
        $pendentes = (new CheckinParceiroModel())->pendentes();
        return view('layout/main', [
            'titulo' => 'Check-ins Pendentes de Vínculo',
            'pagina' => 'acesso/pendentes',
            'dados'  => compact('pendentes'),
        ]);
    }

    /**
     * Vincula manualmente um check-in pendente a um aluno já cadastrado,
     * salva o identificador do parceiro no cadastro do aluno (para os
     * próximos check-ins caírem direto no fluxo automático) e libera o
     * acesso retroativamente.
     */
    public function vincular()
    {
        $this->requireLogin();

        $checkinId = (int) $this->request->getPost('checkin_id');
        $alunoId   = (int) $this->request->getPost('aluno_id');

        $checkinModel = new CheckinParceiroModel();
        $checkin      = $checkinModel->find($checkinId);
        $aluno        = (new AlunoModel())->find($alunoId);

        if (!$checkin || !$aluno) {
            return $this->jsonError('Check-in ou aluno não encontrado.', 404);
        }

        $campo = $checkin['parceiro'] === 'gympass' ? 'gympass_id' : 'totalpass_token';
        (new AlunoModel())->update($alunoId, [$campo => $checkin['identificador_aluno']]);

        $acessoId = (new AcessoModel())->insert([
            'aluno_id'            => $alunoId,
            'canal'               => $checkin['parceiro'],
            'checkin_parceiro_id' => $checkinId,
            'validado_auto'       => 0,
        ], true);

        $checkinModel->marcarValidado($checkinId, $alunoId, $acessoId);

        return $this->jsonSuccess([], 'Check-in vinculado e acesso liberado com sucesso!');
    }
}
