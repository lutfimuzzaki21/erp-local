<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header bg-warning text-white">
        <h5 class="mb-0">
          <i class="bi bi-pencil me-2"></i>
          Edit Barang Produksi
        </h5>
      </div>
      <div class="card-body">
        <form action="<?= site_url('produksi/data-barang-produksi/update/'.$barang_produksi['id']) ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nama_barang" name="nama_barang"
                   value="<?= esc($barang_produksi['nama_barang']) ?>" required>
          </div>

          <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" class="form-control" id="stok" name="stok"
                   value="<?= $barang_produksi['stok'] ?>" min="0">
          </div>

          <div class="mb-3">
            <label for="hpp" class="form-label">HPP (Harga Pokok Produksi)</label>
            <input type="number" class="form-control" id="hpp" name="hpp"
                   value="<?= $barang_produksi['hpp'] ?>" min="0" step="0.01">
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning">
              <i class="bi bi-check-circle me-2"></i>Update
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