<div class="row">
    <div class="col-md-6">
        <h6><i class="fas fa-info-circle"></i> Informasi Laporan</h6>
        <table class="table table-sm table-borderless">
            <tr>
                <td width="40%">Cabang</td>
                <td>: <?= $laporan['branch_name'] ?></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: <?= date('d/m/Y', strtotime($laporan['tanggal'])) ?></td>
            </tr>
            <tr>
                <td>Pembuat</td>
                <td>: <?= $laporan['username'] ?></td>
            </tr>
            <tr>
                <td>Dibuat</td>
                <td>: <?= date('d/m/Y H:i', strtotime($laporan['created_at'])) ?></td>
            </tr>
        </table>
    </div>
    <div class="col-md-6">
        <h6><i class="fas fa-link"></i> Link Bukti</h6>
        <?php if($laporan['link_bukti']): ?>
        <a href="<?= $laporan['link_bukti'] ?>" target="_blank" class="btn btn-primary btn-sm">
            <i class="fas fa-external-link-alt"></i> Lihat Bukti Setoran
        </a>
        <?php else: ?>
        <span class="text-muted">Tidak ada link bukti</span>
        <?php endif; ?>
    </div>
</div>

<hr>

<div class="row">
    <!-- Pemasukan -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h6 class="card-title mb-0"><i class="fas fa-plus-circle"></i> Pemasukan</h6>
            </div>
            <div class="card-body p-3">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td>Penjualan Web</td>
                        <td class="text-right">Rp <?= number_format($laporan['penjualan_web'], 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <td>Marketplace</td>
                        <td class="text-right">Rp <?= number_format($laporan['marketplace'], 0, ',', '.') ?></td>
                    </tr>
                    <tr class="font-weight-bold border-top">
                        <td>Total Pemasukan</td>
                        <td class="text-right">
                            Rp <?= number_format($laporan['penjualan_web'] + $laporan['marketplace'], 0, ',', '.') ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Pengeluaran -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h6 class="card-title mb-0"><i class="fas fa-minus-circle"></i> Pengeluaran & Diskon</h6>
            </div>
            <div class="card-body p-3">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td>Diskon</td>
                        <td class="text-right">Rp <?= number_format($laporan['diskon'], 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <td>Retur Konsumen</td>
                        <td class="text-right">Rp <?= number_format($laporan['retur_konsumen'] ?? 0, 0, ',', '.') ?></td>
                    </tr>
                    <tr class="font-weight-bold border-top">
                        <td>Total Pengeluaran</td>
                        <td class="text-right">
                            Rp <?= number_format($laporan['diskon'] + ($laporan['retur_konsumen'] ?? 0), 0, ',', '.') ?>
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
                <h6 class="card-title mb-0"><i class="fas fa-calculator"></i> Perhitungan Uang Fisik</h6>
            </div>
            <div class="card-body p-2">
                <table class="table table-sm table-borderless mb-0">
                    <tbody>
                        <tr class="text-success font-weight-bold small">
                            <td colspan="2" class="border-bottom pb-1">TOTAL PENJUALAN</td>
                        </tr>
                        <tr class="small">
                            <td class="pl-3">Penjualan Web</td>
                            <td class="text-right">Rp <?= number_format($laporan['penjualan_web'], 0, ',', '.') ?></td>
                        </tr>
                        <tr class="small">
                            <td class="pl-3">Marketplace</td>
                            <td class="text-right text-success">+ Rp <?= number_format($laporan['marketplace'], 0, ',', '.') ?></td>
                        </tr>
                        <tr class="bg-light small">
                            <td class="pl-3 font-weight-bold">Total Penjualan</td>
                            <td class="text-right font-weight-bold">Rp <?= number_format($laporan['penjualan_web'] + $laporan['marketplace'], 0, ',', '.') ?></td>
                        </tr>
                        <tr class="text-danger font-weight-bold small">
                            <td colspan="2" class="border-bottom border-top pt-2 pb-1">PENGURANGAN</td>
                        </tr>
                        <tr class="small">
                            <td class="pl-3">Marketplace (Online)</td>
                            <td class="text-right text-danger">- Rp <?= number_format($laporan['marketplace'], 0, ',', '.') ?></td>
                        </tr>
                        <tr class="small">
                            <td class="pl-3">EDC & Transfer</td>
                            <td class="text-right text-danger">- Rp <?= number_format($laporan['edc_transfer'], 0, ',', '.') ?></td>
                        </tr>
                        <tr class="small">
                            <td class="pl-3">Retur Konsumen</td>
                            <td class="text-right text-danger">- Rp <?= number_format($laporan['retur_konsumen'] ?? 0, 0, ',', '.') ?></td>
                        </tr>
                        <tr class="text-muted small" style="font-style: italic;">
                            <td class="pl-3">Diskon (Informasi)</td>
                            <td class="text-right">Rp <?= number_format($laporan['diskon'], 0, ',', '.') ?></td>
                        </tr>
                        <tr class="border-top">
                            <td colspan="2" class="pt-2">
                                <div class="d-flex justify-content-between align-items-center bg-info text-white px-2 py-2 rounded">
                                    <span class="font-weight-bold small">UANG FISIK</span>
                                    <span class="font-weight-bold">Rp <?= number_format($laporan['uang_fisik'], 0, ',', '.') ?></span>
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
                <h6 class="card-title mb-0"><i class="fas fa-money-check-alt"></i> Perhitungan Setoran</h6>
            </div>
            <div class="card-body p-2">
                <table class="table table-sm table-borderless mb-0">
                    <tbody>
                        <tr>
                            <td class="font-weight-bold">Uang Fisik</td>
                            <td class="text-right font-weight-bold">Rp <?= number_format($laporan['uang_fisik'], 0, ',', '.') ?></td>
                        </tr>
                        <tr>
                            <td class="pl-3">Pengeluaran Operasional</td>
                            <td class="text-right text-danger">- Rp <?= number_format($laporan['pengeluaran'], 0, ',', '.') ?></td>
                        </tr>
                        <tr class="border-top">
                            <td colspan="2" class="pt-3">
                                <div class="d-flex justify-content-between align-items-center bg-success text-white px-3 py-3 rounded">
                                    <span class="font-weight-bold">SETORAN</span>
                                    <span class="font-weight-bold h5 mb-0">Rp <?= number_format($laporan['setoran'], 0, ',', '.') ?></span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>