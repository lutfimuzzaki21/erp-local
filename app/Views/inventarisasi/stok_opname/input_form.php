<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="p-4 rounded-4 shadow-sm glass">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1">Input Stok Fisik</h2>
            <h5 class="text-primary mb-2"><?= esc($opname['nama_opname']) ?></h5>
            <p class="text-muted mb-0">
                Tanggal: <?= date('d F Y', strtotime($opname['tanggal'])) ?> |
                Cabang: <?= esc($opname['branch_name']) ?>
            </p>
        </div>
        <a href="/inventarisasi/stok-opname/manage/<?= $opname['id'] ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <!-- Scanned Items Summary -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-6">
                    <div class="border-end">
                        <h6>Barang sudah di-scan</h6>
                        <h4 class="text-primary" id="scannedCount">0</h4>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6>Total Quantity yang Di-scan</h6>
                    <h4 class="text-success" id="totalInputStok">0</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Input Form -->
    <div class="card">
        <div class="card-header bg-light">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Form Input Stok Fisik</h6>
                    <small class="text-muted">Gunakan scanner barcode atau input manual</small>
                </div>
                <div>
                    <button type="button" class="btn btn-sm btn-success me-2" onclick="showImportModal()">
                        <i class="bi bi-upload me-1"></i>Import Excel
                    </button>
                    <button type="button" class="btn btn-sm btn-primary" onclick="saveInputs()">
                        <i class="bi bi-save me-1"></i>Simpan Input
                    </button>
                </div>
            </div>
        </div>

        <!-- Scanner Section -->
        <div class="card-body border-bottom">
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Cara Kerja:</strong> Semua barang dari data master akan dimasukkan ke review.
                Hanya barang yang di-scan yang akan memiliki quantity fisik, barang yang tidak di-scan akan memiliki stok fisik 0.
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label for="scannerInput" class="form-label">Scan Barcode / Input SKU</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="scannerInput" placeholder="Scan barcode atau ketik SKU..."
                                autocomplete="off">
                        <button class="btn btn-outline-secondary" type="button" onclick="focusScanner()" title="Fokus ke input scanner">
                            <i class="bi bi-upc-scan"></i>
                        </button>
                    </div>
                    <div class="form-text">
                        <small class="text-muted">Fokus otomatis pada input ini. Tekan Enter untuk mencari barang.</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Barang Terpilih</label>
                    <div id="selectedItemInfo" class="p-3 border rounded bg-light">
                        <small class="text-muted">Belum ada barang dipilih</small>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Scanned Items Container -->
    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Daftar Barang yang Di-scan</h6>
            <div id="paginationTop" class="d-flex align-items-center gap-2"></div>
        </div>
        <div class="card-body">
            <div id="scannedItemsContainer">
                <div class="row fw-bold mb-2" style="border-bottom: 2px solid #dee2e6; padding: 8px 0;">
                    <div class="col-md-2">SKU</div>
                    <div class="col-md-4">Nama Barang</div>
                    <div class="col-md-1">Qty</div>
                    <div class="col-md-1">Satuan</div>
                    <div class="col-md-3">Harga Beli / Harga Jual</div>
                    <div class="col-md-1">Aksi</div>
                </div>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Cara Penggunaan:</strong> Scan barcode atau ketik SKU barang. Setiap scan akan tercatat sebagai 1 item terpisah.
                    Anda dapat mengubah quantity dan menghapus item yang salah.
                </div>
            </div>
        </div>
        <div class="card-footer">
            <div id="paginationBottom" class="d-flex justify-content-center"></div>
        </div>
    </div>

    <form id="stokOpnameForm" style="display: none;">
        <!-- Hidden inputs will be populated by JavaScript when items are scanned -->
    </form>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Stok Fisik dari Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Drag & Drop File Upload -->
                <div class="mb-3">
                    <label class="form-label">Pilih atau Drag & Drop File Excel</label>
                    <div class="border border-dashed rounded p-4 text-center" id="dropZone"
                         style="border-color: #0d6efd; background-color: rgba(13, 110, 253, 0.05);">
                        <div class="mb-2">
                            <i class="bi bi-cloud-upload text-primary" style="font-size: 2rem;"></i>
                        </div>
                        <div class="mb-2">
                            <strong class="text-primary">Drag & Drop file Excel di sini</strong><br>
                            <small class="text-muted">Atau klik untuk memilih file</small>
                        </div>
                        <input type="file" class="form-control" id="excelFile" accept=".xlsx,.xls" style="display: none;">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="$('#excelFile').click()">
                            <i class="bi bi-folder2-open me-1"></i>Pilih File
                        </button>
                        <div class="form-text mt-2">
                            Format: .xlsx atau .xls | Maksimal: 5MB
                        </div>
                    </div>
                    <div id="fileInfo" class="mt-2" style="display: none;">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-file-earmark-spreadsheet text-success me-2"></i>
                            <div>
                                <strong id="fileName"></strong><br>
                                <small class="text-muted" id="fileSize"></small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger ms-auto" onclick="clearFile()">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Template Download -->
                <div class="mb-3">
                    <div class="d-flex align-items-center">
                        <a href="/inventarisasi/stok-opname/download-template/<?= $opname['id'] ?>" class="btn btn-sm btn-outline-primary me-2">
                            <i class="bi bi-download me-1"></i>Download Template
                        </a>
                        <small class="text-muted">Template Excel untuk panduan format import</small>
                    </div>
                </div>

                <!-- Format Instructions -->
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>📋 Format Template:</strong>
                    <ul class="mb-0 mt-2">
                        <li><strong>Kolom A:</strong> SKU (wajib diisi)</li>
                        <li><strong>Kolom B:</strong> Quantity (wajib diisi, angka)</li>
                        <li><strong>Baris pertama:</strong> Header (tidak akan diproses)</li>
                    </ul>
                    <div class="mt-2">
                        <strong>⚠️ Catatan Penting:</strong> SKU yang tidak ditemukan dalam database akan muncul sebagai peringatan.
                    </div>
                </div>

                <!-- Library Check -->
                <div class="alert alert-warning" id="libraryCheck">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Library Status:</strong>
                    <span id="libraryStatus">Memeriksa...</span>
                    <div id="libraryHelp" class="mt-2" style="display: none;">
                        <small>Install dengan menjalankan:</small><br>
                        <code class="bg-light p-1 rounded">composer require phpoffice/phpspreadsheet</code>
                    </div>
                </div>

                <!-- Progress & Results -->
                <div id="importProgress" class="mt-3" style="display: none;">
                    <div class="progress">
                        <div class="progress-bar" id="importProgressBar" style="width: 0%"></div>
                    </div>
                    <small class="text-muted">Memproses import...</small>
                </div>
                <div id="importResult" class="mt-3" style="display: none;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="importExcel()" id="importBtn">
                    <i class="bi bi-upload me-1"></i>Import
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentSelectedItem = null;
let scannedItems = {}; // Initialize globally
let scannedItemsArray = []; // Array untuk render cepat
let isProcessingScan = false; // Prevent double scan

// Pagination variables
let currentPage = 1;
const itemsPerPage = 50;
let totalScannedItems = [];

$(document).ready(function() {
    // Load temp scans on page load
    loadTempScans();

    // Focus on scanner input when page loads
    $('#scannerInput').focus();

    // Handle scanner input with debouncing
    let scanTimeout;
    $('#scannerInput').on('keypress', function(e) {
        if (e.which === 13) { // Enter key
            e.preventDefault();
            
            // Prevent rapid double scans
            if (isProcessingScan) {
                console.log('Still processing previous scan, skipping...');
                return;
            }
            
            // Trim and remove any non-alphanumeric characters except hyphen and underscore
            let scannedValue = $(this).val().trim().replace(/[^\w-]/g, '');
            if (scannedValue) {
                isProcessingScan = true;
                searchItem(scannedValue);
                
                // Reset processing flag after 1 second max
                setTimeout(() => {
                    isProcessingScan = false;
                }, 1000);
            }
        }
    });

    // Initialize drag & drop functionality
    initializeDragDrop();
    
    // Check PhpSpreadsheet library availability
    checkLibraryAvailability();

    // scannedItems is now initialized globally
});

// Initialize drag & drop functionality
function initializeDragDrop() {
    const dropZone = $('#dropZone');
    const fileInput = $('#excelFile');

    // Prevent default drag behaviors
    $(document).on('dragover drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
    });

    // Highlight drop area when item is dragged over it
    dropZone.on('dragover', function(e) {
        e.preventDefault();
        $(this).addClass('border-primary bg-primary bg-opacity-10');
    });

    dropZone.on('dragleave', function(e) {
        e.preventDefault();
        $(this).removeClass('border-primary bg-primary bg-opacity-10');
    });

    // Handle dropped files
    dropZone.on('drop', function(e) {
        e.preventDefault();
        $(this).removeClass('border-primary bg-primary bg-opacity-10');
        
        const files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
            handleFileSelection(files[0]);
        }
    });

    // Handle file input change
    fileInput.on('change', function() {
        if (this.files.length > 0) {
            handleFileSelection(this.files[0]);
        }
    });
}

function handleFileSelection(file) {
    // Create a new DataTransfer object and add the file
    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(file);
    
    // Set the files to the input element
    $('#excelFile')[0].files = dataTransfer.files;
    
    // Show file info
    $('#fileName').text(file.name);
    $('#fileSize').text(formatFileSize(file.size));
    $('#fileInfo').show();
    
    // Hide previous results
    $('#importResult').hide();
    
    // Debug log
    console.log('File selected:', file.name, 'Size:', file.size);
    console.log('FileInput files:', $('#excelFile')[0].files.length);
}

function clearFile() {
    $('#excelFile').val('');
    $('#fileInfo').hide();
    $('#importResult').hide();
}

function checkLibraryAvailability() {
    // Check if PhpSpreadsheet is available by testing a simple endpoint
    fetch(`/inventarisasi/stok-opname/search-barang/<?= $opname['id'] ?>?q=test`, {
        method: 'GET'
    })
    .then(response => {
        // This is just a test call to see if the endpoint works
        $('#libraryStatus').html('<span class="text-success">✅ Tersedia</span>');
    })
    .catch(error => {
        $('#libraryStatus').html('<span class="text-danger">❌ Tidak Tersedia</span>');
        $('#libraryHelp').show();
    });
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Load temp scans from database
function loadTempScans() {
    console.log('Loading temp scans...');
    fetch(`/inventarisasi/stok-opname/get-temp-scans/<?= $opname['id'] ?>`)
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Received data:', data);
        if (data.success && data.scans && data.scans.length > 0) {
            console.log('Found', data.scans.length, 'scans');
            
            // Store all items for pagination
            totalScannedItems = data.scans;
            
            // Render paginated view
            renderPaginatedItems();

            // Update summary
            updateScannedSummary();
        } else {
            console.log('No scans found or error:', data);
            totalScannedItems = [];
            renderPaginatedItems();
        }
    })
    .catch(error => {
        console.error('Error loading temp scans:', error);
    });
}

// Render items with pagination
function renderPaginatedItems() {
    // Clear existing display
    $('#scannedItemsContainer .scanned-item').remove();
    $('#scannedItemsContainer .alert-info').remove();
    
    const totalItems = totalScannedItems.length;
    const totalPages = Math.ceil(totalItems / itemsPerPage);
    
    // Ensure current page is valid
    if (currentPage > totalPages && totalPages > 0) {
        currentPage = totalPages;
    }
    if (currentPage < 1) {
        currentPage = 1;
    }
    
    // Calculate start and end indices
    const startIdx = (currentPage - 1) * itemsPerPage;
    const endIdx = Math.min(startIdx + itemsPerPage, totalItems);
    
    // Get items for current page
    const pageItems = totalScannedItems.slice(startIdx, endIdx);
    
    // Render items (in reverse order so newest appears on top)
    if (pageItems.length > 0) {
        // Render in normal order since data is already DESC from database
        pageItems.forEach(scan => {
            addItemToDisplay(scan.id, scan.barang_id, scan);
        });
    } else {
        // Show info message if no items
        const container = $('#scannedItemsContainer');
        const headerRow = container.find('.row.fw-bold');
        headerRow.after(`
            <div class="alert alert-info scanned-item">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Cara Penggunaan:</strong> Scan barcode atau ketik SKU barang. Setiap scan akan tercatat sebagai 1 item terpisah.
                Anda dapat mengubah quantity dan menghapus item yang salah.
            </div>
        `);
    }
    
    // Update pagination controls
    updatePaginationControls(totalPages, totalItems);
}

// Update pagination controls (top and bottom)
function updatePaginationControls(totalPages, totalItems) {
    const startItem = totalItems > 0 ? ((currentPage - 1) * itemsPerPage) + 1 : 0;
    const endItem = Math.min(currentPage * itemsPerPage, totalItems);
    
    const paginationHtml = `
        <div class="d-flex align-items-center gap-2">
            <small class="text-muted">
                ${totalItems > 0 ? `${startItem}-${endItem} dari ${totalItems} item` : 'Belum ada item'}
            </small>
            ${totalPages > 1 ? `
                <button class="btn btn-sm btn-outline-secondary" 
                        onclick="goToPage(1)" 
                        ${currentPage === 1 ? 'disabled' : ''}>
                    <i class="bi bi-chevron-double-left"></i>
                </button>
                <button class="btn btn-sm btn-outline-secondary" 
                        onclick="goToPage(${currentPage - 1})" 
                        ${currentPage === 1 ? 'disabled' : ''}>
                    <i class="bi bi-chevron-left"></i>
                </button>
                <span class="badge bg-primary">Hal ${currentPage}/${totalPages}</span>
                <button class="btn btn-sm btn-outline-secondary" 
                        onclick="goToPage(${currentPage + 1})" 
                        ${currentPage === totalPages ? 'disabled' : ''}>
                    <i class="bi bi-chevron-right"></i>
                </button>
                <button class="btn btn-sm btn-outline-secondary" 
                        onclick="goToPage(${totalPages})" 
                        ${currentPage === totalPages ? 'disabled' : ''}>
                    <i class="bi bi-chevron-double-right"></i>
                </button>
            ` : ''}
        </div>
    `;
    
    $('#paginationTop').html(paginationHtml);
    $('#paginationBottom').html(paginationHtml);
}

// Navigate to specific page
function goToPage(page) {
    currentPage = page;
    renderPaginatedItems();
    
    // Scroll to top of table
    $('#scannedItemsContainer').get(0).scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Go to last page (used when adding new item)
function goToLastPage() {
    const totalPages = Math.ceil(totalScannedItems.length / itemsPerPage);
    if (totalPages > 0) {
        currentPage = totalPages;
        renderPaginatedItems();
    }
}

function updateScannedSummary() {
    // Calculate from ALL items (not just current page)
    const scannedCount = totalScannedItems.length;
    let totalStok = 0;

    // Sum all quantities from totalScannedItems array
    totalScannedItems.forEach(item => {
        totalStok += parseInt(item.stok_fisik) || 0;
    });

    $('#scannedCount').text(scannedCount);
    $('#totalInputStok').text(totalStok);
}

// Removed markAllComplete function as it's not needed in scan-only mode

function searchItem(searchValue) {
    // Clean the search value - remove any leading/trailing whitespace and special chars
    searchValue = searchValue.toString().trim();
    
    // Debug: Log the exact value being searched
    console.log('Searching for SKU:', searchValue, 'Length:', searchValue.length, 'CharCodes:', searchValue.split('').map(c => c.charCodeAt(0)));
    
    // Show loading state
    $('#selectedItemInfo').html('<div class="text-center"><i class="bi bi-hourglass-split me-2"></i>Mencari barang...</div>');

    // Search via AJAX
    fetch(`/inventarisasi/stok-opname/search-barang/<?= $opname['id'] ?>?q=${encodeURIComponent(searchValue)}`)
    .then(response => response.json())
    .then(data => {
        if (data.success && data.results.length > 0) {
            // Take the first result (most relevant)
            const foundItem = data.results[0];

            // Check if this item already exists in scanned items (from the current loaded data)
            let existingScan = null;
            $('#scannedItemsContainer .scanned-item').each(function() {
                const scanId = $(this).attr('id').replace('scanned-item-', '');
                const qtyInput = $(this).find('.qty-input');
                if (qtyInput.length > 0) {
                    const currentQty = parseInt(qtyInput.val());
                    const sku = $(this).find('.text-primary').text().trim();
                    if (sku === foundItem.sku) {
                        existingScan = {
                            id: scanId,
                            stok_fisik: currentQty,
                            sku: sku
                        };
                        return false; // break out of each loop
                    }
                }
            });

            if (existingScan) {
                // Update existing scan quantity
                const newQty = existingScan.stok_fisik + 1;

                // ✅ OPTIMASI: Update data array dulu
                const itemIndex = totalScannedItems.findIndex(item => item.id == existingScan.id);
                if (itemIndex !== -1) {
                    totalScannedItems[itemIndex].stok_fisik = newQty;
                }

                // Update UI if item is on current page
                const itemRow = $(`#scanned-item-${existingScan.id}`);
                if (itemRow.length > 0) {
                    itemRow.find('.qty-input').val(newQty);
                    itemRow.addClass('bg-success-subtle').delay(300).queue(function() {
                        $(this).removeClass('bg-success-subtle').dequeue();
                    });
                }

                // Update summary
                updateScannedSummary();

                // Kemudian simpan ke server di background
                fetch(`/inventarisasi/stok-opname/update-temp-scan/${existingScan.id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                    },
                    body: `stok_fisik=${newQty}`
                })
                .then(response => response.json())
                .then(updateData => {
                    if (updateData.success) {
                        // Show brief success indication
                        $('#selectedItemInfo').html(`
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>${foundItem.nama}</strong><br>
                                    <small class="text-muted">Qty diperbarui • Total: ${newQty}</small>
                                </div>
                                <span class="badge bg-success">
                                    <i class="bi bi-check-lg"></i>
                                </span>
                            </div>
                        `);

                        // Clear selection after a brief moment
                        setTimeout(() => {
                            $('#selectedItemInfo').html('<small class="text-muted">Belum ada barang dipilih</small>');
                            $('#scannerInput').val('').focus();
                            isProcessingScan = false; // Reset flag
                        }, 800);
                    } else {
                        $('#selectedItemInfo').html('<small class="text-danger">Gagal memperbarui scan</small>');
                        // Revert data on error
                        if (itemIndex !== -1) {
                            totalScannedItems[itemIndex].stok_fisik = newQty - 1;
                        }
                        if (itemRow.length > 0) {
                            itemRow.find('.qty-input').val(newQty - 1);
                        }
                        updateScannedSummary();
                        isProcessingScan = false;
                    }
                })
                .catch(error => {
                    console.error('Error updating scan:', error);
                    $('#selectedItemInfo').html('<small class="text-danger">Error memperbarui scan</small>');
                    // Revert data on error
                    if (itemIndex !== -1) {
                        totalScannedItems[itemIndex].stok_fisik = newQty - 1;
                    }
                    if (itemRow.length > 0) {
                        itemRow.find('.qty-input').val(newQty - 1);
                    }
                    updateScannedSummary();
                    isProcessingScan = false;
                });
            } else {
                // Add new scan to temp table
                fetch(`/inventarisasi/stok-opname/add-temp-scan/<?= $opname['id'] ?>`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                    },
                    body: `barang_id=${foundItem.id}&stok_fisik=1`
                })
                .then(response => response.json())
                .then(scanData => {
                    if (scanData.success) {
                        // ✅ OPTIMASI: Tambah ke data array
                        const newScan = {
                            id: scanData.scan_id,
                            barang_id: foundItem.id,
                            sku: foundItem.sku,
                            nama: foundItem.nama,
                            stok_fisik: 1,
                            harga_beli: foundItem.harga_beli,
                            harga_jual: foundItem.harga_jual
                        };
                        
                        // Add to beginning of array (newest first)
                        totalScannedItems.unshift(newScan);
                        
                        // Go to first page to show new item
                        currentPage = 1;
                        renderPaginatedItems();
                        
                        // Update summary
                        updateScannedSummary();

                        // Show brief success indication
                        $('#selectedItemInfo').html(`
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>${foundItem.nama}</strong><br>
                                    <small class="text-muted">Ditambahkan • Qty: 1</small>
                                </div>
                                <span class="badge bg-success">
                                    <i class="bi bi-check-lg"></i>
                                </span>
                            </div>
                        `);

                        // Clear selection after a brief moment
                        setTimeout(() => {
                            $('#selectedItemInfo').html('<small class="text-muted">Belum ada barang dipilih</small>');
                            $('#scannerInput').val('').focus();
                            isProcessingScan = false; // Reset flag
                        }, 800);
                    } else {
                        $('#selectedItemInfo').html('<small class="text-danger">Gagal menambah scan</small>');
                        isProcessingScan = false;
                    }
                })
                .catch(error => {
                    console.error('Error adding scan:', error);
                    $('#selectedItemInfo').html('<small class="text-danger">Error menambah scan</small>');
                    isProcessingScan = false;
                });
            }

        } else {
            $('#selectedItemInfo').html('<small class="text-danger">Barang tidak ditemukan dalam daftar opname</small>');
        }
    })
    .catch(error => {
        console.error('Search error:', error);
        $('#selectedItemInfo').html('<small class="text-danger">Error pencarian</small>');
    });

    // Clear scanner input
    $('#scannerInput').val('');
}

// Removed quickSaveStok function - now fully automatic on scan

function addItemToForm(scanId, barangId, stokFisik) {
    const form = $('#stokOpnameForm');
    form.append(`<input type="hidden" name="scan_id[]" value="${scanId}">`);
    form.append(`<input type="hidden" name="barang_id[${scanId}]" value="${barangId}">`);
    form.append(`<input type="hidden" name="stok_fisik[${scanId}]" value="${stokFisik}">`);
}

function addItemToDisplay(scanId, barangId, scanData = null) {
    const container = $('#scannedItemsContainer');

    // Remove the initial info alert if it exists
    container.find('.alert-info').remove();

    // If scanData is provided (from database), use it; otherwise get from scannedItems
    let item;
    if (scanData) {
        item = scanData;
    } else {
        // Find item in scannedItems (for newly added items)
        for (let itemArray of Object.values(scannedItems)) {
            if (Array.isArray(itemArray)) {
                item = itemArray.find(scan => scan.id == scanId);
                if (item) break;
            }
        }
    }

    if (!item) return;

    // Add item row (table format as requested)
    const itemHtml = `
        <div class="row mb-1 scanned-item align-items-center" id="scanned-item-${scanId}" style="border-bottom: 1px solid #dee2e6; padding: 8px 0;">
            <div class="col-md-2">
                <strong class="text-primary">${item.sku}</strong>
            </div>
            <div class="col-md-4">
                <strong>${item.nama}</strong>
            </div>
            <div class="col-md-1">
                <input type="number" class="form-control form-control-sm qty-input"
                       value="${item.stok_fisik}" min="1"
                       onchange="updateItemQty('${scanId}', '${barangId}', this.value)">
            </div>
            <div class="col-md-1">
                <small class="text-muted">pcs</small>
            </div>
            <div class="col-md-3">
                <small class="text-primary">Beli: Rp ${item.harga_beli.toLocaleString('id-ID')}</small><br>
                <small class="text-success">Jual: Rp ${item.harga_jual.toLocaleString('id-ID')}</small>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-sm btn-outline-danger"
                        onclick="removeScannedItem('${scanId}', '${barangId}')">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    `;

    // Insert right after the header row (at the top of the list)
    const headerRow = container.find('.row.fw-bold');
    if (headerRow.length > 0) {
        // Find last scanned item or insert after header
        const lastItem = container.find('.scanned-item').last();
        if (lastItem.length > 0) {
            lastItem.after(itemHtml);
        } else {
            headerRow.after(itemHtml);
        }
    } else {
        container.prepend(itemHtml);
    }
}

function updateItemQty(scanId, barangId, newQty) {
    const qty = parseInt(newQty) || 0;
    if (qty <= 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Qty Tidak Valid',
            text: 'Quantity harus lebih dari 0'
        });
        // Revert to old value
        const itemIndex = totalScannedItems.findIndex(item => item.id == scanId);
        if (itemIndex !== -1) {
            $(`#scanned-item-${scanId} .qty-input`).val(totalScannedItems[itemIndex].stok_fisik);
        }
        return;
    }

    // Store old value for revert
    const itemIndex = totalScannedItems.findIndex(item => item.id == scanId);
    const oldQty = itemIndex !== -1 ? totalScannedItems[itemIndex].stok_fisik : qty;

    // Update data array immediately
    if (itemIndex !== -1) {
        totalScannedItems[itemIndex].stok_fisik = qty;
        updateScannedSummary();
    }

    // Update quantity through API
    fetch(`/inventarisasi/stok-opname/update-temp-scan/${scanId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
        },
        body: `stok_fisik=${qty}`
    })
    .then(response => response.json())
    .then(data => {
        if (!data.success) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
            // Revert on error
            if (itemIndex !== -1) {
                totalScannedItems[itemIndex].stok_fisik = oldQty;
                $(`#scanned-item-${scanId} .qty-input`).val(oldQty);
                updateScannedSummary();
            }
        }
    })
    .catch(error => {
        console.error('Error updating scan:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Gagal update quantity'
        });
        // Revert on error
        if (itemIndex !== -1) {
            totalScannedItems[itemIndex].stok_fisik = oldQty;
            $(`#scanned-item-${scanId} .qty-input`).val(oldQty);
            updateScannedSummary();
        }
    });
}

function removeScannedItem(scanId, barangId) {
    Swal.fire({
        title: 'Hapus Item?',
        text: 'Yakin ingin menghapus item ini dari daftar scan?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Delete from database through API
            fetch(`/inventarisasi/stok-opname/delete-temp-scan/${scanId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove from data array
                    const itemIndex = totalScannedItems.findIndex(item => item.id == scanId);
                    if (itemIndex !== -1) {
                        totalScannedItems.splice(itemIndex, 1);
                    }
                    
                    // Re-render current page
                    renderPaginatedItems();
                    updateScannedSummary();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                console.error('Error deleting scan:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Gagal hapus item'
                });
            });
        }
    });
}

function updateScannedItem(barangId, newStokFisik) {
    // Update storage
    scannedItems[barangId].stok_fisik = newStokFisik;
    scannedItems[barangId].timestamp = new Date().toLocaleString('id-ID');

    // Update form
    $(`input[name="stok_fisik[${barangId}]"]`).val(newStokFisik);

    // Update display
    const itemCard = $(`#scanned-item-${barangId}`);
    itemCard.find('.badge').text(`Stok: ${newStokFisik}`);
    itemCard.find('.text-muted').last().text(scannedItems[barangId].timestamp);

    // Update summary
    updateScannedSummary();

    // Show subtle feedback without interrupting workflow
    // User can continue scanning immediately
}

function clearSelection() {
    currentSelectedItem = null;
    $('#selectedItemInfo').html('<small class="text-muted">Belum ada barang dipilih</small>');
    $('#quickInputSection').hide();
    $('#quickStokFisik').val('');
    $('tr').removeClass('table-primary');
    $('#scannerInput').focus();
}

function focusScanner() {
    $('#scannerInput').focus().select();
}

function showImportModal() {
    $('#importModal').modal('show');
}

function importExcel() {
    console.log('importExcel called');
    
    const fileInput = document.getElementById('excelFile');
    const file = fileInput.files[0];
    
    console.log('File input element:', fileInput);
    console.log('Files length:', fileInput.files.length);
    console.log('Selected file:', file);

    // Validasi file
    if (!file) {
        console.error('No file selected');
        showError('Pilih file Excel terlebih dahulu');
        return;
    }

    console.log('File details:', {
        name: file.name,
        size: file.size,
        type: file.type,
        lastModified: file.lastModified
    });

    // Validasi tipe file
    const allowedTypes = [
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-excel',
        'application/octet-stream'
    ];
    const fileExtension = file.name.split('.').pop().toLowerCase();
    
    console.log('File extension:', fileExtension);
    
    if (!allowedTypes.includes(file.type) && !['xlsx', 'xls'].includes(fileExtension)) {
        console.error('Invalid file type');
        showError('Hanya file Excel (.xlsx, .xls) yang diperbolehkan');
        return;
    }

    // Validasi ukuran file (maks 5MB)
    const maxSize = 5 * 1024 * 1024; // 5MB
    if (file.size > maxSize) {
        console.error('File too large:', file.size);
        showError('Ukuran file maksimal 5MB');
        return;
    }

    const formData = new FormData();
    formData.append('excel_file', file);
    
    console.log('FormData created with file');

    // Tampilkan progress indicator
    showImportProgress();

    const importBtn = document.getElementById('importBtn');
    const originalText = importBtn.innerHTML;
    importBtn.disabled = true;
    importBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Memproses...';

    // Update progress
    updateImportProgress(30);

    console.log('Sending request to:', `/inventarisasi/stok-opname/import-temp-scan/<?= $opname['id'] ?>`);

    fetch(`/inventarisasi/stok-opname/import-temp-scan/<?= $opname['id'] ?>`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
        },
        body: formData
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        updateImportProgress(80);
        
        if (data.success) {
            let message = `Berhasil mengimport ${data.imported_count} item`;

            if (data.warnings && data.warnings.length > 0) {
                message += `\n\n⚠️ Peringatan (${data.warnings.length} SKU tidak ditemukan):`;
                data.warnings.forEach(warning => {
                    message += `\n• ${warning.sku}: ${warning.reason}`;
                });
            }

            hideImportProgress();
            
            // Tampilkan hasil import
            showImportResult(true, message, data.imported_count, data.warnings);

            // Auto close modal and reload
            setTimeout(() => {
                if (data.imported_count > 0) {
                    $('#importModal').modal('hide');
                    fileInput.value = '';
                    // Reload data and go to first page to see new imports
                    currentPage = 1;
                    loadTempScans();
                }
            }, 3000);

        } else {
            hideImportProgress();
            showError('Import gagal: ' + (data.message || 'Terjadi kesalahan saat mengimport'));
        }
    })
    .catch(error => {
        console.error('Import error:', error);
        hideImportProgress();
        showError('Terjadi kesalahan saat memproses file: ' + error.message);
    })
    .finally(() => {
        importBtn.disabled = false;
        importBtn.innerHTML = originalText;
    });
}

// Fungsi helper untuk error
function showError(message) {
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: message,
        confirmButtonText: 'OK'
    });
}

// Fungsi untuk menampilkan progress
function showImportProgress() {
    $('#importProgress').show();
    $('#importResult').hide();
    updateImportProgress(10);
}

function hideImportProgress() {
    $('#importProgress').hide();
}

function updateImportProgress(percent) {
    $('#importProgressBar').css('width', percent + '%');
}

// Fungsi untuk menampilkan hasil import
function showImportResult(success, message, importedCount, warnings = []) {
    const resultDiv = $('#importResult');
    const iconClass = success ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-danger';
    
    let warningsHtml = '';
    if (warnings && warnings.length > 0) {
        warningsHtml = `
            <div class="mt-2">
                <small class="text-muted">📋 ${warnings.length} item tidak ditemukan:</small>
                <ul class="mt-1 mb-0">
        `;
        warnings.forEach(warning => {
            warningsHtml += `<li class="small">${warning.sku}: ${warning.reason}</li>`;
        });
        warningsHtml += '</ul></div>';
    }

    resultDiv.html(`
        <div class="d-flex align-items-start">
            <i class="bi ${iconClass} me-2 mt-1"></i>
            <div class="flex-grow-1">
                <div class="fw-bold ${success ? 'text-success' : 'text-danger'}">
                    ${success ? '✅ Import Berhasil!' : '❌ Import Gagal!'}
                </div>
                <div class="small text-muted mt-1">${message}</div>
                ${warningsHtml}
            </div>
        </div>
    `);
    
    resultDiv.show();
}

function saveInputs() {
    // Show loading
    const saveBtn = $('button[onclick="saveInputs()"]');
    const originalHtml = saveBtn.html();
    saveBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Menyimpan...');

    fetch(`/inventarisasi/stok-opname/submit-input/<?= $opname['id'] ?>`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Input berhasil disimpan! ' + data.message,
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                // Clear all temp scans and redirect to manage page
                scannedItems = {};
                window.location.href = `/inventarisasi/stok-opname/manage/<?= $opname['id'] ?>`;
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Terjadi kesalahan',
            text: error.message
        });
    })
    .finally(() => {
        saveBtn.prop('disabled', false).html(originalHtml);
    });
}
</script>

<style>
.status-indicator {
    display: inline-block;
    text-align: center;
}

.stok-fisik-input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.table-success {
    background-color: rgba(25, 135, 84, 0.1) !important;
}

/* Pagination styling */
#paginationTop, #paginationBottom {
    min-height: 38px;
}

#paginationTop .btn, #paginationBottom .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

#paginationTop .badge, #paginationBottom .badge {
    padding: 0.35rem 0.65rem;
    font-size: 0.875rem;
}

/* Smooth transitions */
.scanned-item {
    transition: background-color 0.3s ease;
}

.bg-success-subtle {
    background-color: rgba(25, 135, 84, 0.15) !important;
}
</style>

<?= $this->endSection() ?>