<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header bg-warning text-white">
        <h5 class="mb-0">
          <i class="bi bi-pencil me-2"></i>
          Edit Plant
        </h5>
      </div>
      <div class="card-body">
        <form action="<?= site_url('produksi/plant/update/'.$plant['id']) ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label for="name" class="form-label">Nama Plant <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="name" name="name"
                   value="<?= esc($plant['name']) ?>" required>
          </div>

          <div class="mb-3">
            <label for="location" class="form-label">Lokasi</label>
            <input type="text" class="form-control" id="location" name="location"
                   value="<?= esc($plant['location'] ?? '') ?>">
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning">
              <i class="bi bi-check-circle me-2"></i>Update
            </button>
            <a href="<?= site_url('produksi/plant') ?>" class="btn btn-secondary">
              <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>