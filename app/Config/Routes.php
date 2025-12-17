<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Serve static assets (css, js, images, uploads) - NO auth filter
$routes->get('assets/(:any)', 'Asset::serve/$1');
$routes->get('uploads/(:any)', 'Asset::serveUpload/$1');

$routes->get('/', 'Dashboard::index', ['filter' => 'auth:activity']);

// Permission Test Page (for debugging)
$routes->get('test-permissions', function() {
    return view('test_permissions');
}, ['filter' => 'auth:activity']);

// Auth
$routes->group('auth', static function($routes){
    $routes->get('login', 'Auth::login', ['filter' => 'activity']);
    $routes->post('attempt', 'Auth::attempt', ['filter' => 'activity']);
    $routes->get('logout', 'Auth::logout', ['filter' => 'auth:activity']);
});

// Casandra Silver (soon)
$routes->get('silver', 'Silver::index', ['filter' => 'auth:activity']);


// Casandra Fashion
$routes->group('fashion', ['filter' => 'auth:activity'], static function($routes){
    $routes->get('inventarisasi', 'Fashion::inventarisasi');
    $routes->get('produksi', 'Fashion::produksi');
    $routes->get('keuangan', 'Fashion::keuangan');
});

// No Access Page (must be before inventarisasi group to avoid branch filter)
$routes->get('inventarisasi/no-access', function() {
    return view('inventarisasi/no_access');
}, ['filter' => 'auth:activity']);

// WooCommerce Webhook (NO AUTH - called by WooCommerce external)
$routes->post('inventarisasi/woo-sync/webhook', '\App\Controllers\Inventarisasi\WooSyncController::webhook');
$routes->get('inventarisasi/woo-sync/webhook', '\App\Controllers\Inventarisasi\WooSyncController::webhook'); // For testing

// WooCommerce Cron Jobs (NO AUTH - called by system cron)
$routes->get('inventarisasi/woo-sync/cron-backup-sync', '\App\Controllers\Inventarisasi\WooSyncController::cronBackupSync');
$routes->get('inventarisasi/woo-sync/cron-auto-verify', '\App\Controllers\Inventarisasi\WooSyncController::cronAutoVerify');

// Inventarisasi
$routes->group('inventarisasi', ['filter' => 'branch'], static function($routes){
    // route default → dashboard
    $routes->get('/', 'Inventarisasi\Dashboard::index');
    // dashboard inventarisasi
    $routes->get('dashboard', 'Inventarisasi\Dashboard::index');
    $routes->get('dashboard/branch/(:num)', 'Inventarisasi\Dashboard::index/$1');
    $routes->post('dashboard/ajax/summary', 'Inventarisasi\Dashboard::ajaxSummary');
    $routes->post('dashboard/ajax/chart-data', 'Inventarisasi\Dashboard::ajaxChartData');
    $routes->post('dashboard/realtime-data', 'Inventarisasi\Dashboard::realtimeData');
    $routes->post('dashboard/get-alerts', 'Inventarisasi\Dashboard::getAlerts');
    $routes->get('dashboard/export/(:alpha)', 'Inventarisasi\Dashboard::export/$1');
    
    // Cabang
    $routes->group('cabang', static function($routes) {
    $routes->get('/', 'Inventarisasi\Cabang::index');
    $routes->get('create', 'Inventarisasi\Cabang::create');
    $routes->post('store', 'Inventarisasi\Cabang::store');
    $routes->get('edit/(:num)', 'Inventarisasi\Cabang::edit/$1');
    $routes->post('update/(:num)', 'Inventarisasi\Cabang::update/$1');
    $routes->get('delete/(:num)', 'Inventarisasi\Cabang::delete/$1');
    });
    // data master
    $routes->get('data-master', 'Inventarisasi\DataMaster::index');
    $routes->get('data-master/database', 'Inventarisasi\DataMaster::database');
    // Data Master - Kategori
    $routes->group('kategori', static function($routes){
        $routes->get('/', 'Inventarisasi\Kategori::index');
        $routes->post('store', 'Inventarisasi\Kategori::store');
        $routes->post('update/(:num)', 'Inventarisasi\Kategori::update/$1');
        $routes->post('delete/(:num)', 'Inventarisasi\Kategori::delete/$1');
        $routes->post('import', 'Inventarisasi\Kategori::import');
        $routes->get('template', 'Inventarisasi\Kategori::template');
        $routes->get('get-woocommerce-categories', 'Inventarisasi\Kategori::getWooCommerceCategories');
    });
    // Data Master - Jenis
    $routes->group('jenis', static function($routes){
        $routes->get('/', 'Inventarisasi\Jenis::index');
        $routes->post('store', 'Inventarisasi\Jenis::store');
        $routes->post('update/(:num)', 'Inventarisasi\Jenis::update/$1');
        $routes->post('delete/(:num)', 'Inventarisasi\Jenis::delete/$1');
        $routes->post('import', 'Inventarisasi\Jenis::import');
        $routes->get('template', 'Inventarisasi\Jenis::template');
    });
    // Data Master - Warna
    $routes->group('warna', static function($routes){
        $routes->get('/', 'Inventarisasi\Warna::index');
        $routes->post('store', 'Inventarisasi\Warna::store');
        $routes->post('update/(:num)', 'Inventarisasi\Warna::update/$1');
        $routes->post('delete/(:num)', 'Inventarisasi\Warna::delete/$1');
        $routes->get('template', 'Inventarisasi\Warna::template');
        $routes->post('import', 'Inventarisasi\Warna::import');
    });
    // Data Master - Ukuran
    $routes->group('ukuran', static function($routes){
        $routes->get('/', 'Inventarisasi\Ukuran::index');
        $routes->post('store', 'Inventarisasi\Ukuran::store');
        $routes->post('update/(:num)', 'Inventarisasi\Ukuran::update/$1');
        $routes->post('delete/(:num)', 'Inventarisasi\Ukuran::delete/$1');
        $routes->get('template', 'Inventarisasi\Ukuran::template');
        $routes->post('import', 'Inventarisasi\Ukuran::import');
    });
    // Data Master - Supplier
    $routes->group('supplier', static function($routes){
        $routes->get('/', 'Inventarisasi\Supplier::index');
        $routes->post('store', 'Inventarisasi\Supplier::store');
        $routes->post('update/(:num)', 'Inventarisasi\Supplier::update/$1');
        $routes->post('delete/(:num)', 'Inventarisasi\Supplier::delete/$1');
        $routes->get('template', 'Inventarisasi\Supplier::template');
        $routes->post('import', 'Inventarisasi\Supplier::import');
    });
    // Barang
    $routes->group('barang', static function($routes){
        $routes->get('/', 'Inventarisasi\Barang::index');
        // Show detail
        $routes->get('show/(:num)', 'Inventarisasi\Barang::show/$1');
        // Create
        $routes->get('create', 'Inventarisasi\Barang::create');
        $routes->post('storeMaster', 'Inventarisasi\Barang::storeMaster');
        $routes->post('storeVariasi', 'Inventarisasi\Barang::storeVariasi');
        $routes->post('storeSingle', 'Inventarisasi\Barang::storeSingle');
        $routes->get('ukuran/(:num)', 'Inventarisasi\Barang::getUkuranByJenis/$1');
        // Edit & Update
        $routes->get('edit/(:num)', 'Inventarisasi\Barang::edit/$1');
        $routes->post('update/(:num)', 'Inventarisasi\Barang::update/$1');
        $routes->post('updateKategori', 'Inventarisasi\Barang::updateKategori');
        $routes->post('sinkronParentId', 'Inventarisasi\Barang::sinkronParentId');
        // Delete (nanti kamu lengkapi di controller)
        $routes->get('delete/(:num)', 'Inventarisasi\Barang::delete/$1');
        // Ajax untuk SKU berikutnya
        $routes->get('nextSku/(:num)', 'Inventarisasi\Barang::nextSku/$1');
        // Hide/Unhide
        $routes->get('hide/(:num)', 'Inventarisasi\Barang::hide/$1');
        $routes->get('unhide/(:num)', 'Inventarisasi\Barang::unhide/$1');
        $routes->post('import', 'Inventarisasi\Barang::import');
        $routes->get('template', 'Inventarisasi\Barang::template');
        $routes->get('export', 'Inventarisasi\Barang::export');
    });
    //Pembelian
    $routes->group('pembelian', static function($routes) {
        $routes->get('/', 'Inventarisasi\Pembelian::index');
        $routes->post('simpan', 'Inventarisasi\Pembelian::simpan');
        $routes->get('verifikasi/(:num)', 'Inventarisasi\Pembelian::verifikasi/$1');
        $routes->get('tolak/(:num)', 'Inventarisasi\Pembelian::tolak/$1');
        $routes->post('verifikasi-bulk', 'Inventarisasi\Pembelian::verifikasiBulk');
        $routes->get('delete/(:num)', 'Inventarisasi\Pembelian::delete/$1');
        $routes->get('cari-barang', 'Inventarisasi\Pembelian::cariBarang');
        $routes->get('detail/(:num)', 'Inventarisasi\Pembelian::detail/$1');
    $routes->post('updateHargaBeli', 'Inventarisasi\Pembelian::updateHargaBeli');
    $routes->post('updateDetail', 'Inventarisasi\Pembelian::updateDetail');
    $routes->post('deleteDetail', 'Inventarisasi\Pembelian::deleteDetail');
        $routes->get('exportFdc/(:num)', 'Inventarisasi\Pembelian::exportFdc/$1');
        $routes->get('downloadFdc/(:num)/(:any)', 'Inventarisasi\Pembelian::downloadFdc/$1/$2');
        $routes->get('cetakBarcode', 'Inventarisasi\Pembelian::cetakBarcode');
        $routes->get('cetakBarcodePembelian/(:num)', 'Inventarisasi\Pembelian::cetakBarcodePembelian/$1');
        $routes->post('cetakBarcodeSelected', 'Inventarisasi\Pembelian::cetakBarcodeSelected');
        $routes->post('uploadToWooCommerce', 'Inventarisasi\Pembelian::uploadToWooCommerce');
        $routes->get('testWooCommerceAPI', 'Inventarisasi\Pembelian::testWooCommerceAPI');
        $routes->get('debugWooCommerceAuth', 'Inventarisasi\Pembelian::debugWooCommerceAuth');
        $routes->get('testWithKnownGoodCredentials', 'Inventarisasi\Pembelian::testWithKnownGoodCredentials');
        $routes->post('import', 'Inventarisasi\Pembelian::import');
        $routes->get('template', 'Inventarisasi\Pembelian::template');

    });
    // Retur Konsumen
    $routes->group('return', static function($routes) {
        $routes->get('/', 'Inventarisasi\ReturController::index');
        $routes->get('create', 'Inventarisasi\ReturController::create');
        $routes->post('store', 'Inventarisasi\ReturController::store');
        $routes->get('show/(:num)', 'Inventarisasi\ReturController::show/$1');
        $routes->get('approve/(:num)', 'Inventarisasi\ReturController::approve/$1');
        $routes->post('approve/(:num)', 'Inventarisasi\ReturController::approve/$1');
        $routes->post('reject/(:num)', 'Inventarisasi\ReturController::reject/$1');
        $routes->get('delete/(:num)', 'Inventarisasi\ReturController::delete/$1');
        $routes->get('cancel/(:num)', 'Inventarisasi\ReturController::cancel/$1');
        // AJAX endpoints
        $routes->get('cari-barang', 'Inventarisasi\ReturController::cariBarang');
        $routes->get('get-exchange-options', 'Inventarisasi\ReturController::getExchangeOptions');
        $routes->get('validate-exchange', 'Inventarisasi\ReturController::validateExchange');
        // WooCommerce refund sync
        $routes->post('sinkronRefundWoo', 'Inventarisasi\ReturController::sinkronRefundWoo');
        $routes->get('masukSemuaRefundWoo', 'Inventarisasi\ReturController::masukSemuaRefundWoo');
        $routes->post('masukSemuaRefundWoo', 'Inventarisasi\ReturController::masukSemuaRefundWoo');
    });

    // Retur Supplier
    $routes->group('return-supplier', static function($routes) {
        $routes->get('/', 'Inventarisasi\ReturSupplier::index');
        $routes->get('create', 'Inventarisasi\ReturSupplier::create');
        $routes->post('store', 'Inventarisasi\ReturSupplier::store');
        $routes->post('delete/(:num)', 'Inventarisasi\ReturSupplier::delete/$1');
        $routes->get('approve/(:num)', 'Inventarisasi\ReturSupplier::approve/$1');
        $routes->post('reject/(:num)', 'Inventarisasi\ReturSupplier::reject/$1');
        $routes->post('cancel/(:num)', 'Inventarisasi\ReturSupplier::cancel/$1');
        $routes->get('cetak-retur', 'Inventarisasi\ReturSupplier::cetakRetur');
        $routes->post('export-pdf', 'Inventarisasi\ReturSupplier::exportPDF');
    });

    // Kreator Content Management
    $routes->group('kreator', static function($routes) {
        $routes->get('/', 'Inventarisasi\Kreator::index');
        $routes->get('manage/(:num)', 'Inventarisasi\Kreator::manage/$1');
        // AJAX endpoints for photo management
        $routes->post('addPhoto', 'Inventarisasi\Kreator::addPhoto');
        $routes->post('removePhoto', 'Inventarisasi\Kreator::removePhoto');
        $routes->post('updatePhotos', 'Inventarisasi\Kreator::updatePhotos');
        $routes->get('getPhotoLinks/(:num)', 'Inventarisasi\Kreator::getPhotoLinks/$1');
        $routes->get('cariBarang', 'Inventarisasi\Kreator::cariBarang');
    });
    // Penjualan
    $routes->group('penjualan', function($routes){
        // Halaman utama: Keranjang + Riwayat
        $routes->get('/', 'Inventarisasi\Penjualan::index');
        // Input manual ke keranjang
        $routes->post('inputManual', 'Inventarisasi\Penjualan::inputManual');
        // Input manual batch ke keranjang
        $routes->post('inputManualBatch', 'Inventarisasi\Penjualan::inputManualBatch');
        // Simpan keranjang ke riwayat
        $routes->post('simpan', 'Inventarisasi\Penjualan::simpan');
        // Hapus satu item di keranjang
        $routes->get('hapusKeranjang/(:num)', 'Inventarisasi\Penjualan::hapusKeranjang/$1');
        // Hapus semua keranjang
        $routes->get('hapusKeranjangSemua', 'Inventarisasi\Penjualan::hapusKeranjangSemua');
        // Modal detail riwayat
        $routes->get('detail/(:num)', 'Inventarisasi\Penjualan::detail/$1');
        // Verifikasi satu transaksi
        $routes->get('verifikasi/(:num)', 'Inventarisasi\Penjualan::verifikasi/$1');
        // Batal verifikasi
        $routes->get('batalVerifikasi/(:num)', 'Inventarisasi\Penjualan::batalVerifikasi/$1');
        // Hapus riwayat penjualan
        $routes->get('hapusRiwayat/(:num)', 'Inventarisasi\Penjualan::hapusRiwayat/$1');
        // Verifikasi massal
        $routes->post('bulkVerifikasi', 'Inventarisasi\Penjualan::bulkVerifikasi');
        // Batalkan verifikasi keseluruhan (semua yang terverifikasi)
        $routes->get('batalkanSemuaVerifikasi', 'Inventarisasi\Penjualan::batalkanSemuaVerifikasi');
        // Verifikasi semua pending
        $routes->get('verifikasiSemuaPending', 'Inventarisasi\Penjualan::verifikasiSemuaPending');
        // Sinkron WooCommerce: tampilkan data
        $routes->post('sinkronWoo', 'Inventarisasi\Penjualan::sinkronWoo');
        // Masukkan semua data WooCommerce ke keranjang
        $routes->get('masukSemuaWoo', 'Inventarisasi\Penjualan::masukSemuaWoo');
        //update qty & diskon di keranjang via AJAX
        $routes->post('updateFieldKeranjang', 'Inventarisasi\Penjualan::updateFieldKeranjang');
    });

    // Transfer antar cabang
    $routes->group('transfer', function($routes) {
        $routes->get('', 'Inventarisasi\Transfer::index');
        $routes->get('create', 'Inventarisasi\Transfer::create');
        $routes->post('store', 'Inventarisasi\Transfer::store');
        $routes->get('edit/(:num)', 'Inventarisasi\Transfer::edit/$1');
        $routes->post('update/(:num)', 'Inventarisasi\Transfer::update/$1');
        $routes->post('delete/(:num)', 'Inventarisasi\Transfer::delete/$1');

        // aksi tambahan
        $routes->post('kirim/(:num)', 'Inventarisasi\Transfer::kirim/$1');
        $routes->post('terima/(:num)', 'Inventarisasi\Transfer::terima/$1');
    });

    // Note: Shipping Management routes disabled - controller not implemented yet
    // Use Transfer for inter-branch shipping or ShippingProduksi for production to inventory
    // $routes->group('shipping', function($routes) {
    //     $routes->get('', 'Inventarisasi\Shipping::index');
    //     $routes->get('kirim', 'Inventarisasi\Shipping::kirim');
    //     $routes->post('store', 'Inventarisasi\Shipping::storeShipping');
    //     $routes->get('terima/(:num)', 'Inventarisasi\Shipping::terima/$1');
    //     $routes->post('proses-terima/(:num)', 'Inventarisasi\Shipping::prosessTerima/$1');
    //     $routes->post('tolak/(:num)', 'Inventarisasi\Shipping::tolak/$1');
    //     $routes->get('show/(:num)', 'Inventarisasi\Shipping::show/$1');
    // });

    // Shipping Produksi (Barang dari produksi ke inventarisasi)
    $routes->group('shipping-produksi', ['filter' => 'branch'], function($routes) {
        $routes->get('', 'Inventarisasi\ShippingProduksi::index');
        $routes->get('riwayat', 'Inventarisasi\ShippingProduksi::riwayat');
        $routes->get('terima/(:num)', 'Inventarisasi\ShippingProduksi::terima/$1');
        $routes->post('terima/(:num)', 'Inventarisasi\ShippingProduksi::terima/$1');
        $routes->get('resi/(:num)', 'Inventarisasi\ShippingProduksi::resi/$1');
    });    // Stok Opname
    $routes->group('stok-opname', static function($routes){
        $routes->get('/', 'Inventarisasi\StokOpnameController::index');
        $routes->get('create', 'Inventarisasi\StokOpnameController::create');
        $routes->post('store', 'Inventarisasi\StokOpnameController::store');
        $routes->get('manage/(:num)', 'Inventarisasi\StokOpnameController::manage/$1');
        $routes->get('show/(:num)', 'Inventarisasi\StokOpnameController::show/$1');
        $routes->post('delete/(:num)', 'Inventarisasi\StokOpnameController::delete/$1');

        // AJAX endpoints
        $routes->post('start-collecting/(:num)', 'Inventarisasi\StokOpnameController::startCollecting/$1');
        $routes->get('input-form/(:num)', 'Inventarisasi\StokOpnameController::inputForm/$1');
        $routes->post('submit-input/(:num)', 'Inventarisasi\StokOpnameController::submitInput/$1');
        $routes->get('search-barang/(:num)', 'Inventarisasi\StokOpnameController::searchBarang/$1');
        $routes->get('get-existing-inputs/(:num)', 'Inventarisasi\StokOpnameController::getExistingInputs/$1');
        $routes->post('add-temp-scan/(:num)', 'Inventarisasi\StokOpnameController::addTempScan/$1');
        $routes->get('get-temp-scans/(:num)', 'Inventarisasi\StokOpnameController::getTempScans/$1');
        $routes->post('update-temp-scan/(:num)', 'Inventarisasi\StokOpnameController::updateTempScan/$1');
        $routes->post('delete-temp-scan/(:num)', 'Inventarisasi\StokOpnameController::deleteTempScan/$1');
        $routes->post('import-temp-scan/(:num)', 'Inventarisasi\StokOpnameController::importTempScan/$1');
        $routes->get('download-template/(:num)', 'Inventarisasi\StokOpnameController::downloadTemplate/$1');
        $routes->get('review-inputs/(:num)', 'Inventarisasi\StokOpnameController::reviewInputs/$1');
        $routes->post('approve-input/(:num)', 'Inventarisasi\StokOpnameController::approveInput/$1');
        $routes->post('reject-input/(:num)', 'Inventarisasi\StokOpnameController::rejectInput/$1');
        $routes->post('approve-scanned-only/(:num)', 'Inventarisasi\StokOpnameController::approveScannedOnly/$1');
        $routes->post('finalize-opname/(:num)', 'Inventarisasi\StokOpnameController::finalizeOpname/$1');
        $routes->post('approve/(:num)', 'Inventarisasi\StokOpnameController::approve/$1');
        $routes->post('reject/(:num)', 'Inventarisasi\StokOpnameController::reject/$1');
        
        // Adjustment endpoints
        $routes->get('load-adjustment-data/(:num)', 'Inventarisasi\StokOpnameController::loadAdjustmentData/$1');
        $routes->post('apply-adjustments/(:num)', 'Inventarisasi\StokOpnameController::applyAdjustments/$1');

        // Item detail endpoint
        $routes->get('get-item-detail/(:num)', 'Inventarisasi\StokOpnameController::getItemDetail/$1');
    });

    // Laporan
    $routes->group('laporan', function($routes) {
        $routes->get('', 'Inventarisasi\LaporanInventarisasi::index');
        $routes->get('stok', 'Inventarisasi\LaporanInventarisasi::laporanStok');
        $routes->get('pembelian', 'Inventarisasi\LaporanInventarisasi::laporanPembelian');
        $routes->get('penjualan', 'Inventarisasi\LaporanInventarisasi::laporanPenjualan');
        $routes->get('opname', 'Inventarisasi\LaporanInventarisasi::laporanOpname');
        $routes->get('transfer', 'Inventarisasi\LaporanInventarisasi::laporanTransfer');
        });

    // Histori Barang
    $routes->get('histori-barang', 'Inventarisasi\HistoriBarang::index');
    $routes->get('histori-barang/detail-barang', 'Inventarisasi\HistoriBarang::getDetailBarang');
    $routes->get('histori-barang/detail', 'Inventarisasi\HistoriBarang::getDetail');
    $routes->get('histori-barang/export', 'Inventarisasi\HistoriBarang::export');

    // WooCommerce Sync
    $routes->group('woo-sync', function($routes) {
        $routes->get('', 'Inventarisasi\WooSyncController::index');
        $routes->post('test-connection', 'Inventarisasi\WooSyncController::testConnection');
        $routes->post('test-fetch', 'Inventarisasi\WooSyncController::testFetchOrders');
        $routes->post('mark-test-passed', 'Inventarisasi\WooSyncController::markTestPassed');
        $routes->post('toggle-feature', 'Inventarisasi\WooSyncController::toggleFeature');
        $routes->post('update-cron-settings', 'Inventarisasi\WooSyncController::updateCronSettings');
        $routes->get('logs', 'Inventarisasi\WooSyncController::logs');
        // Note: Cron endpoints moved outside this group (see above) for no-auth access
    });

    // WooCommerce Backup
    $routes->group('backup', function($routes) {
        $routes->get('', 'Inventarisasi\BackupController::index');
        $routes->get('backup-orders', 'Inventarisasi\BackupController::backupOrders');
        $routes->get('backup-logs', 'Inventarisasi\BackupController::backupLogs');
        $routes->get('auto-backup', 'Inventarisasi\BackupController::autoBackup');
        $routes->get('list-backups', 'Inventarisasi\BackupController::listBackups');
        $routes->get('download/(:any)', 'Inventarisasi\BackupController::downloadBackup/$1');
        $routes->get('clean-old-backups', 'Inventarisasi\BackupController::cleanOldBackups');
    });

});

// Routes untuk Keuangan
$routes->group('inventarisasi/keuangan', ['filter' => 'branch'], function($routes) {
    // Dashboard
    $routes->get('/', 'Inventarisasi\Keuangan::index');
    
    // Manage Banks
    $routes->get('manage-banks', 'Inventarisasi\Keuangan::manageBanks');
    $routes->post('store-banks', 'Inventarisasi\Keuangan::storeBanks');
    $routes->post('update-banks', 'Inventarisasi\Keuangan::updateBanks');
    $routes->get('delete-bank/(:num)', 'Inventarisasi\Keuangan::deleteBank/$1');
    
    // Manage Pengeluaran
    $routes->get('manage-pengeluaran', 'Inventarisasi\Keuangan::managePengeluaran');
    $routes->post('store-pengeluaran-jenis', 'Inventarisasi\Keuangan::storePengeluaranJenis');
    $routes->post('update-pengeluaran-jenis', 'Inventarisasi\Keuangan::updatePengeluaranJenis');
    $routes->get('delete-pengeluaran-jenis/(:num)', 'Inventarisasi\Keuangan::deletePengeluaranJenis/$1');
    
    // Input Data
    $routes->get('input-edc-transfer', 'Inventarisasi\Keuangan::inputEdcTransfer');
    $routes->post('store-edc-transfer', 'Inventarisasi\Keuangan::storeEdcTransfer');
    $routes->post('store-woocommerce-order', 'Inventarisasi\Keuangan::storeWooCommerceOrder');
    $routes->post('delete-edc-transfer/(:num)', 'Inventarisasi\Keuangan::deleteEdcTransfer/$1');
    $routes->get('get-woocommerce-orders', 'Inventarisasi\Keuangan::getWooCommerceOrders');
    $routes->get('input-pengeluaran', 'Inventarisasi\Keuangan::inputPengeluaran');
    $routes->post('store-pengeluaran', 'Inventarisasi\Keuangan::storePengeluaran');
    
    // Import Excel
    $routes->post('import-excel', 'Inventarisasi\Keuangan::importExcel');
    
    // Laporan
    $routes->get('laporan-sementara', 'Inventarisasi\Keuangan::laporanSementara');
    $routes->post('submit-laporan', 'Inventarisasi\Keuangan::submitLaporan');
    $routes->get('laporan-approved', 'Inventarisasi\Keuangan::laporanAproved');
    $routes->post('export-laporan', 'Inventarisasi\Keuangan::exportLaporan');
    
    // API Endpoints
    $routes->get('pengeluaran-hari-ini', 'Inventarisasi\Keuangan::pengeluaranHariIni');
    $routes->get('detail-laporan/(:num)', 'Inventarisasi\Keuangan::detailLaporan/$1');
});

// Routes untuk Verifikasi Keuangan
$routes->group('inventarisasi/keuangan', ['filter' => ['auth', 'branch']], function($routes) {
    $routes->get('verifikasi-laporan', 'Inventarisasi\Keuangan::verifikasiLaporan');
    $routes->get('approve-laporan/(:num)', 'Inventarisasi\Keuangan::approveLaporan/$1');
    $routes->post('reject-laporan/(:num)', 'Inventarisasi\Keuangan::rejectLaporan/$1');
});

// Keuangan Index
$routes->group('keuangan', ['filter' => 'auth'], function($routes) {
    $routes->get('/', function() {
        return view('keuangan/index');
    });
    $routes->get('produksi', function() {
        return view('keuangan/produksi');
    });
    $routes->get('global', function() {
        return view('keuangan/global');
    });
});


// pilih cabang (tanpa filter)
$routes->get('inventarisasi/pilih-cabang', 'Inventarisasi\Cabang::pilih');
$routes->get('inventarisasi/set-cabang/(:num)', 'Inventarisasi\Cabang::set/$1');

// Produksi Module
$routes->group('produksi', ['filter' => 'plant'], static function($routes){
    // route default → dashboard
    $routes->get('/', 'Produksi\Dashboard::index');
    // dashboard produksi
    $routes->get('dashboard', 'Produksi\Dashboard::index');
    $routes->get('dashboard/plant/(:num)', 'Produksi\Dashboard::index/$1');

    // data master
    $routes->get('data-master', 'Produksi\DataMaster::index');

    // Satuan
    $routes->group('satuan', static function($routes){
        $routes->get('/', 'Produksi\Satuan::index');
        $routes->get('create', 'Produksi\Satuan::create');
        $routes->post('store', 'Produksi\Satuan::store');
        $routes->get('edit/(:num)', 'Produksi\Satuan::edit/$1');
        $routes->post('update/(:num)', 'Produksi\Satuan::update/$1');
        $routes->get('delete/(:num)', 'Produksi\Satuan::delete/$1');
    });

    // Bahan Baku
    $routes->group('bahan-baku', static function($routes){
        $routes->get('/', 'Produksi\BahanBaku::index');
        $routes->get('create', 'Produksi\BahanBaku::create');
        $routes->post('store', 'Produksi\BahanBaku::store');
        $routes->get('edit/(:num)', 'Produksi\BahanBaku::edit/$1');
        $routes->post('update/(:num)', 'Produksi\BahanBaku::update/$1');
        $routes->get('delete/(:num)', 'Produksi\BahanBaku::delete/$1');
        $routes->post('update-stok', 'Produksi\BahanBaku::updateStok');
    });

    // Pembelian Bahan Baku
    $routes->group('pembelian-bahan-baku', static function($routes){
        $routes->get('/', 'Produksi\PembelianBahanBaku::index');
        $routes->get('create', 'Produksi\PembelianBahanBaku::create');
        $routes->post('store', 'Produksi\PembelianBahanBaku::store');
        $routes->get('verifikasi/(:num)', 'Produksi\PembelianBahanBaku::verifikasi/$1');
        $routes->get('delete/(:num)', 'Produksi\PembelianBahanBaku::delete/$1');
    });

    // Resep Master
    $routes->group('resep-master', static function($routes){
        $routes->get('/', 'Produksi\ResepMaster::index');
        $routes->get('create', 'Produksi\ResepMaster::create');
        $routes->post('store', 'Produksi\ResepMaster::store');
        $routes->get('edit/(:num)', 'Produksi\ResepMaster::edit/$1');
        $routes->post('update/(:num)', 'Produksi\ResepMaster::update/$1');
        $routes->get('delete/(:num)', 'Produksi\ResepMaster::delete/$1');
    });

    // Resep Barang Produksi
    $routes->group('resep-barang-produksi', static function($routes){
        $routes->get('/', 'Produksi\ResepBarangProduksi::index');
        $routes->get('create', 'Produksi\ResepBarangProduksi::create');
        $routes->post('store', 'Produksi\ResepBarangProduksi::store');
        $routes->get('edit/(:num)', 'Produksi\ResepBarangProduksi::edit/$1');
        $routes->post('update/(:num)', 'Produksi\ResepBarangProduksi::update/$1');
        $routes->get('delete/(:num)', 'Produksi\ResepBarangProduksi::delete/$1');
    });

    // Produksi Barang
    $routes->group('produksi-barang', static function($routes){
        $routes->get('/', 'Produksi\ProduksiBarang::index');
        $routes->get('create', 'Produksi\ProduksiBarang::create');
        $routes->post('store', 'Produksi\ProduksiBarang::store');
        $routes->get('mulai-produksi/(:num)', 'Produksi\ProduksiBarang::mulaiProduksi/$1');
        $routes->post('selesai-produksi/(:num)', 'Produksi\ProduksiBarang::selesaiProduksi/$1');
        $routes->get('edit/(:num)', 'Produksi\ProduksiBarang::edit/$1');
        $routes->post('update/(:num)', 'Produksi\ProduksiBarang::update/$1');
        $routes->get('delete/(:num)', 'Produksi\ProduksiBarang::delete/$1');
    });

    // Data Barang Produksi
    $routes->group('data-barang-produksi', static function($routes){
        $routes->get('/', 'Produksi\DataBarangProduksi::index');
        $routes->get('create', 'Produksi\DataBarangProduksi::create');
        $routes->post('store', 'Produksi\DataBarangProduksi::store');
        $routes->get('edit/(:num)', 'Produksi\DataBarangProduksi::edit/$1');
        $routes->post('update/(:num)', 'Produksi\DataBarangProduksi::update/$1');
        $routes->get('delete/(:num)', 'Produksi\DataBarangProduksi::delete/$1');
        $routes->post('update-stok', 'Produksi\DataBarangProduksi::updateStok');
    });

    // Shipping Produksi
    $routes->group('shipping-produksi', static function($routes){
        $routes->get('/', 'Produksi\ShippingProduksi::index');
        $routes->get('create', 'Produksi\ShippingProduksi::create');
        $routes->post('store', 'Produksi\ShippingProduksi::store');
        $routes->get('resi/(:num)', 'Produksi\ShippingProduksi::resi/$1');
        $routes->get('cancel/(:num)', 'Produksi\ShippingProduksi::cancel/$1');
    });

    // Plant Management (Admin Only)
    $routes->group('plant', static function($routes){
        $routes->get('/', 'Produksi\Plant::index');
        $routes->get('create', 'Produksi\Plant::create');
        $routes->post('store', 'Produksi\Plant::store');
        $routes->get('edit/(:num)', 'Produksi\Plant::edit/$1');
        $routes->post('update/(:num)', 'Produksi\Plant::update/$1');
        $routes->get('delete/(:num)', 'Produksi\Plant::delete/$1');
    });
});

// pilih plant (tanpa filter)
$routes->get('produksi/pilih-plant', 'Produksi\Plant::pilih');
$routes->get('produksi/set-plant/(:num)', 'Produksi\Plant::set/$1');
$routes->get('produksi/plant/set/(:num)', 'Produksi\Plant::set/$1');

// Activity Logs (admin only)
$routes->get('logs', 'ActivityLog::index', ['filter' => 'auth:activity']);

// Chat System
$routes->group('chat', ['filter'=>'auth:activity'], static function($routes){
    $routes->get('/', 'Chat::index');
    $routes->get('room/(:num)', 'Chat::getRoom/$1');
    $routes->get('messages/(:num)', 'Chat::getMessages/$1');
    $routes->post('send', 'Chat::sendMessage');
    $routes->post('direct', 'Chat::createDirectMessage');
    $routes->post('mark-read', 'Chat::markAsRead');
    $routes->get('unread-count', 'Chat::getUnreadCount');
    $routes->post('clear-room', 'Chat::clearRoom');
    $routes->post('delete-message', 'Chat::deleteMessage');
});

// Manajemen User
$routes->group('users', ['filter'=>'auth:activity'], static function($routes){
    $routes->get('/', 'UserManagement::index');
    $routes->get('create', 'UserManagement::create');
    $routes->post('store', 'UserManagement::store');
    $routes->get('edit/(:num)', 'UserManagement::edit/$1');
    $routes->post('update/(:num)', 'UserManagement::update/$1');
    $routes->post('delete/(:num)', 'UserManagement::delete/$1');
});

// Manajemen Role
$routes->group('roles', ['filter'=>'auth:activity'], static function($routes){
    $routes->get('/', 'RoleManagement::index');
    $routes->get('create', 'RoleManagement::create');
    $routes->post('store', 'RoleManagement::store');
    $routes->get('edit/(:num)', 'RoleManagement::edit/$1');
    $routes->post('update/(:num)', 'RoleManagement::update/$1');
    $routes->post('delete/(:num)', 'RoleManagement::delete/$1');
    
    // Permission Management
    $routes->get('permissions/(:num)', 'RoleManagement::permissions/$1');
    $routes->post('permissions/(:num)', 'RoleManagement::updatePermissions/$1');
});

// Manajemen Permission
$routes->group('permissions', ['filter'=>'auth:activity'], static function($routes){
    $routes->get('/', 'PermissionManagement::index');
    $routes->get('create', 'PermissionManagement::create');
    $routes->post('store', 'PermissionManagement::store');
    $routes->get('edit/(:num)', 'PermissionManagement::edit/$1');
    $routes->post('update/(:num)', 'PermissionManagement::update/$1');
    $routes->post('delete/(:num)', 'PermissionManagement::delete/$1');
});

