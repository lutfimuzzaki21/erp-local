<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1">Detail Stok Opname</h2>
            <h5 class="text-primary mb-2"><?= esc($opname['nama_opname']) ?></h5>
            <p class="text-muted mb-0">
                Tanggal: <?= date('d F Y', strtotime($opname['tanggal'])) ?> |
                Cabang: <?= esc($opname['branch_name']) ?> |
                Dibuat oleh: <?= esc($opname['created_by_name']) ?>

                <?php if ($opname['verified_by_name']): ?>
                    | Diverifikasi oleh: <?= esc($opname['verified_by_name']) ?> (<?= date('d/m/Y H:i', strtotime($opname['verified_at'])) ?>)
                <?php endif; ?>
            </p>
        </div>
        <div>
            <a href="/inventarisasi/stok-opname" class="btn btn-secondary me-2">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
            <a href="/inventarisasi/laporan/opname?format=excel" class="btn btn-success">
                <i class="bi bi-download me-2"></i>Export Excel
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-1">Total Item</h6>
                    <h3 class="text-primary mb-0"><?= number_format($summary['total_items']) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-info">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-1">Stok Sistem</h6>
                    <h3 class="text-info mb-0"><?= number_format($summary['total_sistem']) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-1">Stok Fisik</h6>
                    <h3 class="text-warning mb-0"><?= number_format($summary['total_fisik']) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-danger">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-1">Selisih Total</h6>
                    <h3 class="text-danger mb-0">
                        <?php
                        $selisihClass = $summary['total_selisih'] > 0 ? 'text-success' : ($summary['total_selisih'] < 0 ? 'text-danger' : 'text-muted');
                        echo '<span class="' . $selisihClass . '">' . ($summary['total_selisih'] > 0 ? '+' : '') . number_format($summary['total_selisih']) . '</span>';
                        ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Value Summary -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Ringkasan Nilai</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            <small class="text-muted">Nilai Opname</small>
                            <h5 class="mb-0 text-info">Rp <?= number_format($summary['nilai_opname']) ?></h5>
                        </div>
                        <div class="col-4">
                            <small class="text-muted">Nilai Selisih</small>
                            <h5 class="mb-0">
                                <?php
                                $nilaiClass = $summary['net_nilai_selisih'] > 0 ? 'text-success' : ($summary['net_nilai_selisih'] < 0 ? 'text-danger' : 'text-muted');
                                echo '<span class="' . $nilaiClass . '">' . ($summary['net_nilai_selisih'] > 0 ? '+' : '') . 'Rp ' . number_format(abs($summary['net_nilai_selisih'])) . '</span>';
                                ?>
                            </h5>
                        </div>
                        <div class="col-4">
                            <small class="text-muted">Item dengan Selisih</small>
                            <h5 class="text-warning mb-0"><?= number_format($summary['items_selisih']) ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Status Opname</h6>
                </div>
                <div class="card-body">
                    <?php
                    $statusClass = '';
                    $statusText = '';
                    switch ($opname['status']) {
                        case 'draft':
                            $statusClass = 'bg-secondary';
                            $statusText = 'Draft';
                            break;
                        case 'collecting':
                            $statusClass = 'bg-warning';
                            $statusText = 'Mengumpulkan Data';
                            break;
                        case 'pending_approval':
                            $statusClass = 'bg-info';
                            $statusText = 'Menunggu Persetujuan';
                            break;
                        case 'approved':
                            $statusClass = 'bg-success';
                            $statusText = 'Disetujui';
                            break;
                        case 'rejected':
                            $statusClass = 'bg-danger';
                            $statusText = 'Ditolak';
                            break;
                    }
                    ?>
                    <span class="badge fs-6 p-2 <?= $statusClass ?>"><?= $statusText ?></span>

                    <?php if ($opname['verified_at']): ?>
                        <div class="mt-2">
                            <small class="text-muted">Diverifikasi pada:</small><br>
                            <strong><?= date('d F Y H:i', strtotime($opname['verified_at'])) ?></strong>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($opname['notes'])): ?>
                        <div class="mt-2">
                            <small class="text-muted">Catatan:</small>
                            <p class="mb-0"><?= nl2br(esc($opname['notes'])) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs for different views -->
    <div class="card">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" id="opnameTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all-items" type="button" role="tab">Semua Item</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="differences-tab" data-bs-toggle="tab" data-bs-target="#differences" type="button" role="tab">
                        Selisih (<?= count($differences_only) ?>)
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="opnameTabContent">
                <!-- All Items Tab -->
                <div class="tab-pane fade show active" id="all-items" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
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
                                <?php $no = 1; foreach ($details as $detail): ?>
                                    <?php
                                    $selisih = $detail['stok_fisik'] - $detail['stok_sistem'];
                                    $isDifferent = $selisih != 0;
                                    ?>
                                    <tr class="<?= $isDifferent ? 'table-warning' : '' ?>">
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <strong><?= esc($detail['barang_nama']) ?></strong>
                                        </td>
                                        <td><code><?= esc($detail['sku']) ?></code></td>
                                        <td class="text-center">
                                            <span class="badge bg-primary"><?= number_format($detail['stok_sistem']) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success"><?= number_format($detail['stok_fisik']) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($isDifferent): ?>
                                                <span class="badge <?= $selisih > 0 ? 'bg-success' : 'bg-danger' ?>">
                                                    <?= $selisih > 0 ? '+' : '' ?><?= number_format($selisih) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">Rp <?= number_format($detail['harga_beli']) ?></td>
                                        <td class="text-end">Rp <?= number_format($detail['harga_jual']) ?></td>
                                        <td class="text-end">
                                            <?php if ($isDifferent): ?>
                                                <?php
                                                $nilaiSelisih = abs($selisih) * $detail['harga_jual'];
                                                $nilaiClass = $selisih > 0 ? 'text-success fw-bold' : 'text-danger fw-bold';
                                                ?>
                                                <span class="<?= $nilaiClass ?>">
                                                    <?= $selisih > 0 ? '+' : '-' ?>Rp <?= number_format($nilaiSelisih) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Differences Only Tab -->
                <div class="tab-pane fade" id="differences" role="tabpanel">
                    <?php if (empty($differences_only)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-check-circle display-1 text-success mb-3"></i>
                            <h5 class="text-success">Selamat!</h5>
                            <p class="text-muted">Tidak ada selisih antara stok sistem dan stok fisik</p>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Ditemukan <strong><?= count($differences_only) ?> item</strong> dengan selisih stok yang perlu diperhatikan.
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="table-danger">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th>SKU</th>
                                        <th>Stok Sistem</th>
                                        <th>Stok Fisik</th>
                                        <th>Selisih</th>
                                        <th>Persentase</th>
                                        <th>Nilai Selisih</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($differences_only as $detail): ?>
                                        <?php
                                        $selisih = $detail['stok_fisik'] - $detail['stok_sistem'];
                                        $persentase = $detail['stok_sistem'] > 0 ? abs($selisih) / $detail['stok_sistem'] * 100 : 0;
                                        $nilaiSelisih = abs($selisih) * $detail['harga_jual'];
                                        ?>
                                        <tr class="table-danger">
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <strong><?= esc($detail['barang_nama']) ?></strong>
                                            </td>
                                            <td><code><?= esc($detail['sku']) ?></code></td>
                                            <td class="text-center">
                                                <span class="badge bg-primary"><?= number_format($detail['stok_sistem']) ?></span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-success"><?= number_format($detail['stok_fisik']) ?></span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge <?= $selisih > 0 ? 'bg-success' : 'bg-danger' ?> fs-6">
                                                    <?= $selisih > 0 ? '+' : '' ?><?= number_format($selisih) ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-warning text-dark">
                                                    <?= number_format($persentase, 1) ?>%
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <span class="fw-bold <?= $nilaiSelisih > 0 ? 'text-success' : 'text-danger' ?>">
                                                    <?= $nilaiSelisih > 0 ? '+' : '-' ?>Rp <?= number_format(abs($nilaiSelisih)) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-info" onclick="showItemDetail(<?= $detail['id'] ?>)">
                                                    <i class="bi bi-eye"></i> Detail
                                                </button>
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

<!-- Item Detail Modal -->
<div class="modal fade" id="itemDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="itemDetailContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
function showItemDetail(detailId) {
    $('#itemDetailModal').modal('show');
    $('#itemDetailContent').html('<div class="text-center py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</div>');

    // Make AJAX call to get item detail
    $.ajax({
        url: '/inventarisasi/stok-opname/get-item-detail/' + detailId,
        type: 'GET',
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
        },
        success: function(response) {
            if (response.success) {
                displayItemDetail(response);
            } else {
                $('#itemDetailContent').html('<div class="alert alert-danger">' + response.message + '</div>');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', xhr, status, error);
            $('#itemDetailContent').html('<div class="alert alert-danger">Gagal memuat detail item: ' + error + '</div>');
        }
    });
}

function displayItemDetail(data) {
    const item = data.item;
    const logs = data.barang_logs || [];
    const userInputs = data.user_inputs || [];

    let html = `
        <div class="row">
            <div class="col-md-8">
                <h5 class="mb-3">${item.nama}</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <small class="text-muted">Stok Sistem</small>
                                <h4 class="text-primary mb-0">${item.stok_sistem}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <small class="text-muted">Stok Fisik</small>
                                <h4 class="text-success mb-0">${item.stok_fisik}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Selisih</small>
                            <h6 class="${item.selisih > 0 ? 'text-success' : item.selisih < 0 ? 'text-danger' : 'text-muted'}">
                                ${item.selisih > 0 ? '+' : ''}${item.selisih} (${item.persentase_selisih.toFixed(1)}%)
                            </h6>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Nilai Selisih</small>
                            <h6 class="${item.nilai_selisih > 0 ? 'text-success' : 'text-danger'}">
                                ${item.selisih > 0 ? '+' : '-'}Rp ${Math.abs(item.nilai_selisih).toLocaleString()}
                            </h6>
                        </div>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted">Harga Beli</small>
                        <p class="mb-0 fw-bold">Rp ${item.harga_beli.toLocaleString()}</p>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Harga Jual</small>
                        <p class="mb-0 fw-bold">Rp ${item.harga_jual.toLocaleString()}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Info Opname</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>${item.opname_info.nama}</strong></p>
                        <p class="mb-1"><small>Tanggal: ${new Date(item.opname_info.tanggal).toLocaleDateString('id-ID')}</small></p>
                        <p class="mb-1"><small>Cabang: ${item.opname_info.branch}</small></p>
                        <span class="badge bg-${getStatusClass(item.opname_info.status)}">${getStatusText(item.opname_info.status)}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <ul class="nav nav-tabs" id="detailTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">Riwayat Stok</button>
                    </li>
                    ${userInputs.length > 0 ? '<li class="nav-item" role="presentation"><button class="nav-link" id="inputs-tab" data-bs-toggle="tab" data-bs-target="#inputs" type="button" role="tab">Input User</button></li>' : ''}
                </ul>
                <div class="tab-content mt-3" id="detailTabContent">
                    <div class="tab-pane fade show active" id="history" role="tabpanel">
                        ${logs.length > 0 ? `
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                            <th>Stok Awal</th>
                                            <th>Stok Akhir</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${logs.map(log => `
                                            <tr>
                                                <td>${new Date(log.created_at).toLocaleString('id-ID')}</td>
                                                <td><span class="badge bg-info">${log.aksi}</span></td>
                                                <td>${log.stok_awal}</td>
                                                <td>${log.stok_akhir}</td>
                                                <td>${log.keterangan}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        ` : '<p class="text-muted">Tidak ada riwayat stok</p>'}
                    </div>
                    ${userInputs.length > 0 ? `
                        <div class="tab-pane fade" id="inputs" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>User</th>
                                            <th>Stok Fisik</th>
                                            <th>Status</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${userInputs.map(input => `
                                            <tr>
                                                <td>${input.username}</td>
                                                <td>${input.stok_fisik}</td>
                                                <td><span class="badge bg-${input.status === 'approved' ? 'success' : input.status === 'rejected' ? 'danger' : 'warning'}">${input.status}</span></td>
                                                <td>${new Date(input.created_at).toLocaleString('id-ID')}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    ` : ''}
                </div>
            </div>
        </div>
    `;

    $('#itemDetailContent').html(html);
}

function getStatusClass(status) {
    switch(status) {
        case 'draft': return 'secondary';
        case 'collecting': return 'warning';
        case 'pending_approval': return 'info';
        case 'approved': return 'success';
        case 'rejected': return 'danger';
        default: return 'secondary';
    }
}

function getStatusText(status) {
    switch(status) {
        case 'draft': return 'Draft';
        case 'collecting': return 'Mengumpulkan Data';
        case 'pending_approval': return 'Menunggu Persetujuan';
        case 'approved': return 'Disetujui';
        case 'rejected': return 'Ditolak';
        default: return 'Unknown';
    }
}
</script>

<?= $this->endSection() ?>