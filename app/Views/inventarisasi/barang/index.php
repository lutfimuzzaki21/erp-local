<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Data Barang</h4>
  <div class="d-flex gap-2">
    <button type="button" class="btn btn-warning" id="syncParentIdBtn">
      <i class="bi bi-arrow-repeat"></i> Sync Parent ID
    </button>
    <a href="<?= site_url('inventarisasi/pembelian/cetakBarcode') ?>" class="btn btn-secondary">
      <i class="bi bi-upc-scan"></i> Cetak Barcode
    </a>
    <a href="<?= site_url('inventarisasi/barang/export?' . http_build_query($_GET)) ?>" class="btn btn-info" id="exportBtn">
      <i class="bi bi-download"></i> Export Excel
    </a>
    <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
      <i class="bi bi-upload"></i> Import Barang
    </a>
    <a href="<?= site_url('inventarisasi/barang/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Barang
    </a>
  </div>
</div>

<!-- Filter -->
<div class="card mb-3 shadow-sm">
  <div class="card-body">
    <form method="get" class="row g-3 align-items-end">
      <!-- Kategori -->
      <div class="col-md-2">
        <label class="form-label small text-muted">Kategori</label>
        <select name="kategori" class="form-select">
          <option value="">Semua</option>
          <?php foreach($kategori as $k): ?>
            <option value="<?= $k['id'] ?>" <?= ($filter['kategori']??'')==$k['id']?'selected':'' ?>>
              <?= esc($k['nama']) ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>
      <!-- Jenis -->
      <div class="col-md-2">
        <label class="form-label small text-muted">Jenis</label>
        <select name="jenis" class="form-select">
          <option value="">Semua</option>
          <?php foreach($jenis as $j): ?>
            <option value="<?= $j['id'] ?>" <?= ($filter['jenis']??'')==$j['id']?'selected':'' ?>>
              <?= esc($j['nama']) ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>
      <!-- Warna -->
      <div class="col-md-2">
        <label class="form-label small text-muted">Warna</label>
        <select name="warna" class="form-select">
          <option value="">Semua</option>
          <?php foreach($warna as $w): ?>
            <option value="<?= $w['id'] ?>" <?= ($filter['warna']??'')==$w['id']?'selected':'' ?>>
              <?= esc($w['nama']) ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>
      <!-- Ukuran -->
      <div class="col-md-2">
        <label class="form-label small text-muted">Ukuran</label>
        <select name="ukuran" class="form-select">
          <option value="">Semua</option>
          <?php foreach($ukuran as $u): ?>
            <option value="<?= $u['id'] ?>" <?= ($filter['ukuran']??'')==$u['id']?'selected':'' ?>>
              <?= esc($u['nama']) ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>
      <!-- Stok -->
      <div class="col-md-2">
        <label class="form-label small text-muted">Stok</label>
        <select name="stok" class="form-select">
          <option value="">Semua</option>
          <option value=">0" <?= ($filter['stok']??'')=='>0'?'selected':'' ?>>Stok > 0</option>
          <option value="=0" <?= ($filter['stok']??'')=='=0'?'selected':'' ?>>Stok = 0</option>
        </select>
      </div>
      <!-- Status -->
      <div class="col-md-2">
        <label class="form-label small text-muted">Status</label>
        <select name="status" class="form-select">
          <option value="aktif"  <?= ($filter['status']??'aktif')=='aktif'?'selected':'' ?>>Aktif</option>
          <option value="hidden" <?= ($filter['status']??'')=='hidden'?'selected':'' ?>>Hidden</option>
          <option value="all"    <?= ($filter['status']??'')=='all'?'selected':'' ?>>Semua</option>
        </select>
      </div>
      <!-- Dibuat Pada -->
      <div class="col-md-2">
        <label class="form-label small text-muted">Dibuat Pada</label>
        <select name="sort_created" class="form-select">
          <option value="">Semua</option>
          <option value="terbaru" <?= ($filter['sort_created']??'')=='terbaru'?'selected':'' ?>>Tanggal Terbaru</option>
          <option value="terlama" <?= ($filter['sort_created']??'')=='terlama'?'selected':'' ?>>Tanggal Terlama</option>
        </select>
      </div>
      <!-- Keyword -->
      <div class="col-md-3">
        <label class="form-label small text-muted">Cari</label>
        <input type="text" name="keyword" value="<?= esc($filter['keyword']??'') ?>" class="form-control" placeholder="SKU / MSKU / Nama">
      </div>
      <!-- Per Page -->
      <div class="col-md-2">
        <label class="form-label small text-muted">Tampilkan</label>
        <select name="per_page" class="form-select">
          <?php foreach($perPageOptions as $option): ?>
            <option value="<?= $option ?>" <?= ($per_page ?? 20) == $option ? 'selected' : '' ?>>
              <?= $option ?> per halaman
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <!-- Buttons -->
      <div class="col-md-2">
        <div class="d-flex gap-2">
          <button class="btn btn-outline-primary" title="Terapkan Filter">
            <i class="bi bi-filter"></i>
          </button>
          <a href="<?= site_url('inventarisasi/barang') ?>" class="btn btn-outline-secondary" title="Reset Filter">
            <i class="bi bi-arrow-counterclockwise"></i>
          </a>
        </div>
      </div>
      <!-- Fitur Stok > 0 + Master Variasi -->
      <div class="col-md-3">
        <label class="form-label small text-muted">Fitur</label>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="stok_variasi_master" value="1"
                 id="stok_variasi_master" onchange="
                    if(this.checked) {
                       this.value = 'master_variasi';
                    } else {
                       this.value = '1';
                    }
                    this.form.submit();
                 "
                 <?= isset($filter['stok_variasi_master']) && $filter['stok_variasi_master'] ? 'checked' : '' ?>>
          <label class="form-check-label small text-muted" for="stok_variasi_master">
            Stok > 0 + Master
          </label>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="table-responsive">
  <table class="table table-bordered table-hover align-middle" style="font-size: 0.8rem;">
    <thead class="table-dark">
      <tr class="text-center">
        <th>No.</th>
        <th>Jenis</th>
        <th>MSKU</th>
        <th>SKU</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Jenis</th>
        <th>Warna</th>
        <th>Ukuran</th>
        <?php if (canViewHargaBeli()): ?>
        <th>Harga Beli</th>
        <?php endif; ?>
        <th>Harga Jual</th>
        <th>Stok</th>
        <th>Status</th>
        <th>Dibuat Pada</th>
        <th>Aksi</th>
        <th>Riwayat</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $pageParam = null;
        if (isset($pagerGroup) && $pagerGroup) {
            $pageParam = 'page_' . $pagerGroup;
        } else {
            foreach ($_GET as $k => $v) {
                if (strpos($k, 'page') === 0) { $pageParam = $k; break; }
            }
            if (!$pageParam) {
                // fallback ke 'page' atau 'page_barang' kalau controller pakai group 'barang'
                $pageParam = 'page';
            }
        }

        $currentPage = (int) ($_GET[$pageParam] ?? 1);

        // Gunakan perPage dari controller yang sudah kita set
        $perPage = $per_page ?? 20;

        // start number
        $startNumber = ($currentPage - 1) * $perPage;
        ?>
      <?php foreach($barang as $i=>$b): ?>
      <tr>
        <td><?= $startNumber + $i + 1 ?></td>
        <td><?= ucfirst($b['jenis_barang']) ?></td>
        <td><?= esc($b['msku']) ?></td>
        <td><?= esc($b['sku']) ?></td>
        <td><?= esc($b['nama']) ?></td>
        <td><?= esc($b['kategori_nama']??'-') ?></td>
        <td><?= esc($b['jenis_nama']??'-') ?></td>
        <td><?= esc($b['warna_nama']??'-') ?></td>
        <td><?= esc($b['ukuran_nama']??'-') ?></td>
        <?php if (canViewHargaBeli()): ?>
        <td><?= number_format($b['harga_beli']??0,0,',','.') ?></td>
        <?php endif; ?>
        <td><?= number_format($b['harga_jual']??0,0,',','.') ?></td>
        <td><?= $b['stok'] ?></td>
        <td>
          <?= $b['hidden']==1 ? '<span class="badge bg-secondary">Hidden</span>' : '<span class="badge bg-success">Aktif</span>' ?>
        </td>
        <td class="text-nowrap"><?= date('d/m/Y', strtotime($b['created_at'] ?? 'now')) ?></td>
        <td class="text-nowrap">
          <div class="d-flex gap-1 flex-nowrap">
            <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detail<?= $b['id'] ?>">
              <i class="bi bi-eye"></i>
            </button>
            <a href="<?= site_url('inventarisasi/barang/edit/'.$b['id']) ?>"
              class="btn btn-sm btn-warning"
              title="Edit ID: <?= $b['id'] ?> - Jenis: <?= $b['jenis_barang'] ?> - Nama: <?= esc($b['nama']) ?>"
              onclick="console.log('Klik edit untuk ID: <?= $b['id'] ?>, Nama: <?= esc($b['nama']) ?>')">
              <i class="bi bi-pencil"></i>
            </a>

            <?php if (in_array($b['jenis_barang'], ['master', 'single'])): ?>
              <?php
              $kategori_options = [];
              foreach($kategori as $k) {
                $kategori_options[] = '<option value="' . $k['id'] . '">' . esc($k['nama']) . '</option>';
              }
              ?>
              <button type="button" class="btn btn-sm btn-success quick-edit-category" data-bs-toggle="modal" data-bs-target="#quickEditModal<?= $b['id'] ?>">
                <i class="bi bi-tags"></i>
              </button>
            <?php endif; ?>

            <?php if($b['hidden'] == 0): ?>
              <a href="<?= site_url('inventarisasi/barang/hide/'.$b['id']) ?>" onclick="return confirm('Sembunyikan barang ini?')" class="btn btn-sm btn-secondary">
                <i class="bi bi-eye-slash"></i>
              </a>
            <?php else: ?>
              <a href="<?= site_url('inventarisasi/barang/unhide/'.$b['id']) ?>" onclick="return confirm('Tampilkan kembali barang ini?')" class="btn btn-sm btn-success">
                <i class="bi bi-eye"></i>
              </a>
            <?php endif; ?>

            <a href="<?= site_url('inventarisasi/barang/delete/'.$b['id']) ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-sm btn-danger">
              <i class="bi bi-trash"></i>
            </a>
          </div>
        </td>
        <td>
          <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#log<?= $b['id'] ?>">
            Log
          </button>
        </td>

      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>

<!-- ✅ Pagination -->
<div class="mt-3">
  <?= $pager->links('barang', 'custom') ?>
</div>

<!-- Modal Import Barang -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?= site_url('inventarisasi/barang/import') ?>" method="post" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="importModalLabel">Import Data Barang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="file_import" class="form-label">Upload file Excel sesuai format.</label>
          <a href="/inventarisasi/barang/template" class="fw-bold">Download template</a>
          <input type="file" name="file_import" id="file_import" class="form-control" accept=".xlsx" required>
        </div>
        <small class="text-muted">
          Format kolom (header):  
          jenis_barang | msku | sku | nama | kategori_id | jenis_id | supplier_id | warna_id | ukuran_id | harga_beli | harga_jual | stok | deskripsi
        </small>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Import</button>
      </div>
    </form>
  </div>
</div>


<!-- Modal Detail Barang -->
<?php foreach($barang as $b): ?>
<?php
// Get photo links for this item
$barangModel = new \App\Models\BarangModel();
$photoLinks = $barangModel->getPhotoLinks($b['id']);
?>
<div class="modal fade" id="detail<?= $b['id'] ?>" tabindex="-1" aria-labelledby="detailLabel<?= $b['id'] ?>" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailLabel<?= $b['id'] ?>">Detail Barang: <?= esc($b['nama']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <!-- Photo Gallery -->
        <?php if (!empty($photoLinks)): ?>
      <div class="mb-4">
        <h6 class="text-primary">
          <i class="bi bi-images"></i> Foto Konten
          <span class="badge bg-primary ms-2"><?= count($photoLinks) ?> foto</span>
        </h6>
        <div class="row g-2">
          <?php foreach($photoLinks as $index => $link): ?>
            <?php
            // Try to get Google Drive thumbnail URL
            $match = [];
            $thumbnailUrl = $link;
            if (preg_match('/\/file\/d\/([a-zA-Z0-9-_]+)/', $link, $match)) {
              $thumbnailUrl = 'https://drive.google.com/thumbnail?id=' . $match[1];
            }
            ?>
        <div class="col-md-3 col-sm-6">
          <div class="position-relative">
            <div style="position: relative; width: 100%; height: 120px; overflow: hidden;">
              <!-- Placeholder shown by default -->
              <div class="d-flex align-items-center justify-content-center bg-light border"
                   style="width: 100%; height: 100%; cursor: pointer; position: absolute; top: 0; left: 0;"
                   onclick="previewPhotoDetail<?= $b['id'] ?>(<?= $index ?>)">
                <div class="text-center">
                  <i class="bi bi-image" style="font-size: 1rem; color: #6c757d;"></i>
                  <br><small class="text-muted" style="font-size: 0.6rem;">Foto <?= $index + 1 ?></small>
                  <br><small class="text-muted mt-1" style="font-size: 0.6rem;">
                    <i class="bi bi-hourglass-split" style="font-size: 0.6rem;"></i> Memuat...
                  </small>
                </div>
              </div>

              <!-- Image (initially hidden, shown if loads successfully) -->
              <img style="width: 100%; height: 100%; object-fit: cover; cursor: pointer; display: none; position: absolute; top: 0; left: 0;"
                   src="<?= esc($thumbnailUrl) ?>"
                   alt="Foto <?= $index + 1 ?>"
                   onclick="previewPhotoDetail<?= $b['id'] ?>(<?= $index ?>)"
                   onload="this.style.display='block'; this.previousElementSibling.style.display='none';"
                   onerror="this.style.display='none'; this.previousElementSibling.querySelector('.text-muted:last-child').innerHTML='<i class=\"bi bi-exclamation-triangle\" style=\"font-size: 0.6rem;\"></i> Gagal memuat';">
            </div>
          </div>
        </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

        <!-- Single Photo (backward compatibility) -->
        <?php if (!empty($b['foto'])): ?>
        <div class="mb-4">
          <h6 class="text-primary">Foto Utama</h6>
          <div class="text-center">
            <img src="<?= esc($b['foto']) ?>" alt="Foto Utama" class="img-fluid rounded" style="max-height: 200px;">
          </div>
        </div>
        <?php endif; ?>

        <table class="table table-bordered table-hover align-middle small">
          <tr><th>No.</th><td><?= $b['id'] ?></td></tr>
          <tr><th>Jenis</th><td><?= ucfirst($b['jenis_barang']) ?></td></tr>
          <tr><th>MSKU</th><td><?= esc($b['msku']) ?></td></tr>
          <tr><th>SKU</th><td><?= esc($b['sku']) ?></td></tr>
          <tr><th>Nama</th><td><?= esc($b['nama']) ?></td></tr>
          <tr><th>Kategori</th><td><?= esc($b['kategori_nama']??'-') ?></td></tr>
          <tr><th>Supplier</th><td><?= esc($b['supplier_nama']??'-') ?></td></tr>
          <tr><th>Jenis</th><td><?= esc($b['jenis_nama']??'-') ?></td></tr>
          <tr><th>Warna</th><td><?= esc($b['warna_nama']??'-') ?></td></tr>
          <tr><th>Ukuran</th><td><?= esc($b['ukuran_nama']??'-') ?></td></tr>
          <?php if (canViewHargaBeli()): ?>
          <tr><th>Harga Beli</th><td>Rp <?= number_format($b['harga_beli']??0,0,',','.') ?></td></tr>
          <?php endif; ?>
          <tr><th>Harga Jual</th><td>Rp <?= number_format($b['harga_jual']??0,0,',','.') ?></td></tr>
          <tr><th>Stok</th><td><?= $b['stok'] ?> unit</td></tr>
          <tr><th>Status</th><td><?= $b['hidden']==1 ? '<span class="badge bg-secondary">Hidden</span>' : '<span class="badge bg-success">Aktif</span>' ?></td></tr>
          <tr><th>Deskripsi</th><td><?= esc($b['deskripsi']??'-') ?></td></tr>
          <tr><th>Berat</th><td><?= esc($b['berat']??'-') ?> gram</td></tr>
          <tr><th>Panjang</th><td><?= esc($b['panjang']??'-') ?> cm</td></tr>
          <tr><th>Lebar</th><td><?= esc($b['lebar']??'-') ?> cm</td></tr>
          <tr><th>Tinggi</th><td><?= esc($b['tinggi']??'-') ?> cm</td></tr>
          <tr><th>Tags</th><td><?= esc($b['tags']??'-') ?></td></tr>
        </table>
      </div>
      <div class="modal-footer">
        <a href="<?= site_url('/inventarisasi/kreator/manage/' . $b['id']) ?>" class="btn btn-outline-primary">
          <i class="bi bi-images"></i> Kelola Foto
        </a>
        <a href="<?= site_url('inventarisasi/barang/edit/'.$b['id']) ?>" class="btn btn-primary">
          <i class="bi bi-pencil"></i> Edit
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Photo Preview Modal for Detail -->
<div class="modal fade" id="photoPreviewDetail<?= $b['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Preview Foto: <?= esc($b['nama']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <!-- Image preview container -->
        <div class="preview-container mb-3 d-flex align-items-center justify-content-center bg-light border rounded"
             style="width: 100%; height: 400px; position: relative;">
          <!-- Fallback placeholder (shown by default) -->
          <div id="modalPreviewPlaceholderDetail<?= $b['id'] ?>"
               class="d-flex align-items-center justify-content-center"
               style="width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
            <div class="text-center">
              <i class="bi bi-image" style="font-size: 3rem; color: #6c757d;"></i>
              <br><span id="photoCounterDetail<?= $b['id'] ?>" class="text-muted mt-2">Memuat gambar...</span>
              <br><small class="text-muted mt-2">
                <a id="previewLinkDetail<?= $b['id'] ?>" href="" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                  <i class="bi bi-external-link"></i> Lihat di Google Drive
                </a>
              </small>
            </div>
          </div>

          <!-- Actual image (loaded dynamically, positioned over placeholder) -->
          <img id="modalPreviewImgDetail<?= $b['id'] ?>"
               style="max-width: 100%; max-height: 100%; object-fit: contain; display: none; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);"
               alt="Preview">
        </div>

        <div class="d-flex justify-content-between align-items-center">
          <button type="button" class="btn btn-outline-secondary" id="prevPhotoDetail<?= $b['id'] ?>">
            <i class="bi bi-chevron-left"></i> Sebelumnya
          </button>
          <span id="photoCounterNavDetail<?= $b['id'] ?>" class="fw-bold"></span>
          <button type="button" class="btn btn-outline-secondary" id="nextPhotoDetail<?= $b['id'] ?>">
            Selanjutnya <i class="bi bi-chevron-right"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
let currentPhotoLinksDetail<?= $b['id'] ?> = <?= json_encode($photoLinks) ?>;
let currentPhotoIndexDetail<?= $b['id'] ?> = 0;

function convertGoogleDriveLink(url) {
  if (!url) return url;
  const match = url.match(/\/file\/d\/([a-zA-Z0-9-_]+)/);
  if (match) {
    return `https://drive.google.com/uc?id=${match[1]}`;
  }
  return url;
}

function handleImageError(img, originalLink = '') {
  img.style.display = 'none';
  const placeholder = document.createElement('div');
  placeholder.className = 'd-flex align-items-center justify-content-center bg-light text-muted border rounded';
  placeholder.style.width = img.style.width || '100px';
  placeholder.style.height = img.style.height || '120px';
  const linkHtml = originalLink ? `<br><small class="text-muted"><a href="${originalLink}" target="_blank" class="text-decoration-none">Lihat di Google Drive</a></small>` : '';
  placeholder.innerHTML = `<div class="text-center"><i class="bi bi-image" style="font-size: 1.5rem;"></i>${linkHtml}</div>`;
  img.parentNode.replaceChild(placeholder, img);
}

function previewPhotoDetail<?= $b['id'] ?>(index) {
  currentPhotoIndexDetail<?= $b['id'] ?> = index;
  updateModalContentDetail<?= $b['id'] ?>(index);
  new bootstrap.Modal(document.getElementById('photoPreviewDetail<?= $b['id'] ?>')).show();
}

function updateModalContentDetail<?= $b['id'] ?>(index) {
  const link = currentPhotoLinksDetail<?= $b['id'] ?>[index];
  console.log('Updating modal content for barang detail photo ' + index + ', link: ' + link);

  // Set counter text
  document.getElementById('photoCounterDetail<?= $b['id'] ?>').textContent = `Foto ${index + 1} dari ${currentPhotoLinksDetail<?= $b['id'] ?>.length}`;
  document.getElementById('previewLinkDetail<?= $b['id'] ?>').href = link;
  document.getElementById('photoCounterNavDetail<?= $b['id'] ?>').textContent = `${index + 1} / ${currentPhotoLinksDetail<?= $b['id'] ?>.length}`;

  // Try to show actual image
  const modalImg = document.getElementById('modalPreviewImgDetail<?= $b['id'] ?>');
  const modalPlaceholder = document.getElementById('modalPreviewPlaceholderDetail<?= $b['id'] ?>');

  // Convert to thumbnail URL for modal
  let thumbnailUrl = link;
  const match = link.match(/\/file\/d\/([a-zA-Z0-9-_]+)/);
  if (match) {
    thumbnailUrl = 'https://drive.google.com/thumbnail?id=' + match[1];
    console.log('Converted to thumbnail URL: ' + thumbnailUrl);
  }

  // Reset states
  modalPlaceholder.style.display = 'flex';
  modalImg.style.display = 'none';
  document.getElementById('photoCounterDetail<?= $b['id'] ?>').textContent = 'Memuat gambar...';

  // Clear any existing event handlers
  modalImg.onload = null;
  modalImg.onerror = null;

  // Set up event handlers
  modalImg.onload = function() {
    console.log('Modal image loaded successfully');
    modalImg.style.display = 'block';
    modalPlaceholder.style.display = 'none';
    document.getElementById('photoCounterDetail<?= $b['id'] ?>').textContent = `Foto ${index + 1} dari ${currentPhotoLinksDetail<?= $b['id'] ?>.length}`;
  };

  modalImg.onerror = function() {
    console.log('Modal image failed to load');
    modalImg.style.display = 'none';
    modalPlaceholder.style.display = 'flex';
    document.getElementById('photoCounterDetail<?= $b['id'] ?>').textContent = `Foto ${index + 1} dari ${currentPhotoLinksDetail<?= $b['id'] ?>.length}`;
  };

  // Try to load the image
  modalImg.src = thumbnailUrl;
  console.log('Set modal image src to: ' + thumbnailUrl);

  updateNavigationButtonsDetail<?= $b['id'] ?>();
}

function updateNavigationButtonsDetail<?= $b['id'] ?>() {
  document.getElementById('prevPhotoDetail<?= $b['id'] ?>').style.display = currentPhotoIndexDetail<?= $b['id'] ?> > 0 ? 'inline-block' : 'none';
  document.getElementById('nextPhotoDetail<?= $b['id'] ?>').style.display = currentPhotoIndexDetail<?= $b['id'] ?> < currentPhotoLinksDetail<?= $b['id'] ?>.length - 1 ? 'inline-block' : 'none';
}

// Event listeners for navigation
document.getElementById('prevPhotoDetail<?= $b['id'] ?>').addEventListener('click', function() {
  if (currentPhotoIndexDetail<?= $b['id'] ?> > 0) {
    currentPhotoIndexDetail<?= $b['id'] ?>--;
    updateModalContentDetail<?= $b['id'] ?>(currentPhotoIndexDetail<?= $b['id'] ?>);
  }
});

document.getElementById('nextPhotoDetail<?= $b['id'] ?>').addEventListener('click', function() {
  if (currentPhotoIndexDetail<?= $b['id'] ?> < currentPhotoLinksDetail<?= $b['id'] ?>.length - 1) {
    currentPhotoIndexDetail<?= $b['id'] ?>++;
    updateModalContentDetail<?= $b['id'] ?>(currentPhotoIndexDetail<?= $b['id'] ?>);
  }
});
</script>
<?php endforeach; ?>

<!-- Modal Log Barang -->
<?php foreach($barang as $b): ?>
<?php 
$logs = (new \App\Models\BarangLogModel())->withUser()->where('barang_id', $b['id'])->orderBy('created_at','DESC')->findAll();
?>
<div class="modal fade" id="log<?= $b['id'] ?>" tabindex="-1" aria-labelledby="logLabel<?= $b['id'] ?>" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logLabel<?= $b['id'] ?>">Log Barang: <?= esc($b['nama']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0">
        <table class="table table-bordered table-hover table-sm m-0">
          <thead class="table-dark">
            <tr>
              <th class="text-center">No.</th>
              <th>Tanggal</th>
              <th>Aksi</th>
              <th>Oleh</th>
              <th>Keterangan</th>
              <th>Stok Awal</th>
              <th>Stok Akhir</th>
            </tr>
          </thead>
          <tbody>
            <?php if($logs): ?>
              <?php foreach($logs as $i => $log): ?>
              <tr>
                <td class="text-center"><?= $i+1 ?></td>
                <td><?= $log['created_at'] ?></td>
                <td><?= esc($log['aksi']) ?></td>
                <td><?= esc($log['username'] ?? '-') ?></td>
                <td><?= esc($log['keterangan'] ?? '-') ?></td>
                <td class="text-end"><?= $log['stok_awal'] ?? 0 ?></td>
                <td class="text-end"><?= $log['stok_akhir'] ?? 0 ?></td>
              </tr>
              <?php endforeach ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-center">Belum ada log</td></tr>
            <?php endif ?>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>


<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit form when per-page selector changes
    const perPageSelect = document.querySelector('select[name="per_page"]');
    if (perPageSelect) {
        perPageSelect.addEventListener('change', function() {
            this.closest('form').submit();
        });
    }
});
</script>

<?php foreach($barang as $b): ?>
<?php if (in_array($b['jenis_barang'], ['master', 'single'])): ?>
<!-- Modal Quick Edit Category -->
<div class="modal fade" id="quickEditModal<?= $b['id'] ?>" tabindex="-1" aria-labelledby="quickEditLabel<?= $b['id'] ?>" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="quickEditLabel<?= $b['id'] ?>">Edit Kategori Cepat</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <form id="quickEditForm<?= $b['id'] ?>" method="post" action="<?= site_url('inventarisasi/barang/updateKategori') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="barang_id" value="<?= $b['id'] ?>">
          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori_ids[]" class="form-select" multiple required>
              <?php foreach($kategori as $k): ?>
                <option value="<?= $k['id'] ?>" <?php
                  $kategori_ids = json_decode($b['kategori_ids'] ?? '[]', true);
                  if (in_array($k['id'], $kategori_ids ?? [])) echo 'selected';
                ?>>
                  <?= esc($k['nama']) ?>
                </option>
              <?php endforeach ?>
            </select>
            <small class="text-muted">Tekan Ctrl untuk memilih multiple</small>
          </div>
          <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
<?php endforeach; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Handle export button with confirmation
  document.getElementById('exportBtn')?.addEventListener('click', function(e) {
    const btn = this;
    const currentFilters = new URLSearchParams(window.location.search);
    const hasFilters = currentFilters.toString().length > 0;
    
    // If there are filters applied, show confirmation
    if (hasFilters) {
      e.preventDefault();
      
      const filterCount = [...currentFilters.entries()].filter(([key, value]) =>
        key !== 'per_page' && key !== 'page' && key !== 'page_barang' && value !== ''
      ).length;
      
      Swal.fire({
        title: 'Export Data Barang',
        text: `Apakah Anda ingin export ${filterCount > 0 ? `dengan ${filterCount} filter yang diterapkan` : 'semua data'} barang?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#17a2b8',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Export',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          // Update button to show loading
          const originalText = btn.innerHTML;
          btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengexport...';
          btn.disabled = true;
          
          // Create download link
          const link = document.createElement('a');
          link.href = btn.href;
          link.style.display = 'none';
          document.body.appendChild(link);
          link.click();
          document.body.removeChild(link);
          
          // Reset button after 5 seconds
          setTimeout(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
          }, 5000);
        }
      });
    }
  });

  // Handle sync parent_id button
  document.getElementById('syncParentIdBtn')?.addEventListener('click', function() {
    const btn = this;
    const originalText = btn.innerHTML;

    // Show confirmation
    Swal.fire({
      title: 'Sinkronisasi Parent ID',
      text: 'Apakah Anda yakin ingin mensinkronkan parent_id untuk semua barang variasi yang belum memiliki parent_id?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, Sinkronkan',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        // Disable button and show loading
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyinkronkan...';

        fetch('<?= site_url('inventarisasi/barang/sinkronParentId') ?>', {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Show success message
            Swal.fire({
              icon: data.icon || 'success',
              title: data.title || 'Berhasil',
              text: data.message,
              timer: 3000,
              showConfirmButton: false
            }).then(() => {
              location.reload();
            });
          } else {
            // Show error message
            Swal.fire({
              icon: 'error',
              title: 'Gagal',
              text: data.message
            });
          }
        })
        .catch(error => {
          console.error('Error:', error);
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan saat sinkronisasi'
          });
        })
        .finally(() => {
          btn.disabled = false;
          btn.innerHTML = originalText;
        });
      }
    });
  });

  // Handle quick edit category forms
  <?php foreach($barang as $b): ?>
  <?php if (in_array($b['jenis_barang'], ['master', 'single'])): ?>
  document.getElementById('quickEditForm<?= $b['id'] ?>')?.addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    // Handle multi-select kategori_ids
    const kategoriSelect = this.querySelector('select[name="kategori_ids[]"]');
    if (kategoriSelect) {
      const selectedIds = Array.from(kategoriSelect.selectedOptions)
        .map(option => option.value)
        .filter(value => value);

      formData.set('kategori_ids', JSON.stringify(selectedIds));
    }

    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

    fetch('<?= site_url('inventarisasi/barang/updateKategori') ?>', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Close modal and show success message
        bootstrap.Modal.getInstance(document.getElementById('quickEditModal<?= $b['id'] ?>')).hide();

        // Show SweetAlert success message
        Swal.fire({
          icon: data.icon || 'success',
          title: data.title || 'Berhasil',
          text: data.message,
          timer: 2000,
          showConfirmButton: false
        }).then(() => {
          location.reload();
        });
      } else {
        // Show SweetAlert error message
        Swal.fire({
          icon: 'error',
          title: 'Gagal',
          text: data.message
        });
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Terjadi kesalahan saat menyimpan data');
    })
    .finally(() => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;
    });
  });
  <?php endif; ?>
  <?php endforeach; ?>
});
</script>

<?= $this->endSection() ?>
