<?php $d = $dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-0">Vencimentos Próximos</h5>
    <div class="text-muted small"><?= count($d['vencimentos']) ?> matrícula(s) vencendo em até <?= $d['dias'] ?> dias</div>
  </div>
  <form class="d-flex gap-2 align-items-center">
    <label class="text-muted small me-1">Vencendo em</label>
    <select name="dias" class="form-select form-select-sm" style="width:90px">
      <?php foreach ([3,5,7,10,15,30] as $op): ?>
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
            <th>Vencimento</th>
            <th>Dias Restantes</th>
            <th>Valor</th>
            <th class="text-end">Ação</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($d['vencimentos'] as $v):
            $diff  = (new DateTime())->diff(new DateTime($v['data_fim']))->days;
            $urgente = $diff <= 3;
          ?>
          <tr class="<?= $urgente ? 'table-danger' : '' ?>">
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="avatar-sm bg-<?= $urgente ? 'danger' : 'warning' ?>-subtle text-<?= $urgente ? 'danger' : 'warning' ?>">
                  <?= strtoupper(substr($v['nome'], 0, 1)) ?>
                </div>
                <span class="fw-semibold small"><?= esc($v['nome']) ?></span>
              </div>
            </td>
            <td class="small"><?= esc($v['telefone'] ?? '–') ?></td>
            <td class="small"><?= date('d/m/Y', strtotime($v['data_fim'])) ?></td>
            <td>
              <span class="badge bg-<?= $urgente ? 'danger' : 'warning' ?>-subtle text-<?= $urgente ? 'danger' : 'warning' ?> border border-<?= $urgente ? 'danger' : 'warning' ?>-subtle">
                <?= $diff ?> dia<?= $diff != 1 ? 's' : '' ?>
              </span>
            </td>
            <td class="text-muted small">R$ <?= number_format($v['valor'], 2, ',', '.') ?></td>
            <td class="text-end">
              <a href="<?= base_url('crm/aluno/'.$v['aluno_id']) ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-chat-heart me-1"></i>Contatar
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($d['vencimentos'])): ?>
          <tr>
            <td colspan="6" class="text-center text-muted py-4">
              <i class="bi bi-check-circle d-block fs-2 mb-2 opacity-25"></i>
              Nenhum vencimento nos próximos <?= $d['dias'] ?> dias
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
