<?php $d=$dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Usuários do Sistema</h5>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalUser"><i class="bi bi-plus-lg me-1"></i>Novo Usuário</button>
</div>
<div class="card card-dash">
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light"><tr><th>Usuário</th><th>E-mail</th><th>Perfil</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach($d['usuarios'] as $u): ?>
        <tr>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="avatar-sm bg-primary-subtle text-primary"><?= strtoupper(substr($u['nome'],0,1)) ?></div>
              <span class="fw-semibold"><?= esc($u['nome']) ?></span>
            </div>
          </td>
          <td class="text-muted small"><?= esc($u['email']) ?></td>
          <td><span class="badge bg-primary-subtle text-primary"><?= ucfirst($u['perfil']) ?></span></td>
          <td><span class="badge bg-<?= $u['ativo']?'success':'secondary' ?>-subtle text-<?= $u['ativo']?'success':'secondary' ?>"><?= $u['ativo']?'Ativo':'Inativo' ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalUser" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="<?= base_url('config/usuarios/salvar') ?>">
        <?= csrf_field() ?>
        <div class="modal-header"><h6 class="modal-title fw-bold">Novo Usuário</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label fw-semibold">Nome *</label><input type="text" name="nome" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label fw-semibold">E-mail *</label><input type="email" name="email" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label fw-semibold">Senha *</label><input type="password" name="senha" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label fw-semibold">Perfil *</label>
              <select name="perfil" class="form-select">
                <option value="recepcionista">Recepcionista</option>
                <option value="professor">Professor</option>
                <option value="financeiro">Financeiro</option>
                <option value="admin">Admin</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
        </div>
      </form>
    </div>
  </div>
</div>
