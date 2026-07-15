<?php $d=$dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h5 class="fw-bold mb-0">PDV / Vitrine</h5>
  <div class="d-flex gap-2">
    <a href="<?= base_url('produtos') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-box me-1"></i>Estoque</a>
    <a href="<?= base_url('produtos/vendas') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-receipt me-1"></i>Histórico</a>
  </div>
</div>

<div class="row g-4">
  <!-- Produtos -->
  <div class="col-lg-7">
    <div class="card card-dash h-100">
      <div class="card-header-dash"><i class="bi bi-grid me-2 text-primary"></i>Produtos</div>
      <div class="card-body">
        <input type="text" id="buscaProd" class="form-control mb-3" placeholder="Buscar produto...">
        <div class="row g-2" id="prodGrid">
          <?php foreach($d['produtos'] as $p): ?>
          <div class="col-6 col-md-4 produto-item" data-nome="<?= strtolower($p['nome']) ?>">
            <div class="card produto-card border-2 <?= $p['estoque']<=0?'opacity-50':'' ?>" onclick="<?= $p['estoque']>0?'addCarrinho('.$p['id'].',\''.addslashes($p['nome']).'\','.$p['preco_venda'].')':'' ?>">
              <div class="card-body text-center p-2">
                <div class="produto-icon mb-1"><i class="bi bi-box-seam text-primary"></i></div>
                <div class="small fw-semibold" style="font-size:.8rem"><?= esc($p['nome']) ?></div>
                <div class="text-success fw-bold small">R$ <?= number_format($p['preco_venda'],2,',','.') ?></div>
                <div class="badge <?= $p['estoque']<=0?'bg-danger':'bg-success' ?>-subtle text-<?= $p['estoque']<=0?'danger':'success' ?>" style="font-size:.7rem">
                  <?= $p['estoque']<=0?'Esgotado':'Est: '.$p['estoque'] ?>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Carrinho -->
  <div class="col-lg-5">
    <div class="card card-dash sticky-top" style="top:80px">
      <div class="card-header-dash"><i class="bi bi-cart3 me-2 text-success"></i>Carrinho</div>
      <div class="card-body p-0">
        <div id="carrinhoLista" style="min-height:80px;max-height:300px;overflow-y:auto">
          <p class="text-muted text-center py-4 small" id="carrinhoVazio">Clique nos produtos para adicionar</p>
        </div>
        <div class="p-3 border-top">
          <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
            <span>Total</span>
            <span class="text-success" id="totalValor">R$ 0,00</span>
          </div>
          <form method="POST" action="<?= base_url('produtos/vender') ?>" id="formVenda">
            <?= csrf_field() ?>
            <div id="itensHidden"></div>
            <div class="mb-2">
              <select name="aluno_id" class="form-select form-select-sm">
                <option value="">Venda avulsa</option>
                <?php foreach($d['alunos'] as $al): ?>
                <option value="<?= $al['id'] ?>"><?= esc($al['nome']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-2">
              <select name="forma_pag" class="form-select form-select-sm">
                <option value="dinheiro">Dinheiro</option>
                <option value="pix">PIX</option>
                <option value="cartao_credito">Cartão Crédito</option>
                <option value="cartao_debito">Cartão Débito</option>
              </select>
            </div>
            <div class="mb-3">
              <div class="input-group input-group-sm">
                <span class="input-group-text">Desconto R$</span>
                <input type="number" name="desconto" class="form-control" value="0" min="0" step="0.01">
              </div>
            </div>
            <button type="submit" class="btn btn-success w-100 fw-bold" id="btnFinalizar" disabled>
              <i class="bi bi-check-circle me-1"></i>Finalizar Venda
            </button>
            <button type="button" class="btn btn-outline-secondary w-100 mt-2 btn-sm" onclick="limparCarrinho()">
              <i class="bi bi-trash me-1"></i>Limpar
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
let carrinho = {};

function addCarrinho(id, nome, preco) {
  if (carrinho[id]) { carrinho[id].qtd++; }
  else { carrinho[id] = {id, nome, preco, qtd:1}; }
  renderCarrinho();
}

function removeCarrinho(id) { delete carrinho[id]; renderCarrinho(); }

function changeQtd(id, delta) {
  carrinho[id].qtd += delta;
  if (carrinho[id].qtd <= 0) delete carrinho[id];
  renderCarrinho();
}

function renderCarrinho() {
  const lista = document.getElementById('carrinhoLista');
  const vazio = document.getElementById('carrinhoVazio');
  const hidden = document.getElementById('itensHidden');
  const btnF   = document.getElementById('btnFinalizar');
  const total  = document.getElementById('totalValor');

  const items = Object.values(carrinho);
  if (items.length === 0) {
    lista.innerHTML = '<p class="text-muted text-center py-4 small" id="carrinhoVazio">Clique nos produtos para adicionar</p>';
    hidden.innerHTML = ''; btnF.disabled = true;
    total.textContent = 'R$ 0,00'; return;
  }

  let html = '', tot = 0, hidHtml = '';
  items.forEach((item, i) => {
    const sub = item.preco * item.qtd;
    tot += sub;
    html += `<div class="d-flex align-items-center gap-2 p-2 border-bottom">
      <div class="flex-grow-1">
        <div class="small fw-semibold">${item.nome}</div>
        <div class="text-muted small">R$ ${item.preco.toFixed(2).replace('.',',')} × ${item.qtd}</div>
      </div>
      <div class="d-flex align-items-center gap-1">
        <button type="button" class="btn btn-sm btn-outline-secondary py-0" onclick="changeQtd(${item.id},-1)">–</button>
        <span class="small">${item.qtd}</span>
        <button type="button" class="btn btn-sm btn-outline-secondary py-0" onclick="changeQtd(${item.id},1)">+</button>
      </div>
      <div class="fw-bold small text-success">R$ ${sub.toFixed(2).replace('.',',')}</div>
      <button type="button" class="btn btn-sm btn-outline-danger py-0" onclick="removeCarrinho(${item.id})"><i class="bi bi-x"></i></button>
    </div>`;
    hidHtml += `<input type="hidden" name="itens[${i}][produto_id]" value="${item.id}">
                <input type="hidden" name="itens[${i}][qtd]" value="${item.qtd}">`;
  });

  lista.innerHTML = html;
  hidden.innerHTML = hidHtml;
  btnF.disabled = false;
  total.textContent = 'R$ ' + tot.toFixed(2).replace('.',',');
}

function limparCarrinho() { carrinho = {}; renderCarrinho(); }

document.getElementById('buscaProd').addEventListener('input', function(){
  const q = this.value.toLowerCase();
  document.querySelectorAll('.produto-item').forEach(el=>{
    el.style.display = el.dataset.nome.includes(q) ? '' : 'none';
  });
});
</script>
