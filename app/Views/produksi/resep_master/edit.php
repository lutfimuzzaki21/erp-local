<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-header bg-warning text-white">
        <h5 class="mb-0">
          <i class="bi bi-pencil me-2"></i>
          Edit Resep Master
        </h5>
      </div>
      <div class="card-body">
        <form action="<?= site_url('produksi/resep-master/update/'.$resep['id']) ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nama_barang" name="nama_barang"
                   value="<?= esc($resep['nama_barang']) ?>" required>
          </div>

          <div class="mb-3">
            <label for="jenis_id" class="form-label">Jenis <span class="text-danger">*</span></label>
            <select class="form-select" id="jenis_id" name="jenis_id" required>
              <option value="">Pilih Jenis</option>
              <?php foreach($jenis as $j): ?>
                <option value="<?= $j['id'] ?>" <?= $resep['jenis_id'] == $j['id'] ? 'selected' : '' ?>>
                  <?= esc($j['nama']) ?>
                </option>
              <?php endforeach ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select class="form-select" id="kategori_id" name="kategori_id[]" multiple>
              <option value="">Pilih Kategori</option>
              <?php foreach($kategori as $k): ?>
                <option value="<?= $k['id'] ?>"
                  <?= in_array($k['id'], $selected_kategori ?? []) ? 'selected' : '' ?>>
                  <?= esc($k['nama']) ?>
                </option>
              <?php endforeach ?>
            </select>
            <div class="form-text">Bisa pilih multiple kategori dengan Ctrl+Click</div>
          </div>

          <div class="mb-3">
            <label for="hpp" class="form-label">HPP (Harga Pokok Produksi)</label>
            <input type="number" class="form-control" id="hpp" name="hpp"
                   value="<?= $resep['hpp'] ?>" min="0" step="0.01">
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning">
              <i class="bi bi-check-circle me-2"></i>Update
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