<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Kelola Bank EDC & Transfer</h3>
                    <div class="card-tools">
                        <a href="/inventarisasi/keuangan" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBankModal">
                            <i class="fas fa-plus"></i> Tambah Bank
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Bank</th>
                                    <th>Jenis</th>
                                    <th>No Rekening</th>
                                    <th>Atas Nama</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($banks as $key => $bank): ?>
                                <tr>
                                    <td><?= $key + 1 ?></td>
                                    <td><?= $bank['nama_bank'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= $bank['jenis'] == 'EDC' ? 'primary' : 'success' ?>">
                                            <?= $bank['jenis'] ?>
                                        </span>
                                    </td>
                                    <td><?= $bank['no_rekening'] ?></td>
                                    <td><?= $bank['atas_nama'] ?></td>
                                    <td>
                                        <span class="badge bg-success">Aktif</span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" 
                                                onclick="editBank(<?= $bank['id'] ?>, '<?= $bank['nama_bank'] ?>', '<?= $bank['jenis'] ?>', '<?= $bank['no_rekening'] ?>', '<?= $bank['atas_nama'] ?>')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" 
                                                onclick="deleteBank(<?= $bank['id'] ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Bank -->
<div class="modal fade" id="addBankModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/inventarisasi/keuangan/store-banks" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Bank</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Bank <span class="text-danger">*</span></label>
                        <input type="text" name="nama_bank" class="form-control" required placeholder="Contoh: BCA, Mandiri, BRI">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis <span class="text-danger">*</span></label>
                        <select name="jenis" class="form-control" required>
                            <option value="">Pilih Jenis</option>
                            <option value="EDC">EDC</option>
                            <option value="Transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No Rekening <span class="text-danger">*</span></label>
                        <input type="text" name="no_rekening" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Atas Nama <span class="text-danger">*</span></label>
                        <input type="text" name="atas_nama" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Bank -->
<div class="modal fade" id="editBankModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/inventarisasi/keuangan/update-banks" method="POST" id="editBankForm">
                <input type="hidden" name="id" id="edit_bank_id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Bank</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Bank <span class="text-danger">*</span></label>
                        <input type="text" name="nama_bank" id="edit_nama_bank" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis <span class="text-danger">*</span></label>
                        <select name="jenis" id="edit_jenis" class="form-control" required>
                            <option value="EDC">EDC</option>
                            <option value="Transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No Rekening <span class="text-danger">*</span></label>
                        <input type="text" name="no_rekening" id="edit_no_rekening" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Atas Nama <span class="text-danger">*</span></label>
                        <input type="text" name="atas_nama" id="edit_atas_nama" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editBank(id, namaBank, jenis, noRek, atasNama) {
    document.getElementById('edit_bank_id').value = id;
    document.getElementById('edit_nama_bank').value = namaBank;
    document.getElementById('edit_jenis').value = jenis;
    document.getElementById('edit_no_rekening').value = noRek;
    document.getElementById('edit_atas_nama').value = atasNama;
    var editModal = new bootstrap.Modal(document.getElementById('editBankModal'));
    editModal.show();
}

function deleteBank(id) {
    if (confirm('Yakin ingin menghapus bank ini?')) {
        window.location.href = '/inventarisasi/keuangan/delete-bank/' + id;
    }
}
</script>

<?= $this->endSection() ?>
