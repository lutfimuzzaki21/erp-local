<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <?php foreach($breadcrumb as $item): ?>
                        <?php if(empty($item['url'])): ?>
                            <li class="breadcrumb-item active"><?= $item['title'] ?></li>
                        <?php else: ?>
                            <li class="breadcrumb-item"><a href="<?= $item['url'] ?>"><?= $item['title'] ?></a></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            </nav>
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                <i class="fas fa-download"></i> Export
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="?<?= http_build_query(array_merge($filters, ['format' => 'excel'])) ?>">
                    <i class="fas fa-file-excel text-success"></i> Excel
                </a>
                <a class="dropdown-item" href="?<?= http_build_query(array_merge($filters, ['format' => 'pdf'])) ?>">
                    <i class="fas fa-file-pdf text-danger"></i> PDF
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="javascript:window.print()">
                    <i class="fas fa-print"></i> Print
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Laporan</h6>
        </div>
        <div class="card-body">
            <form method="GET" class="row">
                <div class="col-md-3 mb-3">
                    <label for="tanggal_awal">Tanggal Awal</label>
                    <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal"
                           value="<?= $filters['tanggal_awal'] ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="tanggal_akhir">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir"
                           value="<?= $filters['tanggal_akhir'] ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="branch_id">Cabang Tujuan</label>
                    <select class="form-control" id="branch_id" name="branch_id">
                        <option value="">Semua Cabang</option>
                        <!-- Load branches from database -->
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="plant_id">Plant Asal</label>
                    <select class="form-control" id="plant_id" name="plant_id">
                        <option value="">Semua Plant</option>
                        <!-- Load plants from database -->
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <button type="submit" class="btn btn-primary mr-2">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="<?= current_url() ?>" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Penerimaan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($stats['total_penerimaan']) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dolly fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Qty Diterima
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($stats['total_qty_diterima']) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Rata-rata Waktu Pengiriman
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($stats['avg_delivery_time'], 1) ?> jam
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Efisiensi Penerimaan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                100%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Penerimaan Barang</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Shipping</th>
                            <th>Tanggal Kirim</th>
                            <th>Tanggal Terima</th>
                            <th>Cabang Tujuan</th>
                            <th>Plant Asal</th>
                            <th>Qty Kirim</th>
                            <th>Qty Diterima</th>
                            <th>Waktu Pengiriman</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($penerimaan as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $item['no_shipping'] ?? $item['id'] ?></td>
                            <td><?= date('d/m/Y', strtotime($item['tanggal_kirim'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($item['tanggal_terima'])) ?></td>
                            <td><?= $item['branch_nama'] ?? '-' ?></td>
                            <td><?= $item['plant_nama'] ?? '-' ?></td>
                            <td class="text-right"><?= number_format($item['qty_kirim']) ?></td>
                            <td class="text-right">
                                <span class="badge badge-<?= $item['qty_diterima'] == $item['qty_kirim'] ? 'success' : 'warning' ?>">
                                    <?= number_format($item['qty_diterima']) ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                if ($item['tanggal_kirim'] && $item['tanggal_terima']) {
                                    $kirim = new \DateTime($item['tanggal_kirim']);
                                    $terima = new \DateTime($item['tanggal_terima']);
                                    $diff = $terima->diff($kirim);
                                    echo ($diff->days * 24) + $diff->h . ' jam';
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                            <td>
                                <span class="badge badge-success">Diterima</span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        "order": [[ 2, "desc" ]], // Sort by tanggal kirim descending
        "pageLength": 25,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        },
        "columnDefs": [
            { "targets": [6, 7], "className": "text-right" }
        ]
    });
});
</script>
<?= $this->endSection() ?>