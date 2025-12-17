<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Verifikasi Retur: <?= esc($return['no_retur']) ?></h4>
  <a href="<?= site_url('/inventarisasi/return/show/'.$return['id']) ?>" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<!-- Return Summary -->
<div class="card shadow-sm mb-4">
  <div class="card-header fw-bold">Ringkasan Retur</div>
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
        <strong>Total Nilai:</strong><br>
        <strong class="text-primary">Rp <?= number_format(array_sum(array_column($return['details'], 'subtotal')), 0, ',', '.') ?></strong>
      </div>
    </div>
  </div>
</div>

<!-- Approval Form -->
<div class="card shadow-sm mb-4">
  <div class="card-header fw-bold bg-warning text-dark">Form Verifikasi</div>
  <div class="card-body">
    <form method="post" action="<?= site_url('/inventarisasi/return/approve/'.$return['id']) ?>">
      <?= csrf_field() ?>

      <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>
        <strong>Petunjuk:</strong> Pilih status untuk barang yang diretur. Status ini akan mempengaruhi pengelolaan stok.
      </div>

      <div class="mb-3">
        <label class="form-label fw-bold">Status Barang yang Diretur</label>
        <div class="row g-3">
          <div class="col-md-4">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="status_barang" id="status_dijual_kembali" value="dijual_kembali" required>
              <label class="form-check-label" for="status_dijual_kembali">
                <strong>Dijual Kembali</strong>
                <br><small class="text-muted">Barang akan dikembalikan ke stok untuk dijual kembali</small>
              </label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="status_barang" id="status_rusak" value="rusak">
              <label class="form-check-label" for="status_rusak">
                <strong>Rusak</strong>
                <br><small class="text-muted">Barang dianggap rusak, stok tetap tetapi dicatat</small>
              </label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="status_barang" id="status_ditukar" value="ditukar">
              <label class="form-check-label" for="status_ditukar">
                <strong>Ditukar</strong>
                <br><small class="text-muted">Barang akan ditukar dengan barang lain</small>
              </label>
            </div>
          </div>
        </div>
      </div>

      <div class="mb-3">
        <label for="catatan" class="form-label fw-bold">Catatan Verifikasi (Opsional)</label>
        <textarea class="form-control" id="catatan" name="catatan" rows="3"
                  placeholder="Tambahkan catatan mengenai verifikasi ini..."></textarea>
      </div>

      <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle"></i>
        <strong>Peringatan:</strong>
        <ul class="mb-0 mt-2">
          <li>Setelah diverifikasi, status retur tidak dapat diubah lagi</li>
          <li>Stok akan disesuaikan berdasarkan status yang dipilih</li>
          <li>Pastikan data sudah benar sebelum menyetujui</li>
        </ul>
      </div>

      <div class="d-flex justify-content-end gap-2">
        <a href="<?= site_url('/inventarisasi/return/show/'.$return['id']) ?>" class="btn btn-secondary">
          <i class="bi bi-x-circle"></i> Batal
        </a>
        <button type="submit" class="btn btn-success">
          <i class="bi bi-check2-circle"></i> Setujui Retur
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Return Items Summary -->
<div class="card shadow-sm">
  <div class="card-header fw-bold">Detail Barang Retur</div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-bordered m-0">
        <thead class="table-light">
          <tr class="text-center">
            <th>SKU</th>
            <th>Nama Barang</th>
            <th>Qty Retur</th>
            <th>Harga Satuan</th>
            <th>Subtotal</th>
            <th>Penukaran</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($return['details'] as $detail): ?>
          <tr>
            <td><?= esc($detail['sku'] ?? '-') ?></td>
            <td>
              <strong><?= esc($detail['barang_nama'] ?? '-') ?></strong>
            </td>
            <td class="text-end">
              <span class="badge bg-danger">
                <i class="bi bi-arrow-left"></i> <?= number_format($detail['qty_return'], 0, ',', '.') ?> pcs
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
                <div class="text-info">
                  <i class="bi bi-arrow-left-right"></i>
                  Tukar dengan:<br>
                  <strong><?= esc($detail['exchange_barang_nama'] ?? '-') ?></strong>
                  <br><small>Qty: <?= number_format($detail['exchange_qty'], 0, ',', '.') ?> pcs</small>
                </div>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot class="table-dark">
          <tr>
            <th colspan="4" class="text-end">TOTAL</th>
            <th class="text-end">
              Rp <?= number_format(array_sum(array_column($return['details'], 'subtotal')), 0, ',', '.') ?>
            </th>
            <th></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>

<script>
// Auto-select "Dijual Kembali" as default
document.getElementById('status_dijual_kembali').checked = true;
</script>

<?= $this->endSection() ?>