<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\BarangLogModel;
use App\Models\BranchModel;
use App\Models\StokOpnameModel;
use App\Models\StokOpnameDetailModel;
use App\Models\StokOpnameUserInputModel;
use App\Models\StokOpnameTempScanModel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class StokOpnameController extends BaseController
{
    protected $stokOpnameModel;
    protected $stokOpnameDetailModel;
    protected $stokOpnameUserInputModel;
    protected $stokOpnameTempScanModel;
    protected $barangModel;
    protected $barangLogModel;
    protected $branchModel;

    public function __construct()
    {
        $this->stokOpnameModel = new StokOpnameModel();
        $this->stokOpnameDetailModel = new StokOpnameDetailModel();
        $this->stokOpnameUserInputModel = new StokOpnameUserInputModel();
        $this->stokOpnameTempScanModel = new StokOpnameTempScanModel();
        $this->barangModel = new BarangModel();
        $this->barangLogModel = new BarangLogModel();
        $this->branchModel = new BranchModel();
    }

    public function index()
    {
        if (!hasPermission('view_stok_opname')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $branchId = session()->get('branch_id');
        $status = $this->request->getGet('status');
        $userRole = session()->get('user')['role'] ?? 'user';

        // Get opname list
        $query = $this->stokOpnameModel->withBranch();

        if ($branchId) {
            $query->where('stok_opname.branch_id', $branchId);
        }

        if ($status) {
            $query->where('stok_opname.status', $status);
        }

        $opname = $query->orderBy('stok_opname.created_at', 'DESC')->findAll();

        // Get summary data for each opname
        $summaryData = [];
        foreach ($opname as $item) {
            $summaryData[$item['id']] = $this->stokOpnameDetailModel->getSummary($item['id']);
        }

        $data = [
            'title' => 'Stok Opname',
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => '/'],
                ['title' => 'Inventarisasi', 'url' => '/inventarisasi'],
                ['title' => 'Stok Opname', 'url' => '']
            ],
            'opname' => $opname,
            'summary_data' => $summaryData,
            'filters' => ['status' => $status],
            'user_role' => $userRole
        ];

        return view('inventarisasi/stok_opname/index', $data);
    }

    public function create()
    {
        if (!hasPermission('create_stok_opname')) {
            return redirect()->to('/inventarisasi/stok-opname')->with('error', 'Anda tidak memiliki akses untuk membuat stok opname.');
        }

        $branchId = session()->get('branch_id');

        $branches = $this->branchModel->findAll();

        $data = [
            'title' => 'Buat Stok Opname Baru',
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => '/'],
                ['title' => 'Stok Opname', 'url' => '/inventarisasi/stok-opname'],
                ['title' => 'Buat Baru', 'url' => '']
            ],
            'branches' => $branches,
            'current_branch_id' => $branchId
        ];

        return view('inventarisasi/stok_opname/create', $data);
    }

    public function store()
    {
        if (!hasPermission('create_stok_opname')) {
            return redirect()->to('/inventarisasi/stok-opname')->with('error', 'Anda tidak memiliki akses untuk membuat stok opname.');
        }

        $rules = [
            'nama_opname' => 'required|min_length[3]',
            'tanggal' => 'required|valid_date',
            'branch_id' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return redirect()->back()->withInput()->with('error', 'Sesi login tidak valid');
        }

        $data = [
            'nama_opname' => $this->request->getPost('nama_opname'),
            'tanggal' => $this->request->getPost('tanggal'),
            'branch_id' => $this->request->getPost('branch_id'),
            'status' => 'draft',
            'created_by' => $userId,
            'notes' => $this->request->getPost('notes')
        ];

        $opnameId = $this->stokOpnameModel->insert($data);

        if ($opnameId) {
            return redirect()->to('/inventarisasi/stok-opname/manage/' . $opnameId)->with('success', 'Stok opname berhasil dibuat');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat stok opname');
        }
    }

    public function manage($opnameId)
    {
        $opname = $this->stokOpnameModel->withBranch()->find($opnameId);

        if (!$opname) {
            return redirect()->to('/inventarisasi/stok-opname')->with('error', 'Stok opname tidak ditemukan');
        }

        // Check if user has access to this branch
        $userBranchId = session()->get('branch_id');
        if ($userBranchId && $opname['branch_id'] != $userBranchId) {
            return redirect()->to('/inventarisasi/stok-opname')->with('error', 'Anda tidak memiliki akses ke stok opname ini');
        }

        // Get user inputs if status is collecting
        $userInputs = [];
        if ($opname['status'] === 'collecting') {
            $userInputs = $this->stokOpnameUserInputModel->getUserInputs($opnameId);
        }

        // Get details if status is approved
        $details = [];
        if ($opname['status'] === 'approved') {
            $details = $this->stokOpnameDetailModel->getDetailsWithBarang($opnameId);
        }

        // Get participating users
        $participatingUsers = $this->stokOpnameUserInputModel->getParticipatingUsers($opnameId);

        // Calculate total system stock from all items in the branch (not just pending inputs)
        $totalSystemStock = 0;
        $branchBarang = $this->barangModel
            ->where('branch_id', $opname['branch_id'])
            ->where('hidden', 0)
            ->findAll();
        $totalSystemStock = array_sum(array_column($branchBarang, 'stok'));

        $data = [
            'title' => 'Kelola Stok Opname: ' . $opname['nama_opname'],
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => '/'],
                ['title' => 'Stok Opname', 'url' => '/inventarisasi/stok-opname'],
                ['title' => 'Kelola', 'url' => '']
            ],
            'opname' => $opname,
            'user_inputs' => $userInputs,
            'details' => $details,
            'participating_users' => $participatingUsers,
            'total_system_stock' => $totalSystemStock
        ];

        return view('inventarisasi/stok_opname/manage', $data);
    }

    public function startCollecting($opnameId)
    {
        $opname = $this->stokOpnameModel->find($opnameId);

        if (!$opname) {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak ditemukan']);
        }

        if ($opname['status'] !== 'draft') {
            return $this->response->setJSON(['success' => false, 'message' => 'Status opname tidak valid']);
        }

        $this->stokOpnameModel->update($opnameId, ['status' => 'collecting']);

        return $this->response->setJSON(['success' => true, 'message' => 'Pengumpulan data stok opname dimulai']);
    }

    public function inputForm($opnameId)
    {
        // Increase memory limit and execution time for better performance
        ini_set('memory_limit', '2048M');
        ini_set('max_execution_time', '300');
        
        $opname = $this->stokOpnameModel->withBranch()->find($opnameId);

        if (!$opname || $opname['status'] !== 'collecting') {
            return redirect()->to('/inventarisasi/stok-opname')->with('error', 'Stok opname tidak valid');
        }

        // Get ALL barang in this branch for comprehensive stock opname
        $barang = $this->barangModel->withRelations()
                    ->where('barang.branch_id', $opname['branch_id'])
                    ->where('barang.hidden', 0)
                    ->orderBy('barang.nama', 'ASC')
                    ->findAll();

        // Get user's existing inputs
        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return redirect()->to('/inventarisasi/stok-opname')->with('error', 'Sesi login tidak valid');
        }

        $existingInputs = $this->stokOpnameUserInputModel->where('stok_opname_id', $opnameId)
                                                        ->where('user_id', $userId)
                                                        ->findAll();

        $inputsMap = [];
        foreach ($existingInputs as $input) {
            $inputsMap[$input['barang_id']] = $input;
        }

        $data = [
            'title' => 'Input Stok Fisik: ' . $opname['nama_opname'],
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => '/'],
                ['title' => 'Stok Opname', 'url' => '/inventarisasi/stok-opname'],
                ['title' => 'Input Stok', 'url' => '']
            ],
            'opname' => $opname,
            'barang' => $barang,
            'existing_inputs' => $inputsMap
        ];

        return view('inventarisasi/stok_opname/input_form', $data);
    }

    public function submitInput($opnameId)
    {
        $opname = $this->stokOpnameModel->find($opnameId);

        if (!$opname || $opname['status'] !== 'collecting') {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak valid']);
        }

        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sesi login tidak valid']);
        }

        // Get ALL barang in this branch (not just those with stock > 0)
        // This ensures all items from the master data are included for review
        $allBarangInBranch = $this->barangModel
            ->where('branch_id', $opname['branch_id'])
            ->where('hidden', 0)
            ->findAll();

        // Get all individual scans for this user to consolidate properly
        $allScans = $this->stokOpnameTempScanModel->getScans($opnameId, $userId);

        if (empty($allScans) && empty($allBarangInBranch)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tidak ada data input']);
        }

        // Create a map of all items that should be submitted
        $allItems = [];

        // First, add ALL barang in this branch with 0 physical stock (default)
        foreach ($allBarangInBranch as $barang) {
            $allItems[$barang['id']] = [
                'barang_id' => $barang['id'],
                'total_qty' => 0, // Start with 0 physical stock - only scanned items get quantities
                'nama' => $barang['nama'],
                'sku' => $barang['sku'],
                'has_system_stock' => $barang['stok'] > 0
            ];
        }

        // Then, add/update with scanned items (including those not in system stock)
        // Consolidate multiple scans of same item
        foreach ($allScans as $scan) {
            $barangId = $scan['barang_id'];
            if (!isset($allItems[$barangId])) {
                // This is a newly scanned item not in master data
                $allItems[$barangId] = [
                    'barang_id' => $barangId,
                    'total_qty' => 0,
                    'nama' => $scan['nama'],
                    'sku' => $scan['sku'],
                    'has_system_stock' => false
                ];
            }
            $allItems[$barangId]['total_qty'] += $scan['stok_fisik']; // Add up all scans for same item
        }

        $successCount = 0;
        foreach ($allItems as $input) {
            // Submit ALL items from master data (both scanned and unscanned)
            // This ensures complete visibility in review
            if ($this->stokOpnameUserInputModel->submitInput(
                $opnameId,
                $userId,
                $input['barang_id'],
                $input['total_qty'],
                '' // No keterangan for consolidated data
            )) {
                $successCount++;
            }
        }

        // Clear temp scans after successful submission (only for this user)
        if ($successCount > 0) {
            $this->stokOpnameTempScanModel->clearScans($opnameId, $userId);

            // Reset auto increment for temp scans table to start from 1 again
            \Config\Database::connect()->query("ALTER TABLE stok_opname_temp_scans AUTO_INCREMENT = 1");

            return $this->response->setJSON([
                'success' => true,
                'message' => "Berhasil menyimpan {$successCount} input stok fisik"
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menyimpan input stok fisik'
            ]);
        }
    }

    public function reviewInputs($opnameId)
    {
        $opname = $this->stokOpnameModel->withBranch()->find($opnameId);

        if (!$opname || $opname['status'] !== 'collecting') {
            return redirect()->to('/inventarisasi/stok-opname')->with('error', 'Stok opname tidak valid');
        }

        $pendingInputs = $this->stokOpnameUserInputModel->getPendingInputs($opnameId);

        $data = [
            'title' => 'Review Input Stok: ' . $opname['nama_opname'],
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => '/'],
                ['title' => 'Stok Opname', 'url' => '/inventarisasi/stok-opname'],
                ['title' => 'Review Input', 'url' => '']
            ],
            'opname' => $opname,
            'pending_inputs' => $pendingInputs
        ];

        return view('inventarisasi/stok_opname/review_inputs', $data);
    }

    public function approveInput($inputId)
    {
        $input = $this->stokOpnameUserInputModel->find($inputId);

        if (!$input) {
            return $this->response->setJSON(['success' => false, 'message' => 'Input tidak ditemukan']);
        }

        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sesi login tidak valid']);
        }

        $this->stokOpnameUserInputModel->approveInput($inputId, $userId);

        return $this->response->setJSON(['success' => true, 'message' => 'Input berhasil disetujui']);
    }

    public function approveScannedOnly($opnameId)
    {
        $opname = $this->stokOpnameModel->find($opnameId);

        if (!$opname || $opname['status'] !== 'collecting') {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak valid']);
        }

        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sesi login tidak valid']);
        }

        // Get all pending inputs
        $pendingInputs = $this->stokOpnameUserInputModel->getPendingInputs($opnameId);

        $approvedCount = 0;
        foreach ($pendingInputs as $input) {
            // Only approve inputs that have physical stock > 0 (scanned items)
            if ($input['stok_fisik'] > 0) {
                $this->stokOpnameUserInputModel->approveInput($input['id'], $userId);
                $approvedCount++;
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => "Berhasil menyetujui {$approvedCount} input yang sudah di-scan",
            'approved_count' => $approvedCount
        ]);
    }

    public function rejectInput($inputId)
    {
        $reason = $this->request->getPost('reason');

        $input = $this->stokOpnameUserInputModel->find($inputId);

        if (!$input) {
            return $this->response->setJSON(['success' => false, 'message' => 'Input tidak ditemukan']);
        }

        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sesi login tidak valid']);
        }

        $this->stokOpnameUserInputModel->rejectInput($inputId, $userId, $reason);

        return $this->response->setJSON(['success' => true, 'message' => 'Input berhasil ditolak']);
    }

    public function finalizeOpname($opnameId)
    {
        $opname = $this->stokOpnameModel->find($opnameId);

        if (!$opname || $opname['status'] !== 'collecting') {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak valid']);
        }

        // Consolidate approved inputs into final details
        $this->stokOpnameUserInputModel->consolidateToDetails($opnameId);

        // Update status to pending approval
        $this->stokOpnameModel->update($opnameId, ['status' => 'pending_approval']);

        return $this->response->setJSON(['success' => true, 'message' => 'Stok opname berhasil difinalisasi']);
    }

    public function approve($opnameId)
    {
        if (!hasPermission('approve_stok_opname')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Anda tidak memiliki akses untuk approve stok opname']);
        }

        // Check admin role
        if (!in_array(session()->get('user')['role'], ['admin', 'owner'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $opname = $this->stokOpnameModel->find($opnameId);

        if (!$opname || $opname['status'] !== 'pending_approval') {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak valid']);
        }

        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sesi login tidak valid']);
        }

        $this->stokOpnameModel->approve($opnameId, $userId);

        return $this->response->setJSON(['success' => true, 'message' => 'Stok opname berhasil disetujui']);
    }

    public function reject($opnameId)
    {
        // Check admin role
        if (!in_array(session()->get('user')['role'], ['admin', 'owner'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $notes = $this->request->getPost('notes');

        $opname = $this->stokOpnameModel->find($opnameId);

        if (!$opname || $opname['status'] !== 'pending_approval') {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak valid']);
        }

        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sesi login tidak valid']);
        }

        $this->stokOpnameModel->reject($opnameId, $userId, $notes);

        return $this->response->setJSON(['success' => true, 'message' => 'Stok opname berhasil ditolak']);
    }

    public function show($opnameId)
    {
        $opname = $this->stokOpnameModel->withBranch()->find($opnameId);

        if (!$opname) {
            return redirect()->to('/inventarisasi/stok-opname')->with('error', 'Stok opname tidak ditemukan');
        }

        $summary = $this->stokOpnameDetailModel->getSummary($opnameId);
        $details = $this->stokOpnameDetailModel->getDetailsWithBarang($opnameId);
        $differencesOnly = $this->stokOpnameDetailModel->getItemsWithDifferences($opnameId);

        $data = [
            'title' => 'Detail Stok Opname: ' . $opname['nama_opname'],
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => '/'],
                ['title' => 'Stok Opname', 'url' => '/inventarisasi/stok-opname'],
                ['title' => 'Detail', 'url' => '']
            ],
            'opname' => $opname,
            'summary' => $summary,
            'details' => $details,
            'differences_only' => $differencesOnly
        ];

        return view('inventarisasi/stok_opname/show', $data);
    }

    public function searchBarang($opnameId)
    {
        // Optimize for faster search
        ini_set('memory_limit', '1024M');
        
        $opname = $this->stokOpnameModel->find($opnameId);
        if (!$opname) {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak ditemukan']);
        }

        $search = $this->request->getGet('q');
        if (!$search) {
            return $this->response->setJSON(['success' => false, 'message' => 'Parameter pencarian diperlukan']);
        }

        // Search for ALL items in this branch (not just those with stock > 0)
        // Priority: exact match first, then starts with, then contains
        $barang = $this->barangModel->select('
                    barang.id,
                    barang.nama,
                    barang.sku,
                    barang.harga_beli,
                    barang.harga_jual,
                    CASE 
                        WHEN barang.sku = ' . $this->barangModel->db->escape($search) . ' THEN 1
                        WHEN barang.sku LIKE ' . $this->barangModel->db->escape($search . '%') . ' THEN 2
                        WHEN barang.msku = ' . $this->barangModel->db->escape($search) . ' THEN 3
                        WHEN barang.msku LIKE ' . $this->barangModel->db->escape($search . '%') . ' THEN 4
                        ELSE 5
                    END as match_priority
                ')
                ->where('barang.branch_id', $opname['branch_id'])
                ->where('barang.hidden', 0)
                ->groupStart()
                    ->where('barang.sku', $search)
                    ->orLike('barang.sku', $search)
                    ->orLike('barang.nama', $search)
                    ->orWhere('barang.msku', $search)
                    ->orLike('barang.msku', $search)
                ->groupEnd()
                ->orderBy('match_priority', 'ASC')
                ->orderBy('barang.nama', 'ASC')
                ->limit(10)
                ->findAll();

        $results = [];
        foreach ($barang as $item) {
            $results[] = [
                'id' => $item['id'],
                'nama' => $item['nama'],
                'sku' => $item['sku'],
                'harga_beli' => $item['harga_beli'],
                'harga_jual' => $item['harga_jual']
            ];
        }

        return $this->response->setJSON([
            'success' => true,
            'results' => $results
        ]);
    }

    public function addTempScan($opnameId)
    {
        $opname = $this->stokOpnameModel->find($opnameId);
        if (!$opname || $opname['status'] !== 'collecting') {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak valid']);
        }

        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sesi login tidak valid']);
        }

        $barangId = $this->request->getPost('barang_id');
        $stokFisik = $this->request->getPost('stok_fisik') ?? 1;

        if (!$barangId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Barang ID diperlukan']);
        }

        $scanId = $this->stokOpnameTempScanModel->addScan($opnameId, $userId, $barangId, $stokFisik);

        if ($scanId) {
            return $this->response->setJSON(['success' => true, 'scan_id' => $scanId]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal menambah scan']);
        }
    }

    public function getTempScans($opnameId)
    {
        $opname = $this->stokOpnameModel->find($opnameId);
        if (!$opname) {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak ditemukan']);
        }

        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sesi login tidak valid']);
        }

        $scans = $this->stokOpnameTempScanModel->getScans($opnameId, $userId);

        return $this->response->setJSON([
            'success' => true,
            'scans' => $scans
        ]);
    }

    public function updateTempScan($scanId)
    {
        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sesi login tidak valid']);
        }

        $stokFisik = $this->request->getPost('stok_fisik');
        if (!$stokFisik || $stokFisik < 1) {
            return $this->response->setJSON(['success' => false, 'message' => 'Quantity harus lebih dari 0']);
        }

        $result = $this->stokOpnameTempScanModel->updateScanQty($scanId, $userId, $stokFisik);

        if ($result) {
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal update scan']);
        }
    }

    public function deleteTempScan($scanId)
    {
        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sesi login tidak valid']);
        }

        $result = $this->stokOpnameTempScanModel->deleteScan($scanId, $userId);

        if ($result) {
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal hapus scan']);
        }
    }

    public function getExistingInputs($opnameId)
    {
        $opname = $this->stokOpnameModel->find($opnameId);
        if (!$opname) {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak ditemukan']);
        }

        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sesi login tidak valid']);
        }

        $inputs = $this->stokOpnameUserInputModel
                    ->select('
                        stok_opname_user_input.*,
                        barang.nama,
                        barang.sku,
                        barang.harga_beli,
                        barang.harga_jual
                    ')
                    ->join('barang', 'barang.id = stok_opname_user_input.barang_id')
                    ->where('stok_opname_user_input.stok_opname_id', $opnameId)
                    ->where('stok_opname_user_input.user_id', $userId)
                    ->findAll();

        return $this->response->setJSON([
            'success' => true,
            'inputs' => $inputs
        ]);
    }

    public function importTempScan($opnameId)
    {
        $opname = $this->stokOpnameModel->find($opnameId);
        if (!$opname || $opname['status'] !== 'collecting') {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak valid']);
        }

        $userId = session()->get('user')['id'] ?? null;
        if (!$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Sesi login tidak valid']);
        }

        $file = $this->request->getFile('excel_file');
        if (!$file || !$file->isValid()) {
            return $this->response->setJSON(['success' => false, 'message' => 'File tidak valid']);
        }

        // Check if PhpSpreadsheet is available
        $vendorPath = ROOTPATH . 'vendor/autoload.php';
        if (!file_exists($vendorPath)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Library PhpSpreadsheet tidak tersedia. Silakan install terlebih dahulu.'
            ]);
        }

        // Load PhpSpreadsheet
        require_once $vendorPath;

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getTempName());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            if (count($rows) < 2) {
                return $this->response->setJSON(['success' => false, 'message' => 'File Excel kosong atau tidak memiliki data']);
            }

            // Skip header row, process data rows
            $dataRows = array_slice($rows, 1);
            $importedCount = 0;
            $warnings = [];

            foreach ($dataRows as $rowIndex => $row) {
                $sku = trim($row[0] ?? '');
                $quantity = trim($row[1] ?? '');

                // Skip empty rows
                if (empty($sku) && empty($quantity)) {
                    continue;
                }

                // Validate SKU
                if (empty($sku)) {
                    $warnings[] = [
                        'sku' => 'Baris ' . ($rowIndex + 2),
                        'reason' => 'SKU kosong'
                    ];
                    continue;
                }

                // Validate quantity
                if (!is_numeric($quantity) || $quantity < 0) {
                    $warnings[] = [
                        'sku' => $sku,
                        'reason' => 'Quantity tidak valid'
                    ];
                    continue;
                }

                // Check if SKU exists in barang table
                $barang = $this->barangModel
                    ->where('sku', $sku)
                    ->where('branch_id', $opname['branch_id'])
                    ->where('hidden', 0)
                    ->first();

                if (!$barang) {
                    $warnings[] = [
                        'sku' => $sku,
                        'reason' => 'SKU tidak ditemukan dalam database'
                    ];
                    continue;
                }

                // Add scan to temp table
                $scanId = $this->stokOpnameTempScanModel->addScan($opnameId, $userId, $barang['id'], (int)$quantity);
                if ($scanId) {
                    $importedCount++;
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'imported_count' => $importedCount,
                'warnings' => $warnings,
                'message' => "Berhasil mengimport {$importedCount} item" . (count($warnings) > 0 ? " dengan " . count($warnings) . " peringatan" : "")
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error memproses file: ' . $e->getMessage()
            ]);
        }
    }

    public function downloadTemplate($opnameId)
    {
        $opname = $this->stokOpnameModel->find($opnameId);
        if (!$opname) {
            return redirect()->to('/inventarisasi/stok-opname')->with('error', 'Stok opname tidak ditemukan');
        }

        // Check if PhpSpreadsheet is available
        $vendorPath = ROOTPATH . 'vendor/autoload.php';
        if (!file_exists($vendorPath)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Library PhpSpreadsheet tidak tersedia. Silakan install terlebih dahulu.'
            ]);
        }

        // Load PhpSpreadsheet
        require_once $vendorPath;

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers
        $sheet->setCellValue('A1', 'SKU');
        $sheet->setCellValue('B1', 'Quantity');

        // Style headers
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E3F2FD']
            ]
        ];
        $sheet->getStyle('A1:B1')->applyFromArray($headerStyle);

        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(20);
        $sheet->getColumnDimension('B')->setWidth(15);

        // Add sample data
        $sheet->setCellValue('A2', '1010001122');
        $sheet->setCellValue('B2', '5');

        // Create writer and download
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'template_import_stok_opname_' . $opname['nama_opname'] . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function delete($opnameId)
    {
        if (!hasPermission('delete_stok_opname')) {
            return redirect()->to('/inventarisasi/stok-opname')->with('error', 'Anda tidak memiliki akses untuk menghapus stok opname');
        }

        // Check admin role
        if (!in_array(session()->get('user')['role'], ['admin', 'owner'])) {
            return redirect()->to('/inventarisasi/stok-opname')->with('error', 'Akses ditolak');
        }

        $opname = $this->stokOpnameModel->find($opnameId);

        if (!$opname) {
            return redirect()->to('/inventarisasi/stok-opname')->with('error', 'Stok opname tidak ditemukan');
        }

        // Delete related records
        $this->stokOpnameDetailModel->where('stok_opname_id', $opnameId)->delete();
        $this->stokOpnameUserInputModel->where('stok_opname_id', $opnameId)->delete();
        $this->stokOpnameTempScanModel->where('stok_opname_id', $opnameId)->delete();

        // Delete main record
        $this->stokOpnameModel->delete($opnameId);

        return redirect()->to('/inventarisasi/stok-opname')->with('success', 'Stok opname berhasil dihapus');
    }

    public function loadAdjustmentData($opnameId)
    {
        $opname = $this->stokOpnameModel->find($opnameId);

        if (!$opname) {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak ditemukan']);
        }

        // Allow loading for both pending_approval and approved status
        if (!in_array($opname['status'], ['pending_approval', 'approved'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak dalam status yang valid untuk adjustment']);
        }

        // Get details with differences
        $details = $this->stokOpnameDetailModel->getItemsWithDifferences($opnameId);

        if (empty($details)) {
            // If no differences data, try to get regular details
            $details = $this->stokOpnameDetailModel->getDetailsWithBarang($opnameId);
        }

        // Add adjusted status and latest stock value for each item
        $barangModel = $this->barangModel;
        foreach ($details as &$detail) {
            $barang = $barangModel->find($detail['barang_id']);
            $detail['latest_stok'] = $barang ? $barang['stok'] : null;
            // Mark as adjusted if stok_fisik in detail matches barang stok
            $detail['is_adjusted'] = ($barang && $detail['stok_fisik'] == $barang['stok']);
        }
        unset($detail);

        return $this->response->setJSON([
            'success' => true,
            'data' => $details,
            'opname_status' => $opname['status'],
            'count' => count($details)
        ]);
    }

    public function getItemDetail($detailId)
    {
        try {
            log_message('debug', 'getItemDetail called with detailId: ' . $detailId);

            $detail = $this->stokOpnameDetailModel->getDetailWithBarang($detailId);

            if (!$detail) {
                log_message('error', 'Detail not found for detailId: ' . $detailId);
                return $this->response->setJSON(['success' => false, 'message' => 'Detail item tidak ditemukan']);
            }

            log_message('debug', 'Detail found: ' . json_encode($detail));

            // Get barang log history for this item
            $barangLogs = $this->barangLogModel
                ->where('barang_id', $detail['barang_id'])
                ->orderBy('created_at', 'DESC')
                ->limit(10)
                ->findAll();

            // Get opname information
            $opname = $this->stokOpnameModel->withBranch()->find($detail['stok_opname_id']);

            if (!$opname) {
                log_message('error', 'Opname not found for opnameId: ' . $detail['stok_opname_id']);
                return $this->response->setJSON(['success' => false, 'message' => 'Informasi opname tidak ditemukan']);
            }

            // Calculate differences
            $selisih = $detail['stok_fisik'] - $detail['stok_sistem'];
            $nilaiSelisih = abs($selisih) * $detail['harga_jual'];

            // Get user inputs for this item during the opname (if available)
            $userInputs = $this->stokOpnameUserInputModel
                ->select('stok_opname_user_input.*, users.username')
                ->join('users', 'users.id = stok_opname_user_input.user_id')
                ->where('stok_opname_user_input.stok_opname_id', $detail['stok_opname_id'])
                ->where('stok_opname_user_input.barang_id', $detail['barang_id'])
                ->findAll();

            $data = [
                'success' => true,
                'item' => [
                    'nama' => $detail['barang_nama'],
                    'sku' => $detail['sku'],
                    'stok_sistem' => $detail['stok_sistem'],
                    'stok_fisik' => $detail['stok_fisik'],
                    'selisih' => $selisih,
                    'persentase_selisih' => $detail['stok_sistem'] > 0 ? abs($selisih) / $detail['stok_sistem'] * 100 : 0,
                    'harga_beli' => $detail['harga_beli'],
                    'harga_jual' => $detail['harga_jual'],
                    'nilai_selisih' => $nilaiSelisih,
                    'opname_info' => [
                        'nama' => $opname['nama_opname'],
                        'tanggal' => $opname['tanggal'],
                        'branch' => $opname['branch_name'],
                        'status' => $opname['status']
                    ]
                ],
                'barang_logs' => $barangLogs,
                'user_inputs' => $userInputs
            ];

            log_message('debug', 'getItemDetail response: ' . json_encode($data));

            return $this->response->setJSON($data);
        } catch (\Exception $e) {
            log_message('error', 'Error in getItemDetail: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memuat detail item: ' . $e->getMessage()
            ]);
        }
    }

    public function applyAdjustments($opnameId)
    {
        // Check admin role
        if (!in_array(session()->get('user')['role'], ['admin', 'owner'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $opname = $this->stokOpnameModel->find($opnameId);

        if (!$opname || $opname['status'] !== 'approved') {
            return $this->response->setJSON(['success' => false, 'message' => 'Stok opname tidak valid']);
        }

        $input = json_decode($this->request->getBody(), true);
        $adjustments = $input['adjustments'] ?? [];

        // Debug log the received data
        log_message('debug', 'Received adjustments data: ' . json_encode($adjustments));

        if (empty($adjustments)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tidak ada penyesuaian yang dipilih']);
        }

        try {
            $db = \Config\Database::connect();
            $db->transStart();

            $appliedCount = 0;
            $errors = [];

            foreach ($adjustments as $adjustment) {
                $detailId = $adjustment['id'] ?? null;
                $adjustQty = $adjustment['adjust_qty'] ?? null;

                if (!$detailId || $adjustQty === null) {
                    $errors[] = "Invalid adjustment data for detail ID: {$detailId}";
                    continue;
                }

                // Get the detail record by detail ID
                $detail = $this->stokOpnameDetailModel->find($detailId);

                if (!$detail) {
                    $errors[] = "Detail record not found for detail ID: {$detailId}";
                    continue;
                }

                // Update the stok_opname_detail record (always update to match the adjustment)
                $detailUpdate = $this->stokOpnameDetailModel
                    ->update($detail['id'], ['stok_fisik' => $adjustQty]);

                if ($detailUpdate === false) {
                    $errors[] = "Failed to update stok_opname_detail for barang_id: {$detail['barang_id']}";
                    continue;
                }

                // Always update the actual barang stock in inventory with adjustment
                $barang = $this->barangModel->find($detail['barang_id']);
                if (!$barang) {
                    $errors[] = "Barang record not found for barang_id: {$detail['barang_id']}";
                    continue;
                }

                $stokAwal = $barang['stok'];
                $stokBaru = $stokAwal + $adjustQty; // Add/subtract adjustment to current stock

                // Update using model approach (same as pembelian controller)
                try {
                    log_message('debug', "Updating barang ID {$detail['barang_id']} from stok {$stokAwal} with adjustment {$adjustQty} to final stok {$stokBaru}");

                    $this->barangModel->update($detail['barang_id'], [
                        'stok' => $stokBaru,
                    ]);

                    // Verify the update
                    $updatedBarang = $this->barangModel->find($detail['barang_id']);
                    $newStok = $updatedBarang ? $updatedBarang['stok'] : null;
                    log_message('debug', "Verified stok after update: {$newStok}");

                    $barangUpdate = true; // Always consider successful unless exception occurs

                } catch (\Exception $e) {
                    log_message('error', 'Exception during barang update: ' . $e->getMessage());
                    $barangUpdate = false;
                    $errors[] = "Exception updating barang stock for barang_id {$detail['barang_id']}: " . $e->getMessage();
                    continue;
                }

                if ($barangUpdate === false) {
                    $errors[] = "Failed to update barang stock for barang_id: {$detail['barang_id']}";
                    continue;
                }

                // Log the stock adjustment only if update was successful
                try {
                    $adjustmentText = ($adjustQty > 0 ? '+' : '') . $adjustQty;
                    $this->barangLogModel->insert([
                        'barang_id' => $detail['barang_id'],
                        'aksi' => 'adjustment',
                        'keterangan' => "Penyesuaian stok opname: {$opname['nama_opname']}\nNilai stok: {$adjustmentText}",
                        'stok_awal' => $stokAwal,
                        'stok_akhir' => $stokBaru,
                        'user_id' => session()->get('user')['id'],
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                } catch (\Exception $e) {
                    log_message('error', 'Failed to log stock adjustment for barang_id ' . $detail['barang_id'] . ': ' . $e->getMessage());
                    // Don't fail the transaction for logging errors
                }

                $appliedCount++;
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                $errorMsg = 'Transaction failed: ' . implode('; ', $errors);
                log_message('error', 'Adjustment transaction failed: ' . $errorMsg);
                return $this->response->setJSON(['success' => false, 'message' => 'Gagal menerapkan penyesuaian: ' . $errorMsg]);
            }

            // Return success even if there were some individual item errors (partial success)
            // The transaction succeeded, so some updates went through
            if (!empty($errors)) {
                log_message('warning', 'Partial adjustment success with errors: ' . implode('; ', $errors));
                return $this->response->setJSON([
                    'success' => true,
                    'message' => "Berhasil menyesuaikan {$appliedCount} item" . (!empty($errors) ? " (dengan beberapa kesalahan)" : ""),
                    'applied_count' => $appliedCount,
                    'errors' => $errors
                ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => "Berhasil menyesuaikan {$appliedCount} item",
                'applied_count' => $appliedCount
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error applying adjustments: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON(['success' => false, 'message' => 'Terjadi kesalahan saat menerapkan penyesuaian: ' . $e->getMessage()]);
        }
    }
}