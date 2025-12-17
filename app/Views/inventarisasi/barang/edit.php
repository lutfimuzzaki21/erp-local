<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="container mt-3">
  <div class="row">
    <div class="col-md-8 offset-md-2">
      <div class="card">
        <div class="card-header">
          <h4 class="mb-0">Edit Barang</h4>
          <small class="text-muted">Jenis: <strong><?= ucfirst($barang['jenis_barang']) ?></strong></small>
        </div>
        <div class="card-body">
          <form action="<?= site_url('inventarisasi/barang/update/'.$barang['id']) ?>" method="post" id="editForm">
            <?= csrf_field() ?>
            <input type="hidden" name="jenis_barang" value="<?= $barang['jenis_barang'] ?>">

            <?php
            // Check if user is admin
            $userRole = session('user')['role'] ?? 'user';
            if (hasPermission('edit_barang_stock')):
            ?>
            <!-- Admin Only: Stock Update Field -->
            <div class="alert alert-warning">
              <div class="row align-items-end">
                <div class="col-md-6">
                  <label class="form-label fw-bold">
                    <i class="bi bi-box-seam"></i> Stok Saat Ini (ADMIN)
                  </label>
                  <div class="input-group">
                    <input type="number" name="stok" value="<?= esc($barang['stok']) ?>"
                           class="form-control form-control-lg" min="0" required>
                    <span class="input-group-text">unit</span>
                  </div>
                  <small class="text-muted">
                    <i class="bi bi-shield-check"></i>
                    Hanya admin/owner yang dapat mengubah stok langsung
                  </small>
                </div>
                <div class="col-md-6">
                  <div class="mt-3">
                    <small class="text-muted d-block">
                      <strong>Info Stok:</strong>
                    </small>
                    <ul class="list-unstyled mb-0 small">
                      <li><i class="bi bi-info-circle text-info"></i> Stok akan langsung diperbarui saat disimpan</li>
                      <li><i class="bi bi-exclamation-triangle text-warning"></i> Perubahan stok akan tercatat di log</li>
                      <li><i class="bi bi-shield-lock text-danger"></i> Fitur khusus admin/owner</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <?php endif; ?>

            <?php if ($barang['jenis_barang'] === 'master'): ?>
              <!-- Barang Master -->
              <div class="row mb-3">
                <div class="col-md-6">
                  <label class="form-label">MSKU</label>
                  <input type="text" class="form-control bg-light" value="<?= esc($barang['msku']) ?>" readonly>
                </div>
                <div class="col-md-6">
                  <label class="form-label">SKU</label>
                  <input type="text" name="sku" value="<?= esc($barang['sku']) ?>" class="form-control" required>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Nama Barang *</label>
                <input type="text" name="nama" value="<?= esc($barang['nama']) ?>" class="form-control" required>
              </div>

              <div class="row mb-3">
                <div class="col-md-4">
                  <label class="form-label">Kategori *</label>
                  <select name="kategori_ids[]" class="form-select" multiple required>
                    <?php foreach($kategori as $k): ?>
                      <option value="<?= $k['id'] ?>" <?= in_array($k['id'], $barang['selected_kategori_ids'] ?? []) ? 'selected' : '' ?>>
                        <?= esc($k['nama']) ?>
                      </option>
                    <?php endforeach ?>
                  </select>
                  <small class="text-muted">Tekan Ctrl (Windows) atau Cmd (Mac) untuk memilih multiple</small>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Jenis *</label>
                  <select name="jenis_id" class="form-select" required>
                    <?php foreach($jenis as $j): ?>
                      <option value="<?= $j['id'] ?>" <?= $barang['jenis_id']==$j['id']?'selected':'' ?>>
                        <?= esc($j['nama']) ?>
                      </option>
                    <?php endforeach ?>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Supplier</label>
                  <select name="supplier_id" class="form-select">
                    <option value="">--Pilih--</option>
                    <?php foreach($supplier as $s): ?>
                      <option value="<?= $s['id'] ?>" <?= $barang['supplier_id']==$s['id']?'selected':'' ?>>
                        <?= esc($s['nama']) ?>
                      </option>
                    <?php endforeach ?>
                  </select>
                </div>
              </div>
              
              <!-- Fields lainnya untuk master -->
              <div class="mb-3">
                <label class="form-label">SKU Supplier</label>
                <input type="text" name="sku_supplier" value="<?= esc($barang['sku_supplier']) ?>" class="form-control">
              </div>
              
              <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= esc($barang['deskripsi']) ?></textarea>
              </div>
              
              <!-- Dimensi & Berat -->
              <div class="row mb-3">
                <div class="col-md-3">
                  <label class="form-label">Berat (g)</label>
                  <input type="number" name="berat" value="<?= esc($barang['berat']) ?>" class="form-control">
                </div>
                <div class="col-md-3">
                  <label class="form-label">Panjang (cm)</label>
                  <input type="number" name="panjang" value="<?= esc($barang['panjang']) ?>" class="form-control">
                </div>
                <div class="col-md-3">
                  <label class="form-label">Lebar (cm)</label>
                  <input type="number" name="lebar" value="<?= esc($barang['lebar']) ?>" class="form-control">
                </div>
                <div class="col-md-3">
                  <label class="form-label">Tinggi (cm)</label>
                  <input type="number" name="tinggi" value="<?= esc($barang['tinggi']) ?>" class="form-control">
                </div>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Tags</label>
                <input type="text" name="tags" value="<?= esc($barang['tags']) ?>" class="form-control" placeholder="Pisahkan dengan koma">
              </div>

              <!-- Multi Photo Links Section for Master Items -->
              <div class="mb-3">
                <label class="form-label">
                  <i class="bi bi-images"></i> Link Foto Konten
                  <small class="text-muted">(dari Google Drive)</small>
                </label>
                <div id="photoLinksContainer">
                  <?php
                  $photoLinks = json_decode($barang['photo_links'] ?? '[]', true) ?: [];
                  if (empty($photoLinks)):
                  ?>
                    <div class="photo-link-item mb-2">
                      <div class="input-group">
                        <input type="url" name="photo_links[]" class="form-control photo-link"
                               placeholder="https://drive.google.com/file/d/.../view">
                        <button type="button" class="btn btn-outline-danger remove-link">
                          <i class="bi bi-x"></i>
                        </button>
                      </div>
                    </div>
                  <?php else: ?>
                    <?php foreach($photoLinks as $link): ?>
                      <div class="photo-link-item mb-2">
                        <div class="input-group">
                          <input type="url" name="photo_links[]" class="form-control photo-link"
                                 placeholder="https://drive.google.com/file/d/.../view"
                                 value="<?= esc($link) ?>">
                          <button type="button" class="btn btn-outline-danger remove-link">
                            <i class="bi bi-x"></i>
                          </button>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
                <div class="mt-2">
                  <button type="button" class="btn btn-sm btn-outline-secondary" id="addPhotoLink">
                    <i class="bi bi-plus"></i> Tambah Link Foto
                  </button>
                  <?php if (!empty($photoLinks)): ?>
                    <a href="<?= site_url('/inventarisasi/kreator/manage/' . $barang['id']) ?>"
                       class="btn btn-sm btn-outline-primary ms-2" target="_blank">
                      <i class="bi bi-images"></i> Kelola Foto di Kreator
                    </a>
                  <?php endif; ?>
                </div>
                <small class="text-muted">
                  Link foto dari Google Drive untuk keperluan content marketing.
                  Pastikan link dapat diakses publik.
                </small>
              </div>

            <?php elseif ($barang['jenis_barang'] === 'variasi'): ?>
            <!-- Barang Variasi -->
            <div class="alert alert-info">
              <i class="bi bi-info-circle"></i>
              <strong>Info:</strong> Barang variasi akan mengikuti data master untuk jenis dan beberapa field lainnya. Anda dapat mengubah kategori, warna, ukuran, harga, dan foto.
            </div>
            
            <div class="mb-3">
              <label class="form-label">Barang Master *</label>
              <div class="position-relative">
                <input type="text" 
                       id="masterSearch" 
                       class="form-control" 
                       placeholder="Ketik MSKU atau Nama Barang untuk mencari..." 
                       autocomplete="off"
                       value="<?php 
                         // Tentukan master yang benar berdasarkan MSKU atau parent_id
                         $correctMasterId = null;
                         $correctMasterText = '';
                         
                         // 1. Cek berdasarkan parent_id jika ada
                         if (!empty($barang['parent_id'])) {
                             $correctMasterId = $barang['parent_id'];
                         } else {
                             // 2. Cari master berdasarkan MSKU yang sama
                             foreach($masters as $master) {
                                 if ($master['msku'] === $barang['msku']) {
                                     $correctMasterId = $master['id'];
                                     break;
                                 }
                             }
                         }
                         
                         // Get master text for display
                         if ($correctMasterId) {
                             foreach($masters as $m) {
                                 if ($m['id'] == $correctMasterId) {
                                     $correctMasterText = $m['msku'] . ' - ' . esc($m['nama']);
                                     break;
                                 }
                             }
                         }
                         echo $correctMasterText;
                       ?>">
                <input type="hidden" name="parent_id" id="masterSelect" value="<?= $correctMasterId ?>" required>
                
                <!-- Dropdown hasil pencarian -->
                <div id="masterSearchResults" class="dropdown-menu w-100" style="max-height: 300px; overflow-y: auto; display: none;">
                  <div class="px-3 py-2 text-muted small">Ketik untuk mencari barang master...</div>
                </div>
              </div>
              
              <?php if ($correctMasterId): ?>
                <small class="text-success">
                  <i class="bi bi-check-circle"></i> 
                  Master otomatis dipilih berdasarkan MSKU: <?= $barang['msku'] ?>
                </small>
              <?php else: ?>
                <small class="text-warning">
                  <i class="bi bi-exclamation-triangle"></i> 
                  Master tidak ditemukan untuk MSKU: <?= $barang['msku'] ?>. Silakan pilih manual.
                </small>
              <?php endif; ?>
              
              <!-- Hidden data for masters -->
              <script>
                window.mastersData = <?= json_encode(array_map(function($m) {
                  return [
                    'id' => $m['id'],
                    'msku' => $m['msku'],
                    'nama' => $m['nama'],
                    'jenis_id' => $m['jenis_id']
                  ];
                }, $masters)) ?>;
              </script>
            </div>
            
            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label">MSKU (dari Master)</label>
                <input type="text" class="form-control bg-light" value="<?= esc($barang['msku']) ?>" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">SKU</label>
                <input type="text" name="sku" value="<?= esc($barang['sku']) ?>" class="form-control" required>
              </div>
            </div>
            
            <div class="row mb-3">
              <div class="col-md-4">
                <label class="form-label">Kategori</label>
                <select name="kategori_ids[]" class="form-select" multiple>
                  <?php foreach($kategori as $k): ?>
                    <option value="<?= $k['id'] ?>" <?= in_array($k['id'], $barang['selected_kategori_ids'] ?? []) ? 'selected' : '' ?>>
                      <?= esc($k['nama']) ?>
                    </option>
                  <?php endforeach ?>
                </select>
                <small class="text-muted">Tekan Ctrl (Windows) atau Cmd (Mac) untuk memilih multiple</small>
              </div>
              <div class="col-md-4">
                <label class="form-label">Warna</label>
                <select name="warna_id" class="form-select" id="warnaSelect">
                  <option value="">--Pilih Warna--</option>
                  <?php foreach($warna as $w): ?>
                    <option value="<?= $w['id'] ?>"
                            data-nama="<?= esc($w['nama']) ?>"
                            <?= $barang['warna_id']==$w['id']?'selected':'' ?>>
                      <?= esc($w['nama']) ?>
                    </option>
                  <?php endforeach ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Ukuran</label>
                <select name="ukuran_id" class="form-select" id="ukuranSelect">
                  <option value="">--Pilih Ukuran--</option>
                  <?php foreach($ukuran as $u): ?>
                    <option value="<?= $u['id'] ?>"
                            data-nama="<?= esc($u['nama']) ?>"
                            <?= $barang['ukuran_id']==$u['id']?'selected':'' ?>>
                      <?= esc($u['nama']) ?>
                    </option>
                  <?php endforeach ?>
                </select>
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Preview Nama Barang</label>
              <input type="text" id="namaPreview" class="form-control bg-light" readonly 
                    value="<?= esc($barang['nama']) ?>">
              <small class="text-muted">Nama akan terbentuk otomatis dari: Master + Warna + Ukuran</small>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Harga Jual *</label>
              <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" step="0.01" name="harga_jual" 
                      value="<?= esc($barang['harga_jual']) ?>" 
                      class="form-control" required min="0">
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Foto (URL)</label>
              <input type="url" name="foto" value="<?= esc($barang['foto']) ?>"
                    class="form-control" placeholder="https://example.com/foto.jpg">
              <?php if (!empty($barang['foto'])): ?>
                <div class="mt-2">
                  <img src="<?= esc($barang['foto']) ?>" alt="Preview" class="img-thumbnail" style="max-height: 100px;">
                </div>
              <?php endif; ?>
            </div>

            <!-- Multi Photo Links Section for Variasi Items -->
            <div class="mb-3">
              <label class="form-label">
                <i class="bi bi-images"></i> Link Foto Konten
                <small class="text-muted">(dari Google Drive)</small>
              </label>
              <div id="photoLinksContainer">
                <?php
                $photoLinks = json_decode($barang['photo_links'] ?? '[]', true) ?: [];
                if (empty($photoLinks)):
                ?>
                  <div class="photo-link-item mb-2">
                    <div class="input-group">
                      <input type="url" name="photo_links[]" class="form-control photo-link"
                             placeholder="https://drive.google.com/file/d/.../view">
                      <button type="button" class="btn btn-outline-danger remove-link">
                        <i class="bi bi-x"></i>
                      </button>
                    </div>
                  </div>
                <?php else: ?>
                  <?php foreach($photoLinks as $link): ?>
                    <div class="photo-link-item mb-2">
                      <div class="input-group">
                        <input type="url" name="photo_links[]" class="form-control photo-link"
                               placeholder="https://drive.google.com/file/d/.../view"
                               value="<?= esc($link) ?>">
                        <button type="button" class="btn btn-outline-danger remove-link">
                          <i class="bi bi-x"></i>
                        </button>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
              <div class="mt-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="addPhotoLink">
                  <i class="bi bi-plus"></i> Tambah Link Foto
                </button>
                <?php if (!empty($photoLinks)): ?>
                  <a href="<?= site_url('/inventarisasi/kreator/manage/' . $barang['id']) ?>"
                     class="btn btn-sm btn-outline-primary ms-2" target="_blank">
                    <i class="bi bi-images"></i> Kelola Foto di Kreator
                  </a>
                <?php endif; ?>
              </div>
              <small class="text-muted">
                Link foto dari Google Drive untuk keperluan content marketing.
                Pastikan link dapat diakses publik.
              </small>
            </div>

            <?php else: ?>
              <!-- Barang Single -->
              <div class="row mb-3">
                <div class="col-md-6">
                  <label class="form-label">MSKU</label>
                  <input type="text" class="form-control bg-light" value="<?= esc($barang['msku']) ?>" readonly>
                </div>
                <div class="col-md-6">
                  <label class="form-label">SKU</label>
                  <input type="text" name="sku" value="<?= esc($barang['sku']) ?>" class="form-control" required>
                </div>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Nama Barang *</label>
                <input type="text" name="nama" value="<?= esc($barang['nama']) ?>" 
                       class="form-control" id="namaSingle" required>
              </div>
              
              <div class="row mb-3">
                <div class="col-md-4">
                  <label class="form-label">Kategori *</label>
                  <select name="kategori_ids[]" class="form-select" multiple required>
                    <?php foreach($kategori as $k): ?>
                      <option value="<?= $k['id'] ?>" <?= in_array($k['id'], $barang['selected_kategori_ids'] ?? []) ? 'selected' : '' ?>>
                        <?= esc($k['nama']) ?>
                      </option>
                    <?php endforeach ?>
                  </select>
                  <small class="text-muted">Tekan Ctrl (Windows) atau Cmd (Mac) untuk memilih multiple</small>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Jenis *</label>
                  <select name="jenis_id" class="form-select" required>
                    <?php foreach($jenis as $j): ?>
                      <option value="<?= $j['id'] ?>" <?= $barang['jenis_id']==$j['id']?'selected':'' ?>>
                        <?= esc($j['nama']) ?>
                      </option>
                    <?php endforeach ?>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Supplier</label>
                  <select name="supplier_id" class="form-select">
                    <option value="">--Pilih--</option>
                    <?php foreach($supplier as $s): ?>
                      <option value="<?= $s['id'] ?>" <?= $barang['supplier_id']==$s['id']?'selected':'' ?>>
                        <?= esc($s['nama']) ?>
                      </option>
                    <?php endforeach ?>
                  </select>
                </div>
              </div>
              
              <div class="row mb-3">
                <div class="col-md-6">
                  <label class="form-label">Warna</label>
                  <select name="warna_id" class="form-select" id="warnaSingle">
                    <option value="">--Pilih--</option>
                    <?php foreach($warna as $w): ?>
                      <option value="<?= $w['id'] ?>" data-nama="<?= esc($w['nama']) ?>"
                              <?= $barang['warna_id']==$w['id']?'selected':'' ?>>
                        <?= esc($w['nama']) ?>
                      </option>
                    <?php endforeach ?>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Ukuran</label>
                  <select name="ukuran_id" class="form-select" id="ukuranSingle">
                    <option value="">--Pilih--</option>
                    <?php foreach($ukuran as $u): ?>
                      <option value="<?= $u['id'] ?>" data-nama="<?= esc($u['nama']) ?>"
                              <?= $barang['ukuran_id']==$u['id']?'selected':'' ?>>
                        <?= esc($u['nama']) ?>
                      </option>
                    <?php endforeach ?>
                  </select>
                </div>
              </div>
              
              <!-- Fields lainnya untuk single sama seperti master -->
              <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= esc($barang['deskripsi']) ?></textarea>
              </div>
              
              <div class="row mb-3">
                <div class="col-md-3">
                  <label class="form-label">Berat (g)</label>
                  <input type="number" name="berat" value="<?= esc($barang['berat']) ?>" class="form-control">
                </div>
                <div class="col-md-3">
                  <label class="form-label">Panjang (cm)</label>
                  <input type="number" name="panjang" value="<?= esc($barang['panjang']) ?>" class="form-control">
                </div>
                <div class="col-md-3">
                  <label class="form-label">Lebar (cm)</label>
                  <input type="number" name="lebar" value="<?= esc($barang['lebar']) ?>" class="form-control">
                </div>
                <div class="col-md-3">
                  <label class="form-label">Tinggi (cm)</label>
                  <input type="number" name="tinggi" value="<?= esc($barang['tinggi']) ?>" class="form-control">
                </div>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Tags</label>
                <input type="text" name="tags" value="<?= esc($barang['tags']) ?>" class="form-control">
              </div>
              
              <div class="mb-3">
                <label class="form-label">Harga Jual *</label>
                <div class="input-group">
                  <span class="input-group-text">Rp</span>
                  <input type="number" step="0.01" name="harga_jual" 
                         value="<?= esc($barang['harga_jual']) ?>" 
                         class="form-control" required min="0">
                </div>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Foto (URL)</label>
                <input type="url" name="foto" value="<?= esc($barang['foto']) ?>" class="form-control">
                <?php if (!empty($barang['foto'])): ?>
                  <div class="mt-2">
                    <img src="<?= esc($barang['foto']) ?>" alt="Preview" class="img-thumbnail" style="max-height: 100px;">
                  </div>
                <?php endif; ?>
              </div>

              <!-- Multi Photo Links Section for Single Items -->
              <div class="mb-3">
                <label class="form-label">
                  <i class="bi bi-images"></i> Link Foto Konten
                  <small class="text-muted">(dari Google Drive)</small>
                </label>
                <div id="photoLinksContainer">
                  <?php
                  $photoLinks = json_decode($barang['photo_links'] ?? '[]', true) ?: [];
                  if (empty($photoLinks)):
                  ?>
                    <div class="photo-link-item mb-2">
                      <div class="input-group">
                        <input type="url" name="photo_links[]" class="form-control photo-link"
                               placeholder="https://drive.google.com/file/d/.../view">
                        <button type="button" class="btn btn-outline-danger remove-link">
                          <i class="bi bi-x"></i>
                        </button>
                      </div>
                    </div>
                  <?php else: ?>
                    <?php foreach($photoLinks as $link): ?>
                      <div class="photo-link-item mb-2">
                        <div class="input-group">
                          <input type="url" name="photo_links[]" class="form-control photo-link"
                                 placeholder="https://drive.google.com/file/d/.../view"
                                 value="<?= esc($link) ?>">
                          <button type="button" class="btn btn-outline-danger remove-link">
                            <i class="bi bi-x"></i>
                          </button>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
                <div class="mt-2">
                  <button type="button" class="btn btn-sm btn-outline-secondary" id="addPhotoLink">
                    <i class="bi bi-plus"></i> Tambah Link Foto
                  </button>
                  <?php if (!empty($photoLinks)): ?>
                    <a href="<?= site_url('/inventarisasi/kreator/manage/' . $barang['id']) ?>"
                       class="btn btn-sm btn-outline-primary ms-2" target="_blank">
                      <i class="bi bi-images"></i> Kelola Foto di Kreator
                    </a>
                  <?php endif; ?>
                </div>
                <small class="text-muted">
                  Link foto dari Google Drive untuk keperluan content marketing.
                  Pastikan link dapat diakses publik.
                </small>
              </div>
            <?php endif; ?>

            <!-- Submit buttons -->
            <div class="d-flex justify-content-between pt-3 border-top">
              <a href="<?= site_url('inventarisasi/barang') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
              </a>
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Update Barang
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Master Search Functionality
    const masterSearchInput = document.getElementById('masterSearch');
    const masterSelectHidden = document.getElementById('masterSelect');
    const masterResultsDiv = document.getElementById('masterSearchResults');
    
    if (masterSearchInput && masterSelectHidden && masterResultsDiv) {
        // Show dropdown on focus
        masterSearchInput.addEventListener('focus', function() {
            if (window.mastersData && window.mastersData.length > 0) {
                masterResultsDiv.style.display = 'block';
                if (this.value.trim() === '') {
                    showAllMasters();
                }
            }
        });
        
        // Search on input
        masterSearchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            
            if (searchTerm === '') {
                showAllMasters();
                return;
            }
            
            const filtered = window.mastersData.filter(master => {
                return master.msku.toLowerCase().includes(searchTerm) ||
                       master.nama.toLowerCase().includes(searchTerm);
            });
            
            displayMasterResults(filtered);
        });
        
        // Hide dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!masterSearchInput.contains(e.target) && !masterResultsDiv.contains(e.target)) {
                masterResultsDiv.style.display = 'none';
            }
        });
        
        function showAllMasters() {
            displayMasterResults(window.mastersData);
        }
        
        function displayMasterResults(masters) {
            if (masters.length === 0) {
                masterResultsDiv.innerHTML = '<div class="px-3 py-2 text-muted small">Tidak ada hasil</div>';
                masterResultsDiv.style.display = 'block';
                return;
            }
            
            let html = '';
            masters.forEach(master => {
                html += `<button type="button" class="dropdown-item master-option" 
                                data-id="${master.id}" 
                                data-nama="${escapeHtml(master.nama)}"
                                data-jenis-id="${master.jenis_id}">
                          <strong>${master.msku}</strong> - ${escapeHtml(master.nama)}
                         </button>`;
            });
            
            masterResultsDiv.innerHTML = html;
            masterResultsDiv.style.display = 'block';
            
            // Add click handlers
            masterResultsDiv.querySelectorAll('.master-option').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const nama = this.dataset.nama;
                    const msku = this.textContent.split(' - ')[0].trim();
                    
                    masterSelectHidden.value = id;
                    masterSelectHidden.dataset.jenisId = this.dataset.jenisId;
                    masterSelectHidden.dataset.nama = nama;
                    masterSearchInput.value = `${msku} - ${nama}`;
                    masterResultsDiv.style.display = 'none';
                    
                    // Update MSKU otomatis dari master yang dipilih
                    updateMskuFromMaster(id);
                    
                    // Load ukuran and update preview
                    loadUkuranByMaster();
                    updateNamaPreview();
                });
            });
        }
        
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, m => map[m]);
        }
    }
    
    // Function untuk update MSKU dari master yang dipilih
    function updateMskuFromMaster(masterId) {
        if (!masterId) return;
        
        // Fetch info master dari server
        fetch(`<?= site_url('inventarisasi/barang/getMasterInfo') ?>/${masterId}`)
            .then(response => response.json())
            .then(result => {
                if (result.success && result.data) {
                    // Update field MSKU
                    const mskuInput = document.querySelector('input[name="msku"]');
                    if (mskuInput) {
                        mskuInput.value = result.data.msku || '';
                        // Show visual feedback
                        mskuInput.classList.add('border-success');
                        setTimeout(() => {
                            mskuInput.classList.remove('border-success');
                        }, 1000);
                    }
                }
            })
            .catch(error => {
                console.error('Error fetching master info:', error);
            });
    }
    
    // Function untuk update nama preview pada variasi
    function updateNamaPreview() {
        const masterSelect = document.getElementById('masterSelect');
        const warnaSelect = document.getElementById('warnaSelect');
        const ukuranSelect = document.getElementById('ukuranSelect');
        const namaPreview = document.getElementById('namaPreview');
        
        if (!namaPreview) return; // Skip jika bukan variasi
        
        let masterNama = '';
        let warnaNama = '';
        let ukuranNama = '';
        
        // Get master name (from hidden input's data attribute)
        if (masterSelect && masterSelect.dataset.nama) {
            masterNama = masterSelect.dataset.nama || '';
        }
        
        // Get warna name
        if (warnaSelect && warnaSelect.value && warnaSelect.selectedOptions.length > 0) {
            warnaNama = warnaSelect.selectedOptions[0].dataset.nama || '';
        }
        
        // Get ukuran name
        if (ukuranSelect && ukuranSelect.value && ukuranSelect.selectedOptions.length > 0) {
            ukuranNama = ukuranSelect.selectedOptions[0].dataset.nama || '';
        }
        
        // Build nama
        let namaLengkap = masterNama;
        if (warnaNama) namaLengkap += ' ' + warnaNama;
        if (ukuranNama) namaLengkap += ' ' + ukuranNama;
        
        namaPreview.value = namaLengkap.trim();
    }
    
    // Auto-load ukuran berdasarkan master yang dipilih
    function loadUkuranByMaster() {
        const masterSelect = document.getElementById('masterSelect');
        const ukuranSelect = document.getElementById('ukuranSelect');
        
        if (!masterSelect || !ukuranSelect) return;
        
        const selectedMaster = masterSelect.value;
        if (!selectedMaster) return;
        
        // Get jenis_id from hidden input's data attribute
        const jenisId = masterSelect.dataset.jenisId;
        
        if (jenisId) {
            // Load ukuran berdasarkan jenis_id
            fetch(`<?= site_url('inventarisasi/barang/ukuran') ?>/${jenisId}`)
                .then(response => response.json())
                .then(data => {
                    // Simpan nilai ukuran yang sudah dipilih
                    const currentValue = ukuranSelect.value;
                    
                    // Clear options
                    ukuranSelect.innerHTML = '<option value="">--Pilih Ukuran--</option>';
                    
                    // Add new options
                    data.forEach(ukuran => {
                        const option = document.createElement('option');
                        option.value = ukuran.id;
                        option.textContent = ukuran.nama;
                        option.dataset.nama = ukuran.nama;
                        
                        // Restore selection jika ada
                        if (ukuran.id == currentValue) {
                            option.selected = true;
                        }
                        
                        ukuranSelect.appendChild(option);
                    });
                    
                    updateNamaPreview();
                })
                .catch(error => {
                    console.error('Error loading ukuran:', error);
                });
        }
    }
    
    // Event listeners untuk variasi
    const masterSelect = document.getElementById('masterSelect');
    const warnaSelect = document.getElementById('warnaSelect');
    const ukuranSelect = document.getElementById('ukuranSelect');
    
    if (masterSelect) {
        masterSelect.addEventListener('change', function() {
            loadUkuranByMaster();
            updateNamaPreview();
        });
    }
    
    if (warnaSelect) warnaSelect.addEventListener('change', updateNamaPreview);
    if (ukuranSelect) ukuranSelect.addEventListener('change', updateNamaPreview);
    
    // Inisialisasi preview nama saat load
    updateNamaPreview();
    

    // Helper function to convert Google Drive link to direct image link
    function convertGoogleDriveLink(url) {
        if (!url) return url;

        // Use original Google Drive sharing link directly
        return url;
    }

    // Function to handle image loading errors
    function handleImageError(img) {
        img.style.display = 'none';
        const placeholder = document.createElement('div');
        placeholder.className = 'd-flex align-items-center justify-content-center bg-light text-muted';
        placeholder.style.width = img.style.width || '100px';
        placeholder.style.height = img.style.height || '100px';
        placeholder.innerHTML = '<i class="bi bi-image" style="font-size: 2rem;"></i><br><small>Gagal memuat</small>';
        img.parentNode.replaceChild(placeholder, img);
    }

    // Photo Links Management
    function addPhotoLinkField(value = '') {
        const container = document.getElementById('photoLinksContainer');
        if (!container) return; // Skip if container doesn't exist

        const div = document.createElement('div');
        div.className = 'photo-link-item mb-2';
        div.innerHTML = `
            <div class="input-group">
                <input type="url" name="photo_links[]" class="form-control photo-link"
                       placeholder="https://drive.google.com/file/d/.../view" value="${value}">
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

    // Add Photo Link button
    const addPhotoLinkBtn = document.getElementById('addPhotoLink');
    if (addPhotoLinkBtn) {
        addPhotoLinkBtn.addEventListener('click', function() {
            addPhotoLinkField();
        });
    }

    // Remove link functionality for existing items
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-link')) {
            e.target.closest('.photo-link-item').remove();
        }
    });

    // Form validation
    document.getElementById('editForm').addEventListener('submit', function(e) {
        const jenisBarangInput = document.querySelector('input[name="jenis_barang"]');
        if (!jenisBarangInput) return; // Skip if jenis_barang input not found

        const jenisBarang = jenisBarangInput.value;

        if (jenisBarang === 'variasi') {
            const parentId = document.querySelector('select[name="parent_id"]').value;
            if (!parentId) {
                e.preventDefault();
                Swal.fire('Error', 'Harap pilih barang master', 'error');
                return false;
            }
        }

        // Show loading
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
    });
});
</script>

<?= $this->endSection() ?>