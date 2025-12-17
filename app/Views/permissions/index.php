<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="h4 mb-0"><i class="bi bi-key me-2"></i>Manajemen Permission</h2>
  <a href="/permissions/create" class="btn btn-dark"><i class="bi bi-plus-lg"></i> Tambah Permission</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <?php if (empty($permissions)): ?>
      <div class="text-center py-5">
        <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
        <p class="text-muted">Belum ada permission yang tersedia</p>
        <a href="/permissions/create" class="btn btn-primary">
          <i class="bi bi-plus-lg"></i> Buat Permission Pertama
        </a>
      </div>
    <?php else: ?>
      <?php foreach ($permissions as $category => $perms): ?>
        <div class="mb-4">
          <h5 class="border-bottom pb-2 mb-3">
            <i class="bi bi-folder me-2"></i><?= esc($category) ?>
          </h5>
          <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0" style="font-size: 0.85rem;">
              <thead class="table-dark">
                <tr>
                  <th style="width: 60px;">#</th>
                  <th>Nama</th>
                  <th>Display Name</th>
                  <th>Deskripsi</th>
                  <th style="width: 120px;" class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($perms as $perm): ?>
                  <tr>
                    <td class="text-center"><?= esc($perm['id']) ?></td>
                    <td><code><?= esc($perm['name']) ?></code></td>
                    <td><?= esc($perm['display_name']) ?></td>
                    <td><?= esc($perm['description'] ?? '-') ?></td>
                    <td class="text-center text-nowrap">
                      <a href="/permissions/edit/<?= $perm['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                        <i class="bi bi-pencil"></i>
                      </a>
                      <form action="/permissions/delete/<?= $perm['id'] ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus permission ini?')">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-danger" title="Hapus">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <div class="card-footer text-muted">
    Total: <strong><?= array_sum(array_map('count', $permissions)) ?></strong> permission
  </div>
</div>

<?= $this->endSection() ?>
