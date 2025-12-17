<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
  <h2 class="h4 mb-3">Pilih Cabang</h2>
  <p class="text-muted">Silakan pilih cabang untuk melihat data inventarisasi.</p>

  <div class="list-group">
    <?php foreach ($branches as $b): ?>
      <a href="<?= site_url('inventarisasi/set-cabang/'.$b['id']) ?>" 
         class="list-group-item list-group-item-action">
        <i class="bi bi-building"></i> <?= esc($b['name']) ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<?= $this->endSection() ?>
