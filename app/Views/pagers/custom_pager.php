<?php

use CodeIgniter\Pager\PagerRenderer;

/**
 * @var PagerRenderer $pager
 */
$pager->setSurroundCount(2);
?>

<style>
    /* Pagination Modern */
    .pagination {
        gap: 6px;
    }

    .pagination .page-item .page-link {
        border: none;
        border-radius: 50px;
        padding: 8px 14px;
        font-size: 14px;
        font-weight: 500;
        color: #333;
        background: #fff;
        border: 1px solid #ddd;
        transition: all 0.3s ease-in-out;
    }

    .pagination .page-item .page-link:hover {
        background: #111;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.25);
        border-color: #111;
    }

    .pagination .page-item.active .page-link {
        background: #000;
        color: #fff;
        font-weight: 600;
        border: 1px solid #000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    .pagination .page-item.disabled .page-link {
        background: #f1f1f1;
        color: #aaa;
        border: 1px solid #e5e5e5;
        cursor: not-allowed;
    }
</style>

<nav aria-label="<?= lang('Pager.pageNavigation') ?>">
    <ul class="pagination justify-content-center">
        <!-- Tombol First & Prev -->
        <?php if ($pager->hasPrevious()) : ?>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getFirst() ?>" aria-label="<?= lang('Pager.first') ?>">
                    «
                </a>
            </li>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getPrevious() ?>" aria-label="<?= lang('Pager.previous') ?>">
                    ‹
                </a>
            </li>
        <?php else: ?>
            <li class="page-item disabled"><span class="page-link">«</span></li>
            <li class="page-item disabled"><span class="page-link">‹</span></li>
        <?php endif ?>

        <!-- Nomor halaman -->
        <?php foreach ($pager->links() as $link) : ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                <a class="page-link" href="<?= $link['uri'] ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach ?>

        <!-- Tombol Next & Last -->
        <?php if ($pager->hasNext()) : ?>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getNext() ?>" aria-label="<?= lang('Pager.next') ?>">
                    ›
                </a>
            </li>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getLast() ?>" aria-label="<?= lang('Pager.last') ?>">
                    »
                </a>
            </li>
        <?php else: ?>
            <li class="page-item disabled"><span class="page-link">›</span></li>
            <li class="page-item disabled"><span class="page-link">»</span></li>
        <?php endif ?>
    </ul>
</nav>
