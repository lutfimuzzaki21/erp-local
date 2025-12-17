<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="mb-3">
  <a href="/permissions" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-dark text-white">
    <h5 class="mb-0"><i class="bi bi-key me-2"></i><?= esc($title) ?></h5>
  </div>
  <div class="card-body">
    <form method="post" action="<?= $data ? '/permissions/update/'.$data['id'] : '/permissions/store' ?>" class="vstack gap-3">
      <?= csrf_field() ?>
      
      <div class="row">
        <div class="col-md-6">
          <label class="form-label fw-bold">Nama Permission <span class="text-danger">*</span></label>
          <input 
            type="text" 
            name="name" 
            class="form-control" 
            value="<?= esc(old('name') ?? $data['name'] ?? '') ?>" 
            placeholder="misal: create_user, delete_product" 
            required>
          <small class="text-muted">Gunakan underscore untuk pemisah (contoh: approve_pembelian)</small>
        </div>
        
        <div class="col-md-6">
          <label class="form-label fw-bold">Display Name <span class="text-danger">*</span></label>
          <input 
            type="text" 
            name="display_name" 
            class="form-control" 
            value="<?= esc(old('display_name') ?? $data['display_name'] ?? '') ?>" 
            placeholder="misal: Buat User, Hapus Produk" 
            required>
          <small class="text-muted">Nama yang ditampilkan di UI</small>
        </div>
      </div>

      <div>
        <label class="form-label fw-bold">Kategori</label>
        <input 
          type="text" 
          name="category" 
          class="form-control" 
          value="<?= esc(old('category') ?? $data['category'] ?? '') ?>" 
          placeholder="misal: User Management, Inventarisasi, Produksi">
        <small class="text-muted">Kategori untuk mengelompokkan permission</small>
      </div>

      <div>
        <label class="form-label fw-bold">Deskripsi</label>
        <textarea 
          name="description" 
          class="form-control" 
          rows="3" 
          placeholder="Jelaskan fungsi permission ini..."><?= esc(old('description') ?? $data['description'] ?? '') ?></textarea>
        <small class="text-muted">Opsional - deskripsi untuk membantu admin memahami permission</small>
      </div>

      <div class="alert alert-info">
        <i class="bi bi-lightbulb me-2"></i>
        <strong>Contoh Permission:</strong>
        <ul class="mb-0 mt-2">
          <li><code>view_dashboard</code> - Lihat Dashboard</li>
          <li><code>create_product</code> - Buat Produk Baru</li>
          <li><code>approve_pembelian</code> - Approve Pembelian</li>
          <li><code>delete_user</code> - Hapus User</li>
        </ul>
      </div>

      <div class="text-end border-top pt-3">
        <a href="/permissions" class="btn btn-outline-secondary">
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
