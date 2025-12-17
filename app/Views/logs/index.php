<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><i class="bi bi-clock-history text-primary me-2"></i>Activity Logs</h1>
            <p class="text-muted mb-0">Monitor aktivitas pengguna sistem</p>
        </div>
    </div>

    <!-- Filter & Search Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary"><i class="bi bi-funnel me-2"></i>Filter & Pencarian</h6>
        </div>
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-10">
                    <label for="q" class="form-label fw-semibold">Cari</label>
                    <input class="form-control" type="search" placeholder="Cari user, role, atau action..." name="q" id="q" value="<?= esc($keyword ?? '') ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100" type="submit">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Logs Table Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary"><i class="bi bi-list-ul me-2"></i>Daftar Activity Logs</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" style="font-size: 0.85rem;">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th style="width: 60px;">#</th>
                            <th style="width: 150px;">Waktu</th>
                            <th>User</th>
                            <th>Role</th>
                            <th>Aksi</th>
                            <th style="width: 80px;">Method</th>
                            <th style="width: 120px;">IP Address</th>
                            <th style="width: 80px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($logs)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Tidak ada log ditemukan
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach($logs as $i => $row): ?>
                            <tr>
                                <td class="text-center"><?= esc($row['id']) ?></td>
                                <td class="text-center">
                                    <div><?= date('d/m/Y', strtotime($row['created_at'])) ?></div>
                                    <small class="text-muted"><?= date('H:i:s', strtotime($row['created_at'])) ?></small>
                                </td>
                                <td>
                                    <strong><?= esc($row['username']) ?></strong>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-<?php 
                                        $role = strtolower($row['role'] ?? '');
                                        if(in_array($role, ['admin', 'superadmin'])) echo 'danger';
                                        elseif($role == 'manager') echo 'warning text-dark';
                                        elseif($role == 'staff') echo 'info';
                                        else echo 'secondary';
                                    ?>"><?= esc($row['role']) ?></span>
                                </td>
                                <td>
                                    <code class="bg-light px-2 py-1 rounded"><?= esc($row['action']) ?></code>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-<?php
                                        $method = strtoupper($row['method'] ?? '');
                                        switch($method) {
                                            case 'GET': echo 'primary'; break;
                                            case 'POST': echo 'success'; break;
                                            case 'PUT': case 'PATCH': echo 'warning text-dark'; break;
                                            case 'DELETE': echo 'danger'; break;
                                            default: echo 'secondary';
                                        }
                                    ?>"><?= esc($row['method']) ?></span>
                                </td>
                                <td class="text-center">
                                    <small class="text-muted"><?= esc($row['ip_address']) ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-<?= (int)$row['status_code']>=400 ? 'danger' : ((int)$row['status_code']>=300 ? 'warning text-dark' : 'success') ?>">
                                        <?= esc($row['status_code']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">
                        Menampilkan <?= count($logs) ?> log
                    </small>
                </div>
                <div>
                    <?= $pager->links() ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
