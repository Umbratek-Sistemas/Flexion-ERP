<?php $f = $ficha; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Ficha de Treino – <?= esc($f['aluno_nome']) ?></title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, sans-serif; font-size: 12px; color: #1e293b; padding: 20px; }
    h1 { font-size: 18px; color: #6366f1; margin-bottom: 4px; }
    .sub { color: #64748b; font-size: 11px; margin-bottom: 16px; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    thead { background: #6366f1; color: #fff; }
    th, td { border: 1px solid #e2e8f0; padding: 6px 8px; text-align: left; }
    tr:nth-child(even) { background: #f8fafc; }
    .obs { border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; margin-top: 14px; font-size: 11px; }
    .badge { display:inline-block; padding:2px 6px; border-radius:4px; font-size:10px; background:#e0e7ff; color:#3730a3; }
    @media print { body { padding: 0; } }
  </style>
</head>
<body>
  <h1>Ficha de Treino – <?= esc($f['nome']) ?></h1>
  <div class="sub">
    Aluno: <strong><?= esc($f['aluno_nome']) ?></strong> &nbsp;|&nbsp;
    Professor: <strong><?= esc($f['professor_nome'] ?? 'N/A') ?></strong>
    <?php if ($f['objetivo']): ?> &nbsp;|&nbsp; Objetivo: <strong><?= esc($f['objetivo']) ?></strong><?php endif; ?>
    <?php if ($f['validade']): ?> &nbsp;|&nbsp; Válida até: <strong><?= date('d/m/Y', strtotime($f['validade'])) ?></strong><?php endif; ?>
  </div>

  <table>
    <thead>
      <tr>
        <th style="width:30px">#</th>
        <th>Exercício</th>
        <th>Grupo</th>
        <th>Séries</th>
        <th>Repetições</th>
        <th>Carga</th>
        <th>Descanso</th>
        <th>Técnica</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($exercicios as $i => $ex): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><strong><?= esc($ex['nome']) ?></strong></td>
        <td><span class="badge"><?= esc($ex['grupo_muscular'] ?? '–') ?></span></td>
        <td><?= esc($ex['serie'] ?? '–') ?></td>
        <td><?= esc($ex['repeticoes'] ?? '–') ?></td>
        <td><?= esc($ex['carga'] ?? '–') ?></td>
        <td><?= esc($ex['descanso'] ?? '–') ?></td>
        <td><?= esc($ex['tecnica'] ?? '–') ?></td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($exercicios)): ?>
      <tr><td colspan="8" style="text-align:center;color:#64748b;padding:16px">Nenhum exercício cadastrado</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <?php if ($f['observacoes']): ?>
  <div class="obs"><strong>Observações:</strong> <?= esc($f['observacoes']) ?></div>
  <?php endif; ?>

  <div style="margin-top:40px;display:grid;grid-template-columns:1fr 1fr;gap:40px;text-align:center">
    <div style="border-top:1px solid #000;padding-top:4px">Assinatura do Professor</div>
    <div style="border-top:1px solid #000;padding-top:4px">Assinatura do Aluno</div>
  </div>

  <script>window.onload = () => window.print();</script>
</body>
</html>
