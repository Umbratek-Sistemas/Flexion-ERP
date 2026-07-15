<?php $d = $dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-0">Alunos Inativos</h5>
    <div class="text-muted small">Sem acesso há mais de <?= $d['dias'] ?> dias</div>
  </div>
  <form class="d-flex gap-2 align-items-center">
    <label class="text-muted small me-1">Sem acesso há mais de</label>
    <select name="dias" class="form-select form-select-sm" style="width:90px">
      <?php foreach ([7,10,15,20,30,60] as $op): ?>
      <option value="<?= $op ?>" <?= $d['dias'] == $op ? 'selected' : '' ?>><?= $op ?> dias</option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
    <a href="<?= base_url('crm') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
  </form>
</div>

<div class="card card-dash">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Aluno</th>
            <th>Telefone</th>
            <th>Último Acesso</th>
            <th>Dias Ausente</th>
            <th class="text-end">Ação</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($d['alunos'] as $al): ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="avatar-sm bg-warning-subtle text-warning">
                  <?= strtoupper(substr($al['nome'], 0, 1)) ?>
                </div>
                <div>
                  <div class="fw-semibold small"><?= esc($al['nome']) ?></div>
                  <div class="text-muted" style="font-size:.72rem"><?= esc($al['email'] ?? '') ?></div>
                </div>
              </div>
            </td>
            <td class="small"><?= esc($al['telefone'] ?? '–') ?></td>
            <td class="text-muted small">
              <?= $al['ultimo_acesso'] ? date('d/m/Y', strtotime($al['ultimo_acesso'])) : 'Nunca acessou' ?>
            </td>
            <td>
              <span class="badge bg-<?= ($al['dias_ausente'] ?? 999) > 30 ? 'danger' : 'warning' ?>-subtle text-<?= ($al['dias_ausente'] ?? 999) > 30 ? 'danger' : 'warning' ?>">
                <?= $al['dias_ausente'] ?? '∞' ?> dias
              </span>
            </td>
            <td class="text-end">
              <a href="<?= base_url('crm/aluno/'.$al['id']) ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-chat-heart me-1"></i>Contatar
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($d['alunos'])): ?>
          <tr>
            <td colspan="5" class="text-center text-muted py-4">
              <i class="bi bi-emoji-smile d-block fs-2 mb-2 opacity-25"></i>
              Nenhum aluno inativo nos últimos <?= $d['dias'] ?> dias!
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
