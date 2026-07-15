<?php $d=$dados; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h5 class="fw-bold mb-0">Banco de Exercícios</h5>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalExercicio">
    <i class="bi bi-plus-lg me-1"></i>Novo Exercício
  </button>
</div>

<?php
$grupos = [];
foreach ($d['exercicios'] as $ex) {
    $grupos[$ex['grupo_muscular'] ?? 'Outros'][] = $ex;
}
?>

<div class="row g-3">
  <?php foreach($grupos as $grupo => $exercicios): ?>
  <div class="col-12">
    <div class="card card-dash">
      <div class="card-header-dash">
        <i class="bi bi-diagram-3 me-2 text-primary"></i>
        <?= esc($grupo) ?>
        <span class="badge bg-primary-subtle text-primary ms-2"><?= count($exercicios) ?></span>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Exercício</th><th>Equipamento</th><th>Descrição</th></tr></thead>
            <tbody>
              <?php foreach($exercicios as $ex): ?>
              <tr>
                <td class="fw-semibold"><?= esc($ex['nome']) ?></td>
                <td><span class="badge bg-secondary-subtle text-secondary"><?= esc($ex['equipamento'] ?? '–') ?></span></td>
                <td class="text-muted small"><?= esc($ex['descricao'] ?? '–') ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if(empty($d['exercicios'])): ?>
  <div class="col-12"><div class="card card-dash"><div class="card-body text-center text-muted py-5">Nenhum exercício cadastrado</div></div></div>
  <?php endif; ?>
</div>

<!-- Modal novo exercício -->
<div class="modal fade" id="modalExercicio" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="<?= base_url('treinos/exercicios/salvar') ?>">
        <?= csrf_field() ?>
        <div class="modal-header"><h6 class="modal-title fw-bold">Novo Exercício</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nome *</label>
            <input type="text" name="nome" class="form-control" required>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Grupo Muscular</label>
              <input type="text" name="grupo_muscular" class="form-control" list="grupos" placeholder="Ex: Peito">
              <datalist id="grupos">
                <?php foreach(array_keys($grupos) as $g): ?><option value="<?= esc($g) ?>"><?php endforeach; ?>
              </datalist>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Equipamento</label>
              <input type="text" name="equipamento" class="form-control" placeholder="Halteres, Barra...">
            </div>
          </div>
          <div class="mt-3">
            <label class="form-label fw-semibold">Descrição / Execução</label>
            <textarea name="descricao" class="form-control" rows="3"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary btn-sm">Salvar Exercício</button>
        </div>
      </form>
    </div>
  </div>
</div>
