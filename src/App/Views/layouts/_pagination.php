<?php
/** @var \Core\Pagination $pagination */
if (!isset($pagination) || $pagination->getTotalPages() <= 1) return;

$range = $pagination->getRange();
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
    <div class="text-muted small">
        Hiển thị <?= $range['from'] ?>–<?= $range['to'] ?> / <?= $pagination->getTotalRecords() ?> kết quả
    </div>
    <nav>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item <?= $pagination->hasPrevious() ? '' : 'disabled' ?>">
                <a class="page-link" href="<?= $pagination->hasPrevious() ? htmlspecialchars($pagination->getUrl($pagination->getPreviousPage())) : '#' ?>">
                    <i class="fas fa-chevron-left"></i>
                </a>
            </li>
            <?php foreach ($pagination->getPages() as $page): ?>
                <?php if ($page === '...'): ?>
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                <?php else: ?>
                    <li class="page-item <?= $page == $pagination->getCurrentPage() ? 'active' : '' ?>">
                        <a class="page-link" href="<?= htmlspecialchars($pagination->getUrl($page)) ?>"><?= $page ?></a>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
            <li class="page-item <?= $pagination->hasNext() ? '' : 'disabled' ?>">
                <a class="page-link" href="<?= $pagination->hasNext() ? htmlspecialchars($pagination->getUrl($pagination->getNextPage())) : '#' ?>">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </li>
        </ul>
    </nav>
</div>
