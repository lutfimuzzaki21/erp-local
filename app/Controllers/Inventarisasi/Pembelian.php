<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\BarangLogModel;
use App\Models\SupplierModel;
use App\Models\WarnaModel;
use App\Models\PembelianModel;
use App\Models\PembelianDetailModel;
use App\Models\KategoriModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class Pembelian extends BaseController
{
    protected $barang;
    protected $supplier;
    protected $warna;
    protected $pembelian;
    protected $detail;
    protected $barangLog;

    public function __construct()
    {
        $this->barang     = new BarangModel();
        $this->supplier   = new SupplierModel();
        $this->warna      = new WarnaModel();
        $this->pembelian  = new PembelianModel();
        $this->detail     = new PembelianDetailModel();
        $this->barangLog  = new BarangLogModel();
    }

    /** Ambil branch aktif: owner/admin pilih via session('branch_filter'), 
     *  user cabang pakai session('user.branch_id') */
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
        if (!hasPermission('view_pembelian')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $branchId = $this->currentBranchId();
        if (!$branchId) {
            return redirect()->to('/inventarisasi/barang')
                ->with('warning', 'Silakan pilih cabang terlebih dahulu (branch filter).');
        }

        $noFaktur = $this->pembelian->generateNoFaktur($branchId);
        $perPage = 10;

        // 🔹 Ambil filter dari GET
        $filter = [
            'tanggal_awal' => $this->request->getGet('tanggal_awal'),
            'tanggal_akhir'=> $this->request->getGet('tanggal_akhir'),
            'supplier_id'  => $this->request->getGet('supplier_id'),
            'status'       => $this->request->getGet('status'),
            'keyword'      => $this->request->getGet('keyword'),
        ];

        // 🔹 Bangun query
        $builder = $this->pembelian->where('branch_id', $branchId);

        if (!empty($filter['tanggal_awal'])) {
            $builder->where('tanggal >=', $filter['tanggal_awal']);
        }
        if (!empty($filter['tanggal_akhir'])) {
            $builder->where('tanggal <=', $filter['tanggal_akhir']);
        }
        if (!empty($filter['supplier_id'])) {
            $builder->whereIn('id', function($builder2) use ($filter) {
                $builder2->select('pembelian_id')
                        ->from('pembelian_detail')
                        ->where('supplier_id', $filter['supplier_id']);
            });
        }
        if (!empty($filter['status'])) {
            $builder->where('status_verifikasi', $filter['status']);
        }
        if (!empty($filter['keyword'])) {
            $builder->groupStart()
                ->like('no_faktur', $filter['keyword'])
                ->orLike('catatan', $filter['keyword'])
                ->groupEnd();
        }

        $rows = $builder->orderBy('tanggal', 'DESC')
                        ->paginate($perPage, 'pembelian');

        $listPembelian = [];
        foreach ($rows as $row) {
            $detail = $this->detail
                ->select('
                    pembelian_detail.id,
                    pembelian_detail.sku,
                    pembelian_detail.sku_supplier,
                    pembelian_detail.nama_barang,
                    pembelian_detail.harga_beli,
                    pembelian_detail.harga_jual,
                    pembelian_detail.qty,
                    pembelian_detail.subtotal,
                    pembelian_detail.jenis_pembelian,
                    s.nama as supplier_nama,
                    b.nama as barang_nama,
                    COALESCE(pembelian_detail.harga_jual, b.harga_jual, 0) as harga_jual
                ')
                ->join('supplier s', 's.id = pembelian_detail.supplier_id', 'left')
                ->join('barang b', 'b.id = pembelian_detail.barang_id', 'left')
                ->where('pembelian_detail.pembelian_id', $row['id'])
                ->findAll();

            $row['detail'] = $detail;
            $row['total']  = array_sum(array_column($detail, 'subtotal'));
            // Calculate total harga beli and total harga jual
            $totalHargaBeli = 0;
            $totalHargaJual = 0;
            foreach ($detail as $item) {
                $totalHargaBeli += $item['harga_beli'] * $item['qty'];
                $totalHargaJual += ($item['harga_jual'] ?? 0) * $item['qty'];
            }
            $row['total_harga_beli'] = $totalHargaBeli;
            $row['total_harga_jual'] = $totalHargaJual;
            $row['total_harga_beli'] = $totalHargaBeli;
            $row['total_harga_jual'] = $totalHargaJual;
            $listPembelian[] = $row;
        }

        return view('inventarisasi/pembelian/index', [
            'title'      => 'Transaksi Pembelian',
            'supplier'   => $this->supplier->findAll(),
            'no_faktur'  => $noFaktur,
            'pembelian'  => $listPembelian, // pakai array baru
            'pager'      => $this->pembelian->pager,
            'canVerify'  => $this->canVerify(),
            'filter'     => $filter,
        ]);
    }

    /** Simpan pembelian (status pending, stok tidak berubah) */
    public function simpan()
    {
        log_message('debug', 'POST barang_id: '.json_encode($this->request->getPost('barang_id')));
        log_message('debug', 'POST harga_beli: '.json_encode($this->request->getPost('harga_beli')));
        log_message('debug', 'POST qty: '.json_encode($this->request->getPost('qty')));

        $branchId = $this->currentBranchId();
        if (!$branchId) {
            return redirect()->back()->with('error', 'Pilih cabang dulu.');
        }

        $noFaktur = $this->request->getPost('no_faktur') ?: $this->pembelian->generateNoFaktur($branchId);
        $tanggal  = $this->request->getPost('tanggal') ?: date('Y-m-d');

        $barangIdArr   = $this->request->getPost('barang_id') ?? [];
        $hargaBeliArr  = $this->request->getPost('harga_beli') ?? [];
        $hargaJualArr  = $this->request->getPost('harga_jual') ?? [];
        $qtyArr        = $this->request->getPost('qty') ?? [];
        $jenisArr      = $this->request->getPost('jenis_pembelian') ?? [];
        $catatan       = $this->request->getPost('catatan');

        if (empty($barangIdArr)) {
            return redirect()->back()->with('warning','Tidak ada item.');
        }

        $userId   = session('user.id') ?? null;
        $username = session('username') ?? 'system';

        // header
        $this->pembelian->insert([
            'branch_id'         => $branchId,
            'no_faktur'         => $noFaktur,
            'tanggal'           => $tanggal,
            'total'             => 0, // dihitung setelah detail
            'status_verifikasi' => 'pending',
            'catatan'           => $catatan,
            'created_by'        => $userId,
            'created_at'        => date('Y-m-d H:i:s'),
        ]);
        $pembelianId = $this->pembelian->getInsertID(); // ambil ID terakhir

        $grandTotal = 0;

        // loop detail
        foreach ($barangIdArr as $i => $barangId) {
            if (!$barangId) continue; // skip jika kosong

            $barang = $this->barang->find($barangId);
            if (!$barang) continue;

            $harga   = max(0, (int)($hargaBeliArr[$i] ?? 0));
            $hargaJual = max(0, (int)($hargaJualArr[$i] ?? 0));
            $qty     = max(0, (int)($qtyArr[$i] ?? 0));
            $jenis   = $jenisArr[$i] ?? 'restok';
            $subtotal= $harga * $qty;

            if ($qty === 0) continue; // skip jika qty nol

            $this->detail->insert([
                'pembelian_id'    => $pembelianId,
                'barang_id'       => $barang['id'],
                'supplier_id'     => $barang['supplier_id'] ?? null,
                'sku'             => $barang['sku'] ?? null,
                'sku_supplier'    => $barang['sku_supplier'] ?? null,
                'nama_barang'     => $barang['nama'] ?? null,
                'harga_beli'      => $harga,
                'harga_jual'      => $hargaJual,
                'qty'             => $qty,
                'subtotal'        => $subtotal,
                'jenis_pembelian' => $jenis,
                'msku'            => $barang['msku'] ?? null,
                'created_at'      => date('Y-m-d H:i:s'),
            ]);

            $grandTotal += $subtotal;

            // Jika barang baru & bukan master, tambahkan baris master otomatis (qty 0)
            if ($jenis === 'barang_baru' && ($barang['jenis_barang'] ?? '') !== 'master') {
                $barangMaster = $this->barang
                    ->where('msku', $barang['msku'])
                    ->where('jenis_barang', 'master')
                    ->first();

                if ($barangMaster) {
                    // Only insert a single master_auto row per MSKU per pembelian
                    $existingMaster = $this->detail
                        ->where('pembelian_id', $pembelianId)
                        ->where('jenis_pembelian', 'barang_master_auto')
                        ->where('msku', $barang['msku'])
                        ->first();

                    if (!$existingMaster) {
                        $this->detail->insert([
                            'pembelian_id'    => $pembelianId,
                            'barang_id'       => $barangMaster['id'],
                            'supplier_id'     => $barangMaster['supplier_id'] ?? null,
                            'sku'             => $barangMaster['sku'] ?? null,
                            'sku_supplier'    => $barangMaster['sku_supplier'] ?? null,
                            'nama_barang'     => $barangMaster['nama'] ?? null,
                            'harga_beli'      => 0,
                            'harga_jual'      => $barangMaster['harga_jual'] ?? 0,
                            'qty'             => 0,
                            'subtotal'        => 0,
                            'jenis_pembelian' => 'barang_master_auto',
                            'msku'            => $barang['msku'] ?? null,
                            'created_at'      => date('Y-m-d H:i:s'),
                        ]);
                    } else {
                        log_message('info', "Master row for MSKU {$barang['msku']} already exists in pembelian {$pembelianId}, skipping auto-insert");
                    }
                }
            }

        }

        // update total
        $this->pembelian->update($pembelianId, ['total' => $grandTotal]);

        return redirect()->to('/inventarisasi/pembelian')->with('success', 'Pembelian disimpan (pending) & menunggu verifikasi.');
    }

    /** Verifikasi satu pembelian -> update stok + log */
    public function verifikasi($id)
    {
        // Check permission first - verify_pembelian or approve_pembelian
        if (!hasPermission('verify_pembelian') && !hasPermission('approve_pembelian')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk verifikasi pembelian.');
        }

        $p = $this->pembelian->find($id);
        if (!$p) {
            return redirect()->back()->with('error','Pembelian tidak ditemukan.');
        }
        if ($p['status_verifikasi'] === 'disetujui') {
            return redirect()->back()->with('info','Sudah diverifikasi.');
        }

        $details  = $this->detail->where('pembelian_id', $id)->findAll();
        $user     = session('user');
        $username = $user['username'] ?? 'unknown';
        $role     = $user['role'] ?? 'unknown';

        foreach ($details as $d) {
            if (!in_array($d['jenis_pembelian'], ['restok','barang_baru'], true)) {
                continue; // master_auto tidak ubah stok
            }
            $barang = $this->barang->find($d['barang_id']);
            if (!$barang) continue;

            $stokAwal  = (int)($barang['stok'] ?? 0);
            $stokAkhir = $stokAwal + (int)$d['qty'];

            // update stok
            $this->barang->update($barang['id'], [
                'stok'          => $stokAkhir,
                'harga_beli'    => $d['harga_beli'],
                'harga_jual'    => $d['harga_jual'] ?? $barang['harga_jual'], // Update harga_jual if provided
            ]);

            // log
            $this->barangLog->insert([
                'barang_id'  => $barang['id'],
                'aksi'       => 'verifikasi_pembelian',
                'stok_awal'  => $stokAwal,
                'stok_akhir' => $stokAkhir,
                'user_id'    => $user['id'] ?? null,
                'keterangan' => 'Verifikasi pembelian #'.$id.' ('.$username.'/'.$role.')',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $this->pembelian->update($id, [
            'status_verifikasi' => 'disetujui',
            'verified_by'       => $username.' ('.$role.')',
            'verified_at'       => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/inventarisasi/pembelian')->with('success','Pembelian terverifikasi & stok telah ditambahkan.');
    }

    /** Tolak pembelian (stok tetap) */
    public function tolak($id)
    {
        // Check permission - verify_pembelian or approve_pembelian
        if (!hasPermission('verify_pembelian') && !hasPermission('approve_pembelian')) {
            return redirect()->back()->with('error','Anda tidak memiliki akses untuk menolak pembelian.');
        }

        $p = $this->pembelian->find($id);
        if (!$p) return redirect()->back()->with('error','Pembelian tidak ditemukan.');

        $this->pembelian->update($id, [
            'status_verifikasi' => 'ditolak',
            'verified_by'       => (session('username') ?? 'unknown').' ('.(session('role') ?? 'unknown').')',
            'verified_at'       => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/inventarisasi/pembelian')->with('success','Pembelian ditolak.');
    }

    /** Verifikasi bulk */
    public function verifikasiBulk()
    {
        // Check permission - verify_pembelian or approve_pembelian
        if (!hasPermission('verify_pembelian') && !hasPermission('approve_pembelian')) {
            return redirect()->back()->with('error','Anda tidak memiliki akses untuk verifikasi pembelian.');
        }

        $ids = $this->request->getPost('pembelian_ids') ?? [];
        if (!$ids) return redirect()->back()->with('warning','Tidak ada data dipilih.');

        foreach ($ids as $id) {
            // panggil ulang fungsi verifikasi per id
            $this->verifikasi($id);
        }
        return redirect()->to('/inventarisasi/pembelian')->with('success','Pembelian terpilih berhasil diverifikasi.');
    }

    /** Hapus pembelian.
     *  - Jika sudah diverifikasi, stok akan DIKURANGI kembali.
     */
    public function delete($id)
    {
        if (!hasPermission('delete_pembelian')) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Anda tidak memiliki akses untuk menghapus pembelian.']);
            }
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus pembelian.');
        }

        $p = $this->pembelian->find($id);
        if (!$p) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Data tidak ditemukan.']);
            }
            return redirect()->back()->with('error','Data tidak ditemukan.');
        }

        if ($p['status_verifikasi'] === 'disetujui') {
            $details = $this->detail->where('pembelian_id', $id)->findAll();
            foreach ($details as $d) {
                if (!in_array($d['jenis_pembelian'], ['restok','barang_baru'], true)) continue;
                $barang = $this->barang->find($d['barang_id']);
                if (!$barang) continue;

                $stokAwal  = (int)($barang['stok'] ?? 0);
                $stokAkhir = max(0, $stokAwal - (int)$d['qty']);

                $this->barang->update($barang['id'], ['stok' => $stokAkhir]);

                $this->barangLog->insert([
                    'barang_id'  => $barang['id'],
                    'aksi'       => 'revert_verifikasi_pembelian',
                    'stok_awal'  => $stokAwal,
                    'stok_akhir' => $stokAkhir,
                    'user_id'    => session('user.id') ?? null,
                    'keterangan' => 'Hapus pembelian #'.$id.' (revert stok)',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // hapus detail & header
        $this->detail->where('pembelian_id', $id)->delete();
        $this->pembelian->delete($id);

        // Check if AJAX request
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true, 'message' => 'Pembelian berhasil dihapus']);
        }

        return redirect()->to('/inventarisasi/pembelian')->with('success','Pembelian dihapus.');
    }

    /** Hapus detail item barang dari pembelian */
    public function deleteDetail()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        if (!hasPermission('delete_pembelian')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Anda tidak memiliki akses untuk menghapus item pembelian']);
        }

        $json = $this->request->getJSON(true);
        $detailId = $json['detail_id'] ?? null;
        $pembelianId = $json['pembelian_id'] ?? null;
        $barangId = $json['barang_id'] ?? null;
        $qty = $json['qty'] ?? 0;
        $jenisPembelian = $json['jenis_pembelian'] ?? '';
        $statusVerifikasi = $json['status_verifikasi'] ?? 'pending';

        if (!$detailId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Detail ID tidak ditemukan']);
        }

        // Get detail data
        $detail = $this->detail->find($detailId);
        if (!$detail) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data detail tidak ditemukan']);
        }

        $stokDisesuaikan = false;

        // Jika pembelian sudah diverifikasi dan jenis pembelian adalah restok/barang_baru, kurangi stok
        if ($statusVerifikasi === 'disetujui' && in_array($jenisPembelian, ['restok', 'barang_baru']) && $barangId) {
            $barang = $this->barang->find($barangId);
            if ($barang) {
                $stokAwal = (int)($barang['stok'] ?? 0);
                $stokAkhir = max(0, $stokAwal - (int)$qty);

                // Update stok barang
                $this->barang->update($barangId, ['stok' => $stokAkhir]);
                $stokDisesuaikan = true;

                // Log perubahan stok
                $this->barangLog->insert([
                    'barang_id'  => $barangId,
                    'aksi'       => 'hapus_item_pembelian',
                    'stok_awal'  => $stokAwal,
                    'stok_akhir' => $stokAkhir,
                    'user_id'    => session('user.id') ?? null,
                    'keterangan' => 'Hapus item dari pembelian #' . $pembelianId . ' (qty: ' . $qty . ', status: ' . $statusVerifikasi . ')',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        } else if ($barangId) {
            // Untuk pending atau jenis lain, tetap log tapi tanpa update stok
            $this->barangLog->insert([
                'barang_id'  => $barangId,
                'aksi'       => 'hapus_item_pembelian_pending',
                'stok_awal'  => 0,
                'stok_akhir' => 0,
                'user_id'    => session('user.id') ?? null,
                'keterangan' => 'Hapus item dari pembelian #' . $pembelianId . ' (qty: ' . $qty . ', status: ' . $statusVerifikasi . ', jenis: ' . $jenisPembelian . ') - tidak mempengaruhi stok',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        // Hapus detail
        $this->detail->delete($detailId);

        return $this->response->setJSON([
            'success' => true, 
            'message' => 'Item berhasil dihapus' . ($stokDisesuaikan ? ' dan stok telah disesuaikan' : '')
        ]);
    }

        /** Ambil detail pembelian via AJAX */
    public function detail($id)
    {
        // Debug log: record invocation to help diagnose "Gagal memuat data"
        log_message('info', "Pembelian::detail called - id: {$id}, method: " . $this->request->getMethod() . ", user: " . (session('user.id') ?? 'guest'));

        try {
            $detail = $this->detail
            ->select('
                pembelian_detail.id,
                pembelian_detail.barang_id,
                pembelian_detail.sku,
                pembelian_detail.sku_supplier,
                pembelian_detail.nama_barang,
                pembelian_detail.harga_beli,
                pembelian_detail.harga_jual,
                pembelian_detail.qty,
                pembelian_detail.subtotal,
                pembelian_detail.jenis_pembelian,
                s.nama as supplier_nama,
                b.nama as barang_nama,
                COALESCE(pembelian_detail.harga_jual, b.harga_jual, 0) as harga_jual
            ')
            ->join('supplier s', 's.id = pembelian_detail.supplier_id', 'left')
            ->join('barang b', 'b.id = pembelian_detail.barang_id', 'left')
            ->where('pembelian_detail.pembelian_id', $id)
            ->findAll();
            $total = array_sum(array_column($detail, 'subtotal'));
            $totalHargaBeli = 0;
            $totalHargaJual = 0;
            foreach ($detail as $item) {
                $totalHargaBeli += ($item['harga_beli'] ?? 0) * $item['qty'];
                $totalHargaJual += ($item['harga_jual'] ?? 0) * $item['qty'];
            }

            return $this->response->setJSON([
                'detail' => $detail,
                'total'  => $total,
                'total_harga_beli' => $totalHargaBeli,
                'total_harga_jual' => $totalHargaJual
            ]);
        } catch (\Throwable $e) {
            // Log full exception to help debugging
            log_message('error', 'Error in Pembelian::detail id=' . $id . ' - ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'detail' => [],
                'total' => 0,
                'total_harga_beli' => 0,
                'total_harga_jual' => 0,
                'error' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }

    /** Update harga beli detail - hanya untuk admin/owner pada status pending */
    public function updateHargaBeli()
    {
        // Check authorization
        $role = session('role') ?: (session('user.role') ?? '');
        if (!in_array(strtolower((string)$role), ['owner', 'admin'], true)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengubah harga'
            ]);
        }

        $json = $this->request->getJSON(true);
        $detailId = $json['detail_id'] ?? null;
        $hargaBeli = $json['harga_beli'] ?? null;

        if (!$detailId || !is_numeric($hargaBeli)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak valid'
            ]);
        }

        // Get detail and check if pembelian is still pending
        // Note: pembelian table stores status in 'status_verifikasi'
        $detail = $this->detail
            ->select('pembelian_detail.*, pembelian.status_verifikasi as status')
            ->join('pembelian', 'pembelian.id = pembelian_detail.pembelian_id')
            ->where('pembelian_detail.id', $detailId)
            ->first();

        if (!$detail) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Detail pembelian tidak ditemukan'
            ]);
        }

        // Allow edits for pending and already verified purchases (owner/admin can adjust historical prices)
        if (!in_array($detail['status'], ['pending', 'disetujui'], true)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Hanya pembelian dengan status pending atau disetujui yang bisa diubah'
            ]);
        }

        // Update harga_beli and subtotal
        $qty = $detail['qty'];
        $newSubtotal = $hargaBeli * $qty;

        $updated = $this->detail->update($detailId, [
            'harga_beli' => $hargaBeli,
            'subtotal' => $newSubtotal
        ]);

        if ($updated) {
            // Log activity
            $user = session('user.nama') ?? session('nama') ?? 'System';
            log_message('info', "Harga beli updated by {$user}: Detail ID {$detailId}, New Price: {$hargaBeli}");

            // Insert into barang_log so history/riwayat mencatat perubahan harga beli
            try {
                $oldHarga = $detail['harga_beli'] ?? 0;
                $this->barangLog->insert([
                    'barang_id'  => $detail['barang_id'] ?? null,
                    'aksi'       => 'update_harga_beli',
                    'stok_awal'  => null,
                    'stok_akhir' => null,
                    'user_id'    => session('user.id') ?? null,
                    'keterangan' => "Update harga beli detail #{$detailId}: Rp " . number_format($oldHarga,0,',','.') . " -> Rp " . number_format($hargaBeli,0,',','.')
                ]);
            } catch (\Exception $e) {
                // Non-fatal: log the error but continue
                log_message('error', 'Failed to insert barang_log for harga update: ' . $e->getMessage());
            }

            // Recalculate pembelian total to reflect edited subtotal
            try {
                if (!empty($detail['pembelian_id'])) {
                    $totalDetails = $this->detail->where('pembelian_id', $detail['pembelian_id'])->findAll();
                    $grandTotal = array_sum(array_column($totalDetails, 'subtotal'));
                    $this->pembelian->update($detail['pembelian_id'], ['total' => $grandTotal]);
                }
            } catch (\Exception $e) {
                log_message('error', 'Failed to recalculate pembelian total after harga update: ' . $e->getMessage());
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Harga beli berhasil diperbarui',
                'new_subtotal' => $newSubtotal
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal memperbarui harga beli'
            ]);
        }
    }

    /** Update multiple fields of a pembelian_detail (requires permission based on status) */
    public function updateDetail()
    {
        $json = $this->request->getJSON(true);
        $detailId = $json['detail_id'] ?? null;
        $nama = $json['nama_barang'] ?? null;
        $hargaBeli = isset($json['harga_beli']) ? (int)$json['harga_beli'] : null;
        $hargaJual = isset($json['harga_jual']) ? (int)$json['harga_jual'] : null;
        $qty = isset($json['qty']) ? (int)$json['qty'] : null;

        if (!$detailId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak lengkap']);
        }

        // Fetch detail with pembelian status
        $detail = $this->detail
            ->select('pembelian_detail.*, pembelian.status_verifikasi as status')
            ->join('pembelian', 'pembelian.id = pembelian_detail.pembelian_id')
            ->where('pembelian_detail.id', $detailId)
            ->first();

        if (!$detail) {
            return $this->response->setJSON(['success' => false, 'message' => 'Detail tidak ditemukan']);
        }

        // Check permission based on status
        if ($detail['status'] === 'pending') {
            // Edit pembelian pending: butuh permission edit_pembelian
            if (!hasPermission('edit_pembelian')) {
                return $this->response->setJSON(['success' => false, 'message' => 'Anda tidak memiliki akses untuk mengedit pembelian pending']);
            }
        } elseif ($detail['status'] === 'disetujui') {
            // Edit pembelian terverifikasi: butuh permission edit_pembelian_verified (lebih sensitif!)
            if (!hasPermission('edit_pembelian_verified')) {
                return $this->response->setJSON(['success' => false, 'message' => 'Anda tidak memiliki akses untuk mengedit pembelian yang sudah diverifikasi']);
            }
        } else {
            // Status ditolak tidak bisa diedit
            return $this->response->setJSON(['success' => false, 'message' => 'Pembelian dengan status ' . $detail['status'] . ' tidak bisa diedit']);
        }

        // Prepare update payload
        $update = [];
        if ($nama !== null) $update['nama_barang'] = $nama;
        if ($hargaBeli !== null) $update['harga_beli'] = $hargaBeli;
        if ($hargaJual !== null) $update['harga_jual'] = $hargaJual;
        if ($qty !== null) $update['qty'] = $qty;

        if (isset($update['harga_beli']) || isset($update['qty'])) {
            $hb = $update['harga_beli'] ?? $detail['harga_beli'] ?? 0;
            $q = $update['qty'] ?? $detail['qty'] ?? 0;
            $update['subtotal'] = $hb * $q;
        }

        if (empty($update)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tidak ada perubahan']);
        }

        $oldValues = $detail;
        $ok = $this->detail->update($detailId, $update);
        if ($ok) {
            $userId = session('user.id') ?? null;
            $barangId = $oldValues['barang_id'] ?? null;
            
            // Check if pembelian is already verified (disetujui)
            $isVerified = ($detail['status'] === 'disetujui');
            
            // If verified and qty/harga changed, update barang data and log
            if ($isVerified && $barangId) {
                $barang = $this->barang->find($barangId);
                
                if ($barang) {
                    $barangUpdates = [];
                    $oldQty = (int)($oldValues['qty'] ?? 0);
                    $newQty = isset($update['qty']) ? (int)$update['qty'] : $oldQty;
                    $qtyDiff = $newQty - $oldQty;
                    
                    // Update stok if qty changed
                    if ($qtyDiff !== 0) {
                        $oldStok = (int)($barang['stok'] ?? 0);
                        $newStok = $oldStok + $qtyDiff;
                        $barangUpdates['stok'] = max(0, $newStok); // Prevent negative stock
                        
                        // Log stok change
                        try {
                            $this->barangLog->insert([
                                'barang_id' => $barangId,
                                'aksi' => 'edit_pembelian_verified',
                                'stok_awal' => $oldStok,
                                'stok_akhir' => $newStok,
                                'qty_perubahan' => $qtyDiff,
                                'user_id' => $userId,
                                'keterangan' => 'Edit pembelian #' . ($detail['pembelian_id'] ?? '') . ' yang sudah diverifikasi - Qty: ' . $oldQty . ' → ' . $newQty . ' (selisih: ' . ($qtyDiff > 0 ? '+' : '') . $qtyDiff . ')',
                                'created_at' => date('Y-m-d H:i:s')
                            ]);
                        } catch (\Exception $e) {
                            log_message('error', 'Failed to insert barang_log for qty change: ' . $e->getMessage());
                        }
                    }
                    
                    // Update harga_beli if changed
                    if (isset($update['harga_beli']) && $update['harga_beli'] != $oldValues['harga_beli']) {
                        $barangUpdates['harga_beli'] = $update['harga_beli'];
                    }
                    
                    // Update harga_jual if changed
                    if (isset($update['harga_jual']) && $update['harga_jual'] != $oldValues['harga_jual']) {
                        $barangUpdates['harga_jual'] = $update['harga_jual'];
                    }
                    
                    // Apply barang updates
                    if (!empty($barangUpdates)) {
                        $this->barang->update($barangId, $barangUpdates);
                        
                        // Log price changes if any
                        if (isset($barangUpdates['harga_beli']) || isset($barangUpdates['harga_jual'])) {
                            try {
                                $priceLog = 'Edit harga dari pembelian #' . ($detail['pembelian_id'] ?? '') . ' - ';
                                if (isset($barangUpdates['harga_beli'])) {
                                    $priceLog .= 'Harga Beli: ' . number_format($oldValues['harga_beli'] ?? 0) . ' → ' . number_format($update['harga_beli']) . '; ';
                                }
                                if (isset($barangUpdates['harga_jual'])) {
                                    $priceLog .= 'Harga Jual: ' . number_format($oldValues['harga_jual'] ?? 0) . ' → ' . number_format($update['harga_jual']);
                                }
                                
                                $this->barangLog->insert([
                                    'barang_id' => $barangId,
                                    'aksi' => 'edit_harga',
                                    'stok_awal' => null,
                                    'stok_akhir' => null,
                                    'user_id' => $userId,
                                    'keterangan' => $priceLog,
                                    'created_at' => date('Y-m-d H:i:s')
                                ]);
                            } catch (\Exception $e) {
                                log_message('error', 'Failed to insert barang_log for price change: ' . $e->getMessage());
                            }
                        }
                    }
                }
            }
            
            // Insert general edit log
            try {
                $keterangan = 'Edit detail pembelian #' . ($detail['pembelian_id'] ?? '') . ' (detail ' . $detailId . ') - ';
                $keterangan .= 'nama:' . ($oldValues['nama_barang'] ?? '') . '->' . ($update['nama_barang'] ?? $oldValues['nama_barang']) . '; ';
                $keterangan .= 'hb:' . ($oldValues['harga_beli'] ?? 0) . '->' . ($update['harga_beli'] ?? ($oldValues['harga_beli'] ?? 0)) . '; ';
                $keterangan .= 'hj:' . ($oldValues['harga_jual'] ?? 0) . '->' . ($update['harga_jual'] ?? ($oldValues['harga_jual'] ?? 0)) . '; ';
                $keterangan .= 'qty:' . ($oldValues['qty'] ?? 0) . '->' . ($update['qty'] ?? ($oldValues['qty'] ?? 0));

                $this->barangLog->insert([
                    'barang_id' => $oldValues['barang_id'] ?? null,
                    'aksi' => 'edit_detail',
                    'stok_awal' => null,
                    'stok_akhir' => null,
                    'user_id' => $userId,
                    'keterangan' => $keterangan,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Failed to insert barang_log for edit_detail: ' . $e->getMessage());
            }

            return $this->response->setJSON(['success' => true, 'message' => 'Detail berhasil diperbarui']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui detail']);
    }

    /** Download Template FDC */
    public function exportFdc($pembelianId)
    {
        // Validasi pembelian
        $pembelian = $this->pembelian->find($pembelianId);
        if (!$pembelian) {
            return redirect()->back()->with('error', 'Pembelian tidak ditemukan');
        }

        // Get pembelian details for barang_baru items
        $barangBaruDetails = $this->detail
            ->select('
                pembelian_detail.*,
                b.nama as nama_barang,
                b.sku,
                b.msku,
                b.harga_jual,
                b.warna_id,
                b.berat,
                b.panjang,
                b.lebar,
                b.tinggi,
                w.nama as warna_nama
            ')
            ->join('barang b', 'b.id = pembelian_detail.barang_id', 'left')
            ->join('warna w', 'w.id = b.warna_id', 'left')
            ->where('pembelian_detail.pembelian_id', $pembelianId)
            ->where('pembelian_detail.jenis_pembelian', 'barang_baru')
            ->findAll();

        // Add kategori_nama for each item (multiple categories)
        $barangKategoriModel = new \App\Models\BarangKategoriModel();
        $kategoriModel = new \App\Models\KategoriModel();

        foreach ($barangBaruDetails as &$detail) {
            $kategoriIds = $barangKategoriModel->getKategoriIdsByBarang($detail['barang_id']);
            if (!empty($kategoriIds)) {
                $kategoriNames = [];
                foreach ($kategoriIds as $kategoriId) {
                    $kategori = $kategoriModel->find($kategoriId);
                    if ($kategori) {
                        $kategoriNames[] = $kategori['nama'];
                    }
                }
                $detail['kategori_nama'] = implode(', ', $kategoriNames);
            } else {
                $detail['kategori_nama'] = '';
            }
        }

        // Generate template Excel dengan data pembelian
        $templateData = $this->generateFdcTemplate($barangBaruDetails);

        // Generate Excel file
        $excelData = $this->generateExcelFile($templateData, $pembelianId);

        if (!$excelData) {
            return redirect()->back()->with('error', 'Gagal membuat file template Excel');
        }

        // Return file content with proper headers for download
        $filename = 'template_fdc_' . $pembelianId . '_' . time() . '.xlsx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->setHeader('Pragma', 'no-cache')
            ->setHeader('Expires', '0')
            ->setBody(file_get_contents($excelData))
            ->send();

        // Clean up temp file
        if (file_exists($excelData)) {
            unlink($excelData);
        }
        exit;
    }

    /** Generate FDC template data */
    private function generateFdcTemplate($barangBaruDetails = [])
    {
        $templateData = [];

        if (empty($barangBaruDetails)) {
            // Return sample data if no barang_baru items
            return [
                [
                    'Nama_barang' => 'Contoh Atasan Wanita',
                    'kode' => 'SKU001',
                    'kode_master' => 'MSKU001',
                    'harga_jual' => 150000,
                    'Kode_variasi1' => 'Merah',
                    'Keterangan' => '',
                    'Kode_variasi2' => '',
                    'Stok' => 10,
                    'manage_stok' => 'yes',
                    'kode_fdc' => 'Fashion>Fashion>Wanita>Atasan>Tunik',
                    'Berat' => 0.5,
                    'Panjang' => 60,
                    'Lebar' => 40,
                    'Tinggi' => 5,
                    'Foto' => ''
                ]
            ];
        }

        // Group by MSKU to create master and variasi rows
        $groupedByMsku = [];
        foreach ($barangBaruDetails as $detail) {
            $msku = $detail['msku'] ?? $detail['sku'];
            if (!isset($groupedByMsku[$msku])) {
                $groupedByMsku[$msku] = [];
            }
            $groupedByMsku[$msku][] = $detail;
        }

        foreach ($groupedByMsku as $msku => $items) {
            // Create master row
            $firstItem = $items[0];
            $templateData[] = [
                'Nama_barang' => $firstItem['nama_barang'] . ' (Master)',
                'kode' => $msku,
                'kode_master' => $msku,
                'harga_jual' => 0,
                'Kode_variasi1' => '',
                'Keterangan' => '',
                'Kode_variasi2' => '',
                'Stok' => 0,
                'manage_stok' => 'no',
                'kode_fdc' => $this->generateKodeFdc($firstItem),
                'Berat' => 0,
                'Panjang' => 0,
                'Lebar' => 0,
                'Tinggi' => 0,
                'Foto' => ''
            ];

            // Create variasi rows
            foreach ($items as $item) {
                $templateData[] = [
                    'Nama_barang' => $item['nama_barang'],
                    'kode' => $item['sku'],
                    'kode_master' => $msku,
                    'harga_jual' => (int)($item['harga_jual'] ?? 0),
                    'Kode_variasi1' => $item['warna_nama'] ?? '',
                    'Keterangan' => '',
                    'Kode_variasi2' => '',
                    'Stok' => (int)($item['qty'] ?? 0),
                    'manage_stok' => 'yes',
                    'kode_fdc' => $this->generateKodeFdc($item),
                    'Berat' => (float)($item['berat'] ?? 0),
                    'Panjang' => (int)($item['panjang'] ?? 0),
                    'Lebar' => (int)($item['lebar'] ?? 0),
                    'Tinggi' => (int)($item['tinggi'] ?? 0),
                    'Foto' => ''
                ];
            }
        }

        return $templateData;
    }

    /** Generate kode_fdc based on kategori */
    private function generateKodeFdc($item)
    {
        $kategoriString = $item['kategori_nama'] ?? 'Fashion';
        // Split multiple kategori names and use the first one
        $kategoriList = explode(', ', $kategoriString);
        $kategori = trim($kategoriList[0]); // Use first kategori for FDC code

        // Simple mapping - can be enhanced based on actual kategori structure
        return 'Fashion>Fashion>' . $kategori;
    }


    /** Generate Excel file */
    private function generateExcelFile($data, $pembelianId)
    {
        try {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Set headers
            $headers = [
                'Nama_barang', 'kode', 'kode_master', 'harga_jual', 'Kode_variasi1',
                'Keterangan', 'Kode_variasi2', 'Stok', 'manage_stok', 'kode_fdc',
                'Berat', 'Panjang', 'Lebar', 'Tinggi', 'Foto'
            ];

            foreach ($headers as $col => $header) {
                $sheet->setCellValue(chr(65 + $col) . '1', $header);
            }

            // Set data
            $row = 2;
            foreach ($data as $item) {
                $col = 0;
                foreach ($headers as $header) {
                    $value = $item[$header] ?? '';
                    $sheet->setCellValue(chr(65 + $col) . $row, $value);
                    $col++;
                }
                $row++;
            }

            // Save to temporary file
            $filename = 'fdc_export_' . $pembelianId . '_' . time() . '.xlsx';
            $tempFile = WRITEPATH . 'temp/' . $filename;
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save($tempFile);

            return $tempFile;

        } catch (\Exception $e) {
            log_message('error', 'Excel generation error: ' . $e->getMessage());
            return false;
        }
    }


    /** API: cari barang untuk autocomplete (difilter branch) */
    public function cariBarang()
    {
        $branchId = $this->currentBranchId();
        $q = trim((string) $this->request->getGet('keyword'));

        $builder = $this->barang->where('branch_id', $branchId);
        if ($q !== '') {
            $builder->groupStart()
                    ->like('nama', $q)
                    ->orLike('sku', $q)
                    ->orLike('sku_supplier', $q)
                    ->orLike('msku', $q)
                    ->groupEnd();
        }
        $barang = $builder->orderBy('nama', 'ASC')->limit(20)->findAll();

        $out = [];
        foreach ($barang as $b) {
            $out[] = [
                'id'          => $b['id'],
                'nama'        => $b['nama'],
                'sku'         => $b['sku'] ?? '',
                'sku_supplier'=> $b['sku_supplier'] ?? '',
                'msku'        => $b['msku'] ?? '',
                'jenis_barang'=> $b['jenis_barang'] ?? '',
                'supplier_id' => $b['supplier_id'] ?? null,
                'harga_beli'  => (int)($b['harga_beli'] ?? 0),
                'harga_jual'  => (int)($b['harga_jual'] ?? 0),
                'stok'        => (int)($b['stok'] ?? 0),
            ];
        }

        return $this->response->setJSON($out);
    }

    /** Halaman Pilih Barcode untuk Cetak */
    public function cetakBarcode()
    {
        // Set memory limit untuk menampilkan semua data barang
        ini_set('memory_limit', '1G');
        ini_set('max_execution_time', '300'); // 5 minutes
        
        $branchId = $this->currentBranchId();
        if (!$branchId) {
            return redirect()->back()->with('error', 'Pilih cabang dulu.');
        }

        $barang = $this->barang
            ->where('branch_id', $branchId)
            ->where('hidden', 0)
            ->orderBy('nama', 'ASC')
            ->findAll();

        return view('inventarisasi/pembelian/cetak_barcode', [
            'title' => 'Pilih Barcode untuk Cetak',
            'barang' => $barang
        ]);
    }

    /** Cetak Barcode Berdasarkan ID Pembelian */
    public function cetakBarcodePembelian($pembelianId)
    {
        // Set memory limit untuk generate PDF barcode
        ini_set('memory_limit', '1G');
        ini_set('max_execution_time', '300'); // 5 minutes
        
        try {
            $branchId = $this->currentBranchId();
            if (!$branchId) {
                return redirect()->back()->with('error', 'Pilih cabang dulu.');
            }

            $data = [];

            $details = $this->detail
                ->select('
                    pembelian_detail.*,
                    b.nama as nama_barang,
                    b.sku,
                    b.harga_jual
                ')
                ->join('barang b', 'b.id = pembelian_detail.barang_id', 'left')
                ->where('pembelian_detail.pembelian_id', $pembelianId)
                ->whereIn('pembelian_detail.jenis_pembelian', ['restok', 'barang_baru'])
                ->findAll();

            if (empty($details)) {
                return redirect()->back()->with('warning', 'Tidak ada data barcode untuk dicetak.');
            }

            // Generate multiple labels based on qty
            foreach ($details as $d) {
                $qty = (int)$d['qty'];
                for ($i = 0; $i < $qty; $i++) {
                    $data[] = [
                        'nama' => $d['nama_barang'] ?? '-',
                        'sku' => $d['sku'] ?? '-',
                        'harga_jual' => (int)($d['harga_jual'] ?? 0),
                        'code128' => $d['sku'] ?? '-',
                    ];
                }
            }

            // Generate PDF file for label printing (matching cetakBarcodeSelected format)
            // Create new PDF document - Landscape for thermal labels (19mm x 40mm)
            $pdf = new \TCPDF('L', 'mm', [40, 19], true, 'UTF-8', false);

            // Set document information
            $pdf->SetCreator('Casandra System');
            $pdf->SetAuthor('Casandra');
            $pdf->SetTitle('Barcode Labels - Pembelian');
            $pdf->SetSubject('Thermal Printer Labels');

            // Remove default header/footer
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);

            // Set margins to match HTML padding (1.5mm top/bottom, 1mm left/right)
            $pdf->SetMargins(1, 1.5, 1);

            // Set auto page breaks to false
            $pdf->SetAutoPageBreak(false, 0);

            foreach ($data as $item) {
                // Add a page for each label (each page is one label)
                $pdf->AddPage();

                // Generate barcode image
                $barcodeImage = $this->generateBarcodeImage($item['code128']);

                // Save barcode to temp file
                $tempBarcodeFile = tempnam(sys_get_temp_dir(), 'barcode_') . '.png';
                file_put_contents($tempBarcodeFile, base64_decode($barcodeImage));

                // Exact positioning with smaller fonts for thermal labels
                $currentY = 1.2; // Start from top margin

                // Item name (top, centered, bold, 6pt, height 2mm) - shifted left
                $pdf->SetFont('helvetica', 'B', 6);
                $pdf->SetXY(0.5, $currentY);
                $pdf->Cell(38, 2, $item['nama'], 0, 0, 'C');
                $currentY += 2; // Move down by name height

                // Add gap before barcode
                $currentY += 0.8;

                // Barcode image (8mm height container, image 7.5mm, positioned from left margin)
                $pdf->Image($tempBarcodeFile, 1.5, $currentY, 35, 7.5, 'PNG');
                $currentY += 8; // Move down by barcode container height

                // SKU (centered, 6pt, height 1.5mm) - display only SKU number, bigger font
                $pdf->SetFont('helvetica', '', 6);
                $pdf->SetXY(0.5, $currentY);
                $pdf->Cell(38, 1.5, $item['sku'], 0, 0, 'C');
                $currentY += 1.8; // Move down by SKU height + extra spacing

                // Price (centered, bold, 8pt, height 2mm) - bigger font
                $pdf->SetFont('helvetica', 'B', 8);
                $pdf->SetXY(0.5, $currentY);
                $pdf->Cell(38, 2, 'Rp ' . number_format($item['harga_jual'], 0, ',', '.'), 0, 0, 'C');

                // Clean up temp barcode file
                if (file_exists($tempBarcodeFile)) {
                    unlink($tempBarcodeFile);
                }
            }

            // Output PDF for download
            $this->response->setHeader('Content-Type', 'application/pdf');
            $this->response->setHeader('Content-Disposition', 'attachment; filename="barcode_pembelian_' . $pembelianId . '_' . date('Y-m-d_His') . '.pdf"');
            $this->response->setBody($pdf->Output('', 'S'));
            return $this->response;

        } catch (\Exception $e) {
            log_message('error', 'Barcode generation error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal membuat barcode: ' . $e->getMessage());
        }
    }

    /** Cetak Barcode Terpilih */
    public function cetakBarcodeSelected()
    {
        // Set memory limit untuk generate PDF barcode
        ini_set('memory_limit', '1G');
        ini_set('max_execution_time', '300'); // 5 minutes
        
        $barangIds = $this->request->getPost('barang_ids') ?? [];
        if (empty($barangIds)) {
            return redirect()->back()->with('warning', 'Pilih barang terlebih dahulu.');
        }

        $branchId = $this->currentBranchId();
        if (!$branchId) {
            return redirect()->back()->with('error', 'Pilih cabang dulu.');
        }

        $barang = $this->barang
            ->where('branch_id', $branchId)
            ->whereIn('id', $barangIds)
            ->findAll();

        $data = [];
        foreach ($barang as $b) {
            $data[] = [
                'nama' => $b['nama'] ?? '-',
                'sku' => $b['sku'] ?? '-',
                'harga_jual' => (int)($b['harga_jual'] ?? 0),
                'code128' => $b['sku'] ?? '-',
            ];
        }

        // Generate PDF file for label printing (matching HTML layout)
        try {
            // Create new PDF document - Landscape for thermal labels (19mm x 40mm)
            $pdf = new \TCPDF('L', 'mm', [40, 19], true, 'UTF-8', false);

            // Set document information
            $pdf->SetCreator('Casandra System');
            $pdf->SetAuthor('Casandra');
            $pdf->SetTitle('Barcode Labels');
            $pdf->SetSubject('Thermal Printer Labels');

            // Remove default header/footer
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);

            // Set margins to match HTML padding (1.5mm top/bottom, 1mm left/right)
            $pdf->SetMargins(1, 1.5, 1);

            // Set auto page breaks to false
            $pdf->SetAutoPageBreak(false, 0);

            foreach ($data as $item) {
                // Add a page for each label (each page is one label)
                $pdf->AddPage();

                // Generate barcode image
                $barcodeImage = $this->generateBarcodeImage($item['code128']);

                // Save barcode to temp file
                $tempBarcodeFile = tempnam(sys_get_temp_dir(), 'barcode_') . '.png';
                file_put_contents($tempBarcodeFile, base64_decode($barcodeImage));

                // Exact positioning with smaller fonts for thermal labels
                $currentY = 1.2; // Start from top margin (reduced from 1.5)

                // Item name (top, centered, bold, 6pt, height 2mm) - shifted left
                $pdf->SetFont('helvetica', 'B', 6);
                $pdf->SetXY(0.5, $currentY);
                $pdf->Cell(38, 2, $item['nama'], 0, 0, 'C');
                $currentY += 2; // Move down by name height

                // Add gap before barcode (reduced from 1.0 to 0.8)
                $currentY += 0.8;

                // Barcode image (8mm height container, image 7.5mm, positioned from left margin)
                $pdf->Image($tempBarcodeFile, 1.5, $currentY, 35, 7.5, 'PNG');
                $currentY += 8; // Move down by barcode container height (reduced from 9)

                // SKU (centered, 6pt, height 1.5mm) - display only SKU number, bigger font
                $pdf->SetFont('helvetica', '', 6);
                $pdf->SetXY(0.5, $currentY);
                $pdf->Cell(38, 1.5, $item['sku'], 0, 0, 'C');
                $currentY += 1.8; // Move down by SKU height + extra spacing

                // Price (centered, bold, 8pt, height 2mm) - bigger font
                $pdf->SetFont('helvetica', 'B', 8);
                $pdf->SetXY(0.5, $currentY);
                $pdf->Cell(38, 2, 'Rp ' . number_format($item['harga_jual'], 0, ',', '.'), 0, 0, 'C');

                // Clean up temp barcode file
                if (file_exists($tempBarcodeFile)) {
                    unlink($tempBarcodeFile);
                }
            }

            // Output PDF for download
            $this->response->setHeader('Content-Type', 'application/pdf');
            $this->response->setHeader('Content-Disposition', 'attachment; filename="barcode_labels_' . date('Y-m-d_His') . '.pdf"');
            $this->response->setBody($pdf->Output('', 'S'));
            return $this->response;

        } catch (\Exception $e) {
            log_message('error', 'PDF barcode generation error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal membuat barcode PDF: ' . $e->getMessage());
        }
    }

/** Generate PDF file with barcode labels matching HTML layout */
private function generateBarcodePDF($data)
{
    try {
        // Create new PDF document - Landscape for thermal labels (19mm x 40mm)
        $pdf = new \TCPDF('L', 'mm', [40, 19], true, 'UTF-8', false);

        // Set document information
        $pdf->SetCreator('Casandra System');
        $pdf->SetAuthor('Casandra');
        $pdf->SetTitle('Barcode Labels');
        $pdf->SetSubject('Thermal Printer Labels');

        // Remove default header/footer
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);

        // Set margins to match HTML padding (1.5mm top/bottom, 1mm left/right)
        $pdf->SetMargins(1, 1.5, 1);

        // Set auto page breaks to false
        $pdf->SetAutoPageBreak(false, 0);

        foreach ($data as $item) {
            // Add a page for each label (each page is one label)
            $pdf->AddPage();

            // Generate barcode image
            $barcodeImage = $this->generateBarcodeImage($item['code128']);

            // Save barcode to temp file
            $tempBarcodeFile = tempnam(sys_get_temp_dir(), 'barcode_') . '.png';
            file_put_contents($tempBarcodeFile, base64_decode($barcodeImage));

            // Exact positioning with smaller fonts for thermal labels
            $currentY = 1.2; // Start from top margin (reduced from 1.5)

            // Item name (top, centered, bold, 6pt, height 2mm) - shifted left
            $pdf->SetFont('helvetica', 'B', 6);
            $pdf->SetXY(0.5, $currentY);
            $pdf->Cell(38, 2, $item['nama'], 0, 0, 'C');
            $currentY += 2; // Move down by name height

            // Add gap before barcode (reduced from 1.0 to 0.8)
            $currentY += 0.8;

            // Barcode image (8mm height container, image 7.5mm, positioned from left margin)
            $pdf->Image($tempBarcodeFile, 1.5, $currentY, 35, 7.5, 'PNG');
            $currentY += 8; // Move down by barcode container height (reduced from 9)

            // SKU (centered, 6pt, height 1.5mm) - display only the SKU number, bigger font
            $pdf->SetFont('helvetica', '', 6);
            $pdf->SetXY(0.5, $currentY);
            $pdf->Cell(38, 1.5, $item['sku'], 0, 0, 'C');
            $currentY += 1.8; // Move down by SKU height + extra spacing

            // Price (centered, bold, 8pt, height 2mm) - bigger font
            $pdf->SetFont('helvetica', 'B', 8);
            $pdf->SetXY(0.5, $currentY);
            $pdf->Cell(38, 2, 'Rp ' . number_format($item['harga_jual'], 0, ',', '.'), 0, 0, 'C');

            // Clean up temp barcode file
            if (file_exists($tempBarcodeFile)) {
                unlink($tempBarcodeFile);
            }
        }

        // Save PDF to temporary file
        $filename = 'barcode_labels_' . time() . '.pdf';
        $tempFile = WRITEPATH . 'temp/' . $filename;
        $pdf->Output($tempFile, 'F');

        return $tempFile;

    } catch (\Exception $e) {
        log_message('error', 'PDF barcode generation error: ' . $e->getMessage());
        return false;
    }
}

/** Generate HTML file with barcode labels matching the original layout */
private function generateBarcodeHTMLLabels($data)
{
    try {
        $html = '<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Barcode Thermal 40x19mm</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body {
        margin: 0;
        padding: 0;
        background: white;
        font-family: Arial, sans-serif;
    }
    .page {
        width: 40mm;
        height: 19mm;
        page-break-after: always;
        position: relative;
        background: white;
        overflow: hidden;
    }
    .label {
        width: 40mm;
        height: 19mm;
        padding: 1mm 1.5mm;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .nama {
        font-size: 7pt;
        font-weight: bold;
        line-height: 1;
        height: 2.5mm;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        width: 100%;
        margin-bottom: 1mm; /* increased spacing so name doesnt touch barcode */
    }
    .barcode-container {
        height: 10mm;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.8mm; /* slightly larger gap below barcode */
        background: white;
    }
    .barcode-container img {
        height: 9.5mm;
        width: auto;
        max-width: 37mm;
        display: block;

        /* CRITICAL: CSS untuk garis lurus sempurna */
        image-rendering: -webkit-optimize-contrast;
        image-rendering: crisp-edges;
        image-rendering: pixelated;
        -ms-interpolation-mode: nearest-neighbor;

        /* Force exact pixel rendering */
        transform: translateZ(0);
        -webkit-transform: translateZ(0);
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;

        /* Prevent anti-aliasing */
        -webkit-font-smoothing: none;
        -moz-osx-font-smoothing: grayscale;
    }
    .sku {
        font-size: 6pt;
        height: 2mm;
        line-height: 2mm;
        margin-bottom: 0.3mm;
    }
    .harga {
        font-size: 8pt;
        font-weight: bold;
        height: 2.5mm;
        line-height: 2.5mm;
    }
    @page {
        size: 40mm 19mm;
        margin: 0;
    }
    @media print {
        body {
            margin: 0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .page {
            page-break-after: always;
            page-break-inside: avoid;
        }
        .barcode-container img {
            /* Extra print-specific fixes */
            filter: contrast(1.2);
        }
    }
</style>
</head>
<body>';

        foreach ($data as $item) {
            $barcodeImage = $this->generateBarcodeImage($item['code128']);
            $html .= '
<div class="page">
    <div class="label">
        <div class="nama">' . esc($item['nama']) . '</div>
        <div class="barcode-container">
            <img src="data:image/png;base64,' . $barcodeImage . '" alt="Barcode">
        </div>
    <div class="sku">' . esc($item['sku']) . '</div>
        <div class="harga">Rp ' . number_format($item['harga_jual'], 0, ',', '.') . '</div>
    </div>
</div>';
        }

        $html .= '
</body>
</html>';

        // Save HTML to temporary file
        $filename = 'barcode_labels_' . time() . '.html';
        $tempFile = WRITEPATH . 'temp/' . $filename;
        file_put_contents($tempFile, $html);

        return $tempFile;

    } catch (\Exception $e) {
        log_message('error', 'HTML barcode generation error: ' . $e->getMessage());
        return false;
    }
}

/** Generate barcode image base64 - FIXED untuk garis lurus sempurna */
private function generateBarcodeImage($code)
{
    $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();

    /* SOLUSI ANTI-GELOMBANG untuk Excel:
     * Optimized for Excel printing instead of direct thermal
     *
     * KUNCI UTAMA:
     * 1. Width factor 3 untuk thermal printer compatibility
     * 2. Height 80 pixels untuk kualitas barcode yang baik
     * 3. Pure black color untuk kontras maksimal
     */

    $barcode = $generator->getBarcode(
        $code,
        $generator::TYPE_CODE_128,
        3,      // widthFactor: 3 = OPTIMAL untuk thermal (garis tebal & lurus)
        80,     // height: 80 pixels untuk kualitas baik di Excel
        [0, 0, 0] // Pure black
    );

    return base64_encode($barcode);
}

/** Generate HTML untuk barcode - FIXED dengan CSS optimal */
private function generateBarcodeHTML($data)
{
    $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Barcode Thermal 40x19mm</title>
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        body { 
            margin: 0;
            padding: 0;
            background: white;
            font-family: Arial, sans-serif;
        }
        .page {
            width: 40mm;
            height: 19mm;
            page-break-after: always;
            position: relative;
            background: white;
            overflow: hidden;
        }
        .label {
            width: 40mm;
            height: 19mm;
            padding: 1mm 1.5mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .nama {
            font-size: 7pt;
            font-weight: bold;
            line-height: 1;
            height: 2.5mm;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            width: 100%;
            margin-bottom: 0.3mm;
        }
        .barcode-container {
            height: 10mm;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.3mm;
            background: white;
        }
        .barcode-container img {
            height: 9.5mm;
            width: auto;
            max-width: 37mm;
            display: block;
            
            /* CRITICAL: CSS untuk garis lurus sempurna */
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
            image-rendering: pixelated;
            -ms-interpolation-mode: nearest-neighbor;
            
            /* Force exact pixel rendering */
            transform: translateZ(0);
            -webkit-transform: translateZ(0);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            
            /* Prevent anti-aliasing */
            -webkit-font-smoothing: none;
            -moz-osx-font-smoothing: grayscale;
        }
        .sku {
            font-size: 6pt;
            height: 2mm;
            line-height: 2mm;
            margin-bottom: 0.3mm;
        }
        .harga {
            font-size: 8pt;
            font-weight: bold;
            height: 2.5mm;
            line-height: 2.5mm;
        }
        @page {
            size: 40mm 19mm;
            margin: 0;
        }
        @media print {
            body { 
                margin: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .page { 
                page-break-after: always;
                page-break-inside: avoid;
            }
            .barcode-container img {
                /* Extra print-specific fixes */
                filter: contrast(1.2);
            }
        }
    </style>
</head>
<body>';

    foreach ($data as $item) {
        $barcodeImage = $this->generateBarcodeImage($item['code128']);
        $html .= '
<div class="page">
    <div class="label">
        <div class="nama">' . esc($item['nama']) . '</div>
        <div class="barcode-container">
            <img src="data:image/png;base64,' . $barcodeImage . '" alt="Barcode">
        </div>
        <div class="sku">' . esc($item['sku']) . '</div>
        <div class="harga">Rp ' . number_format($item['harga_jual'], 0, ',', '.') . '</div>
    </div>
</div>';
    }

    $html .= '
</body>
</html>';

    return $html;
}

/** Print barcode directly to ESC/POS thermal printer - UPDATED to use PNG bitImage */
private function printBarcodeDirect($data)
{
    $connector = null;
    $printer = null;

    try {
        $printerNames = ["XPrinter", "XP-350B", "XP-58", "POS-58", "Xprinter"];

        foreach ($printerNames as $printerName) {
            try {
                $connector = new \Mike42\Escpos\PrintConnectors\WindowsPrintConnector($printerName);
                $printer = new \Mike42\Escpos\Printer($connector);
                break;
            } catch (\Exception $e) {
                continue;
            }
        }

        if (!$printer) {
            throw new \Exception("Printer tidak ditemukan. Pastikan printer Xprinter terhubung dan driver terinstall.");
        }

        foreach ($data as $item) {
            $barcodeCode = $item['code128'] ?: $item['sku'];

            /* SOLUSI GARIS LURUS untuk ESC/POS:
             * Menggunakan ESC/POS barcode native command untuk garis 100% lurus
             * Height: 70 dots (optimal untuk thermal)
             * Width: 2 (balanced untuk thermal printing)
             */

            $printer->setBarcodeHeight(70);  // Height optimal untuk thermal
            $printer->setBarcodeWidth(2);    // Width factor yang mencegah distortion

            // Print Code 128 barcode menggunakan ESC/POS native command (GARANSI LURUS!)
            $printer->barcode($barcodeCode, \Mike42\Escpos\Printer::BARCODE_CODE128);

            $printer->feed(1);

            // Print details centered
            $printer->setJustification(\Mike42\Escpos\Printer::JUSTIFY_CENTER);
            $printer->selectPrintMode(\Mike42\Escpos\Printer::MODE_FONT_A);

            // Print only SKU number (no label)
            $printer->text(esc($item['sku']) . "\n");
            $printer->text("Rp " . number_format($item['harga_jual'], 0, ',', '.') . "\n");

            $printer->feed(2);
            $printer->cut();

            usleep(500000); // 0.5 detik antar print
        }

        $printer->close();

    } catch (\Exception $e) {
        // PASTIKAN printer SELALU ditutup meski error!
        if ($printer) {
            try {
                $printer->close();
            } catch (\Exception $closeError) {
                log_message('error', 'Error closing printer: ' . $closeError->getMessage());
            }
        }

        log_message('error', 'ESC/POS printing failed: ' . $e->getMessage());
        throw $e;
    }
}

// Perbaikan untuk konsistensi credentials di semua method
    private function getWooCommerceCredentials()
    {
        return [
            'consumer_key' => 'ck_9a8f2d9f3ca00b77aed966e3a6d84a7b68bb27fb',
            'consumer_secret' => 'cs_e5b6ec67b14c8c5016b74c9bccb6810662fa0d3a', // Credentials yang benar
            'base_url' => 'https://casandraonline.com/wp-json/wc/v3'
        ];
    }

    /** Test WooCommerce API connection - FIXED */
    public function testWooCommerceAPI()
    {
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        $this->response->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
        $this->response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');

        if ($this->request->getMethod() === 'OPTIONS') {
            return $this->response->setStatusCode(200);
        }

        try {
            log_message('info', 'WooCommerce API Test - Starting test');

            $client = \Config\Services::curlrequest();
            $credentials = $this->getWooCommerceCredentials(); // Use consistent credentials
            
            $testResults = [];

            // Test 1: Query Parameters Authentication
            log_message('info', 'Testing Query Parameters authentication');
            try {
                $response = $client->request('GET', $credentials['base_url'] . '/products', [
                    'query' => [
                        'consumer_key' => $credentials['consumer_key'],
                        'consumer_secret' => $credentials['consumer_secret'],
                        'per_page' => 1
                    ],
                    'headers' => [
                        'User-Agent' => 'CasandraApp/1.0'
                    ],
                    'timeout' => 15,
                    'verify' => false
                ]);

                if ($response->getStatusCode() === 200) {
                    $products = json_decode($response->getBody(), true);
                    $testResults['query_auth'] = [
                        'status' => 'success',
                        'code' => $response->getStatusCode(),
                        'message' => 'Query Parameters authentication works',
                        'product_count' => is_array($products) ? count($products) : 0
                    ];
                } else {
                    $testResults['query_auth'] = [
                        'status' => 'failed',
                        'code' => $response->getStatusCode(),
                        'message' => 'Query Parameters authentication failed'
                    ];
                }
            } catch (\Exception $e) {
                $testResults['query_auth'] = [
                    'status' => 'failed',
                    'code' => 0,
                    'message' => 'Query auth error: ' . $e->getMessage()
                ];
            }

            // Test 2: Basic Auth
            log_message('info', 'Testing Basic Auth authentication');
            try {
                $authHeader = 'Basic ' . base64_encode($credentials['consumer_key'] . ':' . $credentials['consumer_secret']);
                $response = $client->request('GET', $credentials['base_url'] . '/products', [
                    'headers' => [
                        'Authorization' => $authHeader,
                        'User-Agent' => 'CasandraApp/1.0'
                    ],
                    'query' => ['per_page' => 1],
                    'timeout' => 15,
                    'verify' => false
                ]);

                if ($response->getStatusCode() === 200) {
                    $testResults['basic_auth'] = [
                        'status' => 'success',
                        'code' => $response->getStatusCode(),
                        'message' => 'Basic Auth works'
                    ];
                } else {
                    $testResults['basic_auth'] = [
                        'status' => 'failed',
                        'code' => $response->getStatusCode(),
                        'message' => 'Basic Auth failed'
                    ];
                }
            } catch (\Exception $e) {
                $testResults['basic_auth'] = [
                    'status' => 'failed',
                    'code' => 0,
                    'message' => 'Basic auth error: ' . $e->getMessage()
                ];
            }

            // Test 3: Product Categories
            log_message('info', 'Testing categories access');
            try {
                $response = $client->request('GET', $credentials['base_url'] . '/products/categories', [
                    'query' => [
                        'consumer_key' => $credentials['consumer_key'],
                        'consumer_secret' => $credentials['consumer_secret'],
                        'per_page' => 5
                    ],
                    'headers' => [
                        'User-Agent' => 'CasandraApp/1.0'
                    ],
                    'timeout' => 15,
                    'verify' => false
                ]);

                if ($response->getStatusCode() === 200) {
                    $categories = json_decode($response->getBody(), true);
                    $categoryList = [];
                    foreach ($categories as $cat) {
                        $categoryList[] = "ID: {$cat['id']} - {$cat['name']}";
                    }
                    $testResults['categories'] = [
                        'status' => 'success',
                        'code' => $response->getStatusCode(),
                        'message' => 'Categories accessible (' . count($categories) . ' found)',
                        'data' => $categoryList
                    ];
                }
            } catch (\Exception $e) {
                $testResults['categories'] = [
                    'status' => 'failed',
                    'code' => 0,
                    'message' => 'Categories error: ' . $e->getMessage()
                ];
            }

            // Overall assessment
            $workingMethods = [];
            if ($testResults['query_auth']['status'] === 'success') {
                $workingMethods[] = 'Query Parameters';
            }
            if ($testResults['basic_auth']['status'] === 'success') {
                $workingMethods[] = 'Basic Auth';
            }

            $allSuccess = !empty($workingMethods);

            return $this->response->setJSON([
                'success' => $allSuccess,
                'working_methods' => $workingMethods,
                'overall_status' => $allSuccess ? 
                    'Authentication working with: ' . implode(', ', $workingMethods) : 
                    'All authentication methods failed',
                'tests' => $testResults,
                'recommended_method' => !empty($workingMethods) ? $workingMethods[0] : 'None working',
                'credentials_used' => [
                    'consumer_key' => $credentials['consumer_key'],
                    'consumer_secret_preview' => substr($credentials['consumer_secret'], 0, 10) . '...'
                ]
            ]);

        } catch (\Exception $e) {
            log_message('error', 'WooCommerce API Test - Exception: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'error' => $e->getMessage(),
                'tests' => ['general' => ['status' => 'failed', 'message' => $e->getMessage()]]
            ]);
        }
    }

    /** Upload product to WooCommerce - FIXED */
    public function uploadToWooCommerce()
    {
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        $this->response->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
        $this->response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');

        if ($this->request->getMethod() === 'OPTIONS') {
            return $this->response->setStatusCode(200);
        }

        $rawInput = $this->request->getBody();
        $data = json_decode($rawInput, true);
        
        log_message('info', 'Upload WooCommerce - Data: ' . json_encode($data));

        $detailId = $data['detail_id'] ?? null;
        $jenis = $data['jenis'] ?? null;
        $sku = $data['sku'] ?? null;
        $msku = $data['msku'] ?? null;
        $nama = $data['nama'] ?? null;
        $harga = $data['harga'] ?? 0;

        if (!$detailId || !$jenis || !$sku || !$nama) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak lengkap'
            ]);
        }

        try {
            $credentials = $this->getWooCommerceCredentials();
            $client = \Config\Services::curlrequest();

            // Quick auth test dengan credentials yang konsisten
            $testResponse = $client->request('GET', $credentials['base_url'] . '/products', [
                'query' => [
                    'consumer_key' => $credentials['consumer_key'],
                    'consumer_secret' => $credentials['consumer_secret'],
                    'per_page' => 1
                ],
                'timeout' => 15,
                'verify' => false
            ]);

            if ($testResponse->getStatusCode() !== 200) {
                throw new \Exception('API authentication gagal. Status: ' . $testResponse->getStatusCode());
            }

            log_message('info', 'API auth test passed, proceeding with ' . $jenis);

            if ($jenis === 'barang_master_auto') {
                $result = $this->createVariableProductFixed($client, $credentials, $detailId, $sku, $msku, $nama);
            } elseif ($jenis === 'barang_baru') {
                // For variations, we get the selling price from the database, so we don't need to pass harga parameter
                $result = $this->createProductVariationFixed($client, $credentials, $detailId, $sku, $msku, $nama);
            } elseif ($jenis === 'restok') {
                $result = $this->updateProductStock($client, $credentials, $detailId, $sku, $nama);
            } else {
                throw new \Exception('Jenis pembelian tidak didukung untuk upload ke WooCommerce');
            }

            if ($result['success']) {
                // Update database
                $updateData = [];
                if (isset($result['product_id'])) {
                    $updateData['woocommerce_product_id'] = $result['product_id'];
                }
                if (isset($result['variation_id'])) {
                    $updateData['woocommerce_variation_id'] = $result['variation_id'];
                }
                
                if (!empty($updateData)) {
                    $this->detail->update($detailId, $updateData);
                }

                return $this->response->setJSON([
                    'success' => true,
                    'message' => $result['message']
                ]);
            } else {
                throw new \Exception($result['error']);
            }

        } catch (\Exception $e) {
            log_message('error', 'WooCommerce Upload Error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Upload gagal: ' . $e->getMessage()
            ]);
        }
    }

    /** Fixed createVariableProduct */
    private function createVariableProductFixed($client, $credentials, $detailId, $sku, $msku, $nama)
    {
        try {
            log_message('info', "Creating variable product: {$nama} (SKU: {$sku}, MSKU: {$msku})");

            // Get detail data to find kategori
            $detail = $this->detail
                ->select('pembelian_detail.*')
                ->find($detailId);

            if (!$detail) {
                throw new \Exception('Detail pembelian tidak ditemukan');
            }

            // Get ALL WooCommerce category hierarchies from multiple kategori
            $categories = [];
            $barangKategoriModel = new \App\Models\BarangKategoriModel();
            $kategoriIds = $barangKategoriModel->getKategoriIdsByBarang($detail['barang_id']);

            if (!empty($kategoriIds)) {
                $kategoriModel = new KategoriModel();

                foreach ($kategoriIds as $kategoriId) {
                    $kategori = $kategoriModel->find($kategoriId);
                    if ($kategori && !empty($kategori['woocommerce_id'])) {
                        $wooCategoryId = (int)$kategori['woocommerce_id'];

                        // Get the full category hierarchy from WooCommerce
                        $categoryHierarchy = $this->getWooCommerceCategoryHierarchy($client, $credentials, $wooCategoryId);

                        foreach ($categoryHierarchy as $catId) {
                            $categories[] = ['id' => $catId];
                        }

                        log_message('info', "Adding WooCommerce category hierarchy for kategori '{$kategori['nama']}': " . implode(', ', $categoryHierarchy));
                    }
                }

                // Remove duplicates
                $categories = array_unique($categories, SORT_REGULAR);
            }

            // Fallback to default category if no WooCommerce ID found
            if (empty($categories)) {
                $categories[] = ['id' => 47]; // Fashion Wanita as fallback
                log_message('info', "Using fallback category ID: 47 (Fashion Wanita)");
            }

            // Cek produk existing
            $checkResponse = $client->request('GET', $credentials['base_url'] . '/products', [
                'query' => [
                    'consumer_key' => $credentials['consumer_key'],
                    'consumer_secret' => $credentials['consumer_secret'],
                    'sku' => $msku,
                    'per_page' => 10
                ],
                'timeout' => 20,
                'verify' => false
            ]);

            if ($checkResponse->getStatusCode() === 200) {
                $existingProducts = json_decode($checkResponse->getBody(), true);
                if (!empty($existingProducts)) {
                    return [
                        'success' => false,
                        'error' => "Produk dengan SKU {$msku} sudah ada (ID: {$existingProducts[0]['id']})"
                    ];
                }
            }

            // Data produk variable
            $productData = [
                'name' => $nama,
                'type' => 'variable',
                'sku' => $msku,
                'status' => 'publish',
                'manage_stock' => false,
                'description' => 'Produk variable dari Casandra System',
                'categories' => $categories,
                'attributes' => [
                    [
                        'name' => 'Warna',
                        'position' => 0,
                        'visible' => true,
                        'variation' => true,
                        'options' => []
                    ]
                ]
            ];

            log_message('info', 'Creating product with data: ' . json_encode($productData));

            $response = $client->request('POST', $credentials['base_url'] . '/products', [
                'query' => [
                    'consumer_key' => $credentials['consumer_key'],
                    'consumer_secret' => $credentials['consumer_secret']
                ],
                'json' => $productData,
                'timeout' => 30,
                'verify' => false
            ]);

            $statusCode = $response->getStatusCode();
            $responseBody = $response->getBody();
            $result = json_decode($responseBody, true);

            log_message('info', "Product creation response: Status {$statusCode}");

            if ($statusCode === 201 && isset($result['id'])) {
                return [
                    'success' => true,
                    'product_id' => $result['id'],
                    'message' => "Produk variable '{$nama}' berhasil dibuat (ID: {$result['id']})"
                ];
            } else {
                $errorMsg = $result['message'] ?? 'Unknown error';
                throw new \Exception("Failed to create product (HTTP {$statusCode}): {$errorMsg}");
            }

        } catch (\Exception $e) {
            log_message('error', 'createVariableProduct error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /** Fixed createProductVariation */
    private function createProductVariationFixed($client, $credentials, $detailId, $sku, $msku, $nama)
    {
        try {
            log_message('info', "Creating variation: {$nama} (SKU: {$sku}, MSKU: {$msku})");

            // Get detail data
            $detail = $this->detail
                ->select('
                    pembelian_detail.*,
                    b.nama as barang_nama,
                    b.msku,
                    b.harga_jual,
                    w.nama as warna_nama
                ')
                ->join('barang b', 'b.id = pembelian_detail.barang_id', 'left')
                ->join('warna w', 'w.id = b.warna_id', 'left')
                ->find($detailId);

            if (!$detail) {
                throw new \Exception('Detail pembelian tidak ditemukan');
            }

            $actualMsku = $detail['msku'] ?? $msku;
            $warna = $detail['warna_nama'] ?? 'Default';

            // Cari parent product
            $parentResponse = $client->request('GET', $credentials['base_url'] . '/products', [
                'query' => [
                    'consumer_key' => $credentials['consumer_key'],
                    'consumer_secret' => $credentials['consumer_secret'],
                    'sku' => $actualMsku,
                    'per_page' => 10
                ],
                'timeout' => 20,
                'verify' => false
            ]);

            if ($parentResponse->getStatusCode() !== 200) {
                throw new \Exception("Failed to search parent product. Status: " . $parentResponse->getStatusCode());
            }

            $parentProducts = json_decode($parentResponse->getBody(), true);
            if (empty($parentProducts)) {
                throw new \Exception("Parent product dengan SKU {$actualMsku} tidak ditemukan. Buat parent terlebih dahulu.");
            }

            $parentProduct = $parentProducts[0];
            // If the search returned a variation (has parent_id), use the parent product id
            if (isset($parentProduct['parent_id']) && (int)$parentProduct['parent_id'] > 0) {
                $parentId = (int)$parentProduct['parent_id'];
                log_message('info', "SKU lookup returned a variation (id: {$parentProduct['id']}), using parent_id: {$parentId}");
            } else {
                $parentId = (int)$parentProduct['id'];
                log_message('info', "Found parent product ID: {$parentId}");
            }

            // Update parent attributes
            $this->updateParentAttributesFixed($client, $credentials, $parentId, $warna);

            // If a product with the child SKU already exists in WooCommerce, return it instead of attempting to create a duplicate variation
            try {
                $childCheck = $client->request('GET', $credentials['base_url'] . '/products', [
                    'query' => [
                        'consumer_key' => $credentials['consumer_key'],
                        'consumer_secret' => $credentials['consumer_secret'],
                        'sku' => $sku,
                        'per_page' => 10
                    ],
                    'timeout' => 20,
                    'verify' => false
                ]);

                if ($childCheck->getStatusCode() === 200) {
                    $childProducts = json_decode($childCheck->getBody(), true);
                    if (!empty($childProducts)) {
                        $existingChild = $childProducts[0];
                        $existingId = $existingChild['id'] ?? null;
                        log_message('info', "Variation with SKU {$sku} already exists in WooCommerce (ID: {$existingId}). Skipping creation.");
                        return [
                            'success' => true,
                            'variation_id' => $existingId,
                            'product_id' => $parentId,
                            'message' => "Variasi dengan SKU {$sku} sudah ada (ID: {$existingId})"
                        ];
                    }
                }
            } catch (\Exception $e) {
                // Non-fatal: continue to creation, but log for diagnosis
                log_message('error', 'Error while checking existing variation by SKU: ' . $e->getMessage());
            }

            // Use selling price instead of purchase price for WooCommerce
            $hargaJual = (int)($detail['harga_jual'] ?? 0);
            if ($hargaJual <= 0) {
                throw new \Exception('Harga jual tidak valid. Pastikan harga jual sudah diatur di master barang.');
            }

            // Create variation
            $variationData = [
                'regular_price' => (string)$hargaJual,
                'manage_stock' => true,
                'stock_quantity' => (int)($detail['qty'] ?? 0),
                'sku' => $sku,
                'attributes' => [
                    [
                        'name' => 'Warna',
                        'option' => $warna
                    ]
                ]
            ];

            log_message('info', 'Creating variation with data: ' . json_encode($variationData));

            $variationResponse = $client->request('POST', "{$credentials['base_url']}/products/{$parentId}/variations", [
                'query' => [
                    'consumer_key' => $credentials['consumer_key'],
                    'consumer_secret' => $credentials['consumer_secret']
                ],
                'json' => $variationData,
                'timeout' => 30,
                'verify' => false
            ]);

            $statusCode = $variationResponse->getStatusCode();
            $responseBody = $variationResponse->getBody();
            $variationResult = json_decode($responseBody, true);

            log_message('info', "Variation creation: Status {$statusCode}");
            log_message('info', "Variation response body: " . json_encode($variationResult));

            if ($statusCode === 201 && isset($variationResult['id'])) {
                return [
                    'success' => true,
                    'variation_id' => $variationResult['id'],
                    'product_id' => $parentId,
                    'message' => "Variasi '{$nama}' ({$warna}) berhasil dibuat (ID: {$variationResult['id']})"
                ];
            } else {
                // Extract detailed error message
                $errorMsg = $variationResult['message'] ?? 'Unknown error';
                $errorCode = $variationResult['code'] ?? '';
                $errorData = isset($variationResult['data']) ? json_encode($variationResult['data']) : '';
                
                $fullError = "Failed to create variation (HTTP {$statusCode})";
                if ($errorCode) $fullError .= " [Code: {$errorCode}]";
                $fullError .= ": {$errorMsg}";
                if ($errorData) $fullError .= " | Data: {$errorData}";
                
                log_message('error', 'WooCommerce API Error: ' . $fullError);
                throw new \Exception($fullError);
            }

        } catch (\Exception $e) {
            log_message('error', 'createProductVariation error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /** Update stock for existing products (restok) */
    private function updateProductStock($client, $credentials, $detailId, $sku, $nama)
    {
        try {
            log_message('info', "Updating stock for product: {$nama} (SKU: {$sku})");

            // Get detail data to know how much stock to add
            $detail = $this->detail->find($detailId);
            if (!$detail) {
                throw new \Exception('Detail pembelian tidak ditemukan');
            }

            $qtyToAdd = (int)($detail['qty'] ?? 0);
            if ($qtyToAdd <= 0) {
                throw new \Exception('Quantity pembelian harus lebih dari 0');
            }

            // Find existing product by SKU
            $searchResponse = $client->request('GET', $credentials['base_url'] . '/products', [
                'query' => [
                    'consumer_key' => $credentials['consumer_key'],
                    'consumer_secret' => $credentials['consumer_secret'],
                    'sku' => $sku,
                    'per_page' => 10
                ],
                'timeout' => 20,
                'verify' => false
            ]);

            if ($searchResponse->getStatusCode() !== 200) {
                throw new \Exception("Failed to search product. Status: " . $searchResponse->getStatusCode());
            }

            $products = json_decode($searchResponse->getBody(), true);
            if (empty($products)) {
                throw new \Exception("Produk dengan SKU {$sku} tidak ditemukan di WooCommerce. Pastikan produk sudah dibuat sebelumnya.");
            }

            $product = $products[0];
            $productId = $product['id'];
            $currentStock = (int)($product['stock_quantity'] ?? 0);
            $newStock = $currentStock + $qtyToAdd;

            log_message('info', "Product found - ID: {$productId}, Current stock: {$currentStock}, Adding: {$qtyToAdd}, New stock: {$newStock}");

            // Check if this is a variation or simple product
            $isVariation = isset($product['parent_id']) && $product['parent_id'] > 0;
            $parentId = $product['parent_id'] ?? null;

            log_message('info', "Product type - Is variation: " . ($isVariation ? 'yes' : 'no') . ", Parent ID: " . ($parentId ?? 'none'));

            // Update product stock
            $updateData = [
                'stock_quantity' => $newStock,
                'manage_stock' => true,
                'stock_status' => $newStock > 0 ? 'instock' : 'outofstock'
            ];

            // Use different endpoint for variations vs simple products
            if ($isVariation && $parentId) {
                // This is a variation - update via variations endpoint
                $updateUrl = "{$credentials['base_url']}/products/{$parentId}/variations/{$productId}";
                log_message('info', "Updating variation: {$updateUrl}");
            } else {
                // This is a simple product
                $updateUrl = "{$credentials['base_url']}/products/{$productId}";
                log_message('info', "Updating simple product: {$updateUrl}");
            }

            $updateResponse = $client->request('PUT', $updateUrl, [
                'query' => [
                    'consumer_key' => $credentials['consumer_key'],
                    'consumer_secret' => $credentials['consumer_secret']
                ],
                'json' => $updateData,
                'timeout' => 30,
                'verify' => false
            ]);

            $statusCode = $updateResponse->getStatusCode();
            $responseBody = $updateResponse->getBody();
            $updateResult = json_decode($responseBody, true);

            log_message('info', "Stock update response: Status {$statusCode}");

            if ($statusCode === 200 && isset($updateResult['id'])) {
                return [
                    'success' => true,
                    'product_id' => $productId,
                    'message' => "Stok produk '{$nama}' berhasil diperbarui: {$currentStock} → {$newStock} (+{$qtyToAdd})"
                ];
            } else {
                $errorMsg = $updateResult['message'] ?? 'Unknown error';
                throw new \Exception("Failed to update stock (HTTP {$statusCode}): {$errorMsg}");
            }

        } catch (\Exception $e) {
            log_message('error', 'updateProductStock error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /** Get WooCommerce category hierarchy including all parents */
    private function getWooCommerceCategoryHierarchy($client, $credentials, $categoryId)
    {
        $hierarchy = [$categoryId]; // Start with the category itself

        try {
            // Get category details
            $response = $client->request('GET', "{$credentials['base_url']}/products/categories/{$categoryId}", [
                'query' => [
                    'consumer_key' => $credentials['consumer_key'],
                    'consumer_secret' => $credentials['consumer_secret']
                ],
                'timeout' => 15,
                'verify' => false
            ]);

            if ($response->getStatusCode() === 200) {
                $category = json_decode($response->getBody(), true);

                // Build hierarchy by following parent_id chain
                $currentCategory = $category;
                while (!empty($currentCategory['parent'])) {
                    $parentId = $currentCategory['parent'];

                    // Get parent category details
                    $parentResponse = $client->request('GET', "{$credentials['base_url']}/products/categories/{$parentId}", [
                        'query' => [
                            'consumer_key' => $credentials['consumer_key'],
                            'consumer_secret' => $credentials['consumer_secret']
                        ],
                        'timeout' => 15,
                        'verify' => false
                    ]);

                    if ($parentResponse->getStatusCode() === 200) {
                        $parentCategory = json_decode($parentResponse->getBody(), true);
                        array_unshift($hierarchy, $parentId); // Add parent to beginning
                        $currentCategory = $parentCategory;
                    } else {
                        break; // Stop if we can't get parent
                    }
                }
            }
        } catch (\Exception $e) {
            log_message('error', 'Error getting category hierarchy: ' . $e->getMessage());
            // Return just the original category ID if hierarchy fetch fails
        }

        return array_unique($hierarchy); // Remove any duplicates
    }

    /** Fixed updateParentAttributes */
    private function updateParentAttributesFixed($client, $credentials, $parentId, $warna)
    {
        try {
            log_message('info', "Updating parent {$parentId} with color: {$warna}");

            // Get current product
            $response = $client->request('GET', "{$credentials['base_url']}/products/{$parentId}", [
                'query' => [
                    'consumer_key' => $credentials['consumer_key'],
                    'consumer_secret' => $credentials['consumer_secret']
                ],
                'timeout' => 20,
                'verify' => false
            ]);

            if ($response->getStatusCode() !== 200) {
                log_message('warning', "Failed to get parent product: " . $response->getStatusCode());
                return;
            }

            $product = json_decode($response->getBody(), true);
            if (!isset($product['attributes'])) {
                return;
            }

            $attributes = $product['attributes'];
            $warnaAttributeIndex = -1;

            foreach ($attributes as $index => $attr) {
                if (strtolower($attr['name']) === 'warna') {
                    $warnaAttributeIndex = $index;
                    break;
                }
            }

            if ($warnaAttributeIndex >= 0) {
                $options = $attributes[$warnaAttributeIndex]['options'] ?? [];
                
                // Trim whitespace and normalize case for comparison
                $normalizedOptions = array_map('trim', $options);
                $normalizedWarna = trim($warna);
                
                log_message('info', "Current colors in parent: " . json_encode($options));
                log_message('info', "New color to add: {$normalizedWarna}");
                
                if (!in_array($normalizedWarna, $normalizedOptions)) {
                    $options[] = $normalizedWarna;
                    // Remove duplicates and re-index array
                    $options = array_values(array_unique(array_map('trim', $options)));
                    $attributes[$warnaAttributeIndex]['options'] = $options;

                    $updateData = ['attributes' => $attributes];
                    
                    log_message('info', "Updating parent with colors: " . json_encode($options));

                    $updateResponse = $client->request('PUT', "{$credentials['base_url']}/products/{$parentId}", [
                        'query' => [
                            'consumer_key' => $credentials['consumer_key'],
                            'consumer_secret' => $credentials['consumer_secret']
                        ],
                        'json' => $updateData,
                        'timeout' => 30,
                        'verify' => false
                    ]);

                    log_message('info', "Parent update status: " . $updateResponse->getStatusCode());
                } else {
                    log_message('info', "Color '{$normalizedWarna}' already exists in parent, skipping attribute update");
                }
            }
        } catch (\Exception $e) {
            log_message('error', 'updateParentAttributes error: ' . $e->getMessage());
        }
    }

    /** Fixed debugWooCommerceAuth dengan consistent credentials */
    public function debugWooCommerceAuth()
    {
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        $this->response->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
        $this->response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');

        if ($this->request->getMethod() === 'OPTIONS') {
            return $this->response->setStatusCode(200);
        }

        $credentials = $this->getWooCommerceCredentials(); // Use consistent credentials
        $debugResults = [];
        $client = \Config\Services::curlrequest();

        // Test 1: Basic connectivity (no auth)
        try {
            $response = $client->request('GET', 'https://casandraonline.com/wp-json', [
                'timeout' => 10,
                'verify' => false
            ]);
            
            $debugResults['basic_connectivity'] = [
                'status' => $response->getStatusCode(),
                'success' => $response->getStatusCode() === 200,
                'message' => 'WordPress REST API base endpoint',
                'response_size' => strlen($response->getBody())
            ];
        } catch (\Exception $e) {
            $debugResults['basic_connectivity'] = [
                'status' => 0,
                'success' => false,
                'message' => 'Failed to connect: ' . $e->getMessage()
            ];
        }

        // Test 2: WooCommerce endpoint without auth
        try {
            $response = $client->request('GET', $credentials['base_url'], [
                'timeout' => 10,
                'verify' => false
            ]);
            
            $debugResults['wc_endpoint_no_auth'] = [
                'status' => $response->getStatusCode(),
                'success' => $response->getStatusCode() === 200,
                'message' => 'WooCommerce API base endpoint',
                'body_preview' => substr($response->getBody(), 0, 200)
            ];
        } catch (\Exception $e) {
            $debugResults['wc_endpoint_no_auth'] = [
                'status' => 0,
                'success' => false,
                'message' => 'Failed: ' . $e->getMessage()
            ];
        }

        // Test 3: Query Parameters method dengan credentials yang benar
        try {
            $queryUrl = $credentials['base_url'] . '/products?' . http_build_query([
                'consumer_key' => $credentials['consumer_key'],
                'consumer_secret' => $credentials['consumer_secret'],
                'per_page' => 1
            ]);
            
            log_message('info', 'Testing Query URL with correct credentials');
            
            $response = $client->request('GET', $queryUrl, [
                'timeout' => 15,
                'verify' => false,
                'headers' => [
                    'User-Agent' => 'CasandraApp/1.0'
                ]
            ]);
            
            $debugResults['query_params'] = [
                'status' => $response->getStatusCode(),
                'success' => $response->getStatusCode() === 200,
                'message' => 'Query parameters authentication with correct credentials',
                'body_preview' => substr($response->getBody(), 0, 300)
            ];
            
            if ($response->getStatusCode() === 200) {
                $products = json_decode($response->getBody(), true);
                $debugResults['query_params']['product_count'] = is_array($products) ? count($products) : 0;
            }
            
        } catch (\Exception $e) {
            $debugResults['query_params'] = [
                'status' => 0,
                'success' => false,
                'message' => 'Query params failed: ' . $e->getMessage()
            ];
        }

        // Summary
        $workingMethods = [];
        $failedMethods = [];
        
        foreach ($debugResults as $method => $result) {
            if ($result['success']) {
                $workingMethods[] = $method;
            } else {
                $failedMethods[] = $method . ' (Status: ' . $result['status'] . ')';
            }
        }

        return $this->response->setJSON([
            'debug_results' => $debugResults,
            'working_methods' => $workingMethods,
            'failed_methods' => $failedMethods,
            'credentials_used' => [
                'consumer_key' => $credentials['consumer_key'],
                'consumer_secret_preview' => substr($credentials['consumer_secret'], 0, 10) . '...'
            ],
            'recommendations' => $workingMethods ? 
                ['API working! You can now upload products.'] : 
                ['Check credentials and WooCommerce settings']
        ]);
    }

    /** Fixed testWithKnownGoodCredentials */
    public function testWithKnownGoodCredentials()
    {
        try {
            $client = \Config\Services::curlrequest();
            $credentials = $this->getWooCommerceCredentials(); // Use consistent credentials
            
            // Test dengan produk yang diketahui ada
            $response = $client->request('GET', 'https://casandraonline.com/wp-json/wc/v3/products/61501', [
                'query' => [
                    'consumer_key' => $credentials['consumer_key'],
                    'consumer_secret' => $credentials['consumer_secret']
                ],
                'timeout' => 30,
                'verify' => false,
                'headers' => [
                    'User-Agent' => 'CasandraApp/1.0'
                ]
            ]);
            
            $statusCode = $response->getStatusCode();
            $body = $response->getBody();
            $data = json_decode($body, true);
            
            return $this->response->setJSON([
                'success' => $statusCode === 200,
                'status_code' => $statusCode,
            'product_found' => isset($data['id']),
            'product_name' => $data['name'] ?? null,
            'product_id' => $data['id'] ?? null,
            'credentials_used' => [
                'consumer_key' => $credentials['consumer_key'],
                'consumer_secret_preview' => substr($credentials['consumer_secret'], 0, 10) . '...'
            ]
        ]);
        
    } catch (\Exception $e) {
        return $this->response->setJSON([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}

    /** Import pembelian dari Excel */
    public function import()
    {
        // Increase execution time for large imports
        set_time_limit(300);

        $file = $this->request->getFile('file_import');
        if (!$file->isValid()) {
            return redirect()->back()->with('swal', [
                'icon'=>'error','title'=>'Gagal','text'=>'File tidak valid'
            ]);
        }

        $ext = $file->getClientExtension();
        if ($ext === 'xlsx') {
            $reader = new Xlsx();
        } else {
            return redirect()->back()->with('swal', [
                'icon'=>'error','title'=>'Gagal','text'=>'Format file harus XLSX'
            ]);
        }

        try {
            $spreadsheet = $reader->load($file->getTempName());
            $sheet = $spreadsheet->getActiveSheet()->toArray();

            // Load required models
            $barangModel = new BarangModel();
            $supplierModel = new SupplierModel();

            $successCount = 0;
            $errorCount = 0;
            $errors = [];

            foreach ($sheet as $i => $row) {
                if ($i == 0) continue; // Skip header
                if (empty($row[0])) continue; // Skip empty rows

                // Debug: Log each row being processed
                log_message('debug', "Processing row " . ($i + 1) . ": " . json_encode($row));

                try {
                    // Validate required fields
                    if (empty($row[0]) || empty($row[1]) || empty($row[3]) || empty($row[4]) || empty($row[5])) {
                        throw new \Exception("Baris " . ($i + 1) . ": Field wajib tidak boleh kosong");
                    }

                    // Parse data
                    $tanggal = !empty($row[0]) ? $row[0] : date('Y-m-d');
                    $noFaktur = !empty($row[1]) ? $row[1] : $this->pembelian->generateNoFaktur($this->currentBranchId());
                    $supplierNama = trim($row[2]);
                    $namaBarang = trim($row[3]);
                    $qty = (int)$row[4];
                    $hargaBeli = (int)$row[5];
                    $hargaJual = (int)($row[6] ?? 0);
                    $jenisPembelian = !empty($row[7]) ? trim($row[7]) : 'restok';
                    $sku = !empty($row[8]) ? trim($row[8]) : null;
                    $skuSupplier = !empty($row[9]) ? trim($row[9]) : null;
                    $catatan = !empty($row[10]) ? trim($row[10]) : null;

                    // Jika nama_barang kosong, gunakan SKU sebagai nama_barang (seperti di local)
                    if (empty($namaBarang) && !empty($sku)) {
                        $namaBarang = $sku;
                    }

                    // Validate jenis pembelian
                    if (!in_array($jenisPembelian, ['restok', 'barang_baru', 'barang_master_auto'], true)) {
                        throw new \Exception("Baris " . ($i + 1) . ": Jenis pembelian harus 'restok', 'barang_baru', atau 'barang_master_auto'");
                    }

                    // Find supplier - support both nama and ID
                    $supplier = null;
                    if (!empty($supplierNama)) {
                        // First try to find by ID (numeric)
                        if (is_numeric($supplierNama)) {
                            $supplier = $supplierModel->find((int)$supplierNama);
                            if (!$supplier) {
                                throw new \Exception("Baris " . ($i + 1) . ": Supplier dengan ID '{$supplierNama}' tidak ditemukan");
                            }
                        } else {
                            // Try to find by name
                            $supplier = $supplierModel->where('nama', $supplierNama)->first();
                            if (!$supplier) {
                                throw new \Exception("Baris " . ($i + 1) . ": Supplier dengan nama '{$supplierNama}' tidak ditemukan");
                            }
                        }
                    }

                    // NOTE: No barang table interaction for historical import
                    // Just use the barang information as provided in the file
                    // Get/create dummy barang ID for historical data
                    $barangId = $this->getDummyBarangId();

                    log_message('debug', "Processing historical import for: {$namaBarang} (barang_id: {$barangId})");

                    // Check if pembelian with same no_faktur already exists
                    $existingPembelian = $this->pembelian->where('no_faktur', $noFaktur)->where('branch_id', $this->currentBranchId())->first();
                    $pembelianId = null;

                    if ($existingPembelian) {
                        $pembelianId = $existingPembelian['id'];
                    } else {
                        // Create new pembelian header for historical import
                        // Keep imports in 'pending' so they follow normal verification flow
                        $this->pembelian->insert([
                            'branch_id' => $this->currentBranchId(),
                            'no_faktur' => $noFaktur,
                            'tanggal' => $tanggal,
                            'total' => 0, // Will be calculated later
                            'status_verifikasi' => 'pending',
                            'catatan' => $catatan,
                            'created_by' => session('user.id') ?? null,
                            'verified_by' => null,
                            'verified_at' => null,
                            'created_at' => date('Y-m-d H:i:s'),
                        ]);
                        $pembelianId = $this->pembelian->getInsertID();
                    }

                    // Look for existing barang with the given SKU
                    $barangModel = new BarangModel();
                    $existingBarang = null;
                    
                    if ($sku) {
                        $existingBarang = $barangModel->where('sku', $sku)->first();
                    }
                    
                    // Get MSKU from existing barang or use SKU if not found
                    $msku = null;
                    if ($existingBarang) {
                        $msku = $existingBarang['msku'] ?? $sku;
                    }

                    // Check if detail already exists for this pembelian and nama_barang
                    $existingDetail = $this->detail
                        ->where('pembelian_id', $pembelianId)
                        ->where('nama_barang', $namaBarang)
                        ->where('sku', $sku)
                        ->first();

                    $subtotal = $hargaBeli * $qty;

                    if ($existingDetail) {
                        // Update existing detail
                        $this->detail->update($existingDetail['id'], [
                            'harga_beli' => $hargaBeli,
                            'harga_jual' => $hargaJual,
                            'qty' => $qty,
                            'subtotal' => $subtotal,
                            'jenis_pembelian' => $jenisPembelian,
                            'supplier_id' => $supplier ? $supplier['id'] : null,
                            'sku_supplier' => $skuSupplier,
                            'msku' => $msku, // Add MSKU to update
                        ]);
                    } else {
                        // Create new detail - use dummy barang_id for historical data
                        $this->detail->insert([
                            'pembelian_id' => $pembelianId,
                            'barang_id' => $barangId, // Use dummy ID for historical imports (no real barang linking)
                            'supplier_id' => $supplier ? $supplier['id'] : null,
                            'sku' => $sku,
                            'sku_supplier' => $skuSupplier,
                            'nama_barang' => $namaBarang,
                            'harga_beli' => $hargaBeli,
                            'harga_jual' => $hargaJual,
                            'qty' => $qty,
                            'subtotal' => $subtotal,
                            'jenis_pembelian' => $jenisPembelian,
                            'msku' => $msku, // Use MSKU from existing barang or SKU
                            'created_at' => date('Y-m-d H:i:s'),
                        ]);
                    }

                    log_message('debug', "Detail created for row " . ($i + 1) . " for barang: {$namaBarang}");

                    // Update pembelian total
                    $totalDetails = $this->detail->where('pembelian_id', $pembelianId)->findAll();
                    $grandTotal = array_sum(array_column($totalDetails, 'subtotal'));
                    $this->pembelian->update($pembelianId, ['total' => $grandTotal]);

                    // NOTE: No stock updates for historical data import
                    // This import is only for purchase history reference

                    $successCount++;

                } catch (\Exception $e) {
                    $errorCount++;
                    $errors[] = $e->getMessage();
                }
            }

            $message = "Import selesai. Berhasil: {$successCount}, Gagal: {$errorCount}";
            if (!empty($errors)) {
                $message .= ". Errors: " . implode("; ", array_slice($errors, 0, 5));
                if (count($errors) > 5) {
                    $message .= " (dan " . (count($errors) - 5) . " lagi)";
                }
            } else {
                $message .= ". Data masuk ke riwayat pembelian sebagai referensi (tidak ada perubahan stok).";
            }

            return redirect()->to('/inventarisasi/pembelian')->with('swal', [
                'icon' => $errorCount === 0 ? 'success' : 'warning',
                'title' => $errorCount === 0 ? 'Import Berhasil' : 'Import Sebagian Berhasil',
                'text' => $message
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->with('swal', [
                'icon' => 'error',
                'title' => 'Error',
                'text' => 'Terjadi kesalahan saat memproses file: ' . $e->getMessage()
            ]);
        }
    }

    /** Download Template Import Pembelian */
    public function template()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Headers sesuai urutan untuk import
        $headers = [
            'Tanggal',
            'No Faktur',
            'Nama/ID Supplier',
            'Nama Barang',
            'Qty',
            'Harga Beli',
            'Harga Jual',
            'Jenis Pembelian',
            'SKU Barang',
            'SKU Supplier',
            'Catatan'
        ];

        // Set headers
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        // Sample data - showing both supplier name and ID examples
        $sampleData = [
            [
                date('Y-m-d'),
                'PB' . date('Ymd') . '-0001',
                'Supplier A',
                'Kaos Polos Cotton',
                '50',
                '45000',
                '55000',
                'restok',
                'KC-001',
                'SUP-001',
                'Pembelian rutin bulan ini'
            ],
            [
                date('Y-m-d'),
                'PB' . date('Ymd') . '-0002',
                '1',
                'Celana Jeans Premium',
                '30',
                '125000',
                '150000',
                'barang_master_auto',
                'CJ-002',
                'SUP-002',
                'Produk baru dengan supplier ID 1'
            ]
        ];

        // Set sample data
        $row = 2;
        foreach ($sampleData as $data) {
            $col = 'A';
            foreach ($data as $value) {
                $sheet->setCellValue($col . $row, $value);
                $col++;
            }
            $row++;
        }

        // Auto-size columns
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Style header row
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4e73df'],
            ],
        ];
        $sheet->getStyle('A1:K1')->applyFromArray($headerStyle);

        // Download file
        $filename = 'template_import_pembelian.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    /** Get dummy barang ID for historical imports */
    private function getDummyBarangId()
    {
        static $dummyId = null;

        if ($dummyId === null) {
            // Look for existing dummy barang for historical imports
            $dummyBarang = $this->barang
                ->where('sku', 'HISTORICAL_IMPORT_DUMMY')
                ->where('branch_id', $this->currentBranchId())
                ->first();

            if ($dummyBarang) {
                $dummyId = $dummyBarang['id'];
            } else {
                // Create dummy barang for historical imports
                try {
                    $dummyData = [
                        'nama' => 'Historical Import Reference',
                        'sku' => 'HISTORICAL_IMPORT_DUMMY',
                        'harga_beli' => 0,
                        'harga_jual' => 0,
                        'stok' => 0,
                        'jenis_barang' => 'single',
                        'branch_id' => $this->currentBranchId(),
                        'supplier_id' => null,
                        'sku_supplier' => null,
                        'hidden' => 1, // Hide from inventory
                    ];

                    $dummyId = $this->barang->insert($dummyData);
                    log_message('info', "Dummy barang dibuat untuk import historis: ID {$dummyId}");
                } catch (\Exception $e) {
                    log_message('error', 'Gagal membuat dummy barang untuk import: ' . $e->getMessage());
                    $dummyId = 1; // Fallback to ID 1 if creation fails
                }
            }
        }

        return $dummyId;
    }
}
