<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4><i class="bi bi-arrow-repeat"></i> Sinkronisasi WooCommerce</h4>
  <a href="<?= site_url('/inventarisasi/woo-sync/logs') ?>" class="btn btn-secondary">
    <i class="bi bi-list-ul"></i> Lihat Log
  </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <?= session()->getFlashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<!-- Step 1: Test Connection -->
<div class="card mb-3 shadow-sm">
  <div class="card-header bg-primary text-white">
    <strong>📋 Step 1: Test Connection</strong>
  </div>
  <div class="card-body">
    <p class="text-muted mb-3">Pastikan koneksi ke WooCommerce API berfungsi dengan baik.</p>
    
    <button type="button" id="btnTestConnection" class="btn btn-primary">
      <i class="bi bi-plug"></i> Test Connection
    </button>
    
    <div id="connectionStatus" class="mt-3"></div>
    <div id="connectionDetails" class="mt-2" style="display:none;"></div>
  </div>
</div>

<!-- Step 2: Test Data (Dry Run) -->
<div class="card mb-3 shadow-sm">
  <div class="card-header bg-warning">
    <strong>📋 Step 2: Test Ambil Data (Dry Run)</strong>
  </div>
  <div class="card-body">
    <p class="text-muted mb-3">Test ambil data dari WooCommerce untuk tanggal tertentu (data TIDAK akan dimasukkan ke database).</p>
    
    <div class="row">
      <div class="col-md-3">
        <label class="form-label">Pilih Tanggal Test:</label>
        <input type="date" id="testDate" class="form-control" value="<?= date('Y-m-d') ?>">
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <button type="button" id="btnTestData" class="btn btn-warning" disabled>
          <i class="bi bi-search"></i> Test Ambil Data
        </button>
      </div>
    </div>
    
    <div id="testDataStatus" class="mt-3"></div>
  </div>
</div>

<!-- Step 3: Review Test Result -->
<div id="testResultSection" class="card mb-3 shadow-sm" style="display:none;">
  <div class="card-header bg-info text-white">
    <strong>📋 Step 3: Review Test Result</strong>
  </div>
  <div class="card-body">
    
    <!-- Summary Statistics -->
    <div class="row mb-4">
      <div class="col-md-3">
        <div class="card border-primary">
          <div class="card-body text-center">
            <h6 class="text-muted mb-1">Total Orders</h6>
            <h3 id="totalOrders" class="mb-0">0</h3>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card border-success">
          <div class="card-body text-center">
            <h6 class="text-muted mb-1">Total Nilai</h6>
            <h3 id="totalAmount" class="mb-0">Rp 0</h3>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card border-info">
          <div class="card-body text-center">
            <h6 class="text-muted mb-1">Akan Diverifikasi</h6>
            <h3 id="completedCount" class="mb-0">0</h3>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card border-warning">
          <div class="card-body text-center">
            <h6 class="text-muted mb-1">Warnings</h6>
            <h3 id="warningsCount" class="mb-0">0</h3>
          </div>
        </div>
      </div>
    </div>

    <!-- Warnings Section -->
    <div id="warningsSection" class="alert alert-warning" style="display:none;">
      <strong>⚠️ Perhatian - Masalah yang Ditemukan:</strong>
      <ul id="warningsList" class="mb-0"></ul>
      <hr>
      <small class="text-muted">
        <strong>Rekomendasi:</strong> Perbaiki masalah di atas sebelum mengaktifkan sinkronisasi otomatis.
      </small>
    </div>

    <!-- Data Preview Table -->
    <div class="table-responsive mb-3">
      <table class="table table-bordered table-sm table-hover">
        <thead class="table-dark">
          <tr>
            <th width="8%">Order ID</th>
            <th width="10%">Tanggal</th>
            <th width="15%">Customer</th>
            <th width="10%">Status</th>
            <th width="8%">Items</th>
            <th width="12%">Total</th>
            <th width="15%">Verifikasi</th>
            <th width="22%">Issues</th>
          </tr>
        </thead>
        <tbody id="previewTableBody">
          <!-- Filled by JavaScript -->
        </tbody>
      </table>
    </div>

    <!-- Confirmation Checkbox -->
    <div class="form-check mb-3">
      <input type="checkbox" class="form-check-input" id="confirmReview">
      <label class="form-check-label" for="confirmReview">
        <strong>✅ Saya sudah review data dan semuanya benar</strong>
      </label>
    </div>

    <button type="button" id="btnMarkTestPassed" class="btn btn-success" disabled>
      <i class="bi bi-check-circle"></i> Tandai Test Berhasil
    </button>
  </div>
</div>

<!-- Step 4: Activate Features -->
<div class="card mb-3 shadow-sm">
  <div class="card-header bg-success text-white">
    <strong>📋 Step 4: Aktifkan Fitur Sinkronisasi</strong>
  </div>
  <div class="card-body">
    
    <div class="alert alert-info">
      <i class="bi bi-info-circle"></i> Toggle hanya bisa diaktifkan setelah test berhasil.
    </div>

    <div class="row">
      <!-- Webhook -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">
              <i class="bi bi-lightning"></i> Webhook Real-time
            </h5>
            <p class="text-muted small">Order dari WooCommerce langsung masuk otomatis</p>
            
            <div class="form-check form-switch">
              <input class="form-check-input toggle-feature" 
                     type="checkbox" 
                     id="toggleWebhook" 
                     data-feature="woo_webhook"
                     <?= ($webhook_setting['is_active'] ?? 0) ? 'checked' : '' ?>
                     <?= ($webhook_setting['test_passed'] ?? 0) ? '' : 'disabled' ?>>
              <label class="form-check-label" for="toggleWebhook">
                <strong id="labelWebhook"><?= ($webhook_setting['is_active'] ?? 0) ? 'AKTIF' : 'NONAKTIF' ?></strong>
              </label>
            </div>
            
            <?php if (!empty($webhook_setting['last_sync'])): ?>
            <small class="text-muted">
              <i class="bi bi-clock"></i> Last sync: <?= date('d/m/Y H:i', strtotime($webhook_setting['last_sync'])) ?>
            </small>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Cron Job -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">
              <i class="bi bi-clock-history"></i> Cron Job Backup
            </h5>
            <p class="text-muted small">Sinkronisasi berkala setiap <?= $cron_setting['sync_interval'] ?> menit</p>
            
            <div class="form-check form-switch">
              <input class="form-check-input toggle-feature" 
                     type="checkbox" 
                     id="toggleCron" 
                     data-feature="woo_cron"
                     <?= ($cron_setting['is_active'] ?? 0) ? 'checked' : '' ?>
                     <?= ($cron_setting['test_passed'] ?? 0) ? '' : 'disabled' ?>>
              <label class="form-check-label" for="toggleCron">
                <strong id="labelCron"><?= ($cron_setting['is_active'] ?? 0) ? 'AKTIF' : 'NONAKTIF' ?></strong>
              </label>
            </div>
            
            <?php if (!empty($cron_setting['last_sync'])): ?>
            <small class="text-muted">
              <i class="bi bi-clock"></i> Last sync: <?= date('d/m/Y H:i', strtotime($cron_setting['last_sync'])) ?>
            </small>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Cron Settings -->
<div class="card shadow-sm mb-4">
  <div class="card-header bg-info text-white">
    <strong>⚙️ Pengaturan Cron Job</strong>
  </div>
  <div class="card-body">
    <form id="formCronSettings">
      <div class="row">
        <div class="col-md-4">
          <div class="mb-3">
            <label for="autoVerifyTime" class="form-label">
              <i class="bi bi-clock"></i> Jam Auto-Verify & Backup Sync
            </label>
            <input type="time" 
                   class="form-control" 
                   id="autoVerifyTime" 
                   name="auto_verify_time" 
                   value="<?= substr($auto_verify_setting['auto_verify_time'] ?? '22:00:00', 0, 5) ?>" 
                   required>
            <small class="text-muted">
              Jam untuk auto-verify order pending & backup sync (default: 22:00)
            </small>
          </div>
        </div>
        <div class="col-md-4">
          <div class="mb-3">
            <label for="syncInterval" class="form-label">
              <i class="bi bi-arrow-repeat"></i> Interval Backup Sync
            </label>
            <select class="form-select" id="syncInterval" name="sync_interval" required>
              <option value="15" <?= ($cron_setting['sync_interval'] ?? 30) == 15 ? 'selected' : '' ?>>Setiap 15 menit</option>
              <option value="30" <?= ($cron_setting['sync_interval'] ?? 30) == 30 ? 'selected' : '' ?>>Setiap 30 menit</option>
              <option value="60" <?= ($cron_setting['sync_interval'] ?? 30) == 60 ? 'selected' : '' ?>>Setiap 1 jam</option>
              <option value="120" <?= ($cron_setting['sync_interval'] ?? 30) == 120 ? 'selected' : '' ?>>Setiap 2 jam</option>
            </select>
            <small class="text-muted">
              Cron job akan sync order dari WooCommerce sesuai interval ini (backup untuk missed webhooks)
            </small>
          </div>
        </div>
        <div class="col-md-4">
          <div class="mb-3">
            <label class="form-label">
              <i class="bi bi-check-circle"></i> Auto-Verify Order
            </label>
            <div class="form-check form-switch">
              <input class="form-check-input" 
                     type="checkbox" 
                     id="autoVerifyEnabled" 
                     name="auto_verify_enabled"
                     <?= ($auto_verify_setting['is_active'] ?? 0) ? 'checked' : '' ?>>
              <label class="form-check-label" for="autoVerifyEnabled">
                <strong id="labelAutoVerify"><?= ($auto_verify_setting['is_active'] ?? 0) ? 'AKTIF' : 'NONAKTIF' ?></strong>
              </label>
            </div>
            <small class="text-muted">
              Order pending akan otomatis verified pada jam yang ditentukan
            </small>
          </div>
        </div>
      </div>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> Simpan Pengaturan
      </button>
    </form>
  </div>
</div>

<!-- Statistics Today -->
<?php if (!empty($stats['total'])): ?>
<div class="card shadow-sm">
  <div class="card-header">
    <strong>📊 Statistik Hari Ini</strong>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-md-3">
        <div class="text-center">
          <h4><?= $stats['total'] ?></h4>
          <small class="text-muted">Total Sync</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="text-center text-success">
          <h4><?= $stats['success'] ?></h4>
          <small class="text-muted">Success</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="text-center text-danger">
          <h4><?= $stats['failed'] ?></h4>
          <small class="text-muted">Failed</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="text-center text-warning">
          <h4><?= $stats['warning'] ?></h4>
          <small class="text-muted">Warning</small>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<script>
$(document).ready(function() {
    let testConnectionPassed = <?= ($webhook_setting['test_passed'] ?? 0) ? 'true' : 'false' ?>;
    let testDataPassed = false;
    let userConfirmed = false;

    // Test Connection
    $('#btnTestConnection').click(function() {
        const btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Testing...');
        $('#connectionStatus').html('');
        $('#connectionDetails').hide();

        $.post('<?= site_url('/inventarisasi/woo-sync/test-connection') ?>', function(res) {
            btn.prop('disabled', false).html('<i class="bi bi-plug"></i> Test Connection');
            
            if (res.success) {
                testConnectionPassed = true;
                $('#connectionStatus').html(`
                    <div class="alert alert-success">
                        <strong>${res.message}</strong>
                    </div>
                `);
                
                $('#connectionDetails').html(`
                    <div class="small text-muted">
                        <strong>Details:</strong><br>
                        Site URL: ${res.data.site_url}<br>
                        WordPress: ${res.data.wp_version}<br>
                        WooCommerce: ${res.data.wc_version}
                    </div>
                `).show();
                
                $('#btnTestData').prop('disabled', false);
            } else {
                $('#connectionStatus').html(`
                    <div class="alert alert-danger">
                        <strong>${res.message}</strong>
                    </div>
                `);
            }
        }).fail(function() {
            btn.prop('disabled', false).html('<i class="bi bi-plug"></i> Test Connection');
            $('#connectionStatus').html(`
                <div class="alert alert-danger">
                    <strong>❌ Error: Gagal melakukan test connection</strong>
                </div>
            `);
        });
    });

    // Test Data
    $('#btnTestData').click(function() {
        const btn = $(this);
        const tanggal = $('#testDate').val();
        
        if (!tanggal) {
            alert('Pilih tanggal terlebih dahulu');
            return;
        }

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Testing...');
        $('#testDataStatus').html('');
        $('#testResultSection').hide();

        $.post('<?= site_url('/inventarisasi/woo-sync/test-fetch') ?>', {tanggal}, function(res) {
            btn.prop('disabled', false).html('<i class="bi bi-search"></i> Test Ambil Data');
            
            if (res.success) {
                testDataPassed = true;
                
                $('#testDataStatus').html(`
                    <div class="alert alert-success">
                        <strong>${res.message}</strong>
                    </div>
                `);
                
                // Render preview
                renderPreview(res.data);
                $('#testResultSection').show();
                
                // Scroll to result
                $('html, body').animate({
                    scrollTop: $("#testResultSection").offset().top - 100
                }, 500);
            } else {
                $('#testDataStatus').html(`
                    <div class="alert alert-danger">
                        <strong>${res.message}</strong>
                    </div>
                `);
            }
        }).fail(function() {
            btn.prop('disabled', false).html('<i class="bi bi-search"></i> Test Ambil Data');
            $('#testDataStatus').html(`
                <div class="alert alert-danger">
                    <strong>❌ Error: Gagal melakukan test</strong>
                </div>
            `);
        });
    });

    // Render Preview
    function renderPreview(data) {
        const orders = data.orders;
        const stats = data.stats;
        
        // Update stats
        $('#totalOrders').text(stats.total_orders);
        $('#totalAmount').text('Rp ' + stats.total_amount.toLocaleString('id-ID'));
        $('#completedCount').text(stats.status_breakdown['completed'] || 0);
        $('#warningsCount').text(stats.warnings.length);
        
        // Show warnings if any
        if (stats.warnings.length > 0) {
            let warningsHtml = '';
            stats.warnings.forEach(function(warning) {
                warningsHtml += '<li>' + warning + '</li>';
            });
            $('#warningsList').html(warningsHtml);
            $('#warningsSection').show();
        } else {
            $('#warningsSection').hide();
        }
        
        // Render table
        let tableHtml = '';
        orders.forEach(function(order) {
            const rowClass = order.has_issues ? 'table-warning' : '';
            const issuesHtml = order.warnings.length > 0 
                ? '<ul class="mb-0 small">' + order.warnings.map(w => '<li>' + w + '</li>').join('') + '</ul>'
                : '<span class="text-success">✓ Tidak ada masalah</span>';
            
            tableHtml += `
                <tr class="${rowClass}">
                    <td>${order.order_id}</td>
                    <td>${new Date(order.tanggal).toLocaleDateString('id-ID')}</td>
                    <td>${order.customer}</td>
                    <td><span class="badge bg-secondary">${order.status}</span></td>
                    <td>${order.items_count}</td>
                    <td>Rp ${order.total.toLocaleString('id-ID')}</td>
                    <td><small>${order.will_be_verified}</small></td>
                    <td>${issuesHtml}</td>
                </tr>
            `;
        });
        $('#previewTableBody').html(tableHtml);
    }

    // Confirm Review Checkbox
    $('#confirmReview').change(function() {
        userConfirmed = $(this).is(':checked');
        checkEnableConditions();
    });

    function checkEnableConditions() {
        const canEnable = testConnectionPassed && testDataPassed && userConfirmed;
        $('#btnMarkTestPassed').prop('disabled', !canEnable);
    }

    // Mark Test Passed
    $('#btnMarkTestPassed').click(function() {
        const btn = $(this);
        btn.prop('disabled', true);
        
        $.post('<?= site_url('/inventarisasi/woo-sync/mark-test-passed') ?>', function(res) {
            if (res.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: res.message,
                    confirmButtonText: 'OK'
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', res.message, 'error');
                btn.prop('disabled', false);
            }
        });
    });

    // Toggle Features
    $('.toggle-feature').change(function() {
        const checkbox = $(this);
        const feature = checkbox.data('feature');
        const isActive = checkbox.is(':checked') ? '1' : '0';
        const labelId = feature === 'woo_webhook' ? '#labelWebhook' : '#labelCron';
        
        $.post('<?= site_url('/inventarisasi/woo-sync/toggle-feature') ?>', {
            feature: feature,
            is_active: isActive
        }, function(res) {
            if (res.success) {
                // Update label
                $(labelId).text(isActive === '1' ? 'AKTIF' : 'NONAKTIF');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', res.message, 'error');
                checkbox.prop('checked', !checkbox.is(':checked'));
            }
        });
    });

    // Auto-Verify Checkbox Toggle
    $('#autoVerifyEnabled').change(function() {
        const isChecked = $(this).is(':checked');
        $('#labelAutoVerify').text(isChecked ? 'AKTIF' : 'NONAKTIF');
    });

    // Update Cron Settings
    $('#formCronSettings').submit(function(e) {
        e.preventDefault();
        
        const autoVerifyTime = $('#autoVerifyTime').val();
        const syncInterval = $('#syncInterval').val();
        const autoVerifyEnabled = $('#autoVerifyEnabled').is(':checked');
        
        $.post('<?= site_url('/inventarisasi/woo-sync/update-cron-settings') ?>', {
            auto_verify_time: autoVerifyTime,
            sync_interval: syncInterval,
            auto_verify_enabled: autoVerifyEnabled
        }, function(res) {
            if (res.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: res.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        });
    });
});
</script>

<?= $this->endSection() ?>
