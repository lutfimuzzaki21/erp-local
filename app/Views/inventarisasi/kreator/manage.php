<?= $this->extend('layouts/app') ?>

<?php
// Helper function to convert Google Drive link to direct image link
function convertGoogleDriveLink($url) {
    if (!$url) return $url;

    // Convert sharing link to direct link - try multiple formats
    $match = [];
    if (preg_match('/\/file\/d\/([a-zA-Z0-9-_]+)/', $url, $match)) {
        // Try the thumbnail format first (often works better)
        return 'https://drive.google.com/thumbnail?id=' . $match[1];
    }

    return $url;
}

?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4>Preview Foto: <?= esc($barang['nama']) ?></h4>
    <small class="text-muted">SKU: <?= esc($barang['sku'] ?? '-') ?> | MSKU: <?= esc($barang['msku'] ?? '-') ?></small>
  </div>
  <div>
    <a href="<?= site_url('/inventarisasi/kreator') ?>" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <a href="<?= site_url('/inventarisasi/barang/edit/' . $barang['id']) ?>" class="btn btn-primary ms-2">
      <i class="bi bi-pencil"></i> Edit Foto
    </a>
  </div>
</div>

<?php if (session()->getFlashdata('warning')): ?>
  <div class="alert alert-warning"><?= session()->getFlashdata('warning') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="row">
  <!-- Left Column: Current Photos -->
  <div class="col-md-8">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">
          <i class="bi bi-images"></i> Foto Saat Ini
          <span class="badge bg-primary ms-2" id="photoCount">
            <?= count($photoLinks ?? []) ?> foto
          </span>
        </h5>
      </div>
      <div class="card-body">
        <div id="photosContainer">
          <?php if (empty($photoLinks)): ?>
            <div class="text-center py-4">
              <i class="bi bi-images display-4 text-muted mb-3"></i>
              <h6 class="text-muted">Belum ada foto</h6>
              <p class="text-muted">Tambahkan link foto Google Drive untuk memulai.</p>
            </div>
          <?php else: ?>
            <div class="row g-3">
              <?php foreach($photoLinks as $index => $link): ?>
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
                        <div id="placeholder-<?= $index ?>"
                             class="d-flex align-items-center justify-content-center bg-light"
                             style="width: 100%; height: 100%; cursor: pointer;"
                             onclick="previewPhoto(<?= $index ?>)">
                          <div class="text-center">
                            <i class="bi bi-image" style="font-size: 2rem; color: #6c757d;"></i>
                            <br><small class="text-muted">Foto <?= $index + 1 ?></small>
                            <br><small class="text-muted mt-1">
                              <i class="bi bi-hourglass-split" style="font-size: 0.8rem;"></i> Memuat...
                            </small>
                          </div>
                        </div>

                        <!-- Image (initially hidden, shown if loads successfully) -->
                        <img id="img-<?= $index ?>"
                             style="width: 100%; height: 100%; object-fit: cover; cursor: pointer; display: none; position: absolute; top: 0; left: 0;"
                             src="<?= esc($thumbnailUrl) ?>"
                             alt="Foto <?= $index + 1 ?>"
                             onclick="previewPhoto(<?= $index ?>)"
                             onload="handleImageSuccess(<?= $index ?>)"
                             onerror="handleImageError(this, '<?= esc($link) ?>', <?= $index ?>)">
                      </div>

                      <button type="button"
                              class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2"
                              onclick="removePhoto(<?= $index ?>)">
                        <i class="bi bi-x"></i>
                      </button>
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
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Right Column: Add Photos -->
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">
          <i class="bi bi-plus-circle"></i> Tambah Foto
        </h5>
      </div>
      <div class="card-body">
        <form id="addPhotoForm">
          <div class="mb-3">
            <label for="photoLink" class="form-label">Link Google Drive</label>
            <input type="url"
                   class="form-control"
                   id="photoLink"
                   placeholder="https://drive.google.com/file/d/.../view"
                   required>
            <div class="form-text">
              Pastikan link dapat diakses publik dan merupakan direct link gambar.
            </div>
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-plus"></i> Tambah Foto
            </button>
          </div>
        </form>

        <hr>

        <div class="alert alert-warning">
          <h6><i class="bi bi-exclamation-triangle"></i> ⚠️ Pembatasan Google Drive</h6>
          <p class="mb-2"><strong>Gambar Google Drive tidak dapat ditampilkan embedded karena kebijakan keamanan Google.</strong></p>
          <ul class="mb-0 small">
            <li>✅ Sistem menyimpan link foto dengan benar</li>
            <li>✅ Klik "Lihat di Google Drive" untuk akses gambar asli</li>
            <li>💡 <strong>Alternatif hosting:</strong> Imgur, Flickr, atau upload langsung ke folder public</li>
          </ul>
        </div>

        <div class="alert alert-info">
          <h6><i class="bi bi-info-circle"></i> Tips Google Drive</h6>
          <ul class="mb-0 small">
            <li>Upload gambar ke Google Drive</li>
            <li>Klik kanan file → Get shareable link</li>
            <li>Pastikan permission "Anyone with the link can view"</li>
            <li>Copy link lengkap termasuk "https://"</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Bulk Actions -->
    <?php if (!empty($photoLinks)): ?>
    <div class="card mt-3">
      <div class="card-header">
        <h6 class="mb-0">Aksi Massal</h6>
      </div>
      <div class="card-body">
        <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="clearAllPhotos()">
          <i class="bi bi-trash"></i> Hapus Semua Foto
        </button>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Photo Preview -->
<div class="modal fade" id="modalPhotoPreview" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Preview Foto</h5>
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
let currentPhotoLinks = <?= json_encode($photoLinks ?? []) ?>;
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
    thumbnailUrl = 'https://drive.google.com/thumbnail?id=' + match[1];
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

function updatePhotoCounter() {
  document.getElementById('photoCounter').textContent =
    (currentPhotoIndex + 1) + ' dari ' + currentPhotoLinks.length;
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

// Add photo form
document.getElementById('addPhotoForm').addEventListener('submit', async function(e) {
  e.preventDefault();

  const link = document.getElementById('photoLink').value.trim();

  if (!link) {
    Swal.fire({
      icon: 'warning',
      title: 'Link Kosong',
      text: 'Masukkan link foto terlebih dahulu'
    });
    return;
  }

  // Validate URL format
  try {
    new URL(link);
  } catch {
    Swal.fire({
      icon: 'error',
      title: 'Format Link Tidak Valid',
      text: 'Pastikan link yang dimasukkan adalah URL yang valid'
    });
    return;
  }

  try {
    const response = await fetch('<?= site_url('/inventarisasi/kreator/addPhoto') ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: new URLSearchParams({
        barang_id: <?= $barang['id'] ?>,
        photo_link: link
      })
    });

    const result = await response.json();

    if (result.success) {
      currentPhotoLinks = result.photo_links;
      updatePhotosDisplay();
      document.getElementById('photoLink').value = '';
      document.getElementById('photoCount').textContent = currentPhotoLinks.length + ' foto';

      Swal.fire({
        icon: 'success',
        title: 'Foto Ditambahkan!',
        text: 'Link foto berhasil ditambahkan ke galeri',
        timer: 2000,
        showConfirmButton: false
      });
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Gagal Menambah Foto',
        text: result.message || 'Terjadi kesalahan saat menambah foto'
      });
    }
  } catch (error) {
    console.error('Add photo error:', error);
    Swal.fire({
      icon: 'error',
      title: 'Kesalahan Sistem',
      text: 'Terjadi kesalahan saat menambah foto. Silakan coba lagi.'
    });
  }
});

// Remove photo
async function removePhoto(index) {
  const result = await Swal.fire({
    title: 'Hapus Foto?',
    text: 'Yakin ingin menghapus foto ini? Tindakan ini tidak dapat dibatalkan.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal'
  });

  if (!result.isConfirmed) {
    return;
  }

  try {
    const response = await fetch('<?= site_url('/inventarisasi/kreator/removePhoto') ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: new URLSearchParams({
        barang_id: <?= $barang['id'] ?>,
        photo_index: index
      })
    });

    const result = await response.json();

    if (result.success) {
      currentPhotoLinks = result.photo_links;
      updatePhotosDisplay();
      document.getElementById('photoCount').textContent = currentPhotoLinks.length + ' foto';

      Swal.fire({
        icon: 'success',
        title: 'Foto Dihapus!',
        text: 'Foto berhasil dihapus dari galeri',
        timer: 2000,
        showConfirmButton: false
      });
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Gagal Menghapus Foto',
        text: result.message || 'Terjadi kesalahan saat menghapus foto'
      });
    }
  } catch (error) {
    console.error('Remove photo error:', error);
    Swal.fire({
      icon: 'error',
      title: 'Kesalahan Sistem',
      text: 'Terjadi kesalahan saat menghapus foto. Silakan coba lagi.'
    });
  }
}

// Clear all photos
async function clearAllPhotos() {
  const result = await Swal.fire({
    title: 'Hapus Semua Foto?',
    text: 'Yakin ingin menghapus semua foto? Tindakan ini tidak dapat dibatalkan.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'Ya, Hapus Semua',
    cancelButtonText: 'Batal'
  });

  if (!result.isConfirmed) {
    return;
  }

  try {
    const response = await fetch('<?= site_url('/inventarisasi/kreator/updatePhotos') ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: new URLSearchParams({
        barang_id: <?= $barang['id'] ?>,
        photo_links: JSON.stringify([])
      })
    });

    const result = await response.json();

    if (result.success) {
      currentPhotoLinks = [];
      updatePhotosDisplay();
      document.getElementById('photoCount').textContent = '0 foto';

      Swal.fire({
        icon: 'success',
        title: 'Semua Foto Dihapus!',
        text: 'Semua foto berhasil dihapus dari galeri',
        timer: 2000,
        showConfirmButton: false
      });
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Gagal Menghapus Foto',
        text: result.message || 'Terjadi kesalahan saat menghapus foto'
      });
    }
  } catch (error) {
    console.error('Clear photos error:', error);
    Swal.fire({
      icon: 'error',
      title: 'Kesalahan Sistem',
      text: 'Terjadi kesalahan saat menghapus foto. Silakan coba lagi.'
    });
  }
}

function convertGoogleDriveLink(url) {
  if (!url) return url;

  // Extract FILE_ID from Google Drive sharing link
  const match = url.match(/\/file\/d\/([a-zA-Z0-9-_]+)/);
  if (match) {
    const fileId = match[1];
    // Use Google Drive's direct access URL
    return `https://drive.google.com/uc?id=${fileId}`;
  }

  // If no match, return original URL
  return url;
}

function handleImageSuccess(index) {
  console.log('Image loaded successfully for photo ' + index);

  // Hide the placeholder
  const placeholder = document.getElementById('placeholder-' + index);
  if (placeholder) {
    placeholder.style.display = 'none';
  }

  // Show the image (it should already be visible since onload fired)
  const img = document.getElementById('img-' + index);
  if (img) {
    img.style.display = 'block';
  }
}

function handleImageError(img, originalLink, index) {
  console.log('Image failed to load for photo ' + index + ', URL: ' + img.src);

  // Keep the placeholder visible (it's already visible by default)
  const placeholder = document.getElementById('placeholder-' + index);
  if (placeholder) {
    // Update placeholder text to indicate loading failed
    const loadingText = placeholder.querySelector('.text-muted');
    if (loadingText && loadingText.textContent.includes('Memuat')) {
      loadingText.innerHTML = '<i class="bi bi-exclamation-triangle"></i> Gagal memuat';
    }
    console.log('Keeping placeholder visible for photo ' + index);
  }

  // Hide the failed image (it should already be hidden)
  img.style.display = 'none';
}

function updatePhotosDisplay() {
  const container = document.getElementById('photosContainer');

  if (currentPhotoLinks.length === 0) {
    container.innerHTML = `
      <div class="text-center py-4">
        <i class="bi bi-images display-4 text-muted mb-3"></i>
        <h6 class="text-muted">Belum ada foto</h6>
        <p class="text-muted">Tambahkan link foto Google Drive untuk memulai.</p>
      </div>
    `;
    return;
  }

  let html = '<div class="row g-3">';
  currentPhotoLinks.forEach((link, index) => {
    // Convert to thumbnail URL
    let thumbnailUrl = link;
    const match = link.match(/\/file\/d\/([a-zA-Z0-9-_]+)/);
    if (match) {
      thumbnailUrl = 'https://drive.google.com/thumbnail?id=' + match[1];
    }

    html += `
      <div class="col-md-6 col-lg-4">
        <div class="card photo-card h-100">
          <div class="position-relative">
            <div class="card-img-container" style="height: 200px; overflow: hidden; position: relative;">
              <div id="placeholder-${index}"
                   class="d-flex align-items-center justify-content-center bg-light"
                   style="width: 100%; height: 100%; cursor: pointer;"
                   onclick="previewPhoto(${index})">
                <div class="text-center">
                  <i class="bi bi-image" style="font-size: 2rem; color: #6c757d;"></i>
                  <br><small class="text-muted">Foto ${index + 1}</small>
                  <br><small class="text-muted mt-1">
                    <i class="bi bi-hourglass-split" style="font-size: 0.8rem;"></i> Memuat...
                  </small>
                </div>
              </div>

              <img id="img-${index}"
                   style="width: 100%; height: 100%; object-fit: cover; cursor: pointer; display: none; position: absolute; top: 0; left: 0;"
                   src="${thumbnailUrl}"
                   alt="Foto ${index + 1}"
                   onclick="previewPhoto(${index})"
                   onload="handleImageSuccess(${index})"
                   onerror="handleImageError(this, '${link}', ${index})">
            </div>

            <button type="button"
                    class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2"
                    onclick="removePhoto(${index})">
              <i class="bi bi-x"></i>
            </button>
          </div>
          <div class="card-body p-2 text-center">
            <small class="text-muted">Foto ${index + 1}</small>
            <br>
            <a href="${link}" target="_blank" class="btn btn-sm btn-outline-primary mt-1">
              <i class="bi bi-external-link"></i> Lihat di Google Drive
            </a>
          </div>
        </div>
      </div>
    `;
  });
  html += '</div>';
  container.innerHTML = html;
}
</script>

<?= $this->endSection() ?>