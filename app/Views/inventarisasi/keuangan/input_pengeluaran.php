<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Input Pengeluaran</h3>
                </div>
                <div class="card-body">
                    <form action="/inventarisasi/keuangan/store-pengeluaran" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal" class="form-control" 
                                           value="<?= date('Y-m-d') ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Jenis Pengeluaran <span class="text-danger">*</span></label>
                                    <select name="jenis_pengeluaran" class="form-control" required>
                                        <option value="">Pilih Jenis Pengeluaran</option>
                                        <?php foreach($jenis as $item): ?>
                                        <option value="<?= $item['id'] ?>"><?= $item['nama_jenis'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Jumlah <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="number" name="subtotal" class="form-control" 
                                               min="0" step="0.01" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Keterangan</label>
                                    <input type="text" name="keterangan" class="form-control" 
                                           placeholder="Keterangan pengeluaran (opsional)">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="/inventarisasi/keuangan" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Quick Add Jenis Pengeluaran -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Tambah Jenis Pengeluaran</h5>
                </div>
                <div class="card-body">
                    <form action="/inventarisasi/keuangan/store-pengeluaran-jenis" method="POST">
                        <div class="form-group">
                            <label>Nama Jenis</label>
                            <input type="text" name="nama_jenis" class="form-control form-control-sm" 
                                   placeholder="Contoh: Konsumsi" required>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control form-control-sm" rows="2" 
                                      placeholder="Deskripsi (opsional)"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm btn-block">
                            <i class="fas fa-plus"></i> Tambah Jenis
                        </button>
                    </form>
                </div>
            </div>

            <!-- Jenis Pengeluaran yang Tersedia -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title">Jenis Pengeluaran</h6>
                </div>
                <div class="card-body p-2">
                    <?php if(empty($jenis)): ?>
                    <div class="text-center text-muted">
                        <i class="fas fa-info-circle"></i><br>
                        Belum ada jenis pengeluaran.<br>
                        Tambah jenis pengeluaran di form sebelah kiri.
                    </div>
                    <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach($jenis as $item): ?>
                        <div class="list-group-item p-2">
                            <strong class="text-sm"><?= $item['nama_jenis'] ?></strong>
                            <?php if($item['deskripsi']): ?>
                            <br><small class="text-muted"><?= $item['deskripsi'] ?></small>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pengeluaran Hari Ini -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title">Pengeluaran Hari Ini</h6>
                </div>
                <div class="card-body p-2">
                    <!-- This will be populated via AJAX or additional controller method -->
                    <div id="pengeluaran-hari-ini">
                        <div class="text-center text-muted">
                            <i class="fas fa-spinner fa-spin"></i> Loading...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Format number input
    $('input[name="subtotal"]').on('input', function() {
        let value = $(this).val();
        if (value) {
            $(this).val(parseFloat(value).toFixed(0));
        }
    });

    // Load pengeluaran hari ini
    loadPengeluaranHariIni();
});

function loadPengeluaranHariIni() {
    fetch('/inventarisasi/keuangan/pengeluaran-hari-ini')
        .then(response => response.json())
        .then(data => {
            let html = '';
            if (data.pengeluaran && data.pengeluaran.length > 0) {
                let total = 0;
                data.pengeluaran.forEach(item => {
                    html += `
                        <div class="d-flex justify-content-between align-items-center py-1">
                            <div>
                                <small class="font-weight-bold">${item.sumber}</small>
                                ${item.keterangan ? '<br><small class="text-muted">' + item.keterangan + '</small>' : ''}
                            </div>
                            <span class="text-danger">Rp ${formatNumber(item.subtotal)}</span>
                        </div>
                    `;
                    total += parseFloat(item.subtotal);
                });
                html += `
                    <hr class="my-2">
                    <div class="d-flex justify-content-between font-weight-bold">
                        <span>Total</span>
                        <span class="text-danger">Rp ${formatNumber(total)}</span>
                    </div>
                `;
            } else {
                html = '<div class="text-center text-muted"><small>Belum ada pengeluaran hari ini</small></div>';
            }
            document.getElementById('pengeluaran-hari-ini').innerHTML = html;
        })
        .catch(error => {
            document.getElementById('pengeluaran-hari-ini').innerHTML = 
                '<div class="text-center text-danger"><small>Error loading data</small></div>';
        });
}

function formatNumber(num) {
    return parseFloat(num).toLocaleString('id-ID');
}
</script>

<?= $this->endSection() ?>