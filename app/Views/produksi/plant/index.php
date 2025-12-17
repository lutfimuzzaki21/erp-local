<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Plant</h4>
  <div class="d-flex gap-2">
    <a href="<?= site_url('produksi/plant/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Plant
    </a>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
          <tr class="text-center">
            <th>No.</th>
            <th>Nama Plant</th>
            <th>Lokasi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($plants as $i => $p): ?>
          <tr>
            <td class="text-center"><?= $i + 1 ?></td>
            <td><?= esc($p['name']) ?></td>
            <td><?= esc($p['location'] ?? '-') ?></td>
            <td class="text-center">
              <div class="d-flex gap-1 justify-content-center">
                <a href="<?= site_url('produksi/plant/edit/'.$p['id']) ?>"
                   class="btn btn-sm btn-warning">
                  <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="<?= site_url('produksi/plant/delete/'.$p['id']) ?>"
                   onclick="return confirm('Yakin hapus plant ini?')"
                   class="btn btn-sm btn-danger">
                  <i class="bi bi-trash"></i> Hapus
                </a>
              </div>
            </td>
          </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>