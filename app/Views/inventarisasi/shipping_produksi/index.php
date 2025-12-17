<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Penerimaan Barang dari Produksi</h4>
  <div class="d-flex gap-2">
    <span class="badge bg-info">Branch: <?= esc(session('branch_name')) ?></span>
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
            <th width="80">Qty</th>
            <th>HPP/Unit</th>
            <th>Biaya Layanan</th>
            <th>Harga Beli</th>
            <th>Total Nilai</th>
            <th width="120">Tanggal Kirim</th>
            <th>Dari Plant</th>
            <th width="100">Status</th>
            <th width="150">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($shipping as $i => $s): ?>
          <?php 
            $biayaLayanan = $s['biaya_layanan'] ?? 0;
            $hargaBeli = $s['hpp'] + $biayaLayanan;
          ?>
          <tr>
            <td class="text-center" style="font-size: 0.85rem; white-space: nowrap;"><?= $i + 1 ?></td>
            <td style="font-size: 0.85rem;">
              <?= esc($s['nama_barang']) ?>
              <br><small class="text-muted">MSKU: <?= esc($s['msku'] ?: '-') ?> | SKU: <?= esc($s['sku'] ?: '-') ?></small>
            </td>
            <td class="text-center" style="font-size: 0.85rem; white-space: nowrap;">
              <strong><?= (int)$s['qty'] ?></strong>
            </td>
            <td class="text-end" style="font-size: 0.85rem; white-space: nowrap;">Rp <?= number_format($s['hpp'], 0, ',', '.') ?></td>
            <td class="text-end" style="font-size: 0.85rem; white-space: nowrap;">
              <?php if ($biayaLayanan > 0): ?>
                Rp <?= number_format($biayaLayanan, 0, ',', '.') ?>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
            <td class="text-end" style="font-size: 0.85rem; white-space: nowrap;">
              <strong>Rp <?= number_format($hargaBeli, 0, ',', '.') ?></strong>
            </td>
            <td class="text-end" style="font-size: 0.85rem; white-space: nowrap;">
              <strong>Rp <?= number_format($s['qty'] * $hargaBeli, 0, ',', '.') ?></strong>
            </td>
            <td style="font-size: 0.85rem; white-space: nowrap;"><?= date('d/m/Y', strtotime($s['tanggal_kirim'])) ?></td>
            <td style="font-size: 0.85rem;"><?= esc($s['plant_name']) ?></td>
            <td class="text-center">
              <span class="badge bg-<?= $s['status'] == 'received' ? 'success' : 'warning' ?>" style="font-size: 0.65rem; white-space: nowrap;">
                <?= $s['status'] == 'received' ? 'Sudah Diterima' : 'Menunggu Penerimaan' ?>
              </span>
            </td>
            <td class="text-center">
              <div class="d-flex gap-1 justify-content-center flex-wrap">
                <?php if ($s['status'] == 'pending'): ?>
                <a href="<?= site_url('inventarisasi/shipping-produksi/terima/'.$s['id']) ?>" class="btn btn-sm btn-primary">
                  <i class="bi bi-check-circle"></i> Proses Penerimaan
                </a>
                <?php else: ?>
                <a href="<?= site_url('inventarisasi/shipping-produksi/resi/'.$s['id']) ?>" class="btn btn-sm btn-info" target="_blank">
                  <i class="bi bi-file-earmark-text"></i> Lihat Resi
                </a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#detail<?= $s['id'] ?>">
                  <i class="bi bi-eye"></i> Detail
                </button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>

    <?php if (empty($shipping)): ?>
    <div class="text-center py-5">
      <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
      <h5 class="text-muted">Tidak ada barang dari produksi</h5>
      <p class="text-muted">Belum ada pengiriman barang dari plant produksi.</p>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Detail Shipping -->
<?php foreach($shipping as $s): ?>
<?php if($s['status'] == 'received'): ?>
<div class="modal fade" id="detail<?= $s['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Penerimaan: <?= esc($s['nama_barang']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <h6>Info Pengiriman</h6>
            <?php 
              $biayaLayanan = $s['biaya_layanan'] ?? 0;
              $hargaBeli = $s['hpp'] + $biayaLayanan;
            ?>
            <table class="table table-sm table-borderless">
              <tr><th>Barang:</th><td><?= esc($s['nama_barang']) ?></td></tr>
              <tr><th>Qty:</th><td><strong><?= (int)$s['qty'] ?> unit</strong></td></tr>
              <tr><th>HPP per Unit:</th><td>Rp <?= number_format($s['hpp'], 0, ',', '.') ?></td></tr>
              <?php if ($biayaLayanan > 0): ?>
              <tr><th>Biaya Layanan:</th><td>Rp <?= number_format($biayaLayanan, 0, ',', '.') ?></td></tr>
              <?php endif; ?>
              <tr><th>Harga Beli:</th><td><strong>Rp <?= number_format($hargaBeli, 0, ',', '.') ?></strong></td></tr>
              <tr><th>Total Nilai:</th><td><strong>Rp <?= number_format($s['qty'] * $hargaBeli, 0, ',', '.') ?></strong></td></tr>
              <tr><th>Dari Plant:</th><td><?= esc($s['plant_name']) ?></td></tr>
              <tr><th>Tanggal Kirim:</th><td><?= date('d/m/Y H:i', strtotime($s['tanggal_kirim'])) ?></td></tr>
              <tr><th>Tanggal Terima:</th><td><?= date('d/m/Y H:i', strtotime($s['tanggal_terima'])) ?></td></tr>
            </table>
          </div>
          <div class="col-md-6">
            <h6>Info Master Data</h6>
            <table class="table table-sm table-borderless">
              <tr><th>MSKU:</th><td><code><?= esc($s['msku'] ?: '-') ?></code></td></tr>
              <tr><th>SKU:</th><td><code><?= esc($s['sku'] ?: '-') ?></code></td></tr>
              <tr><th>Status:</th><td><span class="badge bg-success">Sudah Dibuat</span></td></tr>
            </table>
            <div class="alert alert-success mt-2">
              <small>Master data dan pembelian telah otomatis dibuat dengan supplier Casandra.</small>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
<?php endforeach; ?>

<?= $this->endSection() ?>