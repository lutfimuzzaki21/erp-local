<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Verifikasi Laporan Keuangan</h3>
                </div>
                <div class="card-body">
                    <?php if(empty($laporan)): ?>
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-file-alt fa-3x mb-3"></i>
                        <h5>Tidak ada laporan yang perlu diverifikasi</h5>
                        <p>Semua laporan sudah diproses atau belum ada yang disubmit.</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Cabang</th>
                                    <th>Pembuat</th>
                                    <th>Setoran</th>
                                    <th>Link Bukti</th>
                                    <th>Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($laporan as $key => $item): ?>
                                <tr>
                                    <td><?= $key + 1 ?></td>
                                    <td><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                                    <td><?= $item['branch_name'] ?></td>
                                    <td><?= $item['username'] ?></td>
                                    <td class="text-right <?= $item['setoran'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                        Rp <?= number_format($item['setoran'], 0, ',', '.') ?>
                                    </td>
                                    <td>
                                        <?php if($item['link_bukti']): ?>
                                        <a href="<?= $item['link_bukti'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-external-link-alt"></i> Lihat Bukti
                                        </a>
                                        <?php else: ?>
                                        <span class="text-muted">Tidak ada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($item['created_at'])) ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" class="btn btn-sm btn-info" 
                                                    onclick="showDetail(<?= $item['id'] ?>)"
                                                    title="Lihat Detail Laporan">
                                                <i class="fas fa-eye"></i> Detail
                                            </button>
                                            <button type="button" class="btn btn-sm btn-success" 
                                                    onclick="approveLaporan(<?= $item['id'] ?>)"
                                                    title="Setujui Laporan">
                                                <i class="fas fa-check"></i> Setujui
                                            </button>
                                            <button type="button" class="btn btn-sm btn-warning" 
                                                    onclick="rejectLaporan(<?= $item['id'] ?>, '<?= $item['branch_name'] ?>', '<?= date('d/m/Y', strtotime($item['tanggal'])) ?>')"
                                                    title="Tolak & Minta Revisi">
                                                <i class="fas fa-undo"></i> Tolak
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
    </div>
</div>

<!-- Modal Detail Laporan -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail Laporan Keuangan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="detailContent">
                <!-- Detail content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Reject -->
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/inventarisasi/keuangan/reject-laporan" method="POST" id="rejectForm">
                <input type="hidden" name="id" id="reject_laporan_id">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Tolak Laporan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Menolak laporan <strong id="reject_info"></strong></p>
                    <div class="form-group">
                        <label>Keterangan Revisi <span class="text-danger">*</span></label>
                        <textarea name="keterangan_revisi" class="form-control" rows="4" 
                                  placeholder="Jelaskan kesalahan yang perlu diperbaiki..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-undo"></i> Tolak & Minta Revisi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.modal-header .close {
    padding: 0.5rem;
    margin: -0.5rem -0.5rem -0.5rem auto;
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1;
    color: #000;
    opacity: .5;
    background: transparent;
    border: 0;
}
.modal-header .close:hover {
    opacity: .75;
    cursor: pointer;
}
</style>

<script>
$(document).ready(function() {
    // Ensure modal dismiss buttons work properly
    $('[data-dismiss="modal"]').on('click', function() {
        $(this).closest('.modal').modal('hide');
    });
});

function showDetail(id) {
    // Show loading
    $('#detailContent').html('<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x"></i><p class="mt-3">Loading...</p></div>');
    $('#detailModal').modal('show');
    
    // Fetch detail data
    fetch('/inventarisasi/keuangan/detail-laporan/' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                $('#detailContent').html(data.html);
            } else {
                $('#detailContent').html('<div class="alert alert-danger">Error loading data</div>');
            }
        })
        .catch(error => {
            $('#detailContent').html('<div class="alert alert-danger">Error: ' + error.message + '</div>');
        });
}

function approveLaporan(id) {
    if (confirm('Yakin ingin menyetujui laporan ini?')) {
        window.location.href = '/inventarisasi/keuangan/approve-laporan/' + id;
    }
}

function rejectLaporan(id, branchName, tanggal) {
    // Close any open modals first
    $('.modal').modal('hide');
    
    // Small delay to ensure previous modal is closed
    setTimeout(function() {
        $('#reject_laporan_id').val(id);
        $('#reject_info').text(branchName + ' - ' + tanggal);
        $('#rejectModal').modal('show');
    }, 300);
}
</script>

<?= $this->endSection() ?>