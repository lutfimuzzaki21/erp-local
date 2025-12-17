<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row g-4">
  <div class="col-12">
    <div class="p-4 rounded-4 shadow-sm glass">
      <h1 class="h3 mb-1">Selamat datang di Casandra ERP</h1>
      <p class="text-secondary mb-0">ERP untuk bisnis fashion multi-cabang & multi-produksi.</p>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm rounded-4 h-100">
      <div class="card-body">
        <div class="d-flex align-items-center mb-2">
          <i class="bi bi-box-seam display-6 me-3"></i>
          <div><div class="fw-bold">Inventarisasi</div><div class="text-muted small">Multi-gudang / multi-cabang</div></div>
        </div>
        <a href="/fashion/inventarisasi" class="btn btn-dark w-100">Masuk</a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm rounded-4 h-100">
      <div class="card-body">
        <div class="d-flex align-items-center mb-2">
          <i class="bi bi-building-gear display-6 me-3"></i>
          <div><div class="fw-bold">Produksi</div><div class="text-muted small">Multi-site produksi</div></div>
        </div>
        <a href="/fashion/produksi" class="btn btn-dark w-100">Masuk</a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm rounded-4 h-100">
      <div class="card-body">
        <div class="d-flex align-items-center mb-2">
          <i class="bi bi-cash-coin display-6 me-3"></i>
          <div><div class="fw-bold">Keuangan</div><div class="text-muted small">Input by unit, rekap owner</div></div>
        </div>
        <a href="/fashion/keuangan" class="btn btn-dark w-100">Masuk</a>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
