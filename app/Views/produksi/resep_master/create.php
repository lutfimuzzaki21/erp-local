<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
          <i class="bi bi-plus-circle me-2"></i>
          Tambah Resep Master Baru
        </h5>
      </div>
      <div class="card-body">
        <form action="<?= site_url('produksi/resep-master/store') ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nama_barang" name="nama_barang"
                   required placeholder="Contoh: Casandra CutBray">
          </div>

          <div class="mb-3">
            <label for="jenis_id" class="form-label">Jenis <span class="text-danger">*</span></label>
            <select class="form-select" id="jenis_id" name="jenis_id" required>
              <option value="">Pilih Jenis</option>
              <?php foreach($jenis as $j): ?>
                <option value="<?= $j['id'] ?>"><?= esc($j['nama']) ?></option>
              <?php endforeach ?>
            </select>
          </div>

          <div class="mb-3">
            <label for="kategori_id" class="form-label">Kategori</label>
            <select class="form-select" id="kategori_id" name="kategori_id[]" multiple>
              <option value="">Pilih Kategori</option>
              <?php foreach($kategori as $k): ?>
                <option value="<?= $k['id'] ?>"><?= esc($k['nama']) ?></option>
              <?php endforeach ?>
            </select>
            <div class="form-text">Bisa pilih multiple kategori dengan Ctrl+Click</div>
          </div>

          <div class="mb-3">
            <label for="hpp" class="form-label">HPP (Harga Pokok Produksi)</label>
            <input type="number" class="form-control" id="hpp" name="hpp"
                   placeholder="0" min="0" step="0.01">
            <div class="form-text">Akan dihitung otomatis berdasarkan bahan baku</div>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-check-circle me-2"></i>Simpan
            </button>
            <a href="<?= site_url('produksi/resep-master') ?>" class="btn btn-secondary">
              <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>