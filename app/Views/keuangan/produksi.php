<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
  <h2 class="h4 mb-2">Keuangan Produksi</h2>
  <p class="text-muted mb-4">Manajemen keuangan pabrik dan produksi.</p>

  <div class="alert alert-info">
    <i class="bi bi-info-circle"></i>
    <strong>Prototype:</strong> Halaman Keuangan Produksi sedang dalam pengembangan.
  </div>

  <!-- Placeholder content -->
  <div class="row g-4">
    <div class="col-md-6">
      <div class="card shadow-sm h-100 rounded-4">
        <div class="card-body text-center">
          <i class="bi bi-graph-up display-6 mb-2 text-primary"></i>
          <h6 class="mb-0">Biaya Produksi</h6>
          <small class="text-muted">Monitoring biaya bahan baku & tenaga kerja</small>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card shadow-sm h-100 rounded-4">
        <div class="card-body text-center">
          <i class="bi bi-cash-stack display-6 mb-2 text-success"></i>
          <h6 class="mb-0">Laba Produksi</h6>
          <small class="text-muted">Analisis profitabilitas produk</small>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>