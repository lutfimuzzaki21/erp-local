<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1 text-dark fw-bold">🚚 <?= $title ?></h2>
            <p class="text-muted mb-0">Pantau pergerakan barang antar cabang</p>
        </div>
        <div class="d-flex gap-2">
            <div class="dropdown">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-download"></i> Export
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="?<?= http_build_query(array_merge($filters, ['format' => 'excel'])) ?>">
                        <i class="bi bi-file-earmark-excel text-success"></i> Excel
                    </a></li>
                    <li><a class="dropdown-item" href="?<?= http_build_query(array_merge($filters, ['format' => 'pdf'])) ?>">
                        <i class="bi bi-file-earmark-pdf text-danger"></i> PDF
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="javascript:window.print()">
                        <i class="bi bi-printer"></i> Print
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3">
                <i class="bi bi-funnel"></i> Filter Laporan
            </h6>
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="tanggal_awal" class="form-label fw-semibold">Tanggal Awal</label>
                    <input type="date" class="form-control form-control-lg" id="tanggal_awal" name="tanggal_awal"
                           value="<?= $filters['tanggal_awal'] ?>">
                </div>
                <div class="col-md-3">
                    <label for="tanggal_akhir" class="form-label fw-semibold">Tanggal Akhir</label>
                    <input type="date" class="form-control form-control-lg" id="tanggal_akhir" name="tanggal_akhir"
                           value="<?= $filters['tanggal_akhir'] ?>">
                </div>
                <div class="col-md-2">
                    <label for="branch_id" class="form-label fw-semibold">Cabang</label>
                    <select class="form-select form-select-lg" id="branch_id" name="branch_id">
                        <option value="">Semua Cabang</option>
                        <?php foreach($branches as $branch): ?>
                            <option value="<?= $branch['id'] ?>" <?= ($filters['branch_id'] == $branch['id']) ? 'selected' : '' ?>>
                                <?= esc($branch['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label fw-semibold">Status</label>
                    <select class="form-select form-select-lg" id="status" name="status">
                        <option value="">Semua Status</option>
                        <option value="dikirim" <?= $filters['status'] == 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                        <option value="diterima" <?= $filters['status'] == 'diterima' ? 'selected' : '' ?>>Diterima</option>
                        <option value="ditolak" <?= $filters['status'] == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                </div>
                <div class="col-12">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="bi bi-search"></i> Filter
                        </button>
                        <a href="<?= current_url() ?>" class="btn btn-outline-secondary btn-lg px-4">
                            <i class="bi bi-arrow-clockwise"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-4 hover-lift">
                <div class="card-body text-center p-4">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-truck text-primary fs-4"></i>
                    </div>
                    <h3 class="fw-bold text-primary mb-1"><?= number_format($stats['total_transfer']) ?></h3>
                    <p class="text-muted mb-0 fw-semibold">Total Transfer</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-4 hover-lift">
                <div class="card-body text-center p-4">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-boxes text-success fs-4"></i>
                    </div>
                    <h3 class="fw-bold text-success mb-1"><?= number_format($stats['total_qty_transfer']) ?></h3>
                    <p class="text-muted mb-0 fw-semibold">Total Qty Transfer</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-4 hover-lift">
                <div class="card-body text-center p-4">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-check-circle text-info fs-4"></i>
                    </div>
                    <h3 class="fw-bold text-info mb-1">-</h3>
                    <p class="text-muted mb-0 fw-semibold">Qty Diterima</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-4 hover-lift">
                <div class="card-body text-center p-4">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-clock text-warning fs-4"></i>
                    </div>
                    <h3 class="fw-bold text-warning mb-1">-</h3>
                    <p class="text-muted mb-0 fw-semibold">Status</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Data Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h6 class="m-0 fw-bold text-dark">
                <i class="bi bi-table me-2"></i>Data Transfer Barang
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 fw-semibold ps-4">#</th>
                            <th class="border-0 fw-semibold">No. Transfer</th>
                            <th class="border-0 fw-semibold">Tanggal Kirim</th>
                            <th class="border-0 fw-semibold">Tanggal Terima</th>
                            <th class="border-0 fw-semibold">Cabang Tujuan</th>
                            <th class="border-0 fw-semibold">Plant Asal</th>
                            <th class="border-0 fw-semibold text-end">Qty Kirim</th>
                            <th class="border-0 fw-semibold text-end">Qty Diterima</th>
                            <th class="border-0 fw-semibold">Status</th>
                            <th class="border-0 fw-semibold">Created By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($transfer as $item): ?>
                        <tr>
                            <td class="ps-4 fw-semibold text-muted"><?= $no++ ?></td>
                            <td>
                                <span class="badge bg-light text-dark fw-semibold px-3 py-2">
                                    #<?= $item['id'] ?>
                                </span>
                            </td>
                            <td class="fw-semibold">
                                <i class="bi bi-calendar-event me-1 text-primary"></i>
                                <?= date('d/m/Y', strtotime($item['created_at'])) ?>
                            </td>
                            <td>-</td>
                            <td>
                                <i class="bi bi-building me-1 text-info"></i>
                                <span class="fw-semibold">
                                    <?php
                                    $branchAsal = \App\Models\BranchModel::find($item['branch_asal']);
                                    $branchTujuan = \App\Models\BranchModel::find($item['branch_tujuan']);
                                    echo ($branchAsal ? $branchAsal['name'] : '-') . ' → ' . ($branchTujuan ? $branchTujuan['name'] : '-');
                                    ?>
                                </span>
                            </td>
                            <td>-</td>
                            <td class="text-end fw-bold text-primary">
                                <?php if(isset($detail_data[$item['id']])): ?>
                                    <?php
                                    $totalQty = 0;
                                    foreach($detail_data[$item['id']] as $detail) {
                                        $totalQty += $detail['jumlah'];
                                    }
                                    echo number_format($totalQty);
                                    ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="text-end">-</td>
                            <td>
                                <span class="badge px-3 py-2 fw-semibold bg-success">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Completed
                                </span>
                            </td>
                            <td>
                                <i class="bi bi-person me-1 text-muted"></i>
                                <span class="fw-semibold">
                                    <?php
                                    $user = \App\Models\UserModel::find($item['user_id']);
                                    echo $user ? $user['username'] : '-';
                                    ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
    
    <?= $this->endSection() ?>
    
    <?= $this->section('scripts') ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize DataTable with modern styling
        $('#dataTable').DataTable({
            "order": [[ 2, "desc" ]], // Sort by tanggal kirim descending
            "pageLength": 25,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            },
            "columnDefs": [
                { "targets": [6, 7], "className": "text-end" }
            ],
            "initComplete": function() {
                // Add Bootstrap 5 classes to DataTable elements
                $('.dataTables_wrapper .dataTables_length select').addClass('form-select form-select-sm');
                $('.dataTables_wrapper .dataTables_filter input').addClass('form-control form-control-sm');
                $('.dataTables_wrapper .dataTables_info').addClass('text-muted small');
                $('.dataTables_wrapper .dataTables_paginate .paginate_button').addClass('btn btn-outline-primary btn-sm');
                $('.dataTables_wrapper .dataTables_paginate .paginate_button.current').addClass('active');
            }
        });
    });
    </script>
    <?= $this->endSection() ?>