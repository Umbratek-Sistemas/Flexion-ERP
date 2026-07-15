<?php $d = $dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-0">Estoque Baixo</h5>
    <div class="text-muted small"><?= count($d['produtos']) ?> produto(s) abaixo do mínimo</div>
  </div>
  <a href="<?= base_url('produtos') ?>" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left me-1"></i>Voltar
  </a>
</div>

<?php if (empty($d['produtos'])): ?>
<div class="card card-dash">
  <div class="card-body text-center py-5 text-muted">
    <i class="bi bi-check-circle fs-1 d-block mb-2 text-success opacity-50"></i>
    Todos os produtos estão com estoque adequado!
  </div>
</div>
<?php else: ?>
<div class="card card-dash">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Produto</th>
            <th>Categoria</th>
            <th>Código</th>
            <th class="text-center">Estoque Atual</th>
            <th class="text-center">Estoque Mínimo</th>
            <th class="text-center">Situação</th>
            <th class="text-end">Ação</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($d['produtos'] as $p):
            $zerado = $p['estoque'] <= 0;
          ?>
          <tr class="<?= $zerado ? 'table-danger' : 'table-warning' ?> bg-opacity-25">
            <td class="fw-semibold"><?= esc($p['nome']) ?></td>
            <td><span class="badge bg-light text-dark border"><?= esc($p['categoria']) ?></span></td>
            <td><code><?= esc($p['codigo'] ?? '–') ?></code></td>
            <td class="text-center">
              <span class="badge bg-<?= $zerado ? 'danger' : 'warning' ?> fs-6">
                <?= $p['estoque'] ?>
              </span>
            </td>
            <td class="text-center text-muted"><?= $p['estoque_min'] ?></td>
            <td class="text-center">
              <?php if ($zerado): ?>
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Esgotado</span>
              <?php else: ?>
                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Crítico</span>
              <?php endif; ?>
            </td>
            <td class="text-end">
              <a href="<?= base_url('produtos/editar/'.$p['id']) ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-pencil me-1"></i>Repor
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>
