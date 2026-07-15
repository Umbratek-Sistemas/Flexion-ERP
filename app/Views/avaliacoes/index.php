<?php $d=$dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Avaliações Físicas</h5>
</div>
<div class="card card-dash">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>Aluno</th><th>Data</th><th>Peso</th><th>IMC</th><th>% Gordura</th><th>Professor</th><th class="text-end">Ações</th></tr>
        </thead>
        <tbody>
          <?php foreach($d['avaliacoes'] as $av): ?>
          <tr>
            <td><a href="<?= base_url('alunos/ver/'.$av['aluno_id']) ?>" class="fw-semibold text-decoration-none"><?= esc($av['aluno_nome']) ?></a></td>
            <td><?= date('d/m/Y', strtotime($av['data_avaliacao'])) ?></td>
            <td><?= $av['peso'] ? $av['peso'].' kg' : '–' ?></td>
            <td>
              <?php if($av['imc']): ?>
                <?php $cl = $av['imc']<18.5?'secondary':($av['imc']<25?'success':($av['imc']<30?'warning':'danger')); ?>
                <span class="badge bg-<?= $cl ?>-subtle text-<?= $cl ?>"><?= $av['imc'] ?></span>
              <?php else: echo '–'; endif; ?>
            </td>
            <td><?= $av['gordura_corporal'] ? $av['gordura_corporal'].'%' : '–' ?></td>
            <td class="text-muted small"><?= esc($av['professor_nome'] ?? 'N/A') ?></td>
            <td class="text-end">
              <div class="btn-group btn-group-sm">
                <a href="<?= base_url('avaliacoes/ver/'.$av['id']) ?>" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                <a href="<?= base_url('avaliacoes/comparar/'.$av['aluno_id']) ?>" class="btn btn-outline-success"><i class="bi bi-graph-up"></i></a>
                <a href="<?= base_url('avaliacoes/imprimir/'.$av['id']) ?>" class="btn btn-outline-secondary" target="_blank"><i class="bi bi-printer"></i></a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($d['avaliacoes'])): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Nenhuma avaliação cadastrada</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
