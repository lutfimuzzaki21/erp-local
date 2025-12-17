<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
          <i class="bi bi-plus-circle me-2"></i>
          Tambah Barang Produksi Baru
        </h5>
      </div>
      <div class="card-body">
        <form action="<?= site_url('produksi/data-barang-produksi/store') ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nama_barang" name="nama_barang"
                   required placeholder="Contoh: Casandra Cutbray Hitam L">
          </div>

          <div class="mb-3">
            <label for="stok" class="form-label">Stok Awal</label>
            <input type="number" class="form-control" id="stok" name="stok"
                   placeholder="0" min="0" value="0">
          </div>

          <div class="mb-3">
            <label for="hpp" class="form-label">HPP (Harga Pokok Produksi)</label>
            <input type="number" class="form-control" id="hpp" name="hpp"
                   placeholder="0" min="0" step="0.01">
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-check-circle me-2"></i>Simpan
            </button>
            <a href="<?= site_url('produksi/data-barang-produksi') ?>" class="btn btn-secondary">
              <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>