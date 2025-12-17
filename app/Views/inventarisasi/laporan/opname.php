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
                        <!-- Load branches from database -->
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="">Semua Status</option>
                        <option value="draft" <?= $filters['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="pending" <?= $filters['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="approved" <?= $filters['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="verified" <?= $filters['status'] == 'verified' ? 'selected' : '' ?>>Verified</option>
                        <option value="rejected" <?= $filters['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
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
                                Total Opname
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                <?= number_format(count($opname)) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clipboard-check fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Approved
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                <?= number_format(count(array_filter($opname, function($item) { 
                                    return $item['status'] == 'approved'; 
                                }))) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check-circle fs-1 text-gray-300"></i>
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
                                Pending
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                <?= number_format(count(array_filter($opname, function($item) { 
                                    return in_array($item['status'], ['draft', 'pending']); 
                                }))) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clock fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-danger border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">
                                Total Selisih Nilai
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                Rp <?= number_format(abs($total_selisih_nilai)) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-exclamation-triangle fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Stock Opname</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0" style="font-size: 0.85rem;">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Opname</th>
                            <th>Tanggal</th>
                            <th>Cabang</th>
                            <th>Mode</th>
                            <th>Status</th>
                            <th>Total Item</th>
                            <th>Item Selisih</th>
                            <th>Nilai Selisih</th>
                            <th>Created By</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($opname as $item): ?>
                        <?php $summary = $summary_data[$item['id']] ?? []; ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><strong><?= $item['nama_opname'] ?? 'SO-'.$item['id'] ?></strong></td>
                            <td class="text-center"><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                            <td><?= $item['branch_name'] ?? '-' ?></td>
                            <td class="text-center">-</td>
                            <td class="text-center">
                                <?php
                                $statusClass = [
                                    'draft' => 'secondary',
                                    'pending' => 'warning text-dark',
                                    'approved' => 'success',
                                    'verified' => 'success',
                                    'rejected' => 'danger',
                                    'cancelled' => 'dark'
                                ];
                                $statusLabel = [
                                    'draft' => 'Draft',
                                    'pending' => 'Pending',
                                    'approved' => 'Approved',
                                    'verified' => 'Verified',
                                    'rejected' => 'Rejected',
                                    'cancelled' => 'Cancelled'
                                ];
                                ?>
                                <span class="badge bg-<?= $statusClass[$item['status']] ?? 'secondary' ?>">
                                    <?= $statusLabel[$item['status']] ?? ucfirst($item['status']) ?>
                                </span>
                            </td>
                            <td class="text-center"><?= number_format($summary['total_items'] ?? 0) ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= ($summary['items_selisih'] ?? 0) > 0 ? 'warning text-dark' : 'success' ?>">
                                    <?= number_format($summary['items_selisih'] ?? 0) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <strong>Rp <?= number_format(abs($summary['net_nilai_selisih'] ?? 0)) ?></strong>
                            </td>
                            <td><?= $item['created_by_name'] ?? '-' ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-info" onclick="showDetail(<?= $item['id'] ?>)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>
                        
                        <!-- Detail Row -->
                        <tr id="detail-<?= $item['id'] ?>" style="display: none;" class="bg-light">
                            <td colspan="11">
                                <div class="p-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="fw-bold mb-3">Informasi Opname</h6>
                                            <table class="table table-sm table-bordered">
                                                <tr>
                                                    <td><strong>Nama Opname:</strong></td>
                                                    <td><?= esc($item['nama_opname'] ?? '-') ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Notes:</strong></td>
                                                    <td><?= nl2br(esc($item['notes'] ?? 'Tidak ada catatan')) ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Dibuat:</strong></td>
                                                    <td>
                                                        <?= date('d/m/Y H:i', strtotime($item['created_at'])) ?>
                                                        <br><small>oleh <?= $item['created_by_name'] ?? '-' ?></small>
                                                    </td>
                                                </tr>
                                                <?php if(!empty($item['verified_at'])): ?>
                                                <tr>
                                                    <td><strong>Diverifikasi:</strong></td>
                                                    <td>
                                                        <?= date('d/m/Y H:i', strtotime($item['verified_at'])) ?>
                                                        <br><small>oleh <?= $item['verified_by_name'] ?? '-' ?></small>
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="fw-bold mb-3">Ringkasan Selisih</h6>
                                            <table class="table table-sm table-bordered">
                                                <tr>
                                                    <td>Total Item:</td>
                                                    <td class="text-end"><strong><?= number_format($summary['total_items'] ?? 0) ?></strong></td>
                                                </tr>
                                                <tr>
                                                    <td>Stok Sistem:</td>
                                                    <td class="text-end"><?= number_format($summary['total_sistem'] ?? 0) ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Stok Fisik:</td>
                                                    <td class="text-end"><?= number_format($summary['total_fisik'] ?? 0) ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Total Selisih:</td>
                                                    <td class="text-end <?= ($summary['total_selisih'] ?? 0) < 0 ? 'text-danger' : (($summary['total_selisih'] ?? 0) > 0 ? 'text-success' : 'text-muted') ?>">
                                                        <?= ($summary['total_selisih'] ?? 0) >= 0 ? '+' : '' ?><?= number_format($summary['total_selisih'] ?? 0) ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Item Berselisih:</td>
                                                    <td class="text-end text-warning"><strong><?= number_format($summary['items_selisih'] ?? 0) ?></strong></td>
                                                </tr>
                                                <tr class="fw-bold">
                                                    <td>Nilai Selisih:</td>
                                                    <td class="text-end text-danger">
                                                        Rp <?= number_format(abs($summary['net_nilai_selisih'] ?? 0)) ?>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Summary by Status -->
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ringkasan Status Opname</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" style="font-size: 0.85rem;">
                            <thead class="table-dark">
                                <tr class="text-center">
                                    <th>Status</th>
                                    <th>Jumlah</th>
                                    <th>Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $statusClass = [
                                    'draft' => 'secondary',
                                    'pending' => 'warning',
                                    'approved' => 'success',
                                    'verified' => 'success',
                                    'rejected' => 'danger',
                                    'cancelled' => 'dark'
                                ];
                                $statusLabel = [
                                    'draft' => 'Draft',
                                    'pending' => 'Pending',
                                    'approved' => 'Approved',
                                    'verified' => 'Verified',
                                    'rejected' => 'Rejected',
                                    'cancelled' => 'Cancelled'
                                ];
                                $statusCount = [];
                                foreach($opname as $item) {
                                    $status = $item['status'];
                                    $statusCount[$status] = ($statusCount[$status] ?? 0) + 1;
                                }
                                $totalOpname = count($opname);
                                ?>
                                <?php foreach($statusCount as $status => $count): ?>
                                <tr>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $statusClass[$status] ?? 'secondary' ?>">
                                            <?= $statusLabel[$status] ?? ucfirst($status) ?>
                                        </span>
                                    </td>
                                    <td class="text-center"><strong><?= number_format($count) ?></strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 10px;">
                                                <div class="progress-bar bg-<?= $statusClass[$status] ?? 'secondary' ?>" 
                                                     style="width: <?= $totalOpname > 0 ? ($count/$totalOpname)*100 : 0 ?>%">
                                                </div>
                                            </div>
                                            <span class="text-muted" style="min-width: 50px;">
                                                <?= $totalOpname > 0 ? number_format(($count/$totalOpname)*100, 1) : 0 ?>%
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ringkasan Nilai Selisih</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" style="font-size: 0.85rem;">
                            <thead class="table-dark">
                                <tr class="text-center">
                                    <th>Kategori</th>
                                    <th>Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $totalStokSistem = 0;
                                $totalStokFisik = 0;
                                $totalSelisihQty = 0;
                                foreach($summary_data as $summary) {
                                    $totalStokSistem += $summary['total_sistem'] ?? 0;
                                    $totalStokFisik += $summary['total_fisik'] ?? 0;
                                    $totalSelisihQty += $summary['total_selisih'] ?? 0;
                                }
                                ?>
                                <tr>
                                    <td><i class="bi bi-box-seam"></i> Total Stok Sistem</td>
                                    <td class="text-end">
                                        <strong><?= number_format($totalStokSistem) ?></strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td><i class="bi bi-boxes"></i> Total Stok Fisik</td>
                                    <td class="text-end">
                                        <strong><?= number_format($totalStokFisik) ?></strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="<?= $totalSelisihQty < 0 ? 'text-danger' : ($totalSelisihQty > 0 ? 'text-success' : 'text-muted') ?>">
                                        <i class="bi bi-arrow-<?= $totalSelisihQty < 0 ? 'down' : 'up' ?>"></i> Total Selisih Qty
                                    </td>
                                    <td class="text-end <?= $totalSelisihQty < 0 ? 'text-danger' : ($totalSelisihQty > 0 ? 'text-success' : 'text-muted') ?>">
                                        <strong><?= ($totalSelisihQty >= 0 ? '+' : '') ?><?= number_format($totalSelisihQty) ?></strong>
                                    </td>
                                </tr>
                                <tr class="fw-bold">
                                    <td>Total Nilai Selisih</td>
                                    <td class="text-end text-danger">
                                        <strong>Rp <?= number_format(abs($total_selisih_nilai)) ?></strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        "order": [[ 2, "desc" ]], // Sort by tanggal descending
        "pageLength": 25,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        },
        "columnDefs": [
            { "targets": [6, 7], "className": "text-center" },
            { "targets": [8], "className": "text-right" },
            { "targets": [10], "orderable": false }
        ]
    });
});

function showDetail(id) {
    const detailRow = document.getElementById('detail-' + id);
    if (detailRow.style.display === 'none') {
        detailRow.style.display = 'table-row';
    } else {
        detailRow.style.display = 'none';
    }
}
</script>
<?= $this->endSection() ?>