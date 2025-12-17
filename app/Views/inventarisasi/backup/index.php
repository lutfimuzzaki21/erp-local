<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-hdd"></i> Backup WooCommerce</h2>
        <a href="<?= site_url('/inventarisasi/woo-sync') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Manual Backup -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-file-earmark-arrow-down"></i> Backup Orders Manual
                </div>
                <div class="card-body">
                    <form id="backupOrdersForm">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Order</label>
                            <input type="date" id="backup_date" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-download"></i> Backup Orders
                        </button>
                    </form>
                    <div id="backupOrderResult" class="mt-3"></div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-file-earmark-text"></i> Backup Logs Manual
                </div>
                <div class="card-body">
                    <form id="backupLogsForm">
                        <div class="mb-3">
                            <label class="form-label">Dari Tanggal</label>
                            <input type="date" id="log_start_date" class="form-control" value="<?= date('Y-m-d', strtotime('-7 days')) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sampai Tanggal</label>
                            <input type="date" id="log_end_date" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-download"></i> Backup Logs
                        </button>
                    </form>
                    <div id="backupLogResult" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Auto Backup Info -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-info text-white">
            <i class="bi bi-clock-history"></i> Auto Backup (Cron)
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                <strong>Auto Backup Otomatis:</strong> Sistem akan otomatis backup orders hari ini setiap malam jam 23:00.
                File backup disimpan di: <code>writable/backups/woocommerce/</code>
            </div>
            <p><strong>Cron URL:</strong></p>
            <code>https://erp.casandraonline.com/index.php/inventarisasi/backup/auto-backup</code>
            
            <div class="mt-3">
                <button class="btn btn-warning" id="btnCleanOld">
                    <i class="bi bi-trash"></i> Hapus Backup Lama (>30 hari)
                </button>
            </div>
        </div>
    </div>

    <!-- List Backups -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span><i class="bi bi-folder"></i> Daftar Backup Files</span>
            <button class="btn btn-sm btn-light" id="btnRefreshList">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="backupTable">
                    <thead>
                        <tr>
                            <th>Filename</th>
                            <th>Size</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="backupTableBody">
                        <tr>
                            <td colspan="4" class="text-center">
                                <span class="spinner-border spinner-border-sm"></span> Loading...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load backup list
    loadBackupList();

    // Backup Orders Form
    document.getElementById('backupOrdersForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const date = document.getElementById('backup_date').value;
        const resultDiv = document.getElementById('backupOrderResult');
        
        resultDiv.innerHTML = '<div class="alert alert-info"><span class="spinner-border spinner-border-sm"></span> Creating backup...</div>';
        
        fetch(`<?= site_url('/inventarisasi/backup/backup-orders') ?>?date=${date}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    resultDiv.innerHTML = `
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> ${data.message}
                            <br><strong>File:</strong> ${data.data.filename}
                            <br><strong>Size:</strong> ${data.data.file_size}
                            <br><strong>Orders:</strong> ${data.data.total_orders}
                        </div>
                    `;
                    loadBackupList();
                } else {
                    resultDiv.innerHTML = `<div class="alert alert-danger"><i class="bi bi-x-circle"></i> ${data.message}</div>`;
                }
            })
            .catch(err => {
                resultDiv.innerHTML = `<div class="alert alert-danger">Error: ${err.message}</div>`;
            });
    });

    // Backup Logs Form
    document.getElementById('backupLogsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const startDate = document.getElementById('log_start_date').value;
        const endDate = document.getElementById('log_end_date').value;
        const resultDiv = document.getElementById('backupLogResult');
        
        resultDiv.innerHTML = '<div class="alert alert-info"><span class="spinner-border spinner-border-sm"></span> Creating log backup...</div>';
        
        fetch(`<?= site_url('/inventarisasi/backup/backup-logs') ?>?start_date=${startDate}&end_date=${endDate}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    resultDiv.innerHTML = `
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> ${data.message}
                            <br><strong>File:</strong> ${data.data.filename}
                            <br><strong>Size:</strong> ${data.data.file_size}
                            <br><strong>Logs:</strong> ${data.data.total_logs}
                        </div>
                    `;
                    loadBackupList();
                } else {
                    resultDiv.innerHTML = `<div class="alert alert-danger"><i class="bi bi-x-circle"></i> ${data.message}</div>`;
                }
            })
            .catch(err => {
                resultDiv.innerHTML = `<div class="alert alert-danger">Error: ${err.message}</div>`;
            });
    });

    // Refresh List
    document.getElementById('btnRefreshList').addEventListener('click', loadBackupList);

    // Clean Old Backups
    document.getElementById('btnCleanOld').addEventListener('click', function() {
        if (!confirm('Hapus semua backup yang lebih dari 30 hari?')) return;
        
        fetch(`<?= site_url('/inventarisasi/backup/clean-old-backups') ?>`)
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                loadBackupList();
            });
    });

    function loadBackupList() {
        const tbody = document.getElementById('backupTableBody');
        tbody.innerHTML = '<tr><td colspan="4" class="text-center"><span class="spinner-border spinner-border-sm"></span> Loading...</td></tr>';
        
        fetch(`<?= site_url('/inventarisasi/backup/list-backups') ?>`)
            .then(res => res.json())
            .then(data => {
                if (data.success && data.data.length > 0) {
                    tbody.innerHTML = data.data.map(backup => `
                        <tr>
                            <td><code>${backup.filename}</code></td>
                            <td>${backup.size}</td>
                            <td>${backup.created}</td>
                            <td>
                                <a href="<?= site_url('/inventarisasi/backup/download') ?>/${backup.filename}" 
                                   class="btn btn-sm btn-primary">
                                    <i class="bi bi-download"></i> Download
                                </a>
                            </td>
                        </tr>
                    `).join('');
                } else {
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Belum ada backup</td></tr>';
                }
            })
            .catch(err => {
                tbody.innerHTML = `<tr><td colspan="4" class="text-center text-danger">Error: ${err.message}</td></tr>`;
            });
    }
});
</script>

<?= $this->endSection() ?>
