<?php

namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\ReturSupplierModel;
use App\Models\BarangLogModel;

class ReturSupplier extends BaseController
{
    protected $barangModel;
    protected $returSupplierModel;
    protected $barangLogModel;
    protected $db;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->returSupplierModel = new ReturSupplierModel();
        $this->barangLogModel = new BarangLogModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if (!hasPermission('view_retur_supplier')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        // Get filters
        $filters = [
            'tanggal_awal' => $this->request->getVar('tanggal_awal'),
            'tanggal_akhir' => $this->request->getVar('tanggal_akhir'),
            'status' => $this->request->getVar('status'),
            'supplier_id' => $this->request->getVar('supplier_id'),
            'search' => $this->request->getVar('search'),
        ];

        // Set up the query
        $builder = $this->returSupplierModel->getAll($filters);
        
        // Get total count
        $totalCount = $builder->countAllResults(false);
        
        // Set up pagination
        $perPage = 10;
        $page = (int)($this->request->getVar('page_retur_supplier') ?? 1);
        
        // Get the paginated data
        $retur_list = $builder->paginate($perPage, 'retur_supplier');
        
        // Get the pager
        $pager = $this->returSupplierModel->pager;
        
        // Get suppliers for filter dropdown
        $db = \Config\Database::connect();
        $suppliers = $db->table('supplier')
            ->select('id, nama')
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();

        $data = [
            'title' => 'Retur Supplier',
            'retur_list' => $retur_list,
            'pager' => $pager,
            'suppliers' => $suppliers,
            'filters' => $filters,
            'currentPage' => $page,
            'perPage' => $perPage,
            'total' => $totalCount
        ];

        return view('inventarisasi/retur_supplier/index', $data);
    }

    public function create()
    {
        if (!hasPermission('create_retur_supplier')) {
            return redirect()->to('/inventarisasi/return-supplier')->with('error', 'Anda tidak memiliki akses untuk membuat retur supplier.');
        }

        // Ambil barang yang aktif (tidak hidden) dan memiliki stok
        $barang_list = $this->barangModel
            ->select('barang.*, supplier.nama as nama_supplier')
            ->join('supplier', 'supplier.id = barang.supplier_id', 'left')
            ->where('barang.hidden', 0)
            ->where('barang.stok >', 0)
            ->where('barang.branch_id', session('branch_filter'))
            ->orderBy('barang.nama', 'ASC')
            ->findAll();

        $data = [
            'title' => 'Buat Retur Supplier',
            'barang_list' => $barang_list
        ];

        return view('inventarisasi/retur_supplier/create', $data);
    }

    public function store()
    {
        if (!hasPermission('create_retur_supplier')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $rules = [
            'tanggal' => 'required',
            'alasan' => 'required',
            'barang_id' => 'required',
            'jumlah' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $barang_ids = $this->request->getPost('barang_id');
        $jumlah_list = $this->request->getPost('jumlah');
        $tanggal = $this->request->getPost('tanggal');
        $alasan = $this->request->getPost('alasan');

        if (empty($barang_ids)) {
            return redirect()->back()->with('error', 'Tidak ada barang yang dipilih');
        }

        $this->db->transStart();
        try {
            foreach ($barang_ids as $index => $barang_id) {
                $jumlah = $jumlah_list[$index];
                
                // Validasi stok
                $barang = $this->barangModel->find($barang_id);
                if ($jumlah > $barang['stok']) {
                    throw new \Exception("Jumlah retur untuk {$barang['nama']} melebihi stok yang tersedia");
                }

                // Insert retur data
                $data = [
                    'barang_id' => $barang_id,
                    'jumlah' => $jumlah,
                    'alasan' => $alasan,
                    'tanggal' => $tanggal,
                    'user_id' => session('user.id'),
                    'branch_id' => session('branch_filter')
                ];
                $data['status'] = 'pending';
                $this->returSupplierModel->insert($data);
            }

            $this->db->transCommit();
            return redirect()->to('/inventarisasi/return-supplier')->with('success', 'Retur supplier berhasil disimpan');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        if (!hasPermission('delete_retur_supplier')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus retur supplier.');
        }

        $retur = $this->returSupplierModel->find($id);
        if (!$retur) {
            return redirect()->back()->with('error', 'Data retur tidak ditemukan');
        }

        $this->db->transStart();
        try {
            // Hapus data retur
            $this->returSupplierModel->delete($id);
            
            // Kembalikan stok
            $barang = $this->barangModel->find($retur['barang_id']);
            $this->barangModel->update($retur['barang_id'], [
                'stok' => $barang['stok'] + $retur['jumlah']
            ]);

            $this->db->transCommit();
            return redirect()->to('/inventarisasi/return-supplier')->with('success', 'Retur supplier berhasil dihapus');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus retur');
        }
    }

    public function approve($id)
    {
        if (!hasPermission('approve_retur_supplier')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk approve retur supplier.');
        }

        // Check if user has admin/owner role
        if (!in_array(session('user.role'), ['admin', 'owner'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menyetujui retur');
        }

        $retur = $this->returSupplierModel->find($id);
        if (!$retur) {
            return redirect()->back()->with('error', 'Data retur tidak ditemukan');
        }

        if ($retur['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Retur ini sudah diproses sebelumnya');
        }

        $this->db->transStart();
        try {
            // Update status retur
            $this->returSupplierModel->update($id, [
                'status' => 'approved',
                'approved_by' => session('user.id'),
                'approved_at' => date('Y-m-d H:i:s')
            ]);

            // Get barang data untuk log
            $barang = $this->barangModel->find($retur['barang_id']);
            $stokSebelum = $barang['stok'];
            $newStok = max(0, $barang['stok'] - $retur['jumlah']);
            
            // Update stok barang
            $this->barangModel->update($retur['barang_id'], [
                'stok' => $newStok
            ]);

            // Catat ke barang_log
            $this->barangLogModel->insert([
                'barang_id' => $retur['barang_id'],
                'aksi' => 'update',
                'keterangan' => "Retur ke supplier: {$retur['alasan']}",
                'stok_awal' => $stokSebelum,
                'stok_akhir' => $newStok,
                'user_id' => session('user.id')
            ]);

            $this->db->transCommit();
            return redirect()->back()->with('success', 'Retur supplier berhasil disetujui');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyetujui retur');
        }
    }

    public function reject($id)
    {
        if (!hasPermission('approve_retur_supplier')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk reject retur supplier.');
        }

        // Check if user has admin/owner role
        if (!in_array(session('user.role'), ['admin', 'owner'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menolak retur');
        }

        $retur = $this->returSupplierModel->find($id);
        if (!$retur) {
            return redirect()->back()->with('error', 'Data retur tidak ditemukan');
        }

        if ($retur['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Retur ini sudah diproses sebelumnya');
        }

        $rejectReason = $this->request->getPost('reject_reason');
        if (empty($rejectReason)) {
            return redirect()->back()->with('error', 'Alasan penolakan harus diisi');
        }

        $this->db->transStart();
        try {
            // Update status retur
            $this->returSupplierModel->update($id, [
                'status' => 'rejected',
                'approved_by' => session('user.id'),
                'approved_at' => date('Y-m-d H:i:s'),
                'reject_reason' => $rejectReason
            ]);

            $this->db->transCommit();
            return redirect()->back()->with('success', 'Retur supplier berhasil ditolak');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menolak retur');
        }
    }

    public function cancel($id)
    {
        if (!hasPermission('cancel_retur_supplier')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $retur = $this->returSupplierModel->find($id);
        if (!$retur) {
            return redirect()->back()->with('error', 'Data retur tidak ditemukan');
        }

        // Hanya retur yang sudah approved yang bisa dibatalkan
        if ($retur['status'] !== 'approved') {
            return redirect()->back()->with('error', 'Hanya retur yang sudah disetujui yang bisa dibatalkan');
        }

        $cancelReason = $this->request->getPost('cancel_reason');
        if (empty($cancelReason)) {
            return redirect()->back()->with('error', 'Alasan pembatalan harus diisi');
        }

        $this->db->transStart();
        try {
            // Update status retur
            $this->returSupplierModel->update($id, [
                'status' => 'canceled',
                'canceled_by' => session('user.id'),
                'canceled_at' => date('Y-m-d H:i:s'),
                'cancel_reason' => $cancelReason
            ]);

            // Get barang data untuk log
            $barang = $this->barangModel->find($retur['barang_id']);
            $stokSebelum = $barang['stok'];
            $newStok = $barang['stok'] + $retur['jumlah']; // Tambahkan kembali qty yang dikembalikan
            
            // Update stok barang
            $this->barangModel->update($retur['barang_id'], [
                'stok' => $newStok
            ]);

            // Catat ke barang_log
            $this->barangLogModel->insert([
                'barang_id' => $retur['barang_id'],
                'aksi' => 'update',
                'keterangan' => "Pembatalan retur supplier: {$cancelReason}",
                'stok_awal' => $stokSebelum,
                'stok_akhir' => $newStok,
                'user_id' => session('user.id')
            ]);

            $this->db->transCommit();
            return redirect()->back()->with('success', 'Retur supplier berhasil dibatalkan dan stok dikembalikan');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membatalkan retur: ' . $e->getMessage());
        }
    }

    public function cetakRetur()
    {
        return view('inventarisasi/retur_supplier/cetak_modal');
    }

    public function exportPDF()
    {
        $tanggal_awal = $this->request->getPost('tanggal_awal');
        $tanggal_akhir = $this->request->getPost('tanggal_akhir');

        if (empty($tanggal_awal) || empty($tanggal_akhir)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tanggal awal dan tanggal akhir harus diisi'
            ]);
        }

        // Validasi tanggal
        if (strtotime($tanggal_awal) > strtotime($tanggal_akhir)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tanggal awal tidak boleh lebih besar dari tanggal akhir'
            ]);
        }

        // Get data retur dengan filter tanggal
        $filters = [
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir . ' 23:59:59',
            'show_all_branches' => true
        ];

        $builder = $this->returSupplierModel->getAll($filters);
        $retur_list = $builder->findAll();

        if (empty($retur_list)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tidak ada data retur untuk periode yang dipilih'
            ]);
        }

        // Persiapan data untuk PDF
        $data = [
            'title' => 'Laporan Retur Supplier',
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir,
            'retur_list' => $retur_list,
            'total_barang' => count($retur_list),
            'total_jumlah' => array_sum(array_column($retur_list, 'jumlah')),
            'tanggal_cetak' => date('d/m/Y H:i:s')
        ];

        try {
            // Generate PDF menggunakan DOMPDF
            $html = view('inventarisasi/retur_supplier/cetak_pdf', $data);
            
            $options = new \Dompdf\Options();
            $options->set('isRemoteEnabled', true);
            $options->set('isPhpEnabled', true);
            $options->set('defaultFont', 'Helvetica');
            
            $dompdf = new \Dompdf\Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            // Set filename
            $filename = 'Retur-Supplier-' . date('Ymd-His') . '.pdf';

            // Output PDF dengan header yang tepat
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: public, must-revalidate, max-age=0');
            header('Pragma: public');
            header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
            
            echo $dompdf->output();
            exit;
        } catch (\Exception $e) {
            log_message('error', 'Error generating PDF: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal generate PDF: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
}