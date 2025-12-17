<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Bahan Baku</h4>
  <div class="d-flex gap-2">
    <a href="<?= site_url('produksi/bahan-baku/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Bahan Baku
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
            <th>Nama Bahan</th>
            <th>Satuan</th>
            <th>Harga/Satuan</th>
            <th>Stok</th>
            <th>Total Nilai</th>
            <th>Keterangan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($bahan_baku as $i => $b): ?>
          <tr>
            <td class="text-center"><?= $i + 1 ?></td>
            <td><?= esc($b['kode']) ?></td>
            <td><?= esc($b['nama']) ?></td>
            <td><?= esc($b['nama_satuan'] ?? '-') ?></td>
            <td class="text-end">Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
            <td class="text-center">
              <span class="badge bg-<?= $b['stok'] > 10 ? 'success' : ($b['stok'] > 0 ? 'warning' : 'danger') ?>">
                <?= number_format($b['stok'], 0, ',', '.') ?>
              </span>
            </td>
            <td class="text-end">Rp <?= number_format(($b['stok'] * $b['harga']), 0, ',', '.') ?></td>
            <td><?= esc($b['keterangan'] ?? '-') ?></td>
            <td class="text-center">
              <div class="d-flex gap-1 justify-content-center">
                <a href="<?= site_url('produksi/bahan-baku/edit/'.$b['id']) ?>"
                   class="btn btn-sm btn-warning">
                  <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="<?= site_url('produksi/bahan-baku/delete/'.$b['id']) ?>"
                   onclick="return confirm('Yakin hapus bahan baku ini?')"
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