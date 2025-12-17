<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
          <i class="bi bi-plus-circle me-2"></i>
          Tambah Bahan Baku Baru
        </h5>
      </div>
      <div class="card-body">
        <form action="<?= site_url('produksi/bahan-baku/store') ?>" method="post">
          <?= csrf_field() ?>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="nama" class="form-label">Nama Bahan Baku <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama" name="nama"
                       required placeholder="Contoh: Kain Katun, Benang">
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label for="satuan_id" class="form-label">Satuan <span class="text-danger">*</span></label>
                <select class="form-select" id="satuan_id" name="satuan_id" required>
                  <option value="">Pilih Satuan</option>
                  <?php foreach($satuan as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= esc($s['nama']) ?></option>
                  <?php endforeach ?>
                </select>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="harga" class="form-label">Harga per Satuan <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="harga" name="harga"
                       required placeholder="0" min="0" step="0.01">
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label for="stok" class="form-label">Stok Awal</label>
                <input type="number" class="form-control" id="stok" name="stok"
                       placeholder="0" min="0" value="0">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="plant_id" class="form-label">Plant <span class="text-danger">*</span></label>
                <select class="form-select" id="plant_id" name="plant_id" required>
                  <option value="">Pilih Plant</option>
                  <?php foreach($plants as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= esc($p['name']) ?></option>
                  <?php endforeach ?>
                </select>
              </div>
            </div>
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
            <a href="<?= site_url('produksi/bahan-baku') ?>" class="btn btn-secondary">
              <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>