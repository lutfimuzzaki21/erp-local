<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            line-height: 1.4;
        }

        .container {
            width: 100%;
            padding: 20px;
        }

        /* Header */
        .header {
            border-bottom: 2px solid #333;
            margin-bottom: 20px;
            padding-bottom: 15px;
        }

        .header-title {
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 5px;
            color: #000;
        }

        .header-subtitle {
            font-size: 12px;
            text-align: center;
            color: #666;
            margin-bottom: 10px;
        }

        .header-info {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            margin-top: 10px;
        }

        .header-info-left, .header-info-right {
            width: 48%;
        }

        .header-info-item {
            margin-bottom: 3px;
        }

        .info-label {
            font-weight: bold;
            color: #333;
            display: inline-block;
            width: 80px;
        }

        .info-value {
            color: #333;
        }

        /* Filter Info */
        .filter-info {
            background-color: #f5f5f5;
            padding: 10px;
            border-left: 3px solid #007bff;
            margin-bottom: 20px;
            font-size: 11px;
        }

        .filter-info strong {
            color: #333;
        }

        /* Table */
        .table-wrapper {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table thead {
            background-color: #f8f9fa;
            border-bottom: 2px solid #333;
        }

        table th {
            padding: 10px 5px;
            text-align: left;
            font-size: 11px;
            font-weight: bold;
            color: #000;
            border: 1px solid #ddd;
        }

        table td {
            padding: 8px 5px;
            font-size: 10px;
            border: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tbody tr:hover {
            background-color: #f5f5f5;
        }

        /* Status Badge */
        .badge {
            display: inline-block;
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            color: #fff;
        }

        .badge-pending {
            background-color: #ffc107;
            color: #000;
        }

        .badge-approved {
            background-color: #28a745;
        }

        .badge-rejected {
            background-color: #dc3545;
        }

        /* Summary Section */
        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .summary-title {
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 12px;
            color: #000;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            font-size: 11px;
            border-bottom: 1px solid #eee;
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-label {
            font-weight: bold;
            color: #333;
        }

        .summary-value {
            color: #000;
        }

        /* Footer */
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        .footer-text {
            margin-bottom: 5px;
        }

        /* Page break */
        .page-break {
            page-break-after: always;
        }

        /* Print specific */
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            
            .container {
                padding: 10px;
            }
            
            table {
                page-break-inside: avoid;
            }
            
            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-title">LAPORAN RETUR SUPPLIER</div>
            <div class="header-subtitle">CASANDRA FASHION</div>
            
            <div class="header-info">
                <div class="header-info-left">
                    <div class="header-info-item">
                        <span class="info-label">Periode:</span>
                        <span class="info-value">
                            <?= date('d/m/Y', strtotime($tanggal_awal)) ?> - <?= date('d/m/Y', strtotime($tanggal_akhir)) ?>
                        </span>
                    </div>
                    <div class="header-info-item">
                        <span class="info-label">Total Barang:</span>
                        <span class="info-value"><?= $total_barang ?></span>
                    </div>
                </div>
                <div class="header-info-right" style="text-align: right;">
                    <div class="header-info-item">
                        <span class="info-label">Tanggal Cetak:</span>
                        <span class="info-value"><?= $tanggal_cetak ?></span>
                    </div>
                    <div class="header-info-item">
                        <span class="info-label">Total Qty:</span>
                        <span class="info-value"><?= $total_jumlah ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Info -->
        <div class="filter-info">
            <strong>Filter Periode:</strong> <?= date('d/m/Y', strtotime($tanggal_awal)) ?> sampai <?= date('d/m/Y', strtotime($tanggal_akhir)) ?>
        </div>

        <!-- Table -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 8%; text-align: center;">No</th>
                        <th style="width: 10%;">Tanggal</th>
                        <th style="width: 8%;">SKU</th>
                        <th style="width: 15%;">Nama Barang</th>
                        <th style="width: 12%;">Supplier</th>
                        <th style="width: 8%; text-align: center;">Qty</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 12%;">Alasan</th>
                        <th style="width: 10%;">User</th>
                        <th style="width: 10%;">Cabang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($retur_list as $retur) : 
                    ?>
                        <tr>
                            <td style="text-align: center;"><?= $no++ ?></td>
                            <td><?= date('d/m/Y', strtotime($retur['tanggal'])) ?></td>
                            <td><?= esc($retur['sku']) ?></td>
                            <td><?= esc($retur['nama_barang']) ?></td>
                            <td><?= esc($retur['nama_supplier'] ?? '-') ?></td>
                            <td style="text-align: center;"><?= $retur['jumlah'] ?></td>
                            <td>
                                <?php
                                $statusClass = 'badge-pending';
                                $statusText = 'Pending';
                                
                                if ($retur['status'] === 'pending') {
                                    $statusClass = 'badge-pending';
                                    $statusText = 'Pending';
                                } elseif ($retur['status'] === 'approved') {
                                    $statusClass = 'badge-approved';
                                    $statusText = 'Disetujui';
                                } elseif ($retur['status'] === 'rejected') {
                                    $statusClass = 'badge-rejected';
                                    $statusText = 'Ditolak';
                                }
                                ?>
                                <span class="badge <?= $statusClass ?>"><?= $statusText ?></span>
                            </td>
                            <td><?= esc(substr($retur['alasan'], 0, 20)) ?></td>
                            <td><?= esc($retur['nama_user']) ?></td>
                            <td><?= esc($retur['nama_cabang']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Summary -->
        <div class="summary">
            <div class="summary-title">RINGKASAN LAPORAN</div>
            <div class="summary-row">
                <span class="summary-label">Total Item Retur:</span>
                <span class="summary-value"><?= $total_barang ?> item</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Total Kuantitas:</span>
                <span class="summary-value"><?= $total_jumlah ?> unit</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Status Pending:</span>
                <span class="summary-value">
                    <?php 
                    $pending = count(array_filter($retur_list, fn($r) => $r['status'] === 'pending'));
                    echo $pending . ' item';
                    ?>
                </span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Status Disetujui:</span>
                <span class="summary-value">
                    <?php 
                    $approved = count(array_filter($retur_list, fn($r) => $r['status'] === 'approved'));
                    echo $approved . ' item';
                    ?>
                </span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Status Ditolak:</span>
                <span class="summary-value">
                    <?php 
                    $rejected = count(array_filter($retur_list, fn($r) => $r['status'] === 'rejected'));
                    echo $rejected . ' item';
                    ?>
                </span>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-text">Laporan ini dicetak secara otomatis oleh sistem ERP Casandra Online</div>
            <div class="footer-text">Halaman ini untuk referensi internal. Tidak boleh diperbanyak tanpa izin dari manajemen.</div>
            <div class="footer-text" style="margin-top: 10px; font-size: 9px;">
                Generated: <?= date('d/m/Y H:i:s') ?>
            </div>
        </div>
    </div>
</body>
</html>
