<?= $this->extend('layouts/app') ?>

<?php
// Helper function to convert Google Drive link to direct image link
function convertGoogleDriveLink($url) {
    if (!$url) return $url;

    // Use the original Google Drive sharing link directly
    // Should work if permissions are set to "Anyone with the link can view"
    return $url;
}
?>

<?= $this->section('content') ?>

<div class="container mt-3">
  <div class="row">
    <div class="col-md-8 offset-md-2">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="mb-0">Detail Barang</h4>
          <div>
            <a href="<?= site_url('/inventarisasi/barang/edit/' . $barang['id']) ?>" class="btn btn-primary btn-sm">
              <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="<?= site_url('/inventarisasi/barang') ?>" class="btn btn-secondary btn-sm">
              <i class="bi bi-arrow-left"></i> Kembali
            </a>
          </div>
        </div>
        <div class="card-body">
          <!-- Basic Info -->
          <div class="row mb-4">
            <div class="col-md-6">
              <h5>Informasi Dasar</h5>
              <table class="table table-sm">
                <tr>
                  <th width="120">Jenis Barang</th>
                  <td><span class="badge bg-info"><?= ucfirst($barang['jenis_barang']) ?></span></td>
                </tr>
                <tr>
                  <th>MSKU</th>
                  <td><code><?= esc($barang['msku']) ?></code></td>
                </tr>
                <tr>
                  <th>SKU</th>
                  <td><code><?= esc($barang['sku']) ?></code></td>
                </tr>
                <tr>
                  <th>Nama</th>
                  <td><strong><?= esc($barang['nama']) ?></strong></td>
                </tr>
                <tr>
                  <th>Kategori</th>
                  <td><?= esc($barang['kategori_nama']) ?></td>
                </tr>
                <tr>
                  <th>Jenis</th>
                  <td><?= esc($barang['jenis_nama'] ?? '-') ?></td>
                </tr>
              </table>
            </div>
            <div class="col-md-6">
              <h5>Spesifikasi</h5>
              <table class="table table-sm">
                <tr>
                  <th width="120">Supplier</th>
                  <td><?= esc($barang['supplier_nama'] ?? '-') ?></td>
                </tr>
                <tr>
                  <th>Warna</th>
                  <td><?= esc($barang['warna_nama'] ?? '-') ?></td>
                </tr>
                <tr>
                  <th>Ukuran</th>
                  <td><?= esc($barang['ukuran_nama'] ?? '-') ?></td>
                </tr>
                <tr>
                  <th>Harga Jual</th>
                  <td><strong>Rp <?= number_format($barang['harga_jual'], 0, ',', '.') ?></strong></td>
                </tr>
                <tr>
                  <th>Harga Beli</th>
                  <td><?= canViewHargaBeli() ? 'Rp ' . number_format($barang['harga_beli'] ?? 0, 0, ',', '.') : '<span class="text-muted">-</span>' ?></td>
                </tr>
                <tr>
                  <th>Stok</th>
                  <td>
                    <span class="badge bg-<?= $barang['stok'] > 0 ? 'success' : 'danger' ?>">
                      <?= $barang['stok'] ?> unit
                    </span>
                  </td>
                </tr>
              </table>
            </div>
          </div>

          <!-- Dimensions & Description -->
          <div class="row mb-4">
            <div class="col-md-6">
              <h5>Dimensi & Berat</h5>
              <table class="table table-sm">
                <tr>
                  <th width="120">Berat</th>
                  <td><?= esc($barang['berat']) ?> g</td>
                </tr>
                <tr>
                  <th>Panjang</th>
                  <td><?= esc($barang['panjang']) ?> cm</td>
                </tr>
                <tr>
                  <th>Lebar</th>
                  <td><?= esc($barang['lebar']) ?> cm</td>
                </tr>
                <tr>
                  <th>Tinggi</th>
                  <td><?= esc($barang['tinggi']) ?> cm</td>
                </tr>
              </table>
            </div>
            <div class="col-md-6">
              <h5>Informasi Tambahan</h5>
              <div class="mb-3">
                <strong>Deskripsi:</strong><br>
                <?= nl2br(esc($barang['deskripsi'] ?? '-')) ?>
              </div>
              <div class="mb-3">
                <strong>Tags:</strong><br>
                <?php if (!empty($barang['tags'])): ?>
                  <?php foreach(explode(',', $barang['tags']) as $tag): ?>
                    <span class="badge bg-secondary me-1"><?= trim(esc($tag)) ?></span>
                  <?php endforeach; ?>
                <?php else: ?>
                  -
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Photo Gallery -->
          <div class="mb-4">
            <h5>
              <i class="bi bi-images"></i> Foto Konten
              <?php if (!empty($barang['photo_links'])): ?>
                <span class="badge bg-primary"><?= count($barang['photo_links']) ?> foto</span>
              <?php endif; ?>
            </h5>

            <?php if (!empty($barang['photo_links'])): ?>
              <div class="row g-3">
                <?php foreach($barang['photo_links'] as $index => $link): ?>
                  <?php
                  // Try to get Google Drive thumbnail URL
                  $match = [];
                  $thumbnailUrl = $link;
                  if (preg_match('/\/file\/d\/([a-zA-Z0-9-_]+)/', $link, $match)) {
                    $thumbnailUrl = 'https://drive.google.com/thumbnail?id=' . $match[1];
                  }
                  ?>
                <div class="col-md-6 col-lg-4">
                  <div class="card photo-card h-100">
                    <div class="position-relative">
                      <!-- Image container (shows either img or placeholder) -->
                      <div class="card-img-container" style="height: 200px; overflow: hidden; position: relative;">
                        <!-- Placeholder shown by default -->
                        <div class="d-flex align-items-center justify-content-center bg-light"
                             style="width: 100%; height: 100%; cursor: pointer; position: absolute; top: 0; left: 0;"
                             onclick="previewPhoto(<?= $index ?>)">
                          <div class="text-center">
                            <i class="bi bi-image" style="font-size: 1.5rem; color: #6c757d;"></i>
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
                             onclick="previewPhoto(<?= $index ?>)"
                             onload="this.style.display='block'; this.previousElementSibling.style.display='none';"
                             onerror="this.style.display='none'; this.previousElementSibling.querySelector('.text-muted:last-child').innerHTML='<i class=\"bi bi-exclamation-triangle\" style=\"font-size: 0.6rem;\"></i> Gagal memuat';">
                      </div>
                    </div>
                    <div class="card-body p-2 text-center">
                      <small class="text-muted">Foto <?= $index + 1 ?></small>
                      <br>
                      <a href="<?= esc($link) ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1">
                        <i class="bi bi-external-link"></i> Lihat di Google Drive
                      </a>
                    </div>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div class="text-center py-4">
                <i class="bi bi-images display-4 text-muted mb-3"></i>
                <p class="text-muted">Belum ada foto konten untuk barang ini.</p>
                <a href="<?= site_url('/inventarisasi/kreator/manage/' . $barang['id']) ?>"
                   class="btn btn-outline-primary">
                  <i class="bi bi-plus-circle"></i> Tambah Foto
                </a>
              </div>
            <?php endif; ?>
          </div>

          <!-- Single Photo (backward compatibility) -->
          <?php if (!empty($barang['foto'])): ?>
          <div class="mb-4">
            <h5>Foto Utama</h5>
            <div class="text-center">
              <img src="<?= esc($barang['foto']) ?>" alt="Foto Utama" class="img-fluid rounded" style="max-height: 300px;">
            </div>
          </div>
          <?php endif; ?>

          <!-- Timestamps -->
          <div class="row">
            <div class="col-md-6">
              <small class="text-muted">
                Dibuat: <?= date('d/m/Y H:i', strtotime($barang['created_at'])) ?>
              </small>
            </div>
            <div class="col-md-6 text-end">
              <small class="text-muted">
                Diupdate: <?= date('d/m/Y H:i', strtotime($barang['updated_at'])) ?>
              </small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Photo Preview -->
<div class="modal fade" id="modalPhotoPreview" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Preview Foto: <?= esc($barang['nama']) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <!-- Image preview container -->
        <div class="preview-container mb-3 d-flex align-items-center justify-content-center bg-light border rounded"
             style="width: 100%; height: 400px; position: relative;">
          <!-- Fallback placeholder (shown by default) -->
          <div id="modalPreviewPlaceholder"
               class="d-flex align-items-center justify-content-center"
               style="width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
            <div class="text-center">
              <i class="bi bi-image" style="font-size: 3rem; color: #6c757d;"></i>
              <br><span id="photoCounter" class="text-muted mt-2">Memuat gambar...</span>
              <br><small class="text-muted mt-2">
                <a id="previewLink" href="" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                  <i class="bi bi-external-link"></i> Lihat di Google Drive
                </a>
              </small>
            </div>
          </div>

          <!-- Actual image (loaded dynamically, positioned over placeholder) -->
          <img id="modalPreviewImg"
               style="max-width: 100%; max-height: 100%; object-fit: contain; display: none; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);"
               alt="Preview">
        </div>

        <div class="d-flex justify-content-between align-items-center">
          <button type="button" class="btn btn-outline-secondary" id="prevPhoto">
            <i class="bi bi-chevron-left"></i> Sebelumnya
          </button>
          <span id="photoCounterNav" class="fw-bold"></span>
          <button type="button" class="btn btn-outline-secondary" id="nextPhoto">
            Selanjutnya <i class="bi bi-chevron-right"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
let currentPhotoLinks = <?= json_encode($barang['photo_links'] ?? []) ?>;
let currentPhotoIndex = 0;

function previewPhoto(index) {
  currentPhotoIndex = index;
  updateModalContent(index);
  new bootstrap.Modal(document.getElementById('modalPhotoPreview')).show();
}

function updateModalContent(index) {
  const link = currentPhotoLinks[index];
  console.log('Updating modal content for photo ' + index + ', link: ' + link);

  // Set counter text
  document.getElementById('photoCounter').textContent = `Foto ${index + 1} dari ${currentPhotoLinks.length}`;
  document.getElementById('previewLink').href = link;
  document.getElementById('photoCounterNav').textContent = `${index + 1} / ${currentPhotoLinks.length}`;

  // Try to show actual image
  const modalImg = document.getElementById('modalPreviewImg');
  const modalPlaceholder = document.getElementById('modalPreviewPlaceholder');

  // Convert to thumbnail URL for modal
  let thumbnailUrl = link;
  const match = link.match(/\/file\/d\/([a-zA-Z0-9-_]+)/);
  if (match) {
    thumbnailUrl = 'https://drive.google.com/thumbnail?id=' . match[1];
    console.log('Converted to thumbnail URL: ' + thumbnailUrl);
  }

  // Reset states
  modalPlaceholder.style.display = 'flex';
  modalImg.style.display = 'none';
  document.getElementById('photoCounter').textContent = 'Memuat gambar...';

  // Clear any existing event handlers
  modalImg.onload = null;
  modalImg.onerror = null;

  // Set up event handlers
  modalImg.onload = function() {
    console.log('Modal image loaded successfully');
    modalImg.style.display = 'block';
    modalPlaceholder.style.display = 'none';
    document.getElementById('photoCounter').textContent = `Foto ${index + 1} dari ${currentPhotoLinks.length}`;
  };

  modalImg.onerror = function() {
    console.log('Modal image failed to load');
    modalImg.style.display = 'none';
    modalPlaceholder.style.display = 'flex';
    document.getElementById('photoCounter').textContent = `Foto ${index + 1} dari ${currentPhotoLinks.length}`;
  };

  // Try to load the image
  modalImg.src = thumbnailUrl;
  console.log('Set modal image src to: ' + thumbnailUrl);

  updateNavigationButtons();
}

function updateNavigationButtons() {
  document.getElementById('prevPhoto').style.display = currentPhotoIndex > 0 ? 'inline-block' : 'none';
  document.getElementById('nextPhoto').style.display = currentPhotoIndex < currentPhotoLinks.length - 1 ? 'inline-block' : 'none';
}

// Event listeners for navigation
document.getElementById('prevPhoto').addEventListener('click', function() {
  if (currentPhotoIndex > 0) {
    currentPhotoIndex--;
    updateModalContent(currentPhotoIndex);
  }
});

document.getElementById('nextPhoto').addEventListener('click', function() {
  if (currentPhotoIndex < currentPhotoLinks.length - 1) {
    currentPhotoIndex++;
    updateModalContent(currentPhotoIndex);
  }
});
</script>

<?= $this->endSection() ?>