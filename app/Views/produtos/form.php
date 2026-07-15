<?php $d=$dados; $p=$d['produto']; $edit=!empty($p); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0"><?= $edit?'Editar Produto':'Novo Produto' ?></h5>
  <a href="<?= base_url('produtos') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>
<div class="card card-dash">
  <div class="card-body">
    <form method="POST" action="<?= base_url($edit?'produtos/atualizar/'.$p['id']:'produtos/salvar') ?>">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Nome *</label>
          <input type="text" name="nome" class="form-control" value="<?= esc($p['nome']??'') ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Categoria *</label>
          <select name="categoria_id" class="form-select" required>
            <?php foreach($d['categorias'] as $c): ?>
            <option value="<?= $c['id'] ?>" <?= ($p['categoria_id']??'')==$c['id']?'selected':'' ?>><?= esc($c['nome']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Código</label>
          <input type="text" name="codigo" class="form-control" value="<?= esc($p['codigo']??'') ?>" placeholder="Gerado automaticamente">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Preço de Custo</label>
          <div class="input-group">
            <span class="input-group-text">R$</span>
            <input type="number" name="preco_custo" class="form-control" step="0.01" min="0" value="<?= $p['preco_custo']??'0' ?>">
          </div>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Preço de Venda *</label>
          <div class="input-group">
            <span class="input-group-text">R$</span>
            <input type="number" name="preco_venda" class="form-control" step="0.01" min="0" value="<?= $p['preco_venda']??'' ?>" required>
          </div>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Estoque</label>
          <input type="number" name="estoque" class="form-control" min="0" value="<?= $p['estoque']??'0' ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Estoque Mínimo</label>
          <input type="number" name="estoque_min" class="form-control" min="0" value="<?= $p['estoque_min']??'5' ?>">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Descrição</label>
          <textarea name="descricao" class="form-control" rows="3"><?= esc($p['descricao']??'') ?></textarea>
        </div>
        <div class="col-12 d-flex gap-2 justify-content-end">
          <a href="<?= base_url('produtos') ?>" class="btn btn-outline-secondary">Cancelar</a>
          <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Salvar</button>
        </div>
      </div>
    </form>
  </div>
</div>
