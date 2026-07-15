<?php $d=$dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h5 class="fw-bold mb-0">Fichas de Treino</h5>
  <a href="<?= base_url('treinos/exercicios') ?>" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-list-ul me-1"></i>Banco de Exercícios
  </a>
</div>

<div class="card card-dash">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>Aluno</th><th>Ficha</th><th>Objetivo</th><th>Professor</th><th>Validade</th><th>Criada em</th><th class="text-end">Ações</th></tr>
        </thead>
        <tbody>
          <?php foreach($d['fichas'] as $f): ?>
          <tr>
            <td>
              <a href="<?= base_url('alunos/ver/'.$f['aluno_id']) ?>" class="fw-semibold text-decoration-none">
                <?= esc($f['aluno_nome']) ?>
              </a>
            </td>
            <td><?= esc($f['nome']) ?></td>
            <td class="text-muted small"><?= esc($f['objetivo'] ?? '–') ?></td>
            <td class="text-muted small"><?= esc($f['professor_nome'] ?? 'N/A') ?></td>
            <td>
              <?php if($f['validade']): ?>
                <?php $venc = $f['validade'] < date('Y-m-d'); ?>
                <span class="badge bg-<?= $venc?'danger':'success' ?>-subtle text-<?= $venc?'danger':'success' ?>">
                  <?= date('d/m/Y', strtotime($f['validade'])) ?>
                </span>
              <?php else: ?>
                <span class="text-muted">–</span>
              <?php endif; ?>
            </td>
            <td class="text-muted small"><?= date('d/m/Y', strtotime($f['created_at'])) ?></td>
            <td class="text-end">
              <div class="btn-group btn-group-sm">
                <a href="<?= base_url('treinos/ver/'.$f['id']) ?>" class="btn btn-outline-primary" title="Ver"><i class="bi bi-eye"></i></a>
                <a href="<?= base_url('treinos/imprimir/'.$f['id']) ?>" class="btn btn-outline-secondary" title="Imprimir" target="_blank"><i class="bi bi-printer"></i></a>
                <form method="POST" action="<?= base_url('treinos/excluir/'.$f['id']) ?>" class="d-inline" onsubmit="return confirm('Excluir ficha?')">
                  <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger" title="Excluir"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($d['fichas'])): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Nenhuma ficha cadastrada</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
