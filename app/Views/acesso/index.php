<?php $d=$dados; ?>
<div class="row g-4">
  <!-- Terminal de Acesso -->
  <div class="col-lg-5">
    <div class="card card-dash">
      <div class="card-header-dash"><i class="bi bi-door-open-fill me-2 text-primary"></i>Terminal de Acesso</div>
      <div class="card-body text-center">
        <div id="acessoStatus" class="acesso-status mb-4">
          <div class="acesso-icon" id="acessoIcon">
            <i class="bi bi-person-badge fs-1 text-muted"></i>
          </div>
          <div id="acessoNome" class="fs-5 fw-bold text-muted mt-2">Aguardando...</div>
          <div id="acessoMsg" class="small text-muted"></div>
        </div>

        <div class="input-group mb-3">
          <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
          <input type="text" id="codigoInput" class="form-control form-control-lg text-center"
                 placeholder="Código do aluno" autofocus autocomplete="off">
          <button class="btn btn-primary" onclick="registrarAcesso()"><i class="bi bi-check-lg"></i></button>
        </div>
        <p class="text-muted small">Digite o código ou CPF do aluno e pressione Enter</p>

        <hr>
        <div class="d-flex justify-content-between text-muted small">
          <span><i class="bi bi-people me-1"></i>No local agora: <strong><?= count($d['dentro']) ?></strong></span>
          <span><i class="bi bi-calendar-check me-1"></i>Hoje: <strong><?= $d['acessosHoje'] ?></strong></span>
        </div>
      </div>
    </div>
  </div>

  <!-- Dentro da academia agora -->
  <div class="col-lg-7">
    <div class="card card-dash">
      <div class="card-header-dash d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people-fill me-2 text-success"></i>No local agora</span>
        <div class="d-flex gap-2">
          <a href="<?= base_url('acesso/pendentes') ?>" class="btn btn-sm btn-outline-warning position-relative">
            <i class="bi bi-link-45deg"></i> Vínculos pendentes
            <?php if(($d['pendentesCount'] ?? 0) > 0): ?>
              <span class="badge rounded-pill bg-danger ms-1"><?= $d['pendentesCount'] ?></span>
            <?php endif; ?>
          </a>
          <a href="<?= base_url('acesso/historico') ?>" class="btn btn-sm btn-outline-secondary">Histórico</a>
        </div>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Aluno</th><th>Canal</th><th>Entrada</th><th>Tempo</th><th></th></tr></thead>
            <tbody id="dentroTable">
              <?php foreach($d['dentro'] as $ac): ?>
              <tr id="row-<?= $ac['id'] ?>">
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="avatar-sm bg-success-subtle text-success"><?= strtoupper(substr($ac['nome'],0,1)) ?></div>
                    <span class="fw-semibold small"><?= esc($ac['nome']) ?></span>
                  </div>
                </td>
                <td><?= canal_badge($ac['canal']) ?></td>
                <td><?= date('H:i', strtotime($ac['entrada'])) ?></td>
                <td class="text-muted small" data-entrada="<?= strtotime($ac['entrada']) ?>">–</td>
                <td>
                  <form method="POST" action="<?= base_url('acesso/saida/'.$ac['id']) ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Registrar saída"><i class="bi bi-box-arrow-right"></i></button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if(empty($d['dentro'])): ?>
              <tr><td colspan="5" class="text-center text-muted py-4">Nenhum aluno no local</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const csrfName  = '<?= csrf_token() ?>';
const csrfValue = '<?= csrf_hash() ?>';
const urlRegistrar = '<?= base_url('acesso/registrar') ?>';

document.getElementById('codigoInput').addEventListener('keydown', function(e){
  if(e.key==='Enter') registrarAcesso();
});

async function registrarAcesso() {
  const input  = document.getElementById('codigoInput');
  const codigo = input.value.trim();
  if (!codigo) return;

  const icon = document.getElementById('acessoIcon');
  const nome = document.getElementById('acessoNome');
  const msg  = document.getElementById('acessoMsg');

  icon.innerHTML = '<div class="spinner-border text-primary" role="status"></div>';
  nome.textContent = 'Verificando...';
  msg.textContent = '';

  const fd = new FormData();
  fd.append(csrfName, csrfValue);
  fd.append('codigo', codigo);

  try {
    const r = await fetch(urlRegistrar, {method:'POST', body: fd});
    const j = await r.json();

    if (j.status === 'success') {
      icon.innerHTML = '<i class="bi bi-check-circle-fill text-success fs-1"></i>';
      nome.className = 'fs-5 fw-bold text-success mt-2';
      nome.textContent = j.message;
      msg.textContent = 'Acesso liberado às ' + new Date().toLocaleTimeString('pt-BR');
      setTimeout(()=>location.reload(), 2000);
    } else {
      icon.innerHTML = '<i class="bi bi-x-circle-fill text-danger fs-1"></i>';
      nome.className = 'fs-5 fw-bold text-danger mt-2';
      nome.textContent = 'Acesso Negado';
      msg.textContent = j.message;
    }
  } catch(e) {
    nome.textContent = 'Erro de comunicação';
  }
  input.value = '';
  input.focus();
}

// Atualiza tempo no local
setInterval(()=>{
  document.querySelectorAll('[data-entrada]').forEach(td=>{
    const diff = Math.floor((Date.now()/1000) - parseInt(td.dataset.entrada));
    const h = Math.floor(diff/3600), m = Math.floor((diff%3600)/60);
    td.textContent = h>0 ? h+'h '+m+'min' : m+'min';
  });
}, 30000);
document.querySelectorAll('[data-entrada]').forEach(td=>{
  const diff = Math.floor((Date.now()/1000) - parseInt(td.dataset.entrada));
  const h = Math.floor(diff/3600), m = Math.floor((diff%3600)/60);
  td.textContent = h>0 ? h+'h '+m+'min' : m+'min';
});
</script>
