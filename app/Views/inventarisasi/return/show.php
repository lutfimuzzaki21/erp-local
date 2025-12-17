<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Detail Retur: <?= esc($return['no_retur']) ?></h4>
  <div>
    <a href="<?= site_url('/inventarisasi/return') ?>" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <?php if ($canVerify && $return['status_verifikasi'] === 'pending'): ?>
      <a href="<?= site_url('/inventarisasi/return/approve/'.$return['id']) ?>" class="btn btn-success">
        <i class="bi bi-check2"></i> Verifikasi
      </a>
    <?php endif; ?>
  </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<!-- Return Header Info -->
<div class="card shadow-sm mb-4">
  <div class="card-header fw-bold">Informasi Retur</div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-3">
        <strong>No. Retur:</strong><br>
        <?= esc($return['no_retur']) ?>
      </div>
      <div class="col-md-3">
        <strong>Tanggal:</strong><br>
        <?= esc($return['tanggal']) ?>
      </div>
      <div class="col-md-3">
        <strong>Konsumen:</strong><br>
        <strong><?= esc($return['customer_name']) ?></strong>
        <?php if ($return['customer_phone']): ?>
          <br><small class="text-muted"><?= esc($return['customer_phone']) ?></small>
        <?php endif; ?>
      </div>
      <div class="col-md-3">
        <strong>Status:</strong><br>
        <?php if($return['status_verifikasi']=='pending'): ?>
          <span class="badge bg-warning">Pending</span>
        <?php elseif($return['status_verifikasi']=='disetujui'): ?>
          <span class="badge bg-success">Disetujui</span>
        <?php else: ?>
          <span class="badge bg-danger">Ditolak</span>
        <?php endif; ?>
      </div>
    </div>

    <div class="row g-3 mt-2">
      <div class="col-md-6">
        <strong>Alasan Retur:</strong><br>
        <?php
        $alasanLabels = [
          'rusak' => 'Barang Rusak',
          'salah_ukuran' => 'Salah Ukuran',
          'salah_warna' => 'Salah Warna',
          'tidak_suka' => 'Tidak Suka',
          'lainnya' => 'Lainnya'
        ];
        echo esc($alasanLabels[$return['alasan_retur']] ?? $return['alasan_retur']);
        if ($return['alasan_retur'] === 'lainnya' && $return['alasan_lainnya']) {
          echo '<br><small class="text-muted">' . esc($return['alasan_lainnya']) . '</small>';
        }
        ?>
      </div>
      <?php if ($return['status_barang'] !== 'pending'): ?>
      <div class="col-md-6">
        <strong>Status Barang:</strong><br>
        <?php if($return['status_barang']=='dijual_kembali'): ?>
          <span class="badge bg-success">Dijual Kembali</span>
        <?php elseif($return['status_barang']=='rusak'): ?>
          <span class="badge bg-warning">Rusak</span>
        <?php elseif($return['status_barang']=='ditukar'): ?>
          <span class="badge bg-info">Ditukar</span>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>

    <?php if ($return['catatan']): ?>
    <div class="mt-3">
      <strong>Catatan:</strong><br>
      <?= nl2br(esc($return['catatan'])) ?>
    </div>
    <?php endif; ?>

    <?php if ($return['verified_by']): ?>
    <div class="mt-3">
      <strong>Diverifikasi Oleh:</strong><br>
      <?= esc($return['verified_by']) ?>
      <?php if ($return['verified_at']): ?>
        <br><small class="text-muted">Pada: <?= esc($return['verified_at']) ?></small>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Return Items -->
<div class="card shadow-sm">
  <div class="card-header fw-bold">Barang yang Diretur</div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-bordered m-0">
        <thead class="table-dark">
          <tr class="text-center">
            <th>SKU</th>
            <th>Nama Barang</th>
            <th>Qty Retur</th>
            <th>Harga Satuan</th>
            <th>Subtotal</th>
            <th>Penukaran</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($return['details'])): ?>
            <tr>
              <td colspan="7" class="text-center text-muted">Tidak ada detail barang</td>
            </tr>
          <?php else: ?>
            <?php foreach($return['details'] as $detail): ?>
            <tr>
              <td><?= esc($detail['sku'] ?? '-') ?></td>
              <td>
                <strong><?= esc($detail['barang_nama'] ?? '-') ?></strong>
              </td>
              <td class="text-end">
                <span class="badge bg-info">
                  <?= number_format($detail['qty_return'], 0, ',', '.') ?> pcs
                </span>
              </td>
              <td class="text-end">
                Rp <?= number_format($detail['harga_satuan'], 0, ',', '.') ?>
              </td>
              <td class="text-end">
                <strong>Rp <?= number_format($detail['subtotal'], 0, ',', '.') ?></strong>
              </td>
              <td>
                <?php if ($detail['is_exchange']): ?>
                  <div class="text-success">
                    <i class="bi bi-arrow-left-right"></i>
                    Tukar dengan:<br>
                    <strong><?= esc($detail['exchange_barang_nama'] ?? '-') ?></strong>
                    <?php if ($detail['exchange_barang_sku']): ?>
                      <br><small class="text-muted">SKU: <?= esc($detail['exchange_barang_sku']) ?></small>
                    <?php endif; ?>
                    <br><small>Qty: <?= number_format($detail['exchange_qty'], 0, ',', '.') ?> pcs</small>
                  </div>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($detail['keterangan']): ?>
                  <?= nl2br(esc($detail['keterangan'])) ?>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
        <?php if (!empty($return['details'])): ?>
        <tfoot class="table-dark">
          <tr>
            <th colspan="4" class="text-end">TOTAL</th>
            <th class="text-end">
              Rp <?= number_format(array_sum(array_column($return['details'], 'subtotal')), 0, ',', '.') ?>
            </th>
            <th colspan="2"></th>
          </tr>
        </tfoot>
        <?php endif; ?>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>