<?php

namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\ReturnModel;
use App\Models\ReturnDetailModel;
use App\Models\BarangModel;
use App\Models\SupplierModel;
use App\Models\DetailPenjualanModel;

class ReturController extends BaseController
{
    protected $returnModel;
    protected $returnDetailModel;
    protected $barangModel;
    protected $detailPenjualanModel;

    public function __construct()
    {
        $this->returnModel = new ReturnModel();
        $this->returnDetailModel = new ReturnDetailModel();
        $this->barangModel = new BarangModel();
        $this->detailPenjualanModel = new DetailPenjualanModel();
    }

    /** Ambil branch aktif */
    private function currentBranchId(): ?int
    {
        return session('branch_filter') ?: (session('user.branch_id') ?? null);
    }

    /** Role yang boleh verifikasi */
    private function canVerify(): bool
    {
        $role = session('role') ?: (session('user.role') ?? '');
        return in_array(strtolower((string)$role), ['owner','admin','gudang'], true);
    }

    public function index()
    {
        if (!hasPermission('view_retur')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $branchId = $this->currentBranchId() ?? 1; // Default to branch 1 if not set

        $perPage = 10;

        // Ambil filter dari GET
        $filter = [
            'tanggal_awal' => $this->request->getGet('tanggal_awal'),
            'tanggal_akhir'=> $this->request->getGet('tanggal_akhir'),
            'status'       => $this->request->getGet('status'),
            'keyword'      => $this->request->getGet('keyword'),
        ];

        $returns = $this->returnModel->getReturnsWithDetails($branchId, $filter);

        // Pagination manual karena menggunakan array
        $totalItems = count($returns);
        $currentPage = (int) ($this->request->getGet('page') ?? 1);
        $offset = ($currentPage - 1) * $perPage;
        $returns = array_slice($returns, $offset, $perPage);

        return view('inventarisasi/return/index', [
            'title'      => 'Manajemen Retur Konsumen',
            'returns'    => $returns,
            'canVerify'  => $this->canVerify(),
            'filter'     => $filter,
            'pager'      => $this->createPager($totalItems, $perPage, $currentPage),
            'currentPage'=> $currentPage,
            'totalItems' => $totalItems
        ]);
    }

    private function createPager($totalItems, $perPage, $currentPage)
    {
        $pager = service('pager');
        $pager->setPath('inventarisasi/return', 'return');
        $pager->makeLinks($currentPage, $perPage, $totalItems, 'custom');

        return $pager;
    }

    public function create()
    {
        if (!hasPermission('create_retur')) {
            return redirect()->to('/inventarisasi/return')->with('error', 'Anda tidak memiliki akses untuk membuat retur.');
        }

        $branchId = $this->currentBranchId() ?? 1; // Default to branch 1 if not set

        $noRetur = $this->returnModel->generateNoRetur($branchId);

        return view('inventarisasi/return/create', [
            'title'   => 'Buat Retur Baru',
            'no_retur' => $noRetur
        ]);
    }

    public function store()
    {
        if (!hasPermission('create_retur')) {
            return redirect()->to('/inventarisasi/return')->with('error', 'Anda tidak memiliki akses untuk membuat retur.');
        }

        $branchId = $this->currentBranchId() ?? 1; // Default to branch 1 if not set

        $data = [
            'branch_id'     => $branchId,
            'no_retur'      => $this->request->getPost('no_retur'),
            'tanggal'       => $this->request->getPost('tanggal'),
            'customer_name' => $this->request->getPost('customer_name'),
            'customer_phone'=> $this->request->getPost('customer_phone'),
            'alasan_retur'  => $this->request->getPost('alasan_retur'),
            'alasan_lainnya'=> $this->request->getPost('alasan_lainnya'),
            'catatan'       => $this->request->getPost('catatan'),
            'created_by'    => session('user.id') ?? null
        ];

        // Validate header
        if (!$this->returnModel->validate($data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->returnModel->errors());
        }

        // Start transaction
        $this->returnModel->db->transStart();

        try {
            // Insert header
            $this->returnModel->insert($data);
            $returnId = $this->returnModel->getInsertID();

            // Insert details
            $barangIds = $this->request->getPost('barang_id') ?? [];
            $qtys = $this->request->getPost('qty_return') ?? [];
            $hargas = $this->request->getPost('harga_satuan') ?? [];
            $keterangans = $this->request->getPost('keterangan') ?? [];
            $isExchanges = $this->request->getPost('is_exchange') ?? [];
            $exchangeBarangIds = $this->request->getPost('exchange_barang_id') ?? [];
            $exchangeQtys = $this->request->getPost('exchange_qty') ?? [];

            foreach ($barangIds as $i => $barangId) {
                if (!$barangId) continue;

                $qty = (int) ($qtys[$i] ?? 0);
                $harga = (float) ($hargas[$i] ?? 0);
                $subtotal = $qty * $harga;

                $detailData = [
                    'return_id'         => $returnId,
                    'barang_id'         => $barangId,
                    'qty_return'        => $qty,
                    'harga_satuan'      => $harga,
                    'subtotal'          => $subtotal,
                    'keterangan'        => $keterangans[$i] ?? '',
                    'is_exchange'       => isset($isExchanges[$i]) ? 1 : 0,
                    'exchange_barang_id'=> $exchangeBarangIds[$i] ?? null,
                    'exchange_qty'      => (int) ($exchangeQtys[$i] ?? 0)
                ];

                // Validate exchange if enabled
                if ($detailData['is_exchange']) {
                    $validation = $this->returnDetailModel->validateExchange($barangId, $detailData['exchange_barang_id']);
                    if (!$validation['valid']) {
                        throw new \Exception("Error pada barang #" . ($i + 1) . ": " . $validation['message']);
                    }
                }

                if (!$this->returnDetailModel->validate($detailData)) {
                    throw new \Exception("Error validasi detail: " . implode(', ', $this->returnDetailModel->errors()));
                }

                $this->returnDetailModel->insert($detailData);
            }

            $this->returnModel->db->transComplete();

            if ($this->returnModel->db->transStatus() === false) {
                throw new \Exception('Gagal menyimpan data');
            }

            return redirect()->to('/inventarisasi/return')
                ->with('success', 'Retur berhasil dibuat dan menunggu verifikasi.');

        } catch (\Exception $e) {
            $this->returnModel->db->transRollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat retur: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        if (!hasPermission('view_retur')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk melihat detail retur.');
        }

        $branchId = $this->currentBranchId() ?? 1; // Default to branch 1 if not set
        $return = $this->returnModel->where('branch_id', $branchId)->find($id);

        if (!$return) {
            return redirect()->back()->with('error', 'Retur tidak ditemukan.');
        }

        $return['details'] = $this->returnModel->getReturnDetails($id);

        return view('inventarisasi/return/show', [
            'title'  => 'Detail Retur',
            'return' => $return,
            'canVerify' => $this->canVerify()
        ]);
    }

    public function approve($id)
    {
        if (!hasPermission('approve_retur')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk approve retur.');
        }

        if (!$this->canVerify()) {
            return redirect()->back()->with('error', 'Anda tidak berhak memverifikasi retur.');
        }

        $branchId = $this->currentBranchId() ?? 1; // Default to branch 1 if not set
        $return = $this->returnModel->where('branch_id', $branchId)->find($id);

        if (!$return) {
            return redirect()->back()->with('error', 'Retur tidak ditemukan.');
        }

        if ($this->request->getMethod() === 'POST') {
            $statusBarang = $this->request->getPost('status_barang');
            $catatan = $this->request->getPost('catatan');
            $user = session('user');

            try {
                $this->returnModel->approveReturn($id, $user, $statusBarang, $catatan);
                return redirect()->to('/inventarisasi/return')
                    ->with('success', 'Retur berhasil diverifikasi.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', $e->getMessage());
            }
        }

        $return['details'] = $this->returnModel->getReturnDetails($id);

        return view('inventarisasi/return/approve', [
            'title'  => 'Verifikasi Retur',
            'return' => $return
        ]);
    }

    public function reject($id)
    {
        if (!hasPermission('approve_retur')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk reject retur.');
        }

        if (!$this->canVerify()) {
            return redirect()->back()->with('error', 'Anda tidak berhak menolak retur.');
        }

        if ($this->request->getMethod() === 'POST') {
            $catatan = $this->request->getPost('catatan');
            $user = session('user');

            try {
                $this->returnModel->rejectReturn($id, $user, $catatan);
                return redirect()->to('/inventarisasi/return')
                    ->with('success', 'Retur berhasil ditolak.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', $e->getMessage());
            }
        }

        return redirect()->back()->with('error', 'Method tidak valid.');
    }

    public function delete($id)
    {
        if (!hasPermission('delete_retur')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus retur.');
        }

        $return = $this->returnModel->find($id);
        if (!$return) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        try {
            $this->returnModel->delete($id);
            return redirect()->to('/inventarisasi/return')->with('success', 'Retur berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cancel($id)
    {
        if (!hasPermission('approve_retur')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk membatalkan retur.');
        }

        if (!$this->canVerify()) {
            return redirect()->back()->with('error', 'Anda tidak berhak membatalkan retur.');
        }

        $branchId = $this->currentBranchId() ?? 1;
        $return = $this->returnModel->where('branch_id', $branchId)->find($id);

        if (!$return) {
            return redirect()->back()->with('error', 'Retur tidak ditemukan.');
        }

        if ($return['status_verifikasi'] !== 'disetujui') {
            return redirect()->back()->with('error', 'Hanya retur yang sudah disetujui yang bisa dibatalkan.');
        }

        try {
            $user = session('user');
            $db = \Config\Database::connect();
            $db->transStart();
            
            $this->returnModel->cancelReturn($id, $user);
            
            $db->transComplete();
            
            if ($db->transStatus() === false) {
                throw new \Exception('Transaksi pembatalan gagal');
            }
            
            return redirect()->to('/inventarisasi/return')
                ->with('success', 'Retur berhasil dibatalkan. Stok telah dikurangi.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // AJAX endpoints
    public function cariBarang()
    {
        $branchId = $this->currentBranchId() ?? 1; // Default to branch 1 if not set
        $q = trim((string) $this->request->getGet('keyword'));

        // Log for debugging
        log_message('info', 'Return cariBarang - Branch: ' . $branchId . ', Query: ' . $q);

        // For returns, search from sold items in the last 90 days
        // This maintains relationship with sales but allows flexibility
        $builder = $this->detailPenjualanModel
            ->select('
                detail_penjualan.sku,
                detail_penjualan.nama_barang as nama,
                detail_penjualan.harga_jual,
                b.stok,
                b.id,
                rp.tanggal as tanggal_jual,
                rp.id as riwayat_id
            ')
            ->join('riwayat_penjualan rp', 'rp.id = detail_penjualan.riwayat_id', 'left')
            ->join('barang b', 'b.sku = detail_penjualan.sku', 'left')
            ->where('rp.branch_id', $branchId)
            ->where('DATE(rp.tanggal) >=', date('Y-m-d', strtotime('-90 days')))
            ->where('b.hidden', 0)
            ->where('b.stok >=', 0) // Allow items with 0 stock for returns
            ->groupBy('detail_penjualan.sku'); // Get unique SKUs

        if ($q !== '') {
            $builder->groupStart()
                    ->like('detail_penjualan.nama_barang', $q)
                    ->orLike('detail_penjualan.sku', $q)
                    ->groupEnd();
        }

        $results = $builder->orderBy('detail_penjualan.nama_barang', 'ASC')
                           ->limit(50)
                           ->findAll();

        // Log results count
        log_message('info', 'Return cariBarang - Found ' . count($results) . ' results');

        // Format results to match expected structure
        $out = [];
        foreach ($results as $result) {
            $out[] = [
                'id'          => $result['id'],
                'nama'        => $result['nama'],
                'sku'         => $result['sku'],
                'harga_jual'  => (int)($result['harga_jual'] ?? 0),
                'stok'        => (int)($result['stok'] ?? 0),
                'tanggal_jual' => $result['tanggal_jual']
            ];
        }

        return $this->response->setJSON($out);
    }

    public function getExchangeOptions()
    {
        $barangId = $this->request->getGet('barang_id');
        $branchId = $this->currentBranchId() ?? 1; // Default to branch 1 if not set

        if (!$barangId || !$branchId) {
            return $this->response->setJSON([]);
        }

        $options = $this->returnDetailModel->getExchangeOptions($barangId, $branchId);

        return $this->response->setJSON($options);
    }

    public function validateExchange()
    {
        $barangId = $this->request->getGet('barang_id');
        $exchangeBarangId = $this->request->getGet('exchange_barang_id');

        $result = $this->returnDetailModel->validateExchange($barangId, $exchangeBarangId);

        return $this->response->setJSON($result);
    }

    public function sinkronRefundWoo()
    {
        $tanggal = $this->request->getPost('tanggal');
        $dateStart = $tanggal . 'T00:00:00';
        $dateEnd   = $tanggal . 'T23:59:59';
        $client    = \Config\Services::curlrequest();

        // Get all orders first, then check for refunds
        $params = [
            'consumer_key'    => 'ck_9a8f2d9f3ca00b77aed966e3a6d84a7b68bb27fb',
            'consumer_secret' => 'cs_e5b6ec67b14c8c5016b74c9bccb6810662fa0d3a',
            'after'           => $dateStart,
            'before'          => $dateEnd,
            'per_page'        => 100
        ];

        $response = $client->request('GET','https://casandraonline.com/wp-json/wc/v3/orders',['query'=>$params]);
        $orders = json_decode($response->getBody(), true);

        $processedRefunds = [];
        foreach ($orders as $order) {
            $orderId = $order['id'];

            // Check if order has explicit refunds
            try {
                $refundResponse = $client->request('GET','https://casandraonline.com/wp-json/wc/v3/orders/' . $orderId . '/refunds',[
                    'query'=>[
                        'consumer_key'    => 'ck_9a8f2d9f3ca00b77aed966e3a6d84a7b68bb27fb',
                        'consumer_secret' => 'cs_e5b6ec67b14c8c5016b74c9bccb6810662fa0d3a'
                    ]
                ]);
                $orderRefunds = json_decode($refundResponse->getBody(), true);

                foreach ($orderRefunds as $refund) {
                    $refundId = $refund['id'];

                    $processedRefunds[] = [
                        'order_id' => $orderId,
                        'refund_id' => $refundId,
                        'status' => 'completed', // Refunds from this endpoint are typically completed
                        'total' => $refund['amount'] ?? 0,
                        'line_items' => $refund['line_items'] ?? [],
                        'reason' => $refund['reason'] ?? '',
                        'date_created' => $refund['date_created'] ?? $tanggal
                    ];
                }
            } catch (\Exception $e) {
                // Continue if refund endpoint fails for this order
            }

            // Also check for negative line items in the order itself (refunds embedded in order)
            if (isset($order['line_items']) && is_array($order['line_items'])) {
                $refundItems = [];
                foreach ($order['line_items'] as $item) {
                    if (($item['quantity'] ?? 0) < 0) {
                        $refundItems[] = $item;
                    }
                }

                if (!empty($refundItems)) {
                    $processedRefunds[] = [
                        'order_id' => $orderId,
                        'refund_id' => 'embedded_' . $orderId, // Use embedded prefix to distinguish
                        'status' => 'completed',
                        'total' => array_sum(array_column($refundItems, 'total')) * -1, // Convert negative to positive
                        'line_items' => $refundItems,
                        'reason' => 'Refund dari line item negatif',
                        'date_created' => $order['date_created'] ?? $tanggal
                    ];
                }
            }
        }

        // render partial view untuk modal
        $html = view('inventarisasi/return/_preview_refund_woo', [
            'refunds'  => $processedRefunds,
            'tanggal' => $tanggal
        ]);

        return $this->response->setJSON(['html' => $html]);
    }

    public function masukSemuaRefundWoo()
    {
        // Get submitted dates array and filter date
        $submittedDates = $this->request->getPost('dates') ?? [];
        $filterDate = $this->request->getPost('tanggal_filter');
        
        // Check if this is a GET request (legacy support) or POST request
        if (empty($submittedDates) && !$this->request->getMethod() === 'post') {
            $filterDate = $this->request->getGet('tanggal');
            $submittedDates = []; // Will use filter date for all orders
        }
        
        if (empty($filterDate)) {
            $filterDate = $this->request->getGet('tanggal');
        }

        $tanggal = $filterDate; // Use filter date for API query
        $client  = \Config\Services::curlrequest();

        // Debug: Log the input date
        log_message('info', 'Import Refund Woo - Input date: ' . $tanggal);
        log_message('info', 'Import Refund Woo - Submitted dates: ' . json_encode($submittedDates));

        // Get orders first, then check for refunds
        $params = [
            'consumer_key'    => 'ck_9a8f2d9f3ca00b77aed966e3a6d84a7b68bb27fb',
            'consumer_secret' => 'cs_e5b6ec67b14c8c5016b74c9bccb6810662fa0d3a',
            'after'           => $tanggal.'T00:00:00',
            'before'          => $tanggal.'T23:59:59'
        ];

        // Debug: Log API call params
        log_message('info', 'Import Refund Woo - API params: ' . json_encode($params));

        $response = $client->request('GET','https://casandraonline.com/wp-json/wc/v3/orders/',['query'=>$params]);
        $orders = json_decode($response->getBody(),true);

        // Debug: Log orders count and detailed info
        log_message('info', 'Import Refund Woo - Found ' . count($orders) . ' orders');
        if (!empty($orders)) {
            log_message('info', 'Import Refund Woo - First order sample: ' . json_encode($orders[0]));
            // Log line items specifically
            if (isset($orders[0]['line_items'])) {
                log_message('info', 'Import Refund Woo - First order line items: ' . json_encode($orders[0]['line_items']));
            }
            // Check all orders for negative quantities
            $ordersWithNegatives = 0;
            foreach ($orders as $order) {
                if (isset($order['line_items']) && is_array($order['line_items'])) {
                    foreach ($order['line_items'] as $item) {
                        if (($item['quantity'] ?? 0) < 0) {
                            $ordersWithNegatives++;
                            log_message('info', 'Import Refund Woo - Found negative qty in order ' . $order['id'] . ': ' . json_encode($item));
                            break; // Log only first negative item per order
                        }
                    }
                }
            }
            log_message('info', 'Import Refund Woo - Orders with negative quantities: ' . $ordersWithNegatives);
        }

        $insertedCount = 0;
        $skippedRefunds = [];

        // Filter orders that have refunds first (both explicit refunds and embedded negative line items)
        $ordersWithRefunds = [];
        foreach ($orders as $order) {
            $orderId = $order['id'];

            // Debug: Log order being processed and its date
            log_message('info', 'Import Refund Woo - Checking order: ' . $orderId . ' with date: ' . ($order['date_created'] ?? 'unknown'));

            $allRefunds = [];

            // Get explicit refunds for this order
            try {
                $refundUrl = 'https://casandraonline.com/wp-json/wc/v3/orders/' . $orderId . '/refunds';
                log_message('info', 'Import Refund Woo - Calling refund URL: ' . $refundUrl);

                $refundResponse = $client->request('GET', $refundUrl,[
                    'query'=>[
                        'consumer_key'    => 'ck_9a8f2d9f3ca00b77aed966e3a6d84a7b68bb27fb',
                        'consumer_secret' => 'cs_e5b6ec67b14c8c5016b74c9bccb6810662fa0d3a'
                    ]
                ]);
                $orderRefunds = json_decode($refundResponse->getBody(), true);

                if (!empty($orderRefunds)) {
                    log_message('info', 'Import Refund Woo - Order ' . $orderId . ' has ' . count($orderRefunds) . ' explicit refunds');
                    $allRefunds = array_merge($allRefunds, $orderRefunds);
                }
            } catch (\Exception $e) {
                // Continue if refund endpoint fails for this order
                log_message('error', 'Import Refund Woo - Failed to get refunds for order ' . $orderId . ': ' . $e->getMessage());
            }

            // Also check for negative line items in the order itself (embedded refunds)
            if (isset($order['line_items']) && is_array($order['line_items'])) {
                $refundItems = [];
                foreach ($order['line_items'] as $item) {
                    if (($item['quantity'] ?? 0) < 0) {
                        $refundItems[] = $item;
                    }
                }

                if (!empty($refundItems)) {
                    log_message('info', 'Import Refund Woo - Order ' . $orderId . ' has ' . count($refundItems) . ' negative line items (embedded refunds)');

                    // Create a synthetic refund object for embedded refunds
                    $embeddedRefund = [
                        'id' => 'embedded_' . $orderId,
                        'amount' => array_sum(array_column($refundItems, 'total')) * -1, // Convert negative to positive
                        'line_items' => $refundItems,
                        'reason' => 'Refund dari line item negatif',
                        'date_created' => $order['date_created'] ?? $tanggal
                    ];
                    $allRefunds[] = $embeddedRefund;
                }
            }

            // Only add orders that have any refunds (explicit or embedded)
            if (!empty($allRefunds)) {
                $ordersWithRefunds[] = [
                    'order' => $order,
                    'refunds' => $allRefunds
                ];
            }
        }

        // Now process only orders that have refunds
        $insertedCount = 0;
        $skippedRefunds = [];

        // IMPORT ANY REFUNDS SHOWN IN PREVIEW
        // Since the preview shows refunds, we need to import them based on the preview data
        // The preview function already detects refunds, so now we need to import them

        foreach ($ordersWithRefunds as $orderData) {
            $order = $orderData['order'];
            $orderRefunds = $orderData['refunds'];
            $orderId = $order['id'];

            foreach ($orderRefunds as $refund) {
                $refundId = $refund['id'];

                // Debug: Log processing refund
                log_message('info', 'Import Refund Woo - Processing refund ' . $refundId . ' for order ' . $orderId);

                // Check if refund already exists (now check by order_id since no_retur = order_id)
                $existing = $this->returnModel
                    ->where('no_retur', $orderId)
                    ->first(); // Remove branch check since we want to check globally

                if ($existing) {
                    // Debug: Log skipped refund
                    log_message('info', 'Import Refund Woo - Skipping existing return for order: ' . $orderId);
                    $skippedRefunds[] = $orderId;
                    continue;
                }

                // Start transaction
                $this->returnModel->db->transStart();

                try {
                    // Calculate total qty and total value
                    $totalQty = 0;
                    $totalValue = 0;
                    foreach ($refund['line_items'] as $item) {
                        $totalQty += abs($item['quantity']);
                        $totalValue += abs($item['total']);
                    }

                    // Create return header
                    $customerName = trim(($order['billing']['first_name'] ?? '') . ' ' . ($order['billing']['last_name'] ?? ''));
                    if (empty($customerName)) {
                        $customerName = 'WooCommerce Customer'; // Default fallback
                    }

                    // Use the selected date for this order ID, or fall back to filter date
                    $returTanggal = $submittedDates[$orderId] ?? $tanggal;
                    
                    log_message('info', 'Import Refund Woo - Order ' . $orderId . ' using date: ' . $returTanggal . ' (selected: ' . ($submittedDates[$orderId] ?? 'none') . ', filter: ' . $tanggal . ')');

                    $returnData = [
                        'branch_id'      => 1, // Always use branch 1 for WooCommerce refunds
                        'no_retur'       => (string)$orderId, // Use order ID as No Retur (cast to string)
                        'tanggal'        => $returTanggal,
                        'customer_name'  => $customerName,
                        'customer_phone' => $order['billing']['phone'] ?? '',
                        'alasan_retur'   => 'lainnya', // Use 'lainnya' as it's one of the allowed values
                        'alasan_lainnya' => 'POS Refund', // Put actual reason here
                        'catatan'        => 'Refund otomatis dari WooCommerce Order #' . $orderId,
                        'created_by'     => session('user.id') ?? null,
                        'status_verifikasi' => 'pending'
                    ];

                    log_message('info', 'Import Refund Woo - Inserting return header: ' . json_encode($returnData));

                    try {
                        $insertResult = $this->returnModel->insert($returnData);
                        if (!$insertResult) {
                            log_message('error', 'Import Refund Woo - Failed to insert return header: ' . json_encode($this->returnModel->errors()));
                            throw new \Exception('Return header insert failed: ' . json_encode($this->returnModel->errors()));
                        }
                        $returnId = $this->returnModel->getInsertID();
                        log_message('info', 'Import Refund Woo - Return ID created: ' . $returnId);

                        if (!$returnId) {
                            throw new \Exception('Return ID is null or zero after insert');
                        }
                    } catch (\Exception $e) {
                        log_message('error', 'Import Refund Woo - Exception inserting return header: ' . $e->getMessage());
                        throw $e;
                    }

                    // Insert refund details
                    foreach ($refund['line_items'] as $item) {
                        // Debug: Log item processing
                        log_message('info', 'Import Refund Woo - Processing item: ' . json_encode($item));

                        $sku = $item['sku'] ?? '';
                        if (empty($sku)) {
                            log_message('info', 'Import Refund Woo - Skipping item without SKU');
                            continue;
                        }

                        // For WooCommerce refunds, just find the barang by SKU directly
                        // This is a separate feature from sales, so we don't need to check previous sales
                        $barang = $this->barangModel->where('sku', $sku)->where('branch_id', 1)->first();

                        if (!$barang) {
                            log_message('error', 'Import Refund Woo - Barang not found for SKU: ' . $sku . ' in branch 1 - Order: ' . $orderId);
                            continue;
                        }

                        $detailData = [
                            'return_id'             => $returnId,
                            'barang_id'             => $barang['id'],
                            'qty_return'            => abs($item['quantity']), // Convert negative to positive
                            'harga_satuan'          => $item['price'], // Use price from refund
                            'subtotal'              => abs($item['total']), // Use total from refund
                            'keterangan'            => 'Refund item dari WooCommerce',
                            'is_exchange'           => 0
                        ];

                        log_message('info', 'Import Refund Woo - About to insert detail for SKU ' . $sku . ': ' . json_encode($detailData));

                        try {
                            $detailResult = $this->returnDetailModel->insert($detailData);
                            if (!$detailResult) {
                                log_message('error', 'Import Refund Woo - Failed to insert detail for SKU ' . $sku . ': ' . json_encode($this->returnDetailModel->errors()));
                                throw new \Exception('Detail insert failed: ' . json_encode($this->returnDetailModel->errors()));
                            }
                            log_message('info', 'Import Refund Woo - Successfully inserted detail ID: ' . $detailResult);
                        } catch (\Exception $e) {
                            log_message('error', 'Import Refund Woo - Exception inserting detail: ' . $e->getMessage());
                            throw $e;
                        }
                    }

                    $this->returnModel->db->transComplete();

                    if ($this->returnModel->db->transStatus() === false) {
                        throw new \Exception('Transaction failed');
                    }

                    $insertedCount++;
                    log_message('info', 'Import Refund Woo - Successfully imported refund ' . $refundId . ' for order ' . $orderId);

                } catch (\Exception $e) {
                    $this->returnModel->db->transRollback();
                    log_message('error', 'Import Refund Woo - Failed to import refund ' . $refundId . ' for order ' . $orderId . ': ' . $e->getMessage());
                }
            }
        }

        $message = $insertedCount > 0 ? "$insertedCount retur berhasil dimasukkan." : "Tidak ada retur baru untuk dimasukkan.";
        if (!empty($skippedRefunds)) {
            $message .= "<br>Retur berikut sudah ada: " . implode(', ', $skippedRefunds);
        }

        // Add debug info about what was found
        $totalProcessed = $insertedCount + count($skippedRefunds);
        $message .= "<br><small class='text-muted'>Debug: Found " . count($orders) . " orders, processed refunds: " . $totalProcessed . "</small>";

        // Add more detailed debug info
        $refundTypes = [];
        foreach ($ordersWithRefunds as $orderData) {
            foreach ($orderData['refunds'] as $refund) {
                $type = strpos($refund['id'], 'embedded_') === 0 ? 'embedded' : 'explicit';
                $refundTypes[] = $type;
            }
        }
        $embeddedCount = count(array_filter($refundTypes, fn($t) => $t === 'embedded'));
        $explicitCount = count(array_filter($refundTypes, fn($t) => $t === 'explicit'));
        $message .= "<br><small class='text-muted'>Explicit refunds: $explicitCount, Embedded refunds: $embeddedCount</small>";

        session()->setFlashdata('swal', $message);
        return redirect()->to('/inventarisasi/return');
    }
}