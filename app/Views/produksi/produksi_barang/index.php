<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Produksi Barang</h4>
  <div class="d-flex gap-2">
    <a href="<?= site_url('produksi/produksi-barang/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Produksi Baru
    </a>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
       <thead class="table-dark">
         <tr class="text-center">
           <th width="50">No.</th>
           <th>Nama Barang</th>
           <th width="120">Tanggal Mulai</th>
           <th width="120">Tanggal Selesai</th>
           <th width="100">Qty Produksi</th>
           <th width="120">Ongkos Produksi</th>
           <th width="100">HPP/Unit</th>
           <th width="120">Total HPP</th>
           <th width="100">Status</th>
           <th width="200">Aksi</th>
         </tr>
       </thead>
        <tbody>
          <?php foreach($produksi as $i => $p): ?>
          <tr>
            <td class="text-center" style="font-size: 0.85rem; white-space: nowrap;"><?= $i + 1 ?></td>
            <td style="font-size: 0.85rem; white-space: nowrap;">
              <?= esc($p['nama_barang']) ?>
            </td>
            <td style="font-size: 0.85rem; white-space: nowrap;"><?= date('d/m/Y', strtotime($p['tanggal_mulai'])) ?></td>
            <td style="font-size: 0.85rem; white-space: nowrap;"><?= $p['tanggal_selesai'] ? date('d/m/Y', strtotime($p['tanggal_selesai'])) : '-' ?></td>
            <td class="text-center" style="font-size: 0.85rem; white-space: nowrap;">
              <strong><?= (int)$p['qty_produksi'] ?></strong>
            </td>
            <td class="text-end" style="font-size: 0.85rem; white-space: nowrap;">Rp <?= number_format($p['ongkos_produksi'], 0, ',', '.') ?>/unit</td>
            <td class="text-end" style="font-size: 0.85rem; white-space: nowrap;">Rp <?= number_format($p['hpp'], 0, ',', '.') ?>/unit</td>
            <td class="text-end" style="font-size: 0.85rem; white-space: nowrap;">Rp <?= number_format($p['total_hpp'], 0, ',', '.') ?></td>
            <td class="text-center">
              <span class="badge bg-<?= $p['status'] == 'completed' ? 'success' : ($p['status'] == 'in_progress' ? 'primary' : ($p['status'] == 'pending_verification' ? 'warning' : 'secondary')) ?>" style="font-size: 0.65rem; white-space: nowrap;">
                <?= $p['status'] == 'completed' ? 'Selesai' : ($p['status'] == 'in_progress' ? 'Sedang Berjalan' : ($p['status'] == 'pending_verification' ? 'Menunggu Verifikasi' : ($p['status'] == 'draft' ? 'Draft' : ucfirst($p['status'])))) ?>
              </span>
            </td>
            <td class="text-center">
              <div class="d-flex gap-1 justify-content-center flex-wrap">
                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detail<?= $p['id'] ?>" title="Detail">
                  <i class="bi bi-eye"></i>
                </button>
                <?php if ($p['status'] == 'draft'): ?>
                <a href="<?= site_url('produksi/produksi-barang/mulai-produksi/'.$p['id']) ?>" class="btn btn-sm btn-success" title="Mulai Produksi"
                   onclick="return confirm('Apakah Anda yakin ingin memulai produksi ini? Stok bahan baku akan dikurangi.')">
                  <i class="bi bi-play-circle"></i>
                </a>
                <?php elseif ($p['status'] == 'in_progress'): ?>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#selesaiModal<?= $p['id'] ?>" title="Selesai Produksi">
                  <i class="bi bi-check-circle"></i>
                </button>
                <?php elseif ($p['status'] == 'pending_verification' && hasPermission('verify_produksi')): ?>
                <a href="<?= site_url('produksi/produksi-barang/verifikasi/'.$p['id']) ?>" class="btn btn-sm btn-success" title="Verifikasi"
                   onclick="return confirm('Apakah Anda yakin ingin memverifikasi produksi ini? Stok bahan baku akan dikurangi.')">
                  <i class="bi bi-check-circle"></i>
                </a>
                <?php endif; ?>
                <?php if (hasPermission('delete_produksi') && $p['status'] != 'completed'): ?>
                <a href="<?= site_url('produksi/produksi-barang/delete/'.$p['id']) ?>" class="btn btn-sm btn-danger" title="Hapus"
                   onclick="return confirm('Apakah Anda yakin ingin menghapus produksi ini?')">
                  <i class="bi bi-trash"></i>
                </a>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Detail Produksi -->
<?php foreach($produksi as $p): ?>
<div class="modal fade" id="detail<?= $p['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Produksi: <?= esc($p['nama_barang']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered">
          <tr><th>Nama Barang</th><td><?= esc($p['nama_barang']) ?></td></tr>
          <tr><th>Qty Produksi</th><td><?= (int)$p['qty_produksi'] ?> unit</td></tr>
          <tr><th>Tanggal Mulai</th><td><?= date('d/m/Y H:i', strtotime($p['tanggal_mulai'])) ?></td></tr>
          <tr><th>Tanggal Selesai</th><td><?= date('d/m/Y H:i', strtotime($p['tanggal_selesai'])) ?></td></tr>
          <tr><th>Ongkos Produksi per Unit</th><td>Rp <?= number_format($p['ongkos_produksi'], 0, ',', '.') ?></td></tr>
          <tr><th>Total Ongkos</th><td>Rp <?= number_format($p['total_ongkos'], 0, ',', '.') ?></td></tr>
          <tr><th>HPP per Unit</th><td>Rp <?= number_format($p['hpp'], 0, ',', '.') ?></td></tr>
          <tr><th>Total HPP</th><td>Rp <?= number_format($p['total_hpp'], 0, ',', '.') ?></td></tr>
          <tr><th>Total Bahan Terpakai</th><td><?= (int)$p['total_bahan_terpakai'] ?> unit</td></tr>
          <tr><th>Status</th><td><span class="badge bg-<?= $p['status'] == 'completed' ? 'success' : ($p['status'] == 'in_progress' ? 'primary' : ($p['status'] == 'pending_verification' ? 'warning' : 'secondary')) ?>">
              <?= $p['status'] == 'completed' ? 'Selesai' : ($p['status'] == 'in_progress' ? 'Sedang Berjalan' : ($p['status'] == 'pending_verification' ? 'Menunggu Verifikasi' : ($p['status'] == 'draft' ? 'Draft' : ucfirst($p['status'])))) ?>
          </span></td></tr>
          <tr><th>Dibuat Oleh</th><td><?= esc($p['username'] ?? '-') ?></td></tr>
          <tr><th colspan="2"><strong>Detail Bahan Terpakai:</strong></th></tr>
          <?php
          $db = \Config\Database::connect();
          $bahanTerpakai = $db->table('resep_barang_produksi_bahan_baku')
                               ->select('resep_barang_produksi_bahan_baku.qty, bahan_baku.nama, satuan.nama as nama_satuan, satuan.kode as kode_satuan')
                               ->join('bahan_baku', 'bahan_baku.id = resep_barang_produksi_bahan_baku.bahan_baku_id', 'left')
                               ->join('satuan', 'satuan.id = bahan_baku.satuan_id', 'left')
                               ->where('resep_barang_produksi_bahan_baku.resep_barang_produksi_id', $p['resep_barang_produksi_id'])
                               ->get()
                               ->getResultArray();
          ?>
          <?php foreach($bahanTerpakai as $bahan): ?>
          <tr><td colspan="2">
              <?= esc($bahan['nama']) ?>: <?= (int)($bahan['qty'] * $p['qty_produksi']) ?> <?= esc($bahan['nama_satuan'] ?? 'unit') ?>
          </td></tr>
          <?php endforeach; ?>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

<!-- Modal Selesai Produksi -->
<?php foreach($produksi as $p): ?>
<?php if($p['status'] == 'in_progress'): ?>
<div class="modal fade" id="selesaiModal<?= $p['id'] ?>" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Selesai Produksi: <?= esc($p['nama_barang']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?= site_url('produksi/produksi-barang/selesai-produksi/'.$p['id']) ?>" method="post">
        <div class="modal-body">
          <div class="mb-3">
            <label for="tanggal_selesai<?= $p['id'] ?>" class="form-label">Tanggal Selesai</label>
            <input type="date" class="form-control" id="tanggal_selesai<?= $p['id'] ?>" name="tanggal_selesai"
                   value="<?= date('Y-m-d') ?>" required>
          </div>
          <p class="text-muted">Barang akan otomatis ditambahkan ke Data Barang Produksi setelah produksi diselesaikan.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Selesai Produksi</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
<?php endforeach; ?>

<?= $this->endSection() ?>