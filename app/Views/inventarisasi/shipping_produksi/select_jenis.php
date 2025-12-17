<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Pilih Jenis Penerimaan Barang</h5>
                    <p class="card-subtitle text-muted">Barang: <?= esc($shipping['nama_barang'] ?? 'N/A') ?> | Qty: <?= esc($shipping['qty']) ?></p>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= esc($action) ?>">
                        <div class="mb-4">
                            <label class="form-label fs-6 fw-bold">Jenis Penerimaan:</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card border-primary">
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="jenis" id="barang_baru" value="barang_baru" checked>
                                                <label class="form-check-label fw-bold" for="barang_baru">
                                                    <i class="fas fa-plus-circle text-primary me-2"></i>Barang Baru
                                                </label>
                                            </div>
                                            <small class="text-muted d-block mt-2">
                                                Pilih ini jika barang ini belum pernah ada di inventaris sebelumnya.
                                                Sistem akan membuat data master baru dan variant barang.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-success">
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="jenis" id="restok" value="restok">
                                                <label class="form-check-label fw-bold" for="restok">
                                                    <i class="fas fa-recycle text-success me-2"></i>Restok
                                                </label>
                                            </div>
                                            <small class="text-muted d-block mt-2">
                                                Pilih ini jika barang sudah ada di inventaris dan hanya menambah stok.
                                                Sistem hanya akan membuat pembelian tanpa membuat data barang baru.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check me-2"></i>Proses Penerimaan
                            </button>
                            <a href="<?= site_url('inventarisasi/shipping-produksi') ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
.card {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.form-check-input:checked {
    background-color: var(--bs-primary);
    border-color: var(--bs-primary);
}

.card.border-primary .form-check-input:checked {
    background-color: var(--bs-primary);
    border-color: var(--bs-primary);
}

.card.border-success .form-check-input:checked {
    background-color: var(--bs-success);
    border-color: var(--bs-success);
}
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Auto-submit form when jenis is selected (optional enhancement)
    $('input[name="jenis"]').on('change', function() {
        // Optional: auto-submit on selection
        // $(this).closest('form').submit();
    });
});
</script>
<?= $this->endSection() ?>