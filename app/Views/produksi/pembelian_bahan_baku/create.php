<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-10">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
          <i class="bi bi-plus-circle me-2"></i>
          Tambah Pembelian Bahan Baku Baru
        </h5>
      </div>
      <div class="card-body">
        <form action="<?= site_url('produksi/pembelian-bahan-baku/store') ?>" method="post">
          <?= csrf_field() ?>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="tanggal" name="tanggal"
                       required value="<?= date('Y-m-d') ?>">
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label for="supplier_id" class="form-label">Supplier</label>
                <select class="form-select" id="supplier_id" name="supplier_id">
                  <option value="">Tidak ada supplier (opsional)</option>
                  <?php foreach($suppliers as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= esc($s['nama']) ?></option>
                  <?php endforeach ?>
                </select>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Detail Bahan Baku:</label>
            <div class="border p-3 rounded">
              <div class="row mb-3">
                <div class="col-md-5">
                  <select class="form-select" id="bahan_baku_select" onchange="fillHarga()">
                    <option value="">Pilih Bahan Baku</option>
                    <?php foreach($bahan_baku as $b): ?>
                      <option value="<?= $b['id'] ?>" data-harga="<?= $b['harga'] ?>"><?= esc($b['nama']) ?> (Stok Saat Ini: <?= number_format($b['stok'], 0, ',', '.') ?>)</option>
                    <?php endforeach ?>
                  </select>
                </div>
                <div class="col-md-2">
                  <input type="number" class="form-control" id="qty" placeholder="Qty" min="0" step="0.01">
                </div>
                <div class="col-md-2">
                  <input type="number" class="form-control" id="harga" placeholder="Harga" min="0" step="0.01">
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
                <strong class="fs-5">Total: Rp <span id="total_display">0</span></strong>
                <input type="hidden" id="total" name="total">
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-check-circle me-2"></i>Simpan
            </button>
            <a href="<?= site_url('produksi/pembelian-bahan-baku') ?>" class="btn btn-secondary">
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
let totalAmount = 0;

function addBahanBaku() {
    const select = document.getElementById('bahan_baku_select');
    const qtyInput = document.getElementById('qty');
    const hargaInput = document.getElementById('harga');
    const tableBody = document.getElementById('bahan-table-body');

    const bahanId = select.value;
    const qty = parseFloat(qtyInput.value) || 0;
    let harga = parseFloat(hargaInput.value) || 0;

    // Jika harga kosong, ambil dari data-harga bahan baku
    if (!harga && bahanId) {
        const option = select.options[select.selectedIndex];
        harga = parseFloat(option.getAttribute('data-harga')) || 0;
    }

    if (!bahanId || !qty || !harga) {
        alert('Pilih bahan baku dan masukkan qty serta harga terlebih dahulu');
        return;
    }

    // Cari nama bahan baku
    const option = select.options[select.selectedIndex];
    const bahanNama = option.textContent.split(' (Stok Saat Ini:')[0]; // Ambil nama saja

    bahanCounter++;
    const subtotal = qty * harga;
    totalAmount += subtotal;

    // Buat baris tabel baru
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>
            <input type="hidden" name="bahan_baku_id[]" value="${bahanId}">
            ${bahanNama}
        </td>
        <td class="text-center">
            <input type="hidden" name="qty[]" value="${qty}">
            ${qty}
        </td>
        <td class="text-end">
            <input type="hidden" name="harga[]" value="${harga}">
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
    updateTotal();

    // Reset form
    select.value = '';
    qtyInput.value = '';
    hargaInput.value = ''; // Kosongkan harga agar bisa diisi ulang
}

function removeBahanBaku(button, subtotal, counter) {
    button.closest('tr').remove();
    totalAmount -= subtotal;
    updateTotal();
}

function updateTotal() {
    document.getElementById('total_display').textContent = formatCurrency(totalAmount);
    document.getElementById('total').value = totalAmount;
}

function fillHarga() {
    const select = document.getElementById('bahan_baku_select');
    const hargaInput = document.getElementById('harga');

    if (select.value) {
        const option = select.options[select.selectedIndex];
        const harga = option.getAttribute('data-harga');
        hargaInput.value = harga || '';
    }
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
}
</script>

<?= $this->endSection() ?>