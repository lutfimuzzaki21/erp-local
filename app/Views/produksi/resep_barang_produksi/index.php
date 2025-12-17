<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Resep Barang Produksi</h4>
  <div class="d-flex gap-2">
    <a href="<?= site_url('produksi/resep-barang-produksi/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Resep Barang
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
            <th>Resep Master</th>
            <th>Warna</th>
            <th>Ukuran</th>
            <th>HPP</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($resep_barang as $i => $r): ?>
          <tr>
            <td class="text-center"><?= $i + 1 ?></td>
            <td><?= esc($r['nama_barang']) ?></td>
            <td><?= esc($r['nama_resep_master'] ?? '-') ?></td>
            <td><?= esc($r['nama_warna'] ?? '-') ?></td>
            <td><?= esc($r['nama_ukuran'] ?? '-') ?></td>
            <td class="text-end">Rp <?= number_format($r['hpp'], 0, ',', '.') ?></td>
            <td class="text-center">
              <div class="d-flex gap-1 justify-content-center">
                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detail<?= $r['id'] ?>">
                  <i class="bi bi-eye"></i> Detail
                </button>
                <a href="<?= site_url('produksi/resep-barang-produksi/edit/'.$r['id']) ?>" class="btn btn-sm btn-warning">
                  <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="<?= site_url('produksi/resep-barang-produksi/delete/'.$r['id']) ?>" onclick="return confirm('Yakin hapus resep ini?')"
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

<!-- Modal Detail Resep Barang -->
<?php foreach($resep_barang as $r): ?>
<div class="modal fade" id="detail<?= $r['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Resep Barang: <?= esc($r['nama_barang']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered">
          <tr><th>Nama Barang</th><td><?= esc($r['nama_barang']) ?></td></tr>
          <tr><th>Resep Master</th><td><?= esc($r['nama_resep_master'] ?? '-') ?></td></tr>
          <tr><th>Warna</th><td><?= esc($r['nama_warna'] ?? '-') ?></td></tr>
          <tr><th>Ukuran</th><td><?= esc($r['nama_ukuran'] ?? '-') ?></td></tr>
          <tr><th>HPP</th><td>Rp <?= number_format($r['hpp'], 0, ',', '.') ?></td></tr>
          <tr><th>Plant</th><td><?= esc($current_plant['name'] ?? '-') ?></td></tr>
          <tr><th>Dibuat Oleh</th><td><?= esc($r['username'] ?? '-') ?></td></tr>
        </table>

        <h6>Bahan Baku yang Diperlukan:</h6>
        <?php
        $resepBarangProduksiModel = new \App\Models\ResepBarangProduksiModel();
        $bahanBakuList = $resepBarangProduksiModel->getBahanBakuByResep($r['id']);
        ?>
        <div class="table-responsive">
          <table class="table table-sm table-bordered">
            <thead>
              <tr>
                <th>Bahan Baku</th>
                <th>Qty Diperlukan</th>
                <th>Satuan</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($bahanBakuList)): ?>
                <?php foreach($bahanBakuList as $bahan): ?>
                <tr>
                  <td><?= esc($bahan['nama'] ?? 'Unknown') ?> (<?= esc($bahan['kode'] ?? '-') ?>)</td>
                  <td class="text-center"><?= number_format($bahan['qty'], 0, ',', '.') ?></td>
                  <td class="text-center">
                    <?php
                    $satuanModel = new \App\Models\SatuanModel();
                    $satuanData = $satuanModel->find($bahan['satuan_id']);
                    echo esc($satuanData['nama'] ?? '-');
                    ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
              <tr>
                <td colspan="3" class="text-center text-muted">Tidak ada bahan baku yang diperlukan</td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

<?= $this->endSection() ?>