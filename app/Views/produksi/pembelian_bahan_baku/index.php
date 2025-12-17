<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row mb-4">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h4 class="mb-0">Data Pembelian Bahan Baku</h4>
        <p class="text-muted mb-0">Kelola pembelian bahan baku untuk produksi</p>
      </div>
      <div class="d-flex gap-2">
        <a href="<?= site_url('produksi/pembelian-bahan-baku/create') ?>" class="btn btn-primary">
          <i class="bi bi-plus-circle me-2"></i>Tambah Pembelian
        </a>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover">
      <thead class="table-primary">
        <tr class="text-center">
          <th width="60">No.</th>
          <th>Tanggal</th>
          <th>Supplier</th>
          <th>Total</th>
          <th>Status</th>
          <th width="180">Aksi</th>
        </tr>
      </thead>
        <tbody>
          <?php foreach($pembelian as $i => $p): ?>
          <tr>
            <td class="text-center"><?= $i + 1 ?></td>
            <td><?= date('d/m/Y', strtotime($p['tanggal'])) ?></td>
            <td><?= esc($p['nama_supplier'] ?? '-') ?></td>
            <td class="text-end">Rp <?= number_format($p['total'], 0, ',', '.') ?></td>
            <td class="text-center">
              <span class="badge bg-<?= $p['status_verifikasi'] == 'approved' ? 'success' : 'warning' ?>">
                <?= ucfirst($p['status_verifikasi']) ?>
              </span>
            </td>
            <td class="text-center">
              <div class="btn-group" role="group">
                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#detail<?= $p['id'] ?>">
                  <i class="bi bi-eye"></i>
                </button>
                <?php if($p['status_verifikasi'] == 'pending'): ?>
                  <a href="<?= site_url('produksi/pembelian-bahan-baku/verifikasi/'.$p['id']) ?>"
                     class="btn btn-sm btn-outline-success"
                     onclick="return confirm('Apakah Anda yakin ingin memverifikasi pembelian ini?')">
                    <i class="bi bi-check-circle"></i>
                  </a>
                <?php endif; ?>
                <?php if(in_array(session('user.role'), ['admin','owner'])): ?>
                  <a href="<?= site_url('produksi/pembelian-bahan-baku/delete/'.$p['id']) ?>"
                     class="btn btn-sm btn-outline-danger"
                     onclick="return confirm('Apakah Anda yakin ingin menghapus pembelian ini?')">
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

<!-- Modal Detail Pembelian -->
<?php foreach($pembelian as $p): ?>
<div class="modal fade" id="detail<?= $p['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Pembelian #<?= $p['id'] ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row mb-3">
          <div class="col-md-6">
            <table class="table table-sm table-borderless">
              <tr><th class="w-40">Tanggal:</th><td><?= date('d/m/Y', strtotime($p['tanggal'])) ?></td></tr>
              <tr><th>Supplier:</th><td><?= esc($p['nama_supplier'] ?? 'Tidak ada') ?></td></tr>
              <tr><th>Status:</th><td><span class="badge bg-<?= $p['status_verifikasi'] == 'approved' ? 'success' : 'warning' ?>"><?= ucfirst($p['status_verifikasi']) ?></span></td></tr>
            </table>
          </div>
          <div class="col-md-6">
            <table class="table table-sm table-borderless">
              <tr><th class="w-40">Total:</th><td class="fw-bold text-primary">Rp <?= number_format($p['total'], 0, ',', '.') ?></td></tr>
              <tr><th>Dibuat Oleh:</th><td><?= esc($p['username'] ?? '-') ?></td></tr>
              <tr><th>Diverifikasi:</th><td><?= $p['tanggal_verifikasi'] ? date('d/m/Y H:i', strtotime($p['tanggal_verifikasi'])) : '-' ?></td></tr>
            </table>
          </div>
        </div>

        <h6>Detail Bahan Baku:</h6>
        <?php
        $pembelianModel = new \App\Models\PembelianBahanBakuModel();
        $details = $pembelianModel->getPembelianDetail($p['id']);
        ?>
        <div class="table-responsive">
          <table class="table table-sm table-bordered">
            <thead>
              <tr>
                <th>Bahan Baku</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($details)): ?>
                <?php foreach($details as $detail): ?>
                <tr>
                  <td><?= esc($detail['nama'] ?? 'Unknown') ?> (<?= esc($detail['kode'] ?? '-') ?>)</td>
                  <td class="text-center"><?= number_format($detail['qty'], 0, ',', '.') ?></td>
                  <td class="text-end">Rp <?= number_format($detail['harga'], 0, ',', '.') ?></td>
                  <td class="text-end">Rp <?= number_format($detail['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
              <tr>
                <td colspan="4" class="text-center text-muted">Tidak ada detail bahan baku</td>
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