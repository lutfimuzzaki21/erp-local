<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\PembelianModel;
use App\Models\RiwayatPenjualanModel;
use App\Models\DetailPenjualanModel;
use App\Models\PembelianDetailModel;
use App\Models\BarangLogModel;
use App\Models\BranchModel;
use App\Models\SupplierModel;

class Dashboard extends BaseController
{
    protected $barangModel;
    protected $pembelianModel;
    protected $riwayatPenjualanModel;
    protected $detailPenjualanModel;
    protected $pembelianDetailModel;
    protected $barangLogModel;
    protected $branchModel;
    protected $supplierModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->pembelianModel = new PembelianModel();
        $this->riwayatPenjualanModel = new RiwayatPenjualanModel();
        $this->detailPenjualanModel = new DetailPenjualanModel();
        $this->pembelianDetailModel = new PembelianDetailModel();
        $this->barangLogModel = new BarangLogModel();
        $this->branchModel = new BranchModel();
        $this->supplierModel = new SupplierModel();
    }

    public function index($branchId = null)
    {
        if (!hasPermission('view_dashboard_inventarisasi')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $user = session('user');
        $userRole = $user['role'] ?? '';

        // For admin/owner, allow branch selection
        if (in_array($userRole, ['admin', 'owner'])) {
            $selectedBranchId = $branchId ?? $this->request->getGet('branch_id') ?? session('branch_filter');

            if (!$selectedBranchId) {
                return redirect()->to('/inventarisasi/pilih-cabang');
            }

            $allowedBranches = $this->branchModel->findAll();
        } else {
            // For regular users, use their assigned branch
            $selectedBranchId = $user['branch_id'] ?? null;

            if (!$selectedBranchId) {
                return redirect()->to('/error/no-branch');
            }

            $allowedBranches = [$this->branchModel->find($selectedBranchId)];
        }

        // Verify branch exists
        $currentBranch = $this->branchModel->find($selectedBranchId);
        if (!$currentBranch) {
            return redirect()->to('/inventarisasi/pilih-cabang')->with('error', 'Cabang tidak ditemukan');
        }

        // Store current branch in session for AJAX calls
        session()->set('current_branch_id', $selectedBranchId);

        $data = [
            'branch_id' => $selectedBranchId,
            'branches' => $allowedBranches,
            'current_branch' => $currentBranch,
            'user_role' => $userRole,
            'summary' => $this->getSummaryData($selectedBranchId),
            'chart_data' => $this->getChartData($selectedBranchId),
            'recent_activities' => $this->getRecentActivities($selectedBranchId),
            'low_stock_items' => $this->getLowStockItems($selectedBranchId),
            'top_products' => $this->getTopProducts($selectedBranchId),
            'comparison_data' => $this->getComparisonData($selectedBranchId),
            'alerts' => $this->getAlertsData($selectedBranchId)
        ];

        return view('inventarisasi/dashboard', $data);
    }


    private function getSummaryData($branchId)
    {
        // Debug: Log current date and branch info
        log_message('debug', "getSummaryData called for branch_id: $branchId, current date: " . date('Y-m-d'));

        // Total Barang
        $totalBarang = $this->barangModel
            ->where('branch_id', $branchId)
            ->where('hidden', 0)
            ->countAllResults();

        // Total Stok
        $totalStok = $this->barangModel
            ->selectSum('stok')
            ->where('branch_id', $branchId)
            ->where('hidden', 0)
            ->get()
            ->getRowArray()['stok'] ?? 0;

        // Nilai Inventori - Total value based on purchase price and selling price for items with stock > 0
        $inventoryValues = $this->barangModel
            ->select('SUM(stok * harga_beli) as total_nilai_beli, SUM(stok * harga_jual) as total_nilai_jual')
            ->where('branch_id', $branchId)
            ->where('stok >', 0)
            ->where('hidden', 0)
            ->get()
            ->getRowArray();

        $nilaiInventoriBeli = $inventoryValues['total_nilai_beli'] ?? 0;
        $nilaiInventoriJual = $inventoryValues['total_nilai_jual'] ?? 0;

        // Total Pembelian Bulan Ini (count all, not just verified)
        $firstDay = date('Y-m-01');
        $lastDay = date('Y-m-t');

        $totalPembelianBulan = $this->pembelianModel
            ->selectSum('total')
            ->where('branch_id', $branchId)
            ->where('tanggal >=', $firstDay)
            ->where('tanggal <=', $lastDay)
            ->get()
            ->getRowArray()['total'] ?? 0;

        // Total Penjualan Bulan Ini (hanya yang sudah diverifikasi)
        $firstDay = date('Y-m-01');
        $lastDay = date('Y-m-t');

        $totalPenjualanBulan = $this->riwayatPenjualanModel
            ->selectSum('total')
            ->where('branch_id', $branchId)
            ->where('verifikasi', 1)
            ->where('tanggal >=', $firstDay)
            ->where('tanggal <=', $lastDay)
            ->get()
            ->getRowArray()['total'] ?? 0;

        // Barang dengan Stok Rendah (< 10)
        $barangStokRendah = $this->barangModel
            ->where('branch_id', $branchId)
            ->where('stok <', 10)
            ->where('hidden', 0)
            ->countAllResults();

        // Pembelian Pending
        $pembelianPending = $this->pembelianModel
            ->where('branch_id', $branchId)
            ->where('status_verifikasi', 'pending')
            ->countAllResults();

        // Penjualan Pending
        $penjualanPending = $this->riwayatPenjualanModel
            ->where('branch_id', $branchId)
            ->where('verifikasi', 'pending')
            ->countAllResults();

        return [
            'total_barang' => $totalBarang,
            'total_stok' => $totalStok,
            'nilai_inventori_beli' => $nilaiInventoriBeli,
            'nilai_inventori_jual' => $nilaiInventoriJual,
            'nilai_inventori' => $nilaiInventoriJual, // Keep for backward compatibility
            'pembelian_bulan_ini' => $totalPembelianBulan,
            'penjualan_bulan_ini' => $totalPenjualanBulan,
            'barang_stok_rendah' => $barangStokRendah,
            'pembelian_pending' => $pembelianPending,
            'penjualan_pending' => $penjualanPending
        ];
    }

    private function getChartData($branchId)
    {
        // Data penjualan & pembelian berdasarkan periode
        $period = isset($period) ? (int)$period : 7;
        if (!isset($period) || $period < 1) $period = 7;
        $penjualan = [];
        $pembelian = [];
        for ($i = $period - 1; $i >= 0; $i--) {
            $tanggal = date('Y-m-d', strtotime("-$i days"));
            $totalPenjualan = $this->riwayatPenjualanModel
                ->selectSum('total')
                ->where('branch_id', $branchId)
                ->where('verifikasi', 1)
                ->where('DATE(tanggal)', $tanggal)
                ->get()
                ->getRowArray()['total'] ?? 0;
            $penjualan[] = [
                'tanggal' => date('d/m', strtotime($tanggal)),
                'total' => (float)$totalPenjualan
            ];

            $totalPembelian = $this->pembelianModel
                ->selectSum('total')
                ->where('branch_id', $branchId)
                ->where('DATE(tanggal)', $tanggal)
                ->get()
                ->getRowArray()['total'] ?? 0;
            $pembelian[] = [
                'tanggal' => date('d/m', strtotime($tanggal)),
                'total' => (float)$totalPembelian
            ];
        }

        // Data stok per multi kategori
        $barangList = $this->barangModel
            ->where('branch_id', $branchId)
            ->where('hidden', 0)
            ->findAll();

        $kategoriStok = [];
        foreach ($barangList as $barang) {
            $kategoriArr = $this->barangModel->getKategori($barang['id']);
            foreach ($kategoriArr as $kat) {
                $namaKat = $kat['nama'] ?? 'Lainnya';
                if (!isset($kategoriStok[$namaKat])) {
                    $kategoriStok[$namaKat] = 0;
                }
                $kategoriStok[$namaKat] += (float)$barang['stok'];
            }
        }
        $stokPerKategori = [];
        foreach ($kategoriStok as $namaKat => $totalStok) {
            $stokPerKategori[] = [
                'kategori' => $namaKat,
                'total_stok' => $totalStok
            ];
        }
        usort($stokPerKategori, function($a, $b) { return $b['total_stok'] <=> $a['total_stok']; });
        $stokPerKategori = array_slice($stokPerKategori, 0, 10);

        return [
            'penjualan' => $penjualan,
            'pembelian' => $pembelian,
            'stok_per_kategori' => $stokPerKategori
        ];
    }

    private function getRecentActivities($branchId, $limit = 10)
    {
        // Aktivitas log barang terbaru
        $activities = $this->barangLogModel
            ->select('barang_log.*, barang.nama as nama_barang, users.username')
            ->join('barang', 'barang.id = barang_log.barang_id', 'left')
            ->join('users', 'users.id = barang_log.user_id', 'left')
            ->where('barang.branch_id', $branchId)
            ->orderBy('barang_log.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        return $activities;
    }

    private function getLowStockItems($branchId, $limit = 10)
    {
        return $this->barangModel
            ->withRelations()
            ->where('barang.branch_id', $branchId)
            ->where('barang.stok <', 10)
            ->where('barang.hidden', 0)
            ->orderBy('barang.stok', 'ASC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    private function getTopProducts($branchId, $limit = 10)
    {
        // Produk terlaris berdasarkan quantity terjual bulan ini
        $firstDay = date('Y-m-01');
        $lastDay = date('Y-m-t');
        return $this->detailPenjualanModel
            ->select('detail_penjualan.nama_barang, SUM(detail_penjualan.qty) as total_terjual, SUM(detail_penjualan.subtotal) as total_revenue')
            ->join('riwayat_penjualan', 'riwayat_penjualan.id = detail_penjualan.riwayat_id', 'left')
            ->where('detail_penjualan.branch_id', $branchId)
            ->where('riwayat_penjualan.tanggal >=', $firstDay)
            ->where('riwayat_penjualan.tanggal <=', $lastDay)
            ->groupBy('detail_penjualan.nama_barang')
            ->orderBy('total_terjual', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    private function getComparisonData($branchId)
    {
        // Data bulan lalu
        $lastMonthFirstDay = date('Y-m-01', strtotime('-1 month'));
        $lastMonthLastDay = date('Y-m-t', strtotime('-1 month'));

        $lastMonth = [
            'penjualan' => $this->riwayatPenjualanModel
                ->selectSum('total')
                ->where('branch_id', $branchId)
                ->where('tanggal >=', $lastMonthFirstDay)
                ->where('tanggal <=', $lastMonthLastDay)
                ->get()
                ->getRowArray()['total'] ?? 0,

            'pembelian' => $this->pembelianModel
                ->selectSum('total')
                ->where('branch_id', $branchId)
                ->where('tanggal >=', $lastMonthFirstDay)
                ->where('tanggal <=', $lastMonthLastDay)
                ->get()
                ->getRowArray()['total'] ?? 0
        ];

        return $lastMonth;
    }

    public function ajaxSummary()
    {
        $user = session('user');
        $userRole = $user['role'] ?? '';

        if (in_array($userRole, ['admin', 'owner'])) {
            $branchId = $this->request->getPost('branch_id') ?? $this->request->getGet('branch_id') ?? session('current_branch_id') ?? session('branch_filter');
        } else {
            $branchId = $user['branch_id'] ?? null;
        }

        if (!$branchId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Branch tidak ditemukan'
            ]);
        }

        $summary = $this->getSummaryData($branchId);

        return $this->response->setJSON([
            'success' => true,
            'data' => $summary
        ]);
    }

    public function ajaxChartData()
    {
        $user = session('user');
        $userRole = $user['role'] ?? '';

        if (in_array($userRole, ['admin', 'owner'])) {
            $branchId = $this->request->getPost('branch_id') ?? $this->request->getGet('branch_id') ?? session('current_branch_id') ?? session('branch_filter');
        } else {
            $branchId = $user['branch_id'] ?? null;
        }

        if (!$branchId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Branch tidak ditemukan'
            ]);
        }

        $period = $this->request->getPost('period') ?? $this->request->getGet('period') ?? 7;
        $chartData = $this->getChartData($branchId, $period);

        return $this->response->setJSON([
            'success' => true,
            'data' => $chartData
        ]);
    }

    public function realtimeData()
    {
        $user = session('user');
        $userRole = $user['role'] ?? '';

        if (in_array($userRole, ['admin', 'owner'])) {
            $branchId = $this->request->getPost('branch_id') ?? session('current_branch_id') ?? session('branch_filter');
        } else {
            $branchId = $user['branch_id'] ?? null;
        }

        if (!$branchId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Branch tidak ditemukan'
            ]);
        }

        $data = [
            'summary' => $this->getSummaryData($branchId),
            'recent_activities' => $this->getRecentActivities($branchId, 5),
            'timestamp' => date('Y-m-d H:i:s')
        ];

        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }

    public function getAlerts()
    {
        $user = session('user');
        $userRole = $user['role'] ?? '';

        if (in_array($userRole, ['admin', 'owner'])) {
            $branchId = $this->request->getPost('branch_id') ?? session('current_branch_id') ?? session('branch_filter');
        } else {
            $branchId = $user['branch_id'] ?? null;
        }

        if (!$branchId) {
            return $this->response->setJSON(['alerts' => []]);
        }

        $alerts = $this->getAlertsData($branchId);

        return $this->response->setJSON(['alerts' => $alerts]);
    }

    private function getAlertsData($branchId)
    {
        $alerts = [];

        // Check low stock
        $lowStockCount = $this->barangModel
            ->where('branch_id', $branchId)
            ->where('stok <', 5)
            ->where('hidden', 0)
            ->countAllResults();

        if ($lowStockCount > 0) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'Stok Kritis',
                'message' => "{$lowStockCount} barang memiliki stok di bawah 5 unit",
                'action_url' => base_url('inventarisasi/barang?filter=low_stock'),
                'action_text' => 'Lihat Detail'
            ];
        }

        // Check pending purchases
        $pendingPurchases = $this->pembelianModel
            ->where('branch_id', $branchId)
            ->where('status_verifikasi', 'pending')
            ->countAllResults();

        if ($pendingPurchases > 0) {
            $alerts[] = [
                'type' => 'info',
                'title' => 'Pembelian Pending',
                'message' => "{$pendingPurchases} pembelian menunggu verifikasi",
                'action_url' => base_url('inventarisasi/pembelian?status=pending'),
                'action_text' => 'Verifikasi'
            ];
        }

        // Check pending sales
        $pendingSales = $this->riwayatPenjualanModel
            ->where('branch_id', $branchId)
            ->where('verifikasi', 'pending')
            ->countAllResults();

        if ($pendingSales > 0) {
            $alerts[] = [
                'type' => 'info',
                'title' => 'Penjualan Pending',
                'message' => "{$pendingSales} penjualan menunggu verifikasi",
                'action_url' => base_url('inventarisasi/penjualan?status=pending'),
                'action_text' => 'Verifikasi'
            ];
        }

        return $alerts;
    }

    // Export methods (simplified for now)
    public function export($format = 'pdf')
    {
        $branchId = $this->request->getGet('branch_id') ?? session()->get('current_branch_id') ?? 1;
        
        if (!$this->checkBranchAccess($branchId)) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }
        
        // For now, just return a simple response
        return redirect()->back()->with('success', 'Export ' . strtoupper($format) . ' akan segera tersedia');
    }
}