<?php $d = $dados;
$periodos = [];
foreach ($d['fluxo'] as $row) { $periodos[$row['periodo']][$row['tipo']] = (float)$row['total']; }
ksort($periodos);
$labels = $receitas = $despesas = $saldos = [];
foreach ($periodos as $periodo => $valores) {
  [$ano, $mes] = explode('-', $periodo);
  $labels[]   = date('M/y', mktime(0,0,0,$mes,1,$ano));
  $rec        = $valores['receita'] ?? 0;
  $desp       = $valores['despesa'] ?? 0;
  $receitas[] = $rec;
  $despesas[] = $desp;
  $saldos[]   = $rec - $desp;
}
$totalRec  = array_sum($receitas);
$totalDesp = array_sum($despesas);
$totalSald = $totalRec - $totalDesp;
?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h5 class="fw-bold mb-0">Fluxo de Caixa</h5>
  <a href="<?= base_url('financeiro') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="kpi-card kpi-success"><div class="kpi-icon"><i class="bi bi-arrow-up-circle-fill"></i></div><div class="kpi-value">R$ <?= number_format($totalRec,2,',','.') ?></div><div class="kpi-label">Total Receitas (período)</div></div></div>
  <div class="col-md-4"><div class="kpi-card kpi-danger"><div class="kpi-icon"><i class="bi bi-arrow-down-circle-fill"></i></div><div class="kpi-value">R$ <?= number_format($totalDesp,2,',','.') ?></div><div class="kpi-label">Total Despesas (período)</div></div></div>
  <div class="col-md-4"><div class="kpi-card <?= $totalSald >= 0 ? 'kpi-primary' : 'kpi-warning' ?>"><div class="kpi-icon"><i class="bi bi-wallet2"></i></div><div class="kpi-value">R$ <?= number_format($totalSald,2,',','.') ?></div><div class="kpi-label">Saldo Líquido</div></div></div>
</div>

<div class="row g-3 mb-4">
  <div class="col-lg-8">
    <div class="card card-dash"><div class="card-header-dash"><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Receitas vs Despesas</div>
      <div class="card-body"><canvas id="chartFluxo" height="110"></canvas></div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card card-dash"><div class="card-header-dash"><i class="bi bi-graph-up me-2 text-success"></i>Saldo Mensal</div>
      <div class="card-body"><canvas id="chartSaldo" height="200"></canvas></div>
    </div>
  </div>
</div>

<div class="card card-dash">
  <div class="card-header-dash"><i class="bi bi-table me-2"></i>Detalhamento Mensal</div>
  <div class="card-body p-0"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light"><tr><th>Mês</th><th class="text-end text-success">Receitas</th><th class="text-end text-danger">Despesas</th><th class="text-end">Saldo</th></tr></thead>
      <tbody>
        <?php foreach ($periodos as $periodo => $valores):
          [$ano, $mes] = explode('-', $periodo);
          $rec   = $valores['receita'] ?? 0;
          $desp  = $valores['despesa'] ?? 0;
          $saldo = $rec - $desp;
        ?>
        <tr>
          <td class="fw-semibold"><?= date('F/Y', mktime(0,0,0,$mes,1,$ano)) ?></td>
          <td class="text-end text-success">R$ <?= number_format($rec,2,',','.') ?></td>
          <td class="text-end text-danger">R$ <?= number_format($desp,2,',','.') ?></td>
          <td class="text-end fw-bold <?= $saldo >= 0 ? 'text-primary' : 'text-warning' ?>"><?= $saldo >= 0 ? '+' : '' ?>R$ <?= number_format($saldo,2,',','.') ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($periodos)): ?>
        <tr><td colspan="4" class="text-center text-muted py-4">Nenhum lançamento pago encontrado</td></tr>
        <?php else: ?>
        <tr class="table-light fw-bold">
          <td>Total</td>
          <td class="text-end text-success">R$ <?= number_format($totalRec,2,',','.') ?></td>
          <td class="text-end text-danger">R$ <?= number_format($totalDesp,2,',','.') ?></td>
          <td class="text-end <?= $totalSald >= 0 ? 'text-primary' : 'text-warning' ?>">R$ <?= number_format($totalSald,2,',','.') ?></td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div></div>
</div>

<script>
window._fluxoData = {
  labels:   <?= json_encode($labels) ?>,
  receitas: <?= json_encode($receitas) ?>,
  despesas: <?= json_encode($despesas) ?>,
  saldos:   <?= json_encode($saldos) ?>
};

window.initCharts = function () {
  const d = window._fluxoData;
  if (!d.labels.length) return;

  const c1 = document.getElementById('chartFluxo');
  if (c1) {
    new Chart(c1, {
      type: 'bar',
      data: {
        labels: d.labels,
        datasets: [
          { label: 'Receitas', data: d.receitas, backgroundColor: '#10b98188', borderColor: '#10b981', borderWidth: 1, borderRadius: 4 },
          { label: 'Despesas', data: d.despesas, backgroundColor: '#ef444488', borderColor: '#ef4444', borderWidth: 1, borderRadius: 4 }
        ]
      },
      options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true, ticks: { callback: v => 'R$ ' + Number(v).toLocaleString('pt-BR') } } } }
    });
  }

  const c2 = document.getElementById('chartSaldo');
  if (c2) {
    new Chart(c2, {
      type: 'line',
      data: {
        labels: d.labels,
        datasets: [{ label: 'Saldo', data: d.saldos, borderColor: '#6366f1', backgroundColor: '#6366f122', borderWidth: 2, pointRadius: 4, tension: 0.3, fill: true }]
      },
      options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { ticks: { callback: v => 'R$ ' + Number(v).toLocaleString('pt-BR') } } } }
    });
  }
};
</script>
