<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="mb-1 text-success">
      <i class="bi bi-clock-history me-2"></i>Riwayat Penerimaan Barang dari Produksi
    </h3>
    <p class="text-muted mb-0 small">Daftar barang yang sudah diterima dari plant produksi</p>
  </div>
  <div class="d-flex gap-2 align-items-center">
    <a href="<?= site_url('inventarisasi/shipping-produksi') ?>" class="btn btn-primary">
      <i class="bi bi-box-arrow-in-down me-1"></i> Penerimaan Baru
    </a>
    <div class="badge bg-success fs-6 px-3 py-2">
      <i class="bi bi-building me-1"></i> Branch: <?= esc(session('branch_name')) ?>
    </div>
  </div>
</div>

<style>
  #tableRiwayat {
    border: 2px solid #198754 !important;
  }
  
  #tableRiwayat thead th {
    background-color: #198754 !important;
    color: white !important;
    border: 1px solid #146c43 !important;
    font-weight: 600;
    font-size: 0.875rem;
    padding: 12px 8px;
    vertical-align: middle;
  }
  
  #tableRiwayat tbody td {
    border: 1px solid #dee2e6 !important;
    padding: 10px 8px;
    vertical-align: middle;
  }
  
  #tableRiwayat tbody tr:hover {
    background-color: #d1e7dd !important;
  }
  
  #tableRiwayat tbody tr:nth-child(even) {
    background-color: #f8f9fa;
  }
  
  .dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.375rem 0.75rem !important;
    margin: 0 2px !important;
    border-radius: 0.25rem !important;
    border: 1px solid #198754 !important;
    background: white !important;
    color: #198754 !important;
  }
  
  .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: #198754 !important;
    color: white !important;
  }
  
  .dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #198754 !important;
    color: white !important;
    border-color: #198754 !important;
  }
  
  .dataTables_wrapper .dataTables_length select,
  .dataTables_wrapper .dataTables_filter input {
    border: 1px solid #198754 !important;
    border-radius: 0.25rem !important;
    padding: 0.375rem 0.75rem !important;
  }
  
  .dataTables_wrapper .dataTables_info {
    padding-top: 1rem !important;
    font-size: 0.875rem;
    color: #198754;
    font-weight: 500;
  }
</style>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle" id="tableRiwayat">
        <thead class="table-success">
          <tr class="text-center">
            <th width="40">No.</th>
            <th width="200">Nama Barang</th>
            <th width="60">Qty</th>
            <th width="100">HPP/Unit</th>
            <th width="110">Biaya Layanan</th>
            <th width="100">Harga Beli</th>
            <th width="110">Total Nilai</th>
            <th width="115">Tanggal Kirim</th>
            <th width="115">Tanggal Terima</th>
            <th width="100">Dari Plant</th>
            <th width="100">Diterima Oleh</th>
            <th width="110">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($shipping)): ?>
          <tr>
            <td colspan="12" class="text-center py-5">
              <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
              <h5 class="text-muted">Belum ada riwayat penerimaan</h5>
              <p class="text-muted">Riwayat akan muncul setelah barang dari produksi diterima.</p>
            </td>
          </tr>
          <?php else: ?>
            <?php foreach($shipping as $i => $s): ?>
            <?php 
              $biayaLayanan = $s['biaya_layanan'] ?? 0;
              $hargaBeli = $s['hpp'] + $biayaLayanan;
            ?>
            <tr>
              <td class="text-center" style="font-size: 0.875rem;"><?= $i + 1 ?></td>
              <td style="font-size: 0.875rem;">
                <strong class="text-dark"><?= esc($s['nama_barang']) ?></strong>
                <br><small class="text-muted" style="font-size: 0.75rem;">MSKU: <?= esc($s['msku'] ?: '-') ?> | SKU: <?= esc($s['sku'] ?: '-') ?></small>
              </td>
              <td class="text-center" style="font-size: 0.875rem;">
                <span class="badge bg-primary"><?= (int)$s['qty'] ?></span>
              </td>
              <td class="text-end" style="font-size: 0.875rem; white-space: nowrap;">Rp <?= number_format($s['hpp'], 0, ',', '.') ?></td>
              <td class="text-end" style="font-size: 0.875rem; white-space: nowrap;">
                <?php if ($biayaLayanan > 0): ?>
                  Rp <?= number_format($biayaLayanan, 0, ',', '.') ?>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td class="text-end" style="font-size: 0.875rem; white-space: nowrap;">
                <strong class="text-success">Rp <?= number_format($hargaBeli, 0, ',', '.') ?></strong>
              </td>
              <td class="text-end" style="font-size: 0.875rem; white-space: nowrap;">
                <strong class="text-success">Rp <?= number_format($s['qty'] * $hargaBeli, 0, ',', '.') ?></strong>
              </td>
              <td class="text-center" style="font-size: 0.8rem; white-space: nowrap;"><?= date('d/m/Y H:i', strtotime($s['tanggal_kirim'])) ?></td>
              <td class="text-center" style="font-size: 0.8rem; white-space: nowrap;">
                <strong class="text-success"><?= date('d/m/Y H:i', strtotime($s['tanggal_terima'])) ?></strong>
              </td>
              <td style="font-size: 0.875rem;"><?= esc($s['plant_name']) ?></td>
              <td style="font-size: 0.875rem;"><?= esc($s['user_terima'] ?: '-') ?></td>
              <td class="text-center" style="white-space: nowrap;">
                <div class="btn-group" role="group">
                  <a href="<?= site_url('inventarisasi/shipping-produksi/resi/'.$s['id']) ?>" class="btn btn-success btn-sm" target="_blank" title="Lihat Resi">
                    <i class="bi bi-file-earmark-text"></i>
                  </a>
                  <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#detail<?= $s['id'] ?>" title="Detail">
                    <i class="bi bi-info-circle"></i>
                  </button>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Detail -->
<?php if (!empty($shipping)): ?>
<?php foreach($shipping as $s): ?>
<div class="modal fade" id="detail<?= $s['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Detail Penerimaan: <?= esc($s['nama_barang']) ?></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <h6 class="text-success">Info Pengiriman</h6>
            <?php 
              $biayaLayanan = $s['biaya_layanan'] ?? 0;
              $hargaBeli = $s['hpp'] + $biayaLayanan;
            ?>
            <table class="table table-sm table-borderless">
              <tr><th width="40%">Barang:</th><td><?= esc($s['nama_barang']) ?></td></tr>
              <tr><th>Qty:</th><td><strong><?= (int)$s['qty'] ?> unit</strong></td></tr>
              <tr><th>HPP per Unit:</th><td>Rp <?= number_format($s['hpp'], 0, ',', '.') ?></td></tr>
              <?php if ($biayaLayanan > 0): ?>
              <tr><th>Biaya Layanan:</th><td>Rp <?= number_format($biayaLayanan, 0, ',', '.') ?></td></tr>
              <?php endif; ?>
              <tr><th>Harga Beli:</th><td><strong class="text-success">Rp <?= number_format($hargaBeli, 0, ',', '.') ?></strong></td></tr>
              <tr><th>Total Nilai:</th><td><strong class="text-success">Rp <?= number_format($s['qty'] * $hargaBeli, 0, ',', '.') ?></strong></td></tr>
            </table>
          </div>
          <div class="col-md-6">
            <h6 class="text-success">Info Penerimaan</h6>
            <table class="table table-sm table-borderless">
              <tr><th width="40%">MSKU:</th><td><code><?= esc($s['msku'] ?: '-') ?></code></td></tr>
              <tr><th>SKU:</th><td><code><?= esc($s['sku'] ?: '-') ?></code></td></tr>
              <tr><th>Dari Plant:</th><td><?= esc($s['plant_name']) ?></td></tr>
              <tr><th>Dikirim Oleh:</th><td><?= esc($s['user_kirim'] ?: '-') ?></td></tr>
              <tr><th>Tanggal Kirim:</th><td><?= date('d/m/Y H:i', strtotime($s['tanggal_kirim'])) ?></td></tr>
              <tr><th>Diterima Oleh:</th><td><strong><?= esc($s['user_terima'] ?: '-') ?></strong></td></tr>
              <tr><th>Tanggal Terima:</th><td><strong class="text-success"><?= date('d/m/Y H:i', strtotime($s['tanggal_terima'])) ?></strong></td></tr>
            </table>
          </div>
        </div>
        <div class="alert alert-success mt-3">
          <strong><i class="bi bi-check-circle"></i> Status:</strong> Barang telah diterima dan master data serta pembelian telah dibuat dengan supplier <strong>Casandra</strong>.
        </div>
      </div>
      <div class="modal-footer">
        <a href="<?= site_url('inventarisasi/shipping-produksi/resi/'.$s['id']) ?>" class="btn btn-success" target="_blank">
          <i class="bi bi-file-earmark-text"></i> Cetak Resi
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<script>
<?php if (!empty($shipping)): ?>
$(document).ready(function() {
    if ($.fn.DataTable) {
        $('#tableRiwayat').DataTable({
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            order: [[8, 'desc']], // Sort by tanggal terima desc
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json',
                lengthMenu: "Tampilkan _MENU_ entri",
                search: "Cari:",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 entri",
                infoFiltered: "(disaring dari _MAX_ total entri)",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                },
                zeroRecords: "Tidak ada data yang cocok",
                emptyTable: "Tidak ada data tersedia"
            },
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                 '<"row"<"col-sm-12"tr>>' +
                 '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            columnDefs: [
                { orderable: false, targets: [11] }, // Disable sorting on Aksi column
                { className: "text-center", targets: [0, 2, 7, 8, 11] }
            ],
            drawCallback: function() {
                // Ensure pagination buttons have proper styling
                $('.dataTables_paginate .paginate_button').addClass('btn-sm');
            }
        });
    }
});
<?php endif; ?>
</script>

<?= $this->endSection() ?>
