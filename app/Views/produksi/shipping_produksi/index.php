<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Pengiriman Produksi Ke Branch</h4>
  <div class="d-flex gap-2">
    <a href="<?= site_url('produksi/shipping-produksi/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Kirim Barang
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
            <th width="80">Qty</th>
            <th width="120">Tanggal Kirim</th>
            <th width="120">Tanggal Terima</th>
            <th>Branch Tujuan</th>
            <th width="100">Status</th>
            <th width="150">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($shipping as $i => $s): ?>
          <tr>
            <td class="text-center" style="font-size: 0.85rem; white-space: nowrap;"><?= $i + 1 ?></td>
            <td style="font-size: 0.85rem;">
              <?= esc($s['nama_barang']) ?>
              <br><small class="text-muted">Dari: <?= esc($s['plant_name']) ?></small>
            </td>
            <td class="text-center" style="font-size: 0.85rem; white-space: nowrap;">
              <strong><?= (int)$s['qty'] ?></strong>
            </td>
            <td style="font-size: 0.85rem; white-space: nowrap;"><?= date('d/m/Y', strtotime($s['tanggal_kirim'])) ?></td>
            <td style="font-size: 0.85rem; white-space: nowrap;">
              <?= $s['tanggal_terima'] ? date('d/m/Y', strtotime($s['tanggal_terima'])) : '-' ?>
            </td>
            <td style="font-size: 0.85rem;"><?= esc($s['branch_name']) ?></td>
            <td class="text-center">
              <span class="badge bg-<?= $s['status'] == 'received' ? 'success' : ($s['status'] == 'pending' ? 'warning' : 'secondary') ?>" style="font-size: 0.65rem; white-space: nowrap;">
                <?= $s['status'] == 'received' ? 'Diterima' : ($s['status'] == 'pending' ? 'Dalam Perjalanan' : 'Dibatalkan') ?>
              </span>
            </td>
            <td class="text-center">
              <div class="d-flex gap-1 justify-content-center flex-wrap">
                <a href="<?= site_url('produksi/shipping-produksi/resi/'.$s['id']) ?>" 
                   class="btn btn-sm btn-info text-white" 
                   title="Lihat Resi" 
                   target="_blank">
                  <i class="bi bi-receipt"></i>
                </a>
                <?php if ($s['status'] == 'pending'): ?>
                <a href="<?= site_url('produksi/shipping-produksi/cancel/'.$s['id']) ?>" 
                   class="btn btn-sm btn-danger" 
                   title="Batalkan Pengiriman"
                   onclick="return confirm('Apakah Anda yakin ingin membatalkan pengiriman ini?')">
                  <i class="bi bi-x-circle"></i>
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

<?= $this->endSection() ?>