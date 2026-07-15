<?php $d=$dados; $av=$d['avaliacao']; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-0">Avaliação Física</h5>
    <div class="text-muted small">
      <a href="<?= base_url('alunos/ver/'.$av['aluno_id']) ?>" class="text-decoration-none"><?= esc($av['aluno_nome']) ?></a>
      · <?= date('d/m/Y', strtotime($av['data_avaliacao'])) ?>
      · Prof: <?= esc($av['professor_nome'] ?? 'N/A') ?>
    </div>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('avaliacoes/comparar/'.$av['aluno_id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-graph-up me-1"></i>Evolução</a>
    <a href="<?= base_url('avaliacoes/imprimir/'.$av['id']) ?>" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="bi bi-printer me-1"></i>Imprimir</a>
    <a href="<?= base_url('avaliacoes') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
  </div>
</div>

<div class="row g-3">
  <!-- Composição Corporal -->
  <div class="col-md-6">
    <div class="card card-dash">
      <div class="card-header-dash"><i class="bi bi-person-fill me-2 text-primary"></i>Composição Corporal</div>
      <div class="card-body">
        <div class="row g-3 text-center">
          <?php
          $items = [
            ['Peso','peso','kg'],['Altura','altura','m'],['IMC','imc',''],
            ['% Gordura','gordura_corporal','%'],['Massa Muscular','massa_muscular','kg'],
          ];
          foreach($items as [$label, $key, $unit]):
          ?>
          <div class="col-4">
            <div class="p-3 bg-light rounded">
              <div class="fs-5 fw-bold text-primary"><?= $av[$key] ? $av[$key].$unit : '–' ?></div>
              <div class="text-muted small"><?= $label ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Testes Clínicos -->
  <div class="col-md-6">
    <div class="card card-dash">
      <div class="card-header-dash"><i class="bi bi-heart-pulse me-2 text-danger"></i>Testes Clínicos</div>
      <div class="card-body">
        <dl class="row mb-0">
          <dt class="col-6 text-muted">Pressão Arterial</dt>
          <dd class="col-6"><?= ($av['pa_sistolica'] && $av['pa_diastolica']) ? $av['pa_sistolica'].'/'.$av['pa_diastolica'].' mmHg' : '–' ?></dd>
          <dt class="col-6 text-muted">FC em Repouso</dt>
          <dd class="col-6"><?= $av['fc_repouso'] ? $av['fc_repouso'].' bpm' : '–' ?></dd>
          <dt class="col-6 text-muted">Flexibilidade</dt>
          <dd class="col-6"><?= $av['flexibilidade'] ? $av['flexibilidade'].' cm' : '–' ?></dd>
        </dl>
      </div>
    </div>
  </div>

  <!-- Circunferências -->
  <div class="col-md-6">
    <div class="card card-dash">
      <div class="card-header-dash"><i class="bi bi-rulers me-2 text-warning"></i>Circunferências (cm)</div>
      <div class="card-body">
        <dl class="row mb-0">
          <?php
          $circs = ['circ_pescoco'=>'Pescoço','circ_torax'=>'Tórax','circ_cintura'=>'Cintura','circ_quadril'=>'Quadril',
                    'circ_braco_d'=>'Braço Dir.','circ_braco_e'=>'Braço Esq.','circ_coxa_d'=>'Coxa Dir.',
                    'circ_coxa_e'=>'Coxa Esq.','circ_panturrilha'=>'Panturrilha'];
          foreach($circs as $k=>$l):
          ?>
          <dt class="col-6 text-muted"><?= $l ?></dt>
          <dd class="col-6"><?= $av[$k] ? $av[$k].' cm' : '–' ?></dd>
          <?php endforeach; ?>
        </dl>
      </div>
    </div>
  </div>

  <!-- Dobras Cutâneas -->
  <div class="col-md-6">
    <div class="card card-dash">
      <div class="card-header-dash"><i class="bi bi-pin-map me-2 text-danger"></i>Dobras Cutâneas (mm)</div>
      <div class="card-body">
        <dl class="row mb-0">
          <?php
          $dobras = ['dc_tricipital'=>'Tricipital','dc_subescapular'=>'Subescapular','dc_abdominal'=>'Abdominal',
                     'dc_suprailiaca'=>'Suprailíaca','dc_coxa'=>'Coxa'];
          foreach($dobras as $k=>$l):
          ?>
          <dt class="col-6 text-muted"><?= $l ?></dt>
          <dd class="col-6"><?= $av[$k] ? $av[$k].' mm' : '–' ?></dd>
          <?php endforeach; ?>
        </dl>
      </div>
    </div>
  </div>

  <?php if($av['observacoes']): ?>
  <div class="col-12">
    <div class="card card-dash"><div class="card-body"><h6 class="fw-bold">Observações</h6><p class="mb-0 text-muted"><?= esc($av['observacoes']) ?></p></div></div>
  </div>
  <?php endif; ?>
</div>
