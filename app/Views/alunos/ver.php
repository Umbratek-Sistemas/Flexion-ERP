<?php $d=$dados; $al=$d['aluno']; ?>
<!-- Header do perfil -->
<div class="profile-header mb-4">
  <div class="d-flex align-items-center gap-4 flex-wrap">
    <div class="avatar-lg <?= $al['status']==='ativo'?'bg-success':'bg-secondary' ?>">
      <?= strtoupper(substr($al['nome'],0,1)) ?>
    </div>
    <div>
      <h4 class="mb-1 fw-bold"><?= esc($al['nome']) ?></h4>
      <div class="d-flex gap-2 flex-wrap">
        <span class="badge bg-primary-subtle text-primary"><?= esc($al['codigo']) ?></span>
        <?php $b=['ativo'=>'success','inativo'=>'secondary','suspenso'=>'warning','cancelado'=>'danger']; ?>
        <span class="badge bg-<?= $b[$al['status']] ?>-subtle text-<?= $b[$al['status']] ?>"><?= ucfirst($al['status']) ?></span>
        <?php if($al['data_nascimento']): ?>
        <span class="badge bg-light text-dark border"><i class="bi bi-cake2 me-1"></i><?= date('d/m/Y', strtotime($al['data_nascimento'])) ?></span>
        <?php endif; ?>
      </div>
    </div>
    <div class="ms-auto d-flex gap-2 flex-wrap">
      <a href="<?= base_url('treinos/nova-ficha/'.$al['id']) ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-journal-plus me-1"></i>Ficha</a>
      <a href="<?= base_url('avaliacoes/nova/'.$al['id']) ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-activity me-1"></i>Avaliação</a>
      <a href="<?= base_url('alunos/editar/'.$al['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil me-1"></i>Editar</a>
    </div>
  </div>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-4" id="alunoTabs">
  <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#dados"><i class="bi bi-person me-1"></i>Dados</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#matriculas"><i class="bi bi-card-checklist me-1"></i>Matrículas</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#financeiro"><i class="bi bi-cash me-1"></i>Financeiro</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#treinos"><i class="bi bi-journal me-1"></i>Treinos</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#avaliacoes"><i class="bi bi-activity me-1"></i>Avaliações</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#acessos"><i class="bi bi-door-open me-1"></i>Acessos</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#crm"><i class="bi bi-chat-heart me-1"></i>CRM</a></li>
</ul>

<div class="tab-content">
  <!-- Dados -->
  <div class="tab-pane fade show active" id="dados">
    <div class="row g-3">
      <div class="col-md-6"><div class="card card-dash"><div class="card-body">
        <h6 class="fw-bold mb-3">Informações Pessoais</h6>
        <dl class="row mb-0">
          <dt class="col-5 text-muted">CPF</dt><dd class="col-7"><?= esc($al['cpf'] ?? '–') ?></dd>
          <dt class="col-5 text-muted">RG</dt><dd class="col-7"><?= esc($al['rg'] ?? '–') ?></dd>
          <dt class="col-5 text-muted">Telefone</dt><dd class="col-7"><?= esc($al['telefone'] ?? '–') ?></dd>
          <dt class="col-5 text-muted">E-mail</dt><dd class="col-7"><?= esc($al['email'] ?? '–') ?></dd>
          <dt class="col-5 text-muted">Matrícula</dt><dd class="col-7"><?= $al['data_matricula'] ? date('d/m/Y', strtotime($al['data_matricula'])) : '–' ?></dd>
        </dl>
      </div></div></div>
      <div class="col-md-6"><div class="card card-dash"><div class="card-body">
        <h6 class="fw-bold mb-3">Endereço</h6>
        <p class="mb-0"><?= esc($al['endereco'] ?? '') ?><?= $al['cidade'] ? ', '.$al['cidade'] : '' ?><?= $al['estado'] ? '/'.$al['estado'] : '' ?><?= $al['cep'] ? ' – '.$al['cep'] : '' ?></p>
        <?php if($al['objetivo']): ?><hr><h6 class="fw-bold">Objetivo</h6><p class="mb-0 text-muted"><?= esc($al['objetivo']) ?></p><?php endif; ?>
        <?php if($al['observacoes']): ?><hr><h6 class="fw-bold">Observações</h6><p class="mb-0 text-muted"><?= esc($al['observacoes']) ?></p><?php endif; ?>
      </div></div></div>
    </div>
  </div>

  <!-- Matrículas -->
  <div class="tab-pane fade" id="matriculas">
    <div class="card card-dash">
      <div class="card-body p-0">
        <table class="table mb-0">
          <thead class="table-light"><tr><th>Plano</th><th>Início</th><th>Fim</th><th>Valor</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach($d['matriculas'] as $m): ?>
            <tr>
              <td>#<?= $m['plano_id'] ?></td>
              <td><?= date('d/m/Y', strtotime($m['data_inicio'])) ?></td>
              <td><?= date('d/m/Y', strtotime($m['data_fim'])) ?></td>
              <td>R$ <?= number_format($m['valor'],2,',','.') ?></td>
              <td><span class="badge bg-<?= ['ativa'=>'success','vencida'=>'danger','cancelada'=>'secondary','suspensa'=>'warning'][$m['status']] ?>-subtle text-<?= ['ativa'=>'success','vencida'=>'danger','cancelada'=>'secondary','suspensa'=>'warning'][$m['status']] ?>"><?= ucfirst($m['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($d['matriculas'])): ?><tr><td colspan="5" class="text-center text-muted py-3">Sem matrículas</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Financeiro -->
  <div class="tab-pane fade" id="financeiro">
    <div class="card card-dash"><div class="card-body p-0">
      <table class="table mb-0">
        <thead class="table-light"><tr><th>Descrição</th><th>Categoria</th><th>Vencimento</th><th>Valor</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach($d['lancamentos'] as $l): ?>
          <tr>
            <td><?= esc($l['descricao']) ?></td>
            <td><?= esc($l['categoria_nome']) ?></td>
            <td><?= date('d/m/Y', strtotime($l['data_venc'])) ?></td>
            <td class="<?= $l['tipo']==='receita'?'text-success':'text-danger' ?>">R$ <?= number_format($l['valor'],2,',','.') ?></td>
            <td><span class="badge bg-<?= ['pago'=>'success','pendente'=>'warning','cancelado'=>'secondary','vencido'=>'danger'][$l['status']] ?>-subtle text-<?= ['pago'=>'success','pendente'=>'warning','cancelado'=>'secondary','vencido'=>'danger'][$l['status']] ?>"><?= ucfirst($l['status']) ?></span></td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($d['lancamentos'])): ?><tr><td colspan="5" class="text-center text-muted py-3">Sem lançamentos</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div></div>
  </div>

  <!-- Treinos -->
  <div class="tab-pane fade" id="treinos">
    <div class="d-flex justify-content-end mb-3">
      <a href="<?= base_url('treinos/nova-ficha/'.$al['id']) ?>" class="btn btn-success btn-sm"><i class="bi bi-plus me-1"></i>Nova Ficha</a>
    </div>
    <div class="row g-3">
      <?php foreach($d['fichas'] as $f): ?>
      <div class="col-md-4">
        <div class="card h-100">
          <div class="card-body">
            <h6 class="fw-bold"><?= esc($f['nome']) ?></h6>
            <p class="text-muted small mb-2"><?= esc($f['objetivo'] ?? '') ?></p>
            <div class="text-muted small">Prof: <?= esc($f['professor_nome'] ?? 'N/A') ?></div>
            <?php if($f['validade']): ?><div class="text-muted small">Válida até <?= date('d/m/Y', strtotime($f['validade'])) ?></div><?php endif; ?>
          </div>
          <div class="card-footer bg-white d-flex gap-2">
            <a href="<?= base_url('treinos/ver/'.$f['id']) ?>" class="btn btn-sm btn-outline-primary flex-grow-1">Ver ficha</a>
            <a href="<?= base_url('treinos/imprimir/'.$f['id']) ?>" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="bi bi-printer"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if(empty($d['fichas'])): ?><div class="col-12"><p class="text-muted text-center py-3">Nenhuma ficha cadastrada</p></div><?php endif; ?>
    </div>
  </div>

  <!-- Avaliações -->
  <div class="tab-pane fade" id="avaliacoes">
    <div class="d-flex justify-content-between mb-3">
      <a href="<?= base_url('avaliacoes/comparar/'.$al['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-graph-up me-1"></i>Ver Evolução</a>
      <a href="<?= base_url('avaliacoes/nova/'.$al['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-plus me-1"></i>Nova Avaliação</a>
    </div>
    <div class="table-responsive"><table class="table"><thead class="table-light"><tr><th>Data</th><th>Peso</th><th>IMC</th><th>% Gordura</th><th>Professor</th><th></th></tr></thead>
      <tbody>
        <?php foreach($d['avaliacoes'] as $av): ?>
        <tr>
          <td><?= date('d/m/Y', strtotime($av['data_avaliacao'])) ?></td>
          <td><?= $av['peso'] ? $av['peso'].' kg' : '–' ?></td>
          <td><?= $av['imc'] ?? '–' ?></td>
          <td><?= $av['gordura_corporal'] ? $av['gordura_corporal'].'%' : '–' ?></td>
          <td><?= esc($av['professor_nome'] ?? '–') ?></td>
          <td><a href="<?= base_url('avaliacoes/ver/'.$av['id']) ?>" class="btn btn-sm btn-outline-primary">Ver</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($d['avaliacoes'])): ?><tr><td colspan="6" class="text-center text-muted py-3">Sem avaliações</td></tr><?php endif; ?>
      </tbody>
    </table></div>
  </div>

  <!-- Acessos -->
  <div class="tab-pane fade" id="acessos">
    <div class="table-responsive"><table class="table"><thead class="table-light"><tr><th>Entrada</th><th>Saída</th><th>Canal</th><th>Duração</th></tr></thead>
      <tbody>
        <?php foreach($d['acessos'] as $ac): ?>
        <tr>
          <td><?= date('d/m/Y H:i', strtotime($ac['entrada'])) ?></td>
          <td><?= $ac['saida'] ? date('H:i', strtotime($ac['saida'])) : '<span class="badge bg-success-subtle text-success">No local</span>' ?></td>
          <td><?= esc($ac['canal']) ?></td>
          <td><?php if($ac['saida']){ $min=round((strtotime($ac['saida'])-strtotime($ac['entrada']))/60); echo $min.'min'; }else echo '–'; ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($d['acessos'])): ?><tr><td colspan="4" class="text-center text-muted py-3">Sem registros</td></tr><?php endif; ?>
      </tbody>
    </table></div>
  </div>

  <!-- CRM -->
  <div class="tab-pane fade" id="crm">
    <div class="row g-3">
      <div class="col-md-5">
        <div class="card card-dash">
          <div class="card-header-dash">Nova Interação</div>
          <div class="card-body">
            <form method="POST" action="<?= base_url('crm/interacao') ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="aluno_id" value="<?= $al['id'] ?>">
              <div class="mb-3">
                <label class="form-label fw-semibold">Tipo</label>
                <select name="tipo" class="form-select">
                  <?php foreach(['ligacao'=>'Ligação','whatsapp'=>'WhatsApp','email'=>'E-mail','presencial'=>'Presencial','nota'=>'Nota'] as $v=>$l): ?>
                  <option value="<?= $v ?>"><?= $l ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Descrição</label>
                <textarea name="descricao" class="form-control" rows="4" required></textarea>
              </div>
              <button type="submit" class="btn btn-primary w-100">Registrar</button>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-7">
        <div class="timeline-list">
          <?php foreach($d['interacoes'] as $i): ?>
          <div class="timeline-item">
            <div class="timeline-icon <?= ['ligacao'=>'bg-primary','whatsapp'=>'bg-success','email'=>'bg-info','presencial'=>'bg-warning','nota'=>'bg-secondary'][$i['tipo']] ?>">
              <i class="bi bi-<?= ['ligacao'=>'telephone','whatsapp'=>'whatsapp','email'=>'envelope','presencial'=>'person','nota'=>'sticky'][$i['tipo']] ?>"></i>
            </div>
            <div class="timeline-body">
              <div class="d-flex justify-content-between">
                <span class="fw-semibold small"><?= ucfirst($i['tipo']) ?></span>
                <span class="text-muted small"><?= date('d/m/Y H:i', strtotime($i['created_at'])) ?></span>
              </div>
              <p class="mb-0 small text-muted"><?= esc($i['descricao']) ?></p>
              <?php if($i['usuario_nome']): ?><div class="text-muted" style="font-size:.7rem">por <?= esc($i['usuario_nome']) ?></div><?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
          <?php if(empty($d['interacoes'])): ?><p class="text-muted text-center py-3">Sem interações registradas</p><?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
