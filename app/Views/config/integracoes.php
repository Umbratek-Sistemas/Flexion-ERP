<?php $d = $dados; $gp = $d['gympass']; $tp = $d['totalpass']; ?>
<div class="mb-4 d-flex justify-content-between align-items-center">
  <h5 class="fw-bold mb-0">Integrações — GymPass e TotalPass</h5>
  <a href="<?= base_url('config') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<div class="alert alert-info">
  <i class="bi bi-info-circle-fill me-2"></i>
  As credenciais (Token/API Key) só são fornecidas pelo GymPass/Wellhub e pela TotalPass depois que a academia
  se credencia como parceira em cada plataforma. Cole aqui os dados assim que recebê-los — não é necessário
  alterar nenhum código.
</div>

<div class="row g-4">

  <!-- GymPass -->
  <div class="col-12">
    <div class="card card-dash">
      <div class="card-header-dash d-flex justify-content-between align-items-center">
        <span><i class="bi bi-lightning-charge-fill me-2 text-danger"></i>GymPass / Wellhub</span>
        <?php if($gp['ativo'] ?? false): ?>
          <span class="badge bg-success-subtle text-success">Ativo</span>
        <?php else: ?>
          <span class="badge bg-secondary-subtle text-secondary">Inativo</span>
        <?php endif; ?>
      </div>
      <div class="card-body">
        <form method="POST" action="<?= base_url('config/integracoes/salvar/gympass') ?>">
          <?= csrf_field() ?>
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label fw-semibold">Access Token (Bearer)</label>
              <input type="text" name="api_key" class="form-control" value="<?= esc($gp['api_key'] ?? '') ?>" placeholder="Fornecido no credenciamento com o Wellhub">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">ID da Academia no Wellhub</label>
              <input type="text" name="id_parceiro_academia" class="form-control" value="<?= esc($gp['id_parceiro_academia'] ?? '') ?>">
            </div>
            <div class="col-md-8">
              <label class="form-label fw-semibold">Webhook Secret</label>
              <input type="text" name="webhook_secret" class="form-control" value="<?= esc($gp['webhook_secret'] ?? '') ?>" placeholder="Usado para validar a assinatura X-Gympass-Signature">
            </div>
            <div class="col-md-4 d-flex align-items-end">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="ativo" id="ativoGympass" value="1" <?= ($gp['ativo'] ?? false) ? 'checked' : '' ?>>
                <label class="form-check-label" for="ativoGympass">Integração ativa</label>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold small text-muted">URL do webhook a cadastrar no Wellhub</label>
              <div class="input-group input-group-sm">
                <input type="text" class="form-control" readonly value="<?= base_url('webhooks/gympass') ?>" id="urlGympass">
                <button type="button" class="btn btn-outline-secondary" onclick="copiar('urlGympass')"><i class="bi bi-clipboard"></i></button>
              </div>
            </div>
          </div>
          <div class="mt-3 text-end">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Salvar GymPass</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- TotalPass -->
  <div class="col-12">
    <div class="card card-dash">
      <div class="card-header-dash d-flex justify-content-between align-items-center">
        <span><i class="bi bi-lightning-charge-fill me-2 text-primary"></i>TotalPass</span>
        <?php if($tp['ativo'] ?? false): ?>
          <span class="badge bg-success-subtle text-success">Ativo</span>
        <?php else: ?>
          <span class="badge bg-secondary-subtle text-secondary">Inativo</span>
        <?php endif; ?>
      </div>
      <div class="card-body">
        <form method="POST" action="<?= base_url('config/integracoes/salvar/totalpass') ?>">
          <?= csrf_field() ?>
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label fw-semibold">API Key</label>
              <input type="text" name="api_key" class="form-control" value="<?= esc($tp['api_key'] ?? '') ?>" placeholder="XXXXXXXX-XXXX-XXXX-XXXX-XXXXXXXXXXXX">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">ID da Academia na TotalPass</label>
              <input type="text" name="id_parceiro_academia" class="form-control" value="<?= esc($tp['id_parceiro_academia'] ?? '') ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end">
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="ativo" id="ativoTotalpass" value="1" <?= ($tp['ativo'] ?? false) ? 'checked' : '' ?>>
                <label class="form-check-label" for="ativoTotalpass">Integração ativa</label>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold small text-muted">URL do webhook a cadastrar na TotalPass ("Integração Completa")</label>
              <div class="input-group input-group-sm">
                <input type="text" class="form-control" readonly value="<?= base_url('webhooks/totalpass') ?>" id="urlTotalpass">
                <button type="button" class="btn btn-outline-secondary" onclick="copiar('urlTotalpass')"><i class="bi bi-clipboard"></i></button>
              </div>
            </div>
          </div>
          <div class="mt-3 text-end">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Salvar TotalPass</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12">
    <a href="<?= base_url('acesso/pendentes') ?>" class="btn btn-outline-warning">
      <i class="bi bi-link-45deg me-1"></i>Ver check-ins pendentes de vínculo
    </a>
  </div>
</div>

<script>
function copiar(id) {
  const el = document.getElementById(id);
  el.select();
  document.execCommand('copy');
}
</script>
