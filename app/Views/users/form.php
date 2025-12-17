<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="card shadow-sm rounded-4">
  <div class="card-body">
    <h5 class="card-title mb-3"><?= esc($title) ?></h5>
    <form method="post" action="<?= $data ? '/users/update/'.$data['id'] : '/users/store' ?>" class="vstack gap-3">
      <?= csrf_field() ?>
      <div>
        <label class="form-label">Username</label>
        <input name="username" class="form-control" value="<?= esc($data['username'] ?? '') ?>" required>
      </div>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Password <?= $data ? '<small class="text-muted">(kosongkan jika tidak ganti)</small>' : '' ?></label>
          <input type="password" name="password" class="form-control" <?= $data ? '' : 'required' ?>>
        </div>
        <div class="col-md-6">
          <label class="form-label">Role</label>
          <select name="role_id" class="form-select" id="roleSelect" required>
            <option value="">-- Pilih --</option>
            <?php foreach($roles as $r): ?>
              <option value="<?= $r['id'] ?>" <?= isset($data['role_id']) && (int)$data['role_id']===(int)$r['id']?'selected':'' ?>><?= esc(strtoupper($r['name'])) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Cabang / Toko (untuk role gudang)</label>
          <select name="branch_id" class="form-select" id="branchSelect">
            <option value="">-- Tidak ditentukan --</option>
            <?php foreach($branches as $b): ?>
              <option value="<?= $b['id'] ?>" <?= isset($data['branch_id']) && (int)$data['branch_id']===(int)$b['id']?'selected':'' ?>><?= esc($b['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Site Produksi (untuk role produksi)</label>
          <select name="plant_id" class="form-select" id="plantSelect">
            <option value="">-- Tidak ditentukan --</option>
            <?php foreach($plants as $p): ?>
              <option value="<?= $p['id'] ?>" <?= isset($data['plant_id']) && (int)$data['plant_id']===(int)$p['id']?'selected':'' ?>><?= esc($p['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="active" id="activeCheck" <?= isset($data['active']) ? ((int)$data['active']===1?'checked':'') : 'checked' ?>>
        <label class="form-check-label" for="activeCheck">Aktif</label>
      </div>

      <div class="text-end">
        <a href="/users" class="btn btn-outline-secondary">Batal</a>
        <button class="btn btn-dark">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
  // Opsional: bantu user – jika role gudang → sarankan pilih cabang; role produksi → sarankan pilih plant.
  document.addEventListener('DOMContentLoaded', () => {
    const roleSelect = document.getElementById('roleSelect');
    const branchSelect = document.getElementById('branchSelect');
    const plantSelect  = document.getElementById('plantSelect');

    function hint(){
      const role = roleSelect.options[roleSelect.selectedIndex]?.text?.toLowerCase() || '';
      if(role.includes('gudang')) {
        branchSelect.classList.add('is-valid');
        plantSelect.classList.remove('is-valid');
      } else if(role.includes('produksi')) {
        plantSelect.classList.add('is-valid');
        branchSelect.classList.remove('is-valid');
      } else {
        branchSelect.classList.remove('is-valid');
        plantSelect.classList.remove('is-valid');
      }
    }
    roleSelect.addEventListener('change', hint);
    hint();
  });
</script>

<?= $this->endSection() ?>
