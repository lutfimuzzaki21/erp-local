<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\KeranjangPenjualanModel;
use App\Models\RiwayatPenjualanModel;
use App\Models\DetailPenjualanModel;
use App\Models\BarangModel;
use App\Models\BarangLogModel;

class Penjualan extends BaseController
{
    // Ambil branch aktif
    private function currentBranchId(): ?int
    {
        return session('branch_filter') ?: (session('user.branch_id') ?? null);
    }

    // Cek role yang boleh verifikasi
    private function canVerify(): bool
    {
        $role = session('role') ?: (session('user.role') ?? '');
        return in_array(strtolower((string)$role), ['owner','admin'], true);
    }

    public function index()
    {
        if (!hasPermission('view_penjualan')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $branchId = $this->currentBranchId();
        $keranjang = (new KeranjangPenjualanModel())
                        ->where('branch_id', $branchId)
                        ->findAll();

        $riwayatModel = new RiwayatPenjualanModel();

        // Ambil filter dari GET
        $filter = [
            'tanggal_awal'  => $this->request->getGet('tanggal_awal'),
            'tanggal_akhir' => $this->request->getGet('tanggal_akhir'),
            'sumber'        => $this->request->getGet('sumber'),
            'verifikasi'    => $this->request->getGet('verifikasi'),
            'order_id'      => $this->request->getGet('order_id'),
        ];

        
        $db = \Config\Database::connect();
        $builder = $db->table('riwayat_penjualan');
        $total = $builder->countAllResults(false);
        
        // Base query dengan filter
        $builder->select('*')
                ->where('branch_id', $branchId);
        
        // IMPORTANT: tambahkan waktu pada filter supaya DATETIME ter-cover
        if (!empty($filter['tanggal_awal'])) {
            $awal = $filter['tanggal_awal'] . ' 00:00:00';
            $builder->where('tanggal >=', $awal);
        }
        if (!empty($filter['tanggal_akhir'])) {
            $akhir = $filter['tanggal_akhir'] . ' 23:59:59';
            $builder->where('tanggal <=', $akhir);
        }
        if (!empty($filter['sumber'])) {
            $builder->where('sumber', $filter['sumber']);
        }
        if ($filter['verifikasi'] !== null && $filter['verifikasi'] !== '') {
            $builder->where('verifikasi', (int)$filter['verifikasi']);
        }

        // Gunakan subquery untuk mendapatkan record terbaru per order_id
	$where = "branch_id = $branchId";
        $subquery = "(
            SELECT  a.*
	    FROM riwayat_penjualan a
	    JOIN (
		SELECT order_id, MAX(id) as max_id
		FROM riwayat_penjualan
		WHERE $where
		GROUP BY order_id
	    ) b ON a.order_id = b.order_id AND a.id = b.max_id
	  ) AS sub";
        
        // Tambahkan filter ke where clause dalam subquery
        $where_conditions = ["branch_id = $branchId"];
        
        if (!empty($filter['tanggal_awal'])) {
            $awal = $filter['tanggal_awal'] . ' 00:00:00';
            $where_conditions[] = "tanggal >= '$awal'";
        }
        if (!empty($filter['tanggal_akhir'])) {
            $akhir = $filter['tanggal_akhir'] . ' 23:59:59';
            $where_conditions[] = "tanggal <= '$akhir'";
        }
        if (!empty($filter['sumber'])) {
            $where_conditions[] = "sumber = '" . $filter['sumber'] . "'";
        }
        if ($filter['verifikasi'] !== null && $filter['verifikasi'] !== '') {
            $where_conditions[] = "verifikasi = " . (int)$filter['verifikasi'];
        }
        if (!empty($filter['order_id'])) {
            $escapedOrderId = $db->escapeString($filter['order_id']);
            $where_conditions[] = "order_id LIKE '%{$escapedOrderId}%'";
        }

        $where = implode(' AND ', $where_conditions);
        
        // Update subquery - WHERE pertama untuk inner query, WHERE kedua untuk outer query
        $subquery = "(
            SELECT a.*
            FROM riwayat_penjualan a
            JOIN (
                SELECT order_id, MAX(id) as max_id
                FROM riwayat_penjualan
                WHERE $where
                GROUP BY order_id
            ) b ON a.order_id = b.order_id AND a.id = b.max_id
        ) AS sub";

        // Get total count untuk pagination
        $countQuery = "SELECT COUNT(*) as total FROM $subquery";
        $totalCount = $db->query($countQuery)->getRow()->total;

        // Setup pagination
        $perPage = 10;
        $page = (int)($this->request->getGet('page_penjualan') ?? 1);
        $offset = ($page - 1) * $perPage;

        // Get paginated results
        $finalQuery = "SELECT * FROM $subquery ORDER BY tanggal DESC, id DESC LIMIT $perPage OFFSET $offset";
        $riwayat = $db->query($finalQuery)->getResultArray();

        // Manual pagination object
        $pager = \Config\Services::pager();
        $pager->store('penjualan', $page, $perPage, $totalCount);

        // ambil detail tiap riwayat
        $detailModel = new DetailPenjualanModel();
        $riwayatData = [];

        foreach ($riwayat as $r) {
            // pakai model fresh biar tidak nyangkut where sebelumnya
            $detail = (new DetailPenjualanModel())
                ->where('riwayat_id', $r['id'])
                ->findAll();

            $r['detail'] = $detail;
            $riwayatData[] = $r;
        }

        $barang = (new BarangModel())
                    ->select('sku,nama,harga_jual')
                    ->findAll();

        // cari last order_id
        $last = $riwayatModel->orderBy('id', 'DESC')->first();
        $nextOrderId = "M-1000";
        if ($last) {
            $parts  = explode('-', $last['order_id']);
            $number = isset($parts[1]) ? intval($parts[1]) : 1000;
            $nextOrderId = $parts[0] . '-' . ($number + 1);
        }

        $data = [
            'keranjang'  => $keranjang,
            'pager'      => $pager,
            'riwayat'    => $riwayatData,
            'barang'     => array_map(fn($b) => [
                'sku'        => $b['sku'],
                'nama_barang'=> $b['nama'],
                'harga_jual' => $b['harga_jual']
            ], $barang),
            'nextOrderId'=> $nextOrderId,
            'filter'     => $filter,
        ];

        return view('inventarisasi/penjualan/index', $data);
    }

    public function inputManual(){
        $data = $this->request->getPost();

        if (
            empty($data['sku']) || empty($data['nama_barang']) ||
            empty($data['harga_jual']) || empty($data['qty']) ||
            !is_numeric($data['harga_jual']) || !is_numeric($data['qty']) ||
            (isset($data['diskon']) && !is_numeric($data['diskon']))
        ) {
            return redirect()->back()->with('error', 'Semua field harus diisi dan angka valid!');
        }

        $data['sumber'] = $data['sumber'] ?? 'Manual';
        $data['diskon'] = $data['diskon'] ?? 0;
        $data['subtotal'] = ($data['harga_jual']*$data['qty']) - $data['diskon'];

        $data['branch_id'] = $this->currentBranchId();

        (new KeranjangPenjualanModel())->insert($data);
        return redirect()->to('/inventarisasi/penjualan')->with('success','Item berhasil ditambahkan');
    }

    public function inputManualBatch(){
        $data = $this->request->getPost();
        $items = $data['items'] ?? [];

        if (empty($items)) {
            return redirect()->back()->with('error', 'Tidak ada item yang dimasukkan!');
        }

        // Validate header data
        if (empty($data['tanggal']) || empty($data['order_id'])) {
            return redirect()->back()->with('error', 'Tanggal dan Order ID harus diisi!');
        }

        $branchId = $this->currentBranchId();
        $sumber = $data['sumber'] ?? 'Manual';
        $tanggal = $data['tanggal'] . ' ' . date('H:i:s'); // Tambahkan waktu sekarang
        $orderId = $data['order_id'];

        $keranjangModel = new KeranjangPenjualanModel();

        // Process each item
        foreach ($items as $item) {
            if (empty($item['sku']) || empty($item['nama_barang']) ||
                !isset($item['harga_jual']) || !isset($item['qty'])) {
                continue; // Skip invalid items
            }

            $hargaJual = (float) ($item['harga_jual'] ?? 0);
            $qty = (int) ($item['qty'] ?? 1);
            $diskon = (float) ($item['diskon'] ?? 0);
            $subtotal = ($hargaJual * $qty) - $diskon;

            if ($qty <= 0 || $hargaJual < 0) {
                continue; // Skip invalid quantities or negative prices
            }

            $keranjangData = [
                'tanggal' => $tanggal,
                'order_id' => $orderId,
                'sumber' => $sumber,
                'sku' => $item['sku'],
                'nama_barang' => $item['nama_barang'],
                'harga_jual' => $hargaJual,
                'qty' => $qty,
                'diskon' => $diskon,
                'subtotal' => $subtotal,
                'branch_id' => $branchId,
            ];

            $keranjangModel->insert($keranjangData);
        }

        return redirect()->to('/inventarisasi/penjualan')->with('success', 'Item berhasil ditambahkan ke keranjang');
    }

    public function simpan()
    {
        $keranjangModel = new KeranjangPenjualanModel();
        $riwayatModel   = new RiwayatPenjualanModel();
        $detailModel    = new DetailPenjualanModel();

        // ambil semua item keranjang untuk branch saat ini
        $keranjang = $keranjangModel->where('branch_id', $this->currentBranchId())->findAll();

        if (empty($keranjang)) {
            return redirect()->to('/inventarisasi/penjualan')->with('warning', 'Keranjang kosong.');
        }

        // 🔹 Group by order_id + sumber
        $grouped = [];
        foreach ($keranjang as $item) {
            $key = ($item['order_id'] ?? '') . '|' . ($item['sumber'] ?? 'Manual');
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'tanggal'  => $item['tanggal'] ?? date('Y-m-d H:i:s'),
                    'sumber'   => $item['sumber'] ?? 'Manual',
                    'order_id' => $item['order_id'] ?? ('M-' . time()),
                    'items'    => [],
                    'total'    => 0,
                ];
            }
            $grouped[$key]['items'][] = $item;
            $grouped[$key]['total']  += (float) ($item['subtotal'] ?? 0);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        foreach ($grouped as $g) {
            // 1️⃣ Cek apakah order_id sudah diverifikasi → kalau iya, skip total
            $alreadyVerified = $riwayatModel
                ->where('order_id', $g['order_id'])
                ->where('sumber', $g['sumber'])
                ->where('branch_id', $this->currentBranchId())
                ->where('verifikasi', 1)
                ->first();

            if ($alreadyVerified) {
                // Jangan buat pending baru, langsung skip
                continue;
            }

            // 2️⃣ Cek apakah ada record pending
            $existing = $riwayatModel
                ->where('order_id', $g['order_id'])
                ->where('sumber', $g['sumber'])
                ->where('branch_id', $this->currentBranchId())
                ->where('verifikasi', 0)
                ->first();

            if ($existing) {
                // Update total & tanggal
                $riwayatModel->update($existing['id'], [
                    'total'   => $g['total'],
                    'tanggal' => $g['tanggal'],
                ]);
                $riwayat_id = $existing['id'];

                // Hapus detail lama
                $detailModel->where('riwayat_id', $riwayat_id)->delete();
            } else {
                // Insert riwayat baru (pending)
                $riwayatModel->insert([
                    'tanggal'    => $g['tanggal'],
                    'sumber'     => $g['sumber'],
                    'order_id'   => $g['order_id'],
                    'total'      => $g['total'],
                    'verifikasi' => 0,
                    'branch_id'  => $this->currentBranchId(),
                ]);
                $riwayat_id = $riwayatModel->getInsertID();
            }

            // 3️⃣ Simpan detail baru
            foreach ($g['items'] as $item) {
                $detailModel->insert([
                    'riwayat_id'  => $riwayat_id,
                    'sku'         => $item['sku'] ?? null,
                    'nama_barang' => $item['nama_barang'] ?? ($item['nama'] ?? null),
                    'harga_jual'  => $item['harga_jual'] ?? ($item['price'] ?? 0),
                    'qty'         => $item['qty'] ?? ($item['quantity'] ?? 1),
                    'diskon'      => $item['diskon'] ?? 0,
                    'subtotal'    => $item['subtotal'] ?? (($item['harga_jual'] ?? 0) * ($item['qty'] ?? 1)),
                    'branch_id'   => $this->currentBranchId(),
                ]);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal menyimpan riwayat penjualan (transaksi gagal).');
        }

        // hapus keranjang hanya untuk branch aktif
        $keranjangModel->where('branch_id', $this->currentBranchId())->delete();

        return redirect()->to('/inventarisasi/penjualan')->with('success', 'Item keranjang berhasil disimpan ke riwayat.');
    }

    public function detail($id)
    {
        // Force JSON content type and prevent any HTML output
        $this->response->setHeader('Content-Type', 'application/json');

        // Register shutdown function to catch fatal errors
        register_shutdown_function(function() {
            $error = error_get_last();
            if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
                // Fatal error occurred, output JSON error
                header('Content-Type: application/json');
                echo json_encode([
                    'detail' => [],
                    'error' => 'Terjadi kesalahan sistem'
                ]);
                exit;
            }
        });

        try {
            $detailModel = new DetailPenjualanModel();
            $detail = $detailModel->where('riwayat_id', $id)->findAll();

            return $this->response->setJSON([
                'detail' => $detail
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error fetching detail penjualan: ' . $e->getMessage());

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'detail' => [],
                    'error' => 'Gagal memuat detail penjualan'
                ]);
        } catch (\Throwable $t) {
            log_message('error', 'Fatal error in detail penjualan: ' . $t->getMessage());

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'detail' => [],
                    'error' => 'Terjadi kesalahan sistem'
                ]);
        }
    }

    public function updateFieldKeranjang()
    {
        // Set JSON content type
        $this->response->setHeader('Content-Type', 'application/json');

        try {
            if (!$this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg' => 'Invalid request'
                ]);
            }

            $id    = $this->request->getPost('id');
            $field = $this->request->getPost('field');
            $value = $this->request->getPost('value');

            // Validate input
            if (empty($id) || empty($field)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg' => 'Data tidak lengkap'
                ]);
            }

            // Validate field name
            if (!in_array($field, ['qty', 'diskon'])) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg' => 'Field tidak valid'
                ]);
            }

            $value = (int) $value;

            $keranjangModel = new \App\Models\KeranjangPenjualanModel();
            
            // Find item with branch validation
            $item = $keranjangModel
                ->where('id', $id)
                ->where('branch_id', $this->currentBranchId())
                ->first();

            if (!$item) {
                log_message('error', "Keranjang item not found: id={$id}, branch=" . $this->currentBranchId());
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg' => 'Item tidak ditemukan atau tidak sesuai cabang'
                ]);
            }

            // Validate value ranges
            if ($field === 'qty' && $value < 1) $value = 1;
            if ($field === 'diskon' && $value < 0) $value = 0;

            // Calculate new subtotal
            $qty    = $field === 'qty' ? $value : (int)$item['qty'];
            $diskon = $field === 'diskon' ? $value : (int)$item['diskon'];
            $subtotal = ((float)$item['harga_jual'] * $qty) - $diskon;

            // Update the item
            $updated = $keranjangModel->update($id, [
                $field    => $value,
                'subtotal'=> $subtotal
            ]);

            if (!$updated) {
                log_message('error', "Failed to update keranjang item: id={$id}");
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg' => 'Gagal mengupdate data'
                ]);
            }

            return $this->response->setJSON([
                'status' => 'ok',
                'subtotal' => number_format($subtotal, 0, ',', '.'),
                'qty' => $qty,
                'diskon' => $diskon
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in updateFieldKeranjang: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => 'Terjadi kesalahan sistem'
            ]);
        }
    }

    public function verifikasi($id)
    {
        if (!hasPermission('verify_penjualan')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk verifikasi penjualan.');
        }

        if (!$this->canVerify()) {
            return redirect()->back()->with('error','Anda tidak berhak verifikasi penjualan.');
        }

        $riwayatModel = new RiwayatPenjualanModel();
        $detailModel = new DetailPenjualanModel();
        $barangModel = new BarangModel();
        $barangLog    = new BarangLogModel();

        $riwayat = $riwayatModel->find($id);
        if(!$riwayat) return redirect()->back()->with('error','Data tidak ditemukan');
        if($riwayat['verifikasi']==1) return redirect()->back()->with('warning','Sudah diverifikasi');

        $user     = session('user');
        $username = $user['username'] ?? 'unknown';
        $role     = $user['role'] ?? 'unknown';

        foreach($detailModel->where('riwayat_id',$id)->findAll() as $d){
            $barang = $barangModel->where('sku',$d['sku'])->where('branch_id', $riwayat['branch_id'])->first();
            if($barang){
                $stokAwal  = (int) $barang['stok'];
                $stokAkhir = $stokAwal - (int) $d['qty'];

                $barangModel->update($barang['id'], ['stok'=>$stokAkhir]);

                // insert log
                $barangLog->insert([
                    'barang_id'  => $barang['id'],
                    'aksi'       => 'verifikasi_penjualan',
                    'stok_awal'  => $stokAwal,
                    'stok_akhir' => $stokAkhir,
                    'user_id'    => $user['id'] ?? null,
                    'keterangan' => "Verifikasi penjualan #$id ($username/$role)",
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        if (!$this->canVerify() && $riwayat['branch_id'] != $user['branch_id']) {
            return redirect()->back()->with('error','Tidak punya hak verifikasi untuk cabang ini');
        }

        $riwayatModel->update($id, [
            'verifikasi'  => 1,
            'verified_by' => $user['username'] ?? null, // atau $user['id'] kalau pakai id
            'verified_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success','Transaksi berhasil diverifikasi');
    }

    public function hapusKeranjang($id){
        (new KeranjangPenjualanModel())->delete($id);
        return redirect()->to('/inventarisasi/penjualan')->with('success','Item keranjang dihapus');
    }

    public function hapusKeranjangSemua(){
        (new KeranjangPenjualanModel())->where('branch_id', $this->currentBranchId())->delete();
        return redirect()->to('/inventarisasi/penjualan')->with('success','Semua item keranjang dihapus');
    }

    public function bulkVerifikasi()
    {
        $ids = $this->request->getPost('ids');
        if (!$ids || !is_array($ids)) {
            return redirect()->back()->with('error', 'Tidak ada transaksi yang dipilih.');
        }

        $riwayatModel = new RiwayatPenjualanModel();
        $detailModel  = new DetailPenjualanModel();
        $barangModel  = new BarangModel();
        $barangLog   = new BarangLogModel();

        foreach ($ids as $id) {
            $riwayat = $riwayatModel->find($id);
            if (!$riwayat || $riwayat['verifikasi'] == 1) continue;
            if (!$this->canVerify() && $riwayat['branch_id'] != $user['branch_id']) continue;

            $user = session('user');
            $username = $user['username'] ?? 'unknown';
            $role     = $user['role'] ?? 'unknown';

            foreach ($detailModel->where('riwayat_id', $id)->findAll() as $d) {
                $barang = $barangModel->where('sku', $d['sku'])->where('branch_id', $riwayat['branch_id'])->first();
                if ($barang) {
                    $stokAwal = (int) $barang['stok'];
                    $stokAkhir = $stokAwal - (int) $d['qty'];
                    
                    $barangModel->update($barang['id'], [
                        'stok' => $stokAkhir
                    ]);

                    // insert log
                    $barangLog->insert([
                        'barang_id'  => $barang['id'],
                        'aksi'       => 'verifikasi_penjualan',
                        'stok_awal'  => $stokAwal,
                        'stok_akhir' => $stokAkhir,
                        'user_id'    => $user['id'] ?? null,
                        'keterangan' => "Bulk verifikasi penjualan #$id ($username/$role)",
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            $user = session('user');

            $riwayatModel->update($id, [
                'verifikasi'  => 1,
                'verified_by' => $user['username'] ?? null,
                'verified_at' => date('Y-m-d H:i:s')
            ]);
        }

        return redirect()->back()->with('success', 'Beberapa transaksi berhasil diverifikasi.');
    }

    public function hapusRiwayat($id) 
    {
        $riwayatModel = new RiwayatPenjualanModel();
        $detailModel = new DetailPenjualanModel();

        // Cek apakah riwayat ada dan masih pending
        $riwayat = $riwayatModel->find($id);
        if (!$riwayat) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        // Cek status verifikasi - hanya boleh hapus yang pending
        if ($riwayat['verifikasi'] == 1) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus transaksi yang sudah diverifikasi.');
        }

        // Mulai transaksi database
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Hapus detail terlebih dahulu
            $detailModel->where('riwayat_id', $id)->delete();
            
            // Kemudian hapus riwayat
            $riwayatModel->delete($id);

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->back()->with('error', 'Gagal menghapus riwayat penjualan.');
            }

            return redirect()->back()->with('success', 'Riwayat penjualan berhasil dihapus.');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function batalVerifikasi($id)
    {
        $user = session('user');
        if (!in_array($user['role'] ?? '', ['admin', 'owner'])) {
            return redirect()->back()->with('error', 'Tidak punya akses.');
        }

        $riwayatModel = new RiwayatPenjualanModel();
        $detailModel  = new DetailPenjualanModel();
        $barangModel  = new BarangModel();
        $barangLog   = new BarangLogModel();

        $riwayat = $riwayatModel->find($id);
        if (!$riwayat) return redirect()->back()->with('error', 'Data tidak ditemukan.');
        if ($riwayat['verifikasi'] == 0) return redirect()->back()->with('warning', 'Belum diverifikasi.');

        $user = session('user');
        $username = $user['username'] ?? 'unknown';
        $role     = $user['role'] ?? 'unknown';

        foreach ($detailModel->where('riwayat_id', $id)->findAll() as $d) {
            $barang = $barangModel->where('sku', $d['sku'])->where('branch_id', $riwayat['branch_id'])->first();
            if ($barang) {
                $stokAwal = (int) $barang['stok'];
                $stokAkhir = $stokAwal + (int) $d['qty'];

                $barangModel->update($barang['id'], [
                    'stok' => $stokAkhir
                ]);

                // insert log
                $barangLog->insert([
                    'barang_id'  => $barang['id'],
                    'aksi'       => 'batal_verifikasi_penjualan',
                    'stok_awal'  => $stokAwal,
                    'stok_akhir' => $stokAkhir,
                    'user_id'    => $user['id'] ?? null,
                    'keterangan' => "Batal verifikasi penjualan #$id ($username/$role)",
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        $riwayatModel->update($id, [
            'verifikasi'   => 0,
            'verified_by'  => null,
            'verified_at'  => null
        ]);

        return redirect()->back()->with('success', 'Verifikasi dibatalkan dan stok dikembalikan.');
    }

    public function batalkanSemuaVerifikasi()
    {
        $user = session('user');
        if (!in_array($user['role'] ?? '', ['admin', 'owner'])) {
            return redirect()->back()->with('error', 'Tidak punya akses.');
        }

        $riwayatModel = new RiwayatPenjualanModel();
        $detailModel  = new DetailPenjualanModel();
        $barangModel  = new BarangModel();
        $barangLog   = new BarangLogModel();

        // Ambil SEMUA transaksi yang sudah terverifikasi untuk branch saat ini
        $verifiedTransactions = $riwayatModel
            ->where('branch_id', $this->currentBranchId())
            ->where('verifikasi', 1)
            ->findAll();

        if (empty($verifiedTransactions)) {
            return redirect()->back()->with('warning', 'Tidak ada transaksi terverifikasi untuk dibatalkan.');
        }

        $username = $user['username'] ?? 'unknown';
        $role     = $user['role'] ?? 'unknown';
        $successCount = 0;

        foreach ($verifiedTransactions as $riwayat) {
            $id = $riwayat['id'];

            // Kembalikan stok untuk setiap item
            foreach ($detailModel->where('riwayat_id', $id)->findAll() as $d) {
                $barang = $barangModel->where('sku', $d['sku'])->where('branch_id', $riwayat['branch_id'])->first();
                if ($barang) {
                    $stokAwal = (int) $barang['stok'];
                    $stokAkhir = $stokAwal + (int) $d['qty'];

                    $barangModel->update($barang['id'], [
                        'stok' => $stokAkhir
                    ]);

                    // insert log
                    $barangLog->insert([
                        'barang_id'  => $barang['id'],
                        'aksi'       => 'batal_verifikasi_keseluruhan',
                        'stok_awal'  => $stokAwal,
                        'stok_akhir' => $stokAkhir,
                        'user_id'    => $user['id'] ?? null,
                        'keterangan' => "Batal verifikasi keseluruhan - penjualan #$id ($username/$role)",
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            // Ubah status menjadi pending (bisa diverifikasi lagi)
            $riwayatModel->update($id, [
                'verifikasi'   => 0,
                'verified_by'  => null,
                'verified_at'  => null
            ]);

            $successCount++;
        }

        return redirect()->back()->with('success', "$successCount transaksi berhasil dibatalkan verifikasinya. Stok telah dikembalikan dan bisa diverifikasi ulang.");
    }

    public function verifikasiSemuaPending()
    {
        if (!hasPermission('verify_penjualan')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk verifikasi penjualan.');
        }

        if (!$this->canVerify()) {
            return redirect()->back()->with('error', 'Anda tidak berhak verifikasi penjualan.');
        }

        $riwayatModel = new RiwayatPenjualanModel();
        $detailModel  = new DetailPenjualanModel();
        $barangModel  = new BarangModel();
        $barangLog   = new BarangLogModel();

        // Ambil semua transaksi pending untuk branch saat ini
        $pendingTransactions = $riwayatModel
            ->where('branch_id', $this->currentBranchId())
            ->where('verifikasi', 0)
            ->findAll();

        if (empty($pendingTransactions)) {
            return redirect()->back()->with('warning', 'Tidak ada transaksi pending untuk diverifikasi.');
        }

        $user = session('user');
        $username = $user['username'] ?? 'unknown';
        $role     = $user['role'] ?? 'unknown';
        $successCount = 0;

        foreach ($pendingTransactions as $riwayat) {
            $id = $riwayat['id'];

            // Kurangi stok untuk setiap item
            foreach ($detailModel->where('riwayat_id', $id)->findAll() as $d) {
                $barang = $barangModel->where('sku', $d['sku'])->where('branch_id', $riwayat['branch_id'])->first();
                if ($barang) {
                    $stokAwal = (int) $barang['stok'];
                    $stokAkhir = $stokAwal - (int) $d['qty'];

                    $barangModel->update($barang['id'], [
                        'stok' => $stokAkhir
                    ]);

                    // insert log
                    $barangLog->insert([
                        'barang_id'  => $barang['id'],
                        'aksi'       => 'verifikasi_semua_pending',
                        'stok_awal'  => $stokAwal,
                        'stok_akhir' => $stokAkhir,
                        'user_id'    => $user['id'] ?? null,
                        'keterangan' => "Verifikasi semua pending - penjualan #$id ($username/$role)",
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            // Update status menjadi terverifikasi
            $riwayatModel->update($id, [
                'verifikasi'  => 1,
                'verified_by' => $username,
                'verified_at' => date('Y-m-d H:i:s')
            ]);

            $successCount++;
        }

        return redirect()->back()->with('success', "$successCount transaksi pending berhasil diverifikasi.");
    }

    public function sinkronWoo()
    {
        $tanggal = $this->request->getPost('tanggal');
        $dateStart = $tanggal . 'T00:00:00';
        $dateEnd   = $tanggal . 'T23:59:59';
        $client    = \Config\Services::curlrequest();

        $params = [
            'consumer_key'    => 'ck_9a8f2d9f3ca00b77aed966e3a6d84a7b68bb27fb',
            'consumer_secret' => 'cs_e5b6ec67b14c8c5016b74c9bccb6810662fa0d3a',
            'after'           => $dateStart,
            'before'          => $dateEnd,
            'per_page'        => 100
        ];

        $response   = $client->request('GET','https://casandraonline.com/wp-json/wc/v3/orders',['query'=>$params]);
        $orderList  = json_decode($response->getBody(), true);

        $orders = [];
        foreach ($orderList as $summary) {
            // Allow total 0 for 100% discount orders
            if (strtolower($summary['status']) !== 'completed') continue;

            $orderId = $summary['id'];
            $detailResponse = $client->request('GET','https://casandraonline.com/wp-json/wc/v3/orders/' . $orderId,[
                'query'=>[
                    'consumer_key'    => 'ck_9a8f2d9f3ca00b77aed966e3a6d84a7b68bb27fb',
                    'consumer_secret' => 'cs_e5b6ec67b14c8c5016b74c9bccb6810662fa0d3a'
                ]
            ]);
            $detail = json_decode($detailResponse->getBody(), true);
            $orders[] = $detail;
        }

        // render partial view untuk modal
        $html = view('inventarisasi/penjualan/_preview_woo', [
            'orders'  => $orders,
            'tanggal' => $tanggal
        ]);

        return $this->response->setJSON(['html' => $html]);
    }

    public function masukSemuaWoo()
    {
        $tanggal = $this->request->getGet('tanggal');
        $keranjangModel = new KeranjangPenjualanModel();
        $riwayatModel   = new RiwayatPenjualanModel();
        $barangModel    = new BarangModel();
        $client         = \Config\Services::curlrequest();

        $params = [
            'consumer_key'=>'ck_9a8f2d9f3ca00b77aed966e3a6d84a7b68bb27fb',
            'consumer_secret'=>'cs_e5b6ec67b14c8c5016b74c9bccb6810662fa0d3a',
            'after'=>$tanggal.'T00:00:00',
            'before'=>$tanggal.'T23:59:59',
            'per_page'=>100
        ];

        $response = $client->request('GET','https://casandraonline.com/wp-json/wc/v3/orders/',['query'=>$params]);
        $orders = json_decode($response->getBody(),true);

        $skippedOrders = [];
        $insertedCount = 0;

        foreach ($orders as $order){
            // Allow total 0 for 100% discount orders
            if(strtolower($order['status'])!=='completed') continue;
            $orderId = $order['id'];

            $existing = $riwayatModel
            ->where('order_id', $orderId)
            ->where('sumber', 'WooCommerce')
            ->where('branch_id', $this->currentBranchId())
            ->first();

        if ($existing) {
            if ($existing['verifikasi'] == 1) {
                // Sudah diverifikasi → lewati
                $skippedOrders[] = $orderId;
                continue;
            } else {
                // Masih pending → hapus isi keranjang lama untuk order ini
                $keranjangModel->where('order_id', $orderId)
                            ->where('branch_id', $this->currentBranchId())
                            ->delete();
            }
        }

            foreach($order['line_items'] as $item){
                $sku = $item['sku'] ?? '';
                $nama = $item['name'] ?? '';
                $qty = $item['quantity'] ?? 0;
                
                // Harga asli (sebelum diskon) dari subtotal / qty
                $subtotalBeforeDiscount = (float)($item['subtotal'] ?? 0);
                $hargaAsli = $qty > 0 ? ($subtotalBeforeDiscount / $qty) : 0;
                
                // Subtotal akhir (setelah diskon) dari total
                $subtotalAfterDiscount = (float)($item['total'] ?? 0);
                
                // Hitung diskon total untuk item ini
                $diskonTotal = $subtotalBeforeDiscount - $subtotalAfterDiscount;

                if(!$keranjangModel->where('order_id',$orderId)->where('sku',$sku)->first()){
                    $keranjangModel->insert([
                        'tanggal'=> $tanggal . ' ' . date('H:i:s'),
                        'sumber'=>'WooCommerce',
                        'order_id'=>$orderId,
                        'sku'=>$sku,
                        'nama_barang'=>$nama,
                        'harga_jual'=>$hargaAsli, // Harga SEBELUM diskon
                        'qty'=>$qty,
                        'diskon'=>$diskonTotal, // Diskon total item
                        'subtotal'=>$subtotalAfterDiscount, // Subtotal SETELAH diskon
                        'branch_id' => $this->currentBranchId(),
                    ]);
                    $insertedCount++;
                }
            }
        }

        $message = $insertedCount > 0 ? "$insertedCount item berhasil dimasukkan ke keranjang." : "Tidak ada item baru untuk dimasukkan.";
        if(!empty($skippedOrders)){
            $message .= "<br>Order berikut sudah ada di riwayat dan dilewati: ".implode(', ', $skippedOrders);
        }

        session()->setFlashdata('swal', $message);
        return redirect()->to('/inventarisasi/penjualan');
    }
}
