<?php $d = $dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Relatório de Alunos</h5>
  <a href="<?= base_url('relatorios') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card card-dash"><div class="card-body">
      <h6 class="fw-semibold mb-3">Status dos Alunos</h6>
      <canvas id="chartStatus"></canvas>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card card-dash"><div class="card-body">
      <h6 class="fw-semibold mb-3">Novos Alunos por Mês</h6>
      <canvas id="chartMes"></canvas>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card card-dash"><div class="card-body">
      <h6 class="fw-semibold mb-3">Distribuição por Plano</h6>
      <canvas id="chartPlano"></canvas>
    </div></div>
  </div>
</div>

<script>
window._relAlunosData = {
  statusLabels: <?= json_encode(array_column($d['por_status'], 'status')) ?>,
  statusVals:   <?= json_encode(array_map('intval', array_column($d['por_status'], 'total'))) ?>,
  mesLabels:    <?= json_encode(array_column($d['por_mes'], 'mes')) ?>,
  mesVals:      <?= json_encode(array_map('intval', array_column($d['por_mes'], 'total'))) ?>,
  planoLabels:  <?= json_encode(array_column($d['por_plano'], 'nome')) ?>,
  planoVals:    <?= json_encode(array_map('intval', array_column($d['por_plano'], 'total'))) ?>
};

window.initCharts = function () {
  const d = window._relAlunosData;
  const cores = ['#6366f1','#10b981','#f59e0b','#ef4444'];

  const c1 = document.getElementById('chartStatus');
  if (c1 && d.statusVals.length) {
    new Chart(c1, {
      type: 'pie',
      data: { labels: d.statusLabels, datasets: [{ data: d.statusVals, backgroundColor: cores, borderWidth: 0 }] },
      options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
  }

  const c2 = document.getElementById('chartMes');
  if (c2 && d.mesVals.length) {
    new Chart(c2, {
      type: 'bar',
      data: { labels: d.mesLabels, datasets: [{ label: 'Novos alunos', data: d.mesVals, backgroundColor: '#6366f188', borderRadius: 6 }] },
      options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });
  }

  const c3 = document.getElementById('chartPlano');
  if (c3 && d.planoVals.length) {
    new Chart(c3, {
      type: 'doughnut',
      data: { labels: d.planoLabels, datasets: [{ data: d.planoVals, backgroundColor: cores, borderWidth: 0 }] },
      options: { responsive: true, cutout: '60%', plugins: { legend: { position: 'bottom' } } }
    });
  }
};
</script>
