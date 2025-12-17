<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
  <h2 class="h4 mb-2">Produksi</h2>
  <p class="text-muted mb-4">Sistem manajemen produksi dan manufaktur.</p>

  <!-- Plant aktif -->
  <div class="alert alert-info d-flex justify-content-between align-items-center">
    <div>
      <i class="bi bi-building-gear"></i>
      Plant aktif: <strong><?= session('plant_name') ?></strong>
    </div>
    <?php if (hasPermission('manage_branches')): ?>
      <a href="/produksi/pilih-plant" class="btn btn-sm btn-outline-dark">
        <i class="bi bi-arrow-repeat"></i> Ganti Plant
      </a>
    <?php endif; ?>
  </div>

  <!-- Menu utama -->
  <div class="row g-4">

    <!-- Dashboard -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/produksi/dashboard" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-speedometer2 display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Dashboard</h6>
            <small class="text-muted">Ringkasan Produksi</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Data Master -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/produksi/data-master" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-folder display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Data Master</h6>
            <small class="text-muted">Satuan, Bahan Baku, Plant</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Resep Master -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/produksi/resep-master" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-receipt display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Resep Master</h6>
            <small class="text-muted">Resep Dasar Produk</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Resep Barang Produksi -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/produksi/resep-barang-produksi" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-tags display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Resep Barang Produksi</h6>
            <small class="text-muted">Variasi Warna & Ukuran</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Produksi Barang -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/produksi/produksi-barang" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-gear display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Produksi Barang</h6>
            <small class="text-muted">Proses Produksi</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Data Barang Produksi -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/produksi/data-barang-produksi" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-boxes display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Data Barang Produksi</h6>
            <small class="text-muted">Hasil Produksi</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Pembelian Bahan Baku -->
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/produksi/pembelian-bahan-baku" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-cart-plus display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Pembelian Bahan Baku</h6>
            <small class="text-muted">Pengadaan Bahan</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Plant Management (Admin Only) -->
    <?php if (hasPermission('manage_branches')): ?>
    <div class="col-lg-3 col-md-4 col-sm-6">
      <a href="/produksi/plant" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-3 hover-lift">
          <div class="card-body text-center py-4">
            <i class="bi bi-building display-6 mb-3 d-block"></i>
            <h6 class="mb-1">Plant Management</h6>
            <small class="text-muted">Kelola Plant Produksi</small>
          </div>
        </div>
      </a>
    </div>
    <?php endif; ?>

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