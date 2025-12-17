<?php
namespace App\Controllers\Produksi;

use App\Controllers\BaseController;
use App\Models\PembelianBahanBakuModel;
use App\Models\BahanBakuModel;
use App\Models\SupplierModel;

class PembelianBahanBaku extends BaseController
{
    protected $pembelianBahanBakuModel;
    protected $bahanBakuModel;
    protected $supplierModel;

    public function __construct()
    {
        $this->pembelianBahanBakuModel = new PembelianBahanBakuModel();
        $this->bahanBakuModel = new BahanBakuModel();
        $this->supplierModel = new SupplierModel();
    }

    // List pembelian bahan baku
    public function index()
    {
        $user = session('user');
        $plantId = $user['plant_id'] ?? session('current_plant_id');

        if (!$plantId) {
            return redirect()->to('/produksi/pilih-plant');
        }

        $data = [
            'pembelian' => $this->pembelianBahanBakuModel->getPembelianWithDetails($plantId),
            'suppliers' => $this->supplierModel->findAll(),
            'pembelianBahanBakuModel' => $this->pembelianBahanBakuModel
        ];

        return view('produksi/pembelian_bahan_baku/index', $data);
    }

    // Form tambah
    public function create()
    {
        $data = [
            'bahan_baku' => $this->bahanBakuModel->findAll(),
            'suppliers' => $this->supplierModel->findAll()
        ];
        return view('produksi/pembelian_bahan_baku/create', $data);
    }

    // Simpan pembelian baru
    public function store()
    {
        $supplierId = $this->request->getPost('supplier_id');

        $data = [
            'tanggal' => $this->request->getPost('tanggal'),
            'supplier_id' => $supplierId ?: null, // Allow null for supplier
            'total' => $this->request->getPost('total'),
            'status_verifikasi' => 'pending',
            'plant_id' => session('current_plant_id') ?? 1,
            'user_id' => session('user')['id']
        ];

        $pembelianId = $this->pembelianBahanBakuModel->insert($data);

        // Simpan detail pembelian
        $bahanBakuIds = $this->request->getPost('bahan_baku_id');
        $qtyArray = $this->request->getPost('qty');
        $hargaArray = $this->request->getPost('harga');

        if ($bahanBakuIds) {
            foreach ($bahanBakuIds as $key => $bahanBakuId) {
                $detailData = [
                    'pembelian_id' => $pembelianId,
                    'bahan_baku_id' => $bahanBakuId,
                    'qty' => $qtyArray[$key],
                    'harga' => $hargaArray[$key],
                    'subtotal' => $qtyArray[$key] * $hargaArray[$key]
                ];
                $this->pembelianBahanBakuModel->insertDetail($detailData);
            }
        }

        return redirect()->to('/produksi/pembelian-bahan-baku')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Pembelian bahan baku berhasil ditambahkan']);
    }

    // Verifikasi pembelian
    public function verifikasi($id)
    {
        // Update status pembelian
        $this->pembelianBahanBakuModel->update($id, [
            'status_verifikasi' => 'approved',
            'tanggal_verifikasi' => date('Y-m-d H:i:s')
        ]);

        // Tambahkan stok ke bahan baku
        $details = $this->pembelianBahanBakuModel->getPembelianDetail($id);
        foreach ($details as $detail) {
            // Update stok bahan baku
            $currentBahanBaku = $this->bahanBakuModel->find($detail['bahan_baku_id']);
            if ($currentBahanBaku) {
                $newStok = $currentBahanBaku['stok'] + $detail['qty'];
                $this->bahanBakuModel->update($detail['bahan_baku_id'], [
                    'stok' => $newStok,
                    'harga' => $detail['harga'] // Update harga juga jika berubah
                ]);
            }
        }

        return redirect()->back()
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Pembelian berhasil diverifikasi dan stok bahan baku telah diperbarui']);
    }

    // Hapus pembelian
    public function delete($id)
    {
        $this->pembelianBahanBakuModel->delete($id);

        return redirect()->back()
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Pembelian berhasil dihapus']);
    }
}