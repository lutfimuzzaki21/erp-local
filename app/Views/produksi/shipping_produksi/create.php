<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
          <i class="bi bi-truck me-2"></i>
          Kirim Barang ke Branch
        </h5>
      </div>
      <div class="card-body">
        <form action="<?= site_url('produksi/shipping-produksi/store') ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label for="data_barang_produksi_id" class="form-label">Barang Produksi <span class="text-danger">*</span></label>
            <select class="form-select" id="data_barang_produksi_id" name="data_barang_produksi_id" required onchange="updateMaxQty()">
              <option value="">Pilih Barang</option>
              <?php foreach($data_barang_produksi as $barang): ?>
                <option value="<?= $barang['id'] ?>" data-stok="<?= $barang['stok'] ?>" data-hpp="<?= $barang['hpp'] ?>">
                  <?= esc($barang['nama_barang']) ?> (Stok: <?= (int)$barang['stok'] ?>, HPP: Rp <?= number_format($barang['hpp'], 0, ',', '.') ?>)
                </option>
              <?php endforeach ?>
            </select>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="qty" class="form-label">Qty Kirim <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="qty" name="qty"
                       required placeholder="0" min="1" max="" onchange="hitungHargaBeli()">
                <div class="form-text">Stok tersedia: <span id="stok-tersedia">-</span></div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label for="branch_id" class="form-label">Branch Tujuan <span class="text-danger">*</span></label>
                <select class="form-select" id="branch_id" name="branch_id" required>
                  <option value="">Pilih Branch</option>
                  <?php foreach($branches as $branch): ?>
                    <option value="<?= $branch['id'] ?>">
                      <?= esc($branch['name']) ?>
                    </option>
                  <?php endforeach ?>
                </select>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="biaya_layanan" class="form-label">Biaya Layanan (per unit)</label>
                <input type="number" class="form-control" id="biaya_layanan" name="biaya_layanan"
                       placeholder="0" min="0" value="0" onchange="hitungHargaBeli()">
                <div class="form-text">Biaya tambahan per unit barang</div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Harga Beli di Branch</label>
                <div class="alert alert-secondary mb-0">
                  <small class="text-muted">HPP: Rp <span id="display-hpp">0</span></small><br>
                  <small class="text-muted">Biaya Layanan: Rp <span id="display-biaya">0</span></small><br>
                  <strong>Total: Rp <span id="display-harga-beli">0</span> x <span id="display-qty">0</span> unit</strong>
                </div>
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label for="tanggal_kirim" class="form-label">Tanggal Kirim <span class="text-danger">*</span></label>
            <input type="date" class="form-control" id="tanggal_kirim" name="tanggal_kirim"
                   required value="<?= date('Y-m-d') ?>">
          </div>

          <div class="mb-3">
            <label for="notes" class="form-label">Catatan</label>
            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Catatan tambahan..."></textarea>
          </div>

          <div class="alert alert-info">
            <strong>Catatan:</strong> Barang yang dikirim akan otomatis mengurangi stok di produksi dan akan tersedia di inventarisasi branch setelah diterima.
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-send me-2"></i>Kirim Barang
            </button>
            <a href="<?= site_url('produksi/shipping-produksi') ?>" class="btn btn-secondary">
              <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function updateMaxQty() {
    const select = document.getElementById('data_barang_produksi_id');
    const qtyInput = document.getElementById('qty');
    const stokDisplay = document.getElementById('stok-tersedia');

    if (select.selectedIndex > 0) {
        const option = select.options[select.selectedIndex];
        const stok = parseInt(option.getAttribute('data-stok')) || 0;
        qtyInput.max = stok;
        stokDisplay.textContent = stok + ' unit';
        qtyInput.value = '';
        hitungHargaBeli();
    } else {
        qtyInput.max = '';
        stokDisplay.textContent = '-';
        qtyInput.value = '';
        hitungHargaBeli();
    }
}

function hitungHargaBeli() {
    const select = document.getElementById('data_barang_produksi_id');
    const qty = parseFloat(document.getElementById('qty').value) || 0;
    const biayaLayanan = parseFloat(document.getElementById('biaya_layanan').value) || 0;
    
    if (select.selectedIndex > 0) {
        const option = select.options[select.selectedIndex];
        const hpp = parseFloat(option.getAttribute('data-hpp')) || 0;
        const hargaBeli = hpp + biayaLayanan;
        
        document.getElementById('display-hpp').textContent = hpp.toLocaleString('id-ID');
        document.getElementById('display-biaya').textContent = biayaLayanan.toLocaleString('id-ID');
        document.getElementById('display-harga-beli').textContent = hargaBeli.toLocaleString('id-ID');
        document.getElementById('display-qty').textContent = qty;
    } else {
        document.getElementById('display-hpp').textContent = '0';
        document.getElementById('display-biaya').textContent = '0';
        document.getElementById('display-harga-beli').textContent = '0';
        document.getElementById('display-qty').textContent = '0';
    }
}

document.getElementById('qty').addEventListener('input', function() {
    const max = parseInt(this.max);
    const value = parseInt(this.value);

    if (value > max) {
        this.value = max;
        alert('Qty tidak boleh melebihi stok tersedia');
    }
});
</script>

<?= $this->endSection() ?>