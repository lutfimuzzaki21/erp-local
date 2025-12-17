<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-10">
    <div class="card shadow-sm">
      <div class="card-header bg-warning text-white">
        <h5 class="mb-0">
          <i class="bi bi-pencil me-2"></i>
          Edit Resep Barang Produksi
        </h5>
      </div>
      <div class="card-body">
        <form action="#" method="post">
          <?= csrf_field() ?>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="resep_master_id" class="form-label">Resep Master <span class="text-danger">*</span></label>
                <select class="form-select" id="resep_master_id" name="resep_master_id" required>
                  <option value="">Pilih Resep Master</option>
                  <!-- Data akan diisi dari controller -->
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label for="warna_id" class="form-label">Warna <span class="text-danger">*</span></label>
                <select class="form-select" id="warna_id" name="warna_id" required>
                  <option value="">Pilih Warna</option>
                  <!-- Data akan diisi dari controller -->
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
                  <!-- Data akan diisi dari controller -->
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label for="hpp" class="form-label">HPP (Harga Pokok Produksi)</label>
                <input type="number" class="form-control" id="hpp" name="hpp"
                       placeholder="0" min="0" step="0.01">
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Bahan Baku yang Diperlukan:</label>
            <div class="border p-3 rounded">
              <div class="row">
                <div class="col-md-6">
                  <select class="form-select" id="bahan_baku_select">
                    <option value="">Pilih Bahan Baku</option>
                    <!-- Data akan diisi dari controller -->
                  </select>
                </div>
                <div class="col-md-4">
                  <input type="number" class="form-control" id="qty_bahan" placeholder="Qty" min="0" step="0.01">
                </div>
                <div class="col-md-2">
                  <button type="button" class="btn btn-primary w-100" onclick="addBahanBaku()">
                    <i class="bi bi-plus"></i> Tambah
                  </button>
                </div>
              </div>
              <div id="bahan-list" class="mt-2">
                <!-- Bahan baku yang dipilih akan ditampilkan di sini -->
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning">
              <i class="bi bi-check-circle me-2"></i>Update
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
function addBahanBaku() {
    const select = document.getElementById('bahan_baku_select');
    const qtyInput = document.getElementById('qty_bahan');
    const bahanList = document.getElementById('bahan-list');

    const bahanId = select.value;
    const qty = qtyInput.value;

    if (!bahanId || !qty) {
        alert('Pilih bahan baku dan masukkan qty terlebih dahulu');
        return;
    }

    // Cari nama bahan baku
    const option = select.options[select.selectedIndex];
    const bahanNama = option.textContent;

    const bahanDiv = document.createElement('div');
    bahanDiv.className = 'd-flex gap-2 mb-2 align-items-center';
    bahanDiv.innerHTML = `
        <input type="hidden" name="bahan_baku_id[]" value="${bahanId}">
        <input type="hidden" name="qty_bahan[]" value="${qty}">
        <span class="flex-grow-1">${bahanNama} - Qty: ${qty}</span>
        <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.d-flex').remove()">
            <i class="bi bi-trash"></i> Hapus
        </button>
    `;

    bahanList.appendChild(bahanDiv);

    // Reset form
    select.value = '';
    qtyInput.value = '';
}
</script>

<?= $this->endSection() ?>