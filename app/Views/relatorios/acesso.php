<?php $d = $dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Relatório de Acesso – Últimos 30 dias</h5>
  <a href="<?= base_url('relatorios') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>
<div class="row g-3">
  <div class="col-md-6">
    <div class="card card-dash"><div class="card-body">
      <h6 class="fw-semibold mb-3">Acessos por Hora do Dia</h6>
      <canvas id="chartHora"></canvas>
    </div></div>
  </div>
  <div class="col-md-6">
    <div class="card card-dash"><div class="card-body">
      <h6 class="fw-semibold mb-3">Acessos por Dia da Semana</h6>
      <canvas id="chartDia"></canvas>
    </div></div>
  </div>
</div>

<script>
window._relAcessoData = {
  horaLabels: <?= json_encode(array_map(fn($r) => $r['hora'].'h', $d['por_hora'])) ?>,
  horaVals:   <?= json_encode(array_map('intval', array_column($d['por_hora'], 'total'))) ?>,
  diaLabels:  <?= json_encode(array_column($d['por_dia'], 'dia')) ?>,
  diaVals:    <?= json_encode(array_map('intval', array_column($d['por_dia'], 'total'))) ?>
};

window.initCharts = function () {
  const d = window._relAcessoData;

  const c1 = document.getElementById('chartHora');
  if (c1 && d.horaVals.length) {
    new Chart(c1, {
      type: 'bar',
      data: { labels: d.horaLabels, datasets: [{ label: 'Acessos', data: d.horaVals, backgroundColor: '#6366f188', borderRadius: 4 }] },
      options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });
  }

  const c2 = document.getElementById('chartDia');
  if (c2 && d.diaVals.length) {
    new Chart(c2, {
      type: 'bar',
      data: { labels: d.diaLabels, datasets: [{ label: 'Acessos', data: d.diaVals, backgroundColor: '#10b98188', borderRadius: 4 }] },
      options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });
  }
};
</script>
