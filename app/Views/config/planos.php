<?php $d=$dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Planos</h5>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalPlano"><i class="bi bi-plus-lg me-1"></i>Novo Plano</button>
</div>
<div class="row g-3">
  <?php foreach($d['planos'] as $p): ?>
  <div class="col-md-3">
    <div class="card card-dash h-100 <?= !$p['ativo']?'opacity-50':'' ?>">
      <div class="card-body text-center">
        <div class="fs-4 fw-black text-primary mb-1">R$ <?= number_format($p['valor'],2,',','.') ?></div>
        <div class="fw-bold"><?= esc($p['nome']) ?></div>
        <div class="text-muted small"><?= $p['duracao_dias'] ?> dias</div>
        <?php if($p['descricao']): ?><p class="text-muted small mt-2"><?= esc($p['descricao']) ?></p><?php endif; ?>
      </div>
      <div class="card-footer bg-white">
        <form method="POST" action="<?= base_url('config/planos/excluir/'.$p['id']) ?>" onsubmit="return confirm('Desativar plano?')">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-sm btn-outline-danger w-100">Desativar</button>
        </form>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="modal fade" id="modalPlano" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="<?= base_url('config/planos/salvar') ?>">
        <?= csrf_field() ?>
        <div class="modal-header"><h6 class="modal-title fw-bold">Novo Plano</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label fw-semibold">Nome *</label><input type="text" name="nome" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label fw-semibold">Valor (R$) *</label><input type="number" name="valor" class="form-control" step="0.01" min="0" required></div>
            <div class="col-md-3"><label class="form-label fw-semibold">Duração (dias) *</label><input type="number" name="duracao_dias" class="form-control" min="1" value="30" required></div>
            <div class="col-12"><label class="form-label fw-semibold">Descrição</label><textarea name="descricao" class="form-control" rows="2"></textarea></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary btn-sm">Salvar Plano</button>
        </div>
      </form>
    </div>
  </div>
</div>
