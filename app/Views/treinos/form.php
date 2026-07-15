<?php $d=$dados; $al=$d['aluno']; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Nova Ficha – <?= esc($al['nome']) ?></h5>
  <a href="<?= base_url('alunos/ver/'.$al['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<form method="POST" action="<?= base_url('treinos/salvar-ficha') ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="aluno_id" value="<?= $al['id'] ?>">

  <div class="card card-dash mb-4">
    <div class="card-header-dash"><i class="bi bi-info-circle me-2 text-primary"></i>Informações da Ficha</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-5">
          <label class="form-label fw-semibold">Nome da Ficha *</label>
          <input type="text" name="nome" class="form-control" placeholder="Ex: Ficha A – Peito e Tríceps" required>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Objetivo</label>
          <input type="text" name="objetivo" class="form-control" placeholder="Hipertrofia, Resistência...">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Válida até</label>
          <input type="date" name="validade" class="form-control" value="<?= date('Y-m-d', strtotime('+90 days')) ?>">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Observações</label>
          <textarea name="observacoes" class="form-control" rows="2" placeholder="Instruções gerais..."></textarea>
        </div>
      </div>
    </div>
  </div>

  <div class="card card-dash mb-4">
    <div class="card-header-dash d-flex justify-content-between align-items-center">
      <span><i class="bi bi-list-ol me-2 text-success"></i>Exercícios</span>
      <button type="button" class="btn btn-sm btn-success" onclick="addExercicio()">
        <i class="bi bi-plus-lg me-1"></i>Adicionar Exercício
      </button>
    </div>
    <div class="card-body">
      <div id="exerciciosList">
        <!-- Linha modelo -->
        <div class="exercicio-row card mb-3 border-0 bg-light" id="ex-0">
          <div class="card-body py-2">
            <div class="row g-2 align-items-end">
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Exercício</label>
                <select name="exercicio_id[]" class="form-select form-select-sm">
                  <option value="">Selecionar...</option>
                  <?php $grupo=''; foreach($d['exercicios'] as $ex): ?>
                    <?php if($ex['grupo_muscular']!==$grupo): $grupo=$ex['grupo_muscular']; ?>
                    <optgroup label="<?= esc($grupo) ?>">
                    <?php endif; ?>
                    <option value="<?= $ex['id'] ?>"><?= esc($ex['nome']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-1">
                <label class="form-label small fw-semibold">Séries</label>
                <input type="text" name="serie[]" class="form-control form-control-sm" placeholder="3">
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-semibold">Repetições</label>
                <input type="text" name="repeticoes[]" class="form-control form-control-sm" placeholder="12-15">
              </div>
              <div class="col-md-2">
                <label class="form-label small fw-semibold">Carga</label>
                <input type="text" name="carga[]" class="form-control form-control-sm" placeholder="20kg">
              </div>
              <div class="col-md-1">
                <label class="form-label small fw-semibold">Descanso</label>
                <input type="text" name="descanso[]" class="form-control form-control-sm" placeholder="60s">
              </div>
              <div class="col-md-1">
                <label class="form-label small fw-semibold">Técnica</label>
                <input type="text" name="tecnica[]" class="form-control form-control-sm" placeholder="Drop-set">
              </div>
              <div class="col-md-1 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeEx(this)"><i class="bi bi-trash"></i></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex gap-2 justify-content-end">
    <a href="<?= base_url('alunos/ver/'.$al['id']) ?>" class="btn btn-outline-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Salvar Ficha</button>
  </div>
</form>

<script>
let exCount = 1;
const exOpts = document.querySelector('#ex-0 select').innerHTML;

function addExercicio(){
  const div = document.createElement('div');
  div.className = 'exercicio-row card mb-3 border-0 bg-light';
  div.id = 'ex-'+exCount++;
  div.innerHTML = document.getElementById('ex-0').innerHTML.replace(/onclick="removeEx\(this\)"/g,'onclick="removeEx(this)"');
  div.querySelector('select').innerHTML = exOpts;
  document.getElementById('exerciciosList').appendChild(div);
}
function removeEx(btn){ btn.closest('.exercicio-row').remove(); }
</script>
