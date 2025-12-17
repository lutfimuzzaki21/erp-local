<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\KeuanganModel;
use App\Models\BankModel;
use App\Models\PengeluaranJenisModel;
use App\Models\LaporanKeuanganModel;
use App\Models\RiwayatPenjualanModel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Keuangan extends BaseController
{
    private function currentBranchId(): ?int
    {
        return session('branch_filter') ?: (session('user.branch_id') ?? null);
    }

    private function canVerify(): bool
    {
        $role = session('role') ?: (session('user.role') ?? '');
        return in_array(strtolower((string)$role), ['owner','admin'], true);
    }

    public function index()
    {
        if (!hasPermission('view_keuangan')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $branchId = $this->currentBranchId();
        $tanggal = $this->request->getGet('tanggal') ?: date('Y-m-d');
        
        // Ambil data penjualan web
        $riwayatModel = new RiwayatPenjualanModel();
        $penjualanWeb = $riwayatModel
            ->select('SUM(total) as total')
            ->where('branch_id', $branchId)
            ->where('sumber', 'WooCommerce')
            ->where('verifikasi', 1)
            ->where('DATE(tanggal)', $tanggal)
            ->first();

        // Ambil data marketplace (selain WooCommerce)
        $marketplace = $riwayatModel
            ->select('SUM(total) as total')
            ->where('branch_id', $branchId)
            ->where('sumber !=', 'WooCommerce')
            ->where('sumber !=', 'Manual')
            ->where('verifikasi', 1)
            ->where('DATE(tanggal)', $tanggal)
            ->first();

        // Ambil data EDC dan Transfer
        $keuanganModel = new KeuanganModel();
        $edcTransfer = $keuanganModel
            ->select('SUM(subtotal) as total')
            ->where('branch_id', $branchId)
            ->whereIn('jenis', ['EDC', 'Transfer'])
            ->where('DATE(tanggal)', $tanggal)
            ->first();

        // Ambil data pengeluaran
        $pengeluaran = $keuanganModel
            ->select('SUM(subtotal) as total')
            ->where('branch_id', $branchId)
            ->where('jenis', 'Pengeluaran')
            ->where('DATE(tanggal)', $tanggal)
            ->first();

        // Hitung diskon dari detail penjualan
        $db = \Config\Database::connect();
        $diskonQuery = $db->query("
            SELECT SUM(dp.diskon) as total_diskon 
            FROM detail_penjualan dp 
            JOIN riwayat_penjualan rp ON dp.riwayat_id = rp.id 
            WHERE dp.branch_id = ? AND DATE(rp.tanggal) = ? AND rp.verifikasi = 1
        ", [$branchId, $tanggal]);
        $diskon = $diskonQuery->getRow();

        // Hitung total retur konsumen (yang sudah diverifikasi/disetujui)
        $returQuery = $db->query("
            SELECT SUM(rd.subtotal) as total_retur
            FROM return_details rd
            JOIN returns r ON rd.return_id = r.id
            WHERE r.branch_id = ? AND r.tanggal = ? AND r.status_verifikasi = 'disetujui'
        ", [$branchId, $tanggal]);
        $retur = $returQuery->getRow();

        $data = [
            'tanggal' => $tanggal,
            'penjualan_web' => $penjualanWeb['total'] ?? 0,
            'marketplace' => $marketplace['total'] ?? 0,
            'edc_transfer' => $edcTransfer['total'] ?? 0,
            'pengeluaran' => $pengeluaran['total'] ?? 0,
            'diskon' => $diskon->total_diskon ?? 0,
            'retur_konsumen' => $retur->total_retur ?? 0,
        ];

        // Hitung uang fisik dan setoran (diskon hanya ditampilkan, tidak mengurangi uang fisik)
        $data['uang_fisik'] = $data['penjualan_web'] + $data['marketplace'] - $data['marketplace'] - $data['edc_transfer'] - $data['retur_konsumen'];
        $data['setoran'] = $data['uang_fisik'] - $data['pengeluaran'];

        return view('inventarisasi/keuangan/index', $data);
    }

    public function manageBanks()
    {
        if (!hasPermission('manage_keuangan')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $bankModel = new BankModel();
        $banks = $bankModel->where('status', 1)->findAll();
        
        return view('inventarisasi/keuangan/manage_banks', ['banks' => $banks]);
    }

    public function storeBanks()
    {
        if (!hasPermission('manage_keuangan')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $data = $this->request->getPost();
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_bank' => 'required',
            'jenis' => 'required|in_list[EDC,Transfer]',
            'no_rekening' => 'required',
            'atas_nama' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $bankModel = new BankModel();
        $bankModel->insert([
            'nama_bank' => $data['nama_bank'],
            'jenis' => $data['jenis'],
            'no_rekening' => $data['no_rekening'],
            'atas_nama' => $data['atas_nama'],
            'status' => 1
        ]);

        return redirect()->to('/inventarisasi/keuangan/manage-banks')->with('success', 'Bank berhasil ditambahkan');
    }

    public function updateBanks()
    {
        $data = $this->request->getPost();
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'id' => 'required|integer',
            'nama_bank' => 'required',
            'jenis' => 'required|in_list[EDC,Transfer]',
            'no_rekening' => 'required',
            'atas_nama' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $bankModel = new BankModel();
        $bankModel->update($data['id'], [
            'nama_bank' => $data['nama_bank'],
            'jenis' => $data['jenis'],
            'no_rekening' => $data['no_rekening'],
            'atas_nama' => $data['atas_nama']
        ]);

        return redirect()->to('/inventarisasi/keuangan/manage-banks')->with('success', 'Bank berhasil diupdate');
    }

    public function deleteBank($id)
    {
        $bankModel = new BankModel();
        $bankModel->update($id, ['status' => 0]);
        
        return redirect()->to('/inventarisasi/keuangan/manage-banks')->with('success', 'Bank berhasil dihapus');
    }

    public function managePengeluaran()
    {
        $jenisModel = new PengeluaranJenisModel();
        $jenis = $jenisModel->where('status', 1)->findAll();
        
        return view('inventarisasi/keuangan/manage_pengeluaran', ['jenis' => $jenis]);
    }

    public function storePengeluaranJenis()
    {
        $data = $this->request->getPost();
        
        $jenisModel = new PengeluaranJenisModel();
        $jenisModel->insert([
            'nama_jenis' => $data['nama_jenis'],
            'deskripsi' => $data['deskripsi'] ?? '',
            'status' => 1
        ]);

        return redirect()->to('/inventarisasi/keuangan/manage-pengeluaran')->with('success', 'Jenis pengeluaran berhasil ditambahkan');
    }

    public function updatePengeluaranJenis()
    {
        $data = $this->request->getPost();
        
        $jenisModel = new PengeluaranJenisModel();
        $jenisModel->update($data['id'], [
            'nama_jenis' => $data['nama_jenis'],
            'deskripsi' => $data['deskripsi']
        ]);

        return redirect()->to('/inventarisasi/keuangan/manage-pengeluaran')->with('success', 'Jenis pengeluaran berhasil diupdate');
    }

    public function deletePengeluaranJenis($id)
    {
        $jenisModel = new PengeluaranJenisModel();
        $jenisModel->update($id, ['status' => 0]);
        
        return redirect()->to('/inventarisasi/keuangan/manage-pengeluaran')->with('success', 'Jenis pengeluaran berhasil dihapus');
    }

    public function inputEdcTransfer()
    {
        $branchId = $this->currentBranchId();
        $bankModel = new BankModel();
        $keuanganModel = new KeuanganModel();

        $banks = $bankModel->where('status', 1)->findAll();

        // Handle filters - default to current month
        $currentMonth = date('Y-m');
        $filters = [
            'tanggal_awal' => $this->request->getGet('tanggal_awal') ?: $currentMonth . '-01',
            'tanggal_akhir' => $this->request->getGet('tanggal_akhir') ?: date('Y-m-t'), // Last day of current month
            'jenis' => $this->request->getGet('jenis'),
            'q' => trim($this->request->getGet('q') ?? '')
        ];

        // Build query for EDC/Transfer data using the exact same pattern as pembelian controller
        $builder = $keuanganModel->where('branch_id', $branchId)
            ->whereIn('jenis', ['EDC', 'Transfer'])
            ->where('status', 'active');

        // Apply filters
        if (!empty($filters['tanggal_awal'])) {
            $builder->where('tanggal >=', $filters['tanggal_awal']);
        }
        if (!empty($filters['tanggal_akhir'])) {
            $builder->where('tanggal <=', $filters['tanggal_akhir']);
        }
        if (!empty($filters['jenis'])) {
            $builder->where('jenis', $filters['jenis']);
        }
        if (!empty($filters['q'])) {
            $builder->groupStart()
                ->like('sumber', $filters['q'])
                ->orLike('nama_pengirim', $filters['q'])
                ->orLike('keterangan', $filters['q'])
                ->groupEnd();
        }

        // Manual pagination to avoid pager issues
        $perPage = 10;
        $currentPage = (int) ($this->request->getGet('page_edc_transfer') ?? 1);
        $currentPage = max(1, $currentPage);

        // Get total count
        $totalQuery = clone $builder;
        $totalCount = $totalQuery->countAllResults();

        // Calculate offset
        $offset = ($currentPage - 1) * $perPage;

        // Get paginated data manually
        $edcTransferData = $builder->orderBy('tanggal', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->limit($perPage, $offset)
            ->findAll();

        // Create simple pagination manually to avoid pager issues
        $totalPages = ceil($totalCount / $perPage);

        // Build pagination data
        $pagination = [
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalCount' => $totalCount,
            'perPage' => $perPage,
            'hasPrevious' => $currentPage > 1,
            'hasNext' => $currentPage < $totalPages,
            'previousPage' => max(1, $currentPage - 1),
            'nextPage' => min($totalPages, $currentPage + 1),
            'firstPage' => 1,
            'lastPage' => $totalPages,
            'pages' => []
        ];

        // Generate page numbers (show max 5 pages around current)
        $startPage = max(1, $currentPage - 2);
        $endPage = min($totalPages, $currentPage + 2);

        for ($i = $startPage; $i <= $endPage; $i++) {
            $pagination['pages'][] = [
                'number' => $i,
                'url' => site_url('inventarisasi/keuangan/input-edc-transfer') . '?page_edc_transfer=' . $i . '&' . http_build_query(array_diff_key($this->request->getGet(), ['page_edc_transfer' => ''])),
                'isCurrent' => $i === $currentPage
            ];
        }

        $pager = (object) $pagination;

        return view('inventarisasi/keuangan/input_edc_transfer', [
            'banks' => $banks,
            'edcTransferData' => $edcTransferData,
            'pager' => $pager,
            'filters' => $filters
        ]);
    }

    public function storeEdcTransfer()
    {
        $data = $this->request->getPost();

        $validation = \Config\Services::validation();
        $validation->setRules([
            'tanggal' => 'required|valid_date',
            'sumber' => 'required',
            'subtotal' => 'required|decimal'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $keuanganModel = new KeuanganModel();
        $bankModel = new BankModel();

        $bank = $bankModel->find($data['sumber']);
        $jenis = $bank['jenis'] ?? 'EDC';

        $keuanganModel->insert([
            'branch_id' => $this->currentBranchId(),
            'tanggal' => $data['tanggal'],
            'jenis' => $jenis,
            'sumber' => $bank['jenis'] . ' ' . $bank['nama_bank'],
            'nama_pengirim' => $data['nama_pengirim'] ?? '',
            'subtotal' => $data['subtotal'],
            'keterangan' => $data['keterangan'] ?? '',
            'created_by' => session('user.id'),
            'status' => 'active'
        ]);

        return redirect()->to('/inventarisasi/keuangan')->with('success', 'Data EDC/Transfer berhasil ditambahkan');
    }

    public function storeWooCommerceOrder()
    {
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        $this->response->setHeader('Access-Control-Allow-Methods', 'POST, OPTIONS');
        $this->response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');

        if ($this->request->getMethod() === 'OPTIONS') {
            return $this->response->setStatusCode(200);
        }

        try {
            $data = $this->request->getPost();

            $validation = \Config\Services::validation();
            $validation->setRules([
                'sumber' => 'required',
                'woo_order_id' => 'required',
                'woo_total' => 'required|decimal'
            ]);

            if (!$validation->withRequest($this->request)->run()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak valid: ' . implode(', ', $validation->getErrors())
                ]);
            }

            $keuanganModel = new KeuanganModel();
            $bankModel = new BankModel();

            $bank = $bankModel->find($data['sumber']);
            if (!$bank) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Bank tidak ditemukan'
                ]);
            }

            $jenis = $bank['jenis'] ?? 'EDC';

            // Check if WooCommerce order already exists
            $existing = $keuanganModel->where('woo_order_id', $data['woo_order_id'])
                ->where('branch_id', $this->currentBranchId())
                ->first();

            if ($existing) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Order WooCommerce ini sudah ditambahkan sebelumnya'
                ]);
            }

            // Parse date from WooCommerce
            $tanggal = date('Y-m-d', strtotime($data['woo_date_created']));

            $keuanganModel->insert([
                'branch_id' => $this->currentBranchId(),
                'tanggal' => $tanggal,
                'jenis' => $jenis,
                'sumber' => $bank['jenis'] . ' ' . $bank['nama_bank'] . ' (WooCommerce)',
                'nama_pengirim' => $data['nama_pengirim'] ?? $data['woo_customer_name'],
                'subtotal' => $data['woo_total'],
                'keterangan' => 'WooCommerce Order #' . $data['woo_order_number'] . ' - ' . ($data['keterangan'] ?? ''),
                'woo_order_id' => $data['woo_order_id'],
                'created_by' => session('user.id'),
                'status' => 'active'
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Transaksi WooCommerce berhasil ditambahkan'
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function deleteEdcTransfer($id)
    {
        $keuanganModel = new KeuanganModel();
        $data = $keuanganModel->find($id);

        if (!$data) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        // Check if user has permission (same branch or admin/owner)
        if (!$this->canVerify() && $data['branch_id'] !== $this->currentBranchId()) {
            return redirect()->back()->with('error', 'Tidak memiliki akses');
        }

        $keuanganModel->delete($id);

        return redirect()->back()->with('success', 'Data EDC/Transfer berhasil dihapus');
    }

    private function getWooCommerceCredentials()
    {
        return [
            'consumer_key' => 'ck_9a8f2d9f3ca00b77aed966e3a6d84a7b68bb27fb',
            'consumer_secret' => 'cs_e5b6ec67b14c8c5016b74c9bccb6810662fa0d3a', // Credentials yang benar
            'base_url' => 'https://casandraonline.com/wp-json/wc/v3'
        ];
    }

    public function getWooCommerceOrders()
    {
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        $this->response->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
        $this->response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');

        if ($this->request->getMethod() === 'OPTIONS') {
            return $this->response->setStatusCode(200);
        }

        try {
            $credentials = $this->getWooCommerceCredentials();
            $client = \Config\Services::curlrequest();

            // Get date parameter (single date, default to today)
            $tanggal = $this->request->getGet('tanggal') ?: date('Y-m-d');

            $queryParams = [
                'consumer_key' => $credentials['consumer_key'],
                'consumer_secret' => $credentials['consumer_secret'],
                'status' => 'completed', // Only successful transactions
                'per_page' => 100, // Get orders for the selected date
                'orderby' => 'date',
                'order' => 'desc',
                'after' => $tanggal . 'T00:00:00',
                'before' => $tanggal . 'T23:59:59'
            ];

            $response = $client->request('GET', $credentials['base_url'] . '/orders', [
                'query' => $queryParams,
                'headers' => [
                    'User-Agent' => 'CasandraApp/1.0'
                ],
                'timeout' => 15,
                'verify' => false
            ]);

            if ($response->getStatusCode() === 200) {
                $orders = json_decode($response->getBody(), true);

                // Format the orders data for display
                $formattedOrders = [];
                foreach ($orders as $order) {
                    $formattedOrders[] = [
                        'id' => $order['id'],
                        'order_number' => $order['number'] ?? $order['id'],
                        'date_created' => $order['date_created'],
                        'status' => $order['status'],
                        'total' => $order['total'],
                        'currency' => $order['currency'],
                        'customer_name' => $order['billing']['first_name'] . ' ' . $order['billing']['last_name'],
                        'customer_email' => $order['billing']['email'],
                        'payment_method' => $order['payment_method_title'],
                        'line_items_count' => count($order['line_items'])
                    ];
                }

                return $this->response->setJSON([
                    'success' => true,
                    'orders' => $formattedOrders,
                    'total_orders' => count($formattedOrders),
                    'tanggal' => $tanggal
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to fetch orders: HTTP ' . $response->getStatusCode()
                ]);
            }

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function inputPengeluaran()
    {
        $jenisModel = new PengeluaranJenisModel();
        $jenis = $jenisModel->where('status', 1)->findAll();
        
        return view('inventarisasi/keuangan/input_pengeluaran', ['jenis' => $jenis]);
    }

    public function storePengeluaran()
    {
        $data = $this->request->getPost();
        
        $validation = \Config\Services::validation();
        $validation->setRules([
            'tanggal' => 'required|valid_date',
            'jenis_pengeluaran' => 'required',
            'subtotal' => 'required|decimal'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $keuanganModel = new KeuanganModel();
        $jenisModel = new PengeluaranJenisModel();
        
        $jenisData = $jenisModel->find($data['jenis_pengeluaran']);

        $keuanganModel->insert([
            'branch_id' => $this->currentBranchId(),
            'tanggal' => $data['tanggal'],
            'jenis' => 'Pengeluaran',
            'sumber' => $jenisData['nama_jenis'] ?? '',
            'subtotal' => $data['subtotal'],
            'keterangan' => $data['keterangan'] ?? '',
            'created_by' => session('user.id'),
            'status' => 'active'
        ]);

        return redirect()->to('/inventarisasi/keuangan')->with('success', 'Data pengeluaran berhasil ditambahkan');
    }

    public function pengeluaranHariIni()
    {
        $branchId = $this->currentBranchId();
        $today = date('Y-m-d');
        
        $keuanganModel = new KeuanganModel();
        $pengeluaran = $keuanganModel
            ->where('branch_id', $branchId)
            ->where('jenis', 'Pengeluaran')
            ->where('DATE(tanggal)', $today)
            ->findAll();

        return $this->response->setJSON(['pengeluaran' => $pengeluaran]);
    }

    public function importExcel()
    {
        $file = $this->request->getFile('excel_file');
        $jenis = $this->request->getPost('jenis'); // EDC atau Transfer
        
        if (!$file->isValid() || $file->hasMoved()) {
            return redirect()->back()->with('error', 'File tidak valid');
        }

        try {
            $spreadsheet = IOFactory::load($file->getTempName());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();
            
            $keuanganModel = new KeuanganModel();
            $bankModel = new BankModel();
            
            // Skip header row
            array_shift($rows);
            
            foreach ($rows as $row) {
                if (empty($row[0]) || empty($row[1]) || empty($row[2])) continue;
                
                $bank = $bankModel->where('nama_bank', $row[1])->where('jenis', $jenis)->first();
                
                $keuanganModel->insert([
                    'branch_id' => $this->currentBranchId(),
                    'tanggal' => date('Y-m-d', strtotime($row[0])),
                    'jenis' => $jenis,
                    'sumber' => $jenis . ' ' . $row[1],
                    'nama_pengirim' => $row[3] ?? '',
                    'subtotal' => floatval($row[2]),
                    'keterangan' => 'Import Excel',
                    'created_by' => session('user.id'),
                    'status' => 'active'
                ]);
            }
            
            return redirect()->to('/inventarisasi/keuangan')->with('success', 'Data berhasil diimport');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function laporanSementara()
    {
        $branchId = $this->currentBranchId();
        $tanggal = $this->request->getGet('tanggal') ?: date('Y-m-d');
        
        // Cek apakah sudah ada laporan untuk tanggal ini
        $laporanModel = new LaporanKeuanganModel();
        $existingLaporan = $laporanModel
            ->where('branch_id', $branchId)
            ->where('tanggal', $tanggal)
            ->first();

        if ($existingLaporan && in_array($existingLaporan['status'], ['submitted', 'approved'])) {
            return redirect()->to('/inventarisasi/keuangan')->with('warning', 'Laporan untuk tanggal ini sudah disubmit/disetujui');
        }

        // Hitung ulang data keuangan
        $data = $this->hitungKeuangan($tanggal, $branchId);
        $data['existing_laporan'] = $existingLaporan;
        
        return view('inventarisasi/keuangan/laporan_sementara', $data);
    }

    public function submitLaporan()
    {
        $data = $this->request->getPost();
        $branchId = $this->currentBranchId();
        
        $laporanModel = new LaporanKeuanganModel();
        
        // Cek apakah sudah ada laporan
        $existing = $laporanModel
            ->where('branch_id', $branchId)
            ->where('tanggal', $data['tanggal'])
            ->first();

        $laporanData = [
            'branch_id' => $branchId,
            'tanggal' => $data['tanggal'],
            'penjualan_web' => $data['penjualan_web'],
            'marketplace' => $data['marketplace'],
            'edc_transfer' => $data['edc_transfer'],
            'diskon' => $data['diskon'],
            'retur_konsumen' => $data['retur_konsumen'] ?? 0,
            'uang_fisik' => $data['uang_fisik'],
            'pengeluaran' => $data['pengeluaran'],
            'setoran' => $data['setoran'],
            'link_bukti' => $data['link_bukti'],
            'status' => 'submitted',
            'created_by' => session('user.id')
        ];

        if ($existing) {
            $laporanModel->update($existing['id'], $laporanData);
        } else {
            $laporanModel->insert($laporanData);
        }

        return redirect()->to('/inventarisasi/keuangan')->with('success', 'Laporan berhasil dikirim untuk verifikasi');
    }

    public function verifikasiLaporan()
    {
        if (!$this->canVerify()) {
            return redirect()->back()->with('error', 'Tidak memiliki akses verifikasi');
        }

        $laporanModel = new LaporanKeuanganModel();
        $laporan = $laporanModel
            ->select('laporan_keuangan.*, branches.name as branch_name, u.username')
            ->join('branches', 'branches.id = laporan_keuangan.branch_id')
            ->join('users u', 'u.id = laporan_keuangan.created_by')
            ->where('laporan_keuangan.status', 'submitted')
            ->findAll();

        return view('inventarisasi/keuangan/verifikasi_laporan', ['laporan' => $laporan]);
    }

    public function approveLaporan($id)
    {
        if (!$this->canVerify()) {
            return redirect()->back()->with('error', 'Tidak memiliki akses');
        }

        $laporanModel = new LaporanKeuanganModel();
        $laporanModel->update($id, [
            'status' => 'approved',
            'verified_by' => session('user.id'),
            'verified_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil disetujui');
    }

    public function laporanAproved()
    {
        $branchId = $this->currentBranchId();
        
        // Filter
        $filter = [
            'tanggal_awal'  => $this->request->getGet('tanggal_awal'),
            'tanggal_akhir' => $this->request->getGet('tanggal_akhir'),
        ];

        $laporanModel = new LaporanKeuanganModel();
        $query = $laporanModel
            ->select('laporan_keuangan.*, branches.name as branch_name, u1.username as created_by_name, u2.username as verified_by_name')
            ->join('branches', 'branches.id = laporan_keuangan.branch_id')
            ->join('users u1', 'u1.id = laporan_keuangan.created_by', 'left')
            ->join('users u2', 'u2.id = laporan_keuangan.verified_by', 'left')
            ->where('laporan_keuangan.branch_id', $branchId)
            ->where('laporan_keuangan.status', 'approved');

        if (!empty($filter['tanggal_awal'])) {
            $query = $query->where('laporan_keuangan.tanggal >=', $filter['tanggal_awal']);
        }
        if (!empty($filter['tanggal_akhir'])) {
            $query = $query->where('laporan_keuangan.tanggal <=', $filter['tanggal_akhir']);
        }

        $laporan = $query->orderBy('laporan_keuangan.tanggal', 'DESC')->paginate(20);
        $pager = $laporanModel->pager;

        return view('inventarisasi/keuangan/laporan_approved', [
            'laporan' => $laporan,
            'pager' => $pager,
            'filter' => $filter
        ]);
    }

    public function rejectLaporan($id)
    {
        if (!$this->canVerify()) {
            return redirect()->back()->with('error', 'Tidak memiliki akses');
        }

        $keterangan = $this->request->getPost('keterangan_revisi');
        
        $laporanModel = new LaporanKeuanganModel();
        $laporanModel->update($id, [
            'status' => 'revision',
            'keterangan_revisi' => $keterangan
        ]);

        return redirect()->back()->with('success', 'Laporan dikembalikan untuk revisi');
    }

    public function detailLaporan($id)
    {
        if (!$this->canVerify()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tidak memiliki akses']);
        }

        $laporanModel = new LaporanKeuanganModel();
        $laporan = $laporanModel
            ->select('laporan_keuangan.*, branches.name as branch_name, u.username')
            ->join('branches', 'branches.id = laporan_keuangan.branch_id')
            ->join('users u', 'u.id = laporan_keuangan.created_by')
            ->find($id);

        if (!$laporan) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak ditemukan']);
        }

        $html = view('inventarisasi/keuangan/_detail_laporan', ['laporan' => $laporan]);
        
        return $this->response->setJSON(['success' => true, 'html' => $html]);
    }

    private function hitungKeuangan($tanggal, $branchId)
    {
        // Ambil data penjualan web
        $riwayatModel = new RiwayatPenjualanModel();
        $penjualanWeb = $riwayatModel
            ->select('SUM(total) as total')
            ->where('branch_id', $branchId)
            ->where('sumber', 'WooCommerce')
            ->where('verifikasi', 1)
            ->where('DATE(tanggal)', $tanggal)
            ->first();

        // Ambil data marketplace
        $marketplace = $riwayatModel
            ->select('SUM(total) as total')
            ->where('branch_id', $branchId)
            ->where('sumber !=', 'WooCommerce')
            ->where('sumber !=', 'Manual')
            ->where('verifikasi', 1)
            ->where('DATE(tanggal)', $tanggal)
            ->first();

        // Ambil data EDC dan Transfer
        $keuanganModel = new KeuanganModel();
        $edcTransfer = $keuanganModel
            ->select('SUM(subtotal) as total')
            ->where('branch_id', $branchId)
            ->whereIn('jenis', ['EDC', 'Transfer'])
            ->where('DATE(tanggal)', $tanggal)
            ->first();

        // Ambil data pengeluaran
        $pengeluaran = $keuanganModel
            ->select('SUM(subtotal) as total')
            ->where('branch_id', $branchId)
            ->where('jenis', 'Pengeluaran')
            ->where('DATE(tanggal)', $tanggal)
            ->first();

        // Hitung diskon
        $db = \Config\Database::connect();
        $diskonQuery = $db->query("
            SELECT SUM(dp.diskon) as total_diskon 
            FROM detail_penjualan dp 
            JOIN riwayat_penjualan rp ON dp.riwayat_id = rp.id 
            WHERE dp.branch_id = ? AND DATE(rp.tanggal) = ? AND rp.verifikasi = 1
        ", [$branchId, $tanggal]);
        $diskon = $diskonQuery->getRow();

        // Hitung total retur konsumen (yang sudah diverifikasi/disetujui)
        $returQuery = $db->query("
            SELECT SUM(rd.subtotal) as total_retur
            FROM return_details rd
            JOIN returns r ON rd.return_id = r.id
            WHERE r.branch_id = ? AND r.tanggal = ? AND r.status_verifikasi = 'disetujui'
        ", [$branchId, $tanggal]);
        $retur = $returQuery->getRow();

        $data = [
            'tanggal' => $tanggal,
            'penjualan_web' => $penjualanWeb['total'] ?? 0,
            'marketplace' => $marketplace['total'] ?? 0,
            'edc_transfer' => $edcTransfer['total'] ?? 0,
            'pengeluaran' => $pengeluaran['total'] ?? 0,
            'diskon' => $diskon->total_diskon ?? 0,
            'retur_konsumen' => $retur->total_retur ?? 0,
        ];

        // Hitung uang fisik dan setoran (diskon hanya ditampilkan, tidak mengurangi uang fisik)
        $data['uang_fisik'] = $data['penjualan_web'] + $data['marketplace'] - $data['marketplace'] - $data['edc_transfer'] - $data['retur_konsumen'];
        $data['setoran'] = $data['uang_fisik'] - $data['pengeluaran'];

        return $data;
    }

    public function exportLaporan()
    {
        $ids = $this->request->getPost('ids');
        if (!$ids || !is_array($ids)) {
            return redirect()->back()->with('error', 'Pilih laporan yang akan diekspor');
        }

        $laporanModel = new LaporanKeuanganModel();
        $laporan = $laporanModel
            ->select('laporan_keuangan.*, branches.name as branch_name')
            ->join('branches', 'branches.id = laporan_keuangan.branch_id')
            ->whereIn('laporan_keuangan.id', $ids)
            ->where('laporan_keuangan.status', 'approved')
            ->findAll();

        if (empty($laporan)) {
            return redirect()->back()->with('error', 'Tidak ada data yang bisa diekspor');
        }

        // Generate Excel atau PDF export
        // Implementasi export sesuai kebutuhan
        
        return redirect()->back()->with('success', 'Data berhasil diekspor');
    }

}