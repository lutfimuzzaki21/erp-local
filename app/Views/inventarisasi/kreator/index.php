<?= $this->extend('layouts/app') ?>

<?php
// Helper function to convert Google Drive link to direct image link
function convertGoogleDriveLink($url) {
    if (!$url) return $url;

    // Extract FILE_ID from Google Drive sharing link
    $match = [];
    if (preg_match('/\/file\/d\/([a-zA-Z0-9-_]+)/', $url, $match)) {
        // Use Google Drive's direct access URL
        return 'https://drive.google.com/uc?id=' . $match[1];
    }

    // If no match, return original URL
    return $url;
}
?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Kreator Konten</h4>
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddPhoto">
    <i class="bi bi-plus-circle"></i> Tambah Foto ke Barang
  </button>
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

<!-- Info Alert -->
<div class="alert alert-info">
  <i class="bi bi-info-circle"></i>
  <strong>Kreator Konten:</strong> Kelola foto konten dari Google Drive untuk produk Anda.
  Foto akan ditampilkan di halaman detail barang dan dapat digunakan untuk keperluan marketing.
</div>

<!-- Items with Photos -->
<div class="row g-4">
  <?php if (empty($itemsWithPhotos)): ?>
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-body text-center py-5">
          <i class="bi bi-images display-4 text-muted mb-3"></i>
          <h5 class="text-muted">Belum ada barang dengan foto</h5>
          <p class="text-muted">Klik tombol "Tambah Foto ke Barang" untuk mulai menambahkan foto konten.</p>
        </div>
      </div>
    </div>
  <?php else: ?>
    <?php foreach($itemsWithPhotos as $item): ?>
    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <h6 class="card-title mb-1">
              <strong><?= esc($item['nama']) ?></strong>
            </h6>
            <span class="badge bg-primary">
              <i class="bi bi-images"></i> <?= $item['photo_count'] ?> foto
            </span>
          </div>

          <div class="small text-muted mb-2">
            <div>SKU: <?= esc($item['sku'] ?? '-') ?></div>
            <div>MSKU: <?= esc($item['msku'] ?? '-') ?></div>
          </div>

          <div class="mb-3">
            <?php if (!empty($item['photo_links']) && count($item['photo_links']) > 0): ?>
              <div class="row g-1">
                <?php
                $displayLinks = array_slice($item['photo_links'], 0, 3); // Show first 3 photos
                foreach($displayLinks as $index => $link):
                  // Try to get Google Drive thumbnail URL
                  $match = [];
                  $thumbnailUrl = $link;
                  if (preg_match('/\/file\/d\/([a-zA-Z0-9-_]+)/', $link, $match)) {
                    $thumbnailUrl = 'https://drive.google.com/thumbnail?id=' . $match[1];
                  }
                ?>
                <div class="col-4">
                  <div style="position: relative; width: 100%; height: 60px; overflow: hidden;">
                    <!-- Placeholder shown by default -->
                    <div class="d-flex align-items-center justify-content-center bg-light border"
                         style="width: 100%; height: 100%; cursor: pointer; position: absolute; top: 0; left: 0;"
                         onclick="previewPhoto('<?= esc($item['nama']) ?>', <?= htmlspecialchars(json_encode($item['photo_links'])) ?>, <?= $index ?>)">
                      <div class="text-center">
                        <i class="bi bi-image" style="font-size: 0.8rem; color: #6c757d;"></i>
                        <br><small class="text-muted" style="font-size: 0.6rem;">Foto <?= $index + 1 ?></small>
                      </div>
                    </div>

                    <!-- Image (initially hidden, shown if loads successfully) -->
                    <img style="width: 100%; height: 100%; object-fit: cover; cursor: pointer; display: none; position: absolute; top: 0; left: 0;"
                         src="<?= esc($thumbnailUrl) ?>"
                         alt="Foto <?= $index + 1 ?>"
                         onclick="previewPhoto('<?= esc($item['nama']) ?>', <?= htmlspecialchars(json_encode($item['photo_links'])) ?>, <?= $index ?>)"
                         onload="this.style.display='block'; this.previousElementSibling.style.display='none';"
                         onerror="this.style.display='none'; this.previousElementSibling.style.display='flex';"
                         loading="lazy">
                  </div>
                </div>
                <?php endforeach; ?>

                <?php if (count($item['photo_links']) > 3): ?>
                <div class="col-12 mt-1">
                  <small class="text-muted">+<?= count($item['photo_links']) - 3 ?> foto lainnya</small>
                </div>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="d-flex gap-2">
            <button type="button"
                    class="btn btn-sm btn-outline-primary flex-fill"
                    onclick="managePhotos(<?= $item['id'] ?>, '<?= esc($item['nama']) ?>')">
              <i class="bi bi-pencil"></i> Kelola
            </button>
            <button type="button"
                    class="btn btn-sm btn-outline-info"
                    onclick="previewPhoto('<?= esc($item['nama']) ?>', <?= htmlspecialchars(json_encode($item['photo_links'])) ?>, 0)">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<!-- Modal Add Photo -->
<div class="modal fade" id="modalAddPhoto" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Foto ke Barang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <!-- Step 1: Search Item -->
        <div id="step1">
          <h6>Cari Barang</h6>
          <div class="mb-3">
            <input type="text" class="form-control" id="searchBarang" placeholder="Ketik nama atau SKU barang...">
            <div id="searchResults" class="mt-2" style="max-height: 200px; overflow-y: auto;"></div>
          </div>
        </div>

        <!-- Step 2: Add Photo Links -->
        <div id="step2" style="display: none;">
          <h6 id="selectedItemTitle">Tambah Foto untuk: <span id="selectedItemName"></span></h6>
          <div id="photoLinksContainer">
            <div class="photo-link-item mb-2">
              <div class="input-group">
                <input type="url" class="form-control photo-link" placeholder="https://drive.google.com/...">
                <button type="button" class="btn btn-outline-danger remove-link">
                  <i class="bi bi-x"></i>
                </button>
              </div>
            </div>
          </div>
          <button type="button" class="btn btn-sm btn-outline-secondary" id="addLinkField">
            <i class="bi bi-plus"></i> Tambah Link
          </button>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <button type="button" class="btn btn-primary" id="savePhotos" style="display: none;">Simpan Foto</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Photo Preview -->
<div class="modal fade" id="modalPhotoPreview" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="previewTitle"></h5>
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
          <button type="button" class="btn btn-outline-secondary" id="prevPhoto" style="display: none;">
            <i class="bi bi-chevron-left"></i> Sebelumnya
          </button>
          <span id="photoCounterNav" class="fw-bold"></span>
          <button type="button" class="btn btn-outline-secondary" id="nextPhoto" style="display: none;">
            Selanjutnya <i class="bi bi-chevron-right"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
let selectedBarangId = null;
let currentPhotoIndex = 0;
let currentPhotoLinks = [];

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

// Function to handle image loading errors
function handleImageError(img, originalLink = '') {
    img.style.display = 'none';
    const placeholder = document.createElement('div');
    placeholder.className = 'd-flex align-items-center justify-content-center bg-light text-muted border rounded';
    placeholder.style.width = img.style.width || '100%';
    placeholder.style.height = img.style.height || '60px';
    const linkHtml = originalLink ? `<br><small class="text-muted"><a href="${originalLink}" target="_blank" class="text-decoration-none">Lihat di Google Drive</a></small>` : '';
    placeholder.innerHTML = `<div class="text-center"><i class="bi bi-image" style="font-size: 1.5rem;"></i>${linkHtml}</div>`;
    img.parentNode.replaceChild(placeholder, img);
}

function managePhotos(barangId, nama) {
  window.location.href = '<?= site_url('/inventarisasi/kreator/manage/') ?>' + barangId;
}

function previewPhoto(nama, links, startIndex = 0) {
  currentPhotoLinks = links; // Keep original links for direct access
  updateModalContent(startIndex);
  document.getElementById('previewTitle').textContent = 'Foto: ' + nama;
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

// Search functionality
document.getElementById('searchBarang').addEventListener('input', async function() {
  const query = this.value.trim();
  if (query.length < 2) {
    document.getElementById('searchResults').innerHTML = '';
    return;
  }

  try {
    const response = await fetch('<?= site_url('/inventarisasi/kreator/cariBarang') ?>?keyword=' + encodeURIComponent(query));
    const data = await response.json();

    let html = '';
    data.forEach(item => {
      html += `
        <div class="border rounded p-2 mb-1 cursor-pointer search-item" data-id="${item.id}" data-nama="${item.nama}">
          <strong>${item.nama}</strong><br>
          <small class="text-muted">SKU: ${item.sku || '-'} | Foto: ${item.photo_count}</small>
        </div>
      `;
    });

    document.getElementById('searchResults').innerHTML = html;

    // Add click handlers
    document.querySelectorAll('.search-item').forEach(item => {
      item.addEventListener('click', function() {
        selectedBarangId = this.dataset.id;
        const nama = this.dataset.nama;

        document.getElementById('selectedItemName').textContent = nama;
        document.getElementById('step1').style.display = 'none';
        document.getElementById('step2').style.display = 'block';
        document.getElementById('savePhotos').style.display = 'inline-block';

        // Load existing photos if any
        loadExistingPhotos(selectedBarangId);
      });
    });
  } catch (error) {
    console.error('Search error:', error);
  }
});

function loadExistingPhotos(barangId) {
  fetch('<?= site_url('/inventarisasi/kreator/getPhotoLinks/') ?>' + barangId)
    .then(response => response.json())
    .then(data => {
      const container = document.getElementById('photoLinksContainer');
      container.innerHTML = '';

      if (data.photo_links && data.photo_links.length > 0) {
        data.photo_links.forEach(link => {
          addPhotoLinkField(link);
        });
      } else {
        addPhotoLinkField('');
      }
    })
    .catch(error => console.error('Error loading photos:', error));
}

function addPhotoLinkField(value = '') {
  const container = document.getElementById('photoLinksContainer');
  const div = document.createElement('div');
  div.className = 'photo-link-item mb-2';
  div.innerHTML = `
    <div class="input-group">
      <input type="url" class="form-control photo-link" placeholder="https://drive.google.com/..." value="${value}">
      <button type="button" class="btn btn-outline-danger remove-link">
        <i class="bi bi-x"></i>
      </button>
    </div>
  `;

  div.querySelector('.remove-link').addEventListener('click', function() {
    div.remove();
  });

  container.appendChild(div);
}

document.getElementById('addLinkField').addEventListener('click', function() {
  addPhotoLinkField();
});

document.getElementById('savePhotos').addEventListener('click', async function() {
  if (!selectedBarangId) {
    alert('Pilih barang terlebih dahulu');
    return;
  }

  const links = [];
  document.querySelectorAll('.photo-link').forEach(input => {
    const value = input.value.trim();
    if (value) {
      links.push(value);
    }
  });

  if (links.length === 0) {
    alert('Masukkan minimal satu link foto');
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
        barang_id: selectedBarangId,
        photo_links: JSON.stringify(links)
      })
    });

    const result = await response.json();

    if (result.success) {
      alert('Foto berhasil disimpan!');
      location.reload();
    } else {
      alert('Error: ' + result.message);
    }
  } catch (error) {
    console.error('Save error:', error);
    alert('Terjadi kesalahan saat menyimpan');
  }
});

// Reset modal when closed
document.getElementById('modalAddPhoto').addEventListener('hidden.bs.modal', function() {
  selectedBarangId = null;
  document.getElementById('searchBarang').value = '';
  document.getElementById('searchResults').innerHTML = '';
  document.getElementById('step1').style.display = 'block';
  document.getElementById('step2').style.display = 'none';
  document.getElementById('savePhotos').style.display = 'none';
  document.getElementById('photoLinksContainer').innerHTML = `
    <div class="photo-link-item mb-2">
      <div class="input-group">
        <input type="url" class="form-control photo-link" placeholder="https://drive.google.com/...">
        <button type="button" class="btn btn-outline-danger remove-link">
          <i class="bi bi-x"></i>
        </button>
      </div>
    </div>
  `;
});
</script>

<?= $this->endSection() ?>