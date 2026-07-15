<?php $d = $dados; $al = $d['aluno']; ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-0">CRM – <?= esc($al['nome']) ?></h5>
    <div class="text-muted small">Histórico de relacionamento</div>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('alunos/ver/'.$al['id']) ?>" class="btn btn-sm btn-outline-primary">
      <i class="bi bi-person me-1"></i>Ver Perfil
    </a>
    <a href="<?= base_url('crm') ?>" class="btn btn-sm btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
  </div>
</div>

<div class="row g-4">
  <!-- Formulário -->
  <div class="col-md-4">
    <div class="card card-dash">
      <div class="card-header-dash"><i class="bi bi-plus-circle me-2 text-primary"></i>Nova Interação</div>
      <div class="card-body">
        <form method="POST" action="<?= base_url('crm/interacao') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="aluno_id" value="<?= $al['id'] ?>">
          <div class="mb-3">
            <label class="form-label fw-semibold">Tipo</label>
            <select name="tipo" class="form-select">
              <option value="ligacao">📞 Ligação</option>
              <option value="whatsapp">💬 WhatsApp</option>
              <option value="email">✉️ E-mail</option>
              <option value="presencial">🤝 Presencial</option>
              <option value="nota">📝 Nota</option>
              <option value="renovacao">🔄 Renovação</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Descrição *</label>
            <textarea name="descricao" class="form-control" rows="5" required placeholder="Descreva o contato..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-check-lg me-1"></i>Registrar
          </button>
        </form>
      </div>
    </div>

    <!-- Info rápida -->
    <div class="card card-dash mt-3">
      <div class="card-header-dash"><i class="bi bi-person-fill me-2 text-muted"></i>Dados Rápidos</div>
      <div class="card-body">
        <dl class="row mb-0 small">
          <dt class="col-5 text-muted">Telefone</dt>
          <dd class="col-7"><?= esc($al['telefone'] ?? '–') ?></dd>
          <dt class="col-5 text-muted">E-mail</dt>
          <dd class="col-7 text-truncate"><?= esc($al['email'] ?? '–') ?></dd>
          <dt class="col-5 text-muted">Status</dt>
          <dd class="col-7"><span class="badge bg-<?= $al['status']==='ativo'?'success':'secondary' ?>-subtle text-<?= $al['status']==='ativo'?'success':'secondary' ?>"><?= ucfirst($al['status']) ?></span></dd>
        </dl>
      </div>
    </div>
  </div>

  <!-- Timeline -->
  <div class="col-md-8">
    <div class="card card-dash">
      <div class="card-header-dash">
        <i class="bi bi-clock-history me-2 text-primary"></i>
        Histórico de Interações
        <span class="badge bg-primary-subtle text-primary ms-2"><?= count($d['interacoes']) ?></span>
      </div>
      <div class="card-body">
        <?php if (empty($d['interacoes'])): ?>
          <p class="text-muted text-center py-4">Nenhuma interação registrada ainda.</p>
        <?php else: ?>
        <div class="timeline-list">
          <?php
          $icones = ['ligacao'=>'telephone-fill','whatsapp'=>'whatsapp','email'=>'envelope-fill','presencial'=>'people-fill','nota'=>'sticky-fill','aniversario'=>'balloon-fill','renovacao'=>'arrow-repeat'];
          $cores  = ['ligacao'=>'bg-primary','whatsapp'=>'bg-success','email'=>'bg-info','presencial'=>'bg-warning','nota'=>'bg-secondary','aniversario'=>'bg-danger','renovacao'=>'bg-purple'];
          foreach ($d['interacoes'] as $i):
          ?>
          <div class="timeline-item">
            <div class="timeline-icon <?= $cores[$i['tipo']] ?? 'bg-secondary' ?>">
              <i class="bi bi-<?= $icones[$i['tipo']] ?? 'chat' ?>"></i>
            </div>
            <div class="timeline-body">
              <div class="d-flex justify-content-between align-items-start mb-1">
                <span class="fw-semibold small"><?= ucfirst($i['tipo']) ?></span>
                <span class="text-muted" style="font-size:.72rem">
                  <?= date('d/m/Y H:i', strtotime($i['created_at'])) ?>
                </span>
              </div>
              <p class="mb-0 small text-muted"><?= nl2br(esc($i['descricao'])) ?></p>
              <?php if (!empty($i['usuario_nome'])): ?>
              <div class="text-muted mt-1" style="font-size:.7rem">
                <i class="bi bi-person me-1"></i><?= esc($i['usuario_nome']) ?>
              </div>
              <?php endif; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
