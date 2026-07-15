<?php $d = $dados; $al = $d['aluno']; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-0">Acessos – <?= esc($al['nome']) ?></h5>
    <div class="text-muted small">Últimos 60 registros</div>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('alunos/ver/'.$al['id']) ?>" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-person me-1"></i>Perfil
    </a>
    <a href="<?= base_url('acesso/historico') ?>" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
  </div>
</div>

<div class="card card-dash">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>Data</th><th>Entrada</th><th>Saída</th><th>Canal</th><th>Duração</th></tr>
        </thead>
        <tbody>
          <?php foreach ($d['registros'] as $r): ?>
          <tr>
            <td><?= date('d/m/Y', strtotime($r['entrada'])) ?></td>
            <td><?= date('H:i', strtotime($r['entrada'])) ?></td>
            <td>
              <?php if ($r['saida']): ?>
                <?= date('H:i', strtotime($r['saida'])) ?>
              <?php else: ?>
                <span class="badge bg-success-subtle text-success">No local</span>
              <?php endif; ?>
            </td>
            <td><span class="badge bg-secondary-subtle text-secondary"><?= esc($r['canal']) ?></span></td>
            <td class="text-muted small">
              <?php if ($r['saida']):
                $min = round((strtotime($r['saida']) - strtotime($r['entrada'])) / 60);
                $h   = floor($min / 60);
                $m   = $min % 60;
                echo $h > 0 ? "{$h}h {$m}min" : "{$m}min";
              else: echo '–'; endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($d['registros'])): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">Nenhum acesso registrado</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
