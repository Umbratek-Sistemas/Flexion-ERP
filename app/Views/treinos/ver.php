<?php $d=$dados; $f=$d['ficha']; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-0"><?= esc($f['nome']) ?></h5>
    <div class="text-muted small">Aluno: <a href="<?= base_url('alunos/ver/'.$f['aluno_id']) ?>"><?= esc($f['aluno_nome']) ?></a> · Prof: <?= esc($f['professor_nome'] ?? 'N/A') ?></div>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('treinos/imprimir/'.$f['id']) ?>" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="bi bi-printer me-1"></i>Imprimir</a>
    <a href="<?= base_url('treinos') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
  </div>
</div>

<?php if($f['objetivo']): ?>
<div class="alert alert-primary py-2"><i class="bi bi-bullseye me-2"></i><strong>Objetivo:</strong> <?= esc($f['objetivo']) ?></div>
<?php endif; ?>

<div class="card card-dash">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>#</th><th>Exercício</th><th>Grupo Muscular</th><th>Séries</th><th>Reps</th><th>Carga</th><th>Descanso</th><th>Técnica</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($d['exercicios'] as $i=>$ex): ?>
          <tr>
            <td class="text-muted"><?= $i+1 ?></td>
            <td class="fw-semibold"><?= esc($ex['nome']) ?></td>
            <td><span class="badge bg-primary-subtle text-primary"><?= esc($ex['grupo_muscular'] ?? '–') ?></span></td>
            <td><?= esc($ex['serie'] ?? '–') ?></td>
            <td><?= esc($ex['repeticoes'] ?? '–') ?></td>
            <td><?= esc($ex['carga'] ?? '–') ?></td>
            <td><?= esc($ex['descanso'] ?? '–') ?></td>
            <td><?= esc($ex['tecnica'] ?? '–') ?></td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($d['exercicios'])): ?>
          <tr><td colspan="8" class="text-center text-muted py-4">Nenhum exercício cadastrado</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php if($f['observacoes']): ?>
<div class="card card-dash mt-3"><div class="card-body"><h6 class="fw-bold">Observações</h6><p class="mb-0 text-muted"><?= esc($f['observacoes']) ?></p></div></div>
<?php endif; ?>
