<?php

/**
 * Template de paginação Bootstrap 5 para CI4
 * Usa apenas métodos disponíveis no PagerRenderer do CI4
 */

$pager->setSurroundCount(2);

?>

<?php if ($pager->getPageCount() <= 1) return; ?>

<nav aria-label="Paginação">
  <ul class="pagination pagination-sm justify-content-end mb-0">

    <!-- Primeira / Anterior -->
    <?php if ($pager->hasPrevious()): ?>
      <li class="page-item">
        <a class="page-link" href="<?= $pager->getFirst() ?>" aria-label="Primeira">
          <i class="bi bi-chevron-double-left"></i>
        </a>
      </li>
      <li class="page-item">
        <a class="page-link" href="<?= $pager->getPrevious() ?>" aria-label="Anterior">
          <i class="bi bi-chevron-left"></i>
        </a>
      </li>
    <?php else: ?>
      <li class="page-item disabled">
        <span class="page-link"><i class="bi bi-chevron-double-left"></i></span>
      </li>
      <li class="page-item disabled">
        <span class="page-link"><i class="bi bi-chevron-left"></i></span>
      </li>
    <?php endif; ?>

    <!-- Números de página -->
    <?php foreach ($pager->links() as $link): ?>
      <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
        <a class="page-link" href="<?= $link['uri'] ?>">
          <?= $link['title'] ?>
        </a>
      </li>
    <?php endforeach; ?>

    <!-- Próxima / Última -->
    <?php if ($pager->hasNext()): ?>
      <li class="page-item">
        <a class="page-link" href="<?= $pager->getNext() ?>" aria-label="Próxima">
          <i class="bi bi-chevron-right"></i>
        </a>
      </li>
      <li class="page-item">
        <a class="page-link" href="<?= $pager->getLast() ?>" aria-label="Última">
          <i class="bi bi-chevron-double-right"></i>
        </a>
      </li>
    <?php else: ?>
      <li class="page-item disabled">
        <span class="page-link"><i class="bi bi-chevron-right"></i></span>
      </li>
      <li class="page-item disabled">
        <span class="page-link"><i class="bi bi-chevron-double-right"></i></span>
      </li>
    <?php endif; ?>

  </ul>
</nav>
