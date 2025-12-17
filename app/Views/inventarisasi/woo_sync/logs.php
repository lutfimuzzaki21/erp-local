<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-file-text"></i> <?= $title ?></h2>
        <a href="<?= site_url('/inventarisasi/woo-sync') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Filter -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="<?= site_url('/inventarisasi/woo-sync/logs') ?>" id="filterForm">
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label">Tipe Sync</label>
                        <select name="sync_type" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua</option>
                            <option value="webhook" <?= ($filters['sync_type'] ?? '') == 'webhook' ? 'selected' : '' ?>>Webhook</option>
                            <option value="cron" <?= ($filters['sync_type'] ?? '') == 'cron' ? 'selected' : '' ?>>Cron</option>
                            <option value="manual" <?= ($filters['sync_type'] ?? '') == 'manual' ? 'selected' : '' ?>>Manual</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua</option>
                            <option value="success" <?= ($filters['status'] ?? '') == 'success' ? 'selected' : '' ?>>Success</option>
                            <option value="failed" <?= ($filters['status'] ?? '') == 'failed' ? 'selected' : '' ?>>Failed</option>
                            <option value="warning" <?= ($filters['status'] ?? '') == 'warning' ? 'selected' : '' ?>>Warning</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control" value="<?= $filters['start_date'] ?>" onchange="this.form.submit()">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control" value="<?= $filters['end_date'] ?>" onchange="this.form.submit()">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary d-block w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3><?= $stats['total'] ?? 0 ?></h3>
                    <small class="text-muted">Total Logs</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-success">
                <div class="card-body">
                    <h3 class="text-success"><?= $stats['success'] ?? 0 ?></h3>
                    <small class="text-muted">Success</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-danger">
                <div class="card-body">
                    <h3 class="text-danger"><?= $stats['failed'] ?? 0 ?></h3>
                    <small class="text-muted">Failed</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-warning">
                <div class="card-body">
                    <h3 class="text-warning"><?= $stats['warning'] ?? 0 ?></h3>
                    <small class="text-muted">Warning</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Tipe</th>
                            <th>Action</th>
                            <th>Status</th>
                            <th>Message</th>
                            <th>Order ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada log</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?></td>
                                <td>
                                    <span class="badge bg-secondary"><?= $log['sync_type'] ?></span>
                                </td>
                                <td><?= $log['action'] ?></td>
                                <td>
                                    <?php
                                    $badgeClass = [
                                        'success' => 'bg-success',
                                        'failed' => 'bg-danger',
                                        'warning' => 'bg-warning'
                                    ][$log['status']] ?? 'bg-secondary';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= $log['status'] ?></span>
                                </td>
                                <td>
                                    <?= esc($log['message']) ?>
                                    <?php if (!empty($log['data'])): ?>
                                        <button class="btn btn-sm btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#data-<?= $log['id'] ?>">
                                            <i class="bi bi-info-circle"></i> Detail
                                        </button>
                                        <div class="collapse" id="data-<?= $log['id'] ?>">
                                            <pre class="mt-2 p-2 bg-light"><code><?= esc($log['data']) ?></code></pre>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?= $log['woo_order_id'] ?? '-' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if (!empty($logs) && $pager->getPageCount() > 1): ?>
            <nav aria-label="Page navigation" class="mt-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        <small>
                            Menampilkan <strong><?= ($pager->getCurrentPage() - 1) * $pager->getPerPage() + 1 ?></strong> 
                            - <strong><?= min($pager->getCurrentPage() * $pager->getPerPage(), $pager->getTotal()) ?></strong> 
                            dari <strong><?= $pager->getTotal() ?></strong> log
                        </small>
                    </div>
                    
                    <ul class="pagination pagination-modern mb-0">
                        <?php if ($pager->getCurrentPage() > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => 1])) ?>" aria-label="First">
                                <i class="bi bi-chevron-double-left"></i>
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $pager->getCurrentPage() - 1])) ?>" aria-label="Previous">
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

                        <?php
                        $start = max(1, $pager->getCurrentPage() - 2);
                        $end = min($pager->getPageCount(), $pager->getCurrentPage() + 2);
                        
                        if ($start > 1): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        <?php endif;
                        
                        for ($i = $start; $i <= $end; $i++): ?>
                            <li class="page-item <?= $i == $pager->getCurrentPage() ? 'active' : '' ?>">
                                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor;
                        
                        if ($end < $pager->getPageCount()): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        <?php endif; ?>

                        <?php if ($pager->getCurrentPage() < $pager->getPageCount()): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $pager->getCurrentPage() + 1])) ?>" aria-label="Next">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $pager->getPageCount()])) ?>" aria-label="Last">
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
                </div>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.pagination-modern {
    gap: 5px;
}

.pagination-modern .page-link {
    color: #495057;
    background-color: #fff;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 0.5rem 0.75rem;
    transition: all 0.2s ease;
    font-weight: 500;
}

.pagination-modern .page-link:hover {
    color: #007bff;
    background-color: #e9ecef;
    border-color: #dee2e6;
    transform: translateY(-2px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.pagination-modern .page-item.active .page-link {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    border-color: #007bff;
    color: #fff;
    box-shadow: 0 4px 8px rgba(0,123,255,0.3);
    transform: translateY(-2px);
}

.pagination-modern .page-item.disabled .page-link {
    color: #6c757d;
    background-color: #f8f9fa;
    border-color: #dee2e6;
    cursor: not-allowed;
    opacity: 0.6;
}

.pagination-modern .page-link i {
    font-size: 0.875rem;
}
</style>

<?= $this->endSection() ?>
