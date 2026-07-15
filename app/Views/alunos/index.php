<?php $d = $dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="mb-0 fw-bold">Alunos <span class="badge bg-primary ms-1"><?= $d['total'] ?></span></h5>
  </div>
  <a href="<?= base_url('alunos/novo') ?>" class="btn btn-primary">
    <i class="bi bi-person-plus-fill me-1"></i> Novo Aluno
  </a>
</div>

<!-- Filtros -->
<div class="card card-dash mb-4">
  <div class="card-body py-3">
    <form class="row g-2 align-items-end">
      <div class="col-md-6">
        <input type="text" name="q" class="form-control" placeholder="Buscar por nome, e-mail, CPF ou código..." value="<?= esc($d['busca'] ?? '') ?>">
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select">
          <option value="todos" <?= ($d['status']==='todos')?'selected':'' ?>>Todos os status</option>
          <option value="ativo" <?= ($d['status']==='ativo')?'selected':'' ?>>Ativo</option>
          <option value="inativo" <?= ($d['status']==='inativo')?'selected':'' ?>>Inativo</option>
          <option value="suspenso" <?= ($d['status']==='suspenso')?'selected':'' ?>>Suspenso</option>
          <option value="cancelado" <?= ($d['status']==='cancelado')?'selected':'' ?>>Cancelado</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-search me-1"></i>Buscar</button>
        <a href="<?= base_url('alunos') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
      </div>
    </form>
  </div>
</div>

<div class="card card-dash">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Aluno</th>
            <th>Código</th>
            <th>Telefone</th>
            <th>Matrícula</th>
            <th>Status</th>
            <th class="text-end">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($d['alunos'] as $al): ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="avatar-sm <?= match($al['status']){'ativo'=>'bg-success-subtle text-success','inativo'=>'bg-secondary-subtle text-secondary',default=>'bg-danger-subtle text-danger'} ?>">
                  <?= strtoupper(substr($al['nome'],0,1)) ?>
                </div>
                <div>
                  <div class="fw-semibold"><?= esc($al['nome']) ?></div>
                  <div class="text-muted small"><?= esc($al['email'] ?? '–') ?></div>
                </div>
              </div>
            </td>
            <td><code><?= esc($al['codigo']) ?></code></td>
            <td><?= esc($al['telefone'] ?? '–') ?></td>
            <td><?= $al['data_matricula'] ? date('d/m/Y', strtotime($al['data_matricula'])) : '–' ?></td>
            <td>
              <?php $badges=['ativo'=>'success','inativo'=>'secondary','suspenso'=>'warning','cancelado'=>'danger']; ?>
              <span class="badge bg-<?= $badges[$al['status']] ?? 'secondary' ?>-subtle text-<?= $badges[$al['status']] ?? 'secondary' ?> border border-<?= $badges[$al['status']] ?? 'secondary' ?>-subtle">
                <?= ucfirst($al['status']) ?>
              </span>
            </td>
            <td class="text-end">
              <div class="btn-group btn-group-sm">
                <a href="<?= base_url('alunos/ver/'.$al['id']) ?>" class="btn btn-outline-primary" title="Ver"><i class="bi bi-eye"></i></a>
                <a href="<?= base_url('alunos/editar/'.$al['id']) ?>" class="btn btn-outline-secondary" title="Editar"><i class="bi bi-pencil"></i></a>
                <a href="<?= base_url('treinos/nova-ficha/'.$al['id']) ?>" class="btn btn-outline-success" title="Ficha"><i class="bi bi-journal-plus"></i></a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($d['alunos'])): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Nenhum aluno encontrado</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php if ($d['pager']): ?>
  <div class="card-footer bg-white">
    <?= $d['pager']->links('default','bootstrap_full') ?>
  </div>
  <?php endif; ?>
</div>
