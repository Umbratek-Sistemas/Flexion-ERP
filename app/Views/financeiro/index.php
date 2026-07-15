<?php $d=$dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h5 class="fw-bold mb-0">Financeiro</h5>
  <div class="d-flex gap-2">
    <a href="<?= base_url('financeiro/relatorio') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-bar-chart me-1"></i>Relatório</a>
    <a href="<?= base_url('financeiro/fluxo-caixa') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-graph-up me-1"></i>Fluxo</a>
    <a href="<?= base_url('financeiro/novo') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Novo Lançamento</a>
  </div>
</div>

<!-- KPIs -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="kpi-card kpi-success">
      <div class="kpi-icon"><i class="bi bi-arrow-up-circle-fill"></i></div>
      <div class="kpi-value">R$ <?= number_format($d['receitas'],2,',','.') ?></div>
      <div class="kpi-label">Receitas pagas</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="kpi-card kpi-danger">
      <div class="kpi-icon"><i class="bi bi-arrow-down-circle-fill"></i></div>
      <div class="kpi-value">R$ <?= number_format($d['despesas'],2,',','.') ?></div>
      <div class="kpi-label">Despesas pagas</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="kpi-card kpi-warning">
      <div class="kpi-icon"><i class="bi bi-clock-fill"></i></div>
      <div class="kpi-value">R$ <?= number_format($d['pendentes'],2,',','.') ?></div>
      <div class="kpi-label">Pendentes</div>
    </div>
  </div>
</div>

<!-- Filtros -->
<div class="card card-dash mb-4">
  <div class="card-body py-3">
    <form class="row g-2 align-items-end">
      <div class="col-md-2">
        <select name="tipo" class="form-select form-select-sm">
          <option value="todos" <?= $d['tipo']==='todos'?'selected':'' ?>>Todos</option>
          <option value="receita" <?= $d['tipo']==='receita'?'selected':'' ?>>Receitas</option>
          <option value="despesa" <?= $d['tipo']==='despesa'?'selected':'' ?>>Despesas</option>
        </select>
      </div>
      <div class="col-md-2">
        <select name="status" class="form-select form-select-sm">
          <option value="todos" <?= $d['status']==='todos'?'selected':'' ?>>Todos status</option>
          <option value="pendente" <?= $d['status']==='pendente'?'selected':'' ?>>Pendente</option>
          <option value="pago" <?= $d['status']==='pago'?'selected':'' ?>>Pago</option>
          <option value="vencido" <?= $d['status']==='vencido'?'selected':'' ?>>Vencido</option>
          <option value="cancelado" <?= $d['status']==='cancelado'?'selected':'' ?>>Cancelado</option>
        </select>
      </div>
      <div class="col-md-2">
        <select name="mes" class="form-select form-select-sm">
          <?php for($m=1;$m<=12;$m++): ?>
          <option value="<?= $m ?>" <?= $d['mes']==$m?'selected':'' ?>><?= strftime('%B', mktime(0,0,0,$m,1)) ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="col-md-2">
        <select name="ano" class="form-select form-select-sm">
          <?php for($y=date('Y');$y>=date('Y')-3;$y--): ?>
          <option value="<?= $y ?>" <?= $d['ano']==$y?'selected':'' ?>><?= $y ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel me-1"></i>Filtrar</button>
      </div>
    </form>
  </div>
</div>

<div class="card card-dash">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>Descrição</th><th>Categoria</th><th>Aluno</th><th>Vencimento</th><th>Valor</th><th>Status</th><th class="text-end">Ações</th></tr>
        </thead>
        <tbody>
          <?php foreach($d['lancamentos'] as $l): ?>
          <tr>
            <td>
              <i class="bi bi-<?= $l['tipo']==='receita'?'arrow-up-circle text-success':'arrow-down-circle text-danger' ?> me-1"></i>
              <?= esc($l['descricao']) ?>
            </td>
            <td><span class="badge bg-light text-dark border"><?= esc($l['categoria_nome']) ?></span></td>
            <td><?= esc($l['aluno_nome'] ?? '–') ?></td>
            <td><?= date('d/m/Y', strtotime($l['data_venc'])) ?></td>
            <td class="fw-semibold <?= $l['tipo']==='receita'?'text-success':'text-danger' ?>">
              R$ <?= number_format($l['valor'],2,',','.') ?>
            </td>
            <td>
              <?php $bs=['pago'=>'success','pendente'=>'warning','vencido'=>'danger','cancelado'=>'secondary']; ?>
              <span class="badge bg-<?= $bs[$l['status']] ?>-subtle text-<?= $bs[$l['status']] ?>"><?= ucfirst($l['status']) ?></span>
            </td>
            <td class="text-end">
              <div class="btn-group btn-group-sm">
                <?php if($l['status']==='pendente'): ?>
                <button class="btn btn-outline-success" onclick="pagarLancamento(<?= $l['id'] ?>)" title="Pagar"><i class="bi bi-check-lg"></i></button>
                <?php endif; ?>
                <a href="<?= base_url('financeiro/editar/'.$l['id']) ?>" class="btn btn-outline-secondary" title="Editar"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="<?= base_url('financeiro/excluir/'.$l['id']) ?>" class="d-inline" onsubmit="return confirm('Cancelar lançamento?')">
                  <?= csrf_field() ?><button type="submit" class="btn btn-outline-danger" title="Cancelar"><i class="bi bi-x-lg"></i></button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($d['lancamentos'])): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">Nenhum lançamento neste período</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Pagar -->
<div class="modal fade" id="modalPagar" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <form method="POST" id="formPagar">
        <?= csrf_field() ?>
        <div class="modal-header"><h6 class="modal-title fw-bold">Registrar Pagamento</h6></div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Data do Pagamento</label>
            <input type="date" name="data_pag" class="form-control" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Forma de Pagamento</label>
            <select name="forma_pag" class="form-select">
              <option value="dinheiro">Dinheiro</option>
              <option value="pix">PIX</option>
              <option value="cartao_credito">Cartão Crédito</option>
              <option value="cartao_debito">Cartão Débito</option>
              <option value="boleto">Boleto</option>
              <option value="transferencia">Transferência</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-success btn-sm">Confirmar Pagamento</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function pagarLancamento(id) {
  document.getElementById('formPagar').action = '<?= base_url('financeiro/pagar/') ?>' + id;
  new bootstrap.Modal(document.getElementById('modalPagar')).show();
}
</script>
