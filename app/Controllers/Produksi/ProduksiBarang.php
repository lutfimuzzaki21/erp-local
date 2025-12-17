<?php
namespace App\Controllers\Produksi;

use App\Controllers\BaseController;
use App\Models\ProduksiModel;
use App\Models\ResepBarangProduksiModel;
use App\Models\BahanBakuModel;

class ProduksiBarang extends BaseController
{
    protected $produksiModel;
    protected $resepBarangProduksiModel;
    protected $bahanBakuModel;

    public function __construct()
    {
        $this->produksiModel = new ProduksiModel();
        $this->resepBarangProduksiModel = new ResepBarangProduksiModel();
        $this->bahanBakuModel = new BahanBakuModel();
    }

    // List produksi barang
    public function index()
    {
        $user = session('user');
        $plantId = $user['plant_id'] ?? session('current_plant_id');

        if (!$plantId) {
            return redirect()->to('/produksi/pilih-plant');
        }

        $data = [
            'produksi' => $this->produksiModel->getProduksiWithDetails($plantId),
            'resep_barang' => $this->resepBarangProduksiModel->getResepBarangWithDetails($plantId)
        ];

        return view('produksi/produksi_barang/index', $data);
    }

    // Form tambah
    public function create()
    {
        $data = [
            'resep_barang' => $this->resepBarangProduksiModel->findAll()
        ];
        return view('produksi/produksi_barang/create', $data);
    }

    // Simpan produksi baru
    public function store()
    {
        $resepBarangProduksiId = $this->request->getPost('resep_barang_produksi_id');
        $qtyProduksi = $this->request->getPost('qty_produksi');
        $tanggalMulai = $this->request->getPost('tanggal_mulai');
        $ongkosProduksi = $this->request->getPost('ongkos_produksi');

        // Hitung total ongkos
        $totalOngkos = $qtyProduksi * $ongkosProduksi;

        // Ambil data resep barang produksi
        $resepBarang = $this->resepBarangProduksiModel->find($resepBarangProduksiId);
        $hpp = $resepBarang['hpp'] ?? 0;

        // Hitung total HPP: (HPP per unit * qty produksi) + total ongkos
        $totalHpp = ($hpp * $qtyProduksi) + $totalOngkos;

        // Set initial status as 'draft' - not yet started
        $status = 'draft';

        // Hitung total bahan yang akan terpakai tanpa mengurangi stok
        $bahanBakuDipakai = $this->resepBarangProduksiModel->getBahanBakuByResep($resepBarangProduksiId);
        $totalBahanTerpakai = 0;

        foreach ($bahanBakuDipakai as $bahan) {
            $qtyDigunakan = $bahan['qty'] * $qtyProduksi;
            $totalBahanTerpakai += $qtyDigunakan;
        }

        $data = [
            'resep_barang_produksi_id' => $resepBarangProduksiId,
            'qty_produksi' => (int)$qtyProduksi,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => null, // Will be set when production is completed
            'ongkos_produksi' => $ongkosProduksi,
            'total_ongkos' => $totalOngkos,
            'hpp' => $hpp,
            'total_hpp' => $totalHpp,
            'total_bahan_terpakai' => $totalBahanTerpakai,
            'status' => $status,
            'plant_id' => session('current_plant_id') ?? 1,
            'user_id' => session('user')['id']
        ];

        $produksiId = $this->produksiModel->insert($data);

        return redirect()->to('/produksi/produksi-barang')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Produksi barang berhasil disimpan']);
    }

    private function updateDataBarangProduksi($resepBarangProduksiId, $qtyProduksi, $hpp, $ongkosProduksi = 0)
    {
        // Hitung HPP per unit untuk data barang produksi: HPP resep + ongkos per unit
        $hppPerUnit = $hpp + $ongkosProduksi;

        // Check if barang sudah ada
        $existingBarang = $this->produksiModel->getExistingBarangProduksi($resepBarangProduksiId);

        if ($existingBarang) {
            // Update stok yang ada
            $stokBaru = $existingBarang['stok'] + (int)$qtyProduksi;
            $this->produksiModel->updateBarangProduksi($existingBarang['id'], [
                'stok' => $stokBaru,
                'hpp' => $hppPerUnit
            ]);
        } else {
            // Insert barang baru
            $resepBarang = $this->resepBarangProduksiModel->find($resepBarangProduksiId);
            $this->produksiModel->insertBarangProduksi([
                'resep_barang_produksi_id' => $resepBarangProduksiId,
                'nama_barang' => $resepBarang['nama_barang'],
                'stok' => (int)$qtyProduksi,
                'hpp' => $hppPerUnit,
                'plant_id' => session('current_plant_id') ?? 1,
                'user_id' => session('user')['id']
            ]);
        }
    }

    // Verifikasi produksi (untuk admin/owner)
    public function verifikasi($id)
    {
        // Check if user is admin or owner
        $userRole = session('user')['role'];
        if (!in_array($userRole, ['admin', 'owner'])) {
            return redirect()->back()->with('swal', [
                'icon' => 'error',
                'title' => 'Akses Ditolak',
                'text' => 'Hanya admin atau owner yang dapat memverifikasi produksi'
            ]);
        }

        // Get produksi data
        $produksi = $this->produksiModel->find($id);
        if (!$produksi) {
            return redirect()->back()->with('swal', [
                'icon' => 'error',
                'title' => 'Data Tidak Ditemukan',
                'text' => 'Data produksi tidak ditemukan'
            ]);
        }

        if ($produksi['status'] !== 'pending_verification') {
            return redirect()->back()->with('swal', [
                'icon' => 'warning',
                'title' => 'Sudah Diverifikasi',
                'text' => 'Produksi ini sudah diverifikasi sebelumnya'
            ]);
        }

        // Kurangi stok bahan baku
        $bahanBakuDipakai = $this->resepBarangProduksiModel->getBahanBakuByResep($produksi['resep_barang_produksi_id']);

        foreach ($bahanBakuDipakai as $bahan) {
            $qtyDigunakan = $bahan['qty'] * $produksi['qty_produksi'];

            // Update stok bahan baku
            $bahanBaku = $this->bahanBakuModel->find($bahan['bahan_baku_id']);
            if ($bahanBaku) {
                $stokBaru = $bahanBaku['stok'] - $qtyDigunakan;
                $this->bahanBakuModel->update($bahan['bahan_baku_id'], ['stok' => $stokBaru]);
            }
        }

        // Update status produksi
        $this->produksiModel->update($id, ['status' => 'completed']);

        // Update atau insert ke data barang produksi
        $resepBarang = $this->resepBarangProduksiModel->find($produksi['resep_barang_produksi_id']);
        $this->updateDataBarangProduksi($produksi['resep_barang_produksi_id'], $produksi['qty_produksi'], $resepBarang['hpp'], $produksi['ongkos_produksi']);

        return redirect()->back()->with('swal', [
            'icon' => 'success',
            'title' => 'Berhasil',
            'text' => 'Produksi berhasil diverifikasi dan stok bahan baku telah dikurangi'
        ]);
    }

    // Mulai produksi
    public function mulaiProduksi($id)
    {
        // Get produksi data
        $produksi = $this->produksiModel->find($id);
        if (!$produksi) {
            return redirect()->back()->with('swal', [
                'icon' => 'error',
                'title' => 'Data Tidak Ditemukan',
                'text' => 'Data produksi tidak ditemukan'
            ]);
        }

        if ($produksi['status'] !== 'draft') {
            return redirect()->back()->with('swal', [
                'icon' => 'warning',
                'title' => 'Status Tidak Valid',
                'text' => 'Produksi ini sudah dimulai atau selesai'
            ]);
        }

        // Kurangi stok bahan baku
        $bahanBakuDipakai = $this->resepBarangProduksiModel->getBahanBakuByResep($produksi['resep_barang_produksi_id']);

        foreach ($bahanBakuDipakai as $bahan) {
            $qtyDigunakan = $bahan['qty'] * $produksi['qty_produksi'];

            // Update stok bahan baku
            $bahanBaku = $this->bahanBakuModel->find($bahan['bahan_baku_id']);
            if ($bahanBaku) {
                $stokBaru = $bahanBaku['stok'] - $qtyDigunakan;
                $this->bahanBakuModel->update($bahan['bahan_baku_id'], ['stok' => $stokBaru]);
            }
        }

        // Update status produksi menjadi in_progress
        $this->produksiModel->update($id, [
            'status' => 'in_progress',
            'tanggal_mulai' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('swal', [
            'icon' => 'success',
            'title' => 'Produksi Dimulai',
            'text' => 'Produksi berhasil dimulai dan stok bahan baku telah dikurangi'
        ]);
    }

    // Selesai produksi
    public function selesaiProduksi($id)
    {
        // Get produksi data
        $produksi = $this->produksiModel->find($id);
        if (!$produksi) {
            return redirect()->back()->with('swal', [
                'icon' => 'error',
                'title' => 'Data Tidak Ditemukan',
                'text' => 'Data produksi tidak ditemukan'
            ]);
        }

        if ($produksi['status'] !== 'in_progress') {
            return redirect()->back()->with('swal', [
                'icon' => 'warning',
                'title' => 'Status Tidak Valid',
                'text' => 'Produksi ini belum dimulai atau sudah selesai'
            ]);
        }

        // Get actual tanggal selesai from form submission
        $tanggalSelesai = $this->request->getPost('tanggal_selesai');
        if (!$tanggalSelesai) {
            $tanggalSelesai = date('Y-m-d');
        }

        // Update status produksi menjadi completed
        $this->produksiModel->update($id, [
            'status' => 'completed',
            'tanggal_selesai' => $tanggalSelesai
        ]);

        // Update atau insert ke data barang produksi
        $resepBarang = $this->resepBarangProduksiModel->find($produksi['resep_barang_produksi_id']);
        $this->updateDataBarangProduksi($produksi['resep_barang_produksi_id'], $produksi['qty_produksi'], $resepBarang['hpp'], $produksi['ongkos_produksi']);

        return redirect()->back()->with('swal', [
            'icon' => 'success',
            'title' => 'Produksi Selesai',
            'text' => 'Produksi berhasil diselesaikan dan barang telah ditambahkan ke inventaris'
        ]);
    }

    // Delete produksi
    public function delete($id)
    {
        // Get produksi data
        $produksi = $this->produksiModel->find($id);
        if (!$produksi) {
            return redirect()->back()->with('swal', [
                'icon' => 'error',
                'title' => 'Data Tidak Ditemukan',
                'text' => 'Data produksi tidak ditemukan'
            ]);
        }

        // Return bahan baku stock if production was started or completed
        if (in_array($produksi['status'], ['in_progress', 'completed'])) {
            // Get bahan baku used in this production
            $bahanBakuDipakai = $this->resepBarangProduksiModel->getBahanBakuByResep($produksi['resep_barang_produksi_id']);

            foreach ($bahanBakuDipakai as $bahan) {
                $qtyDigunakan = $bahan['qty'] * $produksi['qty_produksi'];

                // Return stock bahan baku
                $bahanBaku = $this->bahanBakuModel->find($bahan['bahan_baku_id']);
                if ($bahanBaku) {
                    $stokBaru = $bahanBaku['stok'] + $qtyDigunakan;
                    $this->bahanBakuModel->update($bahan['bahan_baku_id'], ['stok' => $stokBaru]);
                }
            }
        }

        // If production was completed, also reduce the finished goods stock
        if ($produksi['status'] === 'completed') {
            // Find the corresponding data_barang_produksi entry and reduce stock
            $finishedGoods = $this->produksiModel->getExistingBarangProduksi($produksi['resep_barang_produksi_id']);
            if ($finishedGoods && $finishedGoods['stok'] >= $produksi['qty_produksi']) {
                $stokBaru = $finishedGoods['stok'] - $produksi['qty_produksi'];
                // If stock becomes 0, delete the entry, otherwise update
                if ($stokBaru <= 0) {
                    $this->produksiModel->deleteBarangProduksi($finishedGoods['id']);
                } else {
                    $this->produksiModel->updateBarangProduksi($finishedGoods['id'], ['stok' => $stokBaru]);
                }
            }
        }

        // Delete the produksi record
        $this->produksiModel->delete($id);

        return redirect()->back()->with('swal', [
            'icon' => 'success',
            'title' => 'Berhasil Dihapus',
            'text' => 'Produksi berhasil dihapus dan stok bahan baku telah dikembalikan'
        ]);
    }
}