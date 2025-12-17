<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-plus-circle me-2"></i>Buat Stok Opname Baru
                    </h5>
                </div>
                <div class="card-body">
                    <form action="/inventarisasi/stok-opname/store" method="post">
                        <?= csrf_field() ?>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nama_opname" class="form-label">Nama Stok Opname <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_opname" name="nama_opname"
                                       value="<?= old('nama_opname') ?>" required>
                                <div class="form-text">Contoh: Opname Bulan September 2024</div>
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal" class="form-label">Tanggal Opname <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal"
                                       value="<?= old('tanggal', date('Y-m-d')) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="branch_id" class="form-label">Cabang <span class="text-danger">*</span></label>
                            <select class="form-select" id="branch_id" name="branch_id" required>
                                <option value="">Pilih Cabang</option>
                                <?php foreach ($branches as $branch): ?>
                                    <option value="<?= $branch['id'] ?>"
                                            <?= (old('branch_id') == $branch['id'] || $current_branch_id == $branch['id']) ? 'selected' : '' ?>>
                                        <?= esc($branch['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"
                                      placeholder="Catatan tambahan untuk stok opname ini..."><?= old('notes') ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="/inventarisasi/stok-opname" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-2"></i>Buat Stok Opname
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Panel -->
            <div class="card mt-4 border-info">
                <div class="card-body">
                    <h6 class="card-title text-info">
                        <i class="bi bi-info-circle me-2"></i>Informasi Stok Opname
                    </h6>
                    <ul class="mb-0 small">
                        <li>Stok opname akan dibuat dalam status <strong>Draft</strong></li>
                        <li>Anda perlu memulai pengumpulan data setelah membuat opname</li>
                        <li>Multi-user: Beberapa pengguna dapat menginput data stok fisik</li>
                        <li>Admin akan mereview dan menyetujui hasil akhir</li>
                        <li>Laporan akan menampilkan selisih antara stok sistem vs fisik</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>