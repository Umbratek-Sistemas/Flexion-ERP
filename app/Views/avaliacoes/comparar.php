<?php $d = $dados; $al = $d['aluno']; $hist = $d['historico']; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h5 class="fw-bold mb-0">Evolução – <?= esc($al['nome']) ?></h5>
    <div class="text-muted small"><?= count($hist) ?> avaliação(ões) registrada(s)</div>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('avaliacoes/nova/'.$al['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-plus me-1"></i>Nova Avaliação</a>
    <a href="<?= base_url('alunos/ver/'.$al['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
  </div>
</div>

<?php if (count($hist) < 2): ?>
<div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>São necessárias ao menos 2 avaliações para comparar evolução.</div>
<?php else: ?>
<div class="row g-3 mb-4">
  <div class="col-md-6"><div class="card card-dash"><div class="card-body"><h6 class="fw-semibold mb-3">Peso (kg)</h6><canvas id="chartPeso"></canvas></div></div></div>
  <div class="col-md-6"><div class="card card-dash"><div class="card-body"><h6 class="fw-semibold mb-3">% Gordura Corporal</h6><canvas id="chartGordura"></canvas></div></div></div>
  <div class="col-md-6"><div class="card card-dash"><div class="card-body"><h6 class="fw-semibold mb-3">IMC</h6><canvas id="chartIMC"></canvas></div></div></div>
  <div class="col-md-6"><div class="card card-dash"><div class="card-body"><h6 class="fw-semibold mb-3">Cintura (cm)</h6><canvas id="chartCintura"></canvas></div></div></div>
</div>
<?php endif; ?>

<div class="card card-dash">
  <div class="card-header-dash"><i class="bi bi-table me-2"></i>Histórico Completo</div>
  <div class="card-body p-0"><div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light"><tr><th>Data</th><th>Peso</th><th>Altura</th><th>IMC</th><th>% Gordura</th><th>Cintura</th><th>Quadril</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($hist as $av): ?>
        <tr>
          <td><?= date('d/m/Y', strtotime($av['data_avaliacao'])) ?></td>
          <td><?= $av['peso'] ? $av['peso'].' kg' : '–' ?></td>
          <td><?= $av['altura'] ? $av['altura'].' m' : '–' ?></td>
          <td><?= $av['imc'] ?? '–' ?></td>
          <td><?= $av['gordura_corporal'] ? $av['gordura_corporal'].'%' : '–' ?></td>
          <td><?= $av['circ_cintura'] ? $av['circ_cintura'].' cm' : '–' ?></td>
          <td><?= $av['circ_quadril'] ? $av['circ_quadril'].' cm' : '–' ?></td>
          <td><a href="<?= base_url('avaliacoes/ver/'.$av['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div></div>
</div>

<?php if (count($hist) >= 2):
  $histRev = array_reverse($hist);
?>
<script>
window._evolData = {
  labels:  <?= json_encode(array_map(fn($av) => date('d/m/Y', strtotime($av['data_avaliacao'])), $histRev)) ?>,
  peso:    <?= json_encode(array_map(fn($av) => $av['peso'] ? (float)$av['peso'] : null, $histRev)) ?>,
  gordura: <?= json_encode(array_map(fn($av) => $av['gordura_corporal'] ? (float)$av['gordura_corporal'] : null, $histRev)) ?>,
  imc:     <?= json_encode(array_map(fn($av) => $av['imc'] ? (float)$av['imc'] : null, $histRev)) ?>,
  cintura: <?= json_encode(array_map(fn($av) => $av['circ_cintura'] ? (float)$av['circ_cintura'] : null, $histRev)) ?>
};

window.initCharts = function () {
  const d = window._evolData;
  const makeChart = (id, label, data, color) => {
    const el = document.getElementById(id);
    if (!el) return;
    new Chart(el, {
      type: 'line',
      data: { labels: d.labels, datasets: [{ label, data, borderColor: color, backgroundColor: color+'22', borderWidth: 2, pointRadius: 4, tension: 0.3, fill: true, spanGaps: true }] },
      options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: false } } }
    });
  };
  makeChart('chartPeso',    'Peso (kg)',    d.peso,    '#6366f1');
  makeChart('chartGordura', '% Gordura',   d.gordura, '#ef4444');
  makeChart('chartIMC',     'IMC',         d.imc,     '#f59e0b');
  makeChart('chartCintura', 'Cintura (cm)',d.cintura, '#10b981');
};
</script>
<?php endif; ?>
