<?php $av = $avaliacao; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Avaliação Física – <?= esc($av['aluno_nome']) ?></title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, sans-serif; font-size: 12px; color: #1e293b; padding: 20px; }
    h1 { font-size: 18px; color: #6366f1; margin-bottom: 4px; }
    .sub { color: #64748b; font-size: 11px; margin-bottom: 16px; }
    .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
    .box { border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; }
    .box h2 { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #6366f1; margin-bottom: 8px; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px; }
    dl { display: grid; grid-template-columns: 1fr 1fr; gap: 2px 8px; }
    dt { color: #64748b; }
    dd { font-weight: 600; }
    .obs { border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; margin-top: 8px; }
    @media print { body { padding: 0; } button { display: none; } }
  </style>
</head>
<body>
  <h1>Avaliação Física</h1>
  <div class="sub">
    Aluno: <strong><?= esc($av['aluno_nome']) ?></strong> &nbsp;|&nbsp;
    Data: <strong><?= date('d/m/Y', strtotime($av['data_avaliacao'])) ?></strong> &nbsp;|&nbsp;
    Professor: <strong><?= esc($av['professor_nome'] ?? 'N/A') ?></strong>
    <?php if (!empty($av['data_nascimento'])): ?>
    &nbsp;|&nbsp; Sexo: <strong><?= esc($av['sexo'] ?? '–') ?></strong>
    <?php endif; ?>
  </div>

  <div class="grid">
    <div class="box">
      <h2>Composição Corporal</h2>
      <dl>
        <dt>Peso</dt><dd><?= $av['peso'] ? $av['peso'].' kg' : '–' ?></dd>
        <dt>Altura</dt><dd><?= $av['altura'] ? $av['altura'].' m' : '–' ?></dd>
        <dt>IMC</dt><dd><?= $av['imc'] ?? '–' ?></dd>
        <dt>% Gordura</dt><dd><?= $av['gordura_corporal'] ? $av['gordura_corporal'].'%' : '–' ?></dd>
        <dt>Massa Muscular</dt><dd><?= $av['massa_muscular'] ? $av['massa_muscular'].' kg' : '–' ?></dd>
      </dl>
    </div>
    <div class="box">
      <h2>Testes Clínicos</h2>
      <dl>
        <dt>PA Sistólica</dt><dd><?= $av['pa_sistolica'] ? $av['pa_sistolica'].' mmHg' : '–' ?></dd>
        <dt>PA Diastólica</dt><dd><?= $av['pa_diastolica'] ? $av['pa_diastolica'].' mmHg' : '–' ?></dd>
        <dt>FC Repouso</dt><dd><?= $av['fc_repouso'] ? $av['fc_repouso'].' bpm' : '–' ?></dd>
        <dt>Flexibilidade</dt><dd><?= $av['flexibilidade'] ? $av['flexibilidade'].' cm' : '–' ?></dd>
      </dl>
    </div>
    <div class="box">
      <h2>Circunferências (cm)</h2>
      <dl>
        <dt>Pescoço</dt><dd><?= $av['circ_pescoco'] ?? '–' ?></dd>
        <dt>Tórax</dt><dd><?= $av['circ_torax'] ?? '–' ?></dd>
        <dt>Cintura</dt><dd><?= $av['circ_cintura'] ?? '–' ?></dd>
        <dt>Quadril</dt><dd><?= $av['circ_quadril'] ?? '–' ?></dd>
        <dt>Braço Dir.</dt><dd><?= $av['circ_braco_d'] ?? '–' ?></dd>
        <dt>Braço Esq.</dt><dd><?= $av['circ_braco_e'] ?? '–' ?></dd>
        <dt>Coxa Dir.</dt><dd><?= $av['circ_coxa_d'] ?? '–' ?></dd>
        <dt>Coxa Esq.</dt><dd><?= $av['circ_coxa_e'] ?? '–' ?></dd>
        <dt>Panturrilha</dt><dd><?= $av['circ_panturrilha'] ?? '–' ?></dd>
      </dl>
    </div>
    <div class="box">
      <h2>Dobras Cutâneas (mm)</h2>
      <dl>
        <dt>Tricipital</dt><dd><?= $av['dc_tricipital'] ?? '–' ?></dd>
        <dt>Subescapular</dt><dd><?= $av['dc_subescapular'] ?? '–' ?></dd>
        <dt>Abdominal</dt><dd><?= $av['dc_abdominal'] ?? '–' ?></dd>
        <dt>Suprailíaca</dt><dd><?= $av['dc_suprailiaca'] ?? '–' ?></dd>
        <dt>Coxa</dt><dd><?= $av['dc_coxa'] ?? '–' ?></dd>
      </dl>
    </div>
  </div>

  <?php if ($av['observacoes']): ?>
  <div class="obs"><strong>Observações:</strong> <?= esc($av['observacoes']) ?></div>
  <?php endif; ?>

  <div style="margin-top:40px;display:grid;grid-template-columns:1fr 1fr;gap:40px;text-align:center">
    <div style="border-top:1px solid #000;padding-top:4px">Assinatura do Professor</div>
    <div style="border-top:1px solid #000;padding-top:4px">Assinatura do Aluno</div>
  </div>

  <script>window.onload = () => window.print();</script>
</body>
</html>
