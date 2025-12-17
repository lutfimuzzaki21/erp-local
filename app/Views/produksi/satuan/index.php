<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Satuan</h4>
  <div class="d-flex gap-2">
    <a href="<?= site_url('produksi/satuan/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Satuan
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
            <th>Kode</th>
            <th>Nama Satuan</th>
            <th>Keterangan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($satuan as $i => $s): ?>
          <tr>
            <td class="text-center"><?= $i + 1 ?></td>
            <td><?= esc($s['kode']) ?></td>
            <td><?= esc($s['nama']) ?></td>
            <td><?= esc($s['keterangan'] ?? '-') ?></td>
            <td class="text-center">
              <div class="d-flex gap-1 justify-content-center">
                <a href="<?= site_url('produksi/satuan/edit/'.$s['id']) ?>"
                   class="btn btn-sm btn-warning">
                  <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="<?= site_url('produksi/satuan/delete/'.$s['id']) ?>"
                   onclick="return confirm('Yakin hapus satuan ini?')"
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