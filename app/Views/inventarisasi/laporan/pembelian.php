<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <?php foreach($breadcrumb as $item): ?>
                        <?php if(empty($item['url'])): ?>
                            <li class="breadcrumb-item active"><?= $item['title'] ?></li>
                        <?php else: ?>
                            <li class="breadcrumb-item"><a href="<?= $item['url'] ?>"><?= $item['title'] ?></a></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            </nav>
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-download"></i> Export
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="?<?= http_build_query(array_merge($filters, ['format' => 'excel'])) ?>">
                    <i class="bi bi-file-earmark-excel text-success"></i> Excel
                </a>
                <a class="dropdown-item" href="?<?= http_build_query(array_merge($filters, ['format' => 'pdf'])) ?>">
                    <i class="bi bi-file-earmark-pdf text-danger"></i> PDF
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="javascript:window.print()">
                    <i class="bi bi-printer"></i> Print
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Laporan</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-3 mb-3">
                    <label for="tanggal_awal">Tanggal Awal</label>
                    <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" 
                           value="<?= $filters['tanggal_awal'] ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="tanggal_akhir">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" 
                           value="<?= $filters['tanggal_akhir'] ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="branch_id">Cabang</label>
                    <select class="form-control" id="branch_id" name="branch_id">
                        <option value="">Semua Cabang</option>
                        <?php foreach($branches as $branch): ?>
                            <option value="<?= $branch['id'] ?>" <?= ($filters['branch_id'] == $branch['id']) ? 'selected' : '' ?>>
                                <?= esc($branch['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="supplier_id">Supplier</label>
                    <select class="form-control" id="supplier_id" name="supplier_id">
                        <option value="">Semua Supplier</option>
                        <?php foreach($suppliers as $supplier): ?>
                            <option value="<?= $supplier['id'] ?>" <?= ($filters['supplier_id'] == $supplier['id']) ? 'selected' : '' ?>>
                                <?= esc($supplier['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="status">Status Verifikasi</label>
                    <select class="form-control" id="status" name="status">
                        <option value="">Semua Status</option>
                        <option value="pending" <?= $filters['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="verified" <?= $filters['status'] == 'verified' ? 'selected' : '' ?>>Verified</option>
                        <option value="rejected" <?= $filters['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                </div>
                <div class="col-md-9 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="<?= current_url() ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                Total Transaksi
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                <?= number_format($total_transaksi) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cart fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if (canViewHargaBeli()): ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Total Harga Beli
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                Rp <?= number_format($total_harga_beli ?? 0) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cash-stack fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                Total Harga Jual
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                Rp <?= number_format($total_harga_jual ?? 0) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-tags fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                Pending Verifikasi
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                <?= number_format($pending_verifikasi) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clock fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                Rata-rata Nilai
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                Rp <?= $total_transaksi > 0 ? number_format($total_nominal / $total_transaksi) : '0' ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-bar-chart fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Pembelian</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm mb-0" id="dataTable" width="100%" cellspacing="0" style="font-size: 0.85rem;">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th style="width: 40px;">No</th>
                            <th style="width: 120px;">No. Faktur</th>
                            <th style="width: 90px;">Tanggal</th>
                            <th style="width: 100px;">Cabang</th>
                            <th style="width: 120px;">Supplier</th>
                            <th style="width: 100px;">SKU</th>
                            <th style="width: 100px;">SKU Supplier</th>
                            <th style="width: 200px;">Nama Barang</th>
                            <th style="width: 60px;">Qty</th>
                            <?php if (canViewHargaBeli()): ?>
                            <th style="width: 100px;">Harga Beli</th>
                            <?php endif; ?>
                            <th style="width: 100px;">Harga Jual</th>
                            <?php if (canViewHargaBeli()): ?>
                            <th style="width: 110px;">Subtotal Beli</th>
                            <?php endif; ?>
                            <th style="width: 110px;">Subtotal Jual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        foreach($pembelian as $item): 
                            $details = $detail_data[$item['id']] ?? [];
                            if (empty($details)):
                        ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><strong><?= $item['no_faktur'] ?? $item['id'] ?></strong></td>
                                <td class="text-center"><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                                <td><?= $item['branch_name'] ?? '-' ?></td>
                                <td colspan="8" class="text-center text-muted">Tidak ada detail</td>
                            </tr>
                        <?php 
                            else:
                                $firstRow = true;
                                foreach($details as $idx => $detail):
                                    $subtotalBeli = $detail['harga_beli'] * $detail['qty'];
                                    $subtotalJual = ($detail['harga_jual'] ?? 0) * $detail['qty'];
                        ?>
                            <tr>
                                <?php if($firstRow): ?>
                                <td rowspan="<?= count($details) ?>" class="text-center align-middle"><?= $no++ ?></td>
                                <td rowspan="<?= count($details) ?>" class="align-middle">
                                    <strong><?= $item['no_faktur'] ?? $item['id'] ?></strong>
                                    <br>
                                    <small>
                                        <?php
                                        $statusClass = 'secondary';
                                        $statusText = 'Unknown';
                                        switch($item['status_verifikasi']) {
                                            case 'pending':
                                                $statusClass = 'warning text-dark';
                                                $statusText = 'Pending';
                                                break;
                                            case 'verified':
                                            case 'disetujui':
                                                $statusClass = 'success';
                                                $statusText = 'Verified';
                                                break;
                                            case 'rejected':
                                            case 'ditolak':
                                                $statusClass = 'danger';
                                                $statusText = 'Rejected';
                                                break;
                                        }
                                        ?>
                                        <span class="badge bg-<?= $statusClass ?>"><?= $statusText ?></span>
                                    </small>
                                </td>
                                <td rowspan="<?= count($details) ?>" class="text-center align-middle"><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                                <td rowspan="<?= count($details) ?>" class="align-middle"><?= $item['branch_name'] ?? '-' ?></td>
                                <?php $firstRow = false; endif; ?>
                                
                                <td><?= esc($detail['supplier_nama'] ?? '-') ?></td>
                                <td class="text-center"><small><?= esc($detail['sku'] ?? '-') ?></small></td>
                                <td class="text-center"><small><?= esc($detail['sku_supplier'] ?? '-') ?></small></td>
                                <td><?= esc($detail['nama_barang'] ?? '-') ?></td>
                                <td class="text-center"><strong><?= number_format($detail['qty']) ?></strong></td>
                                <?php if (canViewHargaBeli()): ?>
                                <td class="text-end">Rp <?= number_format($detail['harga_beli']) ?></td>
                                <?php endif; ?>
                                <td class="text-end">Rp <?= number_format($detail['harga_jual'] ?? 0) ?></td>
                                <?php if (canViewHargaBeli()): ?>
                                <td class="text-end"><strong>Rp <?= number_format($subtotalBeli) ?></strong></td>
                                <?php endif; ?>
                                <td class="text-end"><strong>Rp <?= number_format($subtotalJual) ?></strong></td>
                            </tr>
                        <?php 
                                endforeach;
                            endif;
                        endforeach; 
                        ?>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">
                            Menampilkan <?= count($pembelian) ?> dari <?= $total_transaksi ?> transaksi
                        </small>
                    </div>
                    <nav aria-label="Page navigation">
                        <?= $pager->links('pembelian', 'default_full') ?>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        /* Pagination styling */
        .card-footer {
            background-color: #f8f9fa;
            border-top: 2px solid #dee2e6;
        }
        .pagination .page-link {
            color: #0d6efd;
            border: 1px solid #dee2e6;
            padding: 0.375rem 0.75rem;
            margin: 0 2px;
            border-radius: 0.25rem;
        }
        .pagination .page-link:hover {
            background-color: #e7f1ff;
            border-color: #0d6efd;
        }
        .pagination .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: white;
            font-weight: bold;
        }
        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #fff;
            border-color: #dee2e6;
        }
    </style>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
<?= $this->endSection() ?>