<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
  <h2 class="h4 mb-2">Inventarisasi</h2>
  <p class="text-muted mb-4">Manajemen multi-gudang / multi-cabang.</p>

  <!-- Cabang aktif -->
  <div class="alert alert-info d-flex justify-content-between align-items-center">
    <div>
      <i class="bi bi-building"></i>
      Cabang aktif: <strong><?= session('branch_filter') ?></strong>
    </div>
    <?php if (hasPermission('manage_branches')): ?>
      <a href="/inventarisasi/pilih-cabang" class="btn btn-sm btn-outline-dark">
        <i class="bi bi-arrow-repeat"></i> Ganti Cabang
      </a>
    <?php endif; ?>
  </div>

  <!-- Menu utama -->
  <div class="row g-4">

    <!-- Dashboard -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/dashboard" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-speedometer2 display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Dashboard</h6>
            <small class="text-muted">Ringkasan Inventaris</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Data Master -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/data-master" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-folder display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Data Master</h6>
            <small class="text-muted">Kategori, Jenis, Warna, Ukuran, Supplier</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Data Barang -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/barang" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-box-seam display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Data Barang</h6>
            <small class="text-muted">Master Data Produk</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Kreator Konten -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/kreator" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-images display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Kreator Konten</h6>
            <small class="text-muted">Manajemen Foto & Konten</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Penerimaan Barang -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/shipping-produksi" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-truck display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Penerimaan Barang</h6>
            <small class="text-muted">Penerimaan dari Produksi</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Pembelian -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/pembelian" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-cart3 display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Pembelian</h6>
            <small class="text-muted">Input & Riwayat Pembelian</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Retur Konsumen -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/return" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-arrow-return-left display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Retur Konsumen</h6>
            <small class="text-muted">Pengembalian dari Konsumen</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Retur Supplier -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/return-supplier" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-arrow-return-right display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Retur Supplier</h6>
            <small class="text-muted">Pengembalian ke Supplier</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Penjualan -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/penjualan" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-bag-check display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Penjualan</h6>
            <small class="text-muted">Input & Riwayat Penjualan</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Transfer Antar Cabang -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/transfer" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-arrow-left-right display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Transfer</h6>
            <small class="text-muted">Transfer Antar Cabang</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Stok Opname -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/stok-opname" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-clipboard-check display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Stok Opname</h6>
            <small class="text-muted">Audit Stok Barang</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Laporan -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/laporan" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-bar-chart display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Laporan</h6>
            <small class="text-muted">Laporan & Statistik</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Histori Barang -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/histori-barang" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-clock-history display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Histori Barang</h6>
            <small class="text-muted">Riwayat Transaksi Barang</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Webhook & Cron WooCommerce -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/inventarisasi/woo-sync" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-cloud-arrow-down display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Webhook & Cron WooCommerce</h6>
            <small class="text-muted">Sinkronisasi WooCommerce</small>
          </div>
        </div>
      </a>
    </div>

  </div>
</div>

<style>
.hover-lift {
    transition: all 0.3s ease-in-out;
    cursor: pointer;
}

.hover-lift:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
}

.glass {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.card {
    border: none;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    position: relative;
    overflow: hidden;
}

.card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #007bff, #0056b3);
}

.card-body i {
    color: #007bff;
    transition: all 0.3s ease;
}

.card:hover i {
    transform: scale(1.1);
    color: #0056b3;
}

.display-6 {
    font-size: 3rem;
}

a.text-decoration-none {
    color: inherit;
}

.card h6 {
    color: #2c3e50;
    font-weight: 600;
}

.card small {
    color: #6c757d;
}

.alert-info {
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
    border: none;
    border-left: 4px solid #0c5460;
}
</style>

<?= $this->endSection() ?>
