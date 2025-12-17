<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="container-fluid p-0">
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3><strong>Tambah Retur</strong> Supplier</h3>
        </div>

        <div class="col-auto ms-auto text-end mt-n1">
            <a href="<?= site_url('inventarisasi/return-supplier') ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <?php if (session()->getFlashdata('errors')) : ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= site_url('inventarisasi/return-supplier/store') ?>" method="post" id="formRetur">
                        <?= csrf_field() ?>
                        
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-9">
                                <label for="alasan" class="form-label">Alasan Retur</label>
                                <textarea class="form-control" id="alasan" name="alasan" rows="1" required></textarea>
                            </div>
                        </div>

                        <div class="table-responsive mb-3">
                            <table class="table table-bordered table-hover" id="returTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>SKU</th>
                                        <th>Barang</th>
                                        <th>Supplier</th>
                                        <th>Stok Tersedia</th>
                                        <th style="width: 150px;">Jumlah Retur</th>
                                        <th style="width: 50px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr id="emptyRow">
                                        <td colspan="6" class="text-center">Belum ada barang yang ditambahkan</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6">
                                            <button type="button" class="btn btn-success btn-sm" id="btnTambahBarang">
                                                <i class="bi bi-plus-circle"></i> Tambah Barang
                                            </button>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary" id="btnSimpan">
                                <i class="bi bi-save"></i> Simpan Retur
                            </button>
                        </div>
                    </form>

                    <!-- Modal Tambah Barang -->
                    <div class="modal fade" id="modalTambahBarang" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Tambah Barang</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Pilih Barang</label>
                                        <select class="form-select select2" id="modalBarangId">
                                            <option value="">Pilih Barang</option>
                                            <?php foreach ($barang_list as $barang) : ?>
                                                <option value="<?= $barang['id'] ?>" 
                                                    data-nama="<?= esc($barang['nama']) ?>"
                                                    data-supplier="<?= esc($barang['nama_supplier'] ?? 'Tidak ada') ?>"
                                                    data-stok="<?= $barang['stok'] ?>"
                                                    data-sku="<?= esc($barang['sku']) ?>">
                                                    [<?= esc($barang['sku']) ?>] <?= esc($barang['nama']) ?> 
                                                    (Supplier: <?= esc($barang['nama_supplier'] ?? 'Tidak ada') ?>) 
                                                    - Stok: <?= $barang['stok'] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Jumlah Retur</label>
                                        <input type="number" class="form-control" id="modalJumlah" min="1">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="button" class="btn btn-primary" id="btnTambahKeTable">Tambahkan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->section('scripts') ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Inisialisasi Select2
    $('.select2').select2({
        width: '100%',
        placeholder: 'Pilih Barang',
        dropdownParent: $('#modalTambahBarang')
    });

    // Event handler untuk tombol Tambah Barang
    $('#btnTambahBarang').click(function() {
        $('#modalTambahBarang').modal('show');
    });

    // Event handler saat barang dipilih di modal
    $('#modalBarangId').on('change', function() {
        var selectedOption = $(this).find('option:selected');
        var stok = selectedOption.data('stok');
        $('#modalJumlah').attr('max', stok);
    });

    // Validasi jumlah di modal
    $('#modalJumlah').on('input', function() {
        var selectedOption = $('#modalBarangId').find('option:selected');
        var stok = parseInt(selectedOption.data('stok') || 0);
        var jumlah = parseInt($(this).val() || 0);
        
        if (jumlah > stok) {
            alert('Jumlah retur tidak boleh melebihi stok tersedia');
            $(this).val(stok);
        }
    });

    // Event handler untuk tombol Tambahkan di modal
    $('#btnTambahKeTable').click(function() {
        var barangId = $('#modalBarangId').val();
        var jumlah = $('#modalJumlah').val();
        
        if (!barangId || !jumlah) {
            alert('Silakan pilih barang dan masukkan jumlah');
            return;
        }

        // Check if item already exists in table
        var exists = false;
        $('#returTable tbody tr').each(function() {
            var existingId = $(this).find('input[name="barang_id[]"]').val();
            if (existingId === barangId) {
                exists = true;
                return false; // break the loop
            }
        });
        
        if (exists) {
            alert('Barang ini sudah ditambahkan ke dalam tabel');
            return;
        }

        var selectedOption = $('#modalBarangId').find('option:selected');
        var barangNama = selectedOption.data('nama');
        var supplier = selectedOption.data('supplier');
        var stok = selectedOption.data('stok');

        // Hapus pesan "empty row" jika ada
        $('#emptyRow').remove();

        // Tambahkan row baru ke tabel
        var sku = selectedOption.data('sku');
        var newRow = `
            <tr>
                <td>${sku}</td>
                <td>
                    ${barangNama}
                    <input type="hidden" name="barang_id[]" value="${barangId}">
                </td>
                <td>${supplier}</td>
                <td>${stok}</td>
                <td>
                    <input type="number" class="form-control form-control-sm" name="jumlah[]" 
                           value="${jumlah}" min="1" max="${stok}" required>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm btnHapus">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#returTable tbody').append(newRow);

        // Reset modal dan tutup
        $('#modalBarangId').val('').trigger('change');
        $('#modalJumlah').val('');
        $('#modalTambahBarang').modal('hide');
    });

    // Event handler untuk tombol hapus
    $(document).on('click', '.btnHapus', function() {
        $(this).closest('tr').remove();
        if ($('#returTable tbody tr').length === 0) {
            $('#returTable tbody').html('<tr id="emptyRow"><td colspan="6" class="text-center">Belum ada barang yang ditambahkan</td></tr>');
        }
    });

    // Validasi form sebelum submit
    $('#formRetur').on('submit', function(e) {
        if ($('#returTable tbody tr#emptyRow').length) {
            e.preventDefault();
            alert('Silakan tambahkan minimal satu barang');
            return false;
        }
    });
});
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>