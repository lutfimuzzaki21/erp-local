<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1">Review Input Stok</h2>
            <h5 class="text-primary mb-2"><?= esc($opname['nama_opname']) ?></h5>
            <p class="text-muted mb-0">
                Tanggal: <?= date('d F Y', strtotime($opname['tanggal'])) ?> |
                Cabang: <?= esc($opname['branch_name']) ?>
            </p>
        </div>
        <a href="/inventarisasi/stok-opname/manage/<?= $opname['id'] ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <!-- Summary -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row text-center">
                <?php
                $totalHargaJual = 0;
                $totalHargaBeli = 0;
                $uniqueUsers = array_unique(array_column($pending_inputs, 'user_id'));
                $uniqueBarang = array_unique(array_column($pending_inputs, 'barang_id'));

                // Calculate total system stock from ALL items in the branch with stock > 0
                $barangModel = new \App\Models\BarangModel();
                $allBranchBarang = $barangModel
                    ->where('branch_id', $opname['branch_id'])
                    ->where('hidden', 0)
                    ->where('stok >', 0)
                    ->findAll();
                $totalStokSistem = array_sum(array_column($allBranchBarang, 'stok'));

                // Calculate total harga jual and harga beli from ALL items with stock in the branch
                foreach ($allBranchBarang as $barang) {
                    $totalHargaJual += $barang['harga_jual'] * $barang['stok'];
                    $totalHargaBeli += $barang['harga_beli'] * $barang['stok'];
                }
                ?>
                <div class="col-md-2">
                    <h6 class="text-muted">Input dari Pengguna</h6>
                    <h3 class="text-info"><?= count($uniqueUsers) ?></h3>
                </div>
                <div class="col-md-2">
                    <h6 class="text-muted">Total Barang</h6>
                    <h3 class="text-warning"><?= count($uniqueBarang) ?></h3>
                </div>
                <div class="col-md-2">
                    <h6 class="text-muted">Total Stok Sistem</h6>
                    <h3 class="text-secondary"><?= number_format($totalStokSistem) ?></h3>
                </div>
                <div class="col-md-3">
                    <h6 class="text-muted">Total Harga Jual</h6>
                    <h3 class="text-success">Rp <?= number_format($totalHargaJual, 0, ',', '.') ?></h3>
                </div>
                <div class="col-md-3">
                    <h6 class="text-muted">Total Harga Beli</h6>
                    <h3 class="text-primary">Rp <?= number_format($totalHargaBeli, 0, ',', '.') ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Aksi Massal</h6>
                <div>
                    <button type="button" class="btn btn-success me-2" onclick="approveScannedOnly()">
                        <i class="bi bi-check-circle me-2"></i>Setujui Yang Di-scan
                    </button>
                    <button type="button" class="btn btn-success me-2" onclick="approveAll()">
                        <i class="bi bi-check-circle me-2"></i>Setujui Semua
                    </button>
                    <button type="button" class="btn btn-danger" onclick="rejectAll()">
                        <i class="bi bi-x-circle me-2"></i>Tolak Semua
                    </button>
                </div>
            </div>
            <div class="alert alert-info mt-2">
                <small><i class="bi bi-info-circle me-1"></i><strong>Tips:</strong> Gunakan "Setujui Yang Di-scan" untuk menyetujui hanya barang yang sudah diinput stok fisiknya, atau "Setujui Semua" untuk menyetujui semua data.</small>
            </div>
        </div>
    </div>

    <!-- Pending Inputs Table -->
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">Input Menunggu Review</h6>
        </div>
        <div class="card-body">
            <?php if (empty($pending_inputs)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-check-circle display-1 text-success mb-3"></i>
                    <h5 class="text-success">Tidak ada input pending</h5>
                    <p class="text-muted">Semua input telah direview</p>
                    <a href="/inventarisasi/stok-opname/manage/<?= $opname['id'] ?>" class="btn btn-primary">
                        Kembali ke Management
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover" id="pendingInputsTable">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">
                                    <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                                </th>
                                <th width="20%">Pengguna</th>
                                <th width="25%">Barang</th>
                                <th width="10%">Stok Sistem</th>
                                <th width="10%">Input Fisik</th>
                                <th width="10%">Selisih</th>
                                <th width="15%">Keterangan</th>
                                <th width="15%">Waktu Input</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_inputs as $input): ?>
                                <?php
                                // Get system stock (this might need optimization)
                                $barangModel = new \App\Models\BarangModel();
                                $barang = $barangModel->find($input['barang_id']);
                                $stokSistem = $barang ? $barang['stok'] : 0;
                                $selisih = $input['stok_fisik'] - $stokSistem;
                                ?>
                                <tr id="row-<?= $input['id'] ?>">
                                    <td>
                                        <input type="checkbox" class="input-checkbox" value="<?= $input['id'] ?>">
                                    </td>
                                    <td>
                                        <strong><?= esc($input['user_name']) ?></strong>
                                    </td>
                                    <td>
                                        <strong><?= esc($input['barang_nama']) ?></strong>
                                        <br><small class="text-muted">SKU: <?= esc($input['sku']) ?></small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info"><?= number_format($stokSistem) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary"><?= number_format($input['stok_fisik']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($selisih != 0): ?>
                                            <span class="badge <?= $selisih > 0 ? 'bg-success' : 'bg-danger' ?>">
                                                <?= $selisih > 0 ? '+' : '' ?><?= number_format($selisih) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($input['keterangan'])): ?>
                                            <small class="text-muted"><?= esc($input['keterangan']) ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?= date('d/m/Y', strtotime($input['created_at'])) ?>
                                        </small>
                                        <br>
                                        <small class="text-muted">
                                            <?= date('H:i', strtotime($input['created_at'])) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <input type="hidden" name="input_ids[]" value="<?= $input['id'] ?>">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-success"
                                                    onclick="approveInput(<?= $input['id'] ?>)">
                                                <i class="bi bi-check"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger"
                                                    onclick="rejectInput(<?= $input['id'] ?>)">
                                                <i class="bi bi-x"></i>
                                            </button>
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
</div>

<!-- Reject Reason Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Input</h5>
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

<script>
let currentInputId = null;

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll').checked;
    document.querySelectorAll('.input-checkbox').forEach(checkbox => {
        checkbox.checked = selectAll;
    });
}

function approveInput(inputId) {
    Swal.fire({
        title: 'Setujui Input?',
        text: 'Yakin ingin menyetujui input ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Setujui',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Memproses...',
                text: 'Sedang menyetujui input...',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            fetch(`/inventarisasi/stok-opname/approve-input/${inputId}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
                Swal.close();
                if (data.success) {
                    document.getElementById(`row-${inputId}`).remove();
                    updateSummary();
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Input berhasil disetujui',
                        timer: 1500,
                        showConfirmButton: false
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
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat memproses request'
                });
            });
        }
    });
}

function rejectInput(inputId) {
    currentInputId = inputId;
    $('#rejectReason').val(''); // Clear previous value
    $('#rejectModal').modal('show');
}

function confirmReject() {
    const reason = $('#rejectReason').val();
    if (!reason.trim()) {
        Swal.fire({
            icon: 'warning',
            title: 'Alasan Diperlukan',
            text: 'Harap isi alasan penolakan'
        });
        return;
    }

    $('#rejectModal').modal('hide');

    Swal.fire({
        title: 'Memproses...',
        text: 'Sedang menolak input...',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    fetch(`/inventarisasi/stok-opname/reject-input/${currentInputId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
        },
        body: `reason=${encodeURIComponent(reason)}`
    })
    .then(response => response.json())
    .then(data => {
        Swal.close();
        if (data.success) {
            document.getElementById(`row-${currentInputId}`).remove();
            $('#rejectReason').val('');
            updateSummary();
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Input berhasil ditolak',
                timer: 1500,
                showConfirmButton: false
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
        Swal.close();
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan saat memproses request'
        });
    });
}

function approveScannedOnly() {
    const allInputs = Array.from(document.querySelectorAll('input[name="input_ids[]"]'));
    const scannedInputs = allInputs.filter(input => {
        const row = input.closest('tr');
        const stokFisik = parseInt(row.querySelector('td:nth-child(5)').textContent.replace(/[^\d]/g, '')) || 0;
        return stokFisik > 0;
    }).map(input => input.value);

    if (scannedInputs.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak Ada Data',
            text: 'Tidak ada barang yang sudah di-scan'
        });
        return;
    }

    Swal.fire({
        title: 'Setujui Yang Di-scan?',
        text: `Yakin ingin menyetujui ${scannedInputs.length} barang yang sudah di-scan?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Setujui',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            approveScannedOnlyBulk();
        }
    });
}

function approveAll() {
    const selectedInputs = Array.from(document.querySelectorAll('.input-checkbox:checked')).map(cb => cb.value);

    if (selectedInputs.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Pilih Input',
            text: 'Pilih input yang ingin disetujui terlebih dahulu'
        });
        return;
    }

    Swal.fire({
        title: 'Setujui Semua Input?',
        text: `Yakin ingin menyetujui ${selectedInputs.length} input yang dipilih?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Setujui',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Memproses...',
                text: 'Sedang menyetujui input...',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            processApproveBatch(selectedInputs);
        }
    });
}

function approveScannedOnlyBulk() {
    Swal.fire({
        title: 'Memproses...',
        text: 'Sedang menyetujui barang yang sudah di-scan...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    fetch(`/inventarisasi/stok-opname/approve-scanned-only/<?= $opname['id'] ?>`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
        }
    })
    .then(response => response.json())
    .then(data => {
        Swal.close();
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
        Swal.close();
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan saat memproses request'
        });
    });
}

function processApproveBatch(selectedInputs) {
    // Approve inputs one by one
    let approved = 0;
    let failed = 0;
    const total = selectedInputs.length;

    const approveNext = (index) => {
        if (index >= total) {
            Swal.close();
            if (failed === 0) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: `Berhasil menyetujui ${approved} input`,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Selesai dengan Peringatan',
                    text: `Berhasil menyetujui ${approved} input, gagal ${failed} input`
                }).then(() => {
                    location.reload();
                });
            }
            return;
        }

        const inputId = selectedInputs[index];
        fetch(`/inventarisasi/stok-opname/approve-input/${inputId}`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById(`row-${inputId}`).remove();
                approved++;
            } else {
                failed++;
                console.error(`Failed to approve input ${inputId}:`, data.message);
            }
            approveNext(index + 1);
        })
        .catch(error => {
            failed++;
            console.error(`Error approving input ${inputId}:`, error);
            approveNext(index + 1);
        });
    };

    approveNext(0);
}

function rejectAll() {
    const selectedInputs = Array.from(document.querySelectorAll('.input-checkbox:checked')).map(cb => cb.value);

    if (selectedInputs.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Pilih Input',
            text: 'Pilih input yang ingin ditolak terlebih dahulu'
        });
        return;
    }

    // First ask for rejection reason
    Swal.fire({
        title: 'Alasan Penolakan',
        input: 'textarea',
        inputLabel: 'Berikan alasan penolakan untuk semua input yang dipilih',
        inputPlaceholder: 'Masukkan alasan penolakan...',
        inputValidator: (value) => {
            if (!value || !value.trim()) {
                return 'Alasan penolakan wajib diisi!';
            }
        },
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Tolak Semua',
        cancelButtonText: 'Batal'
    }).then((reasonResult) => {
        if (reasonResult.isConfirmed) {
            const reason = reasonResult.value;

            Swal.fire({
                title: 'Tolak Semua Input?',
                text: `Yakin ingin menolak ${selectedInputs.length} input yang dipilih?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Tolak',
                cancelButtonText: 'Batal'
            }).then((confirmResult) => {
                if (confirmResult.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang menolak input...',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Reject inputs one by one
                    let rejected = 0;
                    let failed = 0;
                    const total = selectedInputs.length;

                    const rejectNext = (index) => {
                        if (index >= total) {
                            Swal.close();
                            if (failed === 0) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: `Berhasil menolak ${rejected} input`,
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Selesai dengan Peringatan',
                                    text: `Berhasil menolak ${rejected} input, gagal ${failed} input`
                                }).then(() => {
                                    location.reload();
                                });
                            }
                            return;
                        }

                        const inputId = selectedInputs[index];
                        fetch(`/inventarisasi/stok-opname/reject-input/${inputId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                            },
                            body: `reason=${encodeURIComponent(reason)}`
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                document.getElementById(`row-${inputId}`).remove();
                                rejected++;
                            } else {
                                failed++;
                                console.error(`Failed to reject input ${inputId}:`, data.message);
                            }
                            rejectNext(index + 1);
                        })
                        .catch(error => {
                            failed++;
                            console.error(`Error rejecting input ${inputId}:`, error);
                            rejectNext(index + 1);
                        });
                    };

                    rejectNext(0);
                }
            });
        }
    });
}

function updateSummary() {
    const remainingRows = document.querySelectorAll('#pendingInputsTable tbody tr').length;
    // Update summary numbers in the card
    // This could be enhanced to reload the page or update counters
    if (remainingRows === 0) {
        location.reload(); // Reload to show empty state
    }
}
</script>

<?= $this->endSection() ?>