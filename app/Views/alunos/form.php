<?php $d = $dados; $al = $d['aluno']; $edit = !empty($al); ?>
<div class="mb-4 d-flex justify-content-between align-items-center">
  <h5 class="fw-bold mb-0"><?= $edit ? 'Editar Aluno' : 'Novo Aluno' ?></h5>
  <a href="<?= base_url('alunos') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<?php if (session('erros')): ?>
  <div class="alert alert-danger"><ul class="mb-0"><?php foreach(session('erros') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="POST" action="<?= base_url($edit ? 'alunos/atualizar/'.$al['id'] : 'alunos/salvar') ?>">
  <?= csrf_field() ?>

  <div class="row g-4">
    <!-- Dados Pessoais -->
    <div class="col-12">
      <div class="card card-dash">
        <div class="card-header-dash"><i class="bi bi-person-fill me-2 text-primary"></i>Dados Pessoais</div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Nome completo *</label>
              <input type="text" name="nome" class="form-control" value="<?= esc($al['nome'] ?? old('nome')) ?>" required>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">CPF</label>
              <input type="text" name="cpf" class="form-control mask-cpf" value="<?= esc($al['cpf'] ?? '') ?>" placeholder="000.000.000-00">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">RG</label>
              <input type="text" name="rg" class="form-control" value="<?= esc($al['rg'] ?? '') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">Data de Nascimento</label>
              <input type="date" name="data_nascimento" class="form-control" value="<?= esc($al['data_nascimento'] ?? '') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">Sexo</label>
              <select name="sexo" class="form-select">
                <option value="">Selecionar</option>
                <?php foreach(['M'=>'Masculino','F'=>'Feminino','Outro'=>'Outro'] as $v=>$l): ?>
                <option value="<?= $v ?>" <?= ($al['sexo'] ?? '')===  $v?'selected':'' ?>><?= $l ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">Telefone</label>
              <input type="text" name="telefone" class="form-control mask-tel" value="<?= esc($al['telefone'] ?? '') ?>" placeholder="(00) 00000-0000">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">E-mail</label>
              <input type="email" name="email" class="form-control" value="<?= esc($al['email'] ?? '') ?>">
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Endereço -->
    <div class="col-12">
      <div class="card card-dash">
        <div class="card-header-dash"><i class="bi bi-geo-alt-fill me-2 text-danger"></i>Endereço</div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-2">
              <label class="form-label fw-semibold">CEP</label>
              <input type="text" name="cep" class="form-control mask-cep" value="<?= esc($al['cep'] ?? '') ?>" placeholder="00000-000">
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold">Endereço</label>
              <input type="text" name="endereco" class="form-control" value="<?= esc($al['endereco'] ?? '') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold">Cidade</label>
              <input type="text" name="cidade" class="form-control" value="<?= esc($al['cidade'] ?? '') ?>">
            </div>
            <div class="col-md-2">
              <label class="form-label fw-semibold">Estado</label>
              <input type="text" name="estado" class="form-control" maxlength="2" value="<?= esc($al['estado'] ?? '') ?>">
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Matrícula -->
    <?php if (!$edit): ?>
    <div class="col-12">
      <div class="card card-dash">
        <div class="card-header-dash"><i class="bi bi-card-checklist me-2 text-success"></i>Matrícula</div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label fw-semibold">Plano</label>
              <select name="plano_id" class="form-select">
                <option value="">Sem plano agora</option>
                <?php foreach($d['planos'] as $p): ?>
                <option value="<?= $p['id'] ?>">
                  <?= esc($p['nome']) ?> – R$ <?= number_format($p['valor'],2,',','.') ?> / <?= $p['duracao_dias'] ?> dias
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Data de Matrícula</label>
              <input type="date" name="data_matricula" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Objetivo -->
    <div class="col-12">
      <div class="card card-dash">
        <div class="card-header-dash"><i class="bi bi-bullseye me-2 text-warning"></i>Informações Complementares</div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Objetivo</label>
              <textarea name="objetivo" class="form-control" rows="3" placeholder="Hipertrofia, emagrecimento..."><?= esc($al['objetivo'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Observações</label>
              <textarea name="observacoes" class="form-control" rows="3" placeholder="Lesões, restrições..."><?= esc($al['observacoes'] ?? '') ?></textarea>
            </div>
            <?php if ($edit): ?>
            <div class="col-md-3">
              <label class="form-label fw-semibold">Status</label>
              <select name="status" class="form-select">
                <?php foreach(['ativo','inativo','suspenso','cancelado'] as $s): ?>
                <option value="<?= $s ?>" <?= ($al['status']==$s)?'selected':'' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Integrações de Check-in -->
    <div class="col-12">
      <div class="card card-dash">
        <div class="card-header-dash"><i class="bi bi-lightning-charge-fill me-2 text-danger"></i>Integrações de Check-in</div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">ID GymPass / Wellhub</label>
              <input type="text" name="gympass_id" class="form-control" value="<?= esc($al['gympass_id'] ?? '') ?>" placeholder="Preenchido automaticamente no primeiro check-in">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Token TotalPass</label>
              <input type="text" name="totalpass_token" class="form-control" value="<?= esc($al['totalpass_token'] ?? '') ?>" placeholder="Geralmente o CPF cadastrado na TotalPass">
            </div>
          </div>
          <div class="form-text">Esses campos costumam ser preenchidos sozinhos ao vincular o primeiro check-in do aluno em <a href="<?= base_url('acesso/pendentes') ?>">Check-ins pendentes</a>. Só edite manualmente se souber o identificador exato.</div>
        </div>
      </div>
    </div>

    <div class="col-12 d-flex gap-2 justify-content-end">
      <a href="<?= base_url('alunos') ?>" class="btn btn-outline-secondary">Cancelar</a>
      <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-check-lg me-1"></i><?= $edit ? 'Atualizar' : 'Cadastrar Aluno' ?>
      </button>
    </div>
  </div>
</form>
