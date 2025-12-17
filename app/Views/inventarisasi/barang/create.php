<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<style>
#masterSearchResults,
#warnaDropdown,
#ukuranDropdown,
#jenisDropdownMaster,
#supplierDropdownMaster,
#jenisDropdownSingle,
#supplierDropdownSingle,
#warnaDropdownSingle,
#ukuranDropdownSingle {
  position: absolute;
  z-index: 1000;
  top: 100%;
  left: 0;
  right: 0;
  margin-top: 2px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  border: 1px solid #dee2e6;
  background: white;
  border-radius: 0.25rem;
}

#masterSearchResults .dropdown-item,
#warnaDropdown .dropdown-item,
#ukuranDropdown .dropdown-item,
#jenisDropdownMaster .dropdown-item,
#supplierDropdownMaster .dropdown-item,
#jenisDropdownSingle .dropdown-item,
#supplierDropdownSingle .dropdown-item,
#warnaDropdownSingle .dropdown-item,
#ukuranDropdownSingle .dropdown-item {
  cursor: pointer;
  padding: 0.5rem 1rem;
  border: none;
  width: 100%;
  text-align: left;
  background: white;
  transition: background-color 0.15s ease-in-out;
}

#masterSearchResults .dropdown-item:hover,
#warnaDropdown .dropdown-item:hover,
#ukuranDropdown .dropdown-item:hover,
#jenisDropdownMaster .dropdown-item:hover,
#supplierDropdownMaster .dropdown-item:hover,
#jenisDropdownSingle .dropdown-item:hover,
#supplierDropdownSingle .dropdown-item:hover,
#warnaDropdownSingle .dropdown-item:hover,
#ukuranDropdownSingle .dropdown-item:hover {
  background-color: #e7f1ff;
  color: #0d6efd;
}

#masterSearchResults .dropdown-item strong {
  color: #0d6efd;
}

#masterSearch,
#warnaSearch,
#ukuranSearch,
#jenisSearchMaster,
#supplierSearchMaster,
#jenisSearchSingle,
#supplierSearchSingle,
#warnaSearchSingle,
#ukuranSearchSingle {
  padding-right: 2.5rem;
  cursor: text;
}

#masterSearch:focus,
#warnaSearch:focus,
#ukuranSearch:focus,
#jenisSearchMaster:focus,
#supplierSearchMaster:focus,
#jenisSearchSingle:focus,
#supplierSearchSingle:focus,
#warnaSearchSingle:focus,
#ukuranSearchSingle:focus {
  border-color: #86b7fe;
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Tambah Barang</h4>
  <a href="<?= site_url('inventarisasi/barang') ?>" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<ul class="nav nav-tabs mb-3" id="barangTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="master-tab" data-bs-toggle="tab" data-bs-target="#master" type="button" role="tab">
      Barang Master
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="variasi-tab" data-bs-toggle="tab" data-bs-target="#variasi" type="button" role="tab">
      Barang Variasi
      <span class="badge bg-primary ms-1 d-none" id="variasi-badge">Baru</span>
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="single-tab" data-bs-toggle="tab" data-bs-target="#single" type="button" role="tab">
      Barang Single
    </button>
  </li>
</ul>

<div class="tab-content">
  <!-- MASTER -->
  <div class="tab-pane fade show active" id="master" role="tabpanel">
    <form id="masterForm">
      <?= csrf_field() ?>
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">MSKU</label>
          <input type="text" name="msku" class="form-control" value="<?= $msku ?? '' ?>" readonly>
        </div>
        <div class="col-md-6">
          <label class="form-label">SKU</label>
          <input type="text" name="sku" class="form-control" value="<?= $msku ?? '' ?>" readonly>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="row mb-3">
        <div class="col-md-4">
          <label class="form-label">Kategori <span class="text-danger">*</span></label>
          <select name="kategori_ids[]" class="form-select" multiple required>
            <?php foreach($kategori as $k): ?>
              <option value="<?= $k['id'] ?>"><?= esc($k['nama']) ?></option>
            <?php endforeach ?>
          </select>
          <small class="text-muted">Tekan Ctrl (Windows) atau Cmd (Mac) untuk memilih multiple</small>
        </div>
        <div class="col-md-4">
          <label class="form-label">Jenis <span class="text-danger">*</span></label>
          <div class="position-relative">
            <input type="text" 
                   id="jenisSearchMaster" 
                   class="form-control" 
                   placeholder="Pilih atau cari jenis..." 
                   autocomplete="off"
                   required>
            <input type="hidden" name="jenis_id" id="jenis_select_master" required>
            
            <!-- Dropdown jenis -->
            <div id="jenisDropdownMaster" class="dropdown-menu w-100" style="max-height: 250px; overflow-y: auto; display: none;">
              <?php foreach($jenis as $j): ?>
              <button type="button" class="dropdown-item jenis-option-master" data-id="<?= $j['id'] ?>" data-nama="<?= esc($j['nama']) ?>">
                <?= esc($j['nama']) ?>
              </button>
              <?php endforeach ?>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Supplier <span class="text-danger">*</span></label>
          <div class="position-relative">
            <input type="text" 
                   id="supplierSearchMaster" 
                   class="form-control" 
                   placeholder="Pilih atau cari supplier..." 
                   autocomplete="off"
                   required>
            <input type="hidden" name="supplier_id" id="supplier_select_master" required>
            
            <!-- Dropdown supplier -->
            <div id="supplierDropdownMaster" class="dropdown-menu w-100" style="max-height: 250px; overflow-y: auto; display: none;">
              <button type="button" class="dropdown-item supplier-option-master" data-id="" data-nama="(Tidak ada supplier)">
                <em class="text-muted">-- Tidak pilih supplier --</em>
              </button>
              <?php foreach($supplier as $s): ?>
              <button type="button" class="dropdown-item supplier-option-master" data-id="<?= $s['id'] ?>" data-nama="<?= esc($s['nama']) ?>">
                <?= esc($s['nama']) ?>
              </button>
              <?php endforeach ?>
            </div>
          </div>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">SKU Supplier <span class="text-danger">*</span></label>
        <input type="text" name="sku_supplier" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control"></textarea>
      </div>
      <div class="row mb-3">
        <div class="col"><label class="form-label">Berat (g)</label><input type="number" name="berat" class="form-control" value="500"></div>
        <div class="col"><label class="form-label">Panjang (cm)</label><input type="number" name="panjang" class="form-control" value="40"></div>
        <div class="col"><label class="form-label">Lebar (cm)</label><input type="number" name="lebar" class="form-control" value="30"></div>
        <div class="col"><label class="form-label">Tinggi (cm)</label><input type="number" name="tinggi" class="form-control" value="10"></div>
      </div>
      <div class="mb-3">
        <label class="form-label">Tags (pisahkan dengan koma)</label>
        <input type="text" name="tags" class="form-control" placeholder="contoh: fashion, kaos, cotton">
      </div>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> Simpan Master
      </button>
      <button type="reset" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-clockwise"></i> Reset
      </button>
    </form>
  </div>

  <!-- VARIASI -->
  <div class="tab-pane fade" id="variasi" role="tabpanel">
    <!-- Info Master yang dipilih -->
    <div class="alert alert-info d-none" id="masterInfo">
      <strong>Master yang dipilih:</strong> <span id="masterInfoText"></span>
    </div>
    
    <!-- List variasi yang sudah ditambahkan -->
    <div id="variasiList" class="mb-3"></div>
    
    <form id="variasiForm">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Pilih Barang Master *</label>
        <div class="position-relative">
          <input type="text" 
                 id="masterSearch" 
                 class="form-control" 
                 placeholder="Ketik MSKU atau Nama Barang untuk mencari..." 
                 autocomplete="off">
          <input type="hidden" name="parent_id" id="parent_select" required>
          
          <!-- Dropdown hasil pencarian -->
          <div id="masterSearchResults" class="dropdown-menu w-100" style="max-height: 300px; overflow-y: auto; display: none;">
            <div class="px-3 py-2 text-muted small">Ketik untuk mencari barang master...</div>
          </div>
        </div>
        <small class="text-muted">Cari berdasarkan MSKU atau nama barang</small>
      </div>
      <div class="mb-3">
        <label class="form-label">SKU (Auto Generate)</label>
        <input type="text" name="sku" class="form-control" readonly>
      </div>
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Warna</label>
          <div class="position-relative">
            <input type="text" 
                   id="warnaSearch" 
                   class="form-control" 
                   placeholder="Pilih atau cari warna..." 
                   autocomplete="off">
            <input type="hidden" name="warna_id" id="warna_select">
            
            <!-- Dropdown warna -->
            <div id="warnaDropdown" class="dropdown-menu w-100" style="max-height: 250px; overflow-y: auto; display: none;">
              <button type="button" class="dropdown-item warna-option" data-id="" data-nama="(Tidak ada warna)">
                <em class="text-muted">-- Tidak pilih warna --</em>
              </button>
              <?php foreach($warna as $w): ?>
              <button type="button" class="dropdown-item warna-option" data-id="<?= $w['id'] ?>" data-nama="<?= esc($w['nama']) ?>">
                <?= esc($w['nama']) ?>
              </button>
              <?php endforeach ?>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <label class="form-label">Ukuran</label>
          <div class="position-relative">
            <input type="text" 
                   id="ukuranSearch" 
                   class="form-control" 
                   placeholder="Pilih atau cari ukuran..." 
                   autocomplete="off">
            <input type="hidden" name="ukuran_id" id="ukuran_select">
            
            <!-- Dropdown ukuran -->
            <div id="ukuranDropdown" class="dropdown-menu w-100" style="max-height: 250px; overflow-y: auto; display: none;">
              <div class="px-3 py-2 text-muted small">Pilih barang master terlebih dahulu</div>
            </div>
          </div>
          <small class="text-muted">Ukuran akan dimuat sesuai jenis yang dipilih di Master</small>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Nama Barang (Preview)</label>
        <input type="text" name="nama" class="form-control" readonly>
        <small class="text-muted">Nama akan terbentuk otomatis dari: Nama Master + Warna + Ukuran</small>
      </div>
      <div class="mb-3">
        <label class="form-label">Harga Jual *</label>
        <div class="input-group">
          <span class="input-group-text">Rp</span>
          <input type="number" name="harga_jual" class="form-control" step="0.01" required min="0" placeholder="0">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Foto (URL)</label>
        <input type="url" name="foto" class="form-control" placeholder="https://example.com/foto.jpg">
      </div>
      <button type="submit" class="btn btn-success">
        <i class="bi bi-save"></i> Simpan Variasi
      </button>
      <button type="button" class="btn btn-outline-secondary" onclick="resetVariasiForm()">
        <i class="bi bi-arrow-clockwise"></i> Reset
      </button>
    </form>
  </div>

  <!-- SINGLE -->
  <div class="tab-pane fade" id="single" role="tabpanel">
    <form id="singleForm">
      <?= csrf_field() ?>
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">MSKU</label>
          <input type="text" name="msku" class="form-control" value="<?= $msku ?? '' ?>" readonly>
        </div>
        <div class="col-md-6">
          <label class="form-label">SKU</label>
          <input type="text" name="sku" class="form-control" value="<?= $msku ?? '' ?>" readonly>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
        <input type="text" name="nama" id="nama_single" class="form-control" required>
      </div>
      <div class="row mb-3">
        <div class="col-md-4">
          <label class="form-label">Kategori <span class="text-danger">*</span></label>
          <select name="kategori_ids[]" class="form-select" multiple required>
            <?php foreach($kategori as $k): ?>
              <option value="<?= $k['id'] ?>"><?= esc($k['nama']) ?></option>
            <?php endforeach ?>
          </select>
          <small class="text-muted">Tekan Ctrl (Windows) atau Cmd (Mac) untuk memilih multiple</small>
        </div>
        <div class="col-md-4">
          <label class="form-label">Jenis <span class="text-danger">*</span></label>
          <div class="position-relative">
            <input type="text" 
                   id="jenisSearchSingle" 
                   class="form-control" 
                   placeholder="Pilih atau cari jenis..." 
                   autocomplete="off"
                   required>
            <input type="hidden" name="jenis_id" id="jenis_select_single" required>
            
            <!-- Dropdown jenis -->
            <div id="jenisDropdownSingle" class="dropdown-menu w-100" style="max-height: 250px; overflow-y: auto; display: none;">
              <?php foreach($jenis as $j): ?>
              <button type="button" class="dropdown-item jenis-option-single" data-id="<?= $j['id'] ?>" data-nama="<?= esc($j['nama']) ?>">
                <?= esc($j['nama']) ?>
              </button>
              <?php endforeach ?>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Supplier</label>
          <div class="position-relative">
            <input type="text" 
                   id="supplierSearchSingle" 
                   class="form-control" 
                   placeholder="Pilih atau cari supplier..." 
                   autocomplete="off">
            <input type="hidden" name="supplier_id" id="supplier_select_single">
            
            <!-- Dropdown supplier -->
            <div id="supplierDropdownSingle" class="dropdown-menu w-100" style="max-height: 250px; overflow-y: auto; display: none;">
              <button type="button" class="dropdown-item supplier-option-single" data-id="" data-nama="(Tidak ada supplier)">
                <em class="text-muted">-- Tidak pilih supplier --</em>
              </button>
              <?php foreach($supplier as $s): ?>
              <button type="button" class="dropdown-item supplier-option-single" data-id="<?= $s['id'] ?>" data-nama="<?= esc($s['nama']) ?>">
                <?= esc($s['nama']) ?>
              </button>
              <?php endforeach ?>
            </div>
          </div>
        </div>
      </div>
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Warna</label>
          <div class="position-relative">
            <input type="text" 
                   id="warnaSearchSingle" 
                   class="form-control" 
                   placeholder="Pilih atau cari warna..." 
                   autocomplete="off">
            <input type="hidden" name="warna_id" id="warna_select_single">
            
            <!-- Dropdown warna -->
            <div id="warnaDropdownSingle" class="dropdown-menu w-100" style="max-height: 250px; overflow-y: auto; display: none;">
              <button type="button" class="dropdown-item warna-option-single" data-id="" data-nama="(Tidak ada warna)">
                <em class="text-muted">-- Tidak pilih warna --</em>
              </button>
              <?php foreach($warna as $w): ?>
              <button type="button" class="dropdown-item warna-option-single" data-id="<?= $w['id'] ?>" data-nama="<?= esc($w['nama']) ?>">
                <?= esc($w['nama']) ?>
              </button>
              <?php endforeach ?>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <label class="form-label">Ukuran</label>
          <div class="position-relative">
            <input type="text" 
                   id="ukuranSearchSingle" 
                   class="form-control" 
                   placeholder="Pilih atau cari ukuran..." 
                   autocomplete="off">
            <input type="hidden" name="ukuran_id" id="ukuran_select_single">
            
            <!-- Dropdown ukuran -->
            <div id="ukuranDropdownSingle" class="dropdown-menu w-100" style="max-height: 250px; overflow-y: auto; display: none;">
              <div class="px-3 py-2 text-muted small">Pilih jenis terlebih dahulu</div>
            </div>
          </div>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Nama dengan Variasi (Preview)</label>
        <input type="text" name="nama_prefix" id="nama_prefix" class="form-control" readonly>
        <small class="text-muted">Preview nama dengan warna dan ukuran</small>
      </div>
      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control"></textarea>
      </div>
      <div class="row mb-3">
        <div class="col"><label class="form-label">Berat (g)</label><input type="number" name="berat" class="form-control" value="500"></div>
        <div class="col"><label class="form-label">Panjang (cm)</label><input type="number" name="panjang" class="form-control" value="40"></div>
        <div class="col"><label class="form-label">Lebar (cm)</label><input type="number" name="lebar" class="form-control" value="30"></div>
        <div class="col"><label class="form-label">Tinggi (cm)</label><input type="number" name="tinggi" class="form-control" value="10"></div>
      </div>
      <div class="mb-3">
        <label class="form-label">Tags</label>
        <input type="text" name="tags" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Harga Jual *</label>
        <div class="input-group">
          <span class="input-group-text">Rp</span>
          <input type="number" name="harga_jual" class="form-control" step="0.01" required min="0" placeholder="0">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Foto (URL)</label>
        <input type="url" name="foto" class="form-control" placeholder="https://example.com/foto.jpg">
      </div>
      <button type="submit" class="btn btn-info">
        <i class="bi bi-save"></i> Simpan Single
      </button>
      <button type="reset" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-clockwise"></i> Reset
      </button>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  
  // Data untuk menyimpan master yang baru dibuat dan variasi yang sudah ditambahkan
  let lastCreatedMaster = null;
  let addedVariations = [];

  // ====== JENIS DROPDOWN (MASTER FORM) ======
  const jenisSearchMaster = document.getElementById('jenisSearchMaster');
  const jenisSelectMaster = document.getElementById('jenis_select_master');
  const jenisDropdownMaster = document.getElementById('jenisDropdownMaster');
  let selectedJenisMaster = null;
  
  jenisSearchMaster?.addEventListener('focus', function() {
    filterJenisOptionsMaster('');
    jenisDropdownMaster.style.display = 'block';
  });
  
  jenisSearchMaster?.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    filterJenisOptionsMaster(query);
  });
  
  function filterJenisOptionsMaster(query) {
    const allOptions = jenisDropdownMaster.querySelectorAll('.jenis-option-master');
    let hasVisible = false;
    
    allOptions.forEach(opt => {
      const nama = opt.dataset.nama.toLowerCase();
      if (nama.includes(query) || query === '') {
        opt.style.display = 'block';
        hasVisible = true;
      } else {
        opt.style.display = 'none';
      }
    });
    
    if (!hasVisible) {
      jenisDropdownMaster.innerHTML = '<div class="px-3 py-2 text-muted">Tidak ada jenis yang cocok</div>';
    }
    jenisDropdownMaster.style.display = 'block';
  }
  
  jenisDropdownMaster?.querySelectorAll('.jenis-option-master').forEach(btn => {
    btn.addEventListener('click', function() {
      selectJenisMaster({
        id: this.dataset.id,
        nama: this.dataset.nama
      });
    });
  });
  
  function selectJenisMaster(jenis) {
    selectedJenisMaster = jenis;
    jenisSelectMaster.value = jenis.id;
    jenisSearchMaster.value = jenis.nama;
    jenisDropdownMaster.style.display = 'none';
  }
  
  // ====== SUPPLIER DROPDOWN (MASTER FORM) ======
  const supplierSearchMaster = document.getElementById('supplierSearchMaster');
  const supplierSelectMaster = document.getElementById('supplier_select_master');
  const supplierDropdownMaster = document.getElementById('supplierDropdownMaster');
  let selectedSupplierMaster = null;
  
  supplierSearchMaster?.addEventListener('focus', function() {
    filterSupplierOptionsMaster('');
    supplierDropdownMaster.style.display = 'block';
  });
  
  supplierSearchMaster?.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    filterSupplierOptionsMaster(query);
  });
  
  function filterSupplierOptionsMaster(query) {
    const allOptions = supplierDropdownMaster.querySelectorAll('.supplier-option-master');
    let hasVisible = false;
    
    allOptions.forEach(opt => {
      const nama = opt.dataset.nama.toLowerCase();
      if (nama.includes(query) || query === '') {
        opt.style.display = 'block';
        hasVisible = true;
      } else {
        opt.style.display = 'none';
      }
    });
    
    if (!hasVisible) {
      supplierDropdownMaster.innerHTML = '<div class="px-3 py-2 text-muted">Tidak ada supplier yang cocok</div>';
    }
    supplierDropdownMaster.style.display = 'block';
  }
  
  supplierDropdownMaster?.querySelectorAll('.supplier-option-master').forEach(btn => {
    btn.addEventListener('click', function() {
      selectSupplierMaster({
        id: this.dataset.id,
        nama: this.dataset.nama
      });
    });
  });
  
  function selectSupplierMaster(supplier) {
    selectedSupplierMaster = supplier;
    supplierSelectMaster.value = supplier.id;
    supplierSearchMaster.value = supplier.nama;
    supplierDropdownMaster.style.display = 'none';
  }
  
  // Close dropdowns when clicking outside (Master Form)
  document.addEventListener('click', function(e) {
    if (!jenisSearchMaster?.contains(e.target) && !jenisDropdownMaster?.contains(e.target)) {
      jenisDropdownMaster.style.display = 'none';
    }
    if (!supplierSearchMaster?.contains(e.target) && !supplierDropdownMaster?.contains(e.target)) {
      supplierDropdownMaster.style.display = 'none';
    }
  });

  // ====== MASTER FORM ======
  document.getElementById('masterForm').addEventListener('submit', function(e) {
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
    
    fetch('<?= site_url('inventarisasi/barang/storeMaster') ?>', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Simpan data master
        lastCreatedMaster = {
          id: data.master_id,
          nama: data.master_nama,
          msku: data.master_msku,
          jenis_id: data.jenis_id
        };
        
        // Reset array variasi
        addedVariations = [];
        
        Swal.fire({
          title: 'Berhasil!',
          text: data.message,
          icon: 'success',
          showCancelButton: true,
          confirmButtonText: 'Tambah Variasi',
          cancelButtonText: 'Selesai',
          reverseButtons: true
        }).then((result) => {
          if (result.isConfirmed) {
            switchToVariasiTab();
          } else {
            window.location.href = '<?= site_url('inventarisasi/barang') ?>';
          }
        });
      } else {
        Swal.fire('Gagal!', data.message, 'error');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      Swal.fire('Error!', 'Terjadi kesalahan saat menyimpan data', 'error');
    })
    .finally(() => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;
    });
  });

  // ====== VARIASI FORM ======
  document.getElementById('variasiForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
    
    fetch('<?= site_url('inventarisasi/barang/storeVariasi') ?>', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Tambahkan ke array variasi yang sudah dibuat
        const warnaOption = document.querySelector('[name="warna_id"] option:checked');
        const ukuranOption = document.querySelector('[name="ukuran_id"] option:checked');
        
        const warna = warnaOption ? warnaOption.text : '-';
        const ukuran = ukuranOption ? ukuranOption.text : '-';
        
        addedVariations.push({
          nama: data.variasi_nama,
          warna: warna === '--Pilih--' ? '-' : warna,
          ukuran: ukuran === '--Pilih--' ? '-' : ukuran,
          harga: formData.get('harga_jual')
        });
        
        // Update tampilan list variasi
        updateVariasiList();
        
        Swal.fire({
          title: 'Berhasil!',
          text: data.message,
          icon: 'success',
          showCancelButton: true,
          confirmButtonText: 'Tambah Variasi Lagi',
          cancelButtonText: 'Selesai',
          reverseButtons: true
        }).then((result) => {
          if (result.isConfirmed) {
            resetVariasiFormOnly();
          } else {
            window.location.href = '<?= site_url('inventarisasi/barang') ?>';
          }
        });
      } else {
        Swal.fire('Gagal!', data.message, 'error');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      Swal.fire('Error!', 'Terjadi kesalahan saat menyimpan data', 'error');
    })
    .finally(() => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;
    });
  });

  // ====== SINGLE FORM ======
  document.getElementById('singleForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    // Update nama field dengan nama_prefix
    formData.set('nama', document.getElementById('nama_prefix').value || document.getElementById('nama_single').value);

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
    
    fetch('<?= site_url('inventarisasi/barang/storeSingle') ?>', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        Swal.fire('Berhasil!', data.message, 'success')
        .then(() => {
          window.location.href = '<?= site_url('inventarisasi/barang') ?>';
        });
      } else {
        Swal.fire('Gagal!', data.message, 'error');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      Swal.fire('Error!', 'Terjadi kesalahan saat menyimpan data', 'error');
    })
    .finally(() => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;
    });
  });

  // ====== UTILITY FUNCTIONS ======
  
  function switchToVariasiTab() {
    document.getElementById('master-tab').classList.remove('active');
    document.getElementById('variasi-tab').classList.add('active');
    document.getElementById('master').classList.remove('show', 'active');
    document.getElementById('variasi').classList.add('show', 'active');
    document.getElementById('variasi-badge').classList.remove('d-none');
    
    if (lastCreatedMaster) {
      setupVariasiForMaster();
    }
  }

  function setupVariasiForMaster() {
    // Tambah ke mastersData jika belum ada
    const exists = mastersData.find(m => m.id == lastCreatedMaster.id);
    if (!exists) {
      mastersData.push({
        id: lastCreatedMaster.id,
        msku: lastCreatedMaster.msku,
        nama: lastCreatedMaster.nama,
        jenis_id: lastCreatedMaster.jenis_id
      });
    }
    
    // Set ke search input dan hidden select
    selectMaster(lastCreatedMaster);
  }

  function updateVariasiList() {
    const container = document.getElementById('variasiList');
    if (addedVariations.length === 0) {
      container.innerHTML = '';
      return;
    }
    
    let html = '<div class="card"><div class="card-header"><h6 class="mb-0">Variasi yang sudah ditambahkan:</h6></div><div class="card-body"><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Nama</th><th>Warna</th><th>Ukuran</th><th>Harga</th></tr></thead><tbody>';
    
    addedVariations.forEach(variasi => {
      html += `<tr><td>${variasi.nama}</td><td>${variasi.warna}</td><td>${variasi.ukuran}</td><td>Rp ${parseFloat(variasi.harga).toLocaleString('id-ID')}</td></tr>`;
    });
    
    html += '</tbody></table></div></div></div>';
    container.innerHTML = html;
  }

  function resetVariasiFormOnly() {
    // Reset form tapi keep master selection
    const currentMaster = selectedMaster;
    document.getElementById('variasiForm').reset();
    
    if (currentMaster) {
      selectMaster(currentMaster);
    }
  }

  // ====== VARIASI LOGIC ======
  
  // Master Search dengan autocomplete
  const masterSearch = document.getElementById('masterSearch');
  const parentSelect = document.getElementById('parent_select');
  const masterSearchResults = document.getElementById('masterSearchResults');
  
  // Data master dari PHP
  const mastersData = <?= json_encode(array_map(function($m) {
    return [
      'id' => $m['id'],
      'msku' => $m['msku'],
      'nama' => $m['nama'],
      'jenis_id' => $m['jenis_id']
    ];
  }, $masters)) ?>;
  
  let selectedMaster = null;
  
  // Event listener untuk input search
  masterSearch?.addEventListener('input', function() {
    const query = this.value.toLowerCase().trim();
    
    if (query.length === 0) {
      masterSearchResults.style.display = 'none';
      return;
    }
    
    // Filter masters berdasarkan query
    const filtered = mastersData.filter(m => 
      m.msku.toLowerCase().includes(query) || 
      m.nama.toLowerCase().includes(query)
    );
    
    if (filtered.length === 0) {
      masterSearchResults.innerHTML = '<div class="px-3 py-2 text-muted">Tidak ada barang master yang cocok</div>';
      masterSearchResults.style.display = 'block';
      return;
    }
    
    // Render hasil pencarian
    let html = '';
    filtered.slice(0, 10).forEach(m => {
      html += `
        <button type="button" class="dropdown-item master-option" 
                data-id="${m.id}" 
                data-msku="${m.msku}" 
                data-nama="${m.nama}" 
                data-jenis="${m.jenis_id}">
          <strong>${m.msku}</strong> - ${m.nama}
        </button>
      `;
    });
    
    if (filtered.length > 10) {
      html += `<div class="px-3 py-2 text-muted small">Dan ${filtered.length - 10} lainnya...</div>`;
    }
    
    masterSearchResults.innerHTML = html;
    masterSearchResults.style.display = 'block';
    
    // Attach click handlers
    masterSearchResults.querySelectorAll('.master-option').forEach(btn => {
      btn.addEventListener('click', function() {
        selectMaster({
          id: this.dataset.id,
          msku: this.dataset.msku,
          nama: this.dataset.nama,
          jenis_id: this.dataset.jenis
        });
      });
    });
  });
  
  // Close dropdown when clicking outside
  document.addEventListener('click', function(e) {
    if (!masterSearch?.contains(e.target) && !masterSearchResults?.contains(e.target)) {
      masterSearchResults.style.display = 'none';
    }
  });
  
  // Function untuk select master
  function selectMaster(master) {
    selectedMaster = master;
    parentSelect.value = master.id;
    masterSearch.value = `${master.msku} - ${master.nama}`;
    masterSearchResults.style.display = 'none';
    
    // Trigger change event untuk load SKU dan ukuran
    const event = new Event('change', { bubbles: true });
    Object.defineProperty(event, 'target', { value: parentSelect, enumerable: true });
    parentSelect.dispatchEvent(event);
    
    // Update master info
    document.getElementById('masterInfo').classList.remove('d-none');
    document.getElementById('masterInfoText').textContent = `${master.msku} - ${master.nama}`;
  }
  
  const skuInput = document.querySelector('#variasi input[name="sku"]');
  const namaInput = document.querySelector('#variasi input[name="nama"]');
  
  // Warna Search Dropdown
  const warnaSearch = document.getElementById('warnaSearch');
  const warnaSelect = document.getElementById('warna_select');
  const warnaDropdown = document.getElementById('warnaDropdown');
  let selectedWarna = null;
  
  // Ukuran Search Dropdown
  const ukuranSearch = document.getElementById('ukuranSearch');
  const ukuranSelect = document.getElementById('ukuran_select');
  const ukuranDropdown = document.getElementById('ukuranDropdown');
  let selectedUkuran = null;
  let ukuranData = [];
  
  // === WARNA DROPDOWN ===
  warnaSearch?.addEventListener('focus', function() {
    filterWarnaOptions('');
    warnaDropdown.style.display = 'block';
  });
  
  warnaSearch?.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    filterWarnaOptions(query);
  });
  
  function filterWarnaOptions(query) {
    const allOptions = warnaDropdown.querySelectorAll('.warna-option');
    let hasVisible = false;
    
    allOptions.forEach(opt => {
      const nama = opt.dataset.nama.toLowerCase();
      if (nama.includes(query) || query === '') {
        opt.style.display = 'block';
        hasVisible = true;
      } else {
        opt.style.display = 'none';
      }
    });
    
    if (!hasVisible) {
      warnaDropdown.innerHTML = '<div class="px-3 py-2 text-muted">Tidak ada warna yang cocok</div>';
    }
    warnaDropdown.style.display = 'block';
  }
  
  // Attach click handlers untuk warna
  warnaDropdown?.querySelectorAll('.warna-option').forEach(btn => {
    btn.addEventListener('click', function() {
      selectWarna({
        id: this.dataset.id,
        nama: this.dataset.nama
      });
    });
  });
  
  function selectWarna(warna) {
    selectedWarna = warna;
    warnaSelect.value = warna.id;
    warnaSearch.value = warna.nama;
    warnaDropdown.style.display = 'none';
    updateNamaVariasi();
  }
  
  // === UKURAN DROPDOWN ===
  ukuranSearch?.addEventListener('focus', function() {
    if (ukuranData.length > 0) {
      filterUkuranOptions('');
      ukuranDropdown.style.display = 'block';
    } else {
      ukuranDropdown.innerHTML = '<div class="px-3 py-2 text-muted">Pilih barang master terlebih dahulu</div>';
      ukuranDropdown.style.display = 'block';
    }
  });
  
  ukuranSearch?.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    filterUkuranOptions(query);
  });
  
  function filterUkuranOptions(query) {
    if (ukuranData.length === 0) return;
    
    let html = '<button type="button" class="dropdown-item ukuran-option" data-id="" data-nama="(Tidak ada ukuran)"><em class="text-muted">-- Tidak pilih ukuran --</em></button>';
    let hasVisible = false;
    
    ukuranData.forEach(u => {
      if (u.nama.toLowerCase().includes(query) || query === '') {
        html += `<button type="button" class="dropdown-item ukuran-option" data-id="${u.id}" data-nama="${u.nama}">${u.nama}</button>`;
        hasVisible = true;
      }
    });
    
    if (!hasVisible && query !== '') {
      html = '<div class="px-3 py-2 text-muted">Tidak ada ukuran yang cocok</div>';
    }
    
    ukuranDropdown.innerHTML = html;
    ukuranDropdown.style.display = 'block';
    
    // Attach click handlers
    ukuranDropdown.querySelectorAll('.ukuran-option').forEach(btn => {
      btn.addEventListener('click', function() {
        selectUkuran({
          id: this.dataset.id,
          nama: this.dataset.nama
        });
      });
    });
  }
  
  function selectUkuran(ukuran) {
    selectedUkuran = ukuran;
    ukuranSelect.value = ukuran.id;
    ukuranSearch.value = ukuran.nama;
    ukuranDropdown.style.display = 'none';
    updateNamaVariasi();
  }
  
  // Close dropdowns when clicking outside
  document.addEventListener('click', function(e) {
    if (!masterSearch?.contains(e.target) && !masterSearchResults?.contains(e.target)) {
      masterSearchResults.style.display = 'none';
    }
    if (!warnaSearch?.contains(e.target) && !warnaDropdown?.contains(e.target)) {
      warnaDropdown.style.display = 'none';
    }
    if (!ukuranSearch?.contains(e.target) && !ukuranDropdown?.contains(e.target)) {
      ukuranDropdown.style.display = 'none';
    }
    // Single form dropdowns
    if (!jenisSearchSingle?.contains(e.target) && !jenisDropdownSingle?.contains(e.target)) {
      jenisDropdownSingle.style.display = 'none';
    }
    if (!supplierSearchSingle?.contains(e.target) && !supplierDropdownSingle?.contains(e.target)) {
      supplierDropdownSingle.style.display = 'none';
    }
    if (!warnaSearchSingle?.contains(e.target) && !warnaDropdownSingle?.contains(e.target)) {
      warnaDropdownSingle.style.display = 'none';
    }
    if (!ukuranSearchSingle?.contains(e.target) && !ukuranDropdownSingle?.contains(e.target)) {
      ukuranDropdownSingle.style.display = 'none';
    }
  });

  function updateNamaVariasi() {
    const warna = selectedWarna?.nama || '';
    const ukuran = selectedUkuran?.nama || '';
    const masterNama = selectedMaster?.nama || '';

    let suffix = '';
    if (warna && warna !== '(Tidak ada warna)') suffix += warna;
    if (ukuran && ukuran !== '(Tidak ada ukuran)') suffix += (suffix ? ' ' : '') + ukuran;

    namaInput.value = masterNama + (suffix ? ' ' + suffix : '');
  }

  parentSelect?.addEventListener('change', function(){
    if(this.value){
      // Generate SKU
      fetch("<?= site_url('inventarisasi/barang/nextSku') ?>/" + this.value)
        .then(res => res.json())
        .then(data => { skuInput.value = data.sku; });

      // Load ukuran
      const jenisId = selectedMaster?.jenis_id;
      ukuranData = [];
      ukuranDropdown.innerHTML = '<div class="px-3 py-2 text-muted small">Memuat ukuran...</div>';
      
      if(jenisId){
        fetch('<?= site_url('inventarisasi/barang/ukuran') ?>/' + jenisId)
          .then(res => res.json())
          .then(data => {
            ukuranData = data;
            
            // Build dropdown
            let html = '<button type="button" class="dropdown-item ukuran-option" data-id="" data-nama="(Tidak ada ukuran)"><em class="text-muted">-- Tidak pilih ukuran --</em></button>';
            data.forEach(u => {
              html += `<button type="button" class="dropdown-item ukuran-option" data-id="${u.id}" data-nama="${u.nama}">${u.nama}</button>`;
            });
            
            ukuranDropdown.innerHTML = html;
            
            // Attach click handlers
            ukuranDropdown.querySelectorAll('.ukuran-option').forEach(btn => {
              btn.addEventListener('click', function() {
                selectUkuran({
                  id: this.dataset.id,
                  nama: this.dataset.nama
                });
              });
            });
          });
      } else {
        ukuranDropdown.innerHTML = '<div class="px-3 py-2 text-muted small">Tidak ada ukuran untuk jenis ini</div>';
      }
      
      // Reset ukuran selection
      selectedUkuran = null;
      ukuranSearch.value = '';
      ukuranSelect.value = '';
    } else {
      skuInput.value = "";
      ukuranData = [];
      ukuranDropdown.innerHTML = '<div class="px-3 py-2 text-muted small">Pilih barang master terlebih dahulu</div>';
      selectedUkuran = null;
      ukuranSearch.value = '';
      ukuranSelect.value = '';
    }
    updateNamaVariasi();
  });

  // ====== SINGLE FORM DROPDOWN HANDLERS ======
  const jenisSearchSingle = document.getElementById('jenisSearchSingle');
  const jenisSelectSingle = document.getElementById('jenis_select_single');
  const jenisDropdownSingle = document.getElementById('jenisDropdownSingle');
  let selectedJenisSingle = null;

  jenisSearchSingle?.addEventListener('focus', function() {
    filterJenisOptionsSingle('');
    jenisDropdownSingle.style.display = 'block';
  });

  jenisSearchSingle?.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    filterJenisOptionsSingle(query);
  });

  function filterJenisOptionsSingle(query) {
    const allOptions = jenisDropdownSingle.querySelectorAll('.jenis-option-single');
    let hasVisible = false;
    
    allOptions.forEach(opt => {
      const nama = opt.dataset.nama.toLowerCase();
      if (nama.includes(query) || query === '') {
        opt.style.display = 'block';
        hasVisible = true;
      } else {
        opt.style.display = 'none';
      }
    });
    
    if (!hasVisible) {
      jenisDropdownSingle.innerHTML = '<div class="px-3 py-2 text-muted">Tidak ada jenis yang cocok</div>';
    }
    jenisDropdownSingle.style.display = 'block';
  }

  jenisDropdownSingle?.querySelectorAll('.jenis-option-single').forEach(btn => {
    btn.addEventListener('click', function() {
      selectJenisSingle({
        id: this.dataset.id,
        nama: this.dataset.nama
      });
    });
  });

  function selectJenisSingle(jenis) {
    selectedJenisSingle = jenis;
    jenisSelectSingle.value = jenis.id;
    jenisSearchSingle.value = jenis.nama;
    jenisDropdownSingle.style.display = 'none';
    
    // Load ukuran untuk jenis yang dipilih
    loadUkuranForSingle(jenis.id);
    updateNamaPrefix();
  }

  // Supplier dropdown for Single
  const supplierSearchSingle = document.getElementById('supplierSearchSingle');
  const supplierSelectSingle = document.getElementById('supplier_select_single');
  const supplierDropdownSingle = document.getElementById('supplierDropdownSingle');
  let selectedSupplierSingle = null;

  supplierSearchSingle?.addEventListener('focus', function() {
    filterSupplierOptionsSingle('');
    supplierDropdownSingle.style.display = 'block';
  });

  supplierSearchSingle?.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    filterSupplierOptionsSingle(query);
  });

  function filterSupplierOptionsSingle(query) {
    const allOptions = supplierDropdownSingle.querySelectorAll('.supplier-option-single');
    let hasVisible = false;
    
    allOptions.forEach(opt => {
      const nama = opt.dataset.nama.toLowerCase();
      if (nama.includes(query) || query === '') {
        opt.style.display = 'block';
        hasVisible = true;
      } else {
        opt.style.display = 'none';
      }
    });
    
    if (!hasVisible) {
      supplierDropdownSingle.innerHTML = '<div class="px-3 py-2 text-muted">Tidak ada supplier yang cocok</div>';
    }
    supplierDropdownSingle.style.display = 'block';
  }

  supplierDropdownSingle?.querySelectorAll('.supplier-option-single').forEach(btn => {
    btn.addEventListener('click', function() {
      selectSupplierSingle({
        id: this.dataset.id,
        nama: this.dataset.nama
      });
    });
  });

  function selectSupplierSingle(supplier) {
    selectedSupplierSingle = supplier;
    supplierSelectSingle.value = supplier.id;
    supplierSearchSingle.value = supplier.nama;
    supplierDropdownSingle.style.display = 'none';
  }

  // Warna dropdown for Single
  const warnaSearchSingle = document.getElementById('warnaSearchSingle');
  const warnaSelectSingle = document.getElementById('warna_select_single');
  const warnaDropdownSingle = document.getElementById('warnaDropdownSingle');
  let selectedWarnaSingle = null;

  warnaSearchSingle?.addEventListener('focus', function() {
    filterWarnaOptionsSingle('');
    warnaDropdownSingle.style.display = 'block';
  });

  warnaSearchSingle?.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    filterWarnaOptionsSingle(query);
  });

  function filterWarnaOptionsSingle(query) {
    const allOptions = warnaDropdownSingle.querySelectorAll('.warna-option-single');
    let hasVisible = false;
    
    allOptions.forEach(opt => {
      const nama = opt.dataset.nama.toLowerCase();
      if (nama.includes(query) || query === '') {
        opt.style.display = 'block';
        hasVisible = true;
      } else {
        opt.style.display = 'none';
      }
    });
    
    if (!hasVisible) {
      warnaDropdownSingle.innerHTML = '<div class="px-3 py-2 text-muted">Tidak ada warna yang cocok</div>';
    }
    warnaDropdownSingle.style.display = 'block';
  }

  warnaDropdownSingle?.querySelectorAll('.warna-option-single').forEach(btn => {
    btn.addEventListener('click', function() {
      selectWarnaSingle({
        id: this.dataset.id,
        nama: this.dataset.nama
      });
    });
  });

  function selectWarnaSingle(warna) {
    selectedWarnaSingle = warna;
    warnaSelectSingle.value = warna.id;
    warnaSearchSingle.value = warna.nama;
    warnaDropdownSingle.style.display = 'none';
    updateNamaPrefix();
  }

  // Ukuran dropdown for Single
  const ukuranSearchSingle = document.getElementById('ukuranSearchSingle');
  const ukuranSelectSingle = document.getElementById('ukuran_select_single');
  const ukuranDropdownSingle = document.getElementById('ukuranDropdownSingle');
  let selectedUkuranSingle = null;

  ukuranSearchSingle?.addEventListener('focus', function() {
    filterUkuranOptionsSingle('');
    ukuranDropdownSingle.style.display = 'block';
  });

  ukuranSearchSingle?.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    filterUkuranOptionsSingle(query);
  });

  function filterUkuranOptionsSingle(query) {
    const allOptions = ukuranDropdownSingle.querySelectorAll('.ukuran-option-single');
    let hasVisible = false;
    
    allOptions.forEach(opt => {
      const nama = opt.dataset.nama.toLowerCase();
      if (nama.includes(query) || query === '') {
        opt.style.display = 'block';
        hasVisible = true;
      } else {
        opt.style.display = 'none';
      }
    });
    
    if (!hasVisible) {
      ukuranDropdownSingle.innerHTML = '<div class="px-3 py-2 text-muted">Tidak ada ukuran yang cocok</div>';
    }
    ukuranDropdownSingle.style.display = 'block';
  }

  function selectUkuranSingle(ukuran) {
    selectedUkuranSingle = ukuran;
    ukuranSelectSingle.value = ukuran.id;
    ukuranSearchSingle.value = ukuran.nama;
    ukuranDropdownSingle.style.display = 'none';
    updateNamaPrefix();
  }

  // Function to load ukuran based on selected jenis
  function loadUkuranForSingle(jenisId) {
    ukuranDropdownSingle.innerHTML = '<div class="px-3 py-2 text-muted small">Memuat ukuran...</div>';
    selectedUkuranSingle = null;
    ukuranSearchSingle.value = '';
    ukuranSelectSingle.value = '';
    
    if(jenisId){
      fetch('<?= site_url('inventarisasi/barang/ukuran') ?>/' + jenisId)
        .then(res => res.json())
        .then(data => {
          // Build dropdown
          let html = '<button type="button" class="dropdown-item ukuran-option-single" data-id="" data-nama="(Tidak ada ukuran)"><em class="text-muted">-- Tidak pilih ukuran --</em></button>';
          data.forEach(u => {
            html += `<button type="button" class="dropdown-item ukuran-option-single" data-id="${u.id}" data-nama="${u.nama}">${u.nama}</button>`;
          });
          
          ukuranDropdownSingle.innerHTML = html;
          
          // Attach click handlers
          ukuranDropdownSingle.querySelectorAll('.ukuran-option-single').forEach(btn => {
            btn.addEventListener('click', function() {
              selectUkuranSingle({
                id: this.dataset.id,
                nama: this.dataset.nama
              });
            });
          });
        });
    } else {
      ukuranDropdownSingle.innerHTML = '<div class="px-3 py-2 text-muted small">Tidak ada ukuran untuk jenis ini</div>';
    }
  }

  // ====== SINGLE LOGIC ======
  function updateNamaPrefix(){
    const warna = selectedWarnaSingle?.nama || '';
    const ukuran = selectedUkuranSingle?.nama || '';
    const baseNama = document.getElementById('nama_single').value || '';
    
    let suffix = '';
    if (warna && warna !== '(Tidak ada warna)') suffix += warna;
    if (ukuran && ukuran !== '(Tidak ada ukuran)') suffix += (suffix ? ' ' : '') + ukuran;

    document.getElementById('nama_prefix').value = baseNama + (suffix ? ' ' + suffix : '');
  }

  document.getElementById('nama_single')?.addEventListener('input', updateNamaPrefix);

});

// Global function for reset button
function resetVariasiForm() {
  if (confirm('Reset form variasi? Data yang diisi akan hilang.')) {
    document.getElementById('variasiForm').reset();
    document.getElementById('masterSearch').value = '';
    document.getElementById('parent_select').value = '';
    document.getElementById('warnaSearch').value = '';
    document.getElementById('warna_select').value = '';
    document.getElementById('ukuranSearch').value = '';
    document.getElementById('ukuran_select').value = '';
    document.querySelector('#variasi input[name="sku"]').value = '';
    document.querySelector('#variasi input[name="nama"]').value = '';
    document.getElementById('masterInfo').classList.add('d-none');
    document.getElementById('masterSearchResults').style.display = 'none';
    document.getElementById('warnaDropdown').style.display = 'none';
    document.getElementById('ukuranDropdown').style.display = 'none';
    document.getElementById('ukuranDropdown').innerHTML = '<div class="px-3 py-2 text-muted small">Pilih barang master terlebih dahulu</div>';
  }
}
</script>

<?= $this->endSection() ?>