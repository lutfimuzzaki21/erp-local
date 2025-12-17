<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Barang Produksi</h4>
  <div class="d-flex gap-2">
    <a href="<?= site_url('produksi/data-barang-produksi/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Barang Produksi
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
            <th>Produk</th>
            <th>Jenis</th>
            <th>Kategori</th>
            <th>Resep</th>
            <th>Stok</th>
            <th>HPP/Unit</th>
            <th>Total Nilai</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($barang_produksi as $i => $b): ?>
          <tr>
            <td class="text-center"><?= $i + 1 ?></td>
            <td class="small">
              <strong><?= esc($b['nama_barang']) ?></strong>
            </td>
            <td class="text-center small">
              <?= esc($b['nama_jenis'] ?? '-') ?>
            </td>
            <td class="text-center small">
              <?php if (!empty($b['kategori'])): ?>
                <?php foreach($b['kategori'] as $kat): ?>
                  <span class="badge bg-success me-1 mb-1"><?= esc($kat) ?></span>
                <?php endforeach; ?>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
            <td class="small"><?= esc($b['nama_resep_master'] ?? '-') ?></td>
            <td class="text-center small">
              <?= (int)$b['stok'] ?>
            </td>
            <td class="text-end small">Rp <?= number_format($b['hpp'], 0, ',', '.') ?></td>
            <td class="text-end small">Rp <?= number_format(($b['stok'] * $b['hpp']), 0, ',', '.') ?></td>
            <td class="text-center">
              <div class="d-flex gap-1 justify-content-center">
                <a href="<?= site_url('produksi/data-barang-produksi/edit/'.$b['id']) ?>"
                   class="btn btn-sm btn-warning">
                  <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="<?= site_url('produksi/data-barang-produksi/delete/'.$b['id']) ?>"
                   onclick="return confirm('Yakin hapus barang produksi ini?')"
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