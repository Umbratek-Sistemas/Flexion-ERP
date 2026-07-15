<?php
namespace App\Controllers;
use App\Models\{FichaTreinoModel, ExercicioModel, AlunoModel};

class TreinosController extends BaseController
{
    public function index()
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $fichas = $db->query("
            SELECT f.*, a.nome as aluno_nome, u.nome as professor_nome
            FROM fichas_treino f
            JOIN alunos a ON a.id = f.aluno_id
            LEFT JOIN usuarios u ON u.id = f.professor_id
            ORDER BY f.created_at DESC LIMIT 50
        ")->getResultArray();

        return view('layout/main', [
            'titulo' => 'Fichas de Treino',
            'pagina' => 'treinos/index',
            'dados'  => compact('fichas'),
        ]);
    }

    public function novaFicha(int $alunoId)
    {
        $this->requireLogin();
        $aluno     = (new AlunoModel())->find($alunoId);
        $exercicios = (new ExercicioModel())->orderBy('grupo_muscular')->orderBy('nome')->findAll();
        return view('layout/main', [
            'titulo' => 'Nova Ficha de Treino',
            'pagina' => 'treinos/form',
            'dados'  => compact('aluno','exercicios'),
        ]);
    }

    public function salvarFicha()
    {
        $this->requireLogin();
        $post = $this->request->getPost();
        $fichaModel = new FichaTreinoModel();

        $fichaModel->save([
            'aluno_id'     => $post['aluno_id'],
            'professor_id' => $this->session->get('usuario_id'),
            'nome'         => $post['nome'],
            'objetivo'     => $post['objetivo'] ?? null,
            'validade'     => $post['validade'] ?? null,
            'observacoes'  => $post['observacoes'] ?? null,
        ]);

        $fichaId = $fichaModel->getInsertID();
        $db = \Config\Database::connect();

        // Salvar exercícios
        if (!empty($post['exercicio_id'])) {
            foreach ($post['exercicio_id'] as $i => $exId) {
                if (empty($exId)) continue;
                $db->table('ficha_exercicios')->insert([
                    'ficha_id'     => $fichaId,
                    'exercicio_id' => $exId,
                    'serie'        => $post['serie'][$i] ?? null,
                    'repeticoes'   => $post['repeticoes'][$i] ?? null,
                    'carga'        => $post['carga'][$i] ?? null,
                    'descanso'     => $post['descanso'][$i] ?? null,
                    'tecnica'      => $post['tecnica'][$i] ?? null,
                    'ordem'        => $i + 1,
                ]);
            }
        }

        return redirect()->to(base_url("treinos/ver/{$fichaId}"))->with('sucesso', 'Ficha criada com sucesso!');
    }

    public function ver(int $id)
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $ficha = $db->query("
            SELECT f.*, a.nome as aluno_nome, a.id as aluno_id, u.nome as professor_nome
            FROM fichas_treino f
            JOIN alunos a ON a.id = f.aluno_id
            LEFT JOIN usuarios u ON u.id = f.professor_id
            WHERE f.id = ?
        ", [$id])->getRowArray();

        $exercicios = $db->query("
            SELECT fe.*, e.nome, e.grupo_muscular, e.equipamento, e.video_url
            FROM ficha_exercicios fe
            JOIN exercicios e ON e.id = fe.exercicio_id
            WHERE fe.ficha_id = ?
            ORDER BY fe.ordem
        ", [$id])->getResultArray();

        return view('layout/main', [
            'titulo' => 'Ficha de Treino',
            'pagina' => 'treinos/ver',
            'dados'  => compact('ficha','exercicios'),
        ]);
    }

    public function imprimir(int $id)
    {
        $this->requireLogin();
        $db = \Config\Database::connect();
        $ficha = $db->query("
            SELECT f.*, a.nome as aluno_nome, a.foto, u.nome as professor_nome
            FROM fichas_treino f
            JOIN alunos a ON a.id = f.aluno_id
            LEFT JOIN usuarios u ON u.id = f.professor_id
            WHERE f.id = ?
        ", [$id])->getRowArray();
        $exercicios = $db->query("
            SELECT fe.*, e.nome, e.grupo_muscular, e.equipamento
            FROM ficha_exercicios fe
            JOIN exercicios e ON e.id = fe.exercicio_id
            WHERE fe.ficha_id = ?
            ORDER BY fe.ordem
        ", [$id])->getResultArray();
        return view('treinos/imprimir', compact('ficha','exercicios'));
    }

    public function excluir(int $id)
    {
        $this->requireLogin();
        (new FichaTreinoModel())->delete($id);
        return redirect()->to(base_url('treinos'))->with('sucesso', 'Ficha excluída.');
    }

    public function exercicios()
    {
        $this->requireLogin();
        $exercicios = (new ExercicioModel())->orderBy('grupo_muscular')->orderBy('nome')->findAll();
        return view('layout/main', [
            'titulo' => 'Banco de Exercícios',
            'pagina' => 'treinos/exercicios',
            'dados'  => compact('exercicios'),
        ]);
    }

    public function salvarExercicio()
    {
        $this->requireLogin();
        (new ExercicioModel())->save($this->request->getPost());
        return redirect()->to(base_url('treinos/exercicios'))->with('sucesso', 'Exercício salvo!');
    }
}
