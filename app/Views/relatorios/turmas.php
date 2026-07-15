<?php $d = $dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Relatório de Turmas</h5>
  <a href="<?= base_url('relatorios') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>
<div class="row g-3">
  <div class="col-md-6">
    <div class="card card-dash"><div class="card-body">
      <h6 class="fw-semibold mb-3">Inscritos por Turma</h6>
      <canvas id="chartTurmas"></canvas>
    </div></div>
  </div>
  <div class="col-md-6">
    <div class="card card-dash"><div class="card-body p-0">
      <table class="table table-hover mb-0">
        <thead class="table-light"><tr><th>Turma</th><th>Modalidade</th><th>Vagas</th><th>Inscritos</th><th>Ocupação</th></tr></thead>
        <tbody>
          <?php foreach ($d['turmas'] as $t):
            $pct = $t['vagas'] > 0 ? round(($t['inscritos'] / $t['vagas']) * 100) : 0;
          ?>
          <tr>
            <td class="fw-semibold small"><?= esc($t['nome']) ?></td>
            <td class="text-muted small"><?= esc($t['modalidade']) ?></td>
            <td><?= $t['vagas'] ?></td>
            <td><?= $t['inscritos'] ?></td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="progress flex-grow-1" style="height:6px">
                  <div class="progress-bar <?= $pct >= 90 ? 'bg-danger' : ($pct >= 70 ? 'bg-warning' : 'bg-success') ?>" style="width:<?= $pct ?>%"></div>
                </div>
                <span class="small text-muted"><?= $pct ?>%</span>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div></div>
  </div>
</div>

<script>
window._relTurmasData = {
  labels:    <?= json_encode(array_column($d['turmas'], 'nome')) ?>,
  inscritos: <?= json_encode(array_map('intval', array_column($d['turmas'], 'inscritos'))) ?>,
  vagas:     <?= json_encode(array_map('intval', array_column($d['turmas'], 'vagas'))) ?>
};

window.initCharts = function () {
  const d = window._relTurmasData;
  const c = document.getElementById('chartTurmas');
  if (!c || !d.labels.length) return;

  new Chart(c, {
    type: 'bar',
    data: {
      labels: d.labels,
      datasets: [
        { label: 'Inscritos', data: d.inscritos, backgroundColor: '#6366f188', borderRadius: 4 },
        { label: 'Vagas',     data: d.vagas,     backgroundColor: '#e2e8f0',   borderRadius: 4 }
      ]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      plugins: { legend: { position: 'top' } },
      scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
  });
};
</script>
