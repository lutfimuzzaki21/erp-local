<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-md-10">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
          <i class="bi bi-plus-circle me-2"></i>
          Produksi Barang Baru
        </h5>
      </div>
      <div class="card-body">
        <form action="<?= site_url('produksi/produksi-barang/store') ?>" method="post">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label for="resep_barang_produksi_id" class="form-label">Resep Barang Produksi <span class="text-danger">*</span></label>
            <select class="form-select" id="resep_barang_produksi_id" name="resep_barang_produksi_id" required onchange="updateHPP()">
              <option value="">Pilih Resep Barang</option>
              <?php foreach($resep_barang as $r): ?>
                <option value="<?= $r['id'] ?>" data-hpp="<?= $r['hpp'] ?>">
                  <?= esc($r['nama_barang']) ?> (HPP: Rp <?= number_format($r['hpp'], 0, ',', '.') ?>)
                </option>
              <?php endforeach ?>
            </select>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="mb-3">
                <label for="qty_produksi" class="form-label">Qty Produksi <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="qty_produksi" name="qty_produksi"
                       required placeholder="0" min="1" onchange="calculateTotals()">
              </div>
            </div>

            <div class="col-md-4">
              <div class="mb-3">
                <label for="tanggal_mulai" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai"
                       required value="<?= date('Y-m-d') ?>">
              </div>
            </div>

            <div class="col-md-4">
              <div class="mb-3">
                <label for="tanggal_selesai" class="form-label">Tanggal Selesai Estimasi</label>
                <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai"
                       value="<?= date('Y-m-d', strtotime('+5 days')) ?>" readonly>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="ongkos_produksi" class="form-label">Ongkos Produksi per Unit <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="ongkos_produksi" name="ongkos_produksi"
                       required placeholder="0" min="0" step="0.01" onchange="calculateTotals()">
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Total Ongkos</label>
                <input type="text" class="form-control" id="total_ongkos_display" readonly>
                <input type="hidden" id="total_ongkos" name="total_ongkos">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">HPP per Unit</label>
                <input type="text" class="form-control" id="hpp_display" readonly>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Total HPP</label>
                <input type="text" class="form-control" id="total_hpp_display" readonly>
                <input type="hidden" id="total_hpp" name="total_hpp">
              </div>
            </div>
          </div>

          <div class="alert alert-info">
            <strong>Catatan:</strong> Sistem akan otomatis mengurangi stok bahan baku sesuai resep dan menambahkan hasil produksi ke data barang produksi.
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-check-circle me-2"></i>Produksi
            </button>
            <a href="<?= site_url('produksi/produksi-barang') ?>" class="btn btn-secondary">
              <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function updateHPP() {
    const select = document.getElementById('resep_barang_produksi_id');
    const option = select.options[select.selectedIndex];
    const hpp = option.getAttribute('data-hpp') || 0;

    document.getElementById('hpp_display').value = formatCurrency(hpp);
    calculateTotals();
}

function calculateTotals() {
    const qty = parseFloat(document.getElementById('qty_produksi').value) || 0;
    const ongkos = parseFloat(document.getElementById('ongkos_produksi').value) || 0;
    const select = document.getElementById('resep_barang_produksi_id');
    const option = select.options[select.selectedIndex];
    const hpp = parseFloat(option.getAttribute('data-hpp')) || 0;

    const totalOngkos = qty * ongkos;
    const totalHpp = qty * hpp;

    document.getElementById('total_ongkos_display').value = formatCurrency(totalOngkos);
    document.getElementById('total_ongkos').value = totalOngkos;
    document.getElementById('total_hpp_display').value = formatCurrency(totalHpp);
    document.getElementById('total_hpp').value = totalHpp;
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(amount);
}
</script>

<?= $this->endSection() ?>