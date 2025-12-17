<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Manajemen Cabang</h2>
    <a href="<?= site_url('inventarisasi/cabang/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-lg"></i> Tambah Cabang
    </a>
  </div>

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>#</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($branches as $i => $b): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><?= esc($b['name']) ?></td>
        <td><?= esc($b['address']) ?></td>
        <td>
          <a href="<?= site_url('inventarisasi/cabang/edit/'.$b['id']) ?>" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil"></i>
          </a>
          <a href="<?= site_url('inventarisasi/cabang/delete/'.$b['id']) ?>" 
             class="btn btn-sm btn-danger" 
             onclick="return confirm('Yakin ingin menghapus cabang ini?')">
            <i class="bi bi-trash"></i>
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
