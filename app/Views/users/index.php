<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="h4 mb-0">Manajemen User</h2>
  <?php if(hasPermission('create_user')): ?>
    <a href="/users/create" class="btn btn-dark"><i class="bi bi-plus-lg"></i> Tambah User</a>
  <?php endif; ?>
</div>

<div class="table-responsive">
<table class="table table-hover align-middle">
  <thead class="table-light">
    <tr>
      <th>#</th><th>Username</th><th>Role</th><th>Cabang</th><th>Plant</th><th>Status</th><th>Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach($users as $u): ?>
    <tr>
      <td><?= esc($u['id']) ?></td>
      <td><?= esc($u['username']) ?></td>
      <td><span class="badge text-bg-secondary"><?= esc($u['role_name']) ?></span></td>
      <td><?= esc($u['branch_name'] ?? '-') ?></td>
      <td><?= esc($u['plant_name'] ?? '-') ?></td>
      <td><?= (int)$u['active']===1 ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-danger">Nonaktif</span>' ?></td>
      <td class="text-nowrap">
        <?php if(hasPermission('edit_user')): ?>
          <a href="/users/edit/<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
        <?php endif; ?>
        <?php if(hasPermission('delete_user')): ?>
          <form action="/users/delete/<?= $u['id'] ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>

<?= $this->endSection() ?>
