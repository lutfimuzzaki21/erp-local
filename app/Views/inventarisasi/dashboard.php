<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --danger-gradient: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        --info-gradient: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        --glass-bg: rgba(255, 255, 255, 0.95);
        --glass-border: rgba(255, 255, 255, 0.2);
        --shadow-light: 0 4px 20px rgba(0, 0, 0, 0.08);
        --shadow-medium: 0 8px 32px rgba(31, 38, 135, 0.15);
        --shadow-strong: 0 12px 40px rgba(31, 38, 135, 0.25);
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    .dashboard-header {
        background: var(--primary-gradient);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: var(--shadow-strong);
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translate(-50%, -50%) rotate(0deg); }
        50% { transform: translate(-50%, -50%) rotate(180deg); }
    }

    .metric-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: var(--shadow-medium);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .metric-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
    }

    .metric-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: var(--shadow-strong);
    }

    .metric-card.success::before { background: var(--success-gradient); }
    .metric-card.warning::before { background: var(--warning-gradient); }
    .metric-card.danger::before { background: var(--danger-gradient); }
    .metric-card.info::before { background: var(--info-gradient); }

    .metric-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .metric-value {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
        line-height: 1.2;
        word-break: break-word;
    }

    .metric-label {
        font-size: 0.9rem;
        opacity: 0.8;
        font-weight: 500;
    }

    .chart-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        box-shadow: var(--shadow-medium);
        overflow: hidden;
    }

    .chart-header {
        padding: 1.5rem;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        background: linear-gradient(135deg, rgba(255,255,255,0.8) 0%, rgba(255,255,255,0.4) 100%);
    }

    .chart-container {
        position: relative;
        height: 350px;
        padding: 1rem;
    }

    .activity-card, .alert-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        box-shadow: var(--shadow-light);
        height: 100%;
    }

    .activity-item, .alert-item {
        padding: 1rem;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .activity-item:hover, .alert-item:hover {
        background: rgba(0,123,255,0.05);
        transform: translateX(5px);
    }

    .activity-item:last-child, .alert-item:last-child {
        border-bottom: none;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .activity-icon.add { background: rgba(40, 167, 69, 0.1); color: #28a745; }
    .activity-icon.update { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
    .activity-icon.delete { background: rgba(220, 53, 69, 0.1); color: #dc3545; }

    .alert-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .alert-icon.warning { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
    .alert-icon.info { background: rgba(0, 123, 255, 0.1); color: #007bff; }
    .alert-icon.danger { background: rgba(220, 53, 69, 0.1); color: #dc3545; }

    .branch-selector {
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 15px;
        padding: 0.5rem 1rem;
        color: #333;
        font-weight: 500;
        box-shadow: var(--shadow-light);
    }

    .branch-selector:focus {
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .status-indicator {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #28a745;
        box-shadow: 0 0 10px rgba(40, 167, 69, 0.5);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(40, 167, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
    }

    .loading-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(5px);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        z-index: 10;
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .stat-comparison {
        font-size: 0.8rem;
        opacity: 0.7;
    }

    .stat-comparison.positive { color: #28a745; }
    .stat-comparison.negative { color: #dc3545; }
</style>

<div class="container-fluid p-4">
    <!-- Modern Header -->
    <div class="dashboard-header fade-in">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h2 mb-2 fw-bold">
                    <i class="bi bi-speedometer2 me-3"></i>
                    Dashboard Inventarisasi
                </h1>
                <p class="mb-0 opacity-90">
                    <i class="bi bi-building me-2"></i>
                    Cabang: <strong><?= esc($current_branch['name']) ?></strong>
                    <?php if (in_array($user_role, ['admin', 'owner'])): ?>
                        <span class="ms-3">
                            <i class="bi bi-people me-1"></i>
                            Mode: Multi-branch
                        </span>
                    <?php endif; ?>
                </p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <?php if (in_array($user_role, ['admin', 'owner']) && count($branches) > 1): ?>
                    <select id="branchSelector" class="form-select branch-selector">
                        <?php foreach ($branches as $branch): ?>
                            <option value="<?= $branch['id'] ?>" <?= $branch['id'] == $branch_id ? 'selected' : '' ?>>
                                <?= esc($branch['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
                <div class="text-end">
                    <small class="d-block opacity-75">Terakhir diperbarui</small>
                    <span id="lastUpdate" class="fw-bold"><?= date('d/m/Y H:i:s') ?></span>
                </div>
            </div>
        </div>
        <div class="status-indicator" title="Dashboard Active"></div>
    </div>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card fade-in">
                <div class="metric-icon" style="background: var(--primary-gradient); color: white;">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="metric-value" id="totalBarang"><?= number_format($summary['total_barang']) ?></div>
                <div class="metric-label">Total Barang</div>
                <div class="stat-comparison positive">
                    <i class="bi bi-arrow-up"></i> Item terdaftar
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card success fade-in">
                <div class="metric-icon" style="background: var(--success-gradient); color: white;">
                    <i class="bi bi-stack"></i>
                </div>
                <div class="metric-value" id="totalStok"><?= number_format($summary['total_stok']) ?></div>
                <div class="metric-label">Total Stok</div>
                <div class="stat-comparison positive">
                    <i class="bi bi-check-circle"></i> Unit tersedia
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card warning fade-in">
                <div class="metric-icon" style="background: var(--warning-gradient); color: white;">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div class="metric-value" id="nilaiInventori">
                    Rp <?= number_format($summary['nilai_inventori_jual'], 0, ',', '.') ?><br>
                    <small class="text-muted">Beli: Rp <?= number_format($summary['nilai_inventori_beli'], 0, ',', '.') ?></small>
                </div>
                <div class="metric-label">Nilai Inventori</div>
                <div class="stat-comparison">
                    <i class="bi bi-graph-up"></i> Total nilai aset
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card danger fade-in">
                <div class="metric-icon" style="background: var(--danger-gradient); color: white;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div class="metric-value" id="stokRendah"><?= $summary['barang_stok_rendah'] ?></div>
                <div class="metric-label">Stok Rendah</div>
                <div class="stat-comparison negative">
                    <i class="bi bi-arrow-down"></i> Perlu restock
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Performance -->
    <div class="row mb-4">
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card fade-in">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="metric-value text-success" id="penjualanBulan">
                            Rp <?= number_format($summary['penjualan_bulan_ini'], 0, ',', '.') ?>
                        </div>
                        <div class="metric-label">Penjualan Bulan Ini</div>
                        <?php
                        $penjualanChange = $comparison_data['penjualan'] > 0 ?
                            (($summary['penjualan_bulan_ini'] - $comparison_data['penjualan']) / $comparison_data['penjualan'] * 100) : 0;
                        ?>
                        <div class="stat-comparison <?= $penjualanChange >= 0 ? 'positive' : 'negative' ?>">
                            <i class="bi bi-arrow-<?= $penjualanChange >= 0 ? 'up' : 'down' ?>"></i>
                            <?= abs($penjualanChange) > 0 ? number_format(abs($penjualanChange), 1) . '%' : '0%' ?> vs bulan lalu
                        </div>
                    </div>
                    <div class="metric-icon" style="background: linear-gradient(135deg, #28a745, #20c997); color: white;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card fade-in">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="metric-value text-primary" id="pembelianBulan">
                            Rp <?= number_format($summary['pembelian_bulan_ini'], 0, ',', '.') ?>
                        </div>
                        <div class="metric-label">Pembelian Bulan Ini</div>
                        <?php
                        $pembelianChange = $comparison_data['pembelian'] > 0 ?
                            (($summary['pembelian_bulan_ini'] - $comparison_data['pembelian']) / $comparison_data['pembelian'] * 100) : 0;
                        ?>
                        <div class="stat-comparison <?= $pembelianChange >= 0 ? 'positive' : 'negative' ?>">
                            <i class="bi bi-arrow-<?= $pembelianChange >= 0 ? 'up' : 'down' ?>"></i>
                            <?= abs($pembelianChange) > 0 ? number_format(abs($pembelianChange), 1) . '%' : '0%' ?> vs bulan lalu
                        </div>
                    </div>
                    <div class="metric-icon" style="background: var(--primary-gradient); color: white;">
                        <i class="bi bi-cart-plus"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card fade-in">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="metric-value text-warning" id="pembelianPending">
                            <?= $summary['pembelian_pending'] ?>
                        </div>
                        <div class="metric-label">Pembelian Pending</div>
                        <div class="stat-comparison">
                            <i class="bi bi-clock"></i> Menunggu verifikasi
                        </div>
                    </div>
                    <div class="metric-icon" style="background: var(--warning-gradient); color: white;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card fade-in">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="metric-value text-danger" id="penjualanPending">
                            <?= $summary['penjualan_pending'] ?>
                        </div>
                        <div class="metric-label">Penjualan Pending</div>
                        <div class="stat-comparison">
                            <i class="bi bi-exclamation-circle"></i> Menunggu verifikasi
                        </div>
                    </div>
                    <div class="metric-icon" style="background: var(--danger-gradient); color: white;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Charts -->
    <div class="row mb-4">
        <div class="col-lg-8 mb-4">
            <div class="chart-card fade-in">
                <div class="chart-header">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div style="width: 40px; height: 40px; border-radius: 12px; background: var(--primary-gradient); display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-1 fw-bold">Trend Penjualan & Pembelian</h5>
                            <p class="mb-0 text-muted small">7 hari terakhir</p>
                        </div>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="trendChart"></canvas>
                </div>
                <!-- Add dropdown for trend selection -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="fw-bold">Trend Penjualan & Pembelian</h5>
                        <p class="text-muted small">Pilih periode</p>
                    </div>
                    <div>
                        <select id="trendPeriod" class="form-select form-select-sm">
                            <option value="7">7 Hari Terakhir</option>
                            <option value="30">1 Bulan Terakhir</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="chart-card fade-in">
                <div class="chart-header">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div style="width: 40px; height: 40px; border-radius: 12px; background: var(--success-gradient); display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="bi bi-pie-chart"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-1 fw-bold">Distribusi Stok</h5>
                            <p class="mb-0 text-muted small">Per kategori</p>
                        </div>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity & Alerts -->
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="activity-card fade-in">
                <div class="chart-header">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div style="width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, #17a2b8, #20c997); display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="bi bi-clock-history"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Aktivitas Terbaru</h6>
                            <p class="mb-0 text-muted small">Log aktivitas sistem</p>
                        </div>
                    </div>
                </div>
                <div style="max-height: 400px; overflow-y: auto;">
                    <div id="recentActivities">
                        <?php if (!empty($recent_activities)): ?>
                            <?php foreach ($recent_activities as $activity): ?>
                                <div class="activity-item">
                                    <div class="d-flex align-items-start">
                                        <div class="activity-icon <?= strtolower($activity['aksi']) ?>">
                                            <i class="bi bi-<?= strtolower($activity['aksi']) === 'add' ? 'plus-circle' : (strtolower($activity['aksi']) === 'update' ? 'pencil' : 'trash') ?>"></i>
                                        </div>
                                        <div class="ms-3 flex-grow-1">
                                            <div class="fw-bold small mb-1">
                                                <?= esc($activity['aksi']) ?> - <?= esc($activity['nama_barang']) ?>
                                            </div>
                                            <div class="text-muted small">
                                                <i class="bi bi-person"></i> <?= esc($activity['username'] ?? 'System') ?> •
                                                <i class="bi bi-calendar"></i> <?= date('d/m H:i', strtotime($activity['created_at'])) ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-clock-history fs-2 mb-2"></i>
                                <div>Belum ada aktivitas</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="activity-card fade-in">
                <div class="chart-header">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div style="width: 40px; height: 40px; border-radius: 12px; background: var(--danger-gradient); display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Peringatan Stok</h6>
                            <p class="mb-0 text-muted small">Barang perlu restock</p>
                        </div>
                    </div>
                </div>
                <div style="max-height: 400px; overflow-y: auto;">
                    <div id="lowStockItems">
                        <?php if (!empty($low_stock_items)): ?>
                            <?php foreach ($low_stock_items as $item): ?>
                                <div class="alert-item">
                                    <div class="d-flex align-items-start">
                                        <div class="alert-icon danger">
                                            <i class="bi bi-dash-circle"></i>
                                        </div>
                                        <div class="ms-3 flex-grow-1">
                                            <div class="fw-bold small mb-1">
                                                <?= esc($item['nama']) ?>
                                            </div>
                                            <div class="text-muted small mb-1">
                                                <span class="badge bg-danger">Stok: <?= $item['stok'] ?> unit</span>
                                            </div>
                                            <?php if (!empty($item['kategori_nama'])): ?>
                                                <div class="text-muted small">
                                                    <i class="bi bi-tag"></i> <?= esc($item['kategori_nama']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-check-circle fs-2 mb-2 text-success"></i>
                                <div>Semua stok aman</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="activity-card fade-in">
                <div class="chart-header">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div style="width: 40px; height: 40px; border-radius: 12px; background: var(--warning-gradient); display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="bi bi-trophy"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Produk Terlaris</h6>
                            <p class="mb-0 text-muted small">Bulan ini</p>
                        </div>
                    </div>
                </div>
                <div style="max-height: 400px; overflow-y: auto;">
                    <div id="topProducts">
                        <?php if (!empty($top_products)): ?>
                            <?php foreach ($top_products as $product): ?>
                                <div class="alert-item">
                                    <div class="d-flex align-items-start">
                                        <div class="alert-icon warning">
                                            <i class="bi bi-star"></i>
                                        </div>
                                        <div class="ms-3 flex-grow-1">
                                            <div class="fw-bold small mb-1">
                                                <?= esc($product['nama_barang']) ?>
                                            </div>
                                            <div class="text-muted small mb-1">
                                                <span class="badge bg-success">Terjual: <?= $product['total_terjual'] ?> unit</span>
                                            </div>
                                            <div class="text-muted small">
                                                <i class="bi bi-cash"></i> Rp <?= number_format($product['total_revenue']) ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-bar-chart fs-2 mb-2"></i>
                                <div>Belum ada data penjualan</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let trendChart, categoryChart;
    let currentBranchId = <?= $branch_id ?>;
    let isRefreshing = false;

    // PHP data to JavaScript
    const initialChartData = <?= json_encode($chart_data) ?>;
    const initialAlerts = <?= json_encode($alerts) ?>;

    // Format currency helper
    function formatCurrency(amount) {
        if (amount >= 1000000000) {
            return 'Rp ' + (amount / 1000000000).toFixed(1) + 'B';
        } else if (amount >= 1000000) {
            return 'Rp ' + (amount / 1000000).toFixed(1) + 'M';
        } else if (amount >= 1000) {
            return 'Rp ' + (amount / 1000).toFixed(0) + 'K';
        }
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    }

    // Format inventory values helper
    function formatInventoryValues(beliValue, jualValue) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(jualValue) + '<br><small class="text-muted">Beli: Rp ' + new Intl.NumberFormat('id-ID').format(beliValue) + '</small>';
    }

    // Show loading overlay
    function showLoading(element) {
        const overlay = document.createElement('div');
        overlay.className = 'loading-overlay';
        overlay.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
        element.style.position = 'relative';
        element.appendChild(overlay);
        return overlay;
    }

    // Hide loading overlay
    function hideLoading(element, overlay) {
        if (overlay && overlay.parentNode) {
            overlay.parentNode.removeChild(overlay);
        }
    }

    // Generate chart colors
    function generate_chart_colors(count) {
        const colors = [];
        const baseColors = [
            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
            '#FF9F40', '#FF6384', '#C9CBCF', '#4BC0C0', '#FF6384'
        ];
        for (let i = 0; i < count; i++) {
            colors.push(baseColors[i % baseColors.length]);
        }
        return colors;
    }

    // Initialize charts
    function initCharts(chartData = initialChartData) {
        // Destroy existing charts
        if (trendChart) trendChart.destroy();
        if (categoryChart) categoryChart.destroy();

        // Trend Chart
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        trendChart = new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: chartData.penjualan.map(item => item.tanggal),
                datasets: [{
                    label: 'Penjualan',
                    data: chartData.penjualan.map(item => item.total),
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#28a745',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }, {
                    label: 'Pembelian',
                    data: chartData.pembelian.map(item => item.total),
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#007bff',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: Rp ${context.raw.toLocaleString('id-ID')}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return `Rp ${value.toLocaleString('id-ID')}`;
                            }
                        }
                    }
                }
            }
        });

        // Category Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        categoryChart = new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: chartData.stok_per_kategori.map(item => item.kategori || 'Lainnya'),
                datasets: [{
                    data: chartData.stok_per_kategori.map(item => item.total_stok),
                    backgroundColor: generate_chart_colors(chartData.stok_per_kategori.length),
                    borderWidth: 3,
                    borderColor: '#fff',
                    hoverBorderWidth: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            usePointStyle: true,
                            font: {
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.raw / total) * 100).toFixed(1);
                                return `${context.label}: ${context.raw} (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '60%'
            }
        });
    }

    // Update dashboard data
    async function updateDashboardData() {
        if (isRefreshing) return;
        isRefreshing = true;

        try {
            // Update summary
            const summaryResponse = await fetch('<?= base_url('inventarisasi/dashboard/ajax/summary') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: '<?= csrf_token() ?>=<?= csrf_hash() ?>&branch_id=' + currentBranchId
            });

            if (summaryResponse.ok) {
                const summaryData = await summaryResponse.json();
                if (summaryData.success) {
                    updateSummaryDisplay(summaryData.data);
                }
            }

            // Update charts
            const chartResponse = await fetch('<?= base_url('inventarisasi/dashboard/ajax/chart-data') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: '<?= csrf_token() ?>=<?= csrf_hash() ?>&branch_id=' + currentBranchId
            });

            if (chartResponse.ok) {
                const chartData = await chartResponse.json();
                if (chartData.success) {
                    initCharts(chartData.data);
                }
            }

            // Update last refresh time
            document.getElementById('lastUpdate').textContent = new Date().toLocaleString('id-ID');

        } catch (error) {
            console.error('Error updating dashboard:', error);
        } finally {
            isRefreshing = false;
        }
    }

    // Update summary display
    function updateSummaryDisplay(data) {
        // Update metric cards
        document.getElementById('totalBarang').textContent = new Intl.NumberFormat('id-ID').format(data.total_barang);
        document.getElementById('totalStok').textContent = new Intl.NumberFormat('id-ID').format(data.total_stok);
        document.getElementById('nilaiInventori').innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.nilai_inventori_jual) + '<br><small class="text-muted">Beli: Rp ' + new Intl.NumberFormat('id-ID').format(data.nilai_inventori_beli) + '</small>';
        document.getElementById('stokRendah').textContent = data.barang_stok_rendah;

        // Update monthly stats
        document.getElementById('penjualanBulan').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.penjualan_bulan_ini);
        document.getElementById('pembelianBulan').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.pembelian_bulan_ini);

        document.getElementById('pembelianPending').textContent = data.pembelian_pending;
        document.getElementById('penjualanPending').textContent = data.penjualan_pending;
    }

    // Branch selector change handler
    document.getElementById('branchSelector')?.addEventListener('change', function() {
        currentBranchId = parseInt(this.value);
        window.location.href = '<?= base_url('inventarisasi') ?>?branch_id=' + currentBranchId;
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        initCharts();

        // Trend period change handler
        document.getElementById('trendPeriod').addEventListener('change', function() {
            const period = this.value;
            fetch('<?= base_url('inventarisasi/dashboard/ajaxChartData') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: '<?= csrf_token() ?>=<?= csrf_hash() ?>&branch_id=' + currentBranchId + '&period=' + period
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    initCharts(data.data);
                }
            });
        });

        // Add staggered animation to cards
        const cards = document.querySelectorAll('.metric-card, .chart-card, .activity-card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            setTimeout(() => {
                card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 150);
        });

        // Show alerts if any
        if (initialAlerts && initialAlerts.length > 0) {
            showAlerts(initialAlerts);
        }
    });

    // Show alerts function
    function showAlerts(alerts) {
        if (!alerts || alerts.length === 0) return;

        alerts.forEach(alert => {
            // You can implement toast notifications or alert display here
            console.log('Alert:', alert);
        });
    }

    // ...existing code...

    // Auto refresh every 5 minutes
    setInterval(updateDashboardData, 300000);

    // Manual refresh on button click (you can add a refresh button)
    window.refreshDashboard = function() {
        updateDashboardData();
    };
</script>

<?= $this->endSection() ?>