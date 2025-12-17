<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\PembelianModel;
use App\Models\PembelianDetailModel;
use App\Models\RiwayatPenjualanModel;
use App\Models\DetailPenjualanModel;
use App\Models\StokOpnameModel;
use App\Models\ShippingProduksiModel;
use App\Models\StokOpnameDetailModel;
use App\Models\ProduksiModel;

class LaporanInventarisasi extends BaseController
{
    protected $barangModel;
    protected $pembelianModel;
    protected $pembelianDetailModel;
    protected $riwayatPenjualanModel;
    protected $detailPenjualanModel;
    protected $stokOpnameModel;
    protected $stokOpnameDetailModel;
    protected $produksiModel;
    protected $transferModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->pembelianModel = new PembelianModel();
        $this->pembelianDetailModel = new PembelianDetailModel();
        $this->riwayatPenjualanModel = new RiwayatPenjualanModel();
        $this->detailPenjualanModel = new DetailPenjualanModel();
        $this->stokOpnameModel = new StokOpnameModel();
        $this->stokOpnameDetailModel = new StokOpnameDetailModel();
        $this->produksiModel = new ProduksiModel();
        $this->transferModel = new \App\Models\TransferModel();
        $this->shippingModel = new ShippingProduksiModel();
    }

    public function index()
    {
        if (!hasPermission('view_laporan')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $data = [
            'title' => 'Laporan Inventarisasi',
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => '/'],
                ['title' => 'Inventarisasi', 'url' => '/inventarisasi'],
                ['title' => 'Laporan', 'url' => '']
            ]
        ];

        return view('inventarisasi/laporan/index', $data);
    }

    // LAPORAN STOK
    public function laporanStok()
    {
        if (!hasPermission('view_laporan')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $branchId = $this->request->getGet('branch_id');
        $kategoriIds = $this->request->getGet('kategori_ids') ?? [];
        $jenisId = $this->request->getGet('jenis_id');
        $supplierId = $this->request->getGet('supplier_id');
        $stokMinimal = $this->request->getGet('stok_minimal');
        $stokOnly = $this->request->getGet('stok_only');
        $format = $this->request->getGet('format');

        // Build query
        $query = $this->barangModel->withBranch();

        // Filter by branch
        if ($branchId) {
            $query->where('barang.branch_id', $branchId);
        }

        // Filter by multi kategori
        if (!empty($kategoriIds)) {
            $query->join('barang_kategori', 'barang_kategori.barang_id = barang.id', 'left');
            $query->whereIn('barang_kategori.kategori_id', $kategoriIds);
            $query->groupBy('barang.id');
        }

        // Filter by jenis
        if ($jenisId) {
            $query->where('barang.jenis_id', $jenisId);
        }

        // Filter by supplier
        if ($supplierId) {
            $query->where('barang.supplier_id', $supplierId);
        }

        // Filter by stok minimal
        if ($stokMinimal) {
            $query->where('barang.stok <=', $stokMinimal);
        }

        // Filter only items with stock > 0
        if ($stokOnly) {
            $query->where('barang.stok >', 0);
        }

        // Count total records for pagination
        $totalRecords = $query->countAllResults(false);

        // Setup pagination
        $perPage = (int)($this->request->getGet('per_page') ?? 50);
        if (!in_array($perPage, [25, 50, 100, 200])) {
            $perPage = 50;
        }
        $page = (int)($this->request->getGet('page') ?? 1);
        $offset = ($page - 1) * $perPage;

        // Get paginated data
        $barang = $query->limit($perPage, $offset)->findAll();

        // Get kategori names for each barang
        $barangKategoriModel = new \App\Models\BarangKategoriModel();
        foreach ($barang as &$item) {
            $kategoriList = $barangKategoriModel->getKategoriByBarang($item['id']);
            $item['kategori_names'] = !empty($kategoriList) ? implode(', ', array_column($kategoriList, 'nama')) : '';
        }

        // Get all records for export (without pagination limit)
        $allQuery = $this->barangModel->withBranch();
        if ($branchId) {
            $allQuery->where('barang.branch_id', $branchId);
        }
        if (!empty($kategoriIds)) {
            $allQuery->join('barang_kategori', 'barang_kategori.barang_id = barang.id', 'left');
            $allQuery->whereIn('barang_kategori.kategori_id', $kategoriIds);
            $allQuery->groupBy('barang.id');
        }
        if ($jenisId) {
            $allQuery->where('barang.jenis_id', $jenisId);
        }
        if ($supplierId) {
            $allQuery->where('barang.supplier_id', $supplierId);
        }
        if ($stokMinimal) {
            $allQuery->where('barang.stok <=', $stokMinimal);
        }
        if ($stokOnly) {
            $allQuery->where('barang.stok >', 0);
        }
        $allBarang = $allQuery->findAll();
        
        // Get kategori names for all barang (for export)
        foreach ($allBarang as &$item) {
            $kategoriList = $barangKategoriModel->getKategoriByBarang($item['id']);
            $item['kategori_names'] = !empty($kategoriList) ? implode(', ', array_column($kategoriList, 'nama')) : '';
        }

        // Manual pagination object
        $pager = \Config\Services::pager();
        $pager->store('default', $page, $perPage, $totalRecords);

        // Load filter data
        $branchModel = new \App\Models\BranchModel();
        $kategoriModel = new \App\Models\KategoriModel();
        $jenisModel = new \App\Models\JenisModel();
        $supplierModel = new \App\Models\SupplierModel();

        $branches = $branchModel->findAll();
        $kategori = $kategoriModel->findAll();
        $jenis = $jenisModel->findAll();
        $suppliers = $supplierModel->findAll();

        $data = [
            'title' => 'Laporan Stok Barang',
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => '/'],
                ['title' => 'Laporan', 'url' => '/inventarisasi/laporan'],
                ['title' => 'Stok Barang', 'url' => '']
            ],
            'barang' => $barang,
            'branches' => $branches,
            'kategori' => $kategori,
            'jenis' => $jenis,
            'suppliers' => $suppliers,
            'all_barang' => $allBarang,
            'pager' => $pager,
            'total_records' => $totalRecords,
            'per_page' => $perPage,
            'current_page' => $page,
            'filters' => [
                'branch_id' => $branchId,
                'kategori_ids' => $kategoriIds,
                'jenis_id' => $jenisId,
                'supplier_id' => $supplierId,
                'stok_minimal' => $stokMinimal,
                'stok_only' => $stokOnly
            ]
        ];

        // Export formats
        if ($format == 'excel') {
            return $this->exportStokToExcel($data);
        }
        if ($format == 'pdf') {
            return $this->exportStokToPdf($data);
        }

        return view('inventarisasi/laporan/stok', $data);
    }

    // LAPORAN PEMBELIAN
    public function laporanPembelian()
    {
        $tanggalAwal = $this->request->getGet('tanggal_awal') ?: date('Y-m-01');
        $tanggalAkhir = $this->request->getGet('tanggal_akhir') ?: date('Y-m-d');
        $branchId = $this->request->getGet('branch_id');
        $supplierId = $this->request->getGet('supplier_id');
        $status = $this->request->getGet('status');
        $format = $this->request->getGet('format');

        // Build base query for counting
        $countQuery = $this->pembelianModel
            ->where('DATE(pembelian.tanggal) >=', $tanggalAwal)
            ->where('DATE(pembelian.tanggal) <=', $tanggalAkhir);

        if ($branchId) {
            $countQuery->where('pembelian.branch_id', $branchId);
        }
        if ($status) {
            $countQuery->where('pembelian.status_verifikasi', $status);
        }

        $totalRecords = $countQuery->countAllResults();

        // Build query for data retrieval
        $query = $this->pembelianModel->select('
            pembelian.*,
            branches.name as branch_name,
            users.username as created_by_name
        ')
        ->join('branches', 'branches.id = pembelian.branch_id', 'left')
        ->join('users', 'users.id = pembelian.created_by', 'left')
        ->where('DATE(pembelian.tanggal) >=', $tanggalAwal)
        ->where('DATE(pembelian.tanggal) <=', $tanggalAkhir);

        if ($branchId) {
            $query->where('pembelian.branch_id', $branchId);
        }
        if ($status) {
            $query->where('pembelian.status_verifikasi', $status);
        }

        // Setup pagination
        $perPage = 25;
        $page = (int)($this->request->getGet('page_pembelian') ?? 1);
        $offset = ($page - 1) * $perPage;

        $pembelian = $query->orderBy('pembelian.tanggal', 'DESC')
                          ->limit($perPage, $offset)
                          ->findAll();

        // Manual pagination object
        $pager = \Config\Services::pager();
        $pager->store('pembelian', $page, $perPage, $totalRecords);

        // Get ALL records for summary calculations (not paginated)
        $allQuery = $this->pembelianModel->select('
            pembelian.*,
            branches.name as branch_name,
            users.username as created_by_name
        ')
        ->join('branches', 'branches.id = pembelian.branch_id', 'left')
        ->join('users', 'users.id = pembelian.created_by', 'left')
        ->where('DATE(pembelian.tanggal) >=', $tanggalAwal)
        ->where('DATE(pembelian.tanggal) <=', $tanggalAkhir);

        if ($branchId) {
            $allQuery->where('pembelian.branch_id', $branchId);
        }
        if ($status) {
            $allQuery->where('pembelian.status_verifikasi', $status);
        }

        $allPembelian = $allQuery->findAll();

        // Calculate totals from ALL records (filtered but not paginated)
        $totalNominal = 0;
        $totalHargaBeli = 0;
        $totalHargaJual = 0;
        $pendingCount = 0;
        foreach ($allPembelian as $item) {
            $totalNominal += $item['total'];
            if ($item['status_verifikasi'] === 'pending') {
                $pendingCount++;
            }

            // Calculate totals for all purchase details
            $details = $this->pembelianDetailModel->select('
                pembelian_detail.*,
                COALESCE(b.harga_jual, 0) as harga_jual
            ')
            ->join('barang b', 'b.id = pembelian_detail.barang_id', 'left')
            ->where('pembelian_id', $item['id'])
            ->findAll();

            foreach ($details as $detail) {
                $totalHargaBeli += $detail['harga_beli'] * $detail['qty'];
                $totalHargaJual += ($detail['harga_jual'] ?? 0) * $detail['qty'];
            }
        }

        // Get detail data for paginated records
        $detailData = [];
        foreach ($pembelian as $item) {
            $details = $this->pembelianDetailModel->select('
                pembelian_detail.*,
                supplier.nama as supplier_nama,
                b.sku,
                b.sku_supplier,
                COALESCE(b.harga_jual, 0) as harga_jual
            ')
            ->join('supplier', 'supplier.id = pembelian_detail.supplier_id', 'left')
            ->join('barang b', 'b.id = pembelian_detail.barang_id', 'left')
            ->where('pembelian_id', $item['id']);

            if ($supplierId) {
                $details->where('pembelian_detail.supplier_id', $supplierId);
            }

            $detailData[$item['id']] = $details->findAll();
        }

        // Load filter data
        $branchModel = new \App\Models\BranchModel();
        $supplierModel = new \App\Models\SupplierModel();

        $branches = $branchModel->findAll();
        $suppliers = $supplierModel->findAll();

        // Get detail data for ALL records (for export)
        $allDetailData = [];
        foreach ($allPembelian as $item) {
            $details = $this->pembelianDetailModel->select('
                pembelian_detail.*,
                supplier.nama as supplier_nama,
                b.sku,
                b.sku_supplier,
                COALESCE(b.harga_jual, 0) as harga_jual
            ')
            ->join('supplier', 'supplier.id = pembelian_detail.supplier_id', 'left')
            ->join('barang b', 'b.id = pembelian_detail.barang_id', 'left')
            ->where('pembelian_id', $item['id']);

            if ($supplierId) {
                $details->where('pembelian_detail.supplier_id', $supplierId);
            }

            $allDetailData[$item['id']] = $details->findAll();
        }

        $data = [
            'title' => 'Laporan Pembelian',
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => '/'],
                ['title' => 'Laporan', 'url' => '/inventarisasi/laporan'],
                ['title' => 'Pembelian', 'url' => '']
            ],
            'pembelian' => $pembelian,
            'detail_data' => $detailData,
            'all_pembelian' => $allPembelian,
            'all_detail_data' => $allDetailData,
            'total_nominal' => $totalNominal,
            'total_harga_beli' => $totalHargaBeli,
            'total_harga_jual' => $totalHargaJual,
            'total_transaksi' => count($allPembelian),
            'pending_verifikasi' => $pendingCount,
            'branches' => $branches,
            'suppliers' => $suppliers,
            'pager' => $pager,
            'filters' => [
                'tanggal_awal' => $tanggalAwal,
                'tanggal_akhir' => $tanggalAkhir,
                'branch_id' => $branchId,
                'supplier_id' => $supplierId,
                'status' => $status
            ]
        ];

        // Export formats
        if ($format == 'excel') {
            return $this->exportPembelianToExcel($data);
        }
        if ($format == 'pdf') {
            return $this->exportPembelianToPdf($data);
        }

        return view('inventarisasi/laporan/pembelian', $data);
    }

    // LAPORAN PENJUALAN
    public function laporanPenjualan()
    {
        $tanggalAwal = $this->request->getGet('tanggal_awal') ?: date('Y-m-01');
        $tanggalAkhir = $this->request->getGet('tanggal_akhir') ?: date('Y-m-d');
        $branchId = $this->request->getGet('branch_id');
        $sumber = $this->request->getGet('sumber');
        $search = $this->request->getGet('search');
        $format = $this->request->getGet('format');

        // Build base query for counting and filtering
        $baseQuery = $this->riwayatPenjualanModel->select('
            riwayat_penjualan.*,
            branches.name as branch_name
        ')
        ->join('branches', 'branches.id = riwayat_penjualan.branch_id', 'left')
        ->where('DATE(riwayat_penjualan.tanggal) >=', $tanggalAwal)
        ->where('DATE(riwayat_penjualan.tanggal) <=', $tanggalAkhir);

        if ($branchId) {
            $baseQuery->where('riwayat_penjualan.branch_id', $branchId);
        }
        if ($sumber) {
            $baseQuery->where('riwayat_penjualan.sumber', $sumber);
        }

        // Filter out pending status transactions (verifikasi = 0)
        $baseQuery->where('riwayat_penjualan.verifikasi', 1);

        // Apply search filter if provided
        if ($search) {
            $baseQuery->groupStart()
                ->like('riwayat_penjualan.order_id', $search)
                ->orLike('branches.name', $search)
                ->orLike('riwayat_penjualan.sumber', $search)
                ->groupEnd();
        }

        $totalRecords = $baseQuery->countAllResults(false);

        // Setup pagination
        $perPage = (int)($this->request->getGet('per_page') ?? 25);
        if (!in_array($perPage, [25, 50, 100])) {
            $perPage = 25;
        }
        $page = (int)($this->request->getGet('page_penjualan') ?? 1);
        $offset = ($page - 1) * $perPage;

        // Clone query for data retrieval
        $dataQuery = clone $baseQuery;
        $penjualan = $dataQuery->select('riwayat_penjualan.*, branches.name as branch_name, users.username as verified_by_name')
                              ->join('users', 'users.id = riwayat_penjualan.verified_by', 'left')
                              ->orderBy('riwayat_penjualan.tanggal', 'DESC')
                              ->limit($perPage, $offset)
                              ->findAll();

        // Manual pagination object
        $pager = \Config\Services::pager();
        $pager = $pager->store('penjualan', $page, $perPage, $totalRecords);

        // Get ALL records for summary calculations (not paginated)
        $allQuery = $this->riwayatPenjualanModel->select('
            riwayat_penjualan.*,
            branches.name as branch_name
        ')
        ->join('branches', 'branches.id = riwayat_penjualan.branch_id', 'left');

        if ($branchId) {
            $allQuery->where('riwayat_penjualan.branch_id', $branchId);
        }
        if ($sumber) {
            $allQuery->where('riwayat_penjualan.sumber', $sumber);
        }

        // Filter out pending status transactions (verifikasi = 1)
        $allQuery->where('riwayat_penjualan.verifikasi', 1);

        $allPenjualan = $allQuery->where('DATE(riwayat_penjualan.tanggal) >=', $tanggalAwal)
                                ->where('DATE(riwayat_penjualan.tanggal) <=', $tanggalAkhir)
                                ->findAll();

        // Calculate totals from ALL records (filtered but not paginated)
        $detailData = [];
        $totalNominal = 0;
        $totalQty = 0;
        $totalDiskon = 0;
        foreach ($allPenjualan as $item) {
            $details = $this->detailPenjualanModel
                ->where('riwayat_id', $item['id'])
                ->findAll();
            $detailData[$item['id']] = $details;
            $totalNominal += $item['total'];

            foreach ($details as $detail) {
                $totalQty += $detail['qty'];
                $totalDiskon += ($detail['diskon'] ?? 0);
            }
        }

        // Calculate return data
        $returnModel = new \App\Models\ReturnModel();
        $returnDetailModel = new \App\Models\ReturnDetailModel();

        $returnQuery = $returnModel->select('returns.*, branches.name as branch_name')
            ->join('branches', 'branches.id = returns.branch_id', 'left')
            ->where('DATE(returns.tanggal) >=', $tanggalAwal)
            ->where('DATE(returns.tanggal) <=', $tanggalAkhir);

        if ($branchId) {
            $returnQuery->where('returns.branch_id', $branchId);
        }

        $allReturnsRaw = $returnQuery->where('returns.status_verifikasi', 'disetujui')->findAll();

        $totalReturnNominal = 0;
        $totalReturnQty = 0;
        $returnDetailData = [];
        $allReturns = [];

        foreach ($allReturnsRaw as $return) {
            $returnDetails = $returnDetailModel->getDetailsWithBarang($return['id']);
            $returnDetailData[$return['id']] = $returnDetails;

            // Calculate total for this return
            $returnTotal = 0;
            foreach ($returnDetails as $detail) {
                $returnTotal += $detail['subtotal'];
                $totalReturnQty += $detail['qty_return'];
            }

            // Add total to return array
            $return['total'] = $returnTotal;
            $allReturns[] = $return;

            $totalReturnNominal += $returnTotal;
        }

        // Calculate net values
        $netNominal = $totalNominal - $totalReturnNominal;
        $netQty = $totalQty - $totalReturnQty;

        // Get detail data for paginated records
        $detailDataPaginated = [];
        foreach ($penjualan as $item) {
            $details = $this->detailPenjualanModel->getDetailsWithBarang($item['id']);
            $detailDataPaginated[$item['id']] = $details;
        }

        // Load filter data
        $branchModel = new \App\Models\BranchModel();
        $branches = $branchModel->findAll();

        // Calculate source statistics from all filtered records
        $sourceSummary = [];
        foreach ($allPenjualan as $item) {
            $source = $item['sumber'];
            if (!isset($sourceSummary[$source])) {
                $sourceSummary[$source] = [
                    'count' => 0,
                    'total' => 0
                ];
            }
            $sourceSummary[$source]['count']++;
            $sourceSummary[$source]['total'] += $item['total'];
        }

        $data = [
            'title' => 'Laporan Penjualan',
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => '/'],
                ['title' => 'Laporan', 'url' => '/inventarisasi/laporan'],
                ['title' => 'Penjualan', 'url' => '']
            ],
            'penjualan' => $penjualan,
            'detail_data' => $detailDataPaginated,
            'all_penjualan' => $allPenjualan,
            'all_detail_data' => $detailData,
            'total_nominal' => $totalNominal,
            'total_qty' => $totalQty,
            'total_diskon' => $totalDiskon,
            'total_transaksi' => count($allPenjualan),
            'source_summary' => $sourceSummary,
            'branches' => $branches,
            'pager' => $pager,
            'filters' => [
                'tanggal_awal' => $tanggalAwal,
                'tanggal_akhir' => $tanggalAkhir,
                'branch_id' => $branchId,
                'sumber' => $sumber,
                'search' => $search
            ],
            // Return data
            'total_return_nominal' => $totalReturnNominal,
            'total_return_qty' => $totalReturnQty,
            'total_return_transaksi' => count($allReturns),
            'return_detail_data' => $returnDetailData,
            // Net values
            'net_nominal' => $netNominal,
            'net_qty' => $netQty,
            'all_returns' => $allReturns
        ];

        // Export formats
        if ($format == 'excel') {
            return $this->exportPenjualanToExcel($data);
        }
        if ($format == 'pdf') {
            return $this->exportPenjualanToPdf($data);
        }

        return view('inventarisasi/laporan/penjualan', $data);
    }

    // LAPORAN OPNAME
    public function laporanOpname()
    {
        $tanggalAwal = $this->request->getGet('tanggal_awal') ?: date('Y-m-01');
        $tanggalAkhir = $this->request->getGet('tanggal_akhir') ?: date('Y-m-d');
        $branchId = $this->request->getGet('branch_id');
        $status = $this->request->getGet('status');
        $format = $this->request->getGet('format');

        // Build query
        $query = $this->stokOpnameModel->withBranch()
            ->where('DATE(stok_opname.tanggal) >=', $tanggalAwal)
            ->where('DATE(stok_opname.tanggal) <=', $tanggalAkhir);

        if ($branchId) {
            $query->where('stok_opname.branch_id', $branchId);
        }
        
        // Filter by status - default to approved/verified only
        if ($status) {
            $query->where('stok_opname.status', $status);
        } else {
            // Show only approved/verified opname by default in report
            $query->whereIn('stok_opname.status', ['approved', 'verified']);
        }

        $opname = $query->orderBy('stok_opname.tanggal', 'DESC')->findAll();

        // Get summary data
        $summaryData = [];
        $totalSelisihNilai = 0;
        foreach ($opname as $item) {
            $summary = $this->stokOpnameDetailModel->getSummary($item['id']);
            $summaryData[$item['id']] = $summary;
            $totalSelisihNilai += $summary['net_nilai_selisih'];
        }

        $data = [
            'title' => 'Laporan Stock Opname',
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => '/'],
                ['title' => 'Laporan', 'url' => '/inventarisasi/laporan'],
                ['title' => 'Stock Opname', 'url' => '']
            ],
            'opname' => $opname,
            'summary_data' => $summaryData,
            'total_selisih_nilai' => $totalSelisihNilai,
            'filters' => [
                'tanggal_awal' => $tanggalAwal,
                'tanggal_akhir' => $tanggalAkhir,
                'branch_id' => $branchId,
                'status' => $status
            ]
        ];

        // Export formats
        if ($format == 'excel') {
            return $this->exportOpnameToExcel($data);
        }
        if ($format == 'pdf') {
            return $this->exportOpnameToPdf($data);
        }

        return view('inventarisasi/laporan/opname', $data);
    }

    // LAPORAN TRANSFER BARANG (ANTAR CABANG)
    public function laporanTransfer()
    {
        $tanggalAwal = $this->request->getGet('tanggal_awal') ?: date('Y-m-01');
        $tanggalAkhir = $this->request->getGet('tanggal_akhir') ?: date('Y-m-d');
        $branchId = $this->request->getGet('branch_id');
        $status = $this->request->getGet('status');
        $format = $this->request->getGet('format');

        // Build query
        $query = $this->transferModel->withRelations()
            ->where('DATE(transfer.created_at) >=', $tanggalAwal)
            ->where('DATE(transfer.created_at) <=', $tanggalAkhir);

        if ($branchId) {
            $query->where('(transfer.branch_asal = ' . $branchId . ' OR transfer.branch_tujuan = ' . $branchId . ')');
        }

        $transfer = $query->orderBy('transfer.created_at', 'DESC')->findAll();

        // Calculate statistics
        $stats = [
            'total_transfer' => count($transfer),
            'total_qty_transfer' => 0
        ];

        // Get detail data
        $detailData = [];
        foreach ($transfer as $item) {
            $details = db_connect()->table('transfer_detail')
                ->join('barang', 'barang.id = transfer_detail.barang_id', 'left')
                ->where('transfer_id', $item['id'])
                ->select('transfer_detail.*, barang.nama as nama_barang, barang.sku')
                ->get()->getResultArray();

            $detailData[$item['id']] = $details;
            foreach ($details as $detail) {
                $stats['total_qty_transfer'] += $detail['jumlah'];
            }
        }

        // Load filter data
        $branchModel = new \App\Models\BranchModel();
        $branches = $branchModel->findAll();

        $data = [
            'title' => 'Laporan Transfer Barang',
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => '/'],
                ['title' => 'Laporan', 'url' => '/inventarisasi/laporan'],
                ['title' => 'Transfer Barang', 'url' => '']
            ],
            'transfer' => $transfer,
            'detail_data' => $detailData,
            'stats' => $stats,
            'branches' => $branches,
            'filters' => [
                'tanggal_awal' => $tanggalAwal,
                'tanggal_akhir' => $tanggalAkhir,
                'branch_id' => $branchId,
                'status' => $status
            ]
        ];

        // Export formats
        if ($format == 'excel') {
            return $this->exportTransferToExcel($data);
        }
        if ($format == 'pdf') {
            return $this->exportTransferToPdf($data);
        }

        return view('inventarisasi/laporan/transfer', $data);
    }

    // LAPORAN PENERIMAAN BARANG (DARI PRODUKSI)
    public function laporanPenerimaan()
    {
        $tanggalAwal = $this->request->getGet('tanggal_awal') ?: date('Y-m-01');
        $tanggalAkhir = $this->request->getGet('tanggal_akhir') ?: date('Y-m-d');
        $branchId = $this->request->getGet('branch_id');
        $plantId = $this->request->getGet('plant_id');
        $format = $this->request->getGet('format');

        // Get received shipments
        $query = $this->shippingModel->withRelations()
            ->where('shipping.status', 'diterima')
            ->where('DATE(shipping.tanggal_terima) >=', $tanggalAwal)
            ->where('DATE(shipping.tanggal_terima) <=', $tanggalAkhir);

        if ($branchId) {
            $query->where('shipping.branch_id', $branchId);
        }
        if ($plantId) {
            $query->where('shipping.plant_id', $plantId);
        }

        $penerimaan = $query->orderBy('shipping.tanggal_terima', 'DESC')->findAll();

        // Calculate statistics
        $stats = [
            'total_penerimaan' => count($penerimaan),
            'total_qty_diterima' => array_sum(array_column($penerimaan, 'qty_diterima')),
            'avg_delivery_time' => 0
        ];

        $totalDeliveryHours = 0;
        $deliveryCount = 0;
        foreach ($penerimaan as $item) {
            if ($item['tanggal_kirim'] && $item['tanggal_terima']) {
                $kirim = new \DateTime($item['tanggal_kirim']);
                $terima = new \DateTime($item['tanggal_terima']);
                $diff = $terima->diff($kirim);
                $totalDeliveryHours += ($diff->days * 24) + $diff->h;
                $deliveryCount++;
            }
        }

        if ($deliveryCount > 0) {
            $stats['avg_delivery_time'] = $totalDeliveryHours / $deliveryCount;
        }

        // Load filter data
        $branchModel = new \App\Models\BranchModel();
        $plantModel = new \App\Models\PlantModel();

        $branches = $branchModel->findAll();
        $plants = $plantModel->findAll();

        $data = [
            'title' => 'Laporan Penerimaan Barang',
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => '/'],
                ['title' => 'Laporan', 'url' => '/inventarisasi/laporan'],
                ['title' => 'Penerimaan Barang', 'url' => '']
            ],
            'penerimaan' => $penerimaan,
            'stats' => $stats,
            'branches' => $branches,
            'plants' => $plants,
            'filters' => [
                'tanggal_awal' => $tanggalAwal,
                'tanggal_akhir' => $tanggalAkhir,
                'branch_id' => $branchId,
                'plant_id' => $plantId
            ]
        ];

        // Export formats
        if ($format == 'excel') {
            return $this->exportPenerimaanToExcel($data);
        }
        if ($format == 'pdf') {
            return $this->exportPenerimaanToPdf($data);
        }

        return view('inventarisasi/laporan/penerimaan', $data);
    }

    // EXPORT METHODS
    private function exportStokToExcel($data)
    {
        $filename = 'laporan_stok_' . date('Y-m-d_H-i-s') . '.xlsx';

        // Use all data for export
        $exportData = $data['all_barang'] ?? $data['barang'];
        $role = strtolower(session('role') ?? '');
        $showBranch = in_array($role, ['admin', 'owner']);

        // Create new Spreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Stok');

        // Set header style
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ];

        // Set headers
        $headers = ['No', 'SKU'];
        if ($showBranch) $headers[] = 'Cabang';
        $headers = array_merge($headers, ['Nama Barang', 'Kategori', 'Jenis', 'Supplier', 'Warna', 'Ukuran', 'Stok', 'Harga Jual', 'Nilai Stok', 'Status']);
        
        $colLetter = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($colLetter . '1', $header);
            $colLetter++;
        }
        $lastCol = chr(ord('A') + count($headers) - 1);
        $sheet->getStyle('A1:' . $lastCol . '1')->applyFromArray($headerStyle);

        // Fill data
        $row = 2;
        $no = 1;
        $totalStok = 0;
        $totalNilai = 0;

        foreach ($exportData as $item) {
            $status = 'Stok Aman';
            if ($item['stok'] <= 0) $status = 'Habis';
            elseif ($item['stok'] <= 5) $status = 'Stok Minimal';
            elseif ($item['stok'] <= 10) $status = 'Stok Sedang';

            $nilaiStok = $item['stok'] * $item['harga_jual'];
            $totalStok += $item['stok'];
            $totalNilai += $nilaiStok;

            $col = 0;
            $data = [$no++, $item['sku'] ?? '-'];
            if ($showBranch) $data[] = $item['branch_name'] ?? '-';
            $data = array_merge($data, [
                $item['nama'],
                $item['kategori_names'] ?? '-',
                $item['jenis_nama'] ?? '-',
                $item['supplier_nama'] ?? '-',
                $item['warna_nama'] ?? '-',
                $item['ukuran_nama'] ?? '-',
                $item['stok'],
                $item['harga_jual'],
                $nilaiStok,
                $status
            ]);

            $colLetter = 'A';
            foreach ($data as $value) {
                $sheet->setCellValue($colLetter . $row, $value);
                $colLetter++;
            }

            $row++;
        }

        // Add totals row
        $totalRow = $row;
        $totalData = ['', ''];
        if ($showBranch) $totalData[] = '';
        $totalData = array_merge($totalData, ['', '', '', '', '', '', 'TOTAL:', $totalStok, '', $totalNilai]);

        $colLetter = 'A';
        foreach ($totalData as $value) {
            $sheet->setCellValue($colLetter . $totalRow, $value);
            $colLetter++;
        }

        // Style totals row
        $totalStyle = [
            'font' => ['bold' => true],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E7E6E6']],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A' . $totalRow . ':' . $lastCol . $totalRow)->applyFromArray($totalStyle);

        // Auto size columns
        foreach (range('A', $lastCol) as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Set number format for currency columns
        $stokCol = $showBranch ? 'J' : 'I';
        $hargaCol = $showBranch ? 'K' : 'J';
        $nilaiCol = $showBranch ? 'L' : 'K';
        
        $sheet->getStyle($hargaCol . '2:' . $hargaCol . ($row - 1))->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle($nilaiCol . '2:' . $nilaiCol . $totalRow)->getNumberFormat()->setFormatCode('#,##0');

        // Write to output
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        ob_start();
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        return $this->response
            ->setContentType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($excelOutput);
    }

    private function exportStokToPdf($data)
    {
        $filename = 'laporan_stok_' . date('Y-m-d_H-i-s') . '.pdf';

        // Use all data for export
        $exportData = $data['all_barang'] ?? $data['barang'];
        
        // Use Dompdf library
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new \Dompdf\Dompdf($options);

        $role = strtolower(session('role') ?? '');
        $showBranch = in_array($role, ['admin', 'owner']);

        // Calculate totals
        $totalBarang = count($exportData);
        $totalStok = 0;
        $totalNilai = 0;
        
        foreach ($exportData as $item) {
            $totalStok += $item['stok'];
            $totalNilai += ($item['stok'] * $item['harga_jual']);
        }

        // Create HTML for PDF
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    font-size: 10px;
                }
                h2 { 
                    text-align: center; 
                    margin-bottom: 5px;
                }
                .info { 
                    text-align: center; 
                    margin-bottom: 15px;
                    font-size: 9px;
                }
                table { 
                    border-collapse: collapse; 
                    width: 100%; 
                    font-size: 8px;
                }
                th, td { 
                    border: 1px solid #000; 
                    padding: 4px; 
                    text-align: left; 
                }
                th { 
                    background-color: #e0e0e0; 
                    font-weight: bold;
                }
                .text-right { text-align: right; }
                .text-center { text-align: center; }
                .total-row {
                    background-color: #f5f5f5;
                    font-weight: bold;
                }
            </style>
        </head>
        <body>
            <h2>Laporan Stok Barang</h2>
            <div class="info">Dicetak: ' . date('d/m/Y H:i:s') . '</div>
            <table>
                <thead>
                    <tr>
                        <th width="3%">No</th>
                        <th width="10%">SKU</th>';
        
        if ($showBranch) {
            $html .= '<th width="8%">Cabang</th>';
        }
        
        $html .= '
                        <th width="20%">Nama Barang</th>
                        <th width="12%">Kategori</th>
                        <th width="10%">Jenis</th>
                        <th width="10%">Supplier</th>
                        <th width="5%">Stok</th>
                        <th width="10%">Harga Jual</th>
                        <th width="12%">Nilai Stok</th>
                    </tr>
                </thead>
                <tbody>';

        $no = 1;
        foreach ($exportData as $item) {
            $html .= '<tr>';
            $html .= '<td class="text-center">' . $no++ . '</td>';
            $html .= '<td>' . htmlspecialchars($item['sku'] ?? '-') . '</td>';
            
            if ($showBranch) {
                $html .= '<td>' . htmlspecialchars($item['branch_name'] ?? '-') . '</td>';
            }
            
            $html .= '<td>' . htmlspecialchars($item['nama']) . '</td>';
            $html .= '<td>' . htmlspecialchars($item['kategori_names'] ?? '-') . '</td>';
            $html .= '<td>' . htmlspecialchars($item['jenis_nama'] ?? '-') . '</td>';
            $html .= '<td>' . htmlspecialchars($item['supplier_nama'] ?? '-') . '</td>';
            $html .= '<td class="text-center">' . number_format($item['stok'], 0, ',', '.') . '</td>';
            $html .= '<td class="text-right">Rp ' . number_format($item['harga_jual'], 0, ',', '.') . '</td>';
            $html .= '<td class="text-right">Rp ' . number_format($item['stok'] * $item['harga_jual'], 0, ',', '.') . '</td>';
            $html .= '</tr>';
        }
        
        // Add total row
        $colspan = $showBranch ? 7 : 6;
        $html .= '
                    <tr class="total-row">
                        <td colspan="' . $colspan . '" class="text-right"><strong>TOTAL (' . number_format($totalBarang, 0, ',', '.') . ' Items)</strong></td>
                        <td class="text-center"><strong>' . number_format($totalStok, 0, ',', '.') . '</strong></td>
                        <td>&nbsp;</td>
                        <td class="text-right"><strong>Rp ' . number_format($totalNilai, 0, ',', '.') . '</strong></td>
                    </tr>';

        $html .= '
                </tbody>
            </table>
        </body>
        </html>';

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }

    private function exportPembelianToExcel($data)
    {
        $filename = 'laporan_pembelian_' . date('Y-m-d_H-i-s') . '.xlsx';

        // Create new Spreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Pembelian');

        // Set header style
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ];

        // Set headers
        $headers = ['No', 'No Faktur', 'Tanggal', 'Cabang', 'Supplier', 'SKU', 'Nama Barang', 'Qty', 'Harga Beli', 'Harga Jual', 'Subtotal Beli', 'Subtotal Jual', 'Margin'];
        
        $colLetter = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($colLetter . '1', $header);
            $colLetter++;
        }
        $sheet->getStyle('A1:M1')->applyFromArray($headerStyle);

        // Fill data
        $row = 2;
        $no = 1;
        $totalQty = 0;
        $totalBeli = 0;
        $totalJual = 0;

        // Use all_pembelian for export (all filtered data, not paginated)
        $exportPembelian = $data['all_pembelian'] ?? $data['pembelian'];
        $exportDetailData = $data['all_detail_data'] ?? $data['detail_data'];

        foreach ($exportPembelian as $item) {
            $details = $exportDetailData[$item['id']] ?? [];
            
            if (empty($details)) {
                $sheet->setCellValue('A' . $row, $no++);
                $sheet->setCellValue('B' . $row, $item['no_faktur'] ?? $item['id']);
                $sheet->setCellValue('C' . $row, date('d/m/Y', strtotime($item['tanggal'])));
                $sheet->setCellValue('D' . $row, $item['branch_name'] ?? '-');
                $sheet->setCellValue('E' . $row, 'Tidak ada detail');
                $row++;
            } else {
                foreach ($details as $detail) {
                    $subtotalBeli = $detail['harga_beli'] * $detail['qty'];
                    $subtotalJual = ($detail['harga_jual'] ?? 0) * $detail['qty'];
                    $margin = $subtotalJual - $subtotalBeli;
                    
                    $totalQty += $detail['qty'];
                    $totalBeli += $subtotalBeli;
                    $totalJual += $subtotalJual;
                    
                    $sheet->setCellValue('A' . $row, $no);
                    $sheet->setCellValue('B' . $row, $item['no_faktur'] ?? $item['id']);
                    $sheet->setCellValue('C' . $row, date('d/m/Y', strtotime($item['tanggal'])));
                    $sheet->setCellValue('D' . $row, $item['branch_name'] ?? '-');
                    $sheet->setCellValue('E' . $row, $detail['supplier_nama'] ?? '-');
                    $sheet->setCellValue('F' . $row, $detail['sku'] ?? '-');
                    $sheet->setCellValue('G' . $row, $detail['nama_barang'] ?? '-');
                    $sheet->setCellValue('H' . $row, $detail['qty']);
                    $sheet->setCellValue('I' . $row, $detail['harga_beli']);
                    $sheet->setCellValue('J' . $row, $detail['harga_jual'] ?? 0);
                    $sheet->setCellValue('K' . $row, $subtotalBeli);
                    $sheet->setCellValue('L' . $row, $subtotalJual);
                    $sheet->setCellValue('M' . $row, $margin);
                    
                    $row++;
                }
                $no++;
            }
        }

        // Add totals row
        $totalRow = $row;
        $sheet->setCellValue('A' . $totalRow, '');
        $sheet->setCellValue('B' . $totalRow, '');
        $sheet->setCellValue('C' . $totalRow, '');
        $sheet->setCellValue('D' . $totalRow, '');
        $sheet->setCellValue('E' . $totalRow, '');
        $sheet->setCellValue('F' . $totalRow, '');
        $sheet->setCellValue('G' . $totalRow, 'TOTAL:');
        $sheet->setCellValue('H' . $totalRow, $totalQty);
        $sheet->setCellValue('I' . $totalRow, '');
        $sheet->setCellValue('J' . $totalRow, '');
        $sheet->setCellValue('K' . $totalRow, $totalBeli);
        $sheet->setCellValue('L' . $totalRow, $totalJual);
        $sheet->setCellValue('M' . $totalRow, $totalJual - $totalBeli);

        // Style totals row
        $totalStyle = [
            'font' => ['bold' => true],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E7E6E6']],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A' . $totalRow . ':M' . $totalRow)->applyFromArray($totalStyle);

        // Auto size columns
        foreach (range('A', 'M') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Set number format for currency columns
        $sheet->getStyle('I2:M' . $totalRow)->getNumberFormat()->setFormatCode('#,##0');

        // Write to output
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        ob_start();
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        return $this->response
            ->setContentType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($excelOutput);
    }

    private function exportPembelianToPdf($data)
    {
        $filename = 'laporan_pembelian_' . date('Y-m-d_H-i-s') . '.pdf';

        // Use Dompdf library
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new \Dompdf\Dompdf($options);

        // Calculate totals
        $totalQty = 0;
        $totalBeli = 0;
        $totalJual = 0;
        
        // Use all_pembelian for export (all filtered data, not paginated)
        $exportPembelian = $data['all_pembelian'] ?? $data['pembelian'];
        $exportDetailData = $data['all_detail_data'] ?? $data['detail_data'];
        
        foreach ($exportPembelian as $item) {
            $details = $exportDetailData[$item['id']] ?? [];
            foreach ($details as $detail) {
                $totalQty += $detail['qty'];
                $totalBeli += ($detail['harga_beli'] * $detail['qty']);
                $totalJual += (($detail['harga_jual'] ?? 0) * $detail['qty']);
            }
        }

        // Create HTML for PDF
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    font-size: 8px;
                }
                h2 { 
                    text-align: center; 
                    margin-bottom: 5px;
                    font-size: 14px;
                }
                .info { 
                    text-align: center; 
                    margin-bottom: 10px;
                    font-size: 9px;
                }
                table { 
                    border-collapse: collapse; 
                    width: 100%; 
                    font-size: 7px;
                }
                th, td { 
                    border: 1px solid #000; 
                    padding: 3px; 
                    text-align: left; 
                }
                th { 
                    background-color: #e0e0e0; 
                    font-weight: bold;
                }
                .text-right { text-align: right; }
                .text-center { text-align: center; }
                .total-row {
                    background-color: #f5f5f5;
                    font-weight: bold;
                }
            </style>
        </head>
        <body>
            <h2>Laporan Pembelian</h2>
            <div class="info">
                Periode: ' . date('d/m/Y', strtotime($data['filters']['tanggal_awal'])) . ' - ' . date('d/m/Y', strtotime($data['filters']['tanggal_akhir'])) . '<br>
                Dicetak: ' . date('d/m/Y H:i:s') . '
            </div>
            <table>
                <thead>
                    <tr>
                        <th width="3%">No</th>
                        <th width="8%">No Faktur</th>
                        <th width="7%">Tanggal</th>
                        <th width="8%">Cabang</th>
                        <th width="10%">Supplier</th>
                        <th width="8%">SKU</th>
                        <th width="18%">Nama Barang</th>
                        <th width="5%">Qty</th>
                        <th width="10%">Harga Beli</th>
                        <th width="10%">Harga Jual</th>
                        <th width="13%">Subtotal Beli</th>
                    </tr>
                </thead>
                <tbody>';

        $no = 1;
        foreach ($exportPembelian as $item) {
            $details = $exportDetailData[$item['id']] ?? [];
            
            if (empty($details)) {
                $html .= '<tr>';
                $html .= '<td class="text-center">' . $no++ . '</td>';
                $html .= '<td>' . htmlspecialchars($item['no_faktur'] ?? $item['id']) . '</td>';
                $html .= '<td>' . date('d/m/Y', strtotime($item['tanggal'])) . '</td>';
                $html .= '<td>' . htmlspecialchars($item['branch_name'] ?? '-') . '</td>';
                $html .= '<td colspan="7" class="text-center">Tidak ada detail</td>';
                $html .= '</tr>';
            } else {
                foreach ($details as $detail) {
                    $subtotalBeli = $detail['harga_beli'] * $detail['qty'];
                    
                    $html .= '<tr>';
                    $html .= '<td class="text-center">' . $no . '</td>';
                    $html .= '<td>' . htmlspecialchars($item['no_faktur'] ?? $item['id']) . '</td>';
                    $html .= '<td>' . date('d/m/Y', strtotime($item['tanggal'])) . '</td>';
                    $html .= '<td>' . htmlspecialchars($item['branch_name'] ?? '-') . '</td>';
                    $html .= '<td>' . htmlspecialchars($detail['supplier_nama'] ?? '-') . '</td>';
                    $html .= '<td>' . htmlspecialchars($detail['sku'] ?? '-') . '</td>';
                    $html .= '<td>' . htmlspecialchars($detail['nama_barang'] ?? '-') . '</td>';
                    $html .= '<td class="text-center">' . number_format($detail['qty'], 0, ',', '.') . '</td>';
                    $html .= '<td class="text-right">Rp ' . number_format($detail['harga_beli'], 0, ',', '.') . '</td>';
                    $html .= '<td class="text-right">Rp ' . number_format($detail['harga_jual'] ?? 0, 0, ',', '.') . '</td>';
                    $html .= '<td class="text-right">Rp ' . number_format($subtotalBeli, 0, ',', '.') . '</td>';
                    $html .= '</tr>';
                }
                $no++;
            }
        }
        
        // Add total row
        $html .= '
                    <tr class="total-row">
                        <td colspan="7" class="text-right"><strong>TOTAL (' . count($exportPembelian) . ' Transaksi)</strong></td>
                        <td class="text-center"><strong>' . number_format($totalQty, 0, ',', '.') . '</strong></td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td class="text-right"><strong>Rp ' . number_format($totalBeli, 0, ',', '.') . '</strong></td>
                    </tr>';

        $html .= '
                </tbody>
            </table>
            <br>
            <table style="border: none; width: 40%; font-size: 8px;">
                <tr style="border: none;">
                    <td style="border: none; padding: 2px;"><strong>Total Pembelian:</strong></td>
                    <td style="border: none; padding: 2px;" class="text-right"><strong>Rp ' . number_format($data['total_harga_beli'], 0, ',', '.') . '</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px;"><strong>Potensi Penjualan:</strong></td>
                    <td style="border: none; padding: 2px;" class="text-right"><strong>Rp ' . number_format($data['total_harga_jual'], 0, ',', '.') . '</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px;"><strong>Potensi Margin:</strong></td>
                    <td style="border: none; padding: 2px;" class="text-right"><strong>Rp ' . number_format($data['total_harga_jual'] - $data['total_harga_beli'], 0, ',', '.') . '</strong></td>
                </tr>
            </table>
        </body>
        </html>';

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }

    private function exportPenjualanToExcel($data)
    {
        $filename = 'laporan_penjualan_' . date('Y-m-d_H-i-s') . '.xlsx';

        // Create new Spreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Penjualan');

        // Set header style
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ];

        // Set headers
        $headers = ['No', 'Order ID', 'Tanggal', 'Cabang', 'Sumber', 'SKU', 'Nama Barang', 'Qty', 'Harga Jual', 'Diskon', 'Subtotal'];
        
        $colLetter = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($colLetter . '1', $header);
            $colLetter++;
        }
        $sheet->getStyle('A1:K1')->applyFromArray($headerStyle);

        // Fill data
        $row = 2;
        $no = 1;
        $totalQty = 0;
        $totalDiskon = 0;
        $totalNominal = 0;

        // Use all_penjualan for export (all filtered data, not paginated)
        $exportPenjualan = $data['all_penjualan'] ?? $data['penjualan'];
        $exportDetailData = $data['all_detail_data'] ?? $data['detail_data'];

        foreach ($exportPenjualan as $item) {
            $details = $exportDetailData[$item['id']] ?? [];
            
            if (empty($details)) {
                $sheet->setCellValue('A' . $row, $no++);
                $sheet->setCellValue('B' . $row, $item['order_id'] ?? '-');
                $sheet->setCellValue('C' . $row, date('d/m/Y', strtotime($item['tanggal'])));
                $sheet->setCellValue('D' . $row, $item['branch_name'] ?? '-');
                $sheet->setCellValue('E' . $row, $item['sumber'] ?? '-');
                $sheet->setCellValue('F' . $row, 'Tidak ada detail');
                $row++;
            } else {
                foreach ($details as $detail) {
                    $totalQty += $detail['qty'];
                    $totalDiskon += ($detail['diskon'] ?? 0);
                    $totalNominal += $detail['subtotal'];
                    
                    $sheet->setCellValue('A' . $row, $no);
                    $sheet->setCellValue('B' . $row, $item['order_id'] ?? '-');
                    $sheet->setCellValue('C' . $row, date('d/m/Y', strtotime($item['tanggal'])));
                    $sheet->setCellValue('D' . $row, $item['branch_name'] ?? '-');
                    $sheet->setCellValue('E' . $row, $item['sumber'] ?? '-');
                    $sheet->setCellValue('F' . $row, $detail['sku'] ?? '-');
                    $sheet->setCellValue('G' . $row, $detail['nama_barang'] ?? '-');
                    $sheet->setCellValue('H' . $row, $detail['qty']);
                    $sheet->setCellValue('I' . $row, $detail['harga_jual']);
                    $sheet->setCellValue('J' . $row, $detail['diskon'] ?? 0);
                    $sheet->setCellValue('K' . $row, $detail['subtotal']);
                    
                    $row++;
                }
                $no++;
            }
        }

        // Add totals row
        $totalRow = $row;
        $sheet->setCellValue('A' . $totalRow, '');
        $sheet->setCellValue('B' . $totalRow, '');
        $sheet->setCellValue('C' . $totalRow, '');
        $sheet->setCellValue('D' . $totalRow, '');
        $sheet->setCellValue('E' . $totalRow, '');
        $sheet->setCellValue('F' . $totalRow, '');
        $sheet->setCellValue('G' . $totalRow, 'TOTAL:');
        $sheet->setCellValue('H' . $totalRow, $totalQty);
        $sheet->setCellValue('I' . $totalRow, '');
        $sheet->setCellValue('J' . $totalRow, $totalDiskon);
        $sheet->setCellValue('K' . $totalRow, $totalNominal);

        // Style totals row
        $totalStyle = [
            'font' => ['bold' => true],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E7E6E6']],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
        ];
        $sheet->getStyle('A' . $totalRow . ':K' . $totalRow)->applyFromArray($totalStyle);

        // Auto size columns
        foreach (range('A', 'K') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Set number format for currency columns
        $sheet->getStyle('I2:K' . $totalRow)->getNumberFormat()->setFormatCode('#,##0');

        // Write to output
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        ob_start();
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        return $this->response
            ->setContentType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($excelOutput);
    }

    private function exportPenjualanToPdf($data)
    {
        $filename = 'laporan_penjualan_' . date('Y-m-d_H-i-s') . '.pdf';

        // Use Dompdf library
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new \Dompdf\Dompdf($options);

        // Calculate totals
        $totalQty = 0;
        $totalDiskon = 0;
        $totalNominal = 0;
        
        // Use all_penjualan for export (all filtered data, not paginated)
        $exportPenjualan = $data['all_penjualan'] ?? $data['penjualan'];
        $exportDetailData = $data['all_detail_data'] ?? $data['detail_data'];

        foreach ($exportPenjualan as $item) {
            $details = $exportDetailData[$item['id']] ?? [];
            foreach ($details as $detail) {
                $totalQty += $detail['qty'];
                $totalDiskon += ($detail['diskon'] ?? 0);
                $totalNominal += $detail['subtotal'];
            }
        }

        // Create HTML for PDF
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    font-size: 8px;
                }
                h2 { 
                    text-align: center; 
                    margin-bottom: 5px;
                    font-size: 14px;
                }
                .info { 
                    text-align: center; 
                    margin-bottom: 10px;
                    font-size: 9px;
                }
                table { 
                    border-collapse: collapse; 
                    width: 100%; 
                    font-size: 7px;
                }
                th, td { 
                    border: 1px solid #000; 
                    padding: 3px; 
                    text-align: left; 
                }
                th { 
                    background-color: #e0e0e0; 
                    font-weight: bold;
                }
                .text-right { text-align: right; }
                .text-center { text-align: center; }
                .total-row {
                    background-color: #f5f5f5;
                    font-weight: bold;
                }
            </style>
        </head>
        <body>
            <h2>Laporan Penjualan</h2>
            <div class="info">
                Periode: ' . date('d/m/Y', strtotime($data['filters']['tanggal_awal'])) . ' - ' . date('d/m/Y', strtotime($data['filters']['tanggal_akhir'])) . '<br>
                Dicetak: ' . date('d/m/Y H:i:s') . '
            </div>
            <table>
                <thead>
                    <tr>
                        <th width="3%">No</th>
                        <th width="10%">Order ID</th>
                        <th width="8%">Tanggal</th>
                        <th width="8%">Cabang</th>
                        <th width="8%">Sumber</th>
                        <th width="8%">SKU</th>
                        <th width="20%">Nama Barang</th>
                        <th width="5%">Qty</th>
                        <th width="10%">Harga Jual</th>
                        <th width="10%">Diskon</th>
                        <th width="10%">Subtotal</th>
                    </tr>
                </thead>
                <tbody>';

        $no = 1;
        foreach ($exportPenjualan as $item) {
            $details = $exportDetailData[$item['id']] ?? [];
            
            if (empty($details)) {
                $html .= '<tr>';
                $html .= '<td class="text-center">' . $no++ . '</td>';
                $html .= '<td>' . htmlspecialchars($item['order_id'] ?? '-') . '</td>';
                $html .= '<td>' . date('d/m/Y', strtotime($item['tanggal'])) . '</td>';
                $html .= '<td>' . htmlspecialchars($item['branch_name'] ?? '-') . '</td>';
                $html .= '<td>' . htmlspecialchars($item['sumber'] ?? '-') . '</td>';
                $html .= '<td colspan="6" class="text-center">Tidak ada detail</td>';
                $html .= '</tr>';
            } else {
                foreach ($details as $detail) {
                    $html .= '<tr>';
                    $html .= '<td class="text-center">' . $no . '</td>';
                    $html .= '<td>' . htmlspecialchars($item['order_id'] ?? '-') . '</td>';
                    $html .= '<td>' . date('d/m/Y', strtotime($item['tanggal'])) . '</td>';
                    $html .= '<td>' . htmlspecialchars($item['branch_name'] ?? '-') . '</td>';
                    $html .= '<td>' . htmlspecialchars($item['sumber'] ?? '-') . '</td>';
                    $html .= '<td>' . htmlspecialchars($detail['sku'] ?? '-') . '</td>';
                    $html .= '<td>' . htmlspecialchars($detail['nama_barang'] ?? '-') . '</td>';
                    $html .= '<td class="text-center">' . number_format($detail['qty'], 0, ',', '.') . '</td>';
                    $html .= '<td class="text-right">Rp ' . number_format($detail['harga_jual'], 0, ',', '.') . '</td>';
                    $html .= '<td class="text-right">Rp ' . number_format($detail['diskon'] ?? 0, 0, ',', '.') . '</td>';
                    $html .= '<td class="text-right">Rp ' . number_format($detail['subtotal'], 0, ',', '.') . '</td>';
                    $html .= '</tr>';
                }
                $no++;
            }
        }
        
        // Add total row
        $html .= '
                    <tr class="total-row">
                        <td colspan="7" class="text-right"><strong>TOTAL (' . count($exportPenjualan) . ' Transaksi)</strong></td>
                        <td class="text-center"><strong>' . number_format($totalQty, 0, ',', '.') . '</strong></td>
                        <td>&nbsp;</td>
                        <td class="text-right"><strong>Rp ' . number_format($totalDiskon, 0, ',', '.') . '</strong></td>
                        <td class="text-right"><strong>Rp ' . number_format($totalNominal, 0, ',', '.') . '</strong></td>
                    </tr>';

        $html .= '
                </tbody>
            </table>
            <br>
            <table style="border: none; width: 40%; font-size: 8px;">
                <tr style="border: none;">
                    <td style="border: none; padding: 2px;"><strong>Total Penjualan:</strong></td>
                    <td style="border: none; padding: 2px;" class="text-right"><strong>Rp ' . number_format($data['total_nominal'], 0, ',', '.') . '</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px;"><strong>Total Diskon:</strong></td>
                    <td style="border: none; padding: 2px;" class="text-right"><strong>Rp ' . number_format($data['total_diskon'], 0, ',', '.') . '</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px;"><strong>Total Qty:</strong></td>
                    <td style="border: none; padding: 2px;" class="text-right"><strong>' . number_format($data['total_qty'], 0, ',', '.') . ' pcs</strong></td>
                </tr>
            </table>
        </body>
        </html>';

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }

    private function exportOpnameToExcel($data)
    {
        // Implement Excel export for opname
        return $this->response->download('laporan_opname_' . date('Y-m-d') . '.xlsx', null);
    }

    private function exportOpnameToPdf($data)
    {
        // Implement PDF export for opname
        return $this->response->download('laporan_opname_' . date('Y-m-d') . '.pdf', null);
    }

    private function exportTransferToExcel($data)
    {
        // Implement Excel export for transfer
        return $this->response->download('laporan_transfer_' . date('Y-m-d') . '.xlsx', null);
    }

    private function exportTransferToPdf($data)
    {
        // Implement PDF export for transfer
        return $this->response->download('laporan_transfer_' . date('Y-m-d') . '.pdf', null);
    }

    private function exportPenerimaanToExcel($data)
    {
        // Implement Excel export for penerimaan
        return $this->response->download('laporan_penerimaan_' . date('Y-m-d') . '.xlsx', null);
    }

    private function exportPenerimaanToPdf($data)
    {
        // Implement PDF export for penerimaan
        return $this->response->download('laporan_penerimaan_' . date('Y-m-d') . '.pdf', null);
    }
}