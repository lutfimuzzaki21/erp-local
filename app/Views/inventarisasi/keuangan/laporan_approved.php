<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Laporan Keuangan Disetujui</h3>
                    <div class="card-tools">
                        <form method="GET" class="d-inline-flex">
                            <input type="date" name="tanggal_awal" value="<?= $filter['tanggal_awal'] ?>" 
                                   class="form-control form-control-sm mr-1" placeholder="Dari">
                            <input type="date" name="tanggal_akhir" value="<?= $filter['tanggal_akhir'] ?>" 
                                   class="form-control form-control-sm mr-1" placeholder="Sampai">
                            <button type="submit" class="btn btn-primary btn-sm mr-1">Filter</button>
                            <a href="/inventarisasi/keuangan" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <?php if(empty($laporan)): ?>
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-file-alt fa-3x mb-3"></i>
                        <h5>Tidak ada laporan yang disetujui</h5>
                        <p>Belum ada laporan keuangan yang disetujui untuk periode ini.</p>
                    </div>
                    <?php else: ?>
                    
                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <?php 
                        $totalSetoran = array_sum(array_column($laporan, 'setoran'));
                        $totalPenjualan = array_sum(array_column($laporan, 'penjualan_web')) + array_sum(array_column($laporan, 'marketplace'));
                        $totalPengeluaran = array_sum(array_column($laporan, 'pengeluaran'));
                        $jumlahLaporan = count($laporan);
                        ?>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="small-box bg-primary">
                                <div class="inner">
                                    <h3><?= $jumlahLaporan ?></h3>
                                    <p>Total Laporan</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3>Rp <?= number_format($totalPenjualan, 0, ',', '.') ?></h3>
                                    <p>Total Penjualan</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>Rp <?= number_format($totalPengeluaran, 0, ',', '.') ?></h3>
                                    <p>Total Pengeluaran</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="small-box <?= $totalSetoran >= 0 ? 'bg-info' : 'bg-danger' ?>">
                                <div class="inner">
                                    <h3>Rp <?= number_format($totalSetoran, 0, ',', '.') ?></h3>
                                    <p>Total Setoran</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-hand-holding-usd"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Export Form -->
                    <form id="exportForm" action="/inventarisasi/keuangan/export-laporan" method="POST" class="mb-3">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-success" onclick="selectAll()">
                                <i class="fas fa-check-square"></i> Pilih Semua
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="deselectAll()">
                                <i class="fas fa-square"></i> Batal Pilih
                            </button>
                            <button type="submit" class="btn btn-primary" onclick="return validateExport()">
                                <i class="fas fa-download"></i> Export Terpilih
                            </button>
                        </div>
                    </form>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="30">
                                        <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll()">
                                    </th>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Penjualan Web</th>
                                    <th>Marketplace</th>
                                    <th>EDC/Transfer</th>
                                    <th>Pengeluaran</th>
                                    <th>Setoran</th>
                                    <th>Verifikasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($laporan as $key => $item): ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" name="ids[]" value="<?= $item['id'] ?>" 
                                               form="exportForm" class="export-checkbox">
                                    </td>
                                    <td><?= $key + 1 ?></td>
                                    <td><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                                    <td class="text-right">Rp <?= number_format($item['penjualan_web'], 0, ',', '.') ?></td>
                                    <td class="text-right">Rp <?= number_format($item['marketplace'], 0, ',', '.') ?></td>
                                    <td class="text-right">Rp <?= number_format($item['edc_transfer'], 0, ',', '.') ?></td>
                                    <td class="text-right">Rp <?= number_format($item['pengeluaran'], 0, ',', '.') ?></td>
                                    <td class="text-right <?= $item['setoran'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                        Rp <?= number_format($item['setoran'], 0, ',', '.') ?>
                                    </td>
                                    <td>
                                        <span class="badge badge-success">Disetujui</span><br>
                                        <small class="text-muted">
                                            <?= $item['verified_by_name'] ?? 'Unknown' ?><br>
                                            <?= date('d/m/Y H:i', strtotime($item['verified_at'])) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group-vertical" role="group">
                                            <button type="button" class="btn btn-sm btn-info" 
                                                    onclick="showDetail(<?= $item['id'] ?>)">
                                                <i class="fas fa-eye"></i> Detail
                                            </button>
                                            <?php if($item['link_bukti']): ?>
                                            <a href="<?= $item['link_bukti'] ?>" target="_blank" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-link"></i> Bukti
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        <?= $pager->links() ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Laporan -->
<div class="modal fade" id="detailModal" tabindex="-1" style="z-index: 1050;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Laporan Keuangan</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="detailContent">
                <!-- Detail content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function showDetail(id) {
    // Show loading
    $('#detailContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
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

function selectAll() {
    $('.export-checkbox').prop('checked', true);
    $('#selectAllCheckbox').prop('checked', true);
}

function deselectAll() {
    $('.export-checkbox').prop('checked', false);
    $('#selectAllCheckbox').prop('checked', false);
}

function toggleSelectAll() {
    const isChecked = $('#selectAllCheckbox').prop('checked');
    $('.export-checkbox').prop('checked', isChecked);
}

function validateExport() {
    const checked = $('.export-checkbox:checked').length;
    if (checked === 0) {
        alert('Pilih minimal satu laporan untuk diekspor');
        return false;
    }
    return confirm(`Yakin ingin mengekspor ${checked} laporan terpilih?`);
}

// Update select all checkbox when individual checkboxes change
$(document).on('change', '.export-checkbox', function() {
    const total = $('.export-checkbox').length;
    const checked = $('.export-checkbox:checked').length;
    $('#selectAllCheckbox').prop('checked', total === checked);
});
</script>

<?= $this->endSection() ?>