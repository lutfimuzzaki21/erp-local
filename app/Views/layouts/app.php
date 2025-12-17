<?php
$title = $title ?? 'Casandra ERP';
$user  = session('user');
$role  = $user['role'] ?? null;

// fallback: ambil dari session('user') dulu, kalau kosong ambil session('branch_name')
$branchName = $user['branch_name'] ?? session('branch_name') ?? '-';
$plant  = $user['plant'] ?? '-';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= csrf_hash() ?>">
  <title><?= esc($title) ?></title>
  <link rel="icon" type="image/png" href="<?= base_url('uploads/logo/logo-casandra.png') ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- DataTables -->
  <link href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet">
  <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

  <style>
  .dropdown-submenu { position: relative; }
  .dropdown-submenu > .dropdown-menu { top: 0; left: 100%; margin-top: -0.25rem; display: none; }
  .dropdown-submenu:hover > .dropdown-menu { display: block; }

  .scan-item-recent {
    animation: highlightScan 2s ease-in-out;
    background: linear-gradient(45deg, #28a745, #20c997) !important;
}

@keyframes highlightScan {
    0% { 
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
    }
    50% { 
        transform: scale(1.05);
        box-shadow: 0 0 0 10px rgba(40, 167, 69, 0);
    }
    100% { 
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
    }
}

.scan-count-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    min-width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #dc3545;
    color: white;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.table-row-highlight {
    background-color: #fff3cd !important;
    animation: rowHighlight 1.5s ease-in-out;
}

@keyframes rowHighlight {
    0% { background-color: #d4edda !important; }
    100% { background-color: #fff3cd !important; }
}
  </style>
</head>
<body class="bg-gradient">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top" style="z-index: 1050;">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="https://casandraonline.com/">
      <img src="<?= base_url('uploads/logo/logo-casandra.png') ?>" alt="Logo" style="width:35px; height:35px;"> Casandra</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topnav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="topnav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/">Dashboard</a></li>
        <!-- <li class="nav-item"><a class="nav-link" href="/silver">Casandra Silver <span class="badge text-bg-secondary ms-1">Soon</span></a></li> -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Casandra Fashion</a>
          <ul class="dropdown-menu">
            <?php if (hasPermission('view_inventarisasi')): ?>
              <li class="dropdown-submenu">
                <a class="dropdown-item dropdown-toggle" href="/fashion/inventarisasi">
                  <i class="bi bi-box-seam me-2"></i> Menu Inventarisasi
                </a>
                <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="/inventarisasi">
                      <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                  </li>
                  <li class="dropdown-submenu">
                    <a class="dropdown-item dropdown-toggle" href="#">
                      <i class="bi bi-database me-2"></i> Data Master
                    </a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="/inventarisasi/data-master/database"><i class="bi bi-database me-2"></i>Lihat Database Master</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/kategori"><i class="bi bi-tags me-2"></i>Kategori</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/jenis"><i class="bi bi-diagram-3 me-2"></i>Jenis</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/warna"><i class="bi bi-palette me-2"></i>Warna</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/ukuran"><i class="bi bi-aspect-ratio me-2"></i>Ukuran</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/supplier"><i class="bi bi-truck me-2"></i>Supplier</a></li>
                    </ul>
                  </li>
                  <li class="dropdown-submenu">
                    <a class="dropdown-item dropdown-toggle" href="#">
                      <i class="bi bi-box-seam me-2"></i> Data Barang
                    </a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="/inventarisasi/barang"><i class="bi bi-box-seam me-2"></i>Data Barang</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/histori-barang"><i class="bi bi-clock-history me-2"></i>Histori Barang</a></li>
                    </ul>
                  </li>
                  <li>
                    <a class="dropdown-item" href="/inventarisasi/kreator">
                      <i class="bi bi-images me-2"></i> Kreator
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="/inventarisasi/pembelian">
                      <i class="bi bi-cart3 me-2"></i> Pembelian
                    </a>
                  </li>
                  <li class="dropdown-submenu">
                    <a class="dropdown-item dropdown-toggle" href="#">
                      <i class="bi bi-arrow-return-left me-2"></i> Retur
                    </a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="/inventarisasi/return"><i class="bi bi-arrow-return-left me-2"></i>Retur Konsumen</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/return-supplier"><i class="bi bi-arrow-return-right me-2"></i>Retur Supplier</a></li>
                    </ul>
                  </li>
                  <li class="dropdown-submenu">
                    <a class="dropdown-item dropdown-toggle" href="/inventarisasi/penjualan">
                      <i class="bi bi-bag-check me-2"></i> Penjualan
                    </a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="/inventarisasi/penjualan"><i class="bi bi-bag-check me-2"></i>Riwayat Penjualan</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/woo-sync"><i class="bi bi-cloud-arrow-down me-2"></i>Atur Webhook dan Cron</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/backup"><i class="bi bi-hdd me-2"></i>Backup WooCommerce</a></li>
                    </ul>
                  </li>
                  <li>
                    <a class="dropdown-item" href="/inventarisasi/stok-opname">
                      <i class="bi bi-clipboard-check me-2"></i> Stok Opname
                    </a>
                  </li>
                  <?php if (hasPermission('view_shipping') || hasPermission('view_riwayat_penerimaan')): ?>
                  <li class="dropdown-submenu">
                    <a class="dropdown-item dropdown-toggle" href="/inventarisasi/shipping-produksi">
                      <i class="bi bi-truck me-2"></i> Penerimaan Barang
                    </a>
                    <ul class="dropdown-menu">
                      <?php if (hasPermission('view_shipping')): ?>
                      <li><a class="dropdown-item" href="/inventarisasi/shipping-produksi"><i class="bi bi-box-arrow-in-down me-2"></i>Barang dari Produksi</a></li>
                      <?php endif; ?>
                      <?php if (hasPermission('view_riwayat_penerimaan')): ?>
                      <li><a class="dropdown-item" href="/inventarisasi/shipping-produksi/riwayat"><i class="bi bi-clock-history me-2"></i>Riwayat Penerimaan</a></li>
                      <?php endif; ?>
                    </ul>
                  </li>
                  <?php endif; ?>
                  <li>
                    <a class="dropdown-item" href="/inventarisasi/transfer">
                      <i class="bi bi-arrow-left-right me-2"></i> Transfer
                    </a>
                  </li>
                  <li class="dropdown-submenu">
                    <a class="dropdown-item dropdown-toggle" href="/inventarisasi/laporan">
                      <i class="bi bi-bar-chart-line me-2"></i> Laporan
                    </a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="/inventarisasi/laporan/stok"><i class="bi bi-boxes me-2"></i>Laporan Stok</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/laporan/pembelian"><i class="bi bi-cart3 me-2"></i>Laporan Pembelian</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/laporan/penjualan"><i class="bi bi-bag-check me-2"></i>Laporan Penjualan</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/laporan/opname"><i class="bi bi-clipboard-check me-2"></i>Laporan Opname</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/laporan/transfer"><i class="bi bi-arrow-left-right me-2"></i>Laporan Transfer</a></li>
                      <li><a class="dropdown-item" href="/inventarisasi/laporan/penerimaan"><i class="bi bi-box-arrow-in-down me-2"></i>Laporan Penerimaan</a></li>
                    </ul>
                  </li>
                </ul>
              </li>
            <?php endif; ?>
            <?php if (hasPermission('view_produksi')): ?>
              <li class="dropdown-submenu">
                <a class="dropdown-item dropdown-toggle" href="/fashion/produksi">
                  <i class="bi bi-building-gear me-2"></i> Menu Produksi
                </a>
                <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="/produksi">
                      <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                  </li>
                  <li class="dropdown-submenu">
                    <a class="dropdown-item dropdown-toggle" href="#">
                      <i class="bi bi-database me-2"></i> Data Master
                    </a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="/produksi/satuan"><i class="bi bi-rulers me-2"></i>Satuan</a></li>
                      <li><a class="dropdown-item" href="/produksi/bahan-baku"><i class="bi bi-tree me-2"></i>Bahan Baku</a></li>
                      <li><a class="dropdown-item" href="/produksi/pembelian-bahan-baku"><i class="bi bi-cart3 me-2"></i>Pembelian Bahan Baku</a></li>
                      <li><a class="dropdown-item" href="/produksi/resep-master"><i class="bi bi-journal-text me-2"></i>Resep Master</a></li>
                      <li><a class="dropdown-item" href="/produksi/resep-barang-produksi"><i class="bi bi-gear me-2"></i>Resep Barang Produksi</a></li>
                    </ul>
                  </li>
                  <li>
                    <a class="dropdown-item" href="/produksi/produksi-barang">
                      <i class="bi bi-play-circle me-2"></i> Produksi Barang
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="/produksi/data-barang-produksi">
                      <i class="bi bi-box-seam me-2"></i> Data Barang Produksi
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="/produksi/shipping-produksi">
                      <i class="bi bi-truck me-2"></i> Kirim Barang Produksi
                    </a>
                  </li>
                </ul>
              </li>
            <?php endif; ?>
            <?php if (hasPermission('view_keuangan')): ?>
              <li><a class="dropdown-item" href="/fashion/keuangan"><i class="bi bi-cash-coin me-2"></i>Menu Keuangan</a></li>
            <?php endif; ?>
          </ul>
        </li>

        <?php if (hasPermission('view_settings')): ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Pengaturan</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/users"><i class="bi bi-people me-2"></i>Manajemen User</a></li>
            <li><a class="dropdown-item" href="/roles"><i class="bi bi-shield-lock me-2"></i>Manajemen Role</a></li>
            <li><a class="dropdown-item" href="/permissions"><i class="bi bi-key me-2"></i>Manajemen Permission</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="/inventarisasi/cabang"><i class="bi bi-building me-2"></i>Manajemen Cabang</a></li>
            <li><a class="dropdown-item" href="/produksi/plant"><i class="bi bi-gear-wide-connected me-2"></i>Manajemen Produksi (Plant)</a></li>
          </ul>
        </li>
        <?php endif; ?>
        
        <?php if (hasPermission('view_activity_log')): ?>
          <li class="nav-item"><a class="nav-link" href="/logs"><i class="bi bi-activity me-1"></i>Log Activity</a></li>
        <?php endif; ?>
        
        <!-- Chat Menu -->
        <li class="nav-item">
          <a class="nav-link position-relative" href="/chat">
            <i class="bi bi-chat-dots me-1"></i>Live Chat
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="chatUnreadBadge" style="display:none;">
              0
            </span>
          </a>
        </li>
      </ul>

      <!-- Notification Bell -->
      <?php if (hasPermission('view_notifications')): ?>
      <div class="dropdown">
        <?php
        // Get pending approvals count
        $pendingCount = 0;
        $pendingStokOpname = 0;
        $pendingPembelian = 0;

        try {
            // Stok Opname pending approvals
            $stokOpnameModel = new \App\Models\StokOpnameModel();
            $pendingStokOpname = $stokOpnameModel->where('status', 'pending_approval')->countAllResults();
            $pendingCount += $pendingStokOpname;
        } catch (\Exception $e) {
            // Handle error silently
            $pendingStokOpname = 0;
        }

        try {
            // Pembelian pending verifications
            $pembelianModel = new \App\Models\PembelianModel();
            $pendingPembelian = $pembelianModel->where('status_verifikasi', 'pending')->countAllResults();
            $pendingCount += $pendingPembelian;
        } catch (\Exception $e) {
            // Handle error silently
            $pendingPembelian = 0;
        }

        try {
            // Penjualan pending verifications
            $penjualanModel = new \App\Models\RiwayatPenjualanModel();
            $pendingPenjualan = $penjualanModel->where('verifikasi', 0)->countAllResults();
            $pendingCount += $pendingPenjualan;
        } catch (\Exception $e) {
            // Handle error silently
            $pendingPenjualan = 0;
        }
        ?>
        <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-bell-fill fs-5"></i>
          <?php if ($pendingCount > 0): ?>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            <?= $pendingCount ?>
            <span class="visually-hidden">pending approvals</span>
          </span>
          <?php endif; ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" style="min-width: 300px;">
          <li><h6 class="dropdown-header">Persetujuan Pending</h6></li>
          <?php if ($pendingStokOpname > 0): ?>
          <li>
            <a class="dropdown-item d-flex align-items-center" href="/inventarisasi/stok-opname?status=pending_approval">
              <div class="me-3">
                <i class="bi bi-clipboard-check text-warning"></i>
              </div>
              <div>
                <div class="fw-bold">Stok Opname</div>
                <small class="text-muted"><?= $pendingStokOpname ?> item menunggu persetujuan</small>
              </div>
            </a>
          </li>
          <?php endif; ?>

          <?php if ($pendingPembelian > 0): ?>
          <li>
            <a class="dropdown-item d-flex align-items-center" href="/inventarisasi/pembelian?status=pending">
              <div class="me-3">
                <i class="bi bi-cart3 text-info"></i>
              </div>
              <div>
                <div class="fw-bold">Pembelian</div>
                <small class="text-muted"><?= $pendingPembelian ?> faktur menunggu verifikasi</small>
              </div>
            </a>
          </li>
          <?php endif; ?>

          <?php if ($pendingPenjualan > 0): ?>
          <li>
            <a class="dropdown-item d-flex align-items-center" href="/inventarisasi/penjualan?verifikasi=0">
              <div class="me-3">
                <i class="bi bi-bag-check text-success"></i>
              </div>
              <div>
                <div class="fw-bold">Penjualan</div>
                <small class="text-muted"><?= $pendingPenjualan ?> transaksi menunggu verifikasi</small>
              </div>
            </a>
          </li>
          <?php endif; ?>

          <?php if ($pendingCount == 0): ?>
          <li><span class="dropdown-item text-muted">Tidak ada persetujuan pending</span></li>
          <?php endif; ?>

          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-center text-primary" href="/inventarisasi">Lihat Dashboard</a></li>
        </ul>
      </div>
      <?php endif; ?>

      <div class="d-flex align-items-center gap-3 text-light small">
        <?php if ($user): ?>
          <!-- Branch selector for users with permission -->
          <?php if (hasPermission('manage_branches')): ?>
            <div class="dropdown">
              <a class="btn btn-sm btn-outline-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                <i class="bi bi-building me-1"></i>
                <?= esc(session('branch_name') ?? 'Pilih Cabang') ?>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <?php 
                  $branchModel = new \App\Models\BranchModel();
                  $branches = $branchModel->findAll();
                ?>
                <?php foreach ($branches as $b): ?>
                  <li>
                    <a class="dropdown-item <?= session('branch_filter') == $b['id'] ? 'active' : '' ?>" 
                       href="<?= site_url('inventarisasi/set-cabang/'.$b['id']) ?>">
                      <?= esc($b['name']) ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php else: ?>
            <!-- Non-admin: tampilkan cabang aktif dengan fallback -->
            <span class="opacity-75">
              Cabang: <strong><?= esc($branchName) ?></strong>
            </span>
          <?php endif; ?>
          
          <!-- Produksi/Plant -->
          <?php if (hasPermission('manage_branches')): ?>
            <div class="dropdown">
              <a class="btn btn-sm btn-outline-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                <i class="bi bi-building-gear me-1"></i>
                <?= esc(session('plant_name') ?? 'Pilih Plant') ?>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <?php 
                  $plantModel = new \App\Models\PlantModel();
                  $plants = $plantModel->findAll();
                ?>
                <?php foreach ($plants as $p): ?>
                  <li>
                    <a class="dropdown-item <?= session('plant_filter') == $p['id'] ? 'active' : '' ?>" 
                      href="<?= site_url('produksi/plant/set/'.$p['id']) ?>">
                      <?= esc($p['name']) ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php else: ?>
            <!-- Non-admin hanya lihat plant aktif -->
            <span class="opacity-75">
              Produksi: <strong><?= esc(session('plant_name') ?? '-') ?></strong>
            </span>
          <?php endif; ?>
          <span class="badge text-bg-primary">Role: <?= esc(strtoupper($role)) ?></span>
          <div class="vr"></div>
          <span><i class="bi bi-person-circle me-1"></i><?= esc($user['username']) ?></span>
          <a href="/auth/logout" class="btn btn-outline-light btn-sm" id="logoutBtn"><i class="bi bi-box-arrow-right"></i> Keluar</a>
        <?php else: ?>
          <a class="btn btn-outline-light btn-sm" href="/auth/login">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<main class="container my-4">
  <?= $this->renderSection('content') ?>
</main>

<footer class="py-4 border-top text-center small text-muted">
  <div class="container">© <?= date('Y') ?> Casandra. All rights reserved.</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
<?php if ($swal = session()->getFlashdata('swal')): ?>
<script>
  window.addEventListener('DOMContentLoaded', function(){ Swal.fire(<?= json_encode($swal) ?>); });
</script>
<?php endif; ?>

<?php if ($success = session()->getFlashdata('success')): ?>
<script>
  window.addEventListener('DOMContentLoaded', function(){
    Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: '<?= esc($success) ?>',
      timer: 3000,
      showConfirmButton: false
    });
  });
</script>
<?php endif; ?>

<?php if ($error = session()->getFlashdata('error')): ?>
<script>
  window.addEventListener('DOMContentLoaded', function(){
    Swal.fire({
      icon: 'error',
      title: 'Error!',
      text: '<?= esc($error) ?>',
      timer: 5000,
      showConfirmButton: true
    });
  });
</script>
<?php endif; ?>
</body>
</html>
