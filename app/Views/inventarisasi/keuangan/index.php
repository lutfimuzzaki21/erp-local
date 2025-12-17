<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Dashboard Keuangan</h3>
                    <div class="card-tools">
                        <form method="GET" class="d-inline-flex">
                            <input type="date" name="tanggal" value="<?= $tanggal ?>" class="form-control form-control-sm mr-2">
                            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Penjualan Web -->
                        <div class="col-lg-3 col-md-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>Rp <?= number_format($penjualan_web, 0, ',', '.') ?></h3>
                                    <p>Penjualan Web</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Marketplace -->
                        <div class="col-lg-3 col-md-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3>Rp <?= number_format($marketplace, 0, ',', '.') ?></h3>
                                    <p>Marketplace</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-store"></i>
                                </div>
                            </div>
                        </div>

                        <!-- EDC & Transfer -->
                        <div class="col-lg-3 col-md-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>Rp <?= number_format($edc_transfer, 0, ',', '.') ?></h3>
                                    <p>EDC & Transfer</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Pengeluaran -->
                        <div class="col-lg-3 col-md-6">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3>Rp <?= number_format($pengeluaran, 0, ',', '.') ?></h3>
                                    <p>Pengeluaran</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Perhitungan -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="fas fa-calculator"></i> Perhitungan Uang Fisik</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless">
                                        <tbody>
                                            <!-- Bagian Penjualan -->
                                            <tr>
                                                <td colspan="2" class="font-weight-bold text-success border-bottom pb-2">
                                                    <i class="fas fa-plus-circle"></i> TOTAL PENJUALAN
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="pl-4">Penjualan Web</td>
                                                <td class="text-right">Rp <?= number_format($penjualan_web, 0, ',', '.') ?></td>
                                            </tr>
                                            <tr>
                                                <td class="pl-4">Marketplace</td>
                                                <td class="text-right text-success">+ Rp <?= number_format($marketplace, 0, ',', '.') ?></td>
                                            </tr>
                                            <tr class="font-weight-bold bg-success text-white">
                                                <td class="pl-4"> Total Penjualan</td>
                                                <td class="text-right">Rp <?= number_format($penjualan_web + $marketplace, 0, ',', '.') ?></td>
                                            </tr>
                                            
                                            <!-- Bagian Pengurangan -->
                                            <tr>
                                                <td colspan="2" class="font-weight-bold text-danger border-bottom border-top pt-3 pb-2">
                                                    <i class="fas fa-minus-circle"></i> PENGURANGAN
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="pl-4">Marketplace (Online)</td>
                                                <td class="text-right text-danger">- Rp <?= number_format($marketplace, 0, ',', '.') ?></td>
                                            </tr>
                                            <tr>
                                                <td class="pl-4">EDC & Transfer</td>
                                                <td class="text-right text-danger">- Rp <?= number_format($edc_transfer, 0, ',', '.') ?></td>
                                            </tr>
                                            <tr>
                                                <td class="pl-4">Retur Konsumen</td>
                                                <td class="text-right text-danger">- Rp <?= number_format($retur_konsumen, 0, ',', '.') ?></td>
                                            </tr>
                                            <tr class="text-muted" style="font-style: italic;">
                                                <td class="pl-4">Diskon (Informasi Saja)</td>
                                                <td class="text-right">Rp <?= number_format($diskon, 0, ',', '.') ?></td>
                                            </tr>
                                            
                                            <!-- Hasil Akhir -->
                                            <tr class="font-weight-bold border-top" style="font-size: 1.1rem;">
                                                <td class="pt-3"><i class="fas fa-wallet"></i> UANG FISIK</td>
                                                <td class="text-right pt-3 <?= $uang_fisik >= 0 ? 'text-success' : 'text-danger' ?>">
                                                    Rp <?= number_format($uang_fisik, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0"><i class="fas fa-money-check-alt"></i> Perhitungan Setoran</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless">
                                        <tbody>
                                            <tr>
                                                <td class="font-weight-bold">Uang Fisik</td>
                                                <td class="text-right font-weight-bold">Rp <?= number_format($uang_fisik, 0, ',', '.') ?></td>
                                            </tr>
                                            <tr>
                                                <td class="pl-4">Pengeluaran Operasional</td>
                                                <td class="text-right text-danger">- Rp <?= number_format($pengeluaran, 0, ',', '.') ?></td>
                                            </tr>
                                            <tr class="border-top">
                                                <td colspan="2" class="pt-3">
                                                    <div class="d-flex justify-content-between align-items-center bg-success text-white px-3 py-3 rounded">
                                                        <span class="font-weight-bold text-uppercase h5 mb-0">SETORAN</span>
                                                        <span class="font-weight-bold h4 mb-0">
                                                            Rp <?= number_format($setoran, 0, ',', '.') ?>
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="btn-group" role="group">
                                <a href="/inventarisasi/keuangan/input-edc-transfer" class="btn btn-primary">
                                    <i class="fas fa-credit-card"></i> Input EDC/Transfer
                                </a>
                                <a href="/inventarisasi/keuangan/input-pengeluaran" class="btn btn-warning">
                                    <i class="fas fa-money-bill-wave"></i> Input Pengeluaran
                                </a>
                                <a href="/inventarisasi/keuangan/laporan-sementara?tanggal=<?= $tanggal ?>" class="btn btn-success">
                                    <i class="fas fa-file-alt"></i> Buat Laporan Sementara
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Management Links -->
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="btn-group" role="group">
                                <a href="/inventarisasi/keuangan/manage-banks" class="btn btn-outline-secondary">
                                    <i class="fas fa-university"></i> Kelola Bank
                                </a>
                                <a href="/inventarisasi/keuangan/manage-pengeluaran" class="btn btn-outline-secondary">
                                    <i class="fas fa-list"></i> Kelola Jenis Pengeluaran
                                </a>
                                <?php if(hasPermission('verify_keuangan')): ?>
                                <a href="/inventarisasi/keuangan/verifikasi-laporan" class="btn btn-outline-info">
                                    <i class="fas fa-check-circle"></i> Verifikasi Laporan
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Import Excel -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/inventarisasi/keuangan/import-excel" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Import Data Excel</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Jenis Data</label>
                        <select name="jenis" class="form-control" required>
                            <option value="">Pilih Jenis</option>
                            <option value="EDC">EDC</option>
                            <option value="Transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>File Excel</label>
                        <input type="file" name="excel_file" class="form-control" accept=".xlsx,.xls" required>
                        <small class="form-text text-muted">
                            Format: Tanggal | Nama Bank | Jumlah | Nama Pengirim (optional)
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Auto refresh setiap 5 menit
    setTimeout(function() {
        location.reload();
    }, 300000);
});
</script>

<?= $this->endSection() ?>