<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4><i class="bi bi-clock-history"></i> Histori Barang</h4>
  <?php if (!empty($historiData)): ?>
  <button onclick="window.print()" class="btn btn-secondary">
    <i class="bi bi-printer"></i> Print
  </button>
  <?php endif; ?>
</div>

<!-- Filter -->
<div class="card mb-3 shadow-sm">
  <div class="card-body">
    <form method="get" class="row g-3 align-items-end">
      
      <?php if ($userRole === 'admin' || $userRole === 'owner'): ?>
      <div class="col-md-3">
        <label class="form-label">Cabang</label>
        <select name="branch_id" class="form-select">
          <?php foreach ($branches as $b): ?>
            <option value="<?= $b['id'] ?>" <?= ($filters['branch_id'] == $b['id']) ? 'selected' : '' ?>>
              <?= esc($b['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>

      <div class="col-md-<?= ($userRole === 'admin' || $userRole === 'owner') ? '3' : '4' ?>">
        <label class="form-label">Dari Tanggal</label>
        <input type="date" name="start_date" class="form-control" value="<?= esc($filters['start_date']) ?>" required>
      </div>

      <div class="col-md-<?= ($userRole === 'admin' || $userRole === 'owner') ? '3' : '4' ?>">
        <label class="form-label">Sampai Tanggal</label>
        <input type="date" name="end_date" class="form-control" value="<?= esc($filters['end_date']) ?>" required>
      </div>

      <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100">
          <i class="bi bi-search"></i> Tampilkan
        </button>
      </div>

    </form>
  </div>
</div>

<!-- Info Periode -->
<?php if (!empty($historiData)): ?>
<div class="alert alert-info mb-3">
  <strong><i class="bi bi-calendar-range"></i> Periode:</strong> 
  <?= date('d M Y', strtotime($filters['start_date'])) ?> - <?= date('d M Y', strtotime($filters['end_date'])) ?>
  <span class="float-end">
    <strong>Jumlah Hari:</strong> <span class="badge bg-primary"><?= count($historiData) ?></span>
  </span>
</div>
<?php endif; ?>

<!-- Tabel Histori Per Tanggal (Ringkasan) -->
<?php if (!empty($historiData)): ?>
<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-bordered table-hover table-sm mb-0" style="font-size: 0.9rem;">
        <thead class="table-dark sticky-top">
          <tr>
            <th rowspan="2" class="text-center align-middle" style="width: 200px;">Tanggal</th>
            <th rowspan="2" class="text-center align-middle" style="width: 100px;">Stok Awal</th>
            <th class="text-center bg-secondary text-white">Barang Awal</th>
            <th class="text-center bg-success text-white">Pembelian</th>
            <th class="text-center bg-danger text-white">Penjualan</th>
            <th class="text-center bg-info text-white">Barang Masuk</th>
            <th class="text-center bg-warning text-dark">Barang Keluar</th>
            <th class="text-center bg-primary text-white">Penyesuaian</th>
            <th class="text-center bg-dark text-white">Stok Akhir</th>
            <th rowspan="2" class="text-center align-middle" style="width: 80px;">Aksi</th>
          </tr>
          <tr>
            <!-- Column headers are above, no second row needed -->
            <th class="text-center bg-secondary text-white" style="font-size: 0.75rem;">Qty / Nilai</th>
            <th class="text-center bg-success text-white" style="font-size: 0.75rem;">Qty / Nilai</th>
            <th class="text-center bg-danger text-white" style="font-size: 0.75rem;">Qty / Nilai</th>
            <th class="text-center bg-info text-white" style="font-size: 0.75rem;">Qty / Nilai</th>
            <th class="text-center bg-warning text-dark" style="font-size: 0.75rem;">Qty / Nilai</th>
            <th class="text-center bg-primary text-white" style="font-size: 0.75rem;">Qty / Nilai</th>
            <th class="text-center bg-dark text-white" style="font-size: 0.75rem;">Qty / Nilai</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($historiData as $row): ?>
          <tr>
            <td>
              <?php
                $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $timestamp = strtotime($row['tanggal']);
                echo $hari[date('w', $timestamp)] . ', ' . date('d', $timestamp) . ' ' . $bulan[date('n', $timestamp)] . ' ' . date('Y', $timestamp);
              ?>
            </td>
            
            <!-- Stok Awal -->
            <td class="text-end">
              <?= number_format($row['stok_awal']) ?><br>
              <small class="text-muted">Rp <?= number_format($row['stok_awal_nilai'], 0, ',', '.') ?></small>
            </td>
            
            <!-- Barang Awal -->
            <td class="text-end">
              <?= number_format($row['barang_awal_qty']) ?><br>
              <small class="text-muted">Rp <?= number_format($row['barang_awal_nilai'], 0, ',', '.') ?></small>
            </td>
            
            <!-- Pembelian -->
            <td class="text-end <?= $row['pembelian_qty'] > 0 ? 'fw-bold text-success' : '' ?>">
              <?= $row['pembelian_qty'] > 0 ? '+' : '' ?><?= number_format($row['pembelian_qty']) ?><br>
              <small class="text-success">Rp <?= number_format($row['pembelian_nilai'], 0, ',', '.') ?></small>
            </td>
            
            <!-- Penjualan -->
            <td class="text-end <?= $row['penjualan_qty'] > 0 ? 'fw-bold text-danger' : '' ?>">
              <?= $row['penjualan_qty'] > 0 ? '-' : '' ?><?= number_format($row['penjualan_qty']) ?><br>
              <small class="text-danger">Rp <?= number_format($row['penjualan_nilai'], 0, ',', '.') ?></small>
            </td>
            
            <!-- Barang Masuk -->
            <td class="text-end <?= $row['barang_masuk_qty'] > 0 ? 'fw-bold text-info' : '' ?>">
              <?= $row['barang_masuk_qty'] > 0 ? '+' : '' ?><?= number_format($row['barang_masuk_qty']) ?><br>
              <small class="text-info">Rp <?= number_format($row['barang_masuk_nilai'], 0, ',', '.') ?></small>
            </td>
            
            <!-- Barang Keluar -->
            <td class="text-end <?= $row['barang_keluar_qty'] > 0 ? 'fw-bold text-warning' : '' ?>">
              <?= $row['barang_keluar_qty'] > 0 ? '-' : '' ?><?= number_format($row['barang_keluar_qty']) ?><br>
              <small class="text-warning">Rp <?= number_format($row['barang_keluar_nilai'], 0, ',', '.') ?></small>
            </td>
            
            <!-- Penyesuaian -->
            <td class="text-end <?= $row['penyesuaian_qty'] > 0 ? 'fw-bold text-success' : ($row['penyesuaian_qty'] < 0 ? 'fw-bold text-danger' : '') ?>">
              <?= $row['penyesuaian_qty'] > 0 ? '+' : '' ?><?= number_format($row['penyesuaian_qty']) ?><br>
              <small class="<?= $row['penyesuaian_qty'] > 0 ? 'text-success' : ($row['penyesuaian_qty'] < 0 ? 'text-danger' : '') ?>">
                Rp <?= number_format(abs($row['penyesuaian_nilai']), 0, ',', '.') ?>
              </small>
            </td>
            
            <!-- Stok Akhir -->
            <td class="text-end fw-bold bg-light">
              <?= number_format($row['stok_akhir']) ?><br>
              <small class="text-primary">Rp <?= number_format($row['stok_akhir_nilai'], 0, ',', '.') ?></small>
            </td>
            
            <!-- Aksi -->
            <td class="text-center">
              <button type="button" class="btn btn-sm btn-outline-primary" 
                      onclick="showDetailBarang('<?= $row['tanggal'] ?>', <?= $filters['branch_id'] ?>)"
                      title="Lihat Detail Barang">
                <i class="bi bi-eye"></i> Detail
              </button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php else: ?>
<div class="alert alert-warning">
  <i class="bi bi-info-circle"></i> 
  <strong>Pilih periode tanggal</strong> untuk melihat histori pergerakan stok.
</div>
<?php endif; ?>

<!-- Keterangan -->
<div class="card mt-3">
  <div class="card-body">
    <h6 class="card-title"><i class="bi bi-info-circle-fill text-primary"></i> Keterangan</h6>
    <div class="row">
      <div class="col-md-6">
        <ul class="small mb-0">
          <li><strong>Stok Awal:</strong> Stok di awal hari (qty tanpa nilai)</li>
          <li><strong>Barang Awal:</strong> Total nilai barang awal hari</li>
          <li><strong>Pembelian:</strong> Pembelian yang sudah <span class="badge bg-success">VERIFIED</span></li>
          <li><strong>Penjualan:</strong> Penjualan yang sudah <span class="badge bg-success">VERIFIED</span></li>
        </ul>
      </div>
      <div class="col-md-6">
        <ul class="small mb-0">
          <li><strong>Barang Masuk:</strong> Return konsumen (dijual kembali)</li>
          <li><strong>Barang Keluar:</strong> Return ke supplier</li>
          <li><strong>Penyesuaian:</strong> Koreksi stok opname (±)</li>
          <li><strong>Detail:</strong> Klik untuk melihat daftar barang per tanggal</li>
        </ul>
      </div>
    </div>
    <div class="alert alert-success mt-2 mb-0">
      <small><strong>Catatan:</strong> Tabel ini hanya menampilkan transaksi yang sudah <strong>VERIFIED/APPROVED</strong>. Pembelian dan penjualan yang masih pending tidak dihitung.</small>
    </div>
  </div>
</div>

<!-- Modal Detail Barang Per Tanggal -->
<div class="modal fade" id="detailBarangModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="detailBarangModalTitle">
          <i class="bi bi-box-seam"></i> Detail Barang
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      
      <!-- Summary Cards -->
      <div class="modal-body pb-0">
        <div class="row g-2 mb-3" id="summaryCards">
          <div class="col-md">
            <div class="card text-center border-success">
              <div class="card-body py-2">
                <h6 class="mb-0" id="totalPembelian">0</h6>
                <small class="text-muted">Pembelian</small>
              </div>
            </div>
          </div>
          <div class="col-md">
            <div class="card text-center border-danger">
              <div class="card-body py-2">
                <h6 class="mb-0" id="totalPenjualan">0</h6>
                <small class="text-muted">Penjualan</small>
              </div>
            </div>
          </div>
          <div class="col-md">
            <div class="card text-center border-info">
              <div class="card-body py-2">
                <h6 class="mb-0" id="totalBarangMasuk">0</h6>
                <small class="text-muted">Barang Masuk</small>
              </div>
            </div>
          </div>
          <div class="col-md">
            <div class="card text-center border-warning">
              <div class="card-body py-2">
                <h6 class="mb-0" id="totalBarangKeluar">0</h6>
                <small class="text-muted">Barang Keluar</small>
              </div>
            </div>
          </div>
          <div class="col-md">
            <div class="card text-center border-primary">
              <div class="card-body py-2">
                <h6 class="mb-0" id="totalPenyesuaian">0</h6>
                <small class="text-muted">Penyesuaian</small>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Tabs -->
        <ul class="nav nav-tabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-semua" data-bs-toggle="tab" data-bs-target="#content-semua" type="button" role="tab">
              Semua Transaksi
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-pembelian" data-bs-toggle="tab" data-bs-target="#content-pembelian" type="button" role="tab">
              Pembelian
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-penjualan" data-bs-toggle="tab" data-bs-target="#content-penjualan" type="button" role="tab">
              Penjualan
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-barang-masuk" data-bs-toggle="tab" data-bs-target="#content-barang-masuk" type="button" role="tab">
              Barang Masuk
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-barang-keluar" data-bs-toggle="tab" data-bs-target="#content-barang-keluar" type="button" role="tab">
              Barang Keluar
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-penyesuaian" data-bs-toggle="tab" data-bs-target="#content-penyesuaian" type="button" role="tab">
              Penyesuaian
            </button>
          </li>
        </ul>
      </div>
      
      <div class="modal-body pt-3">
        <div class="tab-content" id="tabContent">
          <div class="tab-pane fade show active" id="content-semua" role="tabpanel">
            <div class="text-center py-5">
              <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
            </div>
          </div>
          <div class="tab-pane fade" id="content-pembelian" role="tabpanel"></div>
          <div class="tab-pane fade" id="content-penjualan" role="tabpanel"></div>
          <div class="tab-pane fade" id="content-barang-masuk" role="tabpanel"></div>
          <div class="tab-pane fade" id="content-barang-keluar" role="tabpanel"></div>
          <div class="tab-pane fade" id="content-penyesuaian" role="tabpanel"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Detail Transaksi Per Barang -->
<div class="modal fade" id="detailModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailModalTitle">Detail Transaksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="detailContent">
          <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
@media print {
  .btn, form, .alert, .modal { display: none !important; }
  .card { border: 1px solid #ddd !important; box-shadow: none !important; }
}

.sticky-top {
  position: sticky;
  top: 0;
  z-index: 10;
}
</style>

<script>
function showDetailBarang(tanggal, branchId) {
  console.log('showDetailBarang called:', tanggal, branchId);
  
  const modal = new bootstrap.Modal(document.getElementById('detailBarangModal'));
  
  document.getElementById('detailBarangModalTitle').innerHTML = `
    <i class="bi bi-box-seam"></i> Detail Barang - ${new Date(tanggal).toLocaleDateString('id-ID', { 
      weekday: 'long', 
      day: 'numeric', 
      month: 'long', 
      year: 'numeric' 
    })}
  `;
  
  // Show loading in the active tab (Semua Transaksi)
  document.getElementById('content-semua').innerHTML = `
    <div class="text-center py-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
      <p class="mt-2 text-muted">Memuat data barang...</p>
    </div>
  `;
  
  modal.show();
  
  // Fetch detail barang via AJAX
  const url = `<?= site_url('inventarisasi/histori-barang/detail-barang') ?>?tanggal=${tanggal}&branch_id=${branchId}`;
  console.log('Fetching:', url);
  
  fetch(url)
    .then(res => res.json())
    .then(data => {
      console.log('Response:', data);
      if (data.success) {
        renderDetailBarang(data.data, tanggal);
      } else {
        document.getElementById('content-semua').innerHTML = `
          <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle"></i> ${data.message}
          </div>
        `;
      }
    })
    .catch(err => {
      console.error('Error:', err);
      document.getElementById('content-semua').innerHTML = `
        <div class="alert alert-danger">
          <i class="bi bi-wifi-off"></i> Error: ${err.message}
        </div>
      `;
    });
}

function renderDetailBarang(barangList, tanggal) {
  if (!barangList || barangList.length === 0) {
    document.getElementById('content-semua').innerHTML = `
      <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Tidak ada barang yang bergerak di tanggal ini
      </div>
    `;
    return;
  }
  
  // Calculate totals for summary cards
  let totalPembelian = 0, totalPenjualan = 0, totalBarangMasuk = 0, totalBarangKeluar = 0, totalPenyesuaian = 0;
  barangList.forEach(barang => {
    totalPembelian += parseInt(barang.pembelian) || 0;
    totalPenjualan += parseInt(barang.penjualan) || 0;
    totalBarangMasuk += parseInt(barang.barang_masuk) || 0;
    totalBarangKeluar += parseInt(barang.barang_keluar) || 0;
    totalPenyesuaian += parseInt(barang.penyesuaian) || 0; // NET value (dengan tanda +/-)
  });
  
  // Update summary cards with formatted numbers
  document.getElementById('totalPembelian').textContent = totalPembelian.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  document.getElementById('totalPenjualan').textContent = totalPenjualan.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  document.getElementById('totalBarangMasuk').textContent = totalBarangMasuk.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  document.getElementById('totalBarangKeluar').textContent = totalBarangKeluar.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  // Show NET penyesuaian with sign
  const penyesuaianText = (totalPenyesuaian > 0 ? '+' : '') + totalPenyesuaian.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  document.getElementById('totalPenyesuaian').textContent = penyesuaianText;
  
  // Render ALL items in "Semua Transaksi" tab
  let htmlSemua = renderTableBarang(barangList, tanggal, 'semua');
  document.getElementById('content-semua').innerHTML = htmlSemua;
  
  // Filter and render by category
  let pembelianItems = barangList.filter(b => b.pembelian > 0);
  let penjualanItems = barangList.filter(b => b.penjualan > 0);
  let barangMasukItems = barangList.filter(b => b.barang_masuk > 0);
  let barangKeluarItems = barangList.filter(b => b.barang_keluar > 0);
  let penyesuaianItems = barangList.filter(b => b.penyesuaian != 0);
  
  document.getElementById('content-pembelian').innerHTML = renderTableBarang(pembelianItems, tanggal, 'pembelian');
  document.getElementById('content-penjualan').innerHTML = renderTableBarang(penjualanItems, tanggal, 'penjualan');
  document.getElementById('content-barang-masuk').innerHTML = renderTableBarang(barangMasukItems, tanggal, 'barang_masuk');
  document.getElementById('content-barang-keluar').innerHTML = renderTableBarang(barangKeluarItems, tanggal, 'barang_keluar');
  document.getElementById('content-penyesuaian').innerHTML = renderTableBarang(penyesuaianItems, tanggal, 'penyesuaian');
}

function renderTableBarang(barangList, tanggal, type) {
  if (!barangList || barangList.length === 0) {
    return `<div class="alert alert-info"><i class="bi bi-info-circle"></i> Tidak ada data</div>`;
  }
  
  let html = `
    <div class="table-responsive">
      <table class="table table-sm table-bordered table-hover">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>SKU</th>`;
  
  // Show columns based on type
  if (type === 'semua') {
    html += `
            <th class="text-end">Pembelian</th>
            <th class="text-end">Penjualan</th>
            <th class="text-end">Barang Masuk</th>
            <th class="text-end">Barang Keluar</th>
            <th class="text-end">Penyesuaian</th>`;
  } else if (type === 'pembelian') {
    html += `<th class="text-end">Pembelian</th><th class="text-end">Nilai</th>`;
  } else if (type === 'penjualan') {
    html += `<th class="text-end">Penjualan</th><th class="text-end">Nilai</th>`;
  } else if (type === 'barang_masuk') {
    html += `<th class="text-end">Barang Masuk</th><th class="text-end">Nilai</th>`;
  } else if (type === 'barang_keluar') {
    html += `<th class="text-end">Barang Keluar</th><th class="text-end">Nilai</th>`;
  } else if (type === 'penyesuaian') {
    html += `<th class="text-end">Penyesuaian</th><th class="text-end">Nilai</th>`;
  }
  
  html += `
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
  `;
  
  barangList.forEach((barang, idx) => {
    html += `
      <tr>
        <td class="text-center">${idx + 1}</td>
        <td>${barang.barang_nama}</td>
        <td><code>${barang.sku}</code></td>`;
    
    if (type === 'semua') {
      html += `
        <td class="text-end ${barang.pembelian > 0 ? 'text-success fw-bold' : ''}">
          ${barang.pembelian > 0 ? '+' : ''}${barang.pembelian.toLocaleString('id-ID')}
        </td>
        <td class="text-end ${barang.penjualan > 0 ? 'text-danger fw-bold' : ''}">
          ${barang.penjualan > 0 ? '-' : ''}${barang.penjualan.toLocaleString('id-ID')}
        </td>
        <td class="text-end ${barang.barang_masuk > 0 ? 'text-info fw-bold' : ''}">
          ${barang.barang_masuk > 0 ? '+' : ''}${barang.barang_masuk.toLocaleString('id-ID')}
        </td>
        <td class="text-end ${barang.barang_keluar > 0 ? 'text-warning fw-bold' : ''}">
          ${barang.barang_keluar > 0 ? '-' : ''}${barang.barang_keluar.toLocaleString('id-ID')}
        </td>
        <td class="text-end ${barang.penyesuaian > 0 ? 'text-success fw-bold' : (barang.penyesuaian < 0 ? 'text-danger fw-bold' : '')}">
          ${barang.penyesuaian > 0 ? '+' : ''}${barang.penyesuaian.toLocaleString('id-ID')}
        </td>`;
    } else if (type === 'pembelian') {
      html += `
        <td class="text-end text-success fw-bold">+${barang.pembelian.toLocaleString('id-ID')}</td>
        <td class="text-end">Rp ${barang.nilai_pembelian.toLocaleString('id-ID')}</td>`;
    } else if (type === 'penjualan') {
      html += `
        <td class="text-end text-danger fw-bold">-${barang.penjualan.toLocaleString('id-ID')}</td>
        <td class="text-end">Rp ${barang.nilai_penjualan.toLocaleString('id-ID')}</td>`;
    } else if (type === 'barang_masuk') {
      html += `
        <td class="text-end text-info fw-bold">+${barang.barang_masuk.toLocaleString('id-ID')}</td>
        <td class="text-end">Rp ${barang.nilai_barang_masuk.toLocaleString('id-ID')}</td>`;
    } else if (type === 'barang_keluar') {
      html += `
        <td class="text-end text-warning fw-bold">-${barang.barang_keluar.toLocaleString('id-ID')}</td>
        <td class="text-end">Rp ${barang.nilai_barang_keluar.toLocaleString('id-ID')}</td>`;
    } else if (type === 'penyesuaian') {
      html += `
        <td class="text-end ${barang.penyesuaian > 0 ? 'text-success' : 'text-danger'} fw-bold">${barang.penyesuaian > 0 ? '+' : ''}${barang.penyesuaian.toLocaleString('id-ID')}</td>
        <td class="text-end">Rp ${Math.abs(barang.nilai_penyesuaian).toLocaleString('id-ID')}</td>`;
    }
    
    html += `
        <td class="text-center">
          <button class="btn btn-sm btn-outline-primary" onclick="showDetail(${barang.barang_id}, '${tanggal}', '${type === 'semua' ? (barang.pembelian > 0 ? 'pembelian' : barang.penjualan > 0 ? 'penjualan' : 'penyesuaian') : type}')" title="Lihat Detail">
            <i class="bi bi-eye"></i>
          </button>
        </td>
      </tr>
    `;
  });
  
  html += `
        </tbody>
      </table>
    </div>
  `;
  
  return html;
}

function showDetail(barangId, tanggal, jenis) {
  // Close detail barang modal first
  const detailBarangModal = bootstrap.Modal.getInstance(document.getElementById('detailBarangModal'));
  if (detailBarangModal) {
    detailBarangModal.hide();
  }
  
  const modal = new bootstrap.Modal(document.getElementById('detailModal'));
  const titleMap = {
    'pembelian': '<i class="bi bi-cart-plus text-success"></i> Detail Pembelian',
    'penjualan': '<i class="bi bi-cart-dash text-danger"></i> Detail Penjualan',
    'barang_masuk': '<i class="bi bi-box-arrow-in-down text-info"></i> Detail Barang Masuk',
    'barang_keluar': '<i class="bi bi-box-arrow-up text-warning"></i> Detail Barang Keluar',
    'penyesuaian': '<i class="bi bi-arrow-left-right text-primary"></i> Detail Penyesuaian'
  };
  
  document.getElementById('detailModalTitle').innerHTML = titleMap[jenis] || 'Detail';
  document.getElementById('detailContent').innerHTML = `
    <div class="text-center py-5">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>
  `;
  
  modal.show();
  
  // Fetch detail transaksi
  fetch(`<?= site_url('inventarisasi/histori-barang/detail') ?>?barang_id=${barangId}&tanggal=${tanggal}&jenis=${jenis}`)
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        renderDetail(data.data, jenis);
      } else {
        document.getElementById('detailContent').innerHTML = `
          <div class="alert alert-danger">${data.message}</div>
        `;
      }
    })
    .catch(err => {
      document.getElementById('detailContent').innerHTML = `
        <div class="alert alert-danger">Error: ${err.message}</div>
      `;
    });
}

function renderDetail(details, jenis) {
  if (!details || details.length === 0) {
    document.getElementById('detailContent').innerHTML = `
      <div class="alert alert-info">Tidak ada data transaksi</div>
    `;
    return;
  }
  
  let totalQty = 0;
  let totalNilai = 0;
  
  let html = `
    <div class="table-responsive">
      <table class="table table-sm table-bordered table-hover">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Waktu</th>
            <th>Aksi</th>
            <th class="text-end">Stok Awal</th>
            <th class="text-end">Perubahan</th>
            <th class="text-end">Stok Akhir</th>
            <th class="text-end">Nilai (Harga Jual)</th>
            <th>Keterangan</th>
            <th>User</th>
          </tr>
        </thead>
        <tbody>
  `;
  
  details.forEach((row, idx) => {
    totalQty += Math.abs(row.perubahan);
    totalNilai += row.nilai;
    
    html += `
      <tr>
        <td class="text-center">${idx + 1}</td>
        <td><small>${new Date(row.created_at).toLocaleString('id-ID', {
          day: '2-digit',
          month: 'short',
          year: 'numeric',
          hour: '2-digit',
          minute: '2-digit'
        })}</small></td>
        <td><span class="badge bg-secondary">${row.aksi}</span></td>
        <td class="text-end">${row.stok_awal.toLocaleString('id-ID')}</td>
        <td class="text-end ${row.perubahan > 0 ? 'text-success fw-bold' : 'text-danger fw-bold'}">
          ${row.perubahan > 0 ? '+' : ''}${row.perubahan.toLocaleString('id-ID')}
        </td>
        <td class="text-end fw-bold">${row.stok_akhir.toLocaleString('id-ID')}</td>
        <td class="text-end text-primary">Rp ${row.nilai.toLocaleString('id-ID')}</td>
        <td><small>${row.keterangan || '-'}</small></td>
        <td><small class="text-muted">${row.user_name || 'System'}</small></td>
      </tr>
    `;
  });
  
  html += `
        </tbody>
        <tfoot class="table-secondary fw-bold">
          <tr>
            <th colspan="4" class="text-end">TOTAL:</th>
            <th class="text-end">${totalQty.toLocaleString('id-ID')}</th>
            <th></th>
            <th class="text-end text-primary">Rp ${totalNilai.toLocaleString('id-ID')}</th>
            <th colspan="2"></th>
          </tr>
        </tfoot>
      </table>
    </div>
  `;
  
  document.getElementById('detailContent').innerHTML = html;
}
</script>

<?= $this->endSection() ?>
