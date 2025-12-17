<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row g-4">
  <!-- FORM -->
  <div class="col-lg-4">
    <div class="card shadow-sm rounded-4 h-100">
      <div class="card-body">
        <h5 class="card-title mb-3">
          <?= $editing ? 'Edit Ukuran #'.esc($editing['id']) : 'Tambah Ukuran' ?>
        </h5>
        <form method="post" action="<?= $editing ? '/inventarisasi/ukuran/update/'.$editing['id'] : '/inventarisasi/ukuran/store' ?>" class="vstack gap-3">
          <?= csrf_field() ?>

          <div>
            <label class="form-label">Jenis <span class="text-danger">*</span></label>
            <select name="jenis_id" class="form-select" required>
              <option value="">-- pilih jenis --</option>
              <?php foreach($jenis as $j): ?>
                <option value="<?= $j['id'] ?>" 
                  <?= old('jenis_id', $editing['jenis_id'] ?? '') == $j['id'] ? 'selected' : '' ?>>
                  <?= esc($j['nama']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <label class="form-label">Nama Ukuran <span class="text-danger">*</span></label>
            <input name="nama" class="form-control" required
                   value="<?= esc(old('nama', $editing['nama'] ?? '')) ?>">
          </div>

          <div class="d-flex gap-2 mt-1">
            <button class="btn btn-dark"><?= $editing ? 'Perbarui' : 'Simpan' ?></button>
            <?php if ($editing): ?>
              <a class="btn btn-outline-secondary" href="/inventarisasi/ukuran">Batal</a>
            <?php endif; ?>
          </div>
        </form>
        </form>
      </div>
    </div>
  </div>

  <!-- TABLE -->
  <div class="col-lg-8">
    <div class="card shadow-sm rounded-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title mb-0">Daftar Ukuran</h5>
          <div class="d-flex gap-2">
            <form class="d-flex" method="get" action="/inventarisasi/ukuran">
              <input class="form-control me-2" type="search" name="q" placeholder="Cari ukuran…" value="<?= esc($q) ?>">
              <button class="btn btn-outline-dark"><i class="bi bi-search"></i></button>
            </form>
            <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#importModal">
              <i class="bi bi-upload"></i> Import
            </button>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th style="width:70px">ID</th>
                <th>Jenis</th>
                <th>Ukuran</th>
                <th style="width:120px">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $currentPage = $pager->getCurrentPage(); 
              $perPage     = $pager->getPerPage();
              $startNumber = ($currentPage - 1) * $perPage;
              ?>
            <?php foreach ($rows as $i => $r): ?>
              <tr>
                <td><?= $startNumber + $i + 1 ?></td>
                <td><?= esc($r['jenis_nama']) ?></td>
                <td><?= esc($r['nama']) ?></td>
                <td class="text-nowrap">
                  <a href="/inventarisasi/ukuran?edit=<?= $r['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                  <form action="/inventarisasi/ukuran/delete/<?= $r['id'] ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus ukuran ini?')">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div>
          <?= $pager->links('ukuran', 'custom') ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header">
        <h5 class="modal-title">Import Ukuran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="/inventarisasi/ukuran/import" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body">
          <p class="small text-muted">
            Upload file Excel sesuai format.
            <a href="/inventarisasi/ukuran/template" class="fw-bold">Download template</a>
          </p>
          <div class="mb-3">
            <label class="form-label">Pilih File Excel</label>
            <input type="file" name="file_excel" class="form-control" accept=".xlsx,.xls" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-dark">Upload</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php if ($swal = session()->getFlashdata('swal')): ?>
<script>window.addEventListener('DOMContentLoaded',()=>{ Swal.fire(<?= json_encode($swal) ?>); });</script>
<?php endif; ?>

<?= $this->endSection() ?>
