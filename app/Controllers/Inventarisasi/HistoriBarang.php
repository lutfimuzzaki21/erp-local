<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\BarangLogModel;
use App\Models\BranchModel;

class HistoriBarang extends BaseController
{
    protected $barangModel;
    protected $barangLogModel;
    protected $branchModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->barangLogModel = new BarangLogModel();
        $this->branchModel = new BranchModel();
    }

    public function index()
    {
        if (!hasPermission('view_laporan')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $user = session('user');
        $userRole = $user['role'] ?? '';
        
        // Get current branch
        if (in_array($userRole, ['admin', 'owner'])) {
            $branchId = $this->request->getGet('branch_id') ?? session('branch_filter') ?? 1;
        } else {
            $branchId = $user['branch_id'] ?? 1;
        }

        // Get filter parameters
        $filters = [
            'branch_id' => $branchId,
            'start_date' => $this->request->getGet('start_date') ?? date('Y-11-01'), // Default: 1 November tahun ini
            'end_date' => $this->request->getGet('end_date') ?? date('Y-m-d'),
        ];

        // Get histori data (agregat per tanggal)
        $historiData = $this->getHistoriData($filters);

        // Get all barang for dropdown
        $allBarang = $this->barangModel
            ->where('branch_id', $branchId)
            ->where('hidden', 0)
            ->orderBy('nama', 'ASC')
            ->findAll();

        // Get branches for admin/owner
        $branches = [];
        if (in_array($userRole, ['admin', 'owner'])) {
            $branches = $this->branchModel->findAll();
        }

        $data = [
            'title' => 'Histori Barang',
            'filters' => $filters,
            'historiData' => $historiData,
            'allBarang' => $allBarang,
            'branches' => $branches,
            'userRole' => $userRole,
            'selectedBranchId' => $branchId
        ];

        return view('inventarisasi/histori_barang/index', $data);
    }

    private function getHistoriData($filters)
    {
        $db = \Config\Database::connect();
        $startDate = $filters['start_date'];
        $endDate = $filters['end_date'];
        $branchId = $filters['branch_id'];
        
        // Query untuk mendapatkan AGREGAT per tanggal (total semua barang)
        // HANYA transaksi yang sudah VERIFIED/APPROVED
        // Ambil langsung dari tabel transaksi, bukan dari barang_log
        $query = "
            SELECT 
                tanggal_transaksi as tanggal,
                SUM(pembelian_qty) as pembelian_qty,
                SUM(pembelian_nilai) as pembelian_nilai,
                SUM(penjualan_qty) as penjualan_qty,
                SUM(penjualan_nilai) as penjualan_nilai,
                SUM(barang_masuk_qty) as barang_masuk_qty,
                SUM(barang_masuk_nilai) as barang_masuk_nilai,
                SUM(barang_keluar_qty) as barang_keluar_qty,
                SUM(barang_keluar_nilai) as barang_keluar_nilai,
                SUM(penyesuaian_qty) as penyesuaian_qty,
                SUM(penyesuaian_nilai) as penyesuaian_nilai
            FROM (
                -- Pembelian yang sudah VERIFIED (dari pembelian_detail dengan harga transaksi)
                SELECT 
                    DATE(p.tanggal) as tanggal_transaksi,
                    SUM(pd.qty) as pembelian_qty,
                    SUM(pd.qty * pd.harga_jual) as pembelian_nilai,
                    0 as penjualan_qty,
                    0 as penjualan_nilai,
                    0 as barang_masuk_qty,
                    0 as barang_masuk_nilai,
                    0 as barang_keluar_qty,
                    0 as barang_keluar_nilai,
                    0 as penyesuaian_qty,
                    0 as penyesuaian_nilai
                FROM pembelian_detail pd
                INNER JOIN pembelian p ON pd.pembelian_id = p.id
                INNER JOIN barang b ON pd.barang_id = b.id
                WHERE p.status_verifikasi = 'disetujui'
                AND b.branch_id = ?
                AND b.hidden = 0
                AND p.tanggal BETWEEN ? AND ?
                GROUP BY DATE(p.tanggal)
                
                UNION ALL
                
                -- Penjualan yang sudah VERIFIED (dari detail_penjualan)
                SELECT 
                    DATE(rp.tanggal) as tanggal_transaksi,
                    0 as pembelian_qty,
                    0 as pembelian_nilai,
                    SUM(dp.qty) as penjualan_qty,
                    SUM(dp.qty * dp.harga_jual) as penjualan_nilai,
                    0 as barang_masuk_qty,
                    0 as barang_masuk_nilai,
                    0 as barang_keluar_qty,
                    0 as barang_keluar_nilai,
                    0 as penyesuaian_qty,
                    0 as penyesuaian_nilai
                FROM detail_penjualan dp
                INNER JOIN riwayat_penjualan rp ON dp.riwayat_id = rp.id
                WHERE rp.verifikasi = 1
                AND rp.branch_id = ?
                AND rp.tanggal BETWEEN ? AND ?
                GROUP BY DATE(rp.tanggal)
                
                UNION ALL
                
                -- Return konsumen (barang masuk dari returns yang approved)
                SELECT 
                    DATE(r.tanggal) as tanggal_transaksi,
                    0 as pembelian_qty,
                    0 as pembelian_nilai,
                    0 as penjualan_qty,
                    0 as penjualan_nilai,
                    SUM(rd.qty_return) as barang_masuk_qty,
                    SUM(rd.qty_return * b.harga_jual) as barang_masuk_nilai,
                    0 as barang_keluar_qty,
                    0 as barang_keluar_nilai,
                    0 as penyesuaian_qty,
                    0 as penyesuaian_nilai
                FROM return_details rd
                INNER JOIN returns r ON rd.return_id = r.id
                INNER JOIN barang b ON rd.barang_id = b.id
                WHERE r.status_verifikasi = 'disetujui'
                AND r.status_barang = 'dijual_kembali'
                AND b.branch_id = ?
                AND b.hidden = 0
                AND r.tanggal BETWEEN ? AND ?
                GROUP BY DATE(r.tanggal)
                
                UNION ALL
                
                -- Return ke supplier (barang keluar dari retur_supplier yang approved)
                SELECT 
                    DATE(rs.tanggal) as tanggal_transaksi,
                    0 as pembelian_qty,
                    0 as pembelian_nilai,
                    0 as penjualan_qty,
                    0 as penjualan_nilai,
                    0 as barang_masuk_qty,
                    0 as barang_masuk_nilai,
                    SUM(rs.jumlah) as barang_keluar_qty,
                    SUM(rs.jumlah * b.harga_jual) as barang_keluar_nilai,
                    0 as penyesuaian_qty,
                    0 as penyesuaian_nilai
                FROM retur_supplier rs
                INNER JOIN barang b ON rs.barang_id = b.id
                WHERE rs.status = 'approved'
                AND b.branch_id = ?
                AND b.hidden = 0
                AND rs.tanggal BETWEEN ? AND ?
                GROUP BY DATE(rs.tanggal)
                
                UNION ALL
                
                -- Stok opname (adjustment dari tanggal stok_opname)
                SELECT 
                    so.tanggal as tanggal_transaksi,
                    0 as pembelian_qty,
                    0 as pembelian_nilai,
                    0 as penjualan_qty,
                    0 as penjualan_nilai,
                    0 as barang_masuk_qty,
                    0 as barang_masuk_nilai,
                    0 as barang_keluar_qty,
                    0 as barang_keluar_nilai,
                    SUM(bl.stok_akhir - bl.stok_awal) as penyesuaian_qty,
                    SUM((bl.stok_akhir - bl.stok_awal) * b.harga_jual) as penyesuaian_nilai
                FROM stok_opname so
                INNER JOIN barang_log bl ON bl.aksi = 'adjustment' AND bl.keterangan LIKE CONCAT('%', so.nama_opname, '%')
                INNER JOIN barang b ON bl.barang_id = b.id
                WHERE so.status = 'approved'
                AND b.branch_id = ?
                AND b.hidden = 0
                AND so.tanggal BETWEEN ? AND ?
                GROUP BY so.tanggal
            ) AS combined
            GROUP BY tanggal_transaksi
            ORDER BY tanggal_transaksi DESC
        ";

        $result = $db->query($query, [
            $branchId, $startDate, $endDate, // pembelian
            $branchId, $startDate, $endDate, // penjualan
            $branchId, $startDate, $endDate, // return konsumen
            $branchId, $startDate, $endDate, // return supplier
            $branchId, $startDate, $endDate  // stok opname
        ]);
        $historiData = $result->getResultArray();

        // Get stok saat ini (stok akhir untuk hari terakhir)
        // PENTING: Filter stok > 0 sama seperti dashboard untuk konsistensi
        $stokSekarangQty = $db->query("SELECT SUM(stok) as total FROM barang WHERE branch_id = ? AND stok > 0 AND hidden = 0", [$branchId])->getRow()->total ?? 0;
        $stokSekarangNilai = $db->query("SELECT SUM(stok * harga_jual) as total FROM barang WHERE branch_id = ? AND stok > 0 AND hidden = 0", [$branchId])->getRow()->total ?? 0;

        // Hitung stok awal dan stok akhir untuk setiap tanggal
        // MULAI dari hari TERAKHIR (terbaru) dengan stok_akhir = stok saat ini (dari database)
        // Stok akhir HARUS SELALU = stok dari database, tidak dihitung dari transaksi
        foreach ($historiData as $idx => &$row) {
            // Barang awal selalu 0 (hanya tercatat saat import)
            $row['barang_awal_qty'] = 0;
            $row['barang_awal_nilai'] = 0;
            
            if ($idx === 0) {
                // Hari terakhir (paling baru): stok akhir = stok saat ini dari database
                $row['stok_akhir'] = $stokSekarangQty;
                $row['stok_akhir_nilai'] = $stokSekarangNilai;
                
                // Stok awal = stok akhir - pembelian + penjualan - barang_masuk + barang_keluar - penyesuaian
                $row['stok_awal'] = $row['stok_akhir'] - $row['pembelian_qty'] + $row['penjualan_qty'] 
                                  - $row['barang_masuk_qty'] + $row['barang_keluar_qty'] - $row['penyesuaian_qty'];
                
                // Stok awal nilai = stok akhir nilai - pergerakan nilai hari ini
                $row['stok_awal_nilai'] = $row['stok_akhir_nilai'] - $row['pembelian_nilai'] + $row['penjualan_nilai'] 
                                        - $row['barang_masuk_nilai'] + $row['barang_keluar_nilai'] - $row['penyesuaian_nilai'];
            } else {
                // Hari sebelumnya: stok akhir = stok awal hari besok
                $row['stok_akhir'] = $historiData[$idx - 1]['stok_awal'];
                $row['stok_akhir_nilai'] = $historiData[$idx - 1]['stok_awal_nilai'];
                
                // Stok awal = stok akhir - pergerakan hari ini
                $row['stok_awal'] = $row['stok_akhir'] - $row['pembelian_qty'] + $row['penjualan_qty'] 
                                  - $row['barang_masuk_qty'] + $row['barang_keluar_qty'] - $row['penyesuaian_qty'];
                
                // Stok awal nilai = stok akhir nilai - pergerakan nilai hari ini
                $row['stok_awal_nilai'] = $row['stok_akhir_nilai'] - $row['pembelian_nilai'] + $row['penjualan_nilai'] 
                                        - $row['barang_masuk_nilai'] + $row['barang_keluar_nilai'] - $row['penyesuaian_nilai'];
            }
        }

        return $historiData;
    }
    
    /**
     * Get detail barang per tanggal untuk modal
     */
    public function getDetailBarang()
    {
        // Set JSON response header
        $this->response->setContentType('application/json');
        
        if (!hasPermission('view_laporan')) {
            return $this->response->setJSON(['success' => false, 'message' => 'No access'])->setStatusCode(403);
        }

        $tanggal = $this->request->getGet('tanggal');
        $branchId = $this->request->getGet('branch_id');

        if (!$tanggal || !$branchId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Parameter tidak lengkap: tanggal=' . $tanggal . ', branch_id=' . $branchId])->setStatusCode(400);
        }
        
        try {

        $db = \Config\Database::connect();
        
        // Get semua barang yang ada aktivitas di tanggal ini (HANYA transaksi verified/approved)
        // Ambil langsung dari tabel detail transaksi dengan nilai yang sudah dihitung
        $query = "
            SELECT 
                barang_id,
                barang_nama,
                sku,
                stok_saat_ini,
                harga_jual,
                SUM(pembelian) as pembelian,
                SUM(penjualan) as penjualan,
                SUM(barang_masuk) as barang_masuk,
                SUM(barang_keluar) as barang_keluar,
                SUM(penyesuaian) as penyesuaian,
                SUM(nilai_pembelian) as nilai_pembelian,
                SUM(nilai_penjualan) as nilai_penjualan,
                SUM(nilai_barang_masuk) as nilai_barang_masuk,
                SUM(nilai_barang_keluar) as nilai_barang_keluar,
                SUM(nilai_penyesuaian) as nilai_penyesuaian
            FROM (
                -- Pembelian verified (dari pembelian_detail dengan harga transaksi)
                SELECT 
                    b.id as barang_id,
                    b.nama as barang_nama,
                    b.sku,
                    b.stok as stok_saat_ini,
                    b.harga_jual,
                    SUM(pd.qty) as pembelian,
                    0 as penjualan,
                    0 as barang_masuk,
                    0 as barang_keluar,
                    0 as penyesuaian,
                    SUM(pd.qty * pd.harga_jual) as nilai_pembelian,
                    0 as nilai_penjualan,
                    0 as nilai_barang_masuk,
                    0 as nilai_barang_keluar,
                    0 as nilai_penyesuaian
                FROM pembelian_detail pd
                INNER JOIN pembelian p ON pd.pembelian_id = p.id
                INNER JOIN barang b ON pd.barang_id = b.id
                WHERE p.status_verifikasi = 'disetujui'
                AND b.branch_id = ?
                AND DATE(p.tanggal) = ?
                AND b.hidden = 0
                GROUP BY b.id, b.nama, b.sku, b.stok, b.harga_jual
                
                UNION ALL
                
                -- Penjualan verified (dari detail_penjualan dengan harga transaksi)
                SELECT 
                    b.id as barang_id,
                    b.nama as barang_nama,
                    b.sku,
                    b.stok as stok_saat_ini,
                    b.harga_jual,
                    0 as pembelian,
                    SUM(dp.qty) as penjualan,
                    0 as barang_masuk,
                    0 as barang_keluar,
                    0 as penyesuaian,
                    0 as nilai_pembelian,
                    SUM(dp.qty * dp.harga_jual) as nilai_penjualan,
                    0 as nilai_barang_masuk,
                    0 as nilai_barang_keluar,
                    0 as nilai_penyesuaian
                FROM detail_penjualan dp
                INNER JOIN riwayat_penjualan rp ON dp.riwayat_id = rp.id
                LEFT JOIN barang b ON dp.sku = b.sku AND b.branch_id = rp.branch_id
                WHERE rp.verifikasi = 1
                AND rp.branch_id = ?
                AND DATE(rp.tanggal) = ?
                AND (b.hidden = 0 OR b.id IS NULL)
                GROUP BY b.id, b.nama, b.sku, b.stok, b.harga_jual
                
                UNION ALL
                
                -- Return konsumen (barang masuk dari returns yang approved)
                SELECT 
                    b.id as barang_id,
                    b.nama as barang_nama,
                    b.sku,
                    b.stok as stok_saat_ini,
                    b.harga_jual,
                    0 as pembelian,
                    0 as penjualan,
                    SUM(rd.qty_return) as barang_masuk,
                    0 as barang_keluar,
                    0 as penyesuaian,
                    0 as nilai_pembelian,
                    0 as nilai_penjualan,
                    SUM(rd.qty_return * b.harga_jual) as nilai_barang_masuk,
                    0 as nilai_barang_keluar,
                    0 as nilai_penyesuaian
                FROM return_details rd
                INNER JOIN returns r ON rd.return_id = r.id
                INNER JOIN barang b ON rd.barang_id = b.id
                WHERE r.status_verifikasi = 'disetujui'
                AND r.status_barang = 'dijual_kembali'
                AND b.branch_id = ?
                AND DATE(r.tanggal) = ?
                AND b.hidden = 0
                GROUP BY b.id, b.nama, b.sku, b.stok, b.harga_jual
                
                UNION ALL
                
                -- Return ke supplier (barang keluar dari retur_supplier yang approved)
                SELECT 
                    b.id as barang_id,
                    b.nama as barang_nama,
                    b.sku,
                    b.stok as stok_saat_ini,
                    b.harga_jual,
                    0 as pembelian,
                    0 as penjualan,
                    0 as barang_masuk,
                    SUM(rs.jumlah) as barang_keluar,
                    0 as penyesuaian,
                    0 as nilai_pembelian,
                    0 as nilai_penjualan,
                    0 as nilai_barang_masuk,
                    SUM(rs.jumlah * b.harga_jual) as nilai_barang_keluar,
                    0 as nilai_penyesuaian
                FROM retur_supplier rs
                INNER JOIN barang b ON rs.barang_id = b.id
                WHERE rs.status = 'approved'
                AND b.branch_id = ?
                AND DATE(rs.tanggal) = ?
                AND b.hidden = 0
                GROUP BY b.id, b.nama, b.sku, b.stok, b.harga_jual
                
                UNION ALL
                
                -- Stok opname (adjustment dari stok_opname)
                SELECT 
                    b.id as barang_id,
                    b.nama as barang_nama,
                    b.sku,
                    b.stok as stok_saat_ini,
                    b.harga_jual,
                    0 as pembelian,
                    0 as penjualan,
                    0 as barang_masuk,
                    0 as barang_keluar,
                    SUM(bl.stok_akhir - bl.stok_awal) as penyesuaian,
                    0 as nilai_pembelian,
                    0 as nilai_penjualan,
                    0 as nilai_barang_masuk,
                    0 as nilai_barang_keluar,
                    SUM((bl.stok_akhir - bl.stok_awal) * b.harga_jual) as nilai_penyesuaian
                FROM stok_opname so
                INNER JOIN barang_log bl ON bl.aksi = 'adjustment' AND bl.keterangan LIKE CONCAT('%', so.nama_opname, '%')
                INNER JOIN barang b ON bl.barang_id = b.id
                WHERE so.status = 'approved'
                AND b.branch_id = ?
                AND so.tanggal = ?
                AND b.hidden = 0
                GROUP BY b.id, b.nama, b.sku, b.stok, b.harga_jual
            ) AS combined
            GROUP BY barang_id, barang_nama, sku, stok_saat_ini, harga_jual
            ORDER BY barang_nama ASC
        ";

        $result = $db->query($query, [
            $branchId, $tanggal, // pembelian
            $branchId, $tanggal, // penjualan
            $branchId, $tanggal, // return konsumen
            $branchId, $tanggal, // return supplier
            $branchId, $tanggal  // stok opname
        ]);
        $barangList = $result->getResultArray();

        // Nilai sudah dihitung di query, tidak perlu kalkulasi lagi
        // Untuk penjualan sudah menggunakan dp.harga_jual (harga saat transaksi)

        return $this->response->setJSON([
            'success' => true,
            'data' => $barangList,
            'tanggal' => $tanggal,
            'total' => count($barangList)
        ]);
        
        } catch (\Exception $e) {
            log_message('error', 'getDetailBarang error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
    
    /**
     * Get detail transaksi untuk modal
     */
    public function getDetail()
    {
        if (!hasPermission('view_laporan')) {
            return $this->response->setJSON(['success' => false, 'message' => 'No access']);
        }

        $barangId = $this->request->getGet('barang_id');
        $tanggal = $this->request->getGet('tanggal');
        $jenis = $this->request->getGet('jenis'); // pembelian, penjualan, barang_masuk, barang_keluar, penyesuaian

        if (!$barangId || !$tanggal || !$jenis) {
            return $this->response->setJSON(['success' => false, 'message' => 'Parameter tidak lengkap']);
        }

        $db = \Config\Database::connect();
        
        // Map jenis ke query yang sesuai (ambil dari tabel detail transaksi)
        if ($jenis === 'pembelian') {
            // Pembelian: dari pembelian_detail
            $query = "SELECT 
                        pd.id,
                        pd.qty as perubahan,
                        p.no_faktur,
                        p.tanggal as tanggal_transaksi,
                        p.created_at as tanggal_dibuat,
                        p.verified_at as tanggal_verifikasi,
                        b.nama as barang_nama,
                        b.harga_jual,
                        CONCAT('Pembelian #', p.id, ' - ', p.no_faktur) as keterangan,
                        p.verified_by as user_name
                    FROM pembelian_detail pd
                    INNER JOIN pembelian p ON pd.pembelian_id = p.id
                    INNER JOIN barang b ON pd.barang_id = b.id
                    WHERE pd.barang_id = ?
                    AND p.status_verifikasi = 'disetujui'
                    AND DATE(p.tanggal) = ?
                    ORDER BY p.tanggal ASC, p.created_at ASC";
            
        } elseif ($jenis === 'penjualan') {
            // Penjualan: dari detail_penjualan
            $query = "SELECT 
                        dp.id,
                        dp.qty as perubahan,
                        rp.order_id,
                        rp.tanggal as tanggal_transaksi,
                        rp.created_at as tanggal_dibuat,
                        rp.verified_at as tanggal_verifikasi,
                        b.nama as barang_nama,
                        b.harga_jual,
                        CONCAT('Penjualan Order: ', rp.order_id) as keterangan,
                        rp.verified_by as user_name
                    FROM detail_penjualan dp
                    INNER JOIN riwayat_penjualan rp ON dp.riwayat_id = rp.id
                    INNER JOIN barang b ON dp.sku = b.sku AND b.branch_id = rp.branch_id
                    WHERE b.id = ?
                    AND rp.verifikasi = 1
                    AND DATE(rp.tanggal) = ?
                    ORDER BY rp.tanggal ASC, rp.created_at ASC";
            
        } elseif ($jenis === 'barang_keluar') {
            // Barang keluar: Return ke supplier, JOIN ke retur_supplier
            $query = "SELECT 
                        bl.id,
                        bl.aksi,
                        bl.stok_awal,
                        bl.stok_akhir,
                        (bl.stok_akhir - bl.stok_awal) as perubahan,
                        bl.keterangan,
                        rs.tanggal as tanggal_transaksi,
                        bl.created_at as tanggal_verifikasi,
                        u.username,
                        b.harga_jual,
                        rs.alasan
                    FROM barang_log bl
                    LEFT JOIN users u ON bl.user_id = u.id
                    LEFT JOIN barang b ON bl.barang_id = b.id
                    INNER JOIN retur_supplier rs ON bl.barang_id = rs.barang_id
                    WHERE bl.barang_id = ?
                    AND bl.aksi = 'update'
                    AND bl.keterangan LIKE '%Retur ke supplier%'
                    AND DATE(rs.tanggal) = ?
                    AND rs.status = 'approved'
                    ORDER BY rs.tanggal ASC, bl.created_at ASC";
            
        } else {
            // Barang masuk & penyesuaian
            if ($jenis === 'barang_masuk') {
                // Barang masuk: return_dijual_kembali - gunakan created_at
                $query = "SELECT 
                            bl.id,
                            bl.aksi,
                            bl.stok_awal,
                            bl.stok_akhir,
                            (bl.stok_akhir - bl.stok_awal) as perubahan,
                            bl.keterangan,
                            bl.created_at as tanggal_transaksi,
                            bl.created_at as tanggal_verifikasi,
                            u.username,
                            b.harga_jual
                        FROM barang_log bl
                        LEFT JOIN users u ON bl.user_id = u.id
                        LEFT JOIN barang b ON bl.barang_id = b.id
                        WHERE bl.barang_id = ?
                        AND DATE(bl.created_at) = ?
                        AND bl.aksi = 'return_dijual_kembali'
                        ORDER BY bl.created_at ASC";
            } else {
                // Penyesuaian: adjustment - gunakan tanggal dari stok_opname
                $query = "SELECT 
                            bl.id,
                            bl.aksi,
                            bl.stok_awal,
                            bl.stok_akhir,
                            (bl.stok_akhir - bl.stok_awal) as perubahan,
                            bl.keterangan,
                            so.tanggal as tanggal_transaksi,
                            so.verified_at as tanggal_verifikasi,
                            u.username,
                            b.harga_jual,
                            so.nama_opname
                        FROM barang_log bl
                        INNER JOIN stok_opname so ON bl.aksi = 'adjustment' AND bl.keterangan LIKE CONCAT('%', so.nama_opname, '%')
                        LEFT JOIN users u ON so.verified_by = u.id
                        LEFT JOIN barang b ON bl.barang_id = b.id
                        WHERE bl.barang_id = ?
                        AND so.tanggal = ?
                        AND so.status = 'approved'
                        ORDER BY bl.created_at ASC";
            }
        }

        $result = $db->query($query, [$barangId, $tanggal]);
        $details = $result->getResultArray();

        // Hitung nilai untuk setiap detail
        foreach ($details as &$detail) {
            $detail['nilai'] = abs($detail['perubahan']) * ($detail['harga_jual'] ?? 0);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => $details,
            'jenis' => $jenis
        ]);
    }

    public function export()
    {
        if (!hasPermission('view_laporan')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        // Export ke Excel atau PDF bisa ditambahkan nanti
        return redirect()->back()->with('info', 'Fitur export akan segera hadir');
    }
}
