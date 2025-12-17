<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
  <h2 class="h4 mb-3">Pilih Plant</h2>
  <p class="text-muted">Silakan pilih plant untuk melihat data produksi.</p>

  <div class="list-group">
    <?php foreach ($plants as $p): ?>
      <a href="<?= site_url('produksi/set-plant/'.$p['id']) ?>"
         class="list-group-item list-group-item-action">
        <i class="bi bi-building"></i> <?= esc($p['name']) ?>
        <?php if (!empty($p['location'])): ?>
          <br><small class="text-muted">Lokasi: <?= esc($p['location']) ?></small>
        <?php endif; ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<?= $this->endSection() ?>