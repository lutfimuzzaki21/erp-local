<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Input Form -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Input Data EDC & Transfer Baru</h3>
                </div>
                <div class="card-body">
                    <form action="/inventarisasi/keuangan/store-edc-transfer" method="POST">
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
                                    <label>Sumber Bank <span class="text-danger">*</span></label>
                                    <select name="sumber" class="form-control" required>
                                        <option value="">Pilih Bank</option>
                                        <?php foreach($banks as $bank): ?>
                                        <option value="<?= $bank['id'] ?>">
                                            <?= $bank['jenis'] ?> - <?= $bank['nama_bank'] ?> (<?= $bank['no_rekening'] ?>)
                                        </option>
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
                                    <label>Nama Pengirim</label>
                                    <input type="text" name="nama_pengirim" class="form-control" 
                                           placeholder="Opsional - untuk transfer">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3" 
                                      placeholder="Keterangan tambahan (opsional)"></textarea>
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
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Import dari Excel</h5>
                </div>
                <div class="card-body">
                    <form action="/inventarisasi/keuangan/import-excel" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Jenis Data</label>
                            <select name="jenis" class="form-control" required>
                                <option value="">Pilih Jenis</option>
                                <option value="EDC">EDC</option>
                                <option value="Transfer">Transfer</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>File Excel</label>
                            <input type="file" name="excel_file" class="form-control-file" 
                                   accept=".xlsx,.xls" required>
                            <small class="form-text text-muted">
                                Format Excel:<br>
                                <strong>Kolom A:</strong> Tanggal (YYYY-MM-DD)<br>
                                <strong>Kolom B:</strong> Nama Bank<br>
                                <strong>Kolom C:</strong> Jumlah<br>
                                <strong>Kolom D:</strong> Nama Pengirim (opsional)
                            </small>
                        </div>

                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-upload"></i> Import Excel
                        </button>
                    </form>
                </div>
            </div>

            <!-- Info Bank yang Terdaftar -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title">Bank Terdaftar</h6>
                </div>
                <div class="card-body p-2">
                    <?php if(empty($banks)): ?>
                    <div class="text-center text-muted">
                        <i class="fas fa-info-circle"></i><br>
                        Belum ada bank terdaftar.<br>
                        <a href="/inventarisasi/keuangan/manage-banks" class="btn btn-sm btn-primary mt-2">
                            Tambah Bank
                        </a>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless">
                            <?php foreach($banks as $bank): ?>
                            <tr>
                                <td>
                                    <span class="badge badge-<?= $bank['jenis'] == 'EDC' ? 'primary' : 'success' ?> badge-sm text-dark">
                                        <?= $bank['jenis'] ?>
                                    </span>
                                </td>
                                <td class="text-sm"><?= $bank['nama_bank'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Data yang Sudah Dimasukkan -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Data EDC & Transfer yang Sudah Dimasukkan</h4>
                    <div class="d-flex gap-2">
                        <!-- WooCommerce Orders Button -->
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#wooCommerceOrdersModal">
                            <i class="bi bi-receipt"></i> Lihat Transaksi WooCommerce
                        </button>
                        <!-- Filter Form -->
                        <form class="d-flex gap-2" method="get" action="/inventarisasi/keuangan/input-edc-transfer">
                            <input type="date" name="tanggal_awal" class="form-control form-control-sm"
                                   value="<?= esc($filters['tanggal_awal'] ?? '') ?>" placeholder="Tanggal Awal">
                            <input type="date" name="tanggal_akhir" class="form-control form-control-sm"
                                   value="<?= esc($filters['tanggal_akhir'] ?? '') ?>" placeholder="Tanggal Akhir">
                            <select name="jenis" class="form-control form-control-sm">
                                <option value="">Semua Jenis</option>
                                <option value="EDC" <?= ($filters['jenis'] ?? '') == 'EDC' ? 'selected' : '' ?>>EDC</option>
                                <option value="Transfer" <?= ($filters['jenis'] ?? '') == 'Transfer' ? 'selected' : '' ?>>Transfer</option>
                            </select>
                            <input type="text" name="q" class="form-control form-control-sm"
                                   placeholder="Cari sumber/pengirim/keterangan…" value="<?= esc($filters['q'] ?? '') ?>">
                            <button type="submit" class="btn btn-outline-dark btn-sm">
                                <i class="bi bi-search"></i>
                            </button>
                            <?php if (!empty(array_filter($filters))): ?>
                            <a href="/inventarisasi/keuangan/input-edc-transfer" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-x-circle"></i> Reset
                            </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <?php if(empty($edcTransferData)): ?>
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-info-circle fa-3x mb-3"></i><br>
                        <h5>Belum ada data EDC & Transfer yang dimasukkan</h5>
                        <p>Gunakan form di atas untuk menambah data baru.</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 5%">#</th>
                                    <th style="width: 10%">Tanggal</th>
                                    <th style="width: 8%">Jenis</th>
                                    <th style="width: 20%">Sumber</th>
                                    <th style="width: 15%">Nama Pengirim</th>
                                    <th style="width: 15%" class="text-end">Jumlah</th>
                                    <th style="width: 20%">Keterangan</th>
                                    <th style="width: 7%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($edcTransferData as $i => $data): ?>
                                <tr>
                                    <td class="text-center"><?= ($pager->currentPage - 1) * $pager->perPage + $i + 1 ?></td>
                                    <td><?= date('d/m/Y', strtotime($data['tanggal'])) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $data['jenis'] == 'EDC' ? 'primary' : 'success' ?>">
                                            <?= $data['jenis'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;" title="<?= esc($data['sumber']) ?>">
                                            <?= esc($data['sumber']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="max-width: 150px; overflow: hidden; text-overflow: ellipsis;" title="<?= esc($data['nama_pengirim'] ?: '-') ?>">
                                            <?= esc($data['nama_pengirim'] ?: '-') ?>
                                        </div>
                                    </td>
                                    <td class="text-end fw-bold">Rp <?= number_format($data['subtotal'], 0, ',', '.') ?></td>
                                    <td>
                                        <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;" title="<?= esc($data['keterangan'] ?: '-') ?>">
                                            <?= esc($data['keterangan'] ?: '-') ?>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger" onclick="hapusData(<?= $data['id'] ?>)"
                                                title="Hapus data">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted small">
                            Menampilkan <?= count($edcTransferData) ?> dari <?= $pager->totalCount ?> data
                        </div>
                        <div>
                            <nav aria-label="EDC Transfer pagination">
                                <ul class="pagination pagination-sm justify-content-center">
                                    <!-- First -->
                                    <?php if ($pager->hasPrevious): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="<?= $pager->firstPage === $pager->currentPage ? '#' : site_url('inventarisasi/keuangan/input-edc-transfer?page_edc_transfer=' . $pager->firstPage . '&' . http_build_query(array_diff_key($_GET, ['page_edc_transfer' => '']))) ?>">
                                                <i class="bi bi-chevron-double-left"></i>
                                            </a>
                                        </li>
                                        <li class="page-item">
                                            <a class="page-link" href="<?= site_url('inventarisasi/keuangan/input-edc-transfer?page_edc_transfer=' . $pager->previousPage . '&' . http_build_query(array_diff_key($_GET, ['page_edc_transfer' => '']))) ?>">
                                                <i class="bi bi-chevron-left"></i>
                                            </a>
                                        </li>
                                    <?php else: ?>
                                        <li class="page-item disabled">
                                            <span class="page-link"><i class="bi bi-chevron-double-left"></i></span>
                                        </li>
                                        <li class="page-item disabled">
                                            <span class="page-link"><i class="bi bi-chevron-left"></i></span>
                                        </li>
                                    <?php endif; ?>

                                    <!-- Page numbers -->
                                    <?php foreach ($pager->pages as $page): ?>
                                        <li class="page-item <?= $page['isCurrent'] ? 'active' : '' ?>">
                                            <a class="page-link" href="<?= $page['isCurrent'] ? '#' : $page['url'] ?>">
                                                <?= $page['number'] ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>

                                    <!-- Next -->
                                    <?php if ($pager->hasNext): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="<?= site_url('inventarisasi/keuangan/input-edc-transfer?page_edc_transfer=' . $pager->nextPage . '&' . http_build_query(array_diff_key($_GET, ['page_edc_transfer' => '']))) ?>">
                                                <i class="bi bi-chevron-right"></i>
                                            </a>
                                        </li>
                                        <li class="page-item">
                                            <a class="page-link" href="<?= site_url('inventarisasi/keuangan/input-edc-transfer?page_edc_transfer=' . $pager->lastPage . '&' . http_build_query(array_diff_key($_GET, ['page_edc_transfer' => '']))) ?>">
                                                <i class="bi bi-chevron-double-right"></i>
                                            </a>
                                        </li>
                                    <?php else: ?>
                                        <li class="page-item disabled">
                                            <span class="page-link"><i class="bi bi-chevron-right"></i></span>
                                        </li>
                                        <li class="page-item disabled">
                                            <span class="page-link"><i class="bi bi-chevron-double-right"></i></span>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                            <div class="text-center text-muted small mt-2">
                                Menampilkan <?= count($edcTransferData) ?> dari <?= $pager->totalCount ?> data
                                (Halaman <?= $pager->currentPage ?> dari <?= $pager->totalPages ?>)
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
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
});

function hapusData(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Create a form to submit POST request
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/inventarisasi/keuangan/delete-edc-transfer/' + id;

            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = 'csrf_test_name';
                csrfInput.value = csrfToken.getAttribute('content');
                form.appendChild(csrfInput);
            }

            document.body.appendChild(form);
            form.submit();
        }
    });
}

function addWooCommerceOrder(orderId, orderNumber, customerName, total, currency, dateCreated) {
    // Set order data in modal
    document.getElementById('wooOrderId').value = orderId;
    document.getElementById('wooOrderNumber').value = orderNumber;
    document.getElementById('wooCustomerName').value = customerName;
    document.getElementById('wooTotal').value = total;
    document.getElementById('wooCurrency').value = currency;
    document.getElementById('wooDateCreated').value = dateCreated;

    // Format display values
    document.getElementById('displayOrderNumber').textContent = '#' + orderNumber;
    document.getElementById('displayCustomer').textContent = customerName;
    document.getElementById('displayTotal').textContent = currency + ' ' + parseFloat(total).toLocaleString('id-ID');
    document.getElementById('displayDate').textContent = new Date(dateCreated).toLocaleDateString('id-ID');

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('addWooCommerceOrderModal'));
    modal.show();
}

function submitWooCommerceOrder() {
    const form = document.getElementById('addWooCommerceOrderForm');
    const formData = new FormData(form);

    // Show loading
    const submitBtn = document.getElementById('submitWooBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    submitBtn.disabled = true;

    fetch('/inventarisasi/keuangan/store-woocommerce-order', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Transaksi WooCommerce berhasil ditambahkan',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                // Close modal and refresh page
                const modal = bootstrap.Modal.getInstance(document.getElementById('addWooCommerceOrderModal'));
                modal.hide();
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.message || 'Terjadi kesalahan saat menyimpan data'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan saat menyimpan data'
        });
    })
    .finally(() => {
        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

// WooCommerce Orders functionality
async function loadWooCommerceOrders() {
    const selectedDate = document.getElementById('selectedDate').value;
    const content = document.getElementById('wooCommerceOrdersContent');

    if (!selectedDate) {
        alert('Pilih tanggal terlebih dahulu');
        return;
    }

    // Show loading
    content.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"></div><br>Memuat data transaksi WooCommerce...</div>';

    try {
        const params = new URLSearchParams();
        params.append('tanggal', selectedDate);

        const response = await fetch(`<?= site_url('inventarisasi/keuangan/get-woocommerce-orders') ?>?${params}`);
        const result = await response.json();

        if (result.success) {
            const formattedDate = new Date(selectedDate).toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            if (result.orders.length > 0) {
                let html = `<div class="alert alert-success mb-3">
                    <strong>Ditemukan ${result.total_orders} transaksi berhasil</strong> untuk tanggal ${formattedDate}
                </div>`;

                html += '<div class="table-responsive"><table class="table table-hover table-sm"><thead class="table-dark"><tr>';
                html += '<th>ID Order</th>';
                html += '<th>Waktu</th>';
                html += '<th>Pelanggan</th>';
                html += '<th>Metode Pembayaran</th>';
                html += '<th class="text-end">Total</th>';
                html += '<th class="text-center">Items</th>';
                html += '<th class="text-center">Aksi</th>';
                html += '</tr></thead><tbody>';

                let totalKeseluruhan = 0;
                
                result.orders.forEach(order => {
                    const orderTime = new Date(order.date_created).toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                    totalKeseluruhan += parseFloat(order.total);
                    
                    html += `<tr>
                        <td><strong>#${order.order_number}</strong></td>
                        <td>${orderTime}</td>
                        <td>
                            <div style="max-width: 150px; overflow: hidden; text-overflow: ellipsis;" title="${order.customer_name}">
                                ${order.customer_name}
                            </div>
                        </td>
                        <td>${order.payment_method}</td>
                        <td class="text-end fw-bold">${order.currency} ${parseFloat(order.total).toLocaleString('id-ID')}</td>
                        <td class="text-center"><span class="badge bg-info">${order.line_items_count}</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-success" onclick="addWooCommerceOrder(${order.id}, '${order.order_number}', '${order.customer_name}', ${order.total}, '${order.currency}', '${order.date_created}')">
                                <i class="fas fa-plus"></i> Tambah
                            </button>
                        </td>
                    </tr>`;
                });

                html += `<tr class="table-success fw-bold">
                    <td colspan="4" class="text-end">TOTAL KESELURUHAN:</td>
                    <td class="text-end fs-5">IDR ${totalKeseluruhan.toLocaleString('id-ID')}</td>
                    <td colspan="2"></td>
                </tr>`;

                html += '</tbody></table></div>';
                content.innerHTML = html;
            } else {
                content.innerHTML = `<div class="alert alert-warning">
                    <i class="bi bi-info-circle"></i> Tidak ada transaksi berhasil untuk tanggal ${formattedDate}
                </div>
                <div class="text-center text-muted py-4">
                    <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                    <br>Belum ada transaksi WooCommerce yang berhasil di tanggal ini
                </div>`;
            }
        } else {
            content.innerHTML = `<div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i> Gagal memuat data: ${result.message}
            </div>`;
        }
    } catch (error) {
        content.innerHTML = `<div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle"></i> Error: ${error.message}
        </div>`;
    }
}
</script>

<!-- Modal WooCommerce Orders -->
<div class="modal fade" id="wooCommerceOrdersModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-receipt"></i> Transaksi WooCommerce Berhasil
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Date Selector -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Pilih Tanggal</label>
                        <input type="date" class="form-control" id="selectedDate" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button class="btn btn-success" onclick="loadWooCommerceOrders()">
                            <i class="bi bi-search"></i> Lihat Transaksi
                        </button>
                    </div>
                </div>

                <div class="alert alert-info">
                    <small><i class="bi bi-info-circle"></i> Menampilkan transaksi WooCommerce yang sudah berhasil (status: completed) untuk tanggal yang dipilih</small>
                </div>

                <!-- Orders Content -->
                <div id="wooCommerceOrdersContent">
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-calendar-day fa-2x mb-2"></i>
                        <br>Pilih tanggal dan klik "Lihat Transaksi" untuk melihat data
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add WooCommerce Order -->
<div class="modal fade" id="addWooCommerceOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle"></i> Tambah Transaksi WooCommerce
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addWooCommerceOrderForm">
                    <!-- Hidden fields -->
                    <input type="hidden" id="wooOrderId" name="woo_order_id">
                    <input type="hidden" id="wooOrderNumber" name="woo_order_number">
                    <input type="hidden" id="wooCustomerName" name="woo_customer_name">
                    <input type="hidden" id="wooTotal" name="woo_total">
                    <input type="hidden" id="wooCurrency" name="woo_currency">
                    <input type="hidden" id="wooDateCreated" name="woo_date_created">

                    <!-- Order Info Display -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0">Detail Order WooCommerce</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Order:</strong> <span id="displayOrderNumber"></span></p>
                                    <p><strong>Pelanggan:</strong> <span id="displayCustomer"></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Total:</strong> <span id="displayTotal"></span></p>
                                    <p><strong>Tanggal:</strong> <span id="displayDate"></span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bank Selection -->
                    <div class="mb-3">
                        <label class="form-label">Pilih Sumber Bank <span class="text-danger">*</span></label>
                        <select name="sumber" class="form-control" required>
                            <option value="">Pilih Bank</option>
                            <?php foreach($banks as $bank): ?>
                            <option value="<?= $bank['id'] ?>">
                                <?= $bank['jenis'] ?> - <?= $bank['nama_bank'] ?> (<?= $bank['no_rekening'] ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Optional fields -->
                    <div class="mb-3">
                        <label class="form-label">Nama Pengirim (Opsional)</label>
                        <input type="text" name="nama_pengirim" class="form-control" placeholder="Opsional - untuk transfer">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Keterangan tambahan"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="submitWooBtn" onclick="submitWooCommerceOrder()">
                    <i class="fas fa-save"></i> Simpan Transaksi
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>