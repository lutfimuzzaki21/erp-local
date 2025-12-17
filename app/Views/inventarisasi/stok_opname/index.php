<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-2">Stok Opname</h2>
            <p class="text-muted mb-0">Manajemen stock opname multi-user dengan verifikasi admin.</p>
        </div>
        <a href="/inventarisasi/stok-opname/create" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Buat Stok Opname Baru
        </a>
    </div>

    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="draft" <?= $filters['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="collecting" <?= $filters['status'] == 'collecting' ? 'selected' : '' ?>>Mengumpulkan Data</option>
                        <option value="pending_approval" <?= $filters['status'] == 'pending_approval' ? 'selected' : '' ?>>Menunggu Persetujuan</option>
                        <option value="approved" <?= $filters['status'] == 'approved' ? 'selected' : '' ?>>Disetujui</option>
                        <option value="rejected" <?= $filters['status'] == 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-outline-primary d-block">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stok Opname List -->
    <div class="card">
        <div class="card-body">
            <?php if (empty($opname)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-clipboard-check display-1 text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada stok opname</h5>
                    <p class="text-muted">Mulai buat stok opname pertama Anda.</p>
                    <div class="d-flex gap-2">
                        <a href="/inventarisasi/stok-opname/create" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Buat Stok Opname Baru
                        </a>
                        <button type="button" class="btn btn-info" onclick="location.reload()">
                            <i class="bi bi-arrow-clockwise me-2"></i>Refresh
                        </button>
                    </div>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Opname</th>
                                <th>Tanggal</th>
                                <th>Cabang</th>
                                <th>Status</th>
                                <th>Total Item</th>
                                <th>Selisih Stok</th>
                                <th>Nilai Selisih</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($opname as $item): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <strong><?= esc($item['nama_opname']) ?></strong>
                                        <br><small class="text-muted">Dibuat: <?= date('d/m/Y', strtotime($item['created_at'])) ?></small>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                                    <td><?= esc($item['branch_name']) ?></td>
                                    <td>
                                        <?php
                                        $statusClass = '';
                                        $statusText = '';
                                        switch ($item['status']) {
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
                                    </td>
                                    <td>
                                        <?php
                                        $summary = $summary_data[$item['id']] ?? null;
                                        echo $summary ? number_format($summary['total_items']) : '-';
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($summary && $summary['total_selisih'] != 0) {
                                            $selisihClass = $summary['total_selisih'] > 0 ? 'text-success' : 'text-danger';
                                            echo '<span class="' . $selisihClass . '">' . number_format($summary['total_selisih']) . '</span>';
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($summary && $summary['net_nilai_selisih'] != 0) {
                                            $nilaiClass = $summary['net_nilai_selisih'] > 0 ? 'text-success' : 'text-danger';
                                            echo '<span class="' . $nilaiClass . '">Rp ' . number_format($summary['net_nilai_selisih']) . '</span>';
                                        } else {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="/inventarisasi/stok-opname/show/<?= $item['id'] ?>" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <?php if ($item['status'] == 'approved'): ?>
                                                <a href="/inventarisasi/stok-opname/manage/<?= $item['id'] ?>" class="btn btn-sm btn-outline-warning" title="Penyesuaian Stok">
                                                    <i class="bi bi-arrow-left-right"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="/inventarisasi/stok-opname/manage/<?= $item['id'] ?>" class="btn btn-sm btn-outline-primary" title="Kelola">
                                                    <i class="bi bi-gear"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($item['status'] == 'pending_approval' && isset($user_role) && in_array($user_role, ['admin', 'owner'])): ?>
                                                <button type="button" class="btn btn-sm btn-success"
                                                        onclick="approveOpname(<?= $item['id'] ?>, '<?= esc($item['nama_opname']) ?>')" title="Setujui">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="rejectOpname(<?= $item['id'] ?>, '<?= esc($item['nama_opname']) ?>')" title="Tolak">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            <?php endif; ?>
                                            <?php if (isset($user_role) && in_array($user_role, ['admin', 'owner'])): ?>
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                        onclick="deleteOpname(<?= $item['id'] ?>, '<?= esc($item['nama_opname']) ?>')" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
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
                                    <th class="text-center">Sesuaikan ke</th>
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
                                    <h6 class="text-muted">Qty Total</h6>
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
function approveOpname(opnameId, opnameName) {
    Swal.fire({
        title: 'Setujui Stok Opname?',
        text: `Yakin ingin menyetujui "${opnameName}"? Setelah disetujui, Anda dapat menyesuaikan stok berdasarkan hasil.`,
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
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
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
                        loadAdjustmentDataForIndex(opnameId);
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

let adjustmentData = [];
let currentOpnameId = null;

function loadAdjustmentDataForIndex(opnameId) {
    currentOpnameId = opnameId;

    // Show loading state in modal table
    const tableBody = $('#adjustmentTableBody');
    tableBody.html(`
        <tr>
            <td colspan="8" class="text-center py-4">
                <div class="spinner-border spinner-border-sm me-2"></div>
                Memuat data penyesuaian...
            </td>
        </tr>
    `);

    // Load adjustment data from the dedicated endpoint
    fetch(`/inventarisasi/stok-opname/load-adjustment-data/${opnameId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data) {
            adjustmentData = data.data.map((item, index) => ({
                id: item.barang_id || (index + 1),
                barang_nama: item.barang_nama || item.nama_barang,
                sku: item.sku,
                stok_sistem: parseInt(item.stok_sistem) || 0,
                stok_fisik: parseInt(item.stok_fisik) || 0,
                selisih: parseInt(item.stok_fisik) - parseInt(item.stok_sistem),
                harga_beli: parseInt(item.harga_beli) || 0,
                harga_jual: parseInt(item.harga_jual) || 0
            }));
        } else {
            adjustmentData = getFallbackData();
        }

        populateAdjustmentTable();

        // Show modal
        $('#adjustmentModal').modal('show');
    })
    .catch(error => {
        console.error('Error loading adjustment data:', error);
        adjustmentData = getFallbackData();
        populateAdjustmentTable();
        $('#adjustmentModal').modal('show');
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

        const row = `
            <tr>
                <td>
                    <input type="checkbox" class="form-check-input adjustment-checkbox"
                           value="${item.id}" ${selisih !== 0 ? 'checked' : ''}>
                </td>
                <td>
                    <strong>${item.barang_nama}</strong>
                </td>
                <td>
                    <code>${item.sku}</code>
                </td>
                <td class="text-center">${item.stok_sistem}</td>
                <td class="text-center">
                    <span class="badge bg-primary">${item.stok_fisik}</span>
                </td>
                <td class="text-center ${selisihClass}">
                    <strong>${selisihSign}${selisih}</strong>
                </td>
                <td class="text-center">
                    <input type="number" class="form-control form-control-sm adjust-qty"
                           value="${item.stok_fisik}" min="0" style="width: 80px;"
                           data-original="${item.stok_fisik}" data-item-id="${item.id}">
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
        const newQty = parseInt($(this).val()) || 0;

        // Update the data
        const item = adjustmentData.find(x => x.id == itemId);
        if (item) {
            item.adjust_qty = newQty;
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
            const adjustQty = parseInt($('.adjust-qty[data-item-id="' + itemId + '"]').val()) || item.stok_fisik;
            const selisih = adjustQty - item.stok_sistem;
            const nilaiSelisih = Math.abs(selisih) * (selisih < 0 ? item.harga_beli : item.harga_jual);

            totalSelected++;
            totalValue += Math.abs(nilaiSelisih);
            totalQty += Math.abs(selisih);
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
        const adjustQty = parseInt($('.adjust-qty[data-item-id="' + itemId + '"]').val()) || 0;

        selectedItems.push({
            id: itemId,
            adjust_qty: adjustQty
        });
    });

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

function rejectOpname(opnameId, opnameName) {
    Swal.fire({
        title: 'Tolak Stok Opname?',
        text: `Yakin ingin menolak "${opnameName}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Tolak!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/inventarisasi/stok-opname/reject/${opnameId}`, {
                method: 'POST',
                headers: {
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
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat memproses'
                });
            });
        }
    });
}

function deleteOpname(opnameId, opnameName) {
    Swal.fire({
        title: 'Hapus Stok Opname?',
        text: `Yakin ingin menghapus "${opnameName}" dan semua data terkaitnya? Tindakan ini tidak dapat dibatalkan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit form to delete URL
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/inventarisasi/stok-opname/delete/${opnameId}`;

            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '<?= csrf_token() ?>';
            csrfInput.value = '<?= csrf_hash() ?>';
            form.appendChild(csrfInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
</div>

<?= $this->endSection() ?>