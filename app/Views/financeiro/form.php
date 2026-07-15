<?php $d=$dados; $l=$d['lancamento']; $edit=!empty($l); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0"><?= $edit?'Editar Lançamento':'Novo Lançamento' ?></h5>
  <a href="<?= base_url('financeiro') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>
<div class="card card-dash">
  <div class="card-body">
    <form method="POST" action="<?= base_url($edit?'financeiro/atualizar/'.$l['id']:'financeiro/salvar') ?>">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label fw-semibold">Tipo *</label>
          <select name="tipo" class="form-select" required>
            <option value="receita" <?= ($l['tipo']??'')==='receita'?'selected':'' ?>>Receita</option>
            <option value="despesa" <?= ($l['tipo']??'')==='despesa'?'selected':'' ?>>Despesa</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Categoria *</label>
          <select name="categoria_id" class="form-select" required>
            <?php foreach($d['categorias'] as $c): ?>
            <option value="<?= $c['id'] ?>" <?= ($l['categoria_id']??'')==$c['id']?'selected':'' ?>>[<?= ucfirst($c['tipo']) ?>] <?= esc($c['nome']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Descrição *</label>
          <input type="text" name="descricao" class="form-control" value="<?= esc($l['descricao']??'') ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Valor *</label>
          <div class="input-group">
            <span class="input-group-text">R$</span>
            <input type="number" name="valor" class="form-control" step="0.01" min="0" value="<?= $l['valor']??'' ?>" required>
          </div>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Data de Vencimento *</label>
          <input type="date" name="data_venc" class="form-control" value="<?= $l['data_venc']??date('Y-m-d') ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Status</label>
          <select name="status" class="form-select">
            <option value="pendente" <?= ($l['status']??'')==='pendente'?'selected':'' ?>>Pendente</option>
            <option value="pago" <?= ($l['status']??'')==='pago'?'selected':'' ?>>Pago</option>
            <option value="cancelado" <?= ($l['status']??'')==='cancelado'?'selected':'' ?>>Cancelado</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label fw-semibold">Forma de Pagamento</label>
          <select name="forma_pag" class="form-select">
            <option value="">–</option>
            <?php foreach(['dinheiro'=>'Dinheiro','pix'=>'PIX','cartao_credito'=>'Cartão Crédito','cartao_debito'=>'Cartão Débito','boleto'=>'Boleto','transferencia'=>'Transferência'] as $v=>$lb): ?>
            <option value="<?= $v ?>" <?= ($l['forma_pag']??'')===$v?'selected':'' ?>><?= $lb ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Observações</label>
          <textarea name="observacoes" class="form-control" rows="2"><?= esc($l['observacoes']??'') ?></textarea>
        </div>
        <div class="col-12 d-flex gap-2 justify-content-end">
          <a href="<?= base_url('financeiro') ?>" class="btn btn-outline-secondary">Cancelar</a>
          <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Salvar</button>
        </div>
      </div>
    </form>
  </div>
</div>
