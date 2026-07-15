<?php $d = $dados; ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h5 class="fw-bold mb-0">Relatório Financeiro <?= esc($d['ano']) ?></h5>
  <div class="d-flex gap-2 align-items-center">
    <form class="d-flex gap-2">
      <select name="ano" class="form-select form-select-sm" style="width:100px">
        <?php for ($y = date('Y'); $y >= date('Y') - 4; $y--): ?>
        <option value="<?= $y ?>" <?= $d['ano'] == $y ? 'selected' : '' ?>><?= $y ?></option>
        <?php endfor; ?>
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
    </form>
    <a href="<?= base_url('financeiro') ?>" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
  </div>
</div>

<?php
// Monta arrays organizados por mês
$meses = ['', 'Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
$porMes = [];
foreach ($d['porMes'] as $row) {
    $porMes[(int)$row['mes']][$row['tipo']] = (float)$row['total'];
}

$totalRec  = 0;
$totalDesp = 0;
foreach ($porMes as $vals) {
    $totalRec  += $vals['receita'] ?? 0;
    $totalDesp += $vals['despesa'] ?? 0;
}
$totalSaldo = $totalRec - $totalDesp;

// Separa categorias por tipo
$catReceitas = array_filter($d['porCategoria'], fn($c) => $c['tipo'] === 'receita');
$catDespesas = array_filter($d['porCategoria'], fn($c) => $c['tipo'] === 'despesa');
?>

<!-- KPIs -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="kpi-card kpi-success">
      <div class="kpi-icon"><i class="bi bi-arrow-up-circle-fill"></i></div>
      <div class="kpi-value">R$ <?= number_format($totalRec, 2, ',', '.') ?></div>
      <div class="kpi-label">Total Receitas <?= $d['ano'] ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="kpi-card kpi-danger">
      <div class="kpi-icon"><i class="bi bi-arrow-down-circle-fill"></i></div>
      <div class="kpi-value">R$ <?= number_format($totalDesp, 2, ',', '.') ?></div>
      <div class="kpi-label">Total Despesas <?= $d['ano'] ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="kpi-card <?= $totalSaldo >= 0 ? 'kpi-primary' : 'kpi-warning' ?>">
      <div class="kpi-icon"><i class="bi bi-wallet2"></i></div>
      <div class="kpi-value">R$ <?= number_format(abs($totalSaldo), 2, ',', '.') ?></div>
      <div class="kpi-label">Resultado <?= $totalSaldo >= 0 ? 'Positivo' : 'Negativo' ?></div>
    </div>
  </div>
</div>

<!-- Gráficos -->
<div class="row g-3 mb-4">
  <div class="col-lg-8">
    <div class="card card-dash">
      <div class="card-header-dash">
        <i class="bi bi-bar-chart-fill me-2 text-primary"></i>Receitas vs Despesas por Mês
      </div>
      <div class="card-body">
        <canvas id="chartMensal" height="110"></canvas>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card card-dash">
      <div class="card-header-dash">
        <i class="bi bi-pie-chart-fill me-2 text-success"></i>Receitas por Categoria
      </div>
      <div class="card-body d-flex align-items-center justify-content-center">
        <canvas id="chartCatRec" height="200"></canvas>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <!-- Tabela por mês -->
  <div class="col-lg-6">
    <div class="card card-dash h-100">
      <div class="card-header-dash">
        <i class="bi bi-calendar3 me-2"></i>Resumo Mensal
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>Mês</th>
                <th class="text-end text-success">Receitas</th>
                <th class="text-end text-danger">Despesas</th>
                <th class="text-end">Saldo</th>
              </tr>
            </thead>
            <tbody>
              <?php for ($m = 1; $m <= 12; $m++):
                $rec  = $porMes[$m]['receita'] ?? 0;
                $desp = $porMes[$m]['despesa'] ?? 0;
                $sld  = $rec - $desp;
                if ($rec == 0 && $desp == 0) continue;
              ?>
              <tr>
                <td class="fw-semibold"><?= $meses[$m] ?></td>
                <td class="text-end text-success small">R$ <?= number_format($rec, 2, ',', '.') ?></td>
                <td class="text-end text-danger small">R$ <?= number_format($desp, 2, ',', '.') ?></td>
                <td class="text-end fw-bold small <?= $sld >= 0 ? 'text-primary' : 'text-warning' ?>">
                  <?= $sld >= 0 ? '+' : '' ?>R$ <?= number_format($sld, 2, ',', '.') ?>
                </td>
              </tr>
              <?php endfor; ?>
              <?php if (empty($porMes)): ?>
              <tr><td colspan="4" class="text-center text-muted py-4">Sem dados para <?= $d['ano'] ?></td></tr>
              <?php else: ?>
              <tr class="table-light fw-bold">
                <td>Total</td>
                <td class="text-end text-success small">R$ <?= number_format($totalRec, 2, ',', '.') ?></td>
                <td class="text-end text-danger small">R$ <?= number_format($totalDesp, 2, ',', '.') ?></td>
                <td class="text-end small <?= $totalSaldo >= 0 ? 'text-primary' : 'text-warning' ?>">
                  R$ <?= number_format($totalSaldo, 2, ',', '.') ?>
                </td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabela por categoria -->
  <div class="col-lg-6">
    <div class="card card-dash h-100">
      <div class="card-header-dash">
        <i class="bi bi-tags me-2"></i>Despesas por Categoria
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light">
              <tr><th>Categoria</th><th class="text-end">Total</th><th class="text-end">% do Total</th></tr>
            </thead>
            <tbody>
              <?php foreach ($catDespesas as $c): ?>
              <?php $pct = $totalDesp > 0 ? round(($c['total'] / $totalDesp) * 100, 1) : 0; ?>
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="progress flex-grow-1" style="height:4px">
                      <div class="progress-bar bg-danger" style="width:<?= $pct ?>%"></div>
                    </div>
                    <span class="small"><?= esc($c['nome']) ?></span>
                  </div>
                </td>
                <td class="text-end text-danger small fw-semibold">R$ <?= number_format($c['total'], 2, ',', '.') ?></td>
                <td class="text-end text-muted small"><?= $pct ?>%</td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($catDespesas)): ?>
              <tr><td colspan="3" class="text-center text-muted py-4">Sem despesas em <?= $d['ano'] ?></td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  const meses    = <?= json_encode(array_values(array_filter($meses))) ?>;
  const porMes   = <?= json_encode($porMes) ?>;
  const cores    = ['#6366f1','#10b981','#f59e0b','#ef4444','#06b6d4','#8b5cf6','#ec4899','#14b8a6'];

  // Receitas e despesas por mês (índices 1-12)
  const labelsM  = [];
  const recsM    = [];
  const despM    = [];

  for (let m = 1; m <= 12; m++) {
    const vals = porMes[m] || {};
    const rec  = parseFloat(vals.receita || 0);
    const dep  = parseFloat(vals.despesa || 0);
    if (rec === 0 && dep === 0) continue;
    labelsM.push(meses[m - 1]);
    recsM.push(rec);
    despM.push(dep);
  }

  new Chart(document.getElementById('chartMensal'), {
    type: 'bar',
    data: {
      labels: labelsM,
      datasets: [
        { label: 'Receitas', data: recsM, backgroundColor: '#10b98188', borderColor: '#10b981', borderWidth: 1, borderRadius: 4 },
        { label: 'Despesas', data: despM, backgroundColor: '#ef444488', borderColor: '#ef4444', borderWidth: 1, borderRadius: 4 },
      ],
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'top' } },
      scales: { y: { beginAtZero: true, ticks: { callback: v => 'R$ ' + Number(v).toLocaleString('pt-BR') } } },
    },
  });

  // Receitas por categoria (doughnut)
  const catRec = <?= json_encode(array_values($catReceitas)) ?>;
  if (catRec.length) {
    new Chart(document.getElementById('chartCatRec'), {
      type: 'doughnut',
      data: {
        labels: catRec.map(c => c.nome),
        datasets: [{ data: catRec.map(c => c.total), backgroundColor: cores, borderWidth: 0 }],
      },
      options: { responsive: true, cutout: '60%', plugins: { legend: { position: 'bottom', labels: { padding: 10, font: { size: 11 } } } } },
    });
  }
})();
</script>
