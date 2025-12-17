<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
  <h2 class="h4 mb-3">Transfer Antar Cabang</h2>

  <form action="<?= site_url('inventarisasi/transfer/store') ?>" method="post">
    <?= csrf_field() ?>

    <div class="mb-3">
      <label class="form-label">Pilih Barang</label>
      <select name="barang_id" class="form-select" required>
        <option value="">-- Pilih Barang --</option>
        <?php foreach($barang as $b): ?>
          <option value="<?= $b['id'] ?>"><?= esc($b['nama']) ?> (Stok: <?= $b['stok'] ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
     <label class="form-label">Cabang Asal</label>
        <?php if(hasPermission('manage_branches')): ?>
            <select name="branch_asal" class="form-select" required>
                <option value="">-- Pilih Cabang Asal --</option>
                <?php foreach($branches as $br): ?>
                    <option value="<?= $br['id'] ?>" <?= old('branch_asal') == $br['id'] ? 'selected' : '' ?>>
                    <?= esc($br['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php else: ?>
            <input type="hidden" name="branch_asal" value="<?= esc($branch_asal) ?>">
            <input type="text" class="form-control" value="<?= session('user.branch_name') ?>" readonly>
        <?php endif; ?>
    </div>

    <div class="mb-3">
      <label class="form-label">Cabang Tujuan</label>
      <select name="branch_tujuan" class="form-select" required>
        <option value="">-- Pilih Cabang Tujuan --</option>
        <?php foreach($branches as $br): ?>
          <option value="<?= $br['id'] ?>"><?= esc($br['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Jumlah</label>
      <input type="number" name="jumlah" class="form-control" min="1" required>
    </div>

    <button type="submit" class="btn btn-success">Transfer</button>
    <a href="<?= site_url('inventarisasi/transfer') ?>" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?= $this->endSection() ?>
