<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($titulo ?? 'GymERP') ?> – FLEXION</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body>

<nav id="sidebar" class="sidebar d-flex flex-column">
  <div class="sidebar-brand">
    <img style='width: 55%' src='<?= base_url("flexionLogo.png") ?>'>
    <span>FLEXION</span>
  </div>
  <ul class="sidebar-nav flex-grow-1">
    <li class="nav-section">Principal</li>
    <li><a href="<?= base_url('dashboard') ?>" class="<?= $pagina==='dashboard/index'?'active':'' ?>">
      <i class="bi bi-grid-1x2-fill"></i> Dashboard</a></li>
    <li><a href="<?= base_url('acesso') ?>" class="<?= str_starts_with($pagina,'acesso')?'active':'' ?>">
      <i class="bi bi-door-open-fill"></i> Controle de Acesso</a></li>

    <li class="nav-section">Alunos</li>
    <li><a href="<?= base_url('alunos') ?>" class="<?= str_starts_with($pagina,'alunos')?'active':'' ?>">
      <i class="bi bi-people-fill"></i> Alunos</a></li>
    <li><a href="<?= base_url('treinos') ?>" class="<?= str_starts_with($pagina,'treinos')?'active':'' ?>">
      <i class="bi bi-journal-richtext"></i> Fichas de Treino</a></li>
    <li><a href="<?= base_url('avaliacoes') ?>" class="<?= str_starts_with($pagina,'avaliacoes')?'active':'' ?>">
      <i class="bi bi-activity"></i> Avaliações Físicas</a></li>
    <li><a href="<?= base_url('turmas') ?>" class="<?= str_starts_with($pagina,'turmas')?'active':'' ?>">
      <i class="bi bi-calendar3"></i> Turmas</a></li>
    <li><a href="<?= base_url('crm') ?>" class="<?= str_starts_with($pagina,'crm')?'active':'' ?>">
      <i class="bi bi-chat-heart-fill"></i> Relacionamento</a></li>

    <li class="nav-section">Financeiro</li>
    <li><a href="<?= base_url('financeiro') ?>"
           class="<?= in_array($pagina, ['financeiro/index','financeiro/form'])?'active':'' ?>">
      <i class="bi bi-cash-stack"></i> Lançamentos</a></li>
    <li><a href="<?= base_url('financeiro/fluxo-caixa') ?>"
           class="<?= $pagina==='financeiro/fluxo'?'active':'' ?>">
      <i class="bi bi-graph-up-arrow"></i> Fluxo de Caixa</a></li>
    <li><a href="<?= base_url('produtos') ?>" class="<?= str_starts_with($pagina,'produtos')?'active':'' ?>">
      <i class="bi bi-shop-window"></i> Produtos / PDV</a></li>

    <li class="nav-section">Relatórios</li>
    <li><a href="<?= base_url('relatorios') ?>" class="<?= str_starts_with($pagina,'relatorios')?'active':'' ?>">
      <i class="bi bi-bar-chart-fill"></i> Relatórios</a></li>

    <li class="nav-section">Sistema</li>
    <li><a href="<?= base_url('config') ?>" class="<?= str_starts_with($pagina,'config')?'active':'' ?>">
      <i class="bi bi-gear-fill"></i> Configurações</a></li>
    <li><a href="<?= base_url('logout') ?>" class="<?= str_starts_with($pagina,'logout')?'active':'' ?>"><i class="bi bi-box-arrow-right"></i> Sair</a> </li>
  </ul>
  <div class="sidebar-footer">
    <div class="d-flex align-items-center gap-2">
      <div class="avatar-sm bg-primary"><?= strtoupper(substr(session('usuario_nome') ?? 'U', 0, 1)) ?></div>
      <div class="flex-grow-1 overflow-hidden">
        <div class="fw-semibold text-truncate small text-white"><?= esc(session('usuario_nome')) ?></div>
        <div class="text-muted" style="font-size:.7rem"><?= esc(session('usuario_perfil')) ?></div>
      </div>
      <a href="<?= base_url('logout') ?>" class="text-muted" title="Sair"><i class="bi bi-box-arrow-right"></i></a>
    </div>
  </div>
</nav>

<div class="main-wrap">
  <header class="topbar d-flex align-items-center gap-3 px-4">
    <button id="sidebarToggle" class="btn btn-sm btn-light d-lg-none">
      <i class="bi bi-list fs-5"></i>
    </button>
    <h6 class="mb-0 fw-bold"><?= esc($titulo ?? '') ?></h6>
    <div class="ms-auto d-flex gap-2 align-items-center">
      <span class="badge bg-primary-subtle text-primary"><?= date('d/m/Y') ?></span>
    </div>
  </header>

  <main class="content-area p-4">
    <?php if (session('sucesso')): ?>
      <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i><?= session('sucesso') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    <?php if (session('erro')): ?>
      <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= session('erro') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <?= view($pagina, ['dados' => $dados ?? []]) ?>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="<?= base_url('js/app.js') ?>"></script>
<script>
if (typeof window.initCharts === 'function') {
  window.initCharts();
}
</script>
</body>
</html>
