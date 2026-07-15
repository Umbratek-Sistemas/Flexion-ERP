<?php $d=$dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Turmas</h5>
  <a href="<?= base_url('turmas/nova') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nova Turma</a>
</div>

<!-- Modalidades -->
<div class="d-flex gap-2 flex-wrap mb-4">
  <?php foreach($d['modalidades'] as $m): ?>
  <span class="badge rounded-pill" style="background:<?= esc($m['cor']) ?>;font-size:.85rem;padding:.45em .9em"><?= esc($m['nome']) ?></span>
  <?php endforeach; ?>
</div>

<div class="row g-3">
  <?php foreach($d['turmas'] as $t):
    $dias=['1'=>'Seg','2'=>'Ter','3'=>'Qua','4'=>'Qui','5'=>'Sex','6'=>'Sáb','7'=>'Dom'];
    $diasArr=explode(',',$t['dias_semana']);
    $diasStr=implode(', ', array_map(fn($d)=>$dias[$d]??$d, $diasArr));
    $pct=$t['vagas']>0 ? round(($t['inscritos']/$t['vagas'])*100) : 0;
  ?>
  <div class="col-md-4">
    <div class="card card-dash h-100">
      <div class="card-body">
        <div class="d-flex align-items-start gap-2 mb-3">
          <span class="badge text-white" style="background:<?= esc($t['cor']) ?>"><?= esc($t['modalidade']) ?></span>
          <h6 class="fw-bold mb-0 flex-grow-1"><?= esc($t['nome']) ?></h6>
        </div>
        <div class="text-muted small mb-2">
          <i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($t['horario_ini'])) ?> – <?= date('H:i', strtotime($t['horario_fim'])) ?>
          &nbsp;·&nbsp;<i class="bi bi-calendar3 me-1"></i><?= $diasStr ?>
        </div>
        <?php if($t['professor']): ?>
        <div class="text-muted small mb-3"><i class="bi bi-person me-1"></i><?= esc($t['professor']) ?></div>
        <?php endif; ?>
        <div class="mb-1 d-flex justify-content-between small">
          <span>Vagas</span>
          <span class="fw-semibold"><?= $t['inscritos'] ?>/<?= $t['vagas'] ?></span>
        </div>
        <div class="progress mb-2" style="height:6px">
          <div class="progress-bar <?= $pct>=90?'bg-danger':($pct>=70?'bg-warning':'bg-success') ?>" style="width:<?= $pct ?>%"></div>
        </div>
      </div>
      <div class="card-footer bg-white d-flex gap-2">
        <a href="<?= base_url('turmas/ver/'.$t['id']) ?>" class="btn btn-sm btn-outline-primary flex-grow-1">Ver Turma</a>
        <a href="<?= base_url('turmas/editar/'.$t['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if(empty($d['turmas'])): ?>
  <div class="col-12"><div class="card card-dash"><div class="card-body text-center text-muted py-5">Nenhuma turma cadastrada</div></div></div>
  <?php endif; ?>
</div>
