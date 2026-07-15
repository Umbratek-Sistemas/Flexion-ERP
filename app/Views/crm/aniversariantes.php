<?php $d = $dados; ?>
<?php $nomeMes = ['','Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro']; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h5 class="fw-bold mb-0">Aniversariantes – <?= $nomeMes[(int)$d['mes']] ?></h5>
  <form class="d-flex gap-2">
    <select name="mes" class="form-select form-select-sm" style="width:160px">
      <?php for ($m = 1; $m <= 12; $m++): ?>
      <option value="<?= $m ?>" <?= $d['mes'] == $m ? 'selected' : '' ?>><?= $nomeMes[$m] ?></option>
      <?php endfor; ?>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
    <a href="<?= base_url('crm') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
  </form>
</div>

<div class="row g-3">
  <?php foreach ($d['alunos'] as $al):
    $dia = date('d', strtotime($al['data_nascimento']));
    $hoje = date('d') == $dia && date('m') == $d['mes'];
  ?>
  <div class="col-md-4 col-lg-3">
    <div class="card card-dash h-100 <?= $hoje ? 'border-danger border-2' : '' ?>">
      <div class="card-body text-center py-4">
        <div class="avatar-lg mx-auto mb-3 <?= $hoje ? 'bg-danger' : 'bg-primary-subtle text-primary' ?>"
             style="font-size:1.4rem">
          <?= strtoupper(substr($al['nome'], 0, 1)) ?>
        </div>
        <?php if ($hoje): ?>
        <div class="badge bg-danger mb-2">🎂 Hoje!</div>
        <?php endif; ?>
        <h6 class="fw-bold mb-1"><?= esc($al['nome']) ?></h6>
        <div class="text-muted small mb-3">
          <i class="bi bi-cake2 me-1"></i>
          <?= date('d/m', strtotime($al['data_nascimento'])) ?>
        </div>
        <?php if ($al['telefone']): ?>
        <div class="text-muted small mb-3"><?= esc($al['telefone']) ?></div>
        <?php endif; ?>
        <a href="<?= base_url('crm/aluno/'.$al['id']) ?>" class="btn btn-sm btn-outline-primary w-100">
          <i class="bi bi-chat-heart me-1"></i>Registrar Contato
        </a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>

  <?php if (empty($d['alunos'])): ?>
  <div class="col-12">
    <div class="card card-dash">
      <div class="card-body text-center text-muted py-5">
        <i class="bi bi-balloon fs-1 d-block mb-2 opacity-25"></i>
        Nenhum aniversariante em <?= $nomeMes[(int)$d['mes']] ?>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
