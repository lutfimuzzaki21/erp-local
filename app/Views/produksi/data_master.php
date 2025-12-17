<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="container-fluid p-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-database me-2"></i>
                        Master Data Produksi
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Satuan -->
                        <div class="col-lg-6 col-xl-3">
                            <div class="card h-100 border-0 shadow-sm hover-card">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="bi bi-rulers text-primary" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title">Satuan</h5>
                                    <p class="card-text text-muted">Kelola satuan bahan baku dan produk</p>
                                    <a href="<?= site_url('produksi/satuan') ?>" class="btn btn-primary">
                                        <i class="bi bi-eye me-2"></i>Lihat Data
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Bahan Baku -->
                        <div class="col-lg-6 col-xl-3">
                            <div class="card h-100 border-0 shadow-sm hover-card">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="bi bi-box-seam text-success" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title">Bahan Baku</h5>
                                    <p class="card-text text-muted">Kelola data bahan baku produksi</p>
                                    <a href="<?= site_url('produksi/bahan-baku') ?>" class="btn btn-success">
                                        <i class="bi bi-eye me-2"></i>Lihat Data
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Pembelian Bahan Baku -->
                        <div class="col-lg-6 col-xl-3">
                            <div class="card h-100 border-0 shadow-sm hover-card">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="bi bi-cart-plus text-warning" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title">Pembelian Bahan Baku</h5>
                                    <p class="card-text text-muted">Kelola pembelian bahan baku</p>
                                    <a href="<?= site_url('produksi/pembelian-bahan-baku') ?>" class="btn btn-warning">
                                        <i class="bi bi-eye me-2"></i>Lihat Data
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Plant Management -->
                        <div class="col-lg-6 col-xl-3">
                            <div class="card h-100 border-0 shadow-sm hover-card">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="bi bi-building text-info" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title">Plant Management</h5>
                                    <p class="card-text text-muted">Kelola data plant produksi</p>
                                    <a href="<?= site_url('produksi/plant') ?>" class="btn btn-info">
                                        <i class="bi bi-eye me-2"></i>Lihat Data
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Resep Section -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-receipt me-2"></i>
                        Data Resep Produksi
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Resep Master -->
                        <div class="col-lg-6">
                            <div class="card h-100 border-0 shadow-sm hover-card">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="bi bi-receipt-cutoff text-success" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title">Resep Master</h5>
                                    <p class="card-text text-muted">Kelola resep dasar produk</p>
                                    <a href="<?= site_url('produksi/resep-master') ?>" class="btn btn-success">
                                        <i class="bi bi-eye me-2"></i>Lihat Data
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Resep Barang Produksi -->
                        <div class="col-lg-6">
                            <div class="card h-100 border-0 shadow-sm hover-card">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="bi bi-tags text-info" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title">Resep Barang Produksi</h5>
                                    <p class="card-text text-muted">Kelola resep dengan variasi warna & ukuran</p>
                                    <a href="<?= site_url('produksi/resep-barang-produksi') ?>" class="btn btn-info">
                                        <i class="bi bi-eye me-2"></i>Lihat Data
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Production Section -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-gear me-2"></i>
                        Proses Produksi
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Produksi Barang -->
                        <div class="col-lg-6">
                            <div class="card h-100 border-0 shadow-sm hover-card">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="bi bi-hammer text-primary" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title">Produksi Barang</h5>
                                    <p class="card-text text-muted">Proses produksi barang jadi</p>
                                    <a href="<?= site_url('produksi/produksi-barang') ?>" class="btn btn-primary">
                                        <i class="bi bi-eye me-2"></i>Lihat Data
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Data Barang Produksi -->
                        <div class="col-lg-6">
                            <div class="card h-100 border-0 shadow-sm hover-card">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="bi bi-boxes text-secondary" style="font-size: 3rem;"></i>
                                    </div>
                                    <h5 class="card-title">Data Barang Produksi</h5>
                                    <p class="card-text text-muted">Kelola hasil barang produksi</p>
                                    <a href="<?= site_url('produksi/data-barang-produksi') ?>" class="btn btn-secondary">
                                        <i class="bi bi-eye me-2"></i>Lihat Data
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.2s ease-in-out;
}

.hover-card:hover {
    transform: translateY(-5px);
}

.card {
    border-radius: 10px;
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
}
</style>

<?= $this->endSection() ?>