<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row g-4">
  <!-- FORM -->
  <div class="col-lg-4">
    <div class="card shadow-sm rounded-4 h-100">
      <div class="card-body">
        <h5 class="card-title mb-3">
          <?= $editing ? 'Edit Kategori #'.esc($editing['id']) : 'Tambah Kategori' ?>
        </h5>
        <form method="post" action="<?= $editing ? '/inventarisasi/kategori/update/'.$editing['id'] : '/inventarisasi/kategori/store' ?>" class="vstack gap-3">
          <?= csrf_field() ?>

          <div>
            <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
            <input name="nama" class="form-control" required
                   value="<?= esc(old('nama', $editing['nama'] ?? '')) ?>">
          </div>

          <div>
            <label class="form-label">WooCommerce ID</label>
            <input name="woocommerce_id" type="number" class="form-control"
                   value="<?= esc(old('woocommerce_id', $editing['woocommerce_id'] ?? '')) ?>"
                   placeholder="Masukkan ID kategori dari WooCommerce">
          </div>

          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Kode FDC</label>
              <input name="kode_fdc" class="form-control" value="<?= esc(old('kode_fdc', $editing['kode_fdc'] ?? '')) ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Kode Bigseller</label>
              <input name="kode_bigseller" class="form-control" value="<?= esc(old('kode_bigseller', $editing['kode_bigseller'] ?? '')) ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Kode Tiktok</label>
              <input name="kode_tiktok" class="form-control" value="<?= esc(old('kode_tiktok', $editing['kode_tiktok'] ?? '')) ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Kode Shopee</label>
              <input name="kode_shopee" class="form-control" value="<?= esc(old('kode_shopee', $editing['kode_shopee'] ?? '')) ?>">
            </div>
          </div>

          <div class="d-flex gap-2 mt-1">
            <button class="btn btn-dark"><?= $editing ? 'Perbarui' : 'Simpan' ?></button>
            <?php if ($editing): ?>
              <a class="btn btn-outline-secondary" href="/inventarisasi/kategori">Batal</a>
            <?php endif; ?>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- TABLE -->
  <div class="col-lg-8">
    <div class="card shadow-sm rounded-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title mb-0">Daftar Kategori</h5>
          <div class="d-flex gap-2">
            <form class="d-flex" method="get" action="/inventarisasi/kategori">
              <input class="form-control me-2" type="search" name="q" placeholder="Cari nama/WooCommerce ID/kode…" value="<?= esc($q) ?>">
              <button class="btn btn-outline-dark"><i class="bi bi-search"></i></button>
            </form>
            <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#wooCommerceModal">
              <i class="bi bi-eye"></i> Lihat WooCommerce
            </button>
            <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#importModal">
              <i class="bi bi-upload"></i> Import
            </button>
          </div>
        </div>

        <div class="table-responsive">
          <style>
            .table-kategori-compact th, .table-kategori-compact td {
              padding: 0.4rem 0.6rem !important;
              vertical-align: middle;
            }
            .table-kategori-compact .badge {
              font-size: 0.75rem;
            }
            .table-kategori-compact code {
              background-color: #f8f9fa;
              color: #495057;
              padding: 0.1rem 0.3rem;
              border-radius: 0.2rem;
              font-size: 0.75rem;
            }
          </style>
          <table class="table table-hover align-middle table-sm table-kategori-compact">
            <thead class="table-light">
              <tr>
                <th style="width:60px;font-size:0.8rem;font-weight:600;text-align:center;">ID</th>
                <th style="min-width:150px;font-size:0.8rem;font-weight:600;">Nama</th>
                <th style="width:120px;font-size:0.8rem;font-weight:600;text-align:center;">WC ID</th>
                <th style="width:100px;font-size:0.8rem;font-weight:600;text-align:center;">FDC</th>
                <th style="width:110px;font-size:0.8rem;font-weight:600;text-align:center;">Bigseller</th>
                <th style="width:100px;font-size:0.8rem;font-weight:600;text-align:center;">TikTok</th>
                <th style="width:100px;font-size:0.8rem;font-weight:600;text-align:center;">Shopee</th>
                <th style="width:100px;font-size:0.8rem;font-weight:600;text-align:center;">Aksi</th>
              </tr>
            </thead>
            <tbody style="font-size:0.8rem;">
              <?php
              $currentPage = $pager->getCurrentPage();
              $perPage     = $pager->getPerPage();
              $startNumber = ($currentPage - 1) * $perPage;
              ?>
            <?php foreach ($rows as $i => $r): ?>
              <tr>
                <td class="text-center"><?= $startNumber + $i + 1 ?></td>
                <td>
                  <div style="max-width:150px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="<?= esc($r['nama']) ?>">
                    <?= esc($r['nama']) ?>
                  </div>
                </td>
                <td class="text-center">
                  <?php if (!empty($r['woocommerce_id'])): ?>
                    <span class="badge bg-info text-dark"><?= esc($r['woocommerce_id']) ?></span>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <?php if (!empty($r['kode_fdc'])): ?>
                    <code style="font-size:0.75rem;"><?= esc($r['kode_fdc']) ?></code>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <?php if (!empty($r['kode_bigseller'])): ?>
                    <code style="font-size:0.75rem;"><?= esc($r['kode_bigseller']) ?></code>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <?php if (!empty($r['kode_tiktok'])): ?>
                    <code style="font-size:0.75rem;"><?= esc($r['kode_tiktok']) ?></code>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <?php if (!empty($r['kode_shopee'])): ?>
                    <code style="font-size:0.75rem;"><?= esc($r['kode_shopee']) ?></code>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td class="text-nowrap">
                  <a href="/inventarisasi/kategori?edit=<?= $r['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit" style="padding: 0.2rem 0.4rem; font-size: 0.75rem;">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form action="/inventarisasi/kategori/delete/<?= $r['id'] ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger" title="Hapus" style="padding: 0.2rem 0.4rem; font-size: 0.75rem;">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div>
          <?= $pager->links('kategori', 'custom') ?>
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
        <h5 class="modal-title">Import Kategori</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="/inventarisasi/kategori/import" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body">
          <p class="small text-muted">
            Silakan upload file Excel sesuai format. Template sudah menyertakan kolom WooCommerce ID.
            <a href="/inventarisasi/kategori/template" class="fw-bold">Download template</a>
          </p>
          <div class="alert alert-info alert-sm">
            <small><strong>Format kolom:</strong> Nama | WooCommerce ID | Kode FDC | Kode Bigseller | Kode Tiktok | Kode Shopee</small>
          </div>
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

<!-- Modal WooCommerce Categories -->
<div class="modal fade" id="wooCommerceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content rounded-4">
      <div class="modal-header">
        <h5 class="modal-title">Kategori WooCommerce</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="wooCommerceContent">
          <div class="text-center">
            <div class="spinner-border" role="status"></div>
            <br>Memuat data dari WooCommerce...
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if ($swal = session()->getFlashdata('swal')): ?>
<script>window.addEventListener('DOMContentLoaded',()=>{ Swal.fire(<?= json_encode($swal) ?>); });</script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Handle WooCommerce modal
  const wooCommerceModal = document.getElementById('wooCommerceModal');
  if (wooCommerceModal) {
    wooCommerceModal.addEventListener('show.bs.modal', function() {
      loadWooCommerceCategories();
    });
  }
});

async function loadWooCommerceCategories() {
  const content = document.getElementById('wooCommerceContent');

  try {
    const response = await fetch('<?= site_url('inventarisasi/kategori/get-woocommerce-categories') ?>');
    const result = await response.json();

    if (result.success) {
      let html = '<div class="table-responsive"><table class="table table-hover"><thead class="table-light"><tr><th>ID</th><th>Nama Kategori</th><th>Slug</th><th>Deskripsi</th><th>Jumlah Produk</th></tr></thead><tbody>';

      result.categories.forEach(cat => {
        html += `<tr>
          <td>${cat.id}</td>
          <td>${cat.name}</td>
          <td>${cat.slug}</td>
          <td>${cat.description || '-'}</td>
          <td>${cat.count || 0}</td>
        </tr>`;
      });

      html += '</tbody></table></div>';
      content.innerHTML = html;
    } else {
      content.innerHTML = `<div class="alert alert-danger">Gagal memuat data: ${result.message}</div>`;
    }
  } catch (error) {
    content.innerHTML = `<div class="alert alert-danger">Error: ${error.message}</div>`;
  }
}
</script>

<?= $this->endSection() ?>
