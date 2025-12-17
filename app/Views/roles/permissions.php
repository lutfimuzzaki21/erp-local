<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="mb-3">
  <a href="/roles" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left"></i> Kembali ke Manajemen Role
  </a>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-success text-white">
    <h5 class="mb-0">
      <i class="bi bi-key me-2"></i>
      Kelola Permission untuk Role: <strong><?= esc($role['name']) ?></strong>
    </h5>
  </div>
  <div class="card-body">
    <form method="post" action="/roles/permissions/<?= $role['id'] ?>">
      <?= csrf_field() ?>
      
      <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Info:</strong> Centang permission yang ingin diberikan kepada role <strong><?= esc($role['name']) ?></strong>
      </div>

      <?php if (empty($allPermissions)): ?>
        <div class="alert alert-warning">
          <i class="bi bi-exclamation-triangle me-2"></i>
          Belum ada permission yang tersedia. Silakan buat permission terlebih dahulu di menu <a href="/permissions">Manajemen Permission</a>.
        </div>
      <?php else: ?>
        <div class="mb-3">
          <button type="button" class="btn btn-sm btn-outline-primary" id="selectAll">
            <i class="bi bi-check-all"></i> Pilih Semua
          </button>
          <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAll">
            <i class="bi bi-x-lg"></i> Hapus Semua
          </button>
        </div>

        <?php foreach ($allPermissions as $category => $permissions): ?>
          <div class="card mb-3 shadow-sm">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px 8px 0 0;">
              <h6 class="mb-0 fw-bold text-white">
                <i class="bi bi-folder-fill me-2"></i><?= esc($category) ?>
                <span class="badge bg-light text-dark ms-2"><?= count($permissions) ?> permissions</span>
              </h6>
            </div>
            <div class="card-body" style="background-color: #f8f9fa;">
              <div class="row g-3">
                <?php foreach ($permissions as $perm): ?>
                  <div class="col-md-6 col-lg-4">
                    <div class="permission-item p-3 h-100" style="background: white; border: 2px solid #e9ecef; border-radius: 8px; transition: all 0.2s;">
                      <div class="form-check">
                        <input 
                          class="form-check-input permission-checkbox" 
                          type="checkbox" 
                          name="permissions[]" 
                          value="<?= $perm['id'] ?>"
                          id="perm_<?= $perm['id'] ?>"
                          <?= in_array($perm['id'], $rolePermissionIds) ? 'checked' : '' ?>
                          style="cursor: pointer; width: 20px; height: 20px; margin-top: 2px;">
                        <label class="form-check-label w-100" for="perm_<?= $perm['id'] ?>" style="cursor: pointer; margin-left: 8px;">
                          <strong class="d-block text-dark" style="font-size: 14px;"><?= esc($perm['display_name']) ?></strong>
                          <?php if (!empty($perm['description'])): ?>
                            <small class="text-muted d-block mt-1" style="font-size: 12px; line-height: 1.4;">
                              <?= esc($perm['description']) ?>
                            </small>
                          <?php endif; ?>
                        </label>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

      <div class="text-end border-top pt-3">
        <a href="/roles" class="btn btn-outline-secondary">
          <i class="bi bi-x-lg"></i> Batal
        </a>
        <button type="submit" class="btn btn-success">
          <i class="bi bi-check-lg"></i> Simpan Permission
        </button>
      </div>
    </form>
  </div>
</div>

<style>
.permission-item {
    transition: all 0.2s ease-in-out;
}

.permission-item:hover {
    border-color: #667eea !important;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
    transform: translateY(-2px);
}

.permission-item:has(input:checked) {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%) !important;
    border-color: #667eea !important;
    border-width: 2px !important;
}

.permission-item:has(input:checked)::before {
    content: "✓";
    position: absolute;
    top: 8px;
    right: 8px;
    width: 24px;
    height: 24px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.card-header {
    border-bottom: 3px solid rgba(255,255,255,0.2);
}

.permission-item {
    position: relative;
}

/* Zebra striping for better readability */
.row.g-3 > .col-md-6:nth-child(odd) .permission-item {
    background: #ffffff;
}

.row.g-3 > .col-md-6:nth-child(even) .permission-item {
    background: #fafbfc;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .permission-item {
        margin-bottom: 10px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllBtn = document.getElementById('selectAll');
    const deselectAllBtn = document.getElementById('deselectAll');
    const checkboxes = document.querySelectorAll('.permission-checkbox');

    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', function() {
            checkboxes.forEach(cb => {
                cb.checked = true;
                // Trigger change event for visual update
                cb.dispatchEvent(new Event('change'));
            });
        });
    }

    if (deselectAllBtn) {
        deselectAllBtn.addEventListener('click', function() {
            checkboxes.forEach(cb => {
                cb.checked = false;
                // Trigger change event for visual update
                cb.dispatchEvent(new Event('change'));
            });
        });
    }

    // Add visual feedback when checkbox changes
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const permItem = this.closest('.permission-item');
            if (this.checked) {
                permItem.style.borderColor = '#667eea';
            } else {
                permItem.style.borderColor = '#e9ecef';
            }
        });
    });
});
</script>

<?= $this->endSection() ?>
