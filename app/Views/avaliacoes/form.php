<?php $d=$dados; $al=$d['aluno']; $u=$d['ultima']; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Nova Avaliação – <?= esc($al['nome']) ?></h5>
  <a href="<?= base_url('alunos/ver/'.$al['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<form method="POST" action="<?= base_url('avaliacoes/salvar') ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="aluno_id" value="<?= $al['id'] ?>">

  <div class="row g-4">
    <div class="col-12">
      <div class="card card-dash">
        <div class="card-header-dash"><i class="bi bi-person-fill me-2 text-primary"></i>Dados Gerais</div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-3">
              <label class="form-label fw-semibold">Data da Avaliação</label>
              <input type="date" name="data_avaliacao" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-2">
              <label class="form-label fw-semibold">Peso (kg)</label>
              <input type="number" name="peso" class="form-control" step="0.01" value="<?= $u['peso']??'' ?>" id="peso">
            </div>
            <div class="col-md-2">
              <label class="form-label fw-semibold">Altura (m)</label>
              <input type="number" name="altura" class="form-control" step="0.01" value="<?= $u['altura']??'' ?>" id="altura">
            </div>
            <div class="col-md-2">
              <label class="form-label fw-semibold">IMC</label>
              <input type="number" name="imc" class="form-control" step="0.01" id="imc" readonly>
            </div>
            <div class="col-md-2">
              <label class="form-label fw-semibold">% Gordura</label>
              <input type="number" name="gordura_corporal" class="form-control" step="0.01" value="<?= $u['gordura_corporal']??'' ?>">
            </div>
            <div class="col-md-2">
              <label class="form-label fw-semibold">Massa Muscular (kg)</label>
              <input type="number" name="massa_muscular" class="form-control" step="0.01" value="<?= $u['massa_muscular']??'' ?>">
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card card-dash h-100">
        <div class="card-header-dash"><i class="bi bi-rulers me-2 text-warning"></i>Circunferências (cm)</div>
        <div class="card-body">
          <div class="row g-2">
            <?php $circs=['circ_pescoco'=>'Pescoço','circ_torax'=>'Tórax','circ_cintura'=>'Cintura','circ_quadril'=>'Quadril','circ_braco_d'=>'Braço Dir.','circ_braco_e'=>'Braço Esq.','circ_coxa_d'=>'Coxa Dir.','circ_coxa_e'=>'Coxa Esq.','circ_panturrilha'=>'Panturrilha']; ?>
            <?php foreach($circs as $f=>$l): ?>
            <div class="col-md-4">
              <label class="form-label small fw-semibold"><?= $l ?></label>
              <input type="number" name="<?= $f ?>" class="form-control form-control-sm" step="0.1" value="<?= $u[$f]??'' ?>">
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card card-dash mb-3">
        <div class="card-header-dash"><i class="bi bi-pin-map me-2 text-danger"></i>Dobras Cutâneas (mm)</div>
        <div class="card-body">
          <div class="row g-2">
            <?php $dobras=['dc_tricipital'=>'Tricipital','dc_subescapular'=>'Subescapular','dc_abdominal'=>'Abdominal','dc_suprailiaca'=>'Suprailíaca','dc_coxa'=>'Coxa']; ?>
            <?php foreach($dobras as $f=>$l): ?>
            <div class="col-md-4">
              <label class="form-label small fw-semibold"><?= $l ?></label>
              <input type="number" name="<?= $f ?>" class="form-control form-control-sm" step="0.1" value="<?= $u[$f]??'' ?>">
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class="card card-dash">
        <div class="card-header-dash"><i class="bi bi-heart-pulse me-2 text-danger"></i>Testes Clínicos</div>
        <div class="card-body">
          <div class="row g-2">
            <div class="col-md-3"><label class="form-label small fw-semibold">PA Sistólica</label><input type="number" name="pa_sistolica" class="form-control form-control-sm" value="<?= $u['pa_sistolica']??'' ?>"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">PA Diastólica</label><input type="number" name="pa_diastolica" class="form-control form-control-sm" value="<?= $u['pa_diastolica']??'' ?>"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">FC Repouso</label><input type="number" name="fc_repouso" class="form-control form-control-sm" value="<?= $u['fc_repouso']??'' ?>"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Flexibilidade (cm)</label><input type="number" name="flexibilidade" class="form-control form-control-sm" step="0.1" value="<?= $u['flexibilidade']??'' ?>"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card card-dash"><div class="card-body">
        <label class="form-label fw-semibold">Observações</label>
        <textarea name="observacoes" class="form-control" rows="3" placeholder="Observações gerais da avaliação..."></textarea>
      </div></div>
    </div>

    <div class="col-12 d-flex gap-2 justify-content-end">
      <a href="<?= base_url('alunos/ver/'.$al['id']) ?>" class="btn btn-outline-secondary">Cancelar</a>
      <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Salvar Avaliação</button>
    </div>
  </div>
</form>

<script>
function calcIMC(){
  const p=parseFloat(document.getElementById('peso').value);
  const h=parseFloat(document.getElementById('altura').value);
  if(p>0&&h>0) document.getElementById('imc').value=(p/(h*h)).toFixed(2);
}
document.getElementById('peso').addEventListener('input',calcIMC);
document.getElementById('altura').addEventListener('input',calcIMC);
calcIMC();
</script>
