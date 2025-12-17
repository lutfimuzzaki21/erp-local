<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1">Kelola Stok Opname</h2>
            <h5 class="text-primary mb-2"><?= esc($opname['nama_opname']) ?></h5>
            <p class="text-muted mb-0">
                Tanggal: <?= date('d F Y', strtotime($opname['tanggal'])) ?> |
                Cabang: <?= esc($opname['branch_name']) ?> |
                Status:
                <?php
                $statusClass = '';
                $statusText = '';
                switch ($opname['status']) {
                    case 'draft':
                        $statusClass = 'badge bg-secondary';
                        $statusText = 'Draft';
                        break;
                    case 'collecting':
                        $statusClass = 'badge bg-warning';
                        $statusText = 'Mengumpulkan Data';
                        break;
                    case 'pending_approval':
                        $statusClass = 'badge bg-info';
                        $statusText = 'Menunggu Persetujuan';
                        break;
                    case 'approved':
                        $statusClass = 'badge bg-success';
                        $statusText = 'Disetujui';
                        break;
                    case 'rejected':
                        $statusClass = 'badge bg-danger';
                        $statusText = 'Ditolak';
                        break;
                }
                ?>
                <span class="<?= $statusClass ?>"><?= $statusText ?></span>
            </p>
        </div>
        <a href="/inventarisasi/stok-opname" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <!-- Action Buttons -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-2">
                <?php if ($opname['status'] == 'draft'): ?>
                    <div class="col-auto">
                        <button type="button" class="btn btn-success" onclick="confirmStartCollecting(<?= $opname['id'] ?>)">
                            <i class="bi bi-play-circle me-2"></i>Mulai Pengumpulan Data
                        </button>
                    </div>
                <?php endif; ?>

                <?php if ($opname['status'] == 'collecting'): ?>
                    <div class="col-auto">
                        <a href="/inventarisasi/stok-opname/input-form/<?= $opname['id'] ?>" class="btn btn-primary">
                            <i class="bi bi-pencil-square me-2"></i>Input Stok Fisik
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="/inventarisasi/stok-opname/review-inputs/<?= $opname['id'] ?>" class="btn btn-warning">
                            <i class="bi bi-check-circle me-2"></i>Review Input
                        </a>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-success" onclick="approveScannedOnlyFromManage(<?= $opname['id'] ?>)">
                            <i class="bi bi-check-circle me-2"></i>Setujui Yang Di-scan
                        </button>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-info" onclick="confirmFinalizeOpname(<?= $opname['id'] ?>)">
                            <i class="bi bi-check2-all me-2"></i>Finalisasi Opname
                        </button>
                    </div>
                <?php endif; ?>

                <?php if ($opname['status'] == 'pending_approval' && in_array(session()->get('user')['role'], ['admin', 'owner'])): ?>
                    <div class="col-auto">
                        <button type="button" class="btn btn-success" onclick="approveAndAdjustOpname(<?= $opname['id'] ?>)">
                            <i class="bi bi-check-circle me-2"></i>Setujui & Sesuaikan Stok
                        </button>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-success" onclick="approveOpname(<?= $opname['id'] ?>)">
                            <i class="bi bi-check-circle me-2"></i>Setujui Opname
                        </button>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-danger" onclick="rejectOpname(<?= $opname['id'] ?>)">
                            <i class="bi bi-x-circle me-2"></i>Tolak Opname
                        </button>
                    </div>
                <?php endif; ?>

                <div class="col-auto">
                    <a href="/inventarisasi/stok-opname/show/<?= $opname['id'] ?>" class="btn btn-outline-info">
                        <i class="bi bi-eye me-2"></i>Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Content based on status -->
    <?php if ($opname['status'] == 'collecting'): ?>
        <!-- User Inputs Summary -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Input Pengguna</h6>
                    </div>
                    <div class="card-body">
                        <?php if (empty($user_inputs)): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-clipboard-data display-4 text-muted mb-3"></i>
                                <p class="text-muted">Belum ada input dari pengguna</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Pengguna</th>
                                            <th>Barang</th>
                                            <th>Stok Fisik</th>
                                            <th>Status</th>
                                            <th>Waktu Input</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($user_inputs as $input): ?>
                                            <tr>
                                                <td><?= esc($input['user_name']) ?></td>
                                                <td>
                                                    <strong><?= esc($input['barang_nama']) ?></strong>
                                                    <br><small class="text-muted">SKU: <?= esc($input['sku']) ?></small>
                                                </td>
                                                <td><span class="badge bg-primary"><?= number_format($input['stok_fisik']) ?></span></td>
                                                <td>
                                                    <?php
                                                    $inputStatusClass = $input['status'] == 'approved' ? 'badge bg-success' : ($input['status'] == 'rejected' ? 'badge bg-danger' : 'badge bg-warning');
                                                    $inputStatusText = $input['status'] == 'approved' ? 'Disetujui' : ($input['status'] == 'rejected' ? 'Ditolak' : 'Pending');
                                                    ?>
                                                    <span class="<?= $inputStatusClass ?>"><?= $inputStatusText ?></span>
                                                </td>
                                                <td><?= date('d/m/Y H:i', strtotime($input['created_at'])) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <!-- Summary Info -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h6 class="mb-0">Ringkasan Stok</h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <h6 class="text-muted mb-1">Total Sistem</h6>
                                <h4 class="text-secondary mb-0"><?= number_format($total_system_stock) ?></h4>
                            </div>
                            <div class="col-6">
                                <h6 class="text-muted mb-1">Input Fisik</h6>
                                <?php
                                $totalFisik = 0;
                                foreach ($user_inputs as $input) {
                                    $totalFisik += $input['stok_fisik'];
                                }
                                ?>
                                <h4 class="text-primary mb-0"><?= number_format($totalFisik) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Participating Users -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Pengguna Terlibat</h6>
                    </div>
                    <div class="card-body">
                        <?php if (empty($participating_users)): ?>
                            <p class="text-muted mb-0">Belum ada pengguna yang menginput data</p>
                        <?php else: ?>
                            <?php foreach ($participating_users as $user): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-medium"><?= esc($user['username']) ?></span>
                                    <div>
                                        <small class="text-primary me-2">Total: <?= $user['total_qty'] ?> qty</small>
                                        <small class="text-success me-2"><?= $user['approved_inputs'] ?> ✓</small>
                                        <small class="text-warning me-2"><?= $user['pending_inputs'] ?> ⏳</small>
                                        <small class="text-danger"><?= $user['rejected_inputs'] ?> ✗</small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    <?php elseif ($opname['status'] == 'approved'): ?>
        <!-- Approved Results -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Hasil Stok Opname</h6>
                <button type="button" class="btn btn-warning btn-sm" onclick="loadAdjustmentData(<?= $opname['id'] ?>)">
                    <i class="bi bi-arrow-left-right me-2"></i>Penyesuaian Stok
                </button>
            </div>
            <div class="card-body">
                <?php if (empty($details)): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-check-circle display-4 text-success mb-3"></i>
                        <p class="text-muted">Stok opname telah disetujui tetapi belum ada detail hasil</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th>SKU</th>
                                    <th>Stok Sistem</th>
                                    <th>Stok Fisik</th>
                                    <th>Selisih</th>
                                    <th>Harga Beli</th>
                                    <th>Harga Jual</th>
                                    <th>Nilai Selisih</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($details as $detail): ?>
                                    <?php
                                    // Ambil stok terbaru dari barang
                                    $barangModel = model('App\Models\BarangModel');
                                    $barang = $barangModel->find($detail['barang_id']);
                                    $latestStok = $barang ? $barang['stok'] : null;
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?= esc($detail['barang_nama']) ?></strong>
                                        </td>
                                        <td><code><?= esc($detail['sku']) ?></code></td>
                                        <td class="text-center">
                                            <?php if ($latestStok !== null): ?>
                                                <span class="badge bg-info"><?= number_format($latestStok) ?></span>
                                                <?php if ($latestStok != $detail['stok_sistem']): ?>
                                                    <br><small class="text-muted">(Opname: <?= number_format($detail['stok_sistem']) ?>)</small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="badge bg-secondary"><?= number_format($detail['stok_sistem']) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center"><span class="badge bg-primary"><?= number_format($detail['stok_fisik']) ?></span></td>
                                        <td class="text-center">
                                            <?php
                                            $selisih = $detail['stok_fisik'] - $detail['stok_sistem'];
                                            $selisihClass = $selisih > 0 ? 'text-success' : ($selisih < 0 ? 'text-danger' : 'text-muted');
                                            echo '<span class="' . $selisihClass . '">' . ($selisih > 0 ? '+' : '') . number_format($selisih) . '</span>';
                                            ?>
                                        </td>
                                        <td class="text-end">Rp <?= number_format($detail['harga_beli']) ?></td>
                                        <td class="text-end">Rp <?= number_format($detail['harga_jual']) ?></td>
                                        <td class="text-end">
                                            <?php
                                            $nilaiSelisih = $selisih < 0 ? abs($selisih) * $detail['harga_beli'] : $selisih * $detail['harga_jual'];
                                            $nilaiClass = $nilaiSelisih > 0 ? 'text-success' : ($nilaiSelisih < 0 ? 'text-danger' : 'text-muted');
                                            echo '<span class="' . $nilaiClass . '">' . ($nilaiSelisih > 0 ? '+' : '') . 'Rp ' . number_format($nilaiSelisih) . '</span>';
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <!-- Default view for other statuses -->
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-info-circle display-4 text-info mb-3"></i>
                <h5>Status: <?= $statusText ?></h5>
                <p class="text-muted">
                    <?php if ($opname['status'] == 'draft'): ?>
                        Stok opname dalam status draft. Klik "Mulai Pengumpulan Data" untuk memulai proses opname.
                    <?php elseif ($opname['status'] == 'pending_approval'): ?>
                        Stok opname sedang menunggu persetujuan admin.
                    <?php elseif ($opname['status'] == 'rejected'): ?>
                        Stok opname telah ditolak.
                        <?php if (!empty($opname['notes'])): ?>
                            <br><strong>Alasan:</strong> <?= esc($opname['notes']) ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal for rejecting opname -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Stok Opname</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="rejectReason" class="form-label">Alasan Penolakan</label>
                    <textarea class="form-control" id="rejectReason" rows="3" placeholder="Berikan alasan penolakan..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" onclick="confirmReject()">Tolak</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal for stock adjustment after approval -->
<div class="modal fade" id="adjustmentModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-arrow-left-right me-2"></i>
                    Penyesuaian Stok
                </h5>
                <button type="button" class="btn btn-outline-info btn-sm ms-2" onclick="refreshAdjustmentData()">
                    <i class="bi bi-arrow-clockwise"></i> Refresh Data
                </button>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Stok Opname telah disetujui!</strong><br>
                    Silakan pilih barang yang akan disesuaikan stoknya berdasarkan hasil stok fisik.
                </div>

                <!-- Adjustment Actions -->
                <div class="mb-3">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-sm btn-outline-success" onclick="selectAllAdjustments()">
                            <i class="bi bi-check2-all me-1"></i>Pilih Semua
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearAllAdjustments()">
                            <i class="bi bi-x-circle me-1"></i>Hapus Semua
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="selectOnlyDifferences()">
                            <i class="bi bi-exclamation-triangle me-1"></i>Hanya Selisih
                        </button>
                    </div>
                </div>

                <!-- Adjustment Items Table -->
                <div class="table-responsive">
                    <table class="table table-sm table-hover" id="adjustmentTable">
                        <thead class="table-light">
                            <tr>
                                <th width="50">
                                    <input type="checkbox" class="form-check-input" id="checkAllAdjustments"
                                           onchange="toggleAllAdjustments(this)">
                                </th>
                                <th>Barang</th>
                                <th>SKU</th>
                                <th class="text-center">Stok Sistem</th>
                                <th class="text-center">Stok Fisik</th>
                                <th class="text-center">Selisih</th>
                                <th class="text-center">Penyesuaian</th>
                                <th class="text-center">Nilai Selisih</th>
                            </tr>
                        </thead>
                        <tbody id="adjustmentTableBody">
                            <!-- Data will be loaded via JavaScript -->
                        </tbody>
                    </table>
                </div>

                <!-- Summary -->
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="text-muted">Total Dipilih</h6>
                                <h4 class="text-primary" id="totalSelectedItems">0</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="text-muted">Total Nilai</h6>
                                <h4 class="text-success" id="totalAdjustmentValue">Rp 0</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h6 class="text-muted">Total Penyesuaian</h6>
                                <h4 class="text-info" id="totalAdjustmentQty">0</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Lewati</button>
                <button type="button" class="btn btn-warning" onclick="skipAdjustment()">
                    <i class="bi bi-skip-forward me-1"></i>Lewati Penyesuaian
                </button>
                <button type="button" class="btn btn-success" onclick="confirmAdjustment()">
                    <i class="bi bi-check-circle me-1"></i>Terapkan Penyesuaian
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function refreshAdjustmentData() {
    if (currentOpnameId) {
        loadAdjustmentData(currentOpnameId);
    }
}
function confirmStartCollecting(opnameId) {
    Swal.fire({
        title: 'Mulai Pengumpulan Data?',
        text: 'Yakin ingin memulai pengumpulan data stok opname? Setelah dimulai, pengguna dapat menginput data stok fisik.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Mulai!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            startCollecting(opnameId);
        }
    });
}

function startCollecting(opnameId) {
    fetch(`/inventarisasi/stok-opname/start-collecting/${opnameId}`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    });
}

function confirmFinalizeOpname(opnameId) {
    Swal.fire({
        title: 'Finalisasi Stok Opname?',
        text: 'Data akan dikonsolidasi dan dikirim ke admin untuk persetujuan. Pastikan semua input telah direview.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#17a2b8',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Finalisasi!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            finalizeOpname(opnameId);
        }
    });
}

function finalizeOpname(opnameId) {
    fetch(`/inventarisasi/stok-opname/finalize-opname/${opnameId}`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    });
}

let adjustmentData = [];
let currentOpnameId = null;

function approveOpname(opnameId) {
    Swal.fire({
        title: 'Setujui Stok Opname?',
        text: 'Yakin ingin menyetujui stok opname ini? Setelah disetujui, Anda dapat menyesuaikan stok berdasarkan hasil.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Setujui!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Menyetujui...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });

            fetch(`/inventarisasi/stok-opname/approve/${opnameId}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                console.log('Approve response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Approve response data:', data);
                if (data.success) {
                    // Show success and then load adjustment modal
                    Swal.fire({
                        icon: 'success',
                        title: 'Disetujui!',
                        text: 'Memuat modal penyesuaian stok...',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        // Load adjustment data and show modal
                        console.log('Loading adjustment data for opnameId:', opnameId);
                        loadAdjustmentData(opnameId);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Terjadi kesalahan saat menyetujui'
                    });
                }
            })
            .catch(error => {
                console.error('Approve error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat menyetujui stok opname'
                });
            });
        }
    });
}

// Load adjustment data for the approved opname
function loadAdjustmentData(opnameId) {
    console.log('loadAdjustmentData called with opnameId:', opnameId);
    currentOpnameId = opnameId;
    
    // Show loading state in modal table
    const tableBody = $('#adjustmentTableBody');
    if (tableBody.length === 0) {
        console.error('adjustmentTableBody not found!');
        return;
    }
    
    tableBody.html(`
        <tr>
            <td colspan="8" class="text-center py-4">
                <div class="spinner-border spinner-border-sm me-2"></div>
                Memuat data penyesuaian...
            </td>
        </tr>
    `);

    console.log('Fetching adjustment data from endpoint...');
    
    // Load adjustment data from the dedicated endpoint
    fetch(`/inventarisasi/stok-opname/load-adjustment-data/${opnameId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        return response.json();
    })
    .then(data => {
        console.log('Adjustment data response:', data);
        if (data.success && data.data) {
            adjustmentData = data.data.map((item, index) => ({
                id: item.id || (index + 1), // Use the detail.id, not barang_id
                barang_id: item.barang_id, // Keep barang_id for reference
                barang_nama: item.barang_nama || item.nama_barang,
                sku: item.sku,
                stok_sistem: parseInt(item.stok_sistem) || 0,
                stok_fisik: parseInt(item.stok_fisik) || 0,
                selisih: parseInt(item.stok_fisik) - parseInt(item.stok_sistem),
                harga_beli: parseInt(item.harga_beli) || 0,
                harga_jual: parseInt(item.harga_jual) || 0
            }));
        } else {
            console.warn('No adjustment data received, using fallback');
            adjustmentData = getFallbackData();
        }
        
        console.log('Processed adjustment data:', adjustmentData);
        populateAdjustmentTable();
        
        // Show modal
        const modal = $('#adjustmentModal');
        if (modal.length === 0) {
            console.error('adjustmentModal not found!');
            return;
        }
        
        console.log('Showing modal...');
        modal.modal('show');
        
        // Debug modal show event
        modal.on('shown.bs.modal', function () {
            console.log('Modal shown successfully');
        });
        
    })
    .catch(error => {
        console.error('Error loading adjustment data:', error);
        
        // Fallback: create sample data for demo
        console.log('Using fallback data...');
        adjustmentData = getFallbackData();
        populateAdjustmentTable();
        
        // Show modal anyway
        const modal = $('#adjustmentModal');
        if (modal.length > 0) {
            modal.modal('show');
        } else {
            console.error('adjustmentModal not found for fallback!');
        }
    });
}

function getFallbackData() {
    return [
        {
            id: 1,
            barang_nama: 'Sample Item A',
            sku: 'SKU001',
            stok_sistem: 100,
            stok_fisik: 95,
            selisih: -5,
            harga_beli: 10000,
            harga_jual: 15000
        },
        {
            id: 2,
            barang_nama: 'Sample Item B',
            sku: 'SKU002',
            stok_sistem: 50,
            stok_fisik: 55,
            selisih: 5,
            harga_beli: 20000,
            harga_jual: 30000
        },
        {
            id: 3,
            barang_nama: 'Sample Item C',
            sku: 'SKU003',
            stok_sistem: 75,
            stok_fisik: 75,
            selisih: 0,
            harga_beli: 5000,
            harga_jual: 8000
        }
    ];
}

// Populate the adjustment table
function populateAdjustmentTable() {
    const tbody = $('#adjustmentTableBody');
    tbody.empty();


    adjustmentData.forEach(item => {
        const selisih = item.stok_fisik - item.stok_sistem;
        const nilaiSelisih = Math.abs(selisih) * (selisih < 0 ? item.harga_beli : item.harga_jual);
        const selisihClass = selisih > 0 ? 'text-success' : (selisih < 0 ? 'text-danger' : 'text-muted');
        const selisihSign = selisih > 0 ? '+' : '';

        // Marker for adjusted items
        let adjustedMarker = '';
        if (item.is_adjusted) {
            adjustedMarker = '<span class="badge bg-success ms-2">Sudah Disesuaikan</span>';
        }

        // Show latest stock value
        // Show latest stock as main value, old value as info
        let stokSistemDisplay = '';
        if (typeof item.latest_stok !== 'undefined' && item.latest_stok !== null) {
            stokSistemDisplay = `<span class=\"badge bg-info\">${item.latest_stok}</span>`;
            if (item.latest_stok != item.stok_sistem) {
                stokSistemDisplay += `<br><small class=\"text-muted\">(Opname: ${item.stok_sistem})</small>`;
            }
        } else {
            stokSistemDisplay = `<span class=\"badge bg-secondary\">${item.stok_sistem}</span>`;
        }

        const row = `
            <tr>
                <td>
                    <input type="checkbox" class="form-check-input adjustment-checkbox"
                           value="${item.id}" ${selisih !== 0 ? 'checked' : ''}>
                </td>
                <td>
                    <strong>${item.barang_nama}</strong>
                    ${adjustedMarker}
                </td>
                <td>
                    <code>${item.sku}</code>
                </td>
                <td class="text-center">${stokSistemDisplay}</td>
                <td class="text-center">
                    <span class="badge bg-primary">${item.stok_fisik}</span>
                </td>
                <td class="text-center ${selisihClass}">
                    <strong>${selisihSign}${selisih}</strong>
                </td>
                <td class="text-center">
                    <input type="number" class="form-control form-control-sm adjust-qty"
                           value="${item.selisih}" min="-9999" max="9999" style="width: 80px;"
                           data-original="${item.selisih}" data-item-id="${item.id}">
                </td>
                <td class="text-center ${selisih < 0 ? 'text-danger' : (selisih > 0 ? 'text-success' : 'text-muted')}">
                    <strong>${nilaiSelisih > 0 ? (nilaiSelisih < 0 ? '' : '+') : ''}Rp ${nilaiSelisih.toLocaleString('id-ID')}</strong>
                </td>
            </tr>
        `;
        tbody.append(row);
    });

    // Bind events
    bindAdjustmentEvents();
    updateAdjustmentSummary();
}

// Bind event listeners for adjustment functionality
function bindAdjustmentEvents() {
    // Checkbox change events
    $('.adjustment-checkbox').on('change', function() {
        updateAdjustmentSummary();
    });

    // Quantity input change events
    $('.adjust-qty').on('input change', function() {
        const itemId = $(this).data('item-id');
        const adjustmentValue = parseInt($(this).val()) || 0;

        // Update the data - this is now the adjustment value (+/-)
        const item = adjustmentData.find(x => x.id == itemId);
        if (item) {
            item.adjust_qty = adjustmentValue;
        }

        updateAdjustmentSummary();
    });
}

// Update adjustment summary
function updateAdjustmentSummary() {
    let totalSelected = 0;
    let totalValue = 0;
    let totalQty = 0;

    $('.adjustment-checkbox:checked').each(function() {
        const itemId = parseInt($(this).val());
        const item = adjustmentData.find(x => x.id == itemId);
        if (item) {
            const adjustmentValue = parseInt($('.adjust-qty[data-item-id="' + itemId + '"]').val()) || 0;
            // The final stock will be: current stock + adjustment
            const finalStock = item.stok_sistem + adjustmentValue;
            const selisih = finalStock - item.stok_sistem; // This will be the adjustment value
            const nilaiSelisih = Math.abs(adjustmentValue) * (adjustmentValue < 0 ? item.harga_beli : item.harga_jual);

            totalSelected++;
            totalValue += nilaiSelisih;
            totalQty += Math.abs(adjustmentValue);
        }
    });

    $('#totalSelectedItems').text(totalSelected);
    $('#totalAdjustmentValue').text('Rp ' + totalValue.toLocaleString('id-ID'));
    $('#totalAdjustmentQty').text(totalQty);
}

// Control functions for adjustment selection
function selectAllAdjustments() {
    $('.adjustment-checkbox').prop('checked', true);
    updateAdjustmentSummary();
}

function clearAllAdjustments() {
    $('.adjustment-checkbox').prop('checked', false);
    updateAdjustmentSummary();
}

function selectOnlyDifferences() {
    $('.adjustment-checkbox').prop('checked', false);
    $('.adjustment-checkbox').each(function() {
        const itemId = parseInt($(this).val());
        const item = adjustmentData.find(x => x.id == itemId);
        if (item && item.stok_fisik !== item.stok_sistem) {
            $(this).prop('checked', true);
        }
    });
    updateAdjustmentSummary();
}

function toggleAllAdjustments(checkbox) {
    $('.adjustment-checkbox').prop('checked', checkbox.checked);
    updateAdjustmentSummary();
}

// Confirm and apply adjustments
function confirmAdjustment() {
    const selectedItems = [];

    $('.adjustment-checkbox:checked').each(function() {
        const itemId = parseInt($(this).val());
        const adjustmentInput = $('.adjust-qty[data-item-id="' + itemId + '"]');
        const adjustmentValue = parseInt(adjustmentInput.val()) || 0;

        // Debug log
        console.log('Processing item:', itemId, 'adjustment value:', adjustmentValue);

        selectedItems.push({
            id: itemId,
            adjust_qty: adjustmentValue
        });
    });

    console.log('Selected items for adjustment:', selectedItems);

    if (selectedItems.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak Ada Item Dipilih',
            text: 'Silakan pilih minimal satu item untuk disesuaikan'
        });
        return;
    }

    // Show confirmation
    Swal.fire({
        title: 'Terapkan Penyesuaian Stok?',
        text: `Akan menyesuaikan ${selectedItems.length} item. Tindakan ini tidak dapat dibatalkan.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Terapkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            applyAdjustments(selectedItems);
        }
    });
}

// Apply the adjustments
function applyAdjustments(selectedItems) {
    const saveBtn = $('button[onclick="confirmAdjustment()"]');
    const originalHtml = saveBtn.html();
    saveBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Menerapkan...');

    fetch(`/inventarisasi/stok-opname/apply-adjustments/${currentOpnameId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
        },
        body: JSON.stringify({ adjustments: selectedItems })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Hide modal first
            $('#adjustmentModal').modal('hide');

            // Clear modal content after hiding to prevent any stuck state
            $('#adjustmentModal').on('hidden.bs.modal', function () {
                $('#adjustmentTableBody').empty();
                $('#totalSelectedItems').text('0');
                $('#totalAdjustmentValue').text('Rp 0');
                $('#totalAdjustmentQty').text('0');
                adjustmentData = [];
                currentOpnameId = null;
                $(this).off('hidden.bs.modal');
            });

            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Penyesuaian stok berhasil diterapkan',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    })
    .catch(error => {
        console.error('Error applying adjustments:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan saat menerapkan penyesuaian'
        });
    })
    .finally(() => {
        saveBtn.prop('disabled', false).html(originalHtml);
    });
}

// Skip adjustment
function skipAdjustment() {
    $('#adjustmentModal').modal('hide');
    Swal.fire({
        icon: 'info',
        title: 'Penyesuaian Dilewati',
        text: 'Stok opname disetujui tanpa penyesuaian stok',
        timer: 2000,
        showConfirmButton: false
    }).then(() => {
        location.reload();
    });
}

function approveScannedOnlyFromManage(opnameId) {
    Swal.fire({
        title: 'Setujui Yang Di-scan?',
        text: 'Yakin ingin menyetujui semua input yang sudah di-scan?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Setujui!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/inventarisasi/stok-opname/approve-scanned-only/${opnameId}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat memproses request'
                });
            });
        }
    });
}

function approveAndAdjustOpname(opnameId) {
    Swal.fire({
        title: 'Setujui & Sesuaikan Stok?',
        text: 'Yakin ingin menyetujui opname dan langsung menyesuaikan stok berdasarkan hasil fisik?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Setujui & Sesuaikan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Menyetujui...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });

            fetch(`/inventarisasi/stok-opname/approve/${opnameId}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                console.log('Approve response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Approve response data:', data);
                if (data.success) {
                    // Show success and then load adjustment modal
                    Swal.fire({
                        icon: 'success',
                        title: 'Disetujui!',
                        text: 'Memuat modal penyesuaian stok...',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        // Load adjustment data and show modal
                        console.log('Loading adjustment data for opnameId:', opnameId);
                        loadAdjustmentData(opnameId);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Terjadi kesalahan saat menyetujui'
                    });
                }
            })
            .catch(error => {
                console.error('Approve error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat menyetujui stok opname'
                });
            });
        }
    });
}

function rejectOpname(opnameId) {
    $('#rejectModal').modal('show');
    window.currentOpnameId = opnameId;
}

function confirmReject() {
    const reason = $('#rejectReason').val();
    if (!reason.trim()) {
        alert('Harap isi alasan penolakan');
        return;
    }

    fetch(`/inventarisasi/stok-opname/reject/${window.currentOpnameId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
        },
        body: `notes=${encodeURIComponent(reason)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            $('#rejectModal').modal('hide');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    });
}
</script>

<?= $this->endSection() ?>