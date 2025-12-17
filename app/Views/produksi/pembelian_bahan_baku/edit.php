<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-10">
    <div class="card shadow-sm">
      <div class="card-header bg-warning text-white">
        <h5 class="mb-0">
          <i class="bi bi-pencil me-2"></i>
          Edit Pembelian Bahan Baku
        </h5>
      </div>
      <div class="card-body">
        <form action="#" method="post">
          <?= csrf_field() ?>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label for="supplier_id" class="form-label">Supplier <span class="text-danger">*</span></label>
                <select class="form-select" id="supplier_id" name="supplier_id" required>
                  <option value="">Pilih Supplier</option>
                  <!-- Data supplier akan diisi dari controller -->
                </select>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Detail Bahan Baku:</label>
            <div class="border p-3 rounded">
              <div class="row">
                <div class="col-md-5">
                  <select class="form-select" id="bahan_baku_select">
                    <option value="">Pilih Bahan Baku</option>
                    <!-- Data bahan baku akan diisi dari controller -->
                  </select>
                </div>
                <div class="col-md-3">
                  <input type="number" class="form-control" id="qty" placeholder="Qty" min="0" step="0.01">
                </div>
                <div class="col-md-3">
                  <input type="number" class="form-control" id="harga" placeholder="Harga" min="0" step="0.01">
                </div>
                <div class="col-md-1">
                  <button type="button" class="btn btn-primary w-100" onclick="addBahanBaku()">
                    <i class="bi bi-plus"></i>
                  </button>
                </div>
              </div>
              <div id="bahan-list" class="mt-2">
                <!-- Bahan baku yang dipilih akan ditampilkan di sini -->
              </div>
              <div class="mt-2">
                <strong>Total: Rp <span id="total_display">0</span></strong>
                <input type="hidden" id="total" name="total">
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning">
              <i class="bi bi-check-circle me-2"></i>Update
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
let totalAmount = 0;

function addBahanBaku() {
    const select = document.getElementById('bahan_baku_select');
    const qtyInput = document.getElementById('qty');
    const hargaInput = document.getElementById('harga');
    const bahanList = document.getElementById('bahan-list');

    const bahanId = select.value;
    const qty = parseFloat(qtyInput.value) || 0;
    const harga = parseFloat(hargaInput.value) || 0;

    if (!bahanId || !qty || !harga) {
        alert('Pilih bahan baku dan masukkan qty serta harga terlebih dahulu');
        return;
    }

    // Cari nama bahan baku
    const option = select.options[select.selectedIndex];
    const bahanNama = option.textContent;

    const subtotal = qty * harga;
    totalAmount += subtotal;

    const bahanDiv = document.createElement('div');
    bahanDiv.className = 'd-flex gap-2 mb-2 align-items-center';
    bahanDiv.innerHTML = `
        <input type="hidden" name="bahan_baku_id[]" value="${bahanId}">
        <input type="hidden" name="qty[]" value="${qty}">
        <input type="hidden" name="harga[]" value="${harga}">
        <span class="flex-grow-1">${bahanNama} - Qty: ${qty} - Harga: Rp ${formatCurrency(harga)} - Subtotal: Rp ${formatCurrency(subtotal)}</span>
        <button type="button" class="btn btn-sm btn-danger" onclick="removeBahanBaku(this, ${subtotal})">
            <i class="bi bi-trash"></i> Hapus
        </button>
    `;

    bahanList.appendChild(bahanDiv);
    updateTotal();

    // Reset form
    select.value = '';
    qtyInput.value = '';
    hargaInput.value = '';
}

function removeBahanBaku(button, subtotal) {
    button.closest('.d-flex').remove();
    totalAmount -= subtotal;
    updateTotal();
}

function updateTotal() {
    document.getElementById('total_display').textContent = formatCurrency(totalAmount);
    document.getElementById('total').value = totalAmount;
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
}
</script>

<?= $this->endSection() ?>