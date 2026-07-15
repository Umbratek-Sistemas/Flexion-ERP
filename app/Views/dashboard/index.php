<?php $d = $dados; ?>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="kpi-card kpi-primary">
      <div class="kpi-icon"><i class="bi bi-people-fill"></i></div>
      <div class="kpi-value"><?= number_format($d['totalAlunos']) ?></div>
      <div class="kpi-label">Alunos Ativos</div>
      <div class="kpi-sub">+<?= $d['novosHoje'] ?> hoje</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="kpi-card kpi-success">
      <div class="kpi-icon"><i class="bi bi-arrow-up-circle-fill"></i></div>
      <div class="kpi-value">R$ <?= number_format($d['receitaMes'], 2, ',', '.') ?></div>
      <div class="kpi-label">Receita do Mês</div>
      <div class="kpi-sub">Saldo: R$ <?= number_format($d['receitaMes'] - $d['despesaMes'], 2, ',', '.') ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="kpi-card kpi-warning">
      <div class="kpi-icon"><i class="bi bi-door-open-fill"></i></div>
      <div class="kpi-value"><?= number_format($d['acessosHoje']) ?></div>
      <div class="kpi-label">Acessos Hoje</div>
      <div class="kpi-sub">Controle de acesso</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="kpi-card kpi-danger">
      <div class="kpi-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
      <div class="kpi-value"><?= $d['matriculasVencendo'] ?></div>
      <div class="kpi-label">Vencendo em 7 dias</div>
      <div class="kpi-sub"><?= $d['contasVencer'] ?> contas a pagar</div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-lg-8">
    <div class="card card-dash">
      <div class="card-header-dash">
        <span><i class="bi bi-graph-up me-2 text-primary"></i>Receita – Últimos 6 meses</span>
      </div>
      <div class="card-body">
        <canvas id="chartReceita" height="100"></canvas>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card card-dash">
      <div class="card-header-dash">
        <span><i class="bi bi-pie-chart-fill me-2 text-success"></i>Status dos Alunos</span>
      </div>
      <div class="card-body d-flex align-items-center justify-content-center">
        <canvas id="chartStatus" height="160"></canvas>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card card-dash">
      <div class="card-header-dash d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2 text-primary"></i>Últimos Acessos</span>
        <a href="<?= base_url('acesso') ?>" class="btn btn-sm btn-outline-primary">Ver todos</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead><tr><th>Aluno</th><th>Entrada</th><th>Canal</th></tr></thead>
            <tbody>
              <?php foreach ($d['ultimosAcessos'] as $ac): ?>
              <tr>
                <td><?= esc($ac['nome']) ?></td>
                <td><?= date('d/m H:i', strtotime($ac['entrada'])) ?></td>
                <td><span class="badge bg-secondary"><?= $ac['canal'] ?></span></td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($d['ultimosAcessos'])): ?>
              <tr><td colspan="3" class="text-center text-muted py-3">Nenhum acesso registrado hoje</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card card-dash">
      <div class="card-header-dash d-flex justify-content-between align-items-center">
        <span><i class="bi bi-balloon-fill me-2 text-danger"></i>Aniversariantes do Mês</span>
        <a href="<?= base_url('crm/aniversariantes') ?>" class="btn btn-sm btn-outline-danger">Ver todos</a>
      </div>
      <div class="card-body">
        <?php if (empty($d['aniversariantes'])): ?>
          <p class="text-muted text-center py-3">Nenhum aniversariante este mês</p>
        <?php else: ?>
          <ul class="list-group list-group-flush">
            <?php foreach ($d['aniversariantes'] as $al): ?>
            <li class="list-group-item d-flex align-items-center gap-3 px-0">
              <div class="avatar-sm bg-danger-subtle text-danger">
                <?= strtoupper(substr($al['nome'], 0, 1)) ?>
              </div>
              <div>
                <div class="fw-semibold small"><?= esc($al['nome']) ?></div>
                <div class="text-muted" style="font-size:.75rem">
                  <?= date('d/m', strtotime($al['data_nascimento'])) ?>
                </div>
              </div>
            </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Dados para os gráficos em variáveis PHP → JS -->
<script>
window._dashData = {
  receitaMeses: <?= json_encode(array_column($d['receitaMeses'], 'mes')) ?>,
  receitaVals:  <?= json_encode(array_map('floatval', array_column($d['receitaMeses'], 'total'))) ?>,
  statusLabels: <?= json_encode(array_column($d['statusAlunos'], 'status')) ?>,
  statusVals:   <?= json_encode(array_map('intval', array_column($d['statusAlunos'], 'total'))) ?>
};
</script>

<script>
window.initCharts = function () {
  const data = window._dashData;
  if (!data) return;

  // Gráfico receita
  const c1 = document.getElementById('chartReceita');
  if (c1) {
    new Chart(c1, {
      type: 'bar',
      data: {
        labels: data.receitaMeses,
        datasets: [{
          label: 'Receita (R$)',
          data: data.receitaVals,
          backgroundColor: 'rgba(99,102,241,.7)',
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { callback: v => 'R$ ' + Number(v).toLocaleString('pt-BR') } } }
      }
    });
  }

  // Gráfico status
  const c2 = document.getElementById('chartStatus');
  if (c2 && data.statusLabels.length) {
    new Chart(c2, {
      type: 'doughnut',
      data: {
        labels: data.statusLabels,
        datasets: [{ data: data.statusVals, backgroundColor: ['#6366f1','#f59e0b','#ef4444','#10b981'], borderWidth: 0 }]
      },
      options: { responsive: true, cutout: '70%', plugins: { legend: { position: 'bottom', labels: { padding: 12 } } } }
    });
  }
};
</script>
