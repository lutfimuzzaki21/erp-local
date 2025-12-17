<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resi #<?= str_pad($shipping['id'], 6, '0', STR_PAD_LEFT) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @page {
            size: A4;
            margin: 0;
        }
        
        @media print {
            .no-print { display: none !important; }
            body { 
                padding: 0; 
                margin: 0;
            }
            .container { 
                max-width: 100%; 
                padding: 0;
                margin: 0;
            }
            .resi-container {
                max-width: 100%;
                margin: 0;
                padding: 15mm;
                border: none;
                box-shadow: none;
                page-break-after: avoid;
            }
            html, body {
                height: 100%;
                overflow: hidden;
            }
        }
        
        .resi-container {
            max-width: 800px;
            margin: 20px auto;
            border: 2px solid #333;
            padding: 30px;
            background: white;
        }
        
        .resi-header {
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        
        .resi-number {
            font-size: 20px;
            font-weight: bold;
            color: #0056b3;
        }
        
        .barcode {
            text-align: center;
            font-family: 'Courier New', monospace;
            font-size: 28px;
            letter-spacing: 3px;
            padding: 8px;
            background: #f8f9fa;
            border: 2px dashed #666;
            margin: 15px 0;
        }
        
        .info-box {
            border: 1px solid #ddd;
            padding: 12px;
            margin-bottom: 12px;
            background: #f8f9fa;
        }
        
        .info-box h6 {
            color: #0056b3;
            margin-bottom: 8px;
            border-bottom: 2px solid #0056b3;
            padding-bottom: 5px;
            font-size: 14px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .status-pending { background: #ffc107; color: #000; }
        .status-received { background: #28a745; color: #fff; }
        .status-cancelled { background: #dc3545; color: #fff; }
        
        table.detail-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0 10px 0;
        }
        
        table.detail-table th,
        table.detail-table td {
            border: 1px solid #333;
            padding: 8px;
            font-size: 13px;
        }
        
        table.detail-table th {
            background: #333;
            color: white;
        }
        
        .footer-sign {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
        }
        
        .sign-box {
            width: 45%;
            text-align: center;
            border-top: 1px solid #333;
            padding-top: 10px;
        }
        
        @media print {
            table.detail-table th,
            table.detail-table td {
                font-size: 11px;
                padding: 6px;
            }
            .info-box {
                padding: 8px;
                margin-bottom: 8px;
                font-size: 12px;
            }
            .footer-sign {
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="resi-container">
            <!-- Header -->
            <div class="resi-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-0">RESI PENGIRIMAN PRODUKSI</h2>
                        <p class="text-muted mb-0">Casandra ERP System</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="resi-number">#<?= str_pad($shipping['id'], 6, '0', STR_PAD_LEFT) ?></div>
                        <span class="status-badge status-<?= $shipping['status'] ?>">
                            <?= strtoupper($shipping['status']) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Barcode -->
            <div class="barcode">
                *<?= str_pad($shipping['id'], 6, '0', STR_PAD_LEFT) ?>*
            </div>

            <!-- Informasi Pengirim dan Penerima -->
            <div class="row">
                <div class="col-md-6">
                    <div class="info-box">
                        <h6><i class="bi bi-building"></i> PENGIRIM (Plant)</h6>
                        <strong><?= esc($shipping['plant_name']) ?></strong><br>
                        <?= esc($shipping['plant_address'] ?? '-') ?><br>
                        <small class="text-muted">Petugas: <?= esc($shipping['user_kirim_name']) ?></small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box">
                        <h6><i class="bi bi-geo-alt"></i> PENERIMA (Branch)</h6>
                        <strong><?= esc($shipping['branch_name']) ?></strong><br>
                        <?= esc($shipping['branch_address'] ?? '-') ?><br>
                        <?php if ($shipping['user_terima_name']): ?>
                        <small class="text-muted">Diterima: <?= esc($shipping['user_terima_name']) ?></small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Detail Barang -->
            <table class="detail-table">
                <thead>
                    <tr>
                        <th width="15%">SKU</th>
                        <th width="35%">Nama Barang</th>
                        <th width="10%" class="text-center">Qty</th>
                        <th width="15%" class="text-end">HPP/Unit</th>
                        <th width="15%" class="text-end">Biaya Layanan</th>
                        <th width="10%" class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= esc($shipping['sku']) ?></td>
                        <td><strong><?= esc($shipping['nama_barang']) ?></strong></td>
                        <td class="text-center"><?= number_format($shipping['qty'], 0, ',', '.') ?></td>
                        <td class="text-end">Rp <?= number_format($shipping['hpp'], 0, ',', '.') ?></td>
                        <td class="text-end">Rp <?= number_format($shipping['biaya_layanan'] ?? 0, 0, ',', '.') ?></td>
                        <td class="text-end">Rp <?= number_format($shipping['hpp'] * $shipping['qty'], 0, ',', '.') ?></td>
                    </tr>
                </tbody>
            </table>

            <!-- Summary Calculation -->
            <div class="row mt-3">
                <div class="col-md-6 offset-md-6">
                    <table class="table table-sm">
                        <tr>
                            <td class="text-end"><strong>Subtotal HPP:</strong></td>
                            <td class="text-end" width="40%">Rp <?= number_format($shipping['hpp'] * $shipping['qty'], 0, ',', '.') ?></td>
                        </tr>
                        <tr>
                            <td class="text-end"><strong>Biaya Layanan:</strong></td>
                            <td class="text-end">Rp <?= number_format(($shipping['biaya_layanan'] ?? 0) * $shipping['qty'], 0, ',', '.') ?></td>
                        </tr>
                        <tr class="table-dark">
                            <td class="text-end"><strong>TOTAL HARGA:</strong></td>
                            <td class="text-end"><strong>Rp <?= number_format(($shipping['hpp'] + ($shipping['biaya_layanan'] ?? 0)) * $shipping['qty'], 0, ',', '.') ?></strong></td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Informasi Tanggal -->
            <div class="row">
                <div class="col-md-6">
                    <div class="info-box">
                        <h6>TANGGAL KIRIM</h6>
                        <strong><?= date('d F Y H:i', strtotime($shipping['tanggal_kirim'])) ?> WIB</strong>
                    </div>
                </div>
                <?php if ($shipping['tanggal_terima']): ?>
                <div class="col-md-6">
                    <div class="info-box">
                        <h6>TANGGAL TERIMA</h6>
                        <strong><?= date('d F Y H:i', strtotime($shipping['tanggal_terima'])) ?> WIB</strong>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Catatan -->
            <?php if ($shipping['notes']): ?>
            <div class="info-box">
                <h6>CATATAN</h6>
                <p class="mb-0"><?= nl2br(esc($shipping['notes'])) ?></p>
            </div>
            <?php endif; ?>

            <!-- Tanda Tangan -->
            <div class="footer-sign">
                <div class="sign-box">
                    <p class="mb-5"><strong>Pengirim</strong></p>
                    <p class="mb-0"><?= esc($shipping['user_kirim_name']) ?></p>
                    <small class="text-muted"><?= date('d/m/Y', strtotime($shipping['tanggal_kirim'])) ?></small>
                </div>
                <div class="sign-box">
                    <p class="mb-5"><strong>Penerima</strong></p>
                    <p class="mb-0"><?= $shipping['user_terima_name'] ? esc($shipping['user_terima_name']) : '_______________' ?></p>
                    <?php if ($shipping['tanggal_terima']): ?>
                    <small class="text-muted"><?= date('d/m/Y', strtotime($shipping['tanggal_terima'])) ?></small>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-3 pt-2 border-top">
                <small class="text-muted" style="font-size: 10px;">
                    Dokumen ini dicetak dari Casandra ERP System pada <?= date('d F Y H:i') ?> WIB
                </small>
            </div>
        </div>

        <!-- Print Button -->
        <div class="text-center my-4 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-lg">
                <i class="bi bi-printer"></i> Cetak Resi
            </button>
            <a href="<?= site_url('produksi/shipping-produksi') ?>" class="btn btn-secondary btn-lg">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
