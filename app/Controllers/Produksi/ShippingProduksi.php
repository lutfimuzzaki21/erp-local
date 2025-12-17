<?php
namespace App\Controllers\Produksi;

use App\Controllers\BaseController;
use App\Models\DataBarangProduksiModel;
use App\Models\ShippingProduksiModel;
use App\Models\BranchModel;

class ShippingProduksi extends BaseController
{
    protected $dataBarangProduksiModel;
    protected $shippingProduksiModel;
    protected $branchModel;

    public function __construct()
    {
        $this->dataBarangProduksiModel = new DataBarangProduksiModel();
        $this->shippingProduksiModel = new ShippingProduksiModel();
        $this->branchModel = new BranchModel();
    }

    // List shipping produksi
    public function index()
    {
        $user = session('user');
        $plantId = $user['plant_id'] ?? session('current_plant_id');

        if (!$plantId) {
            return redirect()->to('/produksi/pilih-plant');
        }

        $data = [
            'shipping' => $this->shippingProduksiModel->getShippingWithDetails($plantId),
            'branches' => $this->branchModel->findAll(),
            'data_barang_produksi' => $this->dataBarangProduksiModel->getBarangByPlant($plantId)
        ];

        return view('produksi/shipping_produksi/index', $data);
    }

    // Form kirim barang
    public function create()
    {
        $user = session('user');
        $plantId = $user['plant_id'] ?? session('current_plant_id');

        if (!$plantId) {
            return redirect()->to('/produksi/pilih-plant');
        }

        $data = [
            'branches' => $this->branchModel->findAll(),
            'data_barang_produksi' => $this->dataBarangProduksiModel->getBarangByPlant($plantId)
        ];

        return view('produksi/shipping_produksi/create', $data);
    }

    // Kirim barang
    public function store()
    {
        $dataBarangProduksiId = $this->request->getPost('data_barang_produksi_id');
        $qty = $this->request->getPost('qty');
        $biayaLayanan = $this->request->getPost('biaya_layanan') ?? 0;
        $branchId = $this->request->getPost('branch_id');
        $tanggalKirim = $this->request->getPost('tanggal_kirim');
        $notes = $this->request->getPost('notes');

        // Validate stock availability
        $barang = $this->dataBarangProduksiModel->find($dataBarangProduksiId);
        if (!$barang || $barang['stok'] < $qty) {
            return redirect()->back()->with('swal', [
                'icon' => 'error',
                'title' => 'Stok Tidak Cukup',
                'text' => 'Stok barang tidak mencukupi untuk pengiriman'
            ]);
        }

        $data = [
            'data_barang_produksi_id' => $dataBarangProduksiId,
            'qty' => $qty,
            'biaya_layanan' => $biayaLayanan,
            'tanggal_kirim' => $tanggalKirim . ' ' . date('H:i:s'),
            'branch_id' => $branchId,
            'plant_id' => session('current_plant_id') ?? 1,
            'user_kirim_id' => session('user')['id'],
            'status' => 'pending',
            'notes' => $notes
        ];

        $shippingId = $this->shippingProduksiModel->insert($data);

        return redirect()->to('/produksi/shipping-produksi')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Barang berhasil dikirim ke branch']);
    }

    // Batalkan pengiriman
    public function cancel($id)
    {
        $shipping = $this->shippingProduksiModel->find($id);
        if (!$shipping) {
            return redirect()->back()->with('swal', [
                'icon' => 'error',
                'title' => 'Data Tidak Ditemukan'
            ]);
        }

        // Only allow cancellation if not received yet
        if ($shipping['status'] === 'received') {
            return redirect()->back()->with('swal', [
                'icon' => 'warning',
                'title' => 'Tidak Dapat Dibatalkan',
                'text' => 'Pengiriman sudah diterima oleh branch'
            ]);
        }

        $this->shippingProduksiModel->update($id, ['status' => 'cancelled']);

        return redirect()->back()->with('swal', [
            'icon' => 'success',
            'title' => 'Berhasil',
            'text' => 'Pengiriman berhasil dibatalkan'
        ]);
    }

    // Lihat Resi
    public function resi($id)
    {
        $shipping = $this->shippingProduksiModel
            ->select('shipping_produksi.id,
                      shipping_produksi.data_barang_produksi_id,
                      shipping_produksi.qty,
                      shipping_produksi.biaya_layanan,
                      shipping_produksi.tanggal_kirim,
                      shipping_produksi.tanggal_terima,
                      shipping_produksi.branch_id,
                      shipping_produksi.plant_id,
                      shipping_produksi.user_kirim_id,
                      shipping_produksi.user_terima_id,
                      shipping_produksi.status,
                      shipping_produksi.notes,
                      data_barang_produksi.nama_barang, 
                      data_barang_produksi.sku,
                      data_barang_produksi.hpp,
                      branches.name as branch_name,
                      branches.address as branch_address,
                      plants.name as plant_name,
                      plants.location as plant_address,
                      u1.username as user_kirim_name,
                      u2.username as user_terima_name')
            ->join('data_barang_produksi', 'data_barang_produksi.id = shipping_produksi.data_barang_produksi_id')
            ->join('branches', 'branches.id = shipping_produksi.branch_id')
            ->join('plants', 'plants.id = shipping_produksi.plant_id')
            ->join('users u1', 'u1.id = shipping_produksi.user_kirim_id', 'left')
            ->join('users u2', 'u2.id = shipping_produksi.user_terima_id', 'left')
            ->where('shipping_produksi.id', $id)
            ->first();

        if (!$shipping) {
            return redirect()->back()->with('swal', [
                'icon' => 'error',
                'title' => 'Data Tidak Ditemukan'
            ]);
        }

        $data = ['shipping' => $shipping];
        return view('produksi/shipping_produksi/resi', $data);
    }
}