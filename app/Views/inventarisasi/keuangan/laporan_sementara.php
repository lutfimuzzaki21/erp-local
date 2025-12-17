<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Laporan Keuangan Sementara - <?= date('d/m/Y', strtotime($tanggal)) ?></h3>
                    <div class="card-tools">
                        <a href="/inventarisasi/keuangan" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if(isset($existing_laporan) && $existing_laporan && $existing_laporan['status'] == 'revision'): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Perlu Revisi:</strong><br>
                        <?= $existing_laporan['keterangan_revisi'] ?>
                    </div>
                    <?php endif; ?>

                    <form action="/inventarisasi/keuangan/submit-laporan" method="POST" id="laporanForm">
                        <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
                        
                        <div class="row">
                            <!-- Ringkasan Pemasukan -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-success">
                                        <h5 class="card-title text-white">
                                            <i class="fas fa-plus-circle"></i> Pemasukan
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-sm">
                                            <tr>
                                                <td>Penjualan Web</td>
                                                <td class="text-right">
                                                    <input type="hidden" name="penjualan_web" value="<?= $penjualan_web ?>">
                                                    Rp <?= number_format($penjualan_web, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Marketplace</td>
                                                <td class="text-right">
                                                    <input type="hidden" name="marketplace" value="<?= $marketplace ?>">
                                                    Rp <?= number_format($marketplace, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                            <tr class="font-weight-bold border-top">
                                                <td>Total Pemasukan</td>
                                                <td class="text-right">
                                                    Rp <?= number_format($penjualan_web + $marketplace, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Pengeluaran & Diskon -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-danger">
                                        <h5 class="card-title text-white">
                                            <i class="fas fa-minus-circle"></i> Pengeluaran & Diskon
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-sm">
                                            <tr>
                                                <td>Diskon</td>
                                                <td class="text-right">
                                                    <input type="hidden" name="diskon" value="<?= $diskon ?>">
                                                    Rp <?= number_format($diskon, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Retur Konsumen</td>
                                                <td class="text-right">
                                                    <input type="hidden" name="retur_konsumen" value="<?= $retur_konsumen ?>">
                                                    Rp <?= number_format($retur_konsumen, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                            <tr class="font-weight-bold border-top">
                                                <td>Total Pengeluaran</td>
                                                <td class="text-right">
                                                    Rp <?= number_format($diskon + $retur_konsumen, 0, ',', '.') ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Perhitungan Final -->
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">
                                            <i class="fas fa-calculator"></i> Perhitungan Uang Fisik
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-sm table-borderless mb-0">
                                            <tbody>
                                                <tr>
                                                    <td colspan="2" class="text-uppercase font-weight-bold text-success pb-2 border-bottom">
                                                        TOTAL PENJUALAN
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="pl-3">Penjualan Web</td>
                                                    <td class="text-right">Rp <?= number_format($penjualan_web, 0, ',', '.') ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="pl-3">Marketplace</td>
                                                    <td class="text-right text-success">+ Rp <?= number_format($marketplace, 0, ',', '.') ?></td>
                                                </tr>
                                                <tr class="bg-light">
                                                    <td class="pl-3 font-weight-bold">Total Penjualan</td>
                                                    <td class="text-right font-weight-bold">Rp <?= number_format($penjualan_web + $marketplace, 0, ',', '.') ?></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="pt-3 pb-2 border-bottom">
                                                        <span class="text-uppercase font-weight-bold text-danger">PENGURANGAN</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="pl-3">Marketplace (Online)</td>
                                                    <td class="text-right text-danger">- Rp <?= number_format($marketplace, 0, ',', '.') ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="pl-3">EDC & Transfer</td>
                                                    <td class="text-right text-danger">
                                                        <input type="hidden" name="edc_transfer" value="<?= $edc_transfer ?>">
                                                        - Rp <?= number_format($edc_transfer, 0, ',', '.') ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="pl-3">Retur Konsumen</td>
                                                    <td class="text-right text-danger">- Rp <?= number_format($retur_konsumen, 0, ',', '.') ?></td>
                                                </tr>
                                                <tr class="text-muted" style="font-style: italic;">
                                                    <td class="pl-3">Diskon (Informasi Saja)</td>
                                                    <td class="text-right">Rp <?= number_format($diskon, 0, ',', '.') ?></td>
                                                </tr>
                                                <tr class="border-top">
                                                    <td colspan="2" class="pt-3">
                                                        <div class="d-flex justify-content-between align-items-center bg-info text-white px-3 py-2 rounded">
                                                            <span class="font-weight-bold text-uppercase">UANG FISIK</span>
                                                            <span class="font-weight-bold h5 mb-0">
                                                                <input type="hidden" name="uang_fisik" value="<?= $uang_fisik ?>">
                                                                Rp <?= number_format($uang_fisik, 0, ',', '.') ?>
                                                            </span>
                                                        </div>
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
                                        <h5 class="mb-0">
                                            <i class="fas fa-money-check-alt"></i> Perhitungan Setoran
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-sm table-borderless mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="font-weight-bold">Uang Fisik</td>
                                                    <td class="text-right font-weight-bold">Rp <?= number_format($uang_fisik, 0, ',', '.') ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="pl-3">Pengeluaran Operasional</td>
                                                    <td class="text-right text-danger">
                                                        <input type="hidden" name="pengeluaran" value="<?= $pengeluaran ?>">
                                                        - Rp <?= number_format($pengeluaran, 0, ',', '.') ?>
                                                    </td>
                                                </tr>
                                                <tr class="border-top">
                                                    <td colspan="2" class="pt-3">
                                                        <div class="d-flex justify-content-between align-items-center bg-success text-white px-3 py-3 rounded">
                                                            <span class="font-weight-bold text-uppercase h5 mb-0">SETORAN</span>
                                                            <span class="font-weight-bold h4 mb-0">
                                                                <input type="hidden" name="setoran" value="<?= $setoran ?>">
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

                        <!-- Link Bukti Setoran -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">
                                            <i class="fas fa-link"></i> Link Bukti Setoran
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>Link Google Drive / Cloud Storage <span class="text-danger">*</span></label>
                                            <input type="url" name="link_bukti" class="form-control" 
                                                   value="<?= $existing_laporan['link_bukti'] ?? '' ?>"
                                                   placeholder="https://drive.google.com/..." required>
                                            <small class="form-text text-muted">
                                                Upload screenshot bukti setoran ke Google Drive lalu masukkan linknya di sini.
                                                <button type="button" class="btn btn-sm btn-outline-primary ml-2" 
                                                        onclick="copyToClipboard()">
                                                    <i class="fas fa-copy"></i> Copy Link
                                                </button>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="text-center">
                                    <button type="submit" class="btn btn-success btn-lg" 
                                            onclick="return confirm('Yakin ingin mengirim laporan ini untuk verifikasi?')">
                                        <i class="fas fa-paper-plane"></i> Laporkan Keuangan
                                    </button>
                                    <a href="/inventarisasi/keuangan" class="btn btn-secondary btn-lg ml-2">
                                        <i class="fas fa-times"></i> Batal
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard() {
    const linkInput = document.querySelector('input[name="link_bukti"]');
    if (linkInput.value) {
        linkInput.select();
        linkInput.setSelectionRange(0, 99999); // For mobile devices
        document.execCommand('copy');
        
        // Show feedback
        const button = event.target.closest('button');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check"></i> Copied!';
        button.classList.add('btn-success');
        button.classList.remove('btn-outline-primary');
        
        setTimeout(() => {
            button.innerHTML = originalText;
            button.classList.remove('btn-success');
            button.classList.add('btn-outline-primary');
        }, 2000);
    } else {
        alert('Masukkan link terlebih dahulu!');
    }
}

// Auto-save draft every 30 seconds
setInterval(function() {
    // You can implement auto-save functionality here if needed
}, 30000);
</script>

<?= $this->endSection() ?>