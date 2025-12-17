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
    </div>

    <!-- Report Menu Cards -->
    <div class="row">
        <!-- Laporan Stok -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Laporan Stok Barang
                            </div>
                            <div class="text-gray-600 mb-3">
                                Laporan stok barang, stok minimal, dan valuasi stok
                            </div>
                            <a href="<?= base_url('inventarisasi/laporan/stok') ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-boxes fa-sm"></i> Lihat Laporan
                            </a>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Pembelian -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Laporan Pembelian
                            </div>
                            <div class="text-gray-600 mb-3">
                                Laporan pembelian barang dan analisis supplier
                            </div>
                            <a href="<?= base_url('inventarisasi/laporan/pembelian') ?>" class="btn btn-success btn-sm">
                                <i class="fas fa-shopping-cart fa-sm"></i> Lihat Laporan
                            </a>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Penjualan -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Laporan Penjualan
                            </div>
                            <div class="text-gray-600 mb-3">
                                Laporan penjualan dan analisis produk terlaris
                            </div>
                            <a href="<?= base_url('inventarisasi/laporan/penjualan') ?>" class="btn btn-info btn-sm">
                                <i class="fas fa-chart-line fa-sm"></i> Lihat Laporan
                            </a>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Stock Opname -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Laporan Stock Opname
                            </div>
                            <div class="text-gray-600 mb-3">
                                Laporan stock opname dan analisis selisih stok
                            </div>
                            <a href="<?= base_url('inventarisasi/laporan/opname') ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-clipboard-check fa-sm"></i> Lihat Laporan
                            </a>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Transfer Barang -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Laporan Transfer Barang
                            </div>
                            <div class="text-gray-600 mb-3">
                                Laporan transfer barang antar cabang/plant
                            </div>
                            <a href="<?= base_url('inventarisasi/laporan/transfer') ?>" class="btn btn-secondary btn-sm">
                                <i class="fas fa-truck fa-sm"></i> Lihat Laporan
                            </a>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-truck fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Fitur Laporan</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="font-weight-bold">Export Options</h6>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-file-excel text-success"></i> Export ke Excel (.xlsx)</li>
                                <li><i class="fas fa-file-pdf text-danger"></i> Export ke PDF</li>
                                <li><i class="fas fa-print text-dark"></i> Print langsung</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="font-weight-bold">Filter Options</h6>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-calendar text-primary"></i> Filter berdasarkan tanggal</li>
                                <li><i class="fas fa-building text-info"></i> Filter berdasarkan cabang</li>
                                <li><i class="fas fa-tags text-warning"></i> Filter berdasarkan kategori</li>
                                <li><i class="fas fa-user text-secondary"></i> Filter berdasarkan user</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>