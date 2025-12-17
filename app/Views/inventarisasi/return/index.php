<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Manajemen Retur</h4>
  <a href="<?= site_url('/inventarisasi/return/create') ?>" class="btn btn-primary">
    <i class="bi bi-plus-circle"></i> Buat Retur Baru
  </a>
</div>

<?php if (session()->getFlashdata('warning')): ?>
  <div class="alert alert-warning"><?= session()->getFlashdata('warning') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<!-- FORM SINKRONISASI REFUND WOO -->
<div class="card shadow-sm mb-4">
  <div class="card-header fw-bold">Sinkronisasi Refund WooCommerce</div>
  <div class="card-body">
    <form id="formRefundWoo" method="post" action="<?= site_url('/inventarisasi/return/sinkronRefundWoo') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="branch_id" value="<?= session('branch_filter') ?? session('user.branch_id') ?>">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label small text-muted">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <button class="btn btn-warning w-100">
            <i class="bi bi-arrow-return-left"></i> Sinkron Refund Woo
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Filter -->
<div class="card mb-3 shadow-sm">
  <div class="card-body">
    <form method="get" id="formFilter" class="row g-3 align-items-end">
      <div class="col-md-3">
        <label class="form-label small text-muted">Tanggal Awal</label>
        <input type="date" name="tanggal_awal" value="<?= esc($filter['tanggal_awal']??'') ?>" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label small text-muted">Tanggal Akhir</label>
        <input type="date" name="tanggal_akhir" value="<?= esc($filter['tanggal_akhir']??'') ?>" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label small text-muted">Status</label>
        <select name="status" class="form-select">
          <option value="">Semua</option>
          <option value="pending"   <?= ($filter['status']??'')=='pending'?'selected':'' ?>>Pending</option>
          <option value="disetujui" <?= ($filter['status']??'')=='disetujui'?'selected':'' ?>>Disetujui</option>
          <option value="ditolak"   <?= ($filter['status']??'')=='ditolak'?'selected':'' ?>>Ditolak</option>
          <option value="dibatalkan" <?= ($filter['status']??'')=='dibatalkan'?'selected':'' ?>>Dibatalkan</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label small text-muted">Cari</label>
        <input type="text" name="keyword" value="<?= esc($filter['keyword']??'') ?>" class="form-control" placeholder="No Retur / Nama Konsumen">
      </div>
      <div class="col-auto d-flex gap-2">
        <button type="submit" class="btn btn-outline-primary">
          <i class="bi bi-filter"></i> Terapkan
        </button>
        <button type="button" class="btn btn-outline-secondary" id="btnResetFilter">
          <i class="bi bi-arrow-counterclockwise"></i> Reset
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Tabel Retur -->
<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-bordered table-hover m-0 align-middle">
        <thead class="table-dark">
          <tr class="text-center">
            <th>No. Retur</th>
            <th>Tanggal</th>
            <th>Konsumen</th>
            <th>Alasan</th>
            <th>Total Qty</th>
            <th>Total Nilai</th>
            <th>Status</th>
            <th>Barang Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($returns)): ?>
            <tr>
              <td colspan="9" class="text-center text-muted">Belum ada data retur</td>
            </tr>
          <?php else: ?>
            <?php foreach($returns as $return): ?>
            <tr>
              <td>
                <strong><?= esc($return['no_retur']) ?></strong>
                <?php if ($return['creator_name']): ?>
                  <br><small class="text-muted">Oleh: <?= esc($return['creator_name']) ?></small>
                <?php endif; ?>
              </td>
              <td><?= esc($return['tanggal']) ?></td>
              <td>
                <strong><?= esc($return['customer_name']) ?></strong>
                <?php if ($return['customer_phone']): ?>
                  <br><small class="text-muted"><?= esc($return['customer_phone']) ?></small>
                <?php endif; ?>
              </td>
              <td>
                <?php
                $alasanLabels = [
                  'rusak' => 'Rusak',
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
              </td>
              <td class="text-end">
                <span class="badge bg-info">
                  <?= number_format($return['total_qty'], 0, ',', '.') ?> pcs
                </span>
              </td>
              <td class="text-end">
                <strong>Rp <?= number_format($return['total_value'], 0, ',', '.') ?></strong>
              </td>
              <td>
                <?php if($return['status_verifikasi']=='pending'): ?>
                  <span class="badge bg-warning">Pending</span>
                <?php elseif($return['status_verifikasi']=='disetujui'): ?>
                  <span class="badge bg-success">Disetujui</span>
                  <?php if ($return['verified_by']): ?>
                    <br><small class="text-muted"><?= esc($return['verified_by']) ?></small>
                  <?php endif; ?>
                <?php elseif($return['status_verifikasi']=='dibatalkan'): ?>
                  <span class="badge bg-dark">Dibatalkan</span>
                  <?php if ($return['verified_by']): ?>
                    <br><small class="text-muted"><?= esc($return['verified_by']) ?></small>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="badge bg-danger">Ditolak</span>
                  <?php if ($return['verified_by']): ?>
                    <br><small class="text-muted"><?= esc($return['verified_by']) ?></small>
                  <?php endif; ?>
                <?php endif; ?>
              </td>
              <td>
                <?php if($return['status_barang']=='pending'): ?>
                  <span class="badge bg-secondary">-</span>
                <?php elseif($return['status_barang']=='dijual_kembali'): ?>
                  <span class="badge bg-success">Dijual Kembali</span>
                <?php elseif($return['status_barang']=='rusak'): ?>
                  <span class="badge bg-warning">Rusak</span>
                <?php elseif($return['status_barang']=='ditukar'): ?>
                  <span class="badge bg-info">Ditukar</span>
                <?php endif; ?>
              </td>
              <td class="text-nowrap">
                <a href="<?= site_url('/inventarisasi/return/show/'.$return['id']) ?>" class="btn btn-sm btn-info">
                  <i class="bi bi-eye"></i>
                </a>

                <?php if ($canVerify && $return['status_verifikasi'] === 'pending'): ?>
                  <a href="<?= site_url('/inventarisasi/return/approve/'.$return['id']) ?>" class="btn btn-sm btn-success">
                    <i class="bi bi-check2"></i>
                  </a>
                  <a href="<?= site_url('/inventarisasi/return/reject/'.$return['id']) ?>"
                     class="btn btn-sm btn-secondary"
                     onclick="return confirm('Tolak retur ini?')">
                    <i class="bi bi-x-circle"></i>
                  </a>
                <?php endif; ?>

                <?php if ($return['status_verifikasi'] === 'pending'): ?>
                  <a href="<?= site_url('/inventarisasi/return/delete/'.$return['id']) ?>"
                     class="btn btn-sm btn-danger"
                     onclick="return confirm('Hapus retur ini?')">
                    <i class="bi bi-trash"></i>
                  </a>
                <?php endif; ?>

                <?php if ($canVerify && $return['status_verifikasi'] === 'disetujui'): ?>
                  <button type="button" class="btn btn-sm btn-warning" 
                          onclick="confirmCancel(<?= $return['id'] ?>)">
                    <i class="bi bi-x-octagon"></i> Batal
                  </button>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php if ($totalItems > 0): ?>
  <div class="card-footer">
    <?php if (isset($pager)): ?>
      <?= $pager->links('return', 'custom') ?>
    <?php endif; ?>
    <div class="float-end small text-muted">
      Total: <?= $totalItems ?> data
    </div>
  </div>
  <?php endif; ?>
</div>

<script>
// Reset filter
document.getElementById('btnResetFilter').addEventListener('click', function() {
  document.querySelectorAll('input[name="tanggal_awal"], input[name="tanggal_akhir"], select[name="status"], input[name="keyword"]').forEach(el => {
    el.value = '';
  });
  document.getElementById('formFilter').submit();
});

// ===== Sinkron Refund Woo =====
document.getElementById("formRefundWoo")?.addEventListener("submit", async function(e){
  e.preventDefault();
  const formData = new FormData(this);
  const modalContent = document.getElementById("refundWooContent");

  // Create modal if it doesn't exist
  let modal = document.getElementById("modalRefundWoo");
  if (!modal) {
    modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.id = 'modalRefundWoo';
    modal.innerHTML = `
      <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Preview Sinkronisasi Refund WooCommerce</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div id="refundWooContent" class="text-center text-muted">Pilih tanggal dan klik Sinkron Refund Woo untuk memuat data...</div>
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(modal);
  }

  const content = document.getElementById("refundWooContent");
  if (!content) return;

  if (!formData.get('tanggal')) {
      alert('Pilih tanggal terlebih dahulu!');
      return;
  }

  content.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"></div><br>Memuat refund dari WooCommerce...</div>';
  new bootstrap.Modal(modal).show();

  try {
    const res = await fetch(this.action, {
        method: "POST",
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    });

    if (!res.ok) {
        throw new Error(`HTTP error! status: ${res.status}`);
    }

    const data = await res.json();
    if (data.html) {
        content.innerHTML = data.html;
    } else {
        throw new Error('No data received');
    }
  } catch(err){
    console.error('Refund Woo sync error:', err);
    content.innerHTML = `<div class="alert alert-danger">Gagal ambil refund WooCommerce: ${err.message}</div>`;
  }
});

// Fungsi konfirmasi pembatalan retur
function confirmCancel(returnId) {
  if (confirm('PERHATIAN: Pembatalan retur akan MENGURANGI stok barang yang sebelumnya sudah ditambahkan.\\n\\nJika stok tidak cukup, stok akan menjadi negatif (minus).\\n\\nYakin ingin membatalkan retur ini?')) {
    window.location.href = '<?= site_url('/inventarisasi/return/cancel/') ?>' + returnId;
  }
}
</script>

<?= $this->endSection() ?>