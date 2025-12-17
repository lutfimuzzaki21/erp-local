<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-10">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
          <i class="bi bi-plus-circle me-2"></i>
          Tambah Resep Barang Produksi Baru
        </h5>
      </div>
      <div class="card-body">
        <form action="<?= site_url('produksi/resep-barang-produksi/store') ?>" method="post">
          <?= csrf_field() ?>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="resep_master_id" class="form-label">Resep Master <span class="text-danger">*</span></label>
                <select class="form-select" id="resep_master_id" name="resep_master_id" required>
                  <option value="">Pilih Resep Master</option>
                  <?php foreach($resep_master as $r): ?>
                    <option value="<?= $r['id'] ?>"><?= esc($r['nama_barang']) ?></option>
                  <?php endforeach ?>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label for="warna_id" class="form-label">Warna <span class="text-danger">*</span></label>
                <select class="form-select" id="warna_id" name="warna_id" required>
                  <option value="">Pilih Warna</option>
                  <?php foreach($warna as $w): ?>
                    <option value="<?= $w['id'] ?>"><?= esc($w['nama']) ?></option>
                  <?php endforeach ?>
                </select>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="ukuran_id" class="form-label">Ukuran <span class="text-danger">*</span></label>
                <select class="form-select" id="ukuran_id" name="ukuran_id" required>
                  <option value="">Pilih Ukuran</option>
                  <?php foreach($ukuran as $u): ?>
                    <option value="<?= $u['id'] ?>"><?= esc($u['nama']) ?></option>
                  <?php endforeach ?>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label for="hpp" class="form-label">HPP (Harga Pokok Produksi)</label>
                <input type="number" class="form-control" id="hpp" name="hpp"
                       placeholder="0" min="0" step="0.01" readonly>
                <div class="form-text">Dihitung otomatis berdasarkan bahan baku</div>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Bahan Baku yang Diperlukan:</label>
            <div class="border p-3 rounded">
              <div class="row mb-3">
                <div class="col-md-5">
                  <select class="form-select" id="bahan_baku_select">
                    <option value="">Pilih Bahan Baku</option>
                    <?php foreach($bahan_baku as $b): ?>
                      <option value="<?= $b['id'] ?>" data-harga="<?= $b['harga'] ?>"><?= esc($b['nama']) ?> (Stok: <?= number_format($b['stok'], 0, ',', '.') ?>)</option>
                    <?php endforeach ?>
                  </select>
                </div>
                <div class="col-md-2">
                  <input type="number" class="form-control" id="qty_bahan" placeholder="Qty" min="0" step="0.01">
                </div>
                <div class="col-md-3">
                  <button type="button" class="btn btn-primary w-100" onclick="addBahanBaku()">
                    <i class="bi bi-plus-lg me-2"></i>Tambah ke Tabel
                  </button>
                </div>
              </div>

              <!-- Tabel Detail Bahan Baku -->
              <div class="table-responsive">
                <table class="table table-bordered" id="bahan-table">
                  <thead class="table-light">
                    <tr>
                      <th>Nama Bahan Baku</th>
                      <th class="text-center">Qty</th>
                      <th class="text-end">Harga</th>
                      <th class="text-end">Subtotal</th>
                      <th class="text-center" width="80">Aksi</th>
                    </tr>
                  </thead>
                  <tbody id="bahan-table-body">
                    <!-- Baris bahan baku akan ditambahkan di sini -->
                  </tbody>
                </table>
              </div>

              <div class="mt-2 text-end">
                <strong class="fs-5">Total HPP: Rp <span id="total_hpp_display">0</span></strong>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-check-circle me-2"></i>Simpan
            </button>
            <a href="<?= site_url('produksi/resep-barang-produksi') ?>" class="btn btn-secondary">
              <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
let bahanCounter = 0;
let totalHPP = 0;

function addBahanBaku() {
    const select = document.getElementById('bahan_baku_select');
    const qtyInput = document.getElementById('qty_bahan');
    const tableBody = document.getElementById('bahan-table-body');
    const hppInput = document.getElementById('hpp');

    const bahanId = select.value;
    const qty = parseFloat(qtyInput.value) || 0;

    if (!bahanId || !qty) {
        alert('Pilih bahan baku dan masukkan qty terlebih dahulu');
        return;
    }

    // Cari nama bahan baku dan harga
    const option = select.options[select.selectedIndex];
    const bahanNama = option.textContent.split(' (Stok:')[0]; // Ambil nama saja
    const harga = parseFloat(option.getAttribute('data-harga')) || 0;

    bahanCounter++;
    const subtotal = qty * harga;
    totalHPP += subtotal;

    // Buat baris tabel baru
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>
            <input type="hidden" name="bahan_baku_id[]" value="${bahanId}">
            ${bahanNama}
        </td>
        <td class="text-center">
            <input type="hidden" name="qty_bahan[]" value="${qty}">
            ${qty}
        </td>
        <td class="text-end">
            Rp ${formatCurrency(harga).replace('Rp', '').trim()}
        </td>
        <td class="text-end" id="subtotal-${bahanCounter}">
            Rp ${formatCurrency(subtotal).replace('Rp', '').trim()}
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeBahanBaku(this, ${subtotal}, ${bahanCounter})">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;

    tableBody.appendChild(row);
    updateTotalHPP();

    // Reset form
    select.value = '';
    qtyInput.value = '';
}

function removeBahanBaku(button, subtotal, counter) {
    button.closest('tr').remove();
    totalHPP -= subtotal;
    updateTotalHPP();
}

function updateTotalHPP() {
    document.getElementById('total_hpp_display').textContent = formatCurrency(totalHPP);
    document.getElementById('hpp').value = totalHPP;
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
}
</script>

<?= $this->endSection() ?>