<?php $d=$dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h5 class="fw-bold mb-0">Histórico de Acesso</h5>
  <a href="<?= base_url('acesso') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Terminal</a>
</div>
<div class="card card-dash mb-4">
  <div class="card-body py-3">
    <form class="row g-2">
      <div class="col-md-3">
        <input type="date" name="data" class="form-control form-control-sm" value="<?= esc($d['data']) ?>">
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search me-1"></i>Filtrar</button>
      </div>
    </form>
  </div>
</div>
<div class="card card-dash">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Aluno</th><th>Código</th><th>Entrada</th><th>Saída</th><th>Canal</th><th>Duração</th></tr></thead>
        <tbody>
          <?php foreach($d['registros'] as $r): ?>
          <tr>
            <td class="fw-semibold"><?= esc($r['nome']) ?></td>
            <td><code><?= esc($r['codigo']) ?></code></td>
            <td><?= date('H:i:s', strtotime($r['entrada'])) ?></td>
            <td><?= $r['saida'] ? date('H:i:s', strtotime($r['saida'])) : '<span class="badge bg-success-subtle text-success">No local</span>' ?></td>
            <td><span class="badge bg-secondary-subtle text-secondary"><?= $r['canal'] ?></span></td>
            <td class="text-muted small">
              <?php if($r['saida']){ $m=round((strtotime($r['saida'])-strtotime($r['entrada']))/60); echo $m.'min'; }else echo '–'; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($d['registros'])): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Nenhum acesso nesta data</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
