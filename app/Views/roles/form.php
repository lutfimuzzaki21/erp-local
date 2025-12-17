<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="mb-3">
  <a href="/roles" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-dark text-white">
    <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i><?= esc($title) ?></h5>
  </div>
  <div class="card-body">
    <form method="post" action="<?= $data ? '/roles/update/'.$data['id'] : '/roles/store' ?>" class="vstack gap-3">
      <?= csrf_field() ?>
      
      <div>
        <label class="form-label fw-bold">Nama Role <span class="text-danger">*</span></label>
        <input 
          type="text" 
          name="name" 
          class="form-control" 
          value="<?= esc(old('name') ?? $data['name'] ?? '') ?>" 
          placeholder="misal: admin, manager, staff, gudang" 
          required>
        <small class="text-muted">Gunakan huruf kecil tanpa spasi atau gunakan underscore (contoh: admin, gudang_staff, manager)</small>
      </div>

      <div>
        <label class="form-label fw-bold">Deskripsi</label>
        <textarea 
          name="description" 
          class="form-control" 
          rows="3" 
          placeholder="Jelaskan fungsi atau tanggung jawab role ini..."><?= esc(old('description') ?? $data['description'] ?? '') ?></textarea>
        <small class="text-muted">Opsional - deskripsi role untuk dokumentasi</small>
      </div>

      <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Catatan:</strong> Setelah membuat role, pastikan untuk mengatur filter dan akses di kode jika diperlukan.
      </div>

      <div class="text-end border-top pt-3">
        <a href="/roles" class="btn btn-outline-secondary">
          <i class="bi bi-x-lg"></i> Batal
        </a>
        <button type="submit" class="btn btn-dark">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
