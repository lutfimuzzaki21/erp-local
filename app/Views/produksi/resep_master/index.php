<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Resep Master</h4>
  <div class="d-flex gap-2">
    <a href="<?= site_url('produksi/resep-master/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Resep Master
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
            <th>Nama Barang</th>
            <th>Jenis</th>
            <th>HPP</th>
            <th>Jumlah Kategori</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($resep as $i => $r): ?>
          <tr>
            <td class="text-center"><?= $i + 1 ?></td>
            <td><?= esc($r['nama_barang']) ?></td>
            <td><?= esc($r['nama_jenis'] ?? '-') ?></td>
            <td class="text-end">Rp <?= number_format($r['hpp'], 0, ',', '.') ?></td>
            <td class="text-center">
              <span class="badge bg-primary"><?= $r['jumlah_kategori'] ?? 0 ?></span>
            </td>
            <td class="text-center">
              <div class="d-flex gap-1 justify-content-center">
                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detail<?= $r['id'] ?>">
                  <i class="bi bi-eye"></i> Detail
                </button>
                <a href="<?= site_url('produksi/resep-master/edit/'.$r['id']) ?>" class="btn btn-sm btn-warning">
                  <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="<?= site_url('produksi/resep-master/delete/'.$r['id']) ?>" onclick="return confirm('Yakin hapus resep ini?')"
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

<!-- Modal Detail Resep -->
<?php foreach($resep as $r): ?>
<div class="modal fade" id="detail<?= $r['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Resep: <?= esc($r['nama_barang']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered">
          <tr><th>Nama Barang</th><td><?= esc($r['nama_barang']) ?></td></tr>
          <tr><th>Jenis</th><td><?= esc($r['nama_jenis'] ?? '-') ?></td></tr>
          <tr><th>HPP</th><td>Rp <?= number_format($r['hpp'], 0, ',', '.') ?></td></tr>
          <tr><th>Plant</th><td><?= esc($current_plant['name'] ?? '-') ?></td></tr>
          <tr><th>Kategori</th><td>
              <?php
              $kategoriList = [];
              $db = \Config\Database::connect();
              $kategoriData = $db->table('resep_kategori')
                                 ->select('kategori.nama')
                                 ->join('kategori', 'kategori.id = resep_kategori.kategori_id')
                                 ->where('resep_kategori.resep_id', $r['id'])
                                 ->get()
                                 ->getResultArray();
              foreach ($kategoriData as $kat) {
                  $kategoriList[] = $kat['nama'];
              }
              echo esc(implode(', ', $kategoriList) ?: 'Tidak ada kategori');
              ?>
          </td></tr>
          <tr><th>Dibuat Oleh</th><td><?= esc($r['username'] ?? '-') ?></td></tr>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

<?= $this->endSection() ?>