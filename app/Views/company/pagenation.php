<div class="ht-80 bd d-flex align-items-center justify-content-center">
  <nav aria-label="Page navigation">
    <ul class="pagination pagination-basic mg-b-0">

      <?php if ($pager->getPageCount() <= 1): ?>
        <!-- 페이지가 1개뿐일 때도 1만 표시 -->
        <li class="page-item active">
          <a class="page-link pagenum" href="#">1</a>
        </li>
      <?php else: ?>

        <?php if ($pager->hasPrevious()): ?>
          <li class="page-item">
            <a class="page-link" href="<?= $pager->getFirst() ?>" aria-label="First">
              <i class="fa fa-angle-double-left"></i>
            </a>
          </li>
        <?php endif ?>

        <?php foreach ($pager->links() as $link): ?>
          <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
            <a class="page-link" href="<?= $link['uri'] ?>">
              <?= $link['title'] ?>
            </a>
          </li>
        <?php endforeach ?>

        <?php if ($pager->hasNext()): ?>
          <li class="page-item">
            <a class="page-link" href="<?= $pager->getLast() ?>" aria-label="Last">
              <i class="fa fa-angle-double-right"></i>
            </a>
          </li>
        <?php endif ?>

      <?php endif ?>

    </ul>
  </nav>
</div>