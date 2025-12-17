<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
  <h2 class="h4 mb-3">Tambah Cabang</h2>

  <form method="post" action="<?= site_url('inventarisasi/cabang/store') ?>">
    <div class="mb-3">
      <label class="form-label">Nama Cabang</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <textarea name="address" class="form-control"></textarea>
    </div>
    <button class="btn btn-success">Simpan</button>
    <a href="<?= site_url('inventarisasi/cabang') ?>" class="btn btn-secondary">Kembali</a>
  </form>
</div>

<?= $this->endSection() ?>
