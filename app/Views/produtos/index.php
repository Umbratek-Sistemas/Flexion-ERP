<?php $d=$dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h5 class="fw-bold mb-0">Produtos
    <?php if($d['estoqueBaixo']>0): ?>
    <a href="<?= base_url('produtos/estoque-baixo') ?>" class="badge bg-danger-subtle text-danger ms-1 text-decoration-none">
      <i class="bi bi-exclamation-triangle me-1"></i><?= $d['estoqueBaixo'] ?> estoque baixo
    </a>
    <?php endif; ?>
  </h5>
  <div class="d-flex gap-2">
    <a href="<?= base_url('produtos/vitrine') ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-cart3 me-1"></i>PDV</a>
    <a href="<?= base_url('produtos/vendas') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-receipt me-1"></i>Vendas</a>
    <a href="<?= base_url('produtos/novo') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Novo Produto</a>
  </div>
</div>

<div class="card card-dash mb-4">
  <div class="card-body py-3">
    <form class="row g-2">
      <div class="col-md-5"><input type="text" name="q" class="form-control form-control-sm" placeholder="Buscar produto..." value="<?= esc($d['busca']??'') ?>"></div>
      <div class="col-md-3">
        <select name="categoria" class="form-select form-select-sm">
          <option value="">Todas as categorias</option>
          <?php foreach($d['categorias'] as $c): ?>
          <option value="<?= $c['id'] ?>" <?= $d['cat']==$c['id']?'selected':'' ?>><?= esc($c['nome']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search me-1"></i>Buscar</button>
      </div>
    </form>
  </div>
</div>

<div class="card card-dash">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>Produto</th><th>Categoria</th><th>Código</th><th>Custo</th><th>Venda</th><th>Estoque</th><th class="text-end">Ações</th></tr>
        </thead>
        <tbody>
          <?php foreach($d['produtos'] as $p): ?>
          <tr>
            <td class="fw-semibold"><?= esc($p['nome']) ?></td>
            <td><span class="badge bg-light text-dark border"><?= esc($p['categoria']) ?></span></td>
            <td><code><?= esc($p['codigo']??'–') ?></code></td>
            <td class="text-muted">R$ <?= number_format($p['preco_custo'],2,',','.') ?></td>
            <td class="fw-semibold text-success">R$ <?= number_format($p['preco_venda'],2,',','.') ?></td>
            <td>
              <span class="badge bg-<?= $p['estoque']<=$p['estoque_min']?'danger':'success' ?>-subtle text-<?= $p['estoque']<=$p['estoque_min']?'danger':'success' ?>">
                <?= $p['estoque'] ?> un
              </span>
            </td>
            <td class="text-end">
              <div class="btn-group btn-group-sm">
                <a href="<?= base_url('produtos/editar/'.$p['id']) ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="<?= base_url('produtos/excluir/'.$p['id']) ?>" class="d-inline" onsubmit="return confirm('Desativar produto?')">
                  <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($d['produtos'])): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Nenhum produto encontrado</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
