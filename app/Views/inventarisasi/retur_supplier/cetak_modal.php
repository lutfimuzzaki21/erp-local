<?php
// Modal untuk cetak retur supplier
// Dipanggil sebagai partial atau ditampilkan di view utama
?>

<!-- Modal Cetak Retur -->
<div class="modal fade" id="modalCetakRetur" tabindex="-1" aria-labelledby="modalCetakReturLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCetakReturLabel">
                    <i class="bi bi-printer"></i> Cetak Laporan Retur Supplier
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formCetakRetur" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Pilih tanggal untuk menampilkan retur yang dikeluarkan pada periode tersebut
                    </div>

                    <div class="mb-3">
                        <label for="cetakTanggalAwal" class="form-label">Tanggal Awal <span class="text-danger">*</span></label>
                        <input 
                            type="date" 
                            class="form-control" 
                            id="cetakTanggalAwal" 
                            name="tanggal_awal" 
                            required
                        >
                        <small class="form-text text-muted">Pilih tanggal awal periode retur</small>
                    </div>

                    <div class="mb-3">
                        <label for="cetakTanggalAkhir" class="form-label">Tanggal Akhir <span class="text-danger">*</span></label>
                        <input 
                            type="date" 
                            class="form-control" 
                            id="cetakTanggalAkhir" 
                            name="tanggal_akhir" 
                            required
                        >
                        <small class="form-text text-muted">Pilih tanggal akhir periode retur</small>
                    </div>

                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> 
                        <small>
                            <strong>Perhatian:</strong> 
                            <br>
                            • Format laporan akan mencakup semua cabang
                            <br>
                            • Hanya retur dengan tanggal dalam range yang dipilih yang akan ditampilkan
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="btnCetakPDF">
                        <i class="bi bi-file-pdf"></i> Cetak PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Handle tombol cetak PDF
document.getElementById('btnCetakPDF')?.addEventListener('click', function(e) {
    e.preventDefault();
    
    const tanggalAwal = document.getElementById('cetakTanggalAwal').value;
    const tanggalAkhir = document.getElementById('cetakTanggalAkhir').value;
    const csrf = document.querySelector('input[name="<?= csrf_token() ?>"]')?.value;

    // Validasi
    if (!tanggalAwal || !tanggalAkhir) {
        alert('Harap isi tanggal awal dan tanggal akhir');
        return false;
    }

    if (new Date(tanggalAwal) > new Date(tanggalAkhir)) {
        alert('Tanggal awal tidak boleh lebih besar dari tanggal akhir');
        return false;
    }

    // Show loading
    const btn = this;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
    btn.disabled = true;

    // Submit via fetch untuk download PDF
    fetch('<?= site_url("inventarisasi/return-supplier/export-pdf") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            'tanggal_awal': tanggalAwal,
            'tanggal_akhir': tanggalAkhir,
            '<?= csrf_token() ?>': csrf
        })
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(data => {
                throw new Error(data.message || 'Gagal generate PDF');
            });
        }
        return response.blob();
    })
    .then(blob => {
        // Buat download link
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'Retur-Supplier-' + new Date().toISOString().slice(0,10) + '.pdf';
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        a.remove();

        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalCetakRetur'));
        modal.hide();

        // Restore button
        btn.innerHTML = originalText;
        btn.disabled = false;
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal generate PDF: ' + error.message);
        
        // Restore button
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
});

// Fungsi untuk membuka modal cetak
function openCetakReturModal() {
    const modal = new bootstrap.Modal(document.getElementById('modalCetakRetur'));
    modal.show();
}
</script>

