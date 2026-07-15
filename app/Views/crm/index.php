<?php $d=$dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">CRM / Relacionamento</h5>
  <div class="d-flex gap-2">
    <a href="<?= base_url('crm/aniversariantes') ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-balloon me-1"></i>Aniversariantes</a>
    <a href="<?= base_url('crm/inativos') ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-person-slash me-1"></i>Inativos</a>
    <a href="<?= base_url('crm/vencimentos') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-calendar-x me-1"></i>Vencimentos</a>
  </div>
</div>

<div class="row g-4">
  <!-- Aniversariantes hoje -->
  <div class="col-md-4">
    <div class="card card-dash">
      <div class="card-header-dash"><i class="bi bi-balloon-fill me-2 text-danger"></i>Aniversariantes Hoje</div>
      <div class="card-body">
        <?php if(empty($d['aniversariantes'])): ?>
        <p class="text-muted text-center py-2 small">Nenhum aniversariante hoje</p>
        <?php else: ?>
        <ul class="list-group list-group-flush">
          <?php foreach($d['aniversariantes'] as $al): ?>
          <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <div class="avatar-sm bg-danger-subtle text-danger"><?= strtoupper(substr($al['nome'],0,1)) ?></div>
              <div>
                <div class="fw-semibold small"><?= esc($al['nome']) ?></div>
                <div class="text-muted" style="font-size:.7rem"><?= date('d/m', strtotime($al['data_nascimento'])) ?></div>
              </div>
            </div>
            <a href="<?= base_url('crm/aluno/'.$al['id']) ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-chat-heart"></i></a>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Vencimentos próximos -->
  <div class="col-md-4">
    <div class="card card-dash">
      <div class="card-header-dash"><i class="bi bi-calendar-x-fill me-2 text-warning"></i>Vencendo em 7 dias</div>
      <div class="card-body p-0">
        <?php if(empty($d['vencimentos'])): ?>
        <p class="text-muted text-center py-3 small">Nenhum vencimento próximo</p>
        <?php else: ?>
        <ul class="list-group list-group-flush">
          <?php foreach(array_slice($d['vencimentos'],0,6) as $v): ?>
          <li class="list-group-item px-3 d-flex justify-content-between align-items-center">
            <div>
              <div class="fw-semibold small"><?= esc($v['nome']) ?></div>
              <div class="text-muted" style="font-size:.7rem"><?= date('d/m/Y', strtotime($v['data_fim'])) ?></div>
            </div>
            <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
              <?= (new DateTime())->diff(new DateTime($v['data_fim']))->days ?>d
            </span>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Inativos -->
  <div class="col-md-4">
    <div class="card card-dash">
      <div class="card-header-dash"><i class="bi bi-person-dash-fill me-2 text-secondary"></i>Sem acesso há 15+ dias</div>
      <div class="card-body p-0">
        <?php if(empty($d['inativos'])): ?>
        <p class="text-muted text-center py-3 small">Ótimo! Sem alunos inativos</p>
        <?php else: ?>
        <ul class="list-group list-group-flush">
          <?php foreach(array_slice($d['inativos'],0,6) as $al): ?>
          <li class="list-group-item px-3 d-flex justify-content-between align-items-center">
            <div class="fw-semibold small"><?= esc($al['nome']) ?></div>
            <a href="<?= base_url('crm/aluno/'.$al['id']) ?>" class="btn btn-sm btn-outline-secondary btn-sm"><i class="bi bi-chat"></i></a>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Últimas interações -->
  <div class="col-12">
    <div class="card card-dash">
      <div class="card-header-dash"><i class="bi bi-clock-history me-2 text-primary"></i>Últimas Interações</div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Aluno</th><th>Tipo</th><th>Descrição</th><th>Usuário</th><th>Data</th></tr></thead>
            <tbody>
              <?php foreach($d['ultimasInteracoes'] as $i): ?>
              <tr>
                <td><a href="<?= base_url('crm/aluno/'.$i['aluno_id']) ?>" class="fw-semibold text-decoration-none"><?= esc($i['aluno_nome']) ?></a></td>
                <td><span class="badge bg-primary-subtle text-primary"><?= ucfirst($i['tipo']) ?></span></td>
                <td class="text-muted small"><?= esc(substr($i['descricao'],0,60)).(strlen($i['descricao'])>60?'...':'') ?></td>
                <td class="text-muted small"><?= esc($i['usuario_nome'] ?? '–') ?></td>
                <td class="text-muted small"><?= date('d/m H:i', strtotime($i['created_at'])) ?></td>
              </tr>
              <?php endforeach; ?>
              <?php if(empty($d['ultimasInteracoes'])): ?>
              <tr><td colspan="5" class="text-center text-muted py-4">Sem interações registradas</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
