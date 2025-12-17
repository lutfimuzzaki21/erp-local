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

    .plant-selector {
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 15px;
        padding: 0.5rem 1rem;
        color: #333;
        font-weight: 500;
        box-shadow: var(--shadow-light);
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="container-fluid p-4">
    <!-- Modern Header -->
    <div class="dashboard-header fade-in">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h2 mb-2 fw-bold">
                    <i class="bi bi-speedometer2 me-3"></i>
                    Dashboard Produksi
                </h1>
                <p class="mb-0 opacity-90">
                    <i class="bi bi-building me-2"></i>
                    Plant: <strong><?= esc($current_plant['name']) ?></strong>
                    <?php if (!empty($current_plant['location'])): ?>
                        <br><small>Lokasi: <?= esc($current_plant['location']) ?></small>
                    <?php endif; ?>
                    <?php if (in_array($user_role, ['admin', 'owner'])): ?>
                        <span class="ms-3">
                            <i class="bi bi-people me-1"></i>
                            Mode: Multi-plant
                        </span>
                    <?php endif; ?>
                </p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <?php if (in_array($user_role, ['admin', 'owner']) && count($plants) > 1): ?>
                    <select id="plantSelector" class="form-select plant-selector">
                        <?php foreach ($plants as $plant): ?>
                            <option value="<?= $plant['id'] ?>" <?= $plant['id'] == $plant_id ? 'selected' : '' ?>>
                                <?= esc($plant['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
                <div class="text-end">
                    <small class="d-block opacity-75">Terakhir diperbarui</small>
                    <span id="lastUpdate" class="fw-bold">Loading...</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card fade-in">
                <div class="metric-icon" style="background: var(--primary-gradient); color: white;">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="metric-value" id="totalBahanBaku">
                    Rp <?= number_format($summary['total_bahan_baku']) ?>
                </div>
                <div class="metric-label">Total Bahan Baku</div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card success fade-in">
                <div class="metric-icon" style="background: var(--success-gradient); color: white;">
                    <i class="bi bi-stack"></i>
                </div>
                <div class="metric-value" id="totalStokBahan">
                    Rp <?= number_format($summary['total_stok_bahan']) ?>
                </div>
                <div class="metric-label">Total Stok Bahan</div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card warning fade-in">
                <div class="metric-icon" style="background: var(--warning-gradient); color: white;">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div class="metric-value" id="nilaiBahanBaku">
                    Rp <?= number_format($summary['nilai_bahan_baku'], 0, ',', '.') ?>
                </div>
                <div class="metric-label">Nilai Bahan Baku</div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card danger fade-in">
                <div class="metric-icon" style="background: var(--danger-gradient); color: white;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div class="metric-value" id="bahanStokRendah">
                    Rp <?= $summary['bahan_stok_rendah'] ?>
                </div>
                <div class="metric-label">Bahan Stok Rendah</div>
            </div>
        </div>
    </div>

    <!-- Production Metrics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card fade-in">
                <div class="metric-icon" style="background: linear-gradient(135deg, #17a2b8, #20c997); color: white;">
                    <i class="bi bi-receipt"></i>
                </div>
                <div class="metric-value" id="totalResep">
                    Rp <?= number_format($summary['total_resep']) ?>
                </div>
                <div class="metric-label">Total Resep</div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card fade-in">
                <div class="metric-icon" style="background: var(--primary-gradient); color: white;">
                    <i class="bi bi-gear"></i>
                </div>
                <div class="metric-value" id="produksiBulanIni">
                    Rp <?= number_format($summary['produksi_bulan_ini']) ?>
                </div>
                <div class="metric-label">Produksi Bulan Ini</div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card fade-in">
                <div class="metric-icon" style="background: var(--success-gradient); color: white;">
                    <i class="bi bi-boxes"></i>
                </div>
                <div class="metric-value" id="totalBarangProduksi">
                    Rp <?= number_format($summary['total_barang_produksi']) ?>
                </div>
                <div class="metric-label">Total Barang Produksi</div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6 mb-4">
            <div class="metric-card fade-in">
                <div class="metric-icon" style="background: var(--info-gradient); color: white;">
                    <i class="bi bi-graph-up"></i>
                </div>
                <div class="metric-value" id="totalStokBarangProduksi">
                    Rp <?= number_format($summary['total_stok_barang_produksi']) ?>
                </div>
                <div class="metric-label">Stok Barang Produksi</div>
            </div>
        </div>
    </div>

    <!-- Charts and Activity -->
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
                            <h5 class="mb-1 fw-bold">Trend Produksi</h5>
                            <p class="mb-0 text-muted small">7 hari terakhir</p>
                        </div>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="productionChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="activity-card fade-in">
                <div class="chart-header">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div style="width: 40px; height: 40px; border-radius: 12px; background: var(--warning-gradient); color: white;">
                                <i class="bi bi-trophy"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Produksi Terbanyak</h6>
                            <p class="mb-0 text-muted small">Bulan ini</p>
                        </div>
                    </div>
                </div>
                <div style="max-height: 400px; overflow-y: auto;">
                    <div id="topProduction">
                        <?php if (!empty($top_production)): ?>
                            <?php foreach ($top_production as $production): ?>
                                <div class="alert-item">
                                    <div class="d-flex align-items-start">
                                        <div class="alert-icon warning">
                                            <i class="bi bi-star"></i>
                                        </div>
                                        <div class="ms-3 flex-grow-1">
                                            <div class="fw-bold small mb-1">
                                                <?= esc($production['nama_barang']) ?>
                                            </div>
                                            <div class="text-muted small mb-1">
                                                <span class="badge bg-success">Produksi: <?= $production['total_produksi'] ?> unit</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-bar-chart fs-2 mb-2"></i>
                                <div>Belum ada data produksi</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities & Low Stock Alerts -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="activity-card fade-in">
                <div class="chart-header">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div style="width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, #17a2b8, #20c997); display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="bi bi-clock-history"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Aktivitas Produksi Terbaru</h6>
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
                                        <div class="activity-icon add">
                                            <i class="bi bi-plus-circle"></i>
                                        </div>
                                        <div class="ms-3 flex-grow-1">
                                            <div class="fw-bold small mb-1">
                                                Produksi - <?= esc($activity['nama_barang']) ?>
                                            </div>
                                            <div class="text-muted small mb-1">
                                                <span class="badge bg-info">Qty: <?= $activity['qty_produksi'] ?> unit</span>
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
                                <div>Belum ada aktivitas produksi</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="activity-card fade-in">
                <div class="chart-header">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div style="width: 40px; height: 40px; border-radius: 12px; background: var(--danger-gradient); display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Peringatan Stok Bahan</h6>
                            <p class="mb-0 text-muted small">Bahan perlu restock</p>
                        </div>
                    </div>
                </div>
                <div style="max-height: 400px; overflow-y: auto;">
                    <div id="lowStockBahan">
                        <?php if (!empty($low_stock_bahan)): ?>
                            <?php foreach ($low_stock_bahan as $bahan): ?>
                                <div class="alert-item">
                                    <div class="d-flex align-items-start">
                                        <div class="alert-icon danger">
                                            <i class="bi bi-dash-circle"></i>
                                        </div>
                                        <div class="ms-3 flex-grow-1">
                                            <div class="fw-bold small mb-1">
                                                <?= esc($bahan['nama']) ?>
                                            </div>
                                            <div class="text-muted small mb-1">
                                                <span class="badge bg-danger">Stok: <?= $bahan['stok'] ?> unit</span>
                                            </div>
                                            <div class="text-muted small">
                                                <i class="bi bi-cash"></i> Rp <?= number_format($bahan['harga']) ?> /unit
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-check-circle fs-2 mb-2 text-success"></i>
                                <div>Semua stok bahan aman</div>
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
    let productionChart;
    let currentPlantId = <?= $plant_id ?>;

    // Initialize charts
    function initCharts() {
        const chartData = <?= json_encode($chart_data) ?>;

        // Production Trend Chart
        const ctx = document.getElementById('productionChart').getContext('2d');
        productionChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.produksi_7_hari.map(item => item.tanggal),
                datasets: [{
                    label: 'Produksi',
                    data: chartData.produksi_7_hari.map(item => item.total),
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value + ' unit';
                            }
                        }
                    }
                }
            }
        });
    }

    // Plant selector change handler
    document.getElementById('plantSelector')?.addEventListener('change', function() {
        currentPlantId = parseInt(this.value);
        window.location.href = '<?= base_url('produksi/dashboard') ?>/' + currentPlantId;
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        initCharts();

        // Update last refresh time
        document.getElementById('lastUpdate').textContent = new Date().toLocaleString('id-ID');
    });
</script>

<?= $this->endSection() ?>