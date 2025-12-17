<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="container-fluid p-0">
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3><strong>Retur</strong> Supplier</h3>
        </div>

        <div class="col-auto ms-auto text-end mt-n1">
            <a href="<?= site_url('inventarisasi/return-supplier/create') ?>" class="btn btn-primary">Tambah Retur</a>
            <button type="button" class="btn btn-info" onclick="openCetakReturModal()">
                <i class="bi bi-printer"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')) : ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Filter Form -->
                    <form action="" method="get" class="row g-2 mb-3">
                        <div class="col-md-2">
                            <label class="form-label">Tanggal Awal</label>
                            <input type="date" class="form-control" name="tanggal_awal" value="<?= $filters['tanggal_awal'] ?? '' ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" class="form-control" name="tanggal_akhir" value="<?= $filters['tanggal_akhir'] ?? '' ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="">Semua Status</option>
                                <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="approved" <?= ($filters['status'] ?? '') === 'approved' ? 'selected' : '' ?>>Disetujui</option>
                                <option value="rejected" <?= ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                                <option value="canceled" <?= ($filters['status'] ?? '') === 'canceled' ? 'selected' : '' ?>>Dibatalkan</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Supplier</label>
                            <select class="form-select" name="supplier_id">
                                <option value="">Semua Supplier</option>
                                <?php foreach ($suppliers as $supplier) : ?>
                                    <option value="<?= $supplier['id'] ?>" <?= ($filters['supplier_id'] ?? '') == $supplier['id'] ? 'selected' : '' ?>>
                                        <?= esc($supplier['nama']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Cari</label>
                            <input type="text" class="form-control" name="search" value="<?= $filters['search'] ?? '' ?>" placeholder="Nama/SKU Barang...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex">
                                <button type="submit" class="btn btn-primary flex-grow-1 me-2">Filter</button>
                                <a href="<?= site_url('inventarisasi/return-supplier') ?>" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </form>

                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>SKU</th>
                                <th>Barang</th>
                                <th>Supplier</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Alasan</th>
                                <th>User</th>
                                <th>Cabang</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($retur_list)) : ?>
                                <tr>
                                    <td colspan="10" class="text-center">Tidak ada data retur supplier</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($retur_list as $retur) : ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($retur['tanggal'])) ?></td>
                                        <td><?= esc($retur['sku']) ?></td>
                                        <td><?= esc($retur['nama_barang']) ?></td>
                                        <td><?= esc($retur['nama_supplier']) ?></td>
                                        <td><?= $retur['jumlah'] ?></td>
                                        <td>
                                            <?php
                                            $badgeClass = [
                                                'pending' => 'bg-warning',
                                                'approved' => 'bg-success',
                                                'rejected' => 'bg-danger',
                                                'canceled' => 'bg-secondary'
                                            ];
                                            $statusText = [
                                                'pending' => 'Pending',
                                                'approved' => 'Disetujui',
                                                'rejected' => 'Ditolak',
                                                'canceled' => 'Dibatalkan'
                                            ];
                                            ?>
                                            <span class="badge <?= $badgeClass[$retur['status']] ?? 'bg-secondary' ?>">
                                                <?= $statusText[$retur['status']] ?? 'Unknown' ?>
                                            </span>
                                        </td>
                                        <td><?= esc($retur['alasan']) ?></td>
                                        <td><?= esc($retur['nama_user']) ?></td>
                                        <td><?= esc($retur['nama_cabang']) ?></td>
                                        <td>
                                            <?php if ($retur['status'] === 'pending' && hasPermission('approve_retur_supplier')) : ?>
                                                <button type="button" class="btn btn-success btn-sm" 
                                                        onclick="approveRetur(<?= $retur['id'] ?>)" title="Setujui">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm" 
                                                        onclick="rejectRetur(<?= $retur['id'] ?>)" title="Tolak">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            <?php endif; ?>

                                            <?php if ($retur['status'] === 'approved' && hasPermission('cancel_retur_supplier')) : ?>
                                                <button type="button" class="btn btn-warning btn-sm" 
                                                        onclick="cancelRetur(<?= $retur['id'] ?>)" title="Batalkan">
                                                    <i class="bi bi-arrow-counterclockwise"></i>
                                                </button>
                                            <?php endif; ?>

                                            <?php if ($retur['status'] === 'pending') : ?>
                                                <form action="<?= site_url('inventarisasi/return-supplier/delete/' . $retur['id']) ?>" 
                                                      method="post" class="d-inline" 
                                                      onsubmit="return confirm('Yakin hapus data retur ini?')">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            <?php if ($retur['status'] === 'rejected') : ?>
                                                <button type="button" class="btn btn-info btn-sm" 
                                                        onclick="showRejectReason('<?= esc($retur['reject_reason']) ?>')" title="Info Penolakan">
                                                    <i class="bi bi-info-circle"></i>
                                                </button>
                                            <?php endif; ?>

                                            <?php if ($retur['status'] === 'canceled') : ?>
                                                <button type="button" class="btn btn-info btn-sm" 
                                                        onclick="showCancelReason('<?= esc($retur['cancel_reason'] ?? '') ?>')" title="Info Pembatalan">
                                                    <i class="bi bi-info-circle"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <?php if ($pager) : ?>
                        <div class="mt-3 text-center">
                            <div class="mb-2">
                                <?php 
                                $start = ($currentPage - 1) * $perPage + 1;
                                $end = min($currentPage * $perPage, $total);
                                ?>
                                Menampilkan <?= $start ?> sampai <?= $end ?> dari <?= $total ?> data
                            </div>
                            <div>
                                <?= $pager->links('retur_supplier', 'custom') ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Reject Reason -->
<div class="modal fade" id="modalRejectReason" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Alasan Penolakan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formReject" action="" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan</label>
                        <textarea class="form-control" id="rejectReason" name="reject_reason" rows="3" required></textarea>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Info Reject -->
<div class="modal fade" id="modalInfoReject" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Alasan Penolakan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="rejectReasonText">
            </div>
        </div>
    </div>
</div>

<!-- Modal Cancel Reason -->
<div class="modal fade" id="modalCancelReason" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Batalkan Retur Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i> <strong>Perhatian:</strong> Membatalkan retur akan mengembalikan stok barang yang sebelumnya telah dikurangi.
                </div>
                <form id="formCancel" action="" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Alasan Pembatalan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="cancel_reason" rows="3" required placeholder="Masukkan alasan pembatalan..."></textarea>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-arrow-counterclockwise"></i> Batalkan Retur
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Info Cancel -->
<div class="modal fade" id="modalInfoCancel" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Alasan Pembatalan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="cancelReasonText">
            </div>
        </div>
    </div>
</div>

<!-- Modal Cetak Retur -->
<div class="modal fade" id="modalCetakRetur" tabindex="-1" aria-labelledby="modalCetakReturLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCetakReturLabel">
                    <i class="bi bi-printer"></i> Cetak Laporan Retur Supplier
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formCetakRetur" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Pilih tanggal untuk menampilkan retur yang dikeluarkan pada periode tersebut
                    </div>

                    <div class="mb-3">
                        <label for="cetakTanggalAwal" class="form-label">Tanggal Awal <span class="text-danger">*</span></label>
                        <input 
                            type="date" 
                            class="form-control" 
                            id="cetakTanggalAwal" 
                            name="tanggal_awal" 
                            required
                        >
                        <small class="form-text text-muted">Pilih tanggal awal periode retur</small>
                    </div>

                    <div class="mb-3">
                        <label for="cetakTanggalAkhir" class="form-label">Tanggal Akhir <span class="text-danger">*</span></label>
                        <input 
                            type="date" 
                            class="form-control" 
                            id="cetakTanggalAkhir" 
                            name="tanggal_akhir" 
                            required
                        >
                        <small class="form-text text-muted">Pilih tanggal akhir periode retur</small>
                    </div>

                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> 
                        <small>
                            <strong>Perhatian:</strong> 
                            <br>
                            • Format laporan akan mencakup semua cabang
                            <br>
                            • Hanya retur dengan tanggal dalam range yang dipilih yang akan ditampilkan
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="btnCetakPDF">
                        <i class="bi bi-file-pdf"></i> Cetak PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->section('scripts') ?>
<script>
function approveRetur(id) {
    if (confirm('Apakah Anda yakin ingin menyetujui retur ini?')) {
        window.location.href = `<?= site_url('inventarisasi/return-supplier/approve/') ?>${id}`;
    }
}

function rejectRetur(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalRejectReason'));
    document.getElementById('formReject').action = `<?= site_url('inventarisasi/return-supplier/reject/') ?>${id}`;
    modal.show();
}

function showRejectReason(reason) {
    const modal = new bootstrap.Modal(document.getElementById('modalInfoReject'));
    document.getElementById('rejectReasonText').textContent = reason;
    modal.show();
}

function cancelRetur(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalCancelReason'));
    document.getElementById('formCancel').action = `<?= site_url('inventarisasi/return-supplier/cancel/') ?>${id}`;
    modal.show();
}

function showCancelReason(reason) {
    const modal = new bootstrap.Modal(document.getElementById('modalInfoCancel'));
    document.getElementById('cancelReasonText').textContent = reason || 'Tidak ada keterangan';
    modal.show();
}

function openCetakReturModal() {
    const modal = new bootstrap.Modal(document.getElementById('modalCetakRetur'));
    modal.show();
}

// Handle tombol cetak PDF
document.addEventListener('DOMContentLoaded', function() {
    const btnCetakPDF = document.getElementById('btnCetakPDF');
    if (btnCetakPDF) {
        btnCetakPDF.addEventListener('click', function(e) {
            e.preventDefault();
            
            const tanggalAwal = document.getElementById('cetakTanggalAwal').value;
            const tanggalAkhir = document.getElementById('cetakTanggalAkhir').value;
            const csrfToken = document.querySelector('input[name="<?= csrf_token() ?>"]')?.value;

            // Validasi
            if (!tanggalAwal || !tanggalAkhir) {
                alert('Harap isi tanggal awal dan tanggal akhir');
                return false;
            }

            if (new Date(tanggalAwal) > new Date(tanggalAkhir)) {
                alert('Tanggal awal tidak boleh lebih besar dari tanggal akhir');
                return false;
            }

            // Show loading
            const btn = this;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
            btn.disabled = true;

            // Submit via fetch untuk download PDF
            fetch('<?= site_url("inventarisasi/return-supplier/export-pdf") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    'tanggal_awal': tanggalAwal,
                    'tanggal_akhir': tanggalAkhir,
                    '<?= csrf_token() ?>': csrfToken
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || 'Gagal generate PDF');
                    });
                }
                return response.blob();
            })
            .then(blob => {
                // Buat download link
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'Retur-Supplier-' + new Date().toISOString().slice(0,10) + '.pdf';
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                a.remove();

                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalCetakRetur'));
                if (modal) modal.hide();

                // Restore button
                btn.innerHTML = originalText;
                btn.disabled = false;
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal generate PDF: ' + error.message);
                
                // Restore button
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        });
    }

    // Validasi form cetak retur (backup jika diperlukan)
    const formCetakRetur = document.getElementById('formCetakRetur');
    if (formCetakRetur) {
        formCetakRetur.addEventListener('submit', function(e) {
            e.preventDefault();
        });
    }
});
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>