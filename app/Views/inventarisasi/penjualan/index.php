<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Transaksi Penjualan</h4>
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

<!-- FORM SINKRONISASI WOO -->
<div class="card shadow-sm mb-4">
  <div class="card-header fw-bold">Sinkronisasi WooCommerce</div>
  <div class="card-body">
    <form id="formWoo" method="post" action="<?= site_url('/inventarisasi/penjualan/sinkronWoo') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="branch_id" value="<?= session('branch_filter') ?? session('user.branch_id') ?>">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label small text-muted">Tanggal</label>
          <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <button class="btn btn-info w-100">
            <i class="bi bi-download"></i> Sinkron Woo
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- FORM INPUT MANUAL -->
<div class="card shadow-sm mb-4">
  <div class="card-header fw-bold">
    <span>Input Penjualan (Keranjang / Pending)</span>
  </div>
  <div class="card-body">
    <form id="formManual" method="post" action="<?= site_url('/inventarisasi/penjualan/inputManualBatch') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="branch_id" value="<?= session('branch_filter') ?? session('user.branch_id') ?>">

      <!-- Header Info -->
      <div class="row g-3 mb-3">
        <div class="col-md-3">
          <label class="form-label small text-muted">Tanggal</label>
          <input type="date" name="tanggal"
                  value="<?= old('tanggal', date('Y-m-d')) ?>"
                  class="form-control" required>
        </div>
        <div class="col-md-3">
          <label class="form-label small text-muted">Order ID</label>
          <input type="text" name="order_id" id="order_id"
                  value="<?= old('order_id', $nextOrderId) ?>"
                  class="form-control" readonly>
        </div>
        <div class="col-md-3">
          <label class="form-label small text-muted">Sumber</label>
          <select name="sumber" id="sumber_select" class="form-control" required>
            <option value="Manual" <?= old('sumber')=='Manual'?'selected':'' ?>>Manual</option>
            <option value="TikTok" <?= old('sumber')=='TikTok'?'selected':'' ?>>TikTok</option>
            <option value="Shopee" <?= old('sumber')=='Shopee'?'selected':'' ?>>Shopee</option>
            <option value="Lazada" <?= old('sumber')=='Lazada'?'selected':'' ?>>Lazada</option>
          </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <button type="button" class="btn btn-success w-100" id="btnSaveAll">
            <i class="bi bi-save"></i> Simpan Semua
          </button>
        </div>
      </div>

      <!-- Items Table -->
      <div class="table-responsive">
        <table class="table table-bordered align-middle" id="inputTable">
          <thead class="table-dark">
            <tr class="text-center">
              <th style="width: 25%;">SKU / Nama Barang</th>
              <th style="width: 25%;">Nama Barang</th>
              <th style="width: 15%;">Harga Jual</th>
              <th style="width: 10%;">Qty</th>
              <th style="width: 10%;">Diskon</th>
              <th style="width: 10%;">Subtotal</th>
              <th style="width: 5%;">Aksi</th>
            </tr>
          </thead>
          <tbody id="inputTbody">
            <tr class="input-row">
              <td>
                <input list="barangList" name="items[0][sku]" class="form-control form-control-sm sku-input"
                       placeholder="Ketik SKU / Nama" required>
              </td>
              <td>
                <input type="text" name="items[0][nama_barang]" class="form-control form-control-sm nama-barang-input" readonly>
              </td>
              <td>
                <input type="number" name="items[0][harga_jual]" class="form-control form-control-sm harga-jual-input" required>
              </td>
              <td>
                <input type="number" name="items[0][qty]" class="form-control form-control-sm qty-input" value="1" min="1" required>
              </td>
              <td>
                <input type="number" name="items[0][diskon]" class="form-control form-control-sm diskon-input" value="0" min="0">
              </td>
              <td class="text-end subtotal-cell">0</td>
              <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger btnRemoveRow">
                  <i class="bi bi-x"></i>
                </button>
              </td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="7" class="text-center py-2">
                <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddItem">
                  <i class="bi bi-plus-circle"></i> Tambah Barang
                </button>
              </td>
            </tr>
            <tr>
              <th colspan="5" class="text-end">TOTAL</th>
              <th class="text-end" id="grandTotalInput">0</th>
              <th></th>
            </tr>
          </tfoot>
        </table>
      </div>

      <datalist id="barangList">
          <?php foreach($barang as $b): ?>
          <option value="<?= $b['sku'] ?>"
                  data-nama="<?= esc($b['nama_barang']) ?>"
                  data-harga="<?= $b['harga_jual'] ?>">
              <?= esc($b['nama_barang']) ?>
          </option>
          <?php endforeach ?>
      </datalist>
    </form>
  </div>
</div>

<!-- TABEL KERANJANG -->
<?php if (!empty($keranjang)): ?>
<div class="card shadow-sm mb-4">
  <div class="card-header fw-bold d-flex justify-content-between align-items-center">
    <span>Keranjang Penjualan</span>
    <div class="btn-group">
      <a href="<?= site_url('/inventarisasi/penjualan/hapusKeranjangSemua') ?>" class="btn btn-sm btn-danger"
         onclick="return confirm('Hapus semua item di keranjang?')"><i class="bi bi-trash"></i> Hapus Semua</a>
      <form id="formSimpanKeranjang" action="<?= site_url('/inventarisasi/penjualan/simpan') ?>" method="post" class="d-inline">
        <?= csrf_field() ?>
        <button type="button" id="btnSimpanKeranjang" class="btn btn-sm btn-success">
            <i class="bi bi-save"></i> Simpan
        </button>
      </form>
    </div>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-bordered m-0 align-middle">
        <thead class="table-dark text-center">
          <tr>
            <th>Tanggal</th>
            <th>Order ID</th>
            <th>SKU</th>
            <th>Nama Barang</th>
            <th>Harga Jual</th>
            <th>Qty</th>
            <th>Diskon</th>
            <th>Subtotal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $total=0; foreach($keranjang as $k): $total+=$k['subtotal']; ?>
          <tr>
            <td><?= esc($k['tanggal']) ?></td>
            <td><?= esc($k['order_id']??'-') ?></td>
            <td><?= esc($k['sku']) ?></td>
            <td><?= esc($k['nama_barang']) ?></td>
            <td class="text-end"><?= number_format($k['harga_jual'],0,',','.') ?></td>
            <td class="text-center">
                <input type="number" class="form-control form-control-sm text-center qty-input" 
                        value="<?= $k['qty'] ?>" min="1" 
                        data-id="<?= $k['id'] ?>" style="width:70px">
            </td>
            <td class="text-end">
                <input type="number" class="form-control form-control-sm text-end diskon-input"
                        value="<?= $k['diskon'] ?>" min="0"
                        data-id="<?= $k['id'] ?>" style="width:80px">
            </td>
            <td class="text-end subtotal-cell"><?= number_format($k['subtotal'],0,',','.') ?></td>
            <td class="text-center">
              <a href="<?= site_url('/inventarisasi/penjualan/hapusKeranjang/'.$k['id']) ?>" 
                 class="btn btn-sm btn-danger" onclick="return confirm('Hapus item ini?')">
                <i class="bi bi-trash"></i>
              </a>
            </td>
          </tr>
          <?php endforeach ?>
        </tbody>
        <tfoot>
          <tr>
            <th colspan="7" class="text-end">TOTAL</th>
            <th class="text-end" id="grandTotal"><?= number_format($total,0,',','.') ?></th>
            <th></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Filter Riwayat Penjualan -->
<div class="card mb-3 shadow-sm">
  <div class="card-body">
    <form method="get" id="formFilterPenjualan" class="row g-3 align-items-end">
      <!-- Periode -->
      <div class="col-md-3">
        <label class="form-label small text-muted">Tanggal Awal</label>
        <input type="date" name="tanggal_awal" value="<?= esc($filter['tanggal_awal']??'') ?>" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label small text-muted">Tanggal Akhir</label>
        <input type="date" name="tanggal_akhir" value="<?= esc($filter['tanggal_akhir']??'') ?>" class="form-control">
      </div>

      <!-- Sumber -->
      <div class="col-md-2">
        <label class="form-label small text-muted">Sumber</label>
        <select name="sumber" class="form-select">
          <option value="">Semua</option>
          <option value="Manual" <?= ($filter['sumber']??'')=='Manual'?'selected':'' ?>>Manual</option>
          <option value="WooCommerce" <?= ($filter['sumber']??'')=='WooCommerce'?'selected':'' ?>>WooCommerce</option>
          <option value="TikTok" <?= ($filter['sumber']??'')=='TikTok'?'selected':'' ?>>TikTok</option>
          <option value="Shopee" <?= ($filter['sumber']??'')=='Shopee'?'selected':'' ?>>Shopee</option>
          <option value="Lazada" <?= ($filter['sumber']??'')=='Lazada'?'selected':'' ?>>Lazada</option>
        </select>
      </div>

      <!-- Status Verifikasi -->
      <div class="col-md-2">
        <label class="form-label small text-muted">Status</label>
        <select name="verifikasi" class="form-select">
          <option value="">Semua</option>
          <option value="0" <?= ($filter['verifikasi']??'')==='0'?'selected':'' ?>>Pending</option>
          <option value="1" <?= ($filter['verifikasi']??'')==='1'?'selected':'' ?>>Terverifikasi</option>
        </select>
      </div>

      <!-- Order ID Search -->
      <div class="col-md-2">
        <label class="form-label small text-muted">Order ID</label>
        <input type="text" name="order_id" value="<?= esc($filter['order_id']??'') ?>" class="form-control" placeholder="Cari order...">
      </div>

      <div class="col-md-1">
        <label class="form-label small text-muted">&nbsp;</label>
        <button type="submit" class="btn btn-primary w-100">
          <i class="bi bi-filter"></i> Filter
        </button>
      </div>

      <div class="col-md-1">
        <label class="form-label small text-muted">&nbsp;</label>
        <a href="<?= site_url('/inventarisasi/penjualan') ?>" class="btn btn-secondary w-100">
          <i class="bi bi-x-circle"></i> Reset
        </a>
      </div>
    </form>
  </div>
</div>

<!-- RIWAYAT PENJUALAN -->
<form method="post" action="<?= site_url('/inventarisasi/penjualan/bulkVerifikasi') ?>" id="formBulkVerif">
  <?= csrf_field() ?>
<div class="card shadow-sm">
  <div class="card-header fw-bold d-flex justify-content-between align-items-center">
    <span>Riwayat Penjualan</span>
    <div class="btn-group" role="group">
      <?php if(hasPermission('verify_penjualan')): ?>
      <button type="button" class="btn btn-primary btn-sm" id="btnVerifikasiSemuaPending">
        <i class="bi bi-check-all"></i> Verifikasi Semua Pending
      </button>
      <?php endif; ?>
      <button type="submit" class="btn btn-success btn-sm" id="btnBulkVerif">
        <i class="bi bi-check2-all"></i> Verifikasi Terpilih (<span id="selectedCount">0</span>)
      </button>
      <?php if(hasPermission('verify_penjualan')): ?>
      <button type="button" class="btn btn-warning btn-sm" id="btnBatalkanSemuaVerifikasi">
        <i class="bi bi-x-circle"></i> Batalkan Semua Verifikasi
      </button>
      <?php endif; ?>
    </div>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-bordered table-hover m-0 align-middle" style="font-size: 0.9rem;">
        <thead class="table-dark text-center">
          <tr>
            <th style="width: 3%;"><input type="checkbox" id="checkAll"></th>
            <th style="width: 12%;">Tanggal</th>
            <th style="width: 10%;">Order ID</th>
            <th style="width: 10%;">Sumber</th>
            <th style="width: 12%;">Total</th>
            <th style="width: 10%;">Status</th>
            <th style="width: 15%;">Verifikator</th>
            <th style="width: 12%;">Aksi</th>
          </tr>
        </thead>
        <tbody>
         <?php if(empty($riwayat)): ?>
          <tr>
            <td colspan="8" class="text-center text-muted py-4">
              <i class="bi bi-inbox"></i><br>
              Tidak ada data riwayat penjualan
            </td>
          </tr>
         <?php else: ?>
         <?php foreach ($riwayat as $r): ?>
          <tr>
            <td class="text-center">
                <?php if($r['verifikasi']==0): ?>
                <input type="checkbox" name="ids[]" value="<?= $r['id'] ?>" class="checkItem">
                <?php endif; ?>
            </td>
            <td class="text-nowrap"><?= date('d/m/Y H:i', strtotime($r['tanggal'])) ?></td>
            <td><?= esc($r['order_id']) ?></td>
            <td>
              <span class="badge badge-<?= $r['sumber']=='WooCommerce'?'primary':($r['sumber']=='Manual'?'secondary':'info') ?>"style="color: black !important;">
                <?= esc($r['sumber']) ?>
              </span>
            </td>
            <td class="text-end"><?= number_format($r['total'],0,',','.') ?></td>
            <td class="text-center">
              <?php if($r['verifikasi']==1): ?>
                <span class="badge bg-success">Terverifikasi</span>
              <?php else: ?>
                <span class="badge bg-warning text-dark">Pending</span>
              <?php endif; ?>
            </td>
            <td class="text-center" style="font-size: 0.8rem;">
              <?php if($r['verified_by']): ?>
                <div><?= esc($r['verified_by']) ?></div>
                <small class="text-muted"><?= date('d/m/Y H:i', strtotime($r['verified_at'])) ?></small>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <div class="btn-group btn-group-sm" role="group">
                <button type="button" class="btn btn-info btnDetail" 
                        data-id="<?= $r['id'] ?>" 
                        data-order="<?= $r['order_id'] ?>" 
                        data-tanggal="<?= date('d/m/Y', strtotime($r['tanggal'])) ?>"
                        data-verifikasi="<?= $r['verifikasi'] ?>"
                        title="Lihat Detail">
                  <i class="bi bi-eye"></i>
                </button>
                <?php if($r['verifikasi']==0): ?>
                  <button type="button" 
                          class="btn btn-success btn-verifikasi" 
                          data-id="<?= $r['id'] ?>"
                          title="Verifikasi">
                      <i class="bi bi-check2"></i>
                  </button>
                  <a href="<?= site_url('/inventarisasi/penjualan/hapusRiwayat/'.$r['id']) ?>" 
                     class="btn btn-danger" 
                     onclick="return confirm('Hapus riwayat penjualan ini? Data tidak dapat dikembalikan.')"
                     title="Hapus">
                      <i class="bi bi-trash"></i>
                  </a>
                <?php else: ?>
                  <?php if(hasPermission('verify_penjualan')): ?>
                  <a href="<?= site_url('/inventarisasi/penjualan/batalVerifikasi/'.$r['id']) ?>" 
                     class="btn btn-warning btn-batal-verif"
                     title="Batal Verifikasi">
                      <i class="bi bi-x-circle"></i>
                  </a>
                  <?php endif; ?>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
</div>
</form>

<div class="mt-3">
  <?= $pager->links('penjualan','custom') ?>
</div>

<!-- Modal Detail Penjualan -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Penjualan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0">
        <table class="table table-sm table-bordered m-0">
          <thead class="table-light">
            <tr>
              <th>SKU</th>
              <th>Nama Barang</th>
              <th class="text-end">Harga</th>
              <th class="text-end">Qty</th>
              <th class="text-end">Diskon</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody id="tbodyDetail">
            <tr><td colspan="6" class="text-center text-muted">Pilih penjualan untuk melihat detail</td></tr>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="5" class="text-end">TOTAL</th>
              <th class="text-end" id="totalDetail">0</th>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="modal-footer">
        <button id="btnVerifDetail" type="button" class="btn btn-success d-none">Verifikasi</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Preview Sinkron Woo -->
<div class="modal fade" id="modalWoo" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Preview Sinkronisasi WooCommerce</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="wooContent" class="text-center text-muted">Pilih tanggal dan klik Sinkron Woo untuk memuat data...</div>
      </div>
    </div>
  </div>
</div>

<script>
// Utility functions
function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}

function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
    
    const container = document.querySelector('.container-fluid') || document.body;
    container.insertBefore(alertDiv, container.firstChild);
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// ===== Sinkron Woo =====
document.getElementById("formWoo")?.addEventListener("submit", async function(e){
  e.preventDefault();
  const formData = new FormData(this);
  const wooContent = document.getElementById("wooContent");
  
  if (!formData.get('tanggal')) {
      showAlert('warning', 'Pilih tanggal terlebih dahulu!');
      return;
  }
  
  wooContent.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"></div><br>Memuat data dari WooCommerce...</div>';
  new bootstrap.Modal(document.getElementById("modalWoo")).show();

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
        wooContent.innerHTML = data.html;
    } else {
        throw new Error('No data received');
    }
  } catch(err){
    console.error('Woo sync error:', err);
    wooContent.innerHTML = `<div class="alert alert-danger">Gagal ambil data WooCommerce: ${err.message}</div>`;
  }
});

// ===== Detail Penjualan (Fixed) =====
document.querySelectorAll('.btnDetail').forEach(btn=>{
  btn.addEventListener('click', async ()=>{
    const id = btn.dataset.id;
    const order = btn.dataset.order;
    const tanggal = btn.dataset.tanggal;
    const verifikasi = parseInt(btn.dataset.verifikasi);

    document.querySelector('#modalDetail .modal-title').innerText = `Detail Penjualan: ${order} (${tanggal})`;

    const tbody = document.getElementById('tbodyDetail');
    const totalEl = document.getElementById('totalDetail');
    const btnVerifDetail = document.getElementById('btnVerifDetail');
    
    // Reset content
    tbody.innerHTML = `<tr><td colspan="6" class="text-center"><div class="spinner-border spinner-border-sm"></div> Memuat...</td></tr>`;
    totalEl.innerText = '0';
    btnVerifDetail.classList.add('d-none');

    try {
      const res = await fetch(`<?= site_url('inventarisasi/penjualan/detail') ?>/${id}`, {
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        }
      });

      // Check for authentication error (401 status)
      if (res.status === 401) {
        try {
          const errorData = await res.json();
          if (errorData.error && errorData.redirect) {
            throw new Error('Sesi login telah berakhir. Silakan refresh halaman dan login kembali.');
          }
        } catch (jsonError) {
          // If JSON parsing fails, treat as redirect
          throw new Error('Sesi login telah berakhir. Silakan refresh halaman dan login kembali.');
        }
      }

      // Check for redirect (authentication required)
      if (res.redirected || res.url.includes('auth/login')) {
        throw new Error('Sesi login telah berakhir. Silakan refresh halaman dan login kembali.');
      }

      if (!res.ok) {
        throw new Error(`HTTP error! status: ${res.status}`);
      }

      // Check content type
      const contentType = res.headers.get('content-type');
      if (!contentType || !contentType.includes('application/json')) {
        throw new Error('Response tidak valid. Silakan coba lagi.');
      }

      const data = await res.json();
      tbody.innerHTML = '';
      let total = 0;

      if(data.detail && data.detail.length > 0){
        data.detail.forEach(d=>{
          total += parseFloat(d.subtotal || 0);
          tbody.innerHTML += `
            <tr>
              <td>${d.sku || '-'}</td>
              <td>${d.nama_barang || '-'}</td>
              <td class="text-end">${formatNumber(d.harga_jual || 0)}</td>
              <td class="text-end">${d.qty || 0}</td>
              <td class="text-end">${formatNumber(d.diskon || 0)}</td>
              <td class="text-end">${formatNumber(d.subtotal || 0)}</td>
            </tr>`;
        });
      } else {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted">Tidak ada detail penjualan</td></tr>`;
      }

      totalEl.innerText = formatNumber(total);

      // Show verify button if not verified
      if(data.verifikasi == 0 || verifikasi == 0){ 
        btnVerifDetail.classList.remove('d-none');
        btnVerifDetail.onclick = () => {
          if (typeof Swal !== 'undefined') {
              Swal.fire({
                title: 'Verifikasi Penjualan?',
                text: "Stok akan otomatis berkurang.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Verifikasi',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d'
              }).then((result) => {
                if (result.isConfirmed) {
                  window.location.href = "<?= site_url('/inventarisasi/penjualan/verifikasi/') ?>" + id;
                }
              });
          } else {
              if (confirm('Verifikasi penjualan ini? Stok akan otomatis berkurang.')) {
                  window.location.href = "<?= site_url('/inventarisasi/penjualan/verifikasi/') ?>" + id;
              }
          }
        };
      }

    } catch(err){
      console.error('Detail fetch error:', err);
      let errorMessage = 'Gagal memuat detail';
      if (err.message.includes('JSON')) {
        errorMessage = 'Gagal memuat detail penjualan';
      } else if (err.message) {
        errorMessage = err.message;
      }
      tbody.innerHTML = `<tr><td colspan="6" class="text-center text-danger">${errorMessage}</td></tr>`;
    }

    new bootstrap.Modal(document.getElementById('modalDetail')).show();
  });
});

// ===== Auto-fill nama & harga barang (for input table) =====
function bindRowEvents(row, index) {
  const skuInput = row.querySelector('.sku-input');
  const namaInput = row.querySelector('.nama-barang-input');
  const hargaInput = row.querySelector('.harga-jual-input');
  const qtyInput = row.querySelector('.qty-input');
  const diskonInput = row.querySelector('.diskon-input');
  const subtotalCell = row.querySelector('.subtotal-cell');
  const removeBtn = row.querySelector('.btnRemoveRow');

  // Auto-fill functionality
  skuInput.addEventListener('input', function() {
    const val = this.value.trim();
    const opts = document.getElementById("barangList").options;

    namaInput.value = "";
    hargaInput.value = "";

    for (let i = 0; i < opts.length; i++) {
      if (opts[i].value === val) {
        namaInput.value = opts[i].dataset.nama || "";
        hargaInput.value = opts[i].dataset.harga || 0;
        updateRowSubtotal(row);
        break;
      }
    }
  });

  // Calculate subtotal when inputs change
  [hargaInput, qtyInput, diskonInput].forEach(input => {
    input.addEventListener('input', () => updateRowSubtotal(row));
  });

  // Remove row functionality
  removeBtn.addEventListener('click', function() {
    const allRows = document.querySelectorAll('#inputTbody .input-row');
    if (allRows.length > 1) {
      row.remove();
      updateGrandTotalInput();
    } else {
      // Reset first row instead of removing
      resetRow(row);
    }
  });
}

function updateRowSubtotal(row) {
  const harga = parseFloat(row.querySelector('.harga-jual-input').value) || 0;
  const qty = parseInt(row.querySelector('.qty-input').value) || 0;
  const diskon = parseFloat(row.querySelector('.diskon-input').value) || 0;
  const subtotal = (harga * qty) - diskon;

  row.querySelector('.subtotal-cell').textContent = formatNumber(subtotal);
  updateGrandTotalInput();
}

function updateGrandTotalInput() {
  let total = 0;
  document.querySelectorAll('#inputTbody .subtotal-cell').forEach(cell => {
    const value = cell.textContent.replace(/[^\d]/g, '');
    total += parseInt(value) || 0;
  });
  document.getElementById('grandTotalInput').textContent = formatNumber(total);
}

function resetRow(row) {
  row.querySelector('.sku-input').value = '';
  row.querySelector('.nama-barang-input').value = '';
  row.querySelector('.harga-jual-input').value = '';
  row.querySelector('.qty-input').value = '1';
  row.querySelector('.diskon-input').value = '0';
  row.querySelector('.subtotal-cell').textContent = '0';
}

function addNewRow() {
  const tbody = document.getElementById('inputTbody');
  const rowCount = tbody.querySelectorAll('.input-row').length;
  const templateRow = tbody.querySelector('.input-row');
  const newRow = templateRow.cloneNode(true);

  // Update input names with new index
  const inputs = newRow.querySelectorAll('input');
  inputs.forEach(input => {
    const name = input.name;
    if (name) {
      input.name = name.replace(/\[\d+\]/, `[${rowCount}]`);
    }
    input.value = input.classList.contains('qty-input') ? '1' : input.classList.contains('diskon-input') ? '0' : '';
  });

  // Reset the new row
  resetRow(newRow);

  tbody.appendChild(newRow);
  bindRowEvents(newRow, rowCount);
}

// ===== Order ID & Sumber Management =====
function generateOrderIdForCurrentSumber() {
  let orderInput = document.getElementById("order_id");
  let sumber = document.querySelector("select[name='sumber']").value;
  let prefix = "M";
  
  switch(sumber) {
    case "TikTok": prefix = "T"; break;
    case "Shopee": prefix = "S"; break;
    case "Lazada": prefix = "L"; break;
    default: prefix = "M";
  }

  let newOrderId = prefix + "-" + Math.floor(10000 + Math.random() * 90000);
  orderInput.value = newOrderId;
  sessionStorage.setItem("current_order_id", newOrderId);
  sessionStorage.setItem("current_sumber", sumber);
}

function initOrderManagement() {
  let orderInput = document.getElementById("order_id");
  let sumberSelect = document.querySelector("select[name='sumber']");
  
  if (!orderInput || !sumberSelect) return;

  let savedOrderId = sessionStorage.getItem("current_order_id");
  let savedSumber = sessionStorage.getItem("current_sumber");

  if (savedOrderId && savedSumber === sumberSelect.value) {
      orderInput.value = savedOrderId;
  } else {
      generateOrderIdForCurrentSumber();
  }

  sumberSelect.addEventListener("change", generateOrderIdForCurrentSumber);
}

// ===== Simpan Keranjang =====
document.getElementById("btnSimpanKeranjang")?.addEventListener("click", function(){
  const confirmAction = () => {
      // Clear session storage after successful save
      sessionStorage.removeItem("current_order_id");
      sessionStorage.removeItem("current_sumber");
      document.getElementById("formSimpanKeranjang").submit();
  };

  if (typeof Swal !== 'undefined') {
      Swal.fire({
        title: 'Yakin simpan transaksi?',
        text: "Keranjang akan dipindahkan ke Riwayat",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          confirmAction();
        }
      });
  } else {
      if (confirm('Yakin simpan transaksi? Keranjang akan dipindahkan ke Riwayat')) {
          confirmAction();
      }
  }
});

// ===== Simpan Input Manual (Multiple Items) =====
document.getElementById("btnSaveAll")?.addEventListener("click", function(){
  // Validate that at least one item has been filled
  const rows = document.querySelectorAll('#inputTbody .input-row');
  let hasValidItem = false;

  rows.forEach(row => {
    const sku = row.querySelector('.sku-input').value.trim();
    const nama = row.querySelector('.nama-barang-input').value.trim();
    const harga = row.querySelector('.harga-jual-input').value;
    const qty = row.querySelector('.qty-input').value;

    if (sku && nama && harga && qty && parseInt(qty) > 0) {
      hasValidItem = true;
    }
  });

  if (!hasValidItem) {
    showAlert('warning', 'Minimal satu item harus diisi dengan lengkap!');
    return;
  }

  const confirmAction = () => {
      document.getElementById("formManual").submit();
  };

  if (typeof Swal !== 'undefined') {
      Swal.fire({
        title: 'Yakin simpan semua item?',
        text: "Item akan ditambahkan ke keranjang penjualan",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          confirmAction();
        }
      });
  } else {
      if (confirm('Yakin simpan semua item? Item akan ditambahkan ke keranjang penjualan')) {
          confirmAction();
      }
  }
});

// ===== Add New Row =====
document.getElementById('btnAddItem')?.addEventListener('click', addNewRow);

// ===== Individual Verifikasi =====
document.querySelectorAll('.btn-verifikasi').forEach(function(btn){
  btn.addEventListener('click', function(e){
    e.preventDefault();
    let id = this.getAttribute('data-id');
    
    const confirmAction = () => {
        window.location.href = "<?= site_url('/inventarisasi/penjualan/verifikasi/') ?>" + id;
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
          title: 'Verifikasi Penjualan?',
          text: "Stok akan otomatis berkurang.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Ya, Verifikasi',
          cancelButtonText: 'Batal',
          confirmButtonColor: '#198754',
          cancelButtonColor: '#6c757d'
        }).then((result) => {
          if (result.isConfirmed) {
            confirmAction();
          }
        });
    } else {
        if (confirm('Verifikasi penjualan ini? Stok akan otomatis berkurang.')) {
            confirmAction();
        }
    }
  });
});

// ===== Update qty & diskon dengan error handling =====
// Only attach to inputs in the keranjang table (with data-id), not the input form
document.querySelectorAll(".qty-input[data-id], .diskon-input[data-id]").forEach(input => {
  input.addEventListener("change", async function(){
    let id = this.dataset.id;
    let field = this.classList.contains("qty-input") ? "qty" : "diskon";
    let value = this.value;
    let originalValue = this.defaultValue;

    // Validate data-id exists (should always exist with the selector above)
    if (!id) {
        console.error('Missing data-id attribute');
        showAlert('danger', 'Error: ID item tidak ditemukan');
        this.value = originalValue;
        return;
    }

    // Validate input
    if (field === "qty" && parseInt(value) < 1) {
        value = 1;
        this.value = value;
    }
    if (field === "diskon" && parseInt(value) < 0) {
        value = 0;
        this.value = value;
    }

    // Skip if value unchanged
    if (value == originalValue) {
        return;
    }

    // Disable input while processing
    this.disabled = true;
    const row = this.closest("tr");
    const subtotalCell = row ? row.querySelector(".subtotal-cell") : null;

    try {
      const formData = new URLSearchParams({
          id: id,
          field: field,
          value: value,
          "<?= csrf_token() ?>": "<?= csrf_hash() ?>"
      });

      let res = await fetch("<?= site_url('inventarisasi/penjualan/updateFieldKeranjang') ?>", {
        method: "POST",
        headers: { 
            "X-Requested-With": "XMLHttpRequest",
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: formData
      });
      
      if (!res.ok) {
          throw new Error(`Server error (${res.status})`);
      }

      // Parse JSON response
      let data;
      try {
          data = await res.json();
      } catch (jsonError) {
          throw new Error('Response tidak valid dari server');
      }

      if (data.status === "ok") {
        // Update subtotal in the same row
        if (subtotalCell) {
            subtotalCell.innerText = data.subtotal;
        }

        // Update the default value to new value
        this.defaultValue = value;

        // Recalculate grand total
        updateGrandTotal();

        // Show success feedback (subtle)
        console.log(`${field} updated successfully for item ${id}`);
      } else {
        throw new Error(data.msg || 'Gagal mengupdate');
      }
    } catch(err) {
      console.error('Update field error:', err);
      
      // Show user-friendly error message
      let errorMsg = 'Gagal mengupdate data';
      if (err.message.includes('tidak ditemukan') || err.message.includes('tidak sesuai')) {
          errorMsg = 'Item tidak ditemukan. Silakan refresh halaman.';
      } else if (err.message) {
          errorMsg = err.message;
      }
      
      showAlert('danger', errorMsg);
      
      // Restore original value on error
      this.value = originalValue;
    } finally {
      this.disabled = false;
    }
  });
});

// ===== Update Grand Total =====
function updateGrandTotal() {
    let total = 0;
    document.querySelectorAll('.subtotal-cell').forEach(cell => {
        const value = cell.innerText.replace(/[^\d]/g, '');
        total += parseInt(value) || 0;
    });
    
    const grandTotalElement = document.getElementById('grandTotal');
    if (grandTotalElement) {
        grandTotalElement.innerText = formatNumber(total);
    }
}

// ===== Checkbox Management =====
document.getElementById('checkAll')?.addEventListener('change', function(){
  const checkboxes = document.querySelectorAll('input.checkItem');
  checkboxes.forEach(cb => cb.checked = this.checked);
  updateSelectedCount();
});

document.querySelectorAll('.checkItem').forEach(checkbox => {
  checkbox.addEventListener('change', function() {
    const total = document.querySelectorAll('.checkItem').length;
    const checked = document.querySelectorAll('.checkItem:checked').length;
    document.getElementById('checkAll').checked = (total === checked && total > 0);
    updateSelectedCount();
  });
});

function updateSelectedCount() {
  const count = document.querySelectorAll('.checkItem:checked').length;
  const countElement = document.getElementById('selectedCount');
  if (countElement) {
      countElement.innerText = count;
  }
  
  const bulkButton = document.getElementById('btnBulkVerif');
  if (bulkButton) {
      bulkButton.disabled = count === 0;
  }
}

// ===== Bulk Verifikasi =====
document.getElementById('formBulkVerif')?.addEventListener('submit', function(e){
  e.preventDefault();
  
  const checkedCount = document.querySelectorAll('.checkItem:checked').length;
  if (checkedCount === 0) {
      showAlert('warning', 'Pilih minimal satu transaksi untuk diverifikasi');
      return;
  }

  const confirmAction = () => {
      this.submit();
  };

  if (typeof Swal !== 'undefined') {
      Swal.fire({
        title: `Verifikasi ${checkedCount} Transaksi?`,
        text: "Stok akan otomatis berkurang untuk semua transaksi terpilih.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya, Verifikasi Semua",
        cancelButtonText: "Batal"
      }).then(result => {
        if(result.isConfirmed){
          confirmAction();
        }
      });
  } else {
      if (confirm(`Verifikasi ${checkedCount} transaksi terpilih? Stok akan otomatis berkurang.`)) {
          confirmAction();
      }
  }
});

// ===== Batal Verifikasi =====
document.querySelectorAll('.btn-batal-verif').forEach(btn=>{
  btn.addEventListener('click', function(e){
    e.preventDefault();
    
    const confirmAction = () => {
        window.location.href = this.href;
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
          title: "Batalkan Verifikasi?",
          text: "Stok akan dikembalikan seperti semula.",
          icon: "warning",
          showCancelButton: true,
          confirmButtonText: "Ya, Batalkan",
          cancelButtonText: "Batal"
        }).then(result=>{
          if(result.isConfirmed){
            confirmAction();
          }
        });
    } else {
        if (confirm('Batalkan verifikasi? Stok akan dikembalikan seperti semula.')) {
            confirmAction();
        }
    }
  });
});

// ===== Batalkan Semua Verifikasi (Keseluruhan) =====
document.getElementById('btnBatalkanSemuaVerifikasi')?.addEventListener('click', function(e){
  e.preventDefault();
  
  const confirmAction = () => {
    window.location.href = '<?= site_url('/inventarisasi/penjualan/batalkanSemuaVerifikasi') ?>';
  };

  if (typeof Swal !== 'undefined') {
    Swal.fire({
      title: "Batalkan SEMUA Verifikasi?",
      text: "Semua transaksi yang sudah terverifikasi akan dibatalkan, stok dikembalikan, dan bisa diverifikasi ulang.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Ya, Batalkan Semua",
      cancelButtonText: "Batal",
      confirmButtonColor: '#ffc107',
      cancelButtonColor: '#6c757d'
    }).then(result => {
      if(result.isConfirmed){
        confirmAction();
      }
    });
  } else {
    if (confirm('Batalkan SEMUA verifikasi? Semua transaksi terverifikasi akan dikembalikan ke status pending dan stok akan dikembalikan.')) {
      confirmAction();
    }
  }
});

// ===== Verifikasi Semua Pending =====
document.getElementById('btnVerifikasiSemuaPending')?.addEventListener('click', function(e){
  e.preventDefault();
  
  const confirmAction = () => {
    window.location.href = '<?= site_url('/inventarisasi/penjualan/verifikasiSemuaPending') ?>';
  };

  if (typeof Swal !== 'undefined') {
    Swal.fire({
      title: "Verifikasi Semua Pending?",
      text: "Semua transaksi pending akan diverifikasi dan stok akan berkurang otomatis.",
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Ya, Verifikasi Semua",
      cancelButtonText: "Batal",
      confirmButtonColor: '#0d6efd',
      cancelButtonColor: '#6c757d'
    }).then(result => {
      if(result.isConfirmed){
        confirmAction();
      }
    });
  } else {
    if (confirm('Verifikasi semua transaksi pending? Stok akan berkurang otomatis.')) {
      confirmAction();
    }
  }
});

// ===== Initialize everything when DOM loaded =====
document.addEventListener('DOMContentLoaded', function(){
  console.log('Initializing Penjualan system...');

  initOrderManagement();
  updateSelectedCount();

  // Initialize input table rows
  document.querySelectorAll('#inputTbody .input-row').forEach((row, index) => {
    bindRowEvents(row, index);
  });

  // Add error boundary for unhandled errors
  window.addEventListener('error', function(e) {
    console.error('Unhandled error:', e.error);
    showAlert('danger', 'Terjadi kesalahan sistem. Silakan refresh halaman.');
  });

  console.log('Penjualan system initialized successfully');
});
</script>

<?= $this->endSection() ?>