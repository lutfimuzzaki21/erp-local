<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Buat Retur Konsumen Baru</h4>
  <a href="<?= site_url('/inventarisasi/return') ?>" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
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

<form method="post" action="<?= site_url('/inventarisasi/return/store') ?>" id="formRetur">
  <?= csrf_field() ?>

  <!-- Header Information -->
  <div class="card shadow-sm mb-4">
    <div class="card-header fw-bold">Informasi Retur</div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">No. Retur</label>
          <input type="text" class="form-control" value="<?= esc($no_retur) ?>" readonly>
          <input type="hidden" name="no_retur" value="<?= esc($no_retur) ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label">Tanggal</label>
          <input type="date" class="form-control" name="tanggal" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Nama Konsumen</label>
          <input type="text" class="form-control" name="customer_name" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">No. HP Konsumen</label>
          <input type="text" class="form-control" name="customer_phone" placeholder="Opsional">
        </div>
      </div>

      <div class="row g-3 mt-2">
        <div class="col-md-6">
          <label class="form-label">Alasan Retur</label>
          <select class="form-select" name="alasan_retur" id="alasan_retur" required>
            <option value="">Pilih alasan...</option>
            <option value="rusak">Barang Rusak</option>
            <option value="salah_ukuran">Salah Ukuran</option>
            <option value="salah_warna">Salah Warna</option>
            <option value="tidak_suka">Tidak Suka</option>
            <option value="lainnya">Lainnya</option>
          </select>
        </div>
        <div class="col-md-6" id="alasan_lainnya_container" style="display: none;">
          <label class="form-label">Alasan Lainnya</label>
          <input type="text" class="form-control" name="alasan_lainnya" placeholder="Jelaskan alasan lainnya...">
        </div>
      </div>

      <div class="mt-3">
        <label class="form-label">Catatan (Opsional)</label>
        <textarea class="form-control" name="catatan" rows="3" placeholder="Catatan tambahan..."></textarea>
      </div>
    </div>
  </div>

  <!-- Items Table -->
  <div class="card shadow-sm mb-4">
    <div class="card-header fw-bold d-flex justify-content-between align-items-center">
      <span>Barang yang diretur</span>
      <button type="button" class="btn btn-sm btn-secondary" id="btnAddItem">
        <i class="bi bi-plus-circle"></i> Tambah Barang
      </button>
    </div>
    <div class="card-body border-bottom">
      <div class="alert alert-info py-2 mb-0">
        <small><i class="bi bi-info-circle"></i> Sistem retur mencari dari data penjualan yang sudah terverifikasi (90 hari terakhir). Harga yang digunakan adalah harga jual saat transaksi.</small>
      </div>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered align-middle" id="itemsTable">
          <thead class="table-dark">
            <tr class="text-center">
              <th style="width: 30%;">Barang (SKU/Nama)</th>
              <th style="width: 10%;">Qty Retur</th>
              <th style="width: 15%;">Harga Satuan</th>
              <th style="width: 15%;">Subtotal</th>
              <th style="width: 15%;">Tukar Barang?</th>
              <th style="width: 10%;">Aksi</th>
            </tr>
          </thead>
          <tbody id="tbodyItems">
            <tr class="item-row">
              <td>
                <input type="hidden" name="barang_id[]" class="barang_id" required>
                <input type="text" class="form-control form-control-sm barang_search" placeholder="Cari barang..." autocomplete="off">
                <div class="list-group position-absolute w-100 shadow-sm d-none search_results" style="z-index: 1000; max-height: 200px; overflow-y: auto;"></div>
                <div class="small text-muted selected_info mt-1"></div>
              </td>
              <td>
                <input type="number" class="form-control form-control-sm qty_return" name="qty_return[]" min="1" value="1" required>
              </td>
              <td>
                <input type="number" class="form-control form-control-sm harga_satuan" name="harga_satuan[]" min="0" value="0" step="0.01" required>
              </td>
              <td class="text-end subtotal">0</td>
              <td>
                <div class="form-check">
                  <input class="form-check-input is_exchange" type="checkbox" name="is_exchange[0]" value="1">
                  <label class="form-check-label small">Tukar</label>
                </div>
                <div class="exchange_options mt-2" style="display: none;">
                  <select class="form-select form-select-sm exchange_barang" name="exchange_barang_id[0]" disabled>
                    <option value="">Pilih barang tukar...</option>
                  </select>
                  <input type="number" class="form-control form-control-sm mt-1 exchange_qty" name="exchange_qty[0]" min="1" value="1" placeholder="Qty tukar" disabled>
                </div>
              </td>
              <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger btnRemove">
                  <i class="bi bi-x-lg"></i>
                </button>
              </td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="3" class="text-end">TOTAL</th>
              <th class="text-end" id="grandTotal">0</th>
              <th colspan="2"></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-end gap-2">
    <a href="<?= site_url('/inventarisasi/return') ?>" class="btn btn-secondary">
      <i class="bi bi-x-circle"></i> Batal
    </a>
    <button type="submit" class="btn btn-primary">
      <i class="bi bi-save"></i> Simpan Retur
    </button>
  </div>
</form>

<script>
(function() {
  let itemIndex = 1;

  function rupiah(x) {
    x = Number(x || 0);
    return x.toLocaleString('id-ID');
  }

  function updateRowSubtotal(row) {
    const qty = Number(row.querySelector('.qty_return')?.value || 0);
    const harga = Number(row.querySelector('.harga_satuan')?.value || 0);
    const subtotal = qty * harga;
    row.querySelector('.subtotal').innerText = rupiah(subtotal);
    updateGrandTotal();
  }

  function updateGrandTotal() {
    let total = 0;
    document.querySelectorAll('#tbodyItems .subtotal').forEach(el => {
      const subtotal = el.innerText.replace(/[^\d]/g, '');
      total += Number(subtotal);
    });
    document.getElementById('grandTotal').innerText = rupiah(total);
  }

  function bindRowEvents(row) {
    // Quantity and price change events
    row.querySelectorAll('.qty_return, .harga_satuan').forEach(inp => {
      inp.addEventListener('input', () => updateRowSubtotal(row));
    });

    // Remove button
    row.querySelector('.btnRemove').addEventListener('click', function() {
      if (document.querySelectorAll('#tbodyItems .item-row').length === 1) {
        // Reset first row instead of removing
        resetRow(row);
      } else {
        row.remove();
        updateGrandTotal();
      }
    });

    // Exchange checkbox
    const exchangeCheck = row.querySelector('.is_exchange');
    const exchangeOptions = row.querySelector('.exchange_options');
    const exchangeSelect = row.querySelector('.exchange_barang');
    const exchangeQty = row.querySelector('.exchange_qty');

    exchangeCheck.addEventListener('change', function() {
      const isChecked = this.checked;
      exchangeOptions.style.display = isChecked ? 'block' : 'none';
      exchangeSelect.disabled = !isChecked;
      exchangeQty.disabled = !isChecked;

      if (isChecked) {
        loadExchangeOptions(row);
      }
    });

    // Product search
    const search = row.querySelector('.barang_search');
    const box = row.querySelector('.search_results');
    const selectedInfo = row.querySelector('.selected_info');

    search.addEventListener('input', async function() {
      const q = this.value.trim();
      if (q.length < 2) {
        box.classList.add('d-none');
        box.innerHTML = '';
        return;
      }

      try {
        console.log('Searching for:', q); // Debug log
        const url = '<?= site_url('/inventarisasi/return/cari-barang') ?>?keyword=' + encodeURIComponent(q);
        console.log('URL:', url); // Debug log

        const res = await fetch(url);
        console.log('Response status:', res.status); // Debug log

        if (!res.ok) {
          throw new Error('HTTP error! status: ' + res.status);
        }

        const data = await res.json();
        console.log('Data received:', data); // Debug log

        box.innerHTML = '';
        if (data && data.length > 0) {
          data.forEach(item => {
            const a = document.createElement('a');
            a.href = "#";
            a.className = "list-group-item list-group-item-action";
            a.innerHTML = `
              <div class="d-flex justify-content-between">
                <div>
                  <strong>${item.sku || '-'}</strong> - ${item.nama}
                </div>
                <small>Harga Jual: Rp ${item.harga_jual.toLocaleString('id-ID')} | Stok Saat Ini: ${item.stok}</small>
              </div>
              ${item.tanggal_jual ? `<div class="small text-muted">Terakhir dijual: ${new Date(item.tanggal_jual).toLocaleDateString('id-ID')}</div>` : ''}
            `;
            a.addEventListener('click', function(e) {
              e.preventDefault();
              console.log('Item selected:', item); // Debug log
              row.querySelector('.barang_id').value = item.id;
              search.value = (item.sku || '-') + ' - ' + item.nama;
              selectedInfo.innerHTML = `
                Harga jual: <strong>Rp ${item.harga_jual.toLocaleString('id-ID')}</strong> |
                Stok saat ini: <strong>${item.stok}</strong>
                ${item.tanggal_jual ? `<br>Terakhir dijual: ${new Date(item.tanggal_jual).toLocaleDateString('id-ID')}` : ''}
              `;
              row.querySelector('.harga_satuan').value = item.harga_jual || 0;
              updateRowSubtotal(row);
              box.classList.add('d-none');
              box.innerHTML = '';
            });
            box.appendChild(a);
          });
          box.classList.remove('d-none');
        } else {
          box.innerHTML = '<div class="list-group-item text-muted">Tidak ada barang ditemukan</div>';
          box.classList.remove('d-none');
        }
      } catch (e) {
        console.error('Search error:', e);
        box.innerHTML = '<div class="list-group-item text-danger">Error: ' + e.message + '</div>';
        box.classList.remove('d-none');
      }
    });

    search.addEventListener('blur', () => {
      setTimeout(() => box.classList.add('d-none'), 200);
    });
  }

  function resetRow(row) {
    row.querySelector('.barang_id').value = '';
    row.querySelector('.barang_search').value = '';
    row.querySelector('.selected_info').innerHTML = '';
    row.querySelector('.qty_return').value = 1;
    row.querySelector('.harga_satuan').value = 0;
    row.querySelector('.subtotal').innerText = '0';
    row.querySelector('.is_exchange').checked = false;
    const exchangeOptions = row.querySelector('.exchange_options');
    exchangeOptions.style.display = 'none';
    row.querySelector('.exchange_barang').disabled = true;
    row.querySelector('.exchange_qty').disabled = true;
  }

  function loadExchangeOptions(row) {
    const barangId = row.querySelector('.barang_id').value;
    if (!barangId) return;

    fetch('<?= site_url('/inventarisasi/return/get-exchange-options') ?>?barang_id=' + barangId)
      .then(res => res.json())
      .then(data => {
        const select = row.querySelector('.exchange_barang');
        select.innerHTML = '<option value="">Pilih barang tukar...</option>';

        data.forEach(item => {
          const option = document.createElement('option');
          option.value = item.id;
          option.textContent = `${item.sku || ''} - ${item.nama} (${item.warna_nama || ''} ${item.ukuran_nama || ''}) - Stok: ${item.stok}`;
          select.appendChild(option);
        });
      })
      .catch(e => console.error(e));
  }

  // Add new item row
  document.getElementById('btnAddItem').addEventListener('click', function() {
    const tbody = document.getElementById('tbodyItems');
    const template = tbody.querySelector('.item-row').cloneNode(true);

    // Update checkbox name index
    template.querySelector('.is_exchange').name = `is_exchange[${itemIndex}]`;
    template.querySelector('.exchange_barang').name = `exchange_barang_id[${itemIndex}]`;
    template.querySelector('.exchange_qty').name = `exchange_qty[${itemIndex}]`;

    resetRow(template);
    tbody.appendChild(template);
    bindRowEvents(template);
    itemIndex++;
  });

  // Alasan retur toggle
  document.getElementById('alasan_retur').addEventListener('change', function() {
    const container = document.getElementById('alasan_lainnya_container');
    const input = container.querySelector('input');
    container.style.display = this.value === 'lainnya' ? 'block' : 'none';
    if (this.value !== 'lainnya') {
      input.value = '';
    }
  });

  // Initialize first row
  document.querySelectorAll('#tbodyItems .item-row').forEach(bindRowEvents);

  // Form validation
  document.getElementById('formRetur').addEventListener('submit', function(e) {
    let valid = true;

    // Check if at least one item is selected
    const barangIds = document.querySelectorAll('input[name="barang_id[]"]');
    let hasValidItem = false;
    barangIds.forEach(id => {
      if (id.value.trim()) hasValidItem = true;
    });

    if (!hasValidItem) {
      e.preventDefault();
      alert('Silakan pilih minimal satu barang yang diretur.');
      return;
    }

    // Check exchange validation
    document.querySelectorAll('.is_exchange:checked').forEach(check => {
      const row = check.closest('.item-row');
      const exchangeSelect = row.querySelector('.exchange_barang');
      const exchangeQty = row.querySelector('.exchange_qty');

      if (!exchangeSelect.value || !exchangeQty.value) {
        e.preventDefault();
        alert('Silakan lengkapi informasi penukaran barang.');
        valid = false;
        return false;
      }
    });

    if (!valid) return;
  });

})();
</script>

<?= $this->endSection() ?>