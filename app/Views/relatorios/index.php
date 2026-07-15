<div class="mb-4"><h5 class="fw-bold">Relatórios</h5></div>
<div class="row g-3">
  <?php
  $rels=[
    ['alunos','Alunos','Status, novos por mês, distribuição por plano','people-fill','primary'],
    ['financeiro','Financeiro','Receitas e despesas por mês e categoria','cash-stack','success'],
    ['acesso','Acesso','Frequência por hora e dia da semana','door-open-fill','warning'],
    ['turmas','Turmas','Ocupação e inscritos por modalidade','calendar3','danger'],
  ];
  foreach($rels as [$slug,$nome,$desc,$icon,$color]):
  ?>
  <div class="col-md-3">
    <a href="<?= base_url("relatorios/{$slug}") ?>" class="card card-dash text-decoration-none text-dark h-100">
      <div class="card-body text-center py-4">
        <div class="avatar-lg bg-<?= $color ?>-subtle text-<?= $color ?> mx-auto mb-3" style="border-radius:16px;font-size:1.5rem">
          <i class="bi bi-<?= $icon ?>"></i>
        </div>
        <h6 class="fw-bold"><?= $nome ?></h6>
        <p class="text-muted small mb-0"><?= $desc ?></p>
      </div>
    </a>
  </div>
  <?php endforeach; ?>
</div>
