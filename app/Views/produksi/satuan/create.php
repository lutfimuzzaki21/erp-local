<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
          <i class="bi bi-plus-circle me-2"></i>
          Tambah Satuan Baru
        </h5>
      </div>
      <div class="card-body">
        <form action="<?= site_url('produksi/satuan/store') ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label for="nama" class="form-label">Nama Satuan <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nama" name="nama"
                   required placeholder="Contoh: Kilogram, Liter, Pcs">
          </div>

          <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <textarea class="form-control" id="keterangan" name="keterangan"
                      rows="3" placeholder="Keterangan tambahan (opsional)"></textarea>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-check-circle me-2"></i>Simpan
            </button>
            <a href="<?= site_url('produksi/satuan') ?>" class="btn btn-secondary">
              <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>