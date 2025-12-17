<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Kelola Jenis Pengeluaran</h3>
                    <div class="card-tools">
                        <a href="/inventarisasi/keuangan" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addJenisModal">
                            <i class="fas fa-plus"></i> Tambah Jenis Pengeluaran
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Jenis</th>
                                    <th>Deskripsi</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($jenis as $key => $item): ?>
                                <tr>
                                    <td><?= $key + 1 ?></td>
                                    <td><?= $item['nama_jenis'] ?></td>
                                    <td><?= $item['deskripsi'] ?></td>
                                    <td>
                                        <span class="badge bg-success">Aktif</span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" 
                                                onclick="editJenis(<?= $item['id'] ?>, '<?= $item['nama_jenis'] ?>', '<?= $item['deskripsi'] ?>')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" 
                                                onclick="deleteJenis(<?= $item['id'] ?>)">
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

<!-- Modal Tambah Jenis -->
<div class="modal fade" id="addJenisModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/inventarisasi/keuangan/store-pengeluaran-jenis" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Jenis Pengeluaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Jenis <span class="text-danger">*</span></label>
                        <input type="text" name="nama_jenis" class="form-control" required 
                               placeholder="Contoh: Operasional, Marketing, Transportasi">
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" 
                                  placeholder="Deskripsi jenis pengeluaran (opsional)"></textarea>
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

<!-- Modal Edit Jenis -->
<div class="modal fade" id="editJenisModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/inventarisasi/keuangan/update-pengeluaran-jenis" method="POST" id="editJenisForm">
                <input type="hidden" name="id" id="edit_jenis_id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Jenis Pengeluaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Jenis <span class="text-danger">*</span></label>
                        <input type="text" name="nama_jenis" id="edit_nama_jenis" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3"></textarea>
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
function editJenis(id, namaJenis, deskripsi) {
    document.getElementById('edit_jenis_id').value = id;
    document.getElementById('edit_nama_jenis').value = namaJenis;
    document.getElementById('edit_deskripsi').value = deskripsi;
    var editModal = new bootstrap.Modal(document.getElementById('editJenisModal'));
    editModal.show();
}

function deleteJenis(id) {
    if (confirm('Yakin ingin menghapus jenis pengeluaran ini?')) {
        window.location.href = '/inventarisasi/keuangan/delete-pengeluaran-jenis/' + id;
    }
}
</script>

<?= $this->endSection() ?>
