<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
  <h2 class="h4 mb-2">Keuangan</h2>
  <p class="text-muted mb-4">Manajemen keuangan toko, produksi, dan global.</p>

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

    <!-- Keuangan Toko -->
    <div class="col-md-4">
      <a href="/inventarisasi/keuangan" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-shop display-6 mb-2"></i>
            <h6 class="mb-0">Keuangan Toko</h6>
            <small class="text-muted">Keuangan inventarisasi & penjualan</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Keuangan Produksi -->
    <div class="col-md-4">
      <a href="/keuangan/produksi" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-gear display-6 mb-2"></i>
            <h6 class="mb-0">Keuangan Produksi</h6>
            <small class="text-muted">Keuangan pabrik & produksi</small>
          </div>
        </div>
      </a>
    </div>

    <!-- Keuangan Global -->
    <div class="col-md-4">
      <a href="/keuangan/global" class="text-decoration-none">
        <div class="card shadow-sm h-100 rounded-4 hover-lift">
          <div class="card-body text-center">
            <i class="bi bi-globe display-6 mb-2"></i>
            <h6 class="mb-0">Keuangan Global</h6>
            <small class="text-muted">Laporan keuangan keseluruhan</small>
          </div>
        </div>
      </a>
    </div>

  </div>
</div>

<?= $this->endSection() ?>