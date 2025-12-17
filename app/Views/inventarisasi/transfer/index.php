<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Riwayat Transfer Barang</h2>
    <a href="<?= site_url('inventarisasi/transfer/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-lg"></i> Buat Transfer
    </a>
  </div>

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>#</th>
        <th>Barang</th>
        <th>Dari Cabang</th>
        <th>Ke Cabang</th>
        <th>Jumlah</th>
        <th>User</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
    <?php if(!empty($transfers)): ?>
        <?php foreach($transfers as $i => $t): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= esc($t['barang_nama']) ?></td>
            <td><?= esc($t['cabang_asal']) ?></td>
            <td><?= esc($t['cabang_tujuan']) ?></td>
            <td><?= esc($t['jumlah_barang']) ?></td>
            <td><?= esc($t['username']) ?></td>
            <td><?= esc($t['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
        <td colspan="7" class="text-center">Belum ada data transfer</td>
        </tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
