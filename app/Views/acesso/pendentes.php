<?php $d = $dados; ?>
<div class="mb-4 d-flex justify-content-between align-items-center">
  <div>
    <h5 class="fw-bold mb-0">Check-ins Pendentes de Vínculo</h5>
    <div class="text-muted small">
      Check-ins recebidos do GymPass/TotalPass cujo aluno ainda não foi localizado no cadastro.
      Normalmente acontece na primeira visita do aluno via benefício.
    </div>
  </div>
  <a href="<?= base_url('acesso') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<div class="card card-dash">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Recebido em</th>
            <th>Parceiro</th>
            <th>Identificador enviado</th>
            <th>Mensagem</th>
            <th style="width:320px">Vincular a um aluno</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($d['pendentes'] as $p): ?>
          <tr id="pendente-<?= $p['id'] ?>">
            <td class="small"><?= date('d/m/Y H:i', strtotime($p['recebido_em'])) ?></td>
            <td><?= canal_badge($p['parceiro']) ?></td>
            <td><code><?= esc($p['identificador_aluno']) ?></code></td>
            <td class="small text-muted"><?= esc($p['mensagem'] ?? '—') ?></td>
            <td>
              <div class="input-group input-group-sm">
                <input type="text" class="form-control busca-aluno" placeholder="Buscar aluno por nome/CPF..." autocomplete="off">
                <button class="btn btn-success" onclick="vincular(<?= $p['id'] ?>)"><i class="bi bi-link-45deg"></i> Vincular</button>
              </div>
              <input type="hidden" class="aluno-id-selecionado">
              <div class="list-group resultado-busca position-absolute shadow-sm" style="z-index:10; max-width:300px;"></div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($d['pendentes'])): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">
            <i class="bi bi-check-circle-fill text-success me-1"></i>Nenhum check-in pendente de vínculo.
          </td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
const csrfName  = '<?= csrf_token() ?>';
const csrfValue = '<?= csrf_hash() ?>';
const urlBuscar = '<?= base_url('alunos/buscar') ?>';
const urlVincular = '<?= base_url('acesso/vincular') ?>';

document.querySelectorAll('.busca-aluno').forEach(function (input) {
  let timer;
  input.addEventListener('input', function () {
    clearTimeout(timer);
    const row = input.closest('tr');
    const resultado = row.querySelector('.resultado-busca');
    const q = input.value.trim();
    if (q.length < 2) { resultado.innerHTML = ''; return; }

    timer = setTimeout(async () => {
      const r = await fetch(urlBuscar + '?q=' + encodeURIComponent(q));
      const alunos = await r.json();
      resultado.innerHTML = alunos.map(a =>
        `<button type="button" class="list-group-item list-group-item-action small" data-id="${a.id}" data-nome="${a.nome}">${a.nome} — ${a.codigo}</button>`
      ).join('');

      resultado.querySelectorAll('button').forEach(btn => {
        btn.addEventListener('click', () => {
          input.value = btn.dataset.nome;
          row.querySelector('.aluno-id-selecionado').value = btn.dataset.id;
          resultado.innerHTML = '';
        });
      });
    }, 300);
  });
});

async function vincular(checkinId) {
  const row = document.getElementById('pendente-' + checkinId);
  const alunoId = row.querySelector('.aluno-id-selecionado').value;

  if (!alunoId) {
    alert('Busque e selecione um aluno na lista antes de vincular.');
    return;
  }

  const fd = new FormData();
  fd.append(csrfName, csrfValue);
  fd.append('checkin_id', checkinId);
  fd.append('aluno_id', alunoId);

  const r = await fetch(urlVincular, { method: 'POST', body: fd });
  const j = await r.json();

  if (j.status === 'success') {
    row.remove();
  } else {
    alert(j.message || 'Erro ao vincular.');
  }
}
</script>
