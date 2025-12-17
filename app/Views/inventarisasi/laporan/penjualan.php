<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800"><i class="fas fa-chart-line text-primary me-2"></i><?= $title ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <?php foreach($breadcrumb as $item): ?>
                        <?php if(empty($item['url'])): ?>
                            <li class="breadcrumb-item active text-primary font-weight-bold"><?= $item['title'] ?></li>
                        <?php else: ?>
                            <li class="breadcrumb-item"><a href="<?= $item['url'] ?>" class="text-decoration-none"><?= $item['title'] ?></a></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            </nav>
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-success dropdown-toggle shadow-sm" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-download me-1"></i> Export
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow">
                <li><a class="dropdown-item py-2" href="?<?= http_build_query(array_merge($filters, ['format' => 'excel'])) ?>">
                    <i class="fas fa-file-excel text-success me-2"></i> Excel
                </a></li>
                <li><a class="dropdown-item py-2" href="?<?= http_build_query(array_merge($filters, ['format' => 'pdf'])) ?>">
                    <i class="fas fa-file-pdf text-danger me-2"></i> PDF
                </a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item py-2" href="javascript:window.print()">
                    <i class="fas fa-print me-2"></i> Print
                </a></li>
            </ul>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card shadow mb-4 border-0">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-filter me-2"></i>Filter Laporan
            </h6>
        </div>
        <div class="card-body bg-light">
            <form method="GET" class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <label for="tanggal_awal" class="form-label fw-semibold">Tanggal Awal</label>
                    <input type="date" class="form-control form-control-sm" id="tanggal_awal" name="tanggal_awal"
                           value="<?= $filters['tanggal_awal'] ?>">
                </div>
                <div class="col-md-6 col-lg-3">
                    <label for="tanggal_akhir" class="form-label fw-semibold">Tanggal Akhir</label>
                    <input type="date" class="form-control form-control-sm" id="tanggal_akhir" name="tanggal_akhir"
                           value="<?= $filters['tanggal_akhir'] ?>">
                </div>
                <div class="col-md-6 col-lg-3">
                    <label for="branch_id" class="form-label fw-semibold">Cabang</label>
                    <select class="form-select form-select-sm" id="branch_id" name="branch_id">
                        <option value="">Semua Cabang</option>
                        <?php foreach($branches as $branch): ?>
                            <option value="<?= $branch['id'] ?>" <?= ($filters['branch_id'] == $branch['id']) ? 'selected' : '' ?>>
                                <?= esc($branch['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 col-lg-3">
                    <label for="sumber" class="form-label fw-semibold">Sumber Penjualan</label>
                    <select class="form-select form-select-sm" id="sumber" name="sumber">
                        <option value="">Semua Sumber</option>
                        <option value="Manual" <?= $filters['sumber'] == 'Manual' ? 'selected' : '' ?>>Manual</option>
                        <option value="WooCommerce" <?= $filters['sumber'] == 'WooCommerce' ? 'selected' : '' ?>>WooCommerce</option>
                        <option value="TikTok" <?= $filters['sumber'] == 'TikTok' ? 'selected' : '' ?>>TikTok</option>
                        <option value="Shopee" <?= $filters['sumber'] == 'Shopee' ? 'selected' : '' ?>>Shopee</option>
                        <option value="Lazada" <?= $filters['sumber'] == 'Lazada' ? 'selected' : '' ?>>Lazada</option>
                    </select>
                </div>
                <div class="col-md-6 col-lg-3">
                    <label for="search" class="form-label fw-semibold">Pencarian</label>
                    <input type="text" class="form-control form-control-sm" id="search" name="search"
                           value="<?= esc($filters['search'] ?? '') ?>" placeholder="Cari order ID, cabang, sumber...">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary btn-sm me-2">
                        <i class="fas fa-search me-1"></i> Filter
                    </button>
                    <a href="<?= current_url() ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-undo me-1"></i> Reset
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
                            <i class="bi bi-bag fs-1 text-gray-300"></i>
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
                                Penjualan Bersih
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                Rp <?= number_format($net_nominal) ?>
                            </div>
                            <div class="text-xs text-muted">
                                (Bruto: Rp <?= number_format($total_nominal) ?>)
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cash-stack fs-1 text-gray-300"></i>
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
                                Item Terjual Bersih
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                <?= number_format($net_qty) ?>
                            </div>
                            <div class="text-xs text-muted">
                                (Bruto: <?= number_format($total_qty) ?>)
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-boxes fs-1 text-gray-300"></i>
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
                                Total Diskon
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                Rp <?= number_format($total_diskon ?? 0) ?>
                            </div>
                            <div class="text-xs text-muted">
                                Diskon yang diberikan
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-percent fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-secondary border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-secondary text-uppercase mb-1">
                                Rata-rata Transaksi
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                Rp <?= $total_transaksi > 0 ? number_format($net_nominal / $total_transaksi) : '0' ?>
                            </div>
                            <div class="text-xs text-muted">
                                (Penjualan Bersih / Transaksi)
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
    <div class="card shadow mb-4 border-0">
        <div class="card-header bg-white py-3 border-bottom-0">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-table me-2"></i>Data Penjualan
                </h6>
                <div class="d-flex align-items-center">
                    <label for="globalSearch" class="form-label mb-0 me-2 fw-semibold text-muted">Cari:</label>
                    <input type="text" id="globalSearch" class="form-control form-control-sm me-2" placeholder="Cari di semua data..." style="width: 200px;" value="<?= esc($filters['search'] ?? '') ?>">
                    <button class="btn btn-outline-secondary btn-sm" id="clearGlobalSearch">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0" style="font-size: 0.85rem;">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th>#</th>
                            <th>Order ID</th>
                            <th>Tanggal</th>
                            <th>Cabang</th>
                            <th>Sumber</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Verified By</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($penjualan as $item): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><span class="badge bg-light text-dark"><?= $item['order_id'] ?? '-' ?></span></td>
                            <td class="text-center">
                                <div><?= date('d/m/Y', strtotime($item['tanggal'])) ?></div>
                                <small class="text-muted"><?= date('H:i', strtotime($item['tanggal'])) ?></small>
                            </td>
                            <td><?= $item['branch_name'] ?? '-' ?></td>
                            <td class="text-center">
                                <span class="badge <?php
                                    switch($item['sumber']) {
                                        case 'WooCommerce': echo 'bg-primary'; break;
                                        case 'Manual': echo 'bg-secondary'; break;
                                        case 'TikTok': echo 'bg-info'; break;
                                        case 'Shopee': echo 'bg-warning text-dark'; break;
                                        case 'Lazada': echo 'bg-danger'; break;
                                        default: echo 'bg-light text-dark';
                                    }
                                    ?>">
                                    <?= esc($item['sumber']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <strong>Rp <?= number_format($item['total']) ?></strong>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= $item['verifikasi'] ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= $item['verifikasi'] ? 'Verified' : 'Pending' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <small><?= esc($item['verified_by_name'] ?? $item['verified_by'] ?? '-') ?></small>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary" onclick="showDetail(<?= $item['id'] ?>)" data-bs-toggle="tooltip" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="d-flex align-items-center">
            <select id="perPageSelect" class="form-select form-select-sm" style="width: auto;">
                <option value="25" <?= ($pager->getPerPage('penjualan') ?? 25) == 25 ? 'selected' : '' ?>>25</option>
                <option value="50" <?= ($pager->getPerPage('penjualan') ?? 25) == 50 ? 'selected' : '' ?>>50</option>
                <option value="100" <?= ($pager->getPerPage('penjualan') ?? 25) == 100 ? 'selected' : '' ?>>100</option>
            </select>
            <span class="ms-2 text-muted">entries</span>
        </div>
        <div>
            <?= $pager->links('penjualan', 'custom') ?>
        </div>
    </div>

    <!-- Return Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start border-danger border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">
                                Total Retur
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                Rp <?= number_format($total_return_nominal) ?>
                            </div>
                            <div class="text-xs text-muted">
                                (<?= number_format($total_return_transaksi) ?> transaksi)
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-arrow-counterclockwise fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start border-secondary border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-secondary text-uppercase mb-1">
                                Item Diretur
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                <?= number_format($total_return_qty) ?>
                            </div>
                            <div class="text-xs text-muted">
                                Item yang dikembalikan
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-x-circle fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start border-dark border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-dark text-uppercase mb-1">
                                Persentase Retur
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                <?= $total_nominal > 0 ? number_format(($total_return_nominal / $total_nominal) * 100, 1) : '0' ?>%
                            </div>
                            <div class="text-xs text-muted">
                                (Retur / Penjualan Bruto)
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-percent fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Retur -->
    <div class="card shadow mb-4 border-0">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-undo me-2"></i>Data Retur
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTableRetur" width="100%" cellspacing="0" style="font-size: 0.85rem;">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th>No</th>
                            <th>No Retur</th>
                            <th>Tanggal</th>
                            <th>Cabang</th>
                            <th>Customer</th>
                            <th>Alasan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($all_returns as $item): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><strong><?= $item['no_retur'] ?? '-' ?></strong></td>
                            <td class="text-center">
                                <div><?= date('d/m/Y', strtotime($item['tanggal'])) ?></div>
                                <small class="text-muted"><?= date('H:i', strtotime($item['tanggal'])) ?></small>
                            </td>
                            <td><?= $item['branch_name'] ?? '-' ?></td>
                            <td><?= esc($item['customer_name']) ?></td>
                            <td>
                                <div><?= esc($item['alasan_retur']) ?></div>
                                <?php if($item['alasan_lainnya']): ?>
                                    <small class="text-muted"><?= esc($item['alasan_lainnya']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <strong>Rp <?= number_format($item['total']) ?></strong>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-<?= $item['status_verifikasi'] == 'disetujui' ? 'success' : ($item['status_verifikasi'] == 'ditolak' ? 'danger' : 'warning text-dark') ?>">
                                    <?= ucfirst($item['status_verifikasi']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-danger" onclick="showDetailRetur(<?= $item['id'] ?>)" data-bs-toggle="tooltip" title="Lihat Detail Retur">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

     <!-- Best Selling Products -->
     <div class="card shadow mb-4 border-0">
         <div class="card-header bg-white py-3 border-bottom-0">
             <h6 class="m-0 font-weight-bold text-primary">
                 <i class="fas fa-trophy me-2"></i>Produk Terlaris
             </h6>
         </div>
         <div class="card-body">
             <div class="table-responsive">
                 <table class="table table-bordered table-hover" style="font-size: 0.85rem;">
                     <thead class="table-dark">
                         <tr class="text-center">
                             <th style="width: 80px;">Ranking</th>
                             <th>SKU</th>
                             <th>Nama Barang</th>
                             <th>Terjual</th>
                             <th>Total Penjualan</th>
                         </tr>
                     </thead>
                     <tbody>
                         <?php
                         $productSales = [];
                         foreach($detail_data as $penjualanId => $details) {
                             foreach($details as $detail) {
                                 $sku = $detail['sku'];
                                 if(!isset($productSales[$sku])) {
                                     $productSales[$sku] = [
                                         'nama' => $detail['nama_barang'],
                                         'qty' => 0,
                                         'total' => 0
                                     ];
                                 }
                                 $productSales[$sku]['qty'] += $detail['qty'];
                                 $productSales[$sku]['total'] += $detail['subtotal'];
                             }
                         }
                         // Sort by quantity
                         uasort($productSales, function($a, $b) {
                             return $b['qty'] - $a['qty'];
                         });
                         $ranking = 1;
                         ?>
                         <?php foreach(array_slice($productSales, 0, 10, true) as $sku => $data): ?>
                         <tr>
                             <td class="text-center">
                                 <?php if($ranking <= 3): ?>
                                     <span class="badge <?php
                                         switch($ranking) {
                                             case 1: echo 'bg-warning text-dark'; break;
                                             case 2: echo 'bg-secondary'; break;
                                             case 3: echo 'bg-info'; break;
                                         }
                                         ?>">
                                         #<?= $ranking ?>
                                     </span>
                                 <?php else: ?>
                                     <span class="badge bg-light text-dark">#<?= $ranking ?></span>
                                 <?php endif; ?>
                             </td>
                             <td class="text-center">
                                 <code><?= $sku ?></code>
                             </td>
                             <td><strong><?= $data['nama'] ?></strong></td>
                             <td class="text-center">
                                 <span class="badge bg-info">
                                     <?= number_format($data['qty']) ?>
                                 </span>
                             </td>
                             <td class="text-end">
                                 <strong>Rp <?= number_format($data['total']) ?></strong>
                             </td>
                         </tr>
                         <?php $ranking++; endforeach; ?>
                     </tbody>
                 </table>
             </div>
         </div>
     </div>

    <!-- Sales by Source -->
    <div class="card shadow mb-4 border-0">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-chart-pie me-2"></i>Penjualan Berdasarkan Sumber
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" style="font-size: 0.85rem;">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th>Sumber Penjualan</th>
                            <th>Transaksi</th>
                            <th>Total Penjualan</th>
                            <th style="width: 200px;">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($source_summary as $source => $data): ?>
                        <tr>
                            <td>
                                <strong><?= ucfirst($source) ?></strong>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark">
                                    <?= number_format($data['count']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <strong>Rp <?= number_format($data['total']) ?></strong>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 me-2" style="height: 10px;">
                                        <div class="progress-bar bg-<?php
                                            switch($source) {
                                                case 'WooCommerce': echo 'primary'; break;
                                                case 'Manual': echo 'secondary'; break;
                                                case 'TikTok': echo 'info'; break;
                                                case 'Shopee': echo 'warning'; break;
                                                case 'Lazada': echo 'danger'; break;
                                                default: echo 'muted';
                                            }
                                        ?>" role="progressbar"
                                             style="width: <?= $total_nominal > 0 ? ($data['total']/$total_nominal)*100 : 0 ?>%">
                                        </div>
                                    </div>
                                    <span class="text-muted" style="min-width: 50px;">
                                        <?= $total_nominal > 0 ? number_format(($data['total']/$total_nominal)*100, 1) : 0 ?>%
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

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Pass PHP data to JavaScript
const detailData = <?= json_encode($detail_data ?? []) ?>;
const returnDetailData = <?= json_encode($return_detail_data ?? []) ?>;

$(document).ready(function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize DataTable for sales table - only if it exists
    if ($('#dataTable').length > 0) {
        var salesTable = $('#dataTable').DataTable({
            "order": [[ 2, "desc" ]], // Sort by tanggal descending
            "pageLength": 25,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            },
            "columnDefs": [
                { "targets": [5], "className": "text-right" },
                { "targets": [8], "orderable": false }
            ],
            "paging": false, // Disable DataTables pagination since we use server-side pagination
            "info": false,    // Disable DataTables info
            "searching": true  // Enable DataTables search but hide the built-in search box
        });
    }

    // Initialize DataTable for returns table - only if it exists
    if ($('#dataTableRetur').length > 0) {
        var returnsTable = $('#dataTableRetur').DataTable({
            "order": [[ 2, "desc" ]], // Sort by tanggal descending
            "pageLength": 25,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            },
            "columnDefs": [
                { "targets": [6], "className": "text-right" },
                { "targets": [8], "orderable": false }
            ],
            "paging": false, // Disable DataTables pagination since we use server-side pagination
            "info": false,    // Disable DataTables info
            "searching": true  // Enable DataTables search but hide the built-in search box
        });
    }

    // Global search functionality - searches server-side
    var searchTimeout;
    $('#globalSearch').on('keyup', function() {
        clearTimeout(searchTimeout);
        var searchTerm = $(this).val();

        searchTimeout = setTimeout(function() {
            var currentUrl = new URL(window.location);
            if (searchTerm) {
                currentUrl.searchParams.set('search', searchTerm);
            } else {
                currentUrl.searchParams.delete('search');
            }
            currentUrl.searchParams.delete('page_penjualan'); // Reset to first page when searching
            window.location.href = currentUrl.toString();
        }, 500); // Debounce search by 500ms
    });

    $('#clearGlobalSearch').on('click', function() {
        $('#globalSearch').val('');
        var currentUrl = new URL(window.location);
        currentUrl.searchParams.delete('search');
        currentUrl.searchParams.delete('page_penjualan');
        window.location.href = currentUrl.toString();
    });

});

function showDetail(id) {
    // Create or show modal with detail data
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.id = 'detailModal-' + id;
    modal.setAttribute('tabindex', '-1');

    let modalBody = '<p class="text-muted">Tidak ada detail item</p>';

    if (detailData[id] && detailData[id].length > 0) {
        modalBody = `
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Nama Barang</th>
                            <th>Harga Jual</th>
                            <th>Qty</th>
                            <th>Diskon</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        let totalSubtotal = 0;
        detailData[id].forEach(function(detail) {
            const subtotal = parseFloat(detail.subtotal) || 0;
            totalSubtotal += subtotal;
            modalBody += `
                <tr>
                    <td>${detail.sku}</td>
                    <td>${detail.nama_barang}</td>
                    <td class="text-right">Rp ${new Intl.NumberFormat('id-ID').format(detail.harga_jual)}</td>
                    <td class="text-center">${new Intl.NumberFormat('id-ID').format(detail.qty)}</td>
                    <td class="text-right">${detail.diskon > 0 ? 'Rp ' + new Intl.NumberFormat('id-ID').format(detail.diskon) : '-'}</td>
                    <td class="text-right">Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}</td>
                </tr>
            `;
        });

        modalBody += `
                    </tbody>
                    <tfoot>
                        <tr class="table-warning">
                            <th colspan="5" class="text-right">Total Keseluruhan:</th>
                            <th class="text-right"><strong>Rp ${new Intl.NumberFormat('id-ID').format(parseFloat(totalSubtotal) || 0)}</strong></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        `;
    }

    // Build modal content
    const detailContent = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Penjualan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ${modalBody}
                </div>
            </div>
        </div>
    `;

    modal.innerHTML = detailContent;
    document.body.appendChild(modal);

    // Show modal
    const modalInstance = new bootstrap.Modal(modal);
    modalInstance.show();

    // Remove modal from DOM when hidden
    modal.addEventListener('hidden.bs.modal', function () {
        modal.remove();
    });
}

function showDetailRetur(id) {
    // Create or show modal with return detail data
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.id = 'detailReturModal-' + id;
    modal.setAttribute('tabindex', '-1');

    let modalBody = '<p class="text-muted">Tidak ada detail item</p>';

    if (returnDetailData[id] && returnDetailData[id].length > 0) {
        modalBody = `
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Nama Barang</th>
                            <th>Qty Return</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        returnDetailData[id].forEach(function(detail) {
            modalBody += `
                <tr>
                    <td>${detail.sku || '-'}</td>
                    <td>${detail.barang_nama || detail.nama_barang || '-'}</td>
                    <td class="text-center">${new Intl.NumberFormat('id-ID').format(detail.qty_return)}</td>
                    <td class="text-right">Rp ${new Intl.NumberFormat('id-ID').format(detail.harga_satuan)}</td>
                    <td class="text-right">Rp ${new Intl.NumberFormat('id-ID').format(detail.subtotal)}</td>
                    <td>${detail.keterangan}</td>
                </tr>
            `;
        });

        modalBody += `
                    </tbody>
                </table>
            </div>
        `;
    }

    // Build modal content
    const detailContent = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Retur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ${modalBody}
                </div>
            </div>
        </div>
    `;

    modal.innerHTML = detailContent;
    document.body.appendChild(modal);

    // Show modal
    const modalInstance = new bootstrap.Modal(modal);
    modalInstance.show();

    // Remove modal from DOM when hidden
    modal.addEventListener('hidden.bs.modal', function () {
        modal.remove();
    });
}

// Handle per-page selection change
$(document).ready(function() {
    $('#perPageSelect').on('change', function() {
        const perPage = $(this).val();
        const currentUrl = new URL(window.location);
        currentUrl.searchParams.set('per_page', perPage);
        currentUrl.searchParams.delete('page_penjualan'); // Reset to first page when changing per-page
        window.location.href = currentUrl.toString();
    });
});
</script>
<?= $this->endSection() ?>