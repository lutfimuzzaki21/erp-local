<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
  <h2 class="h4 mb-3">Data Master</h2>
  <p class="text-muted">Silakan pilih data master yang ingin dikelola.</p>

  <div class="list-group">
    <a href="/inventarisasi/data-master/database" class="list-group-item list-group-item-action">
      <i class="bi bi-database"></i> Lihat Database Master
    </a>
    <a href="/inventarisasi/kategori" class="list-group-item list-group-item-action">
      <i class="bi bi-tags"></i> Kategori
    </a>
    <a href="/inventarisasi/jenis" class="list-group-item list-group-item-action">
      <i class="bi bi-collection"></i> Jenis
    </a>
    <a href="/inventarisasi/warna" class="list-group-item list-group-item-action">
      <i class="bi bi-palette"></i> Warna
    </a>
    <a href="/inventarisasi/ukuran" class="list-group-item list-group-item-action">
      <i class="bi bi-aspect-ratio"></i> Ukuran
    </a>
    <a href="/inventarisasi/supplier" class="list-group-item list-group-item-action">
      <i class="bi bi-truck"></i> Supplier
    </a>
  </div>
</div>

<?= $this->endSection() ?>
