<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Cetak Barcode Barang</h4>
  <a href="<?= site_url('/inventarisasi/pembelian') ?>" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<form method="post" action="<?= site_url('/inventarisasi/pembelian/cetakBarcodeSelected') ?>">
  <?= csrf_field() ?>

  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <div class="d-flex justify-content-between align-items-center">
        <span><i class="fas fa-barcode"></i> Pilih Barang untuk Cetak Barcode</span>
        <div>
          <button type="button" class="btn btn-sm btn-light" id="selectAll">
            <i class="fas fa-check-double"></i> Pilih Semua
          </button>
          <button type="submit" class="btn btn-success btn-sm" id="btnCetak" disabled>
            <i class="fas fa-download"></i> Download Barcode PDF
          </button>
        </div>
      </div>
    </div>
    <div class="card-body p-3">
      <!-- Search Box -->
      <div class="mb-3">
        <div class="input-group">
          <span class="input-group-text bg-white">
            <i class="fas fa-search"></i>
          </span>
          <input type="text" class="form-control" id="searchBarang" 
                 placeholder="Cari berdasarkan SKU atau Nama Barang...">
          <button type="button" class="btn btn-outline-secondary" id="clearSearch">
            <i class="fas fa-times"></i>
          </button>
        </div>
        <small class="text-muted">
          <i class="fas fa-info-circle"></i> 
          Ketik untuk mencari barang secara real-time
        </small>
      </div>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-bordered table-hover m-0 align-middle">
          <thead class="table-dark">
            <tr class="text-center">
              <th style="width:50px">
                <input type="checkbox" id="checkAll" class="form-check-input">
              </th>
              <th>SKU</th>
              <th>Nama Barang</th>
              <th class="text-end">Harga Jual</th>
              <th class="text-end">Stok</th>
            </tr>
          </thead>
          <tbody>
            <?php if(empty($barang)): ?>
            <tr>
              <td colspan="5" class="text-center text-muted py-4">
                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                Tidak ada barang untuk dicetak
              </td>
            </tr>
            <?php else: ?>
              <?php foreach($barang as $b): ?>
              <tr>
                <td class="text-center">
                  <input type="checkbox" name="barang_ids[]" value="<?= $b['id'] ?>" 
                         class="barang-checkbox form-check-input">
                </td>
                <td><code><?= esc($b['sku']) ?></code></td>
                <td><?= esc($b['nama']) ?></td>
                <td class="text-end">
                  <strong>Rp <?= number_format($b['harga_jual'] ?? 0, 0, ',', '.') ?></strong>
                </td>
                <td class="text-end">
                  <span class="badge bg-info"><?= number_format($b['stok'] ?? 0, 0, ',', '.') ?></span>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer bg-light">
      <div class="d-flex justify-content-between align-items-center">
        <span class="text-muted">
          <i class="fas fa-info-circle"></i>
          Pilih barang yang ingin dicetak barcodenya, lalu klik tombol Download untuk mendapatkan file PDF
        </span>
        <span id="selectedCount" class="badge bg-secondary">0 dipilih</span>
      </div>
    </div>
  </div>
</form>

<script>
(function() {
  const checkAll = document.getElementById('checkAll');
  const checkboxes = document.querySelectorAll('.barang-checkbox');
  const btnCetak = document.getElementById('btnCetak');
  const selectAllBtn = document.getElementById('selectAll');
  const selectedCount = document.getElementById('selectedCount');
  const searchInput = document.getElementById('searchBarang');
  const clearSearchBtn = document.getElementById('clearSearch');
  const tableRows = document.querySelectorAll('tbody tr');

  function updateCetakButton() {
    const checked = document.querySelectorAll('.barang-checkbox:checked').length;
    btnCetak.disabled = checked === 0;
    selectedCount.textContent = `${checked} dipilih`;
    selectedCount.className = checked > 0 ? 'badge bg-primary' : 'badge bg-secondary';
  }

  // Search functionality
  function performSearch() {
    const searchTerm = searchInput.value.toLowerCase().trim();
    let visibleCount = 0;

    tableRows.forEach(row => {
      // Skip empty state row
      if (row.querySelector('td[colspan]')) {
        return;
      }

      const sku = row.cells[1]?.textContent.toLowerCase() || '';
      const nama = row.cells[2]?.textContent.toLowerCase() || '';
      
      const isMatch = sku.includes(searchTerm) || nama.includes(searchTerm);
      
      if (isMatch) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    // Update select all to only affect visible checkboxes
    updateSelectAllState();
  }

  function updateSelectAllState() {
    const visibleCheckboxes = Array.from(checkboxes).filter(cb => {
      return cb.closest('tr').style.display !== 'none';
    });
    
    if (visibleCheckboxes.length === 0) {
      checkAll.checked = false;
      checkAll.indeterminate = false;
      return;
    }

    const allVisibleChecked = visibleCheckboxes.every(cb => cb.checked);
    const someVisibleChecked = visibleCheckboxes.some(cb => cb.checked);
    
    checkAll.checked = allVisibleChecked;
    checkAll.indeterminate = someVisibleChecked && !allVisibleChecked;
  }

  // Search event listeners
  searchInput.addEventListener('input', performSearch);
  searchInput.addEventListener('keyup', (e) => {
    if (e.key === 'Escape') {
      searchInput.value = '';
      performSearch();
    }
  });

  clearSearchBtn.addEventListener('click', () => {
    searchInput.value = '';
    performSearch();
    searchInput.focus();
  });

  checkAll.addEventListener('change', () => {
    // Only check/uncheck visible checkboxes
    const visibleCheckboxes = Array.from(checkboxes).filter(cb => {
      return cb.closest('tr').style.display !== 'none';
    });
    visibleCheckboxes.forEach(cb => cb.checked = checkAll.checked);
    updateCetakButton();
  });

  selectAllBtn.addEventListener('click', () => {
    // Only check visible checkboxes
    const visibleCheckboxes = Array.from(checkboxes).filter(cb => {
      return cb.closest('tr').style.display !== 'none';
    });
    visibleCheckboxes.forEach(cb => cb.checked = true);
    updateSelectAllState();
    updateCetakButton();
  });

  checkboxes.forEach(cb => {
    cb.addEventListener('change', () => {
      updateSelectAllState();
      updateCetakButton();
    });
  });

  updateCetakButton();
})();
</script>

<style>
  .table tbody tr:hover {
    background-color: #f8f9fa;
  }
  
  .form-check-input {
    cursor: pointer;
  }
  
  .form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
  }

  #searchBarang {
    border-left: none;
  }

  #searchBarang:focus {
    box-shadow: none;
    border-color: #ced4da;
  }

  .input-group:focus-within .input-group-text {
    border-color: #86b7fe;
  }

  #clearSearch {
    border-left: none;
  }

  tbody tr {
    transition: all 0.2s ease;
  }
</style>

<?= $this->endSection() ?>