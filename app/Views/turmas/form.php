<?php $d=$dados; $t=$d['turma']; $edit=!empty($t); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0"><?= $edit?'Editar Turma':'Nova Turma' ?></h5>
  <a href="<?= base_url('turmas') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>
<div class="card card-dash">
  <div class="card-body">
    <form method="POST" action="<?= base_url($edit?'turmas/atualizar/'.$t['id']:'turmas/salvar') ?>">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Nome da Turma *</label>
          <input type="text" name="nome" class="form-control" value="<?= esc($t['nome']??'') ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Modalidade *</label>
          <select name="modalidade_id" class="form-select" required>
            <?php foreach($d['modalidades'] as $m): ?>
            <option value="<?= $m['id'] ?>" <?= ($t['modalidade_id']??'')==$m['id']?'selected':'' ?>><?= esc($m['nome']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Professor</label>
          <select name="professor_id" class="form-select">
            <option value="">Sem professor</option>
            <?php foreach($d['professores'] as $p): ?>
            <option value="<?= $p['id'] ?>" <?= ($t['professor_id']??'')==$p['id']?'selected':'' ?>><?= esc($p['nome']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label fw-semibold">Vagas</label>
          <input type="number" name="vagas" class="form-control" value="<?= $t['vagas']??20 ?>" min="1" max="200">
        </div>
        <div class="col-md-2">
          <label class="form-label fw-semibold">Início</label>
          <input type="time" name="horario_ini" class="form-control" value="<?= $t['horario_ini']??'07:00' ?>">
        </div>
        <div class="col-md-2">
          <label class="form-label fw-semibold">Fim</label>
          <input type="time" name="horario_fim" class="form-control" value="<?= $t['horario_fim']??'08:00' ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Sala</label>
          <input type="text" name="sala" class="form-control" value="<?= esc($t['sala']??'') ?>" placeholder="Sala 1">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Dias da Semana</label>
          <?php
          $diasMap=['1'=>'Seg','2'=>'Ter','3'=>'Qua','4'=>'Qui','5'=>'Sex','6'=>'Sáb','7'=>'Dom'];
          $diasSel=isset($t['dias_semana'])?explode(',',$t['dias_semana']):[];
          ?>
          <div class="d-flex flex-wrap gap-2 mt-1">
            <?php foreach($diasMap as $v=>$l): ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="dias_semana[]" value="<?= $v ?>" id="d<?= $v ?>" <?= in_array($v,$diasSel)?'checked':'' ?>>
              <label class="form-check-label small" for="d<?= $v ?>"><?= $l ?></label>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="col-12 d-flex gap-2 justify-content-end">
          <a href="<?= base_url('turmas') ?>" class="btn btn-outline-secondary">Cancelar</a>
          <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Salvar</button>
        </div>
      </div>
    </form>
  </div>
</div>
