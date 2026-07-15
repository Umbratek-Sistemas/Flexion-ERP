<?php $d=$dados; $t=$d['turma']; ?>
<?php $dias=['1'=>'Seg','2'=>'Ter','3'=>'Qua','4'=>'Qui','5'=>'Sex','6'=>'Sáb','7'=>'Dom'];
$diasStr=implode(', ', array_map(fn($x)=>$dias[$x]??$x, explode(',',$t['dias_semana']))); ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-0"><?= esc($t['nome']) ?></h5>
    <div class="text-muted small">
      <span class="badge text-white" style="background:<?= esc($t['cor']) ?>"><?= esc($t['modalidade']) ?></span>
      &nbsp;<?= date('H:i', strtotime($t['horario_ini'])) ?> – <?= date('H:i', strtotime($t['horario_fim'])) ?>
      &nbsp;·&nbsp;<?= $diasStr ?>
      <?php if($t['professor']): ?>&nbsp;·&nbsp;Prof. <?= esc($t['professor']) ?><?php endif; ?>
    </div>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('turmas/editar/'.$t['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Editar</a>
    <a href="<?= base_url('turmas') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-8">
    <div class="card card-dash">
      <div class="card-header-dash d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people me-2"></i>Inscritos (<?= count($d['inscritos']) ?>/<?= $t['vagas'] ?>)</span>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalInscrever">
          <i class="bi bi-person-plus me-1"></i>Inscrever Aluno
        </button>
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead class="table-light"><tr><th>Aluno</th><th>Telefone</th><th>Inscrito em</th><th></th></tr></thead>
          <tbody>
            <?php foreach($d['inscritos'] as $al): ?>
            <tr>
              <td><a href="<?= base_url('alunos/ver/'.$al['id']) ?>" class="fw-semibold text-decoration-none"><?= esc($al['nome']) ?></a></td>
              <td class="text-muted small"><?= esc($al['telefone'] ?? '–') ?></td>
              <td class="text-muted small"><?= date('d/m/Y', strtotime($al['data_inscricao'])) ?></td>
              <td>
                <form method="POST" action="<?= base_url('turmas/remover-aluno') ?>" class="d-inline" onsubmit="return confirm('Remover aluno da turma?')">
                  <?= csrf_field() ?>
                  <input type="hidden" name="turma_id" value="<?= $t['id'] ?>">
                  <input type="hidden" name="aluno_id" value="<?= $al['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-person-dash"></i></button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($d['inscritos'])): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">Nenhum aluno inscrito</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card card-dash">
      <div class="card-body text-center">
        <?php $pct=count($d['inscritos'])>0?round((count($d['inscritos'])/$t['vagas'])*100):0; ?>
        <div class="fs-1 fw-black text-primary"><?= $pct ?>%</div>
        <div class="text-muted small mb-3">ocupação</div>
        <div class="progress mb-3" style="height:10px">
          <div class="progress-bar <?= $pct>=90?'bg-danger':($pct>=70?'bg-warning':'bg-success') ?>" style="width:<?= $pct ?>%"></div>
        </div>
        <dl class="row text-start mb-0">
          <dt class="col-6 text-muted small">Sala</dt><dd class="col-6 small"><?= esc($t['sala']??'–') ?></dd>
          <dt class="col-6 text-muted small">Vagas totais</dt><dd class="col-6 small"><?= $t['vagas'] ?></dd>
          <dt class="col-6 text-muted small">Inscritos</dt><dd class="col-6 small"><?= count($d['inscritos']) ?></dd>
          <dt class="col-6 text-muted small">Disponíveis</dt><dd class="col-6 small"><?= $t['vagas']-count($d['inscritos']) ?></dd>
        </dl>
      </div>
    </div>
  </div>
</div>

<!-- Modal Inscrever -->
<div class="modal fade" id="modalInscrever" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <form method="POST" action="<?= base_url('turmas/inscrever') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="turma_id" value="<?= $t['id'] ?>">
        <div class="modal-header"><h6 class="modal-title fw-bold">Inscrever Aluno</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <label class="form-label fw-semibold">Buscar aluno</label>
          <input type="text" id="buscaAlunoInput" class="form-control mb-2" placeholder="Nome ou código...">
          <select name="aluno_id" class="form-select" id="alunoSelect" size="6" required>
          </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary btn-sm">Inscrever</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
let timer;
document.getElementById('buscaAlunoInput').addEventListener('input', function(){
  clearTimeout(timer);
  const q = this.value.trim();
  if(q.length < 2) return;
  timer = setTimeout(async ()=>{
    const r = await fetch('<?= base_url('alunos/buscar') ?>?q='+encodeURIComponent(q));
    const alunos = await r.json();
    const sel = document.getElementById('alunoSelect');
    sel.innerHTML = alunos.map(a=>`<option value="${a.id}">${a.nome} (${a.codigo})</option>`).join('');
  }, 300);
});
</script>
