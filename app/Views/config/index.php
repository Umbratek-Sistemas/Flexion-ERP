<?php /* config/index.php */ ?>
<div class="mb-4"><h5 class="fw-bold">Configurações</h5></div>
<div class="row g-3">
  <div class="col-md-4">
    <a href="<?= base_url('config/planos') ?>" class="card card-dash text-decoration-none text-dark h-100">
      <div class="card-body d-flex gap-3 align-items-center">
        <div class="avatar-lg bg-primary-subtle text-primary" style="border-radius:14px;font-size:1.3rem"><i class="bi bi-card-list"></i></div>
        <div><h6 class="fw-bold mb-0">Planos</h6><div class="text-muted small">Gerenciar planos de matrícula</div></div>
      </div>
    </a>
  </div>
  <div class="col-md-4">
    <a href="<?= base_url('config/usuarios') ?>" class="card card-dash text-decoration-none text-dark h-100">
      <div class="card-body d-flex gap-3 align-items-center">
        <div class="avatar-lg bg-success-subtle text-success" style="border-radius:14px;font-size:1.3rem"><i class="bi bi-people-fill"></i></div>
        <div><h6 class="fw-bold mb-0">Usuários</h6><div class="text-muted small">Gerenciar usuários do sistema</div></div>
      </div>
    </a>
  </div>
  <div class="col-md-4">
    <a href="<?= base_url('config/integracoes') ?>" class="card card-dash text-decoration-none text-dark h-100">
      <div class="card-body d-flex gap-3 align-items-center">
        <div class="avatar-lg bg-danger-subtle text-danger" style="border-radius:14px;font-size:1.3rem"><i class="bi bi-lightning-charge-fill"></i></div>
        <div><h6 class="fw-bold mb-0">Integrações</h6><div class="text-muted small">GymPass e TotalPass — check-in automático</div></div>
      </div>
    </a>
  </div>
</div>
