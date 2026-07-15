<?php $d=$dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">Histórico de Vendas</h5>
  <a href="<?= base_url('produtos/vitrine') ?>" class="btn btn-sm btn-primary"><i class="bi bi-cart-plus me-1"></i>Nova Venda</a>
</div>
<div class="card card-dash">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>#</th><th>Data</th><th>Aluno</th><th>Vendedor</th><th>Forma Pag.</th><th>Total</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach($d['vendas'] as $v): ?>
          <tr>
            <td><code>#<?= $v['id'] ?></code></td>
            <td><?= date('d/m/Y H:i', strtotime($v['created_at'])) ?></td>
            <td><?= esc($v['aluno_nome'] ?? 'Avulso') ?></td>
            <td class="text-muted small"><?= esc($v['vendedor'] ?? '–') ?></td>
            <td><span class="badge bg-light text-dark border"><?= str_replace('_',' ',ucfirst($v['forma_pag'])) ?></span></td>
            <td class="fw-semibold text-success">R$ <?= number_format($v['total'],2,',','.') ?></td>
            <td><span class="badge bg-<?= ['finalizada'=>'success','cancelada'=>'danger','pendente'=>'warning'][$v['status']] ?>-subtle text-<?= ['finalizada'=>'success','cancelada'=>'danger','pendente'=>'warning'][$v['status']] ?>"><?= ucfirst($v['status']) ?></span></td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($d['vendas'])): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Nenhuma venda registrada</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
