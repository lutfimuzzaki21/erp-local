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
        <div class="card-header py-3 bg-light">
            <h6 class="m-0 fw-bold text-primary">
                <i class="bi bi-funnel"></i> Filter Laporan
            </h6>
        </div>
        <div class="card-body p-4">
            <form method="GET">
                <div class="row g-3">
                    <?php if(in_array(strtolower(session('role') ?? ''), ['admin', 'owner'])): ?>
                    <!-- Cabang -->
                    <div class="col-lg-3 col-md-6">
                        <label for="branch_id" class="form-label fw-semibold">
                            <i class="bi bi-building text-primary"></i> Cabang
                        </label>
                        <select class="form-select" id="branch_id" name="branch_id">
                            <option value="">Semua Cabang</option>
                            <?php foreach($branches as $branch): ?>
                            <option value="<?= $branch['id'] ?>" <?= ($filters['branch_id'] ?? '') == $branch['id'] ? 'selected' : '' ?>>
                                <?= $branch['name'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Kategori Checkboxes -->
                    <div class="col-lg-6 col-md-12">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-tags text-success"></i> Kategori
                        </label>
                        <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                            <div class="row g-2">
                                <?php foreach($kategori as $kat): ?>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               name="kategori_ids[]" value="<?= $kat['id'] ?>" 
                                               id="kat_<?= $kat['id'] ?>"
                                               <?= in_array($kat['id'], $filters['kategori_ids'] ?? []) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="kat_<?= $kat['id'] ?>">
                                            <?= $kat['nama'] ?>
                                        </label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <small class="form-text text-muted">Pilih satu atau lebih kategori</small>
                    </div>
                    
                    <!-- Jenis -->
                    <div class="col-lg-3 col-md-6">
                        <label for="jenis_id" class="form-label fw-semibold">
                            <i class="bi bi-grid text-info"></i> Jenis
                        </label>
                        <select class="form-select" id="jenis_id" name="jenis_id">
                            <option value="">Semua Jenis</option>
                            <?php foreach($jenis as $j): ?>
                            <option value="<?= $j['id'] ?>" <?= ($filters['jenis_id'] ?? '') == $j['id'] ? 'selected' : '' ?>>
                                <?= $j['nama'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Supplier -->
                    <div class="col-lg-3 col-md-6">
                        <label for="supplier_id" class="form-label fw-semibold">
                            <i class="bi bi-truck text-warning"></i> Supplier
                        </label>
                        <select class="form-select" id="supplier_id" name="supplier_id">
                            <option value="">Semua Supplier</option>
                            <?php foreach($suppliers as $sup): ?>
                            <option value="<?= $sup['id'] ?>" <?= ($filters['supplier_id'] ?? '') == $sup['id'] ? 'selected' : '' ?>>
                                <?= $sup['nama'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Checkbox Stok > 0 -->
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-semibold text-white">.</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="stok_only" 
                                   name="stok_only" value="1" <?= ($filters['stok_only'] ?? '') == '1' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="stok_only">
                                <i class="bi bi-box-seam"></i> Hanya Barang Berstock
                            </label>
                        </div>
                        <div class="form-text">Hanya tampilkan stok > 0</div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="row mt-4">
                    <div class="col-12">
                        <hr class="my-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Terapkan Filter
                            </button>
                            <a href="<?= current_url() ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </a>
                            <div class="ms-auto">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle"></i> 
                                    Menampilkan <?= number_format($total_records ?? count($barang)) ?> data
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 shadow h-100">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                Total Item
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                <?= number_format(count($all_barang ?? $barang)) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-boxes fs-1 text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 shadow h-100">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                Stok Minimal
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                <?= number_format(count(array_filter($all_barang ?? $barang, function($item) { return $item['stok'] <= 10; }))) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-exclamation-triangle fs-1 text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 shadow h-100">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Total Stok > 0
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                <?= number_format(array_sum(array_column($all_barang ?? $barang, 'stok'))) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-box-seam fs-1 text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-4 shadow h-100">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                Nilai Stok (Harga Jual)
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                Rp <?= number_format(array_sum(array_map(function($item) {
                                    return $item['stok'] > 0 ? ($item['stok'] * ($item['harga_jual'] ?? 0)) : 0;
                                }, $all_barang ?? $barang))) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cash-stack fs-1 text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">Data Stok Barang</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" style="font-size: 0.85rem;">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th>No</th>
                            <th>SKU</th>
                            <?php if(in_array(strtolower(session('role') ?? ''), ['admin', 'owner'])): ?>
                            <th>Cabang</th>
                            <?php endif; ?>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Jenis</th>
                            <th>Supplier</th>
                            <th>Warna</th>
                            <th>Ukuran</th>
                            <th>Stok</th>
                            <?php if (canViewHargaBeli()): ?>
                            <th>Harga Beli</th>
                            <?php endif; ?>
                            <th>Harga Jual</th>
                            <th>Nilai Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = (($current_page ?? 1) - 1) * ($per_page ?? 50) + 1;
                        foreach($barang as $item): 
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= $item['sku'] ?></td>
                            <?php if(in_array(strtolower(session('role') ?? ''), ['admin', 'owner'])): ?>
                            <td><?= $item['branch_name'] ?? '-' ?></td>
                            <?php endif; ?>
                            <td>
                                <strong><?= $item['nama'] ?></strong>
                                <?php if(!empty($item['master_nama'])): ?>
                                    <br><small class="text-muted">Master: <?= $item['master_nama'] ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if(!empty($item['kategori_names'])): ?>
                                    <small><?= $item['kategori_names'] ?></small>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?= $item['jenis_nama'] ?? '-' ?></td>
                            <td><?= $item['supplier_nama'] ?? '-' ?></td>
                            <td><?= $item['warna_nama'] ?? '-' ?></td>
                            <td><?= $item['ukuran_nama'] ?? '-' ?></td>
                            <td class="text-end">
                                <span class="badge bg-<?= $item['stok'] <= 10 ? 'danger' : ($item['stok'] <= 50 ? 'warning' : 'success') ?>">
                                    <?= number_format($item['stok']) ?>
                                </span>
                            </td>
                            <?php if (canViewHargaBeli()): ?>
                            <td class="text-end">Rp <?= number_format($item['harga_beli']) ?></td>
                            <?php endif; ?>
                            <td class="text-end">Rp <?= number_format($item['harga_jual']) ?></td>
                            <td class="text-end">
                                <strong>Rp <?= number_format($item['stok'] * $item['harga_jual']) ?></strong>
                            </td>
                            <td class="text-center">
                                <?php if($item['stok'] <= 0): ?>
                                    <span class="badge bg-danger">Habis</span>
                                <?php elseif($item['stok'] <= 5): ?>
                                    <span class="badge bg-warning text-dark">Stok Minimal</span>
                                <?php elseif($item['stok'] <= 10): ?>
                                    <span class="badge bg-info">Stok Sedang</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Stok Aman</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="card-footer">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <small class="text-muted me-3">
                                Menampilkan <?= number_format((($current_page ?? 1) - 1) * ($per_page ?? 50) + 1) ?> - 
                                <?= number_format(min(($current_page ?? 1) * ($per_page ?? 50), $total_records ?? count($barang))) ?> 
                                dari <?= number_format($total_records ?? count($barang)) ?> data
                            </small>
                            <div class="btn-group btn-group-sm">
                                <a href="?<?= http_build_query(array_merge($filters, ['per_page' => 25, 'page' => 1])) ?>" 
                                   class="btn btn-outline-secondary <?= ($per_page ?? 50) == 25 ? 'active' : '' ?>">25</a>
                                <a href="?<?= http_build_query(array_merge($filters, ['per_page' => 50, 'page' => 1])) ?>" 
                                   class="btn btn-outline-secondary <?= ($per_page ?? 50) == 50 ? 'active' : '' ?>">50</a>
                                <a href="?<?= http_build_query(array_merge($filters, ['per_page' => 100, 'page' => 1])) ?>" 
                                   class="btn btn-outline-secondary <?= ($per_page ?? 50) == 100 ? 'active' : '' ?>">100</a>
                                <a href="?<?= http_build_query(array_merge($filters, ['per_page' => 200, 'page' => 1])) ?>" 
                                   class="btn btn-outline-secondary <?= ($per_page ?? 50) == 200 ? 'active' : '' ?>">200</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <?php if (isset($pager)): ?>
                        <nav aria-label="Pagination">
                            <ul class="pagination pagination-sm justify-content-end mb-0">
                                <?php 
                                $currentPage = $current_page ?? 1;
                                $totalPages = ceil(($total_records ?? count($barang)) / ($per_page ?? 50));
                                $maxLinks = 5;
                                $startPage = max(1, $currentPage - floor($maxLinks / 2));
                                $endPage = min($totalPages, $startPage + $maxLinks - 1);
                                
                                if ($endPage - $startPage + 1 < $maxLinks) {
                                    $startPage = max(1, $endPage - $maxLinks + 1);
                                }
                                ?>
                                
                                <!-- First & Previous -->
                                <li class="page-item <?= $currentPage == 1 ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => 1, 'per_page' => $per_page ?? 50])) ?>">
                                        <i class="bi bi-chevron-double-left"></i>
                                    </a>
                                </li>
                                <li class="page-item <?= $currentPage == 1 ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => max(1, $currentPage - 1), 'per_page' => $per_page ?? 50])) ?>">
                                        <i class="bi bi-chevron-left"></i>
                                    </a>
                                </li>
                                
                                <!-- Page Numbers -->
                                <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                                <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => $i, 'per_page' => $per_page ?? 50])) ?>">
                                        <?= $i ?>
                                    </a>
                                </li>
                                <?php endfor; ?>
                                
                                <!-- Next & Last -->
                                <li class="page-item <?= $currentPage == $totalPages ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => min($totalPages, $currentPage + 1), 'per_page' => $per_page ?? 50])) ?>">
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                </li>
                                <li class="page-item <?= $currentPage == $totalPages ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => $totalPages, 'per_page' => $per_page ?? 50])) ?>">
                                        <i class="bi bi-chevron-double-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Simple filter untuk dropdown jenis dan supplier dengan search
    $('#jenis_id, #supplier_id').select2({
        theme: 'bootstrap-5',
        placeholder: function() {
            return $(this).attr('placeholder') || 'Pilih...';
        },
        allowClear: true,
        width: '100%'
    });
    
    // DataTable initialization (jika ada)
    if ($.fn.DataTable) {
        $('#stokTable').DataTable({
            pageLength: 25,
            order: [[0, 'asc']],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
            }
        });
    }
});
</script>

<style>
/* Clean styling untuk filter */
.form-check-label {
    font-size: 0.9rem;
}

.form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.border {
    border: 1px solid #dee2e6 !important;
}

.form-text {
    font-size: 0.8rem;
    color: #6c757d;
}

.form-label i {
    width: 18px;
}

/* Print styles */
@media print {
    /* Hide navbar, sidebar, and filter card when printing */
    .navbar,
    .sidebar,
    .btn-group,
    .card:has(.bg-light),
    .pagination,
    .breadcrumb {
        display: none !important;
    }
    
    /* Show full table */
    .container-fluid {
        max-width: 100%;
        padding: 0;
    }
    
    .card {
        border: none;
        box-shadow: none;
    }
    
    table {
        font-size: 10px;
    }
    
    th, td {
        padding: 4px !important;
    }
    
    /* Force table to fit page */
    .table-responsive {
        overflow: visible !important;
    }
    
    /* Page break settings */
    tr {
        page-break-inside: avoid;
    }
}
</style>
<?= $this->endSection() ?>