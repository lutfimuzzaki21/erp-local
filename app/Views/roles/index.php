<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="h4 mb-0"><i class="bi bi-shield-lock me-2"></i>Manajemen Role</h2>
  <a href="/roles/create" class="btn btn-dark"><i class="bi bi-plus-lg"></i> Tambah Role</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle mb-0" style="font-size: 0.85rem;">
        <thead class="table-dark">
          <tr>
            <th style="width: 60px;">#</th>
            <th>Nama Role</th>
            <th>Deskripsi</th>
            <th style="width: 150px;" class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php if(empty($roles)): ?>
          <tr>
            <td colspan="4" class="text-center text-muted py-4">
              <i class="bi bi-inbox fs-1 d-block mb-2"></i>
              Belum ada data role
            </td>
          </tr>
        <?php else: ?>
          <?php foreach($roles as $role): ?>
            <tr>
              <td class="text-center"><?= esc($role['id']) ?></td>
              <td>
                <span class="badge bg-secondary"><?= esc($role['name']) ?></span>
              </td>
              <td><?= esc($role['description'] ?? '-') ?></td>
              <td class="text-center text-nowrap">
                <a href="/roles/permissions/<?= $role['id'] ?>" class="btn btn-sm btn-outline-success" title="Kelola Permission">
                  <i class="bi bi-key"></i>
                </a>
                <a href="/roles/edit/<?= $role['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
                <form action="/roles/delete/<?= $role['id'] ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus role ini?')">
                  <?= csrf_field() ?>
                  <button class="btn btn-sm btn-outline-danger" title="Hapus">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer text-muted">
    Total: <strong><?= count($roles) ?></strong> role
  </div>
</div>

<?= $this->endSection() ?>
