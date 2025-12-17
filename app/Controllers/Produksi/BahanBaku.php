<?php
namespace App\Controllers\Produksi;

use App\Controllers\BaseController;
use App\Models\BahanBakuModel;
use App\Models\SatuanModel;
use App\Models\PlantModel;

class BahanBaku extends BaseController
{
    protected $bahanBakuModel;
    protected $satuanModel;
    protected $plantModel;

    public function __construct()
    {
        $this->bahanBakuModel = new BahanBakuModel();
        $this->satuanModel = new SatuanModel();
        $this->plantModel = new PlantModel();
    }

    // List bahan baku
    public function index()
    {
        $user = session('user');
        $plantId = $user['plant_id'] ?? session('current_plant_id');

        if (!$plantId) {
            return redirect()->to('/produksi/pilih-plant');
        }

        $data = [
            'bahan_baku' => $this->bahanBakuModel->getBahanBakuWithSatuan($plantId),
            'satuan' => $this->satuanModel->findAll(),
            'current_plant' => $this->plantModel->find($plantId)
        ];

        return view('produksi/bahan_baku/index', $data);
    }

    // Form tambah
    public function create()
    {
        $data = [
            'satuan' => $this->satuanModel->findAll(),
            'plants' => $this->plantModel->findAll()
        ];
        return view('produksi/bahan_baku/create', $data);
    }

    // Simpan bahan baku baru
    public function store()
    {
        $lastBahanBaku = $this->bahanBakuModel->orderBy('id', 'DESC')->first();
        $nextNumber = $lastBahanBaku ? ((int)substr($lastBahanBaku['kode'], 2)) + 1 : 1;
        $kode = 'BB' . str_pad((string)$nextNumber, 3, '0', STR_PAD_LEFT);

        $this->bahanBakuModel->insert([
            'kode'        => $kode,
            'nama'        => $this->request->getPost('nama'),
            'satuan_id'   => $this->request->getPost('satuan_id'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok') ?? 0,
            'plant_id'    => $this->request->getPost('plant_id'),
            'keterangan'  => $this->request->getPost('keterangan'),
            'user_id'     => session('user')['id'],
        ]);

        return redirect()->to('/produksi/bahan-baku')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Bahan baku berhasil ditambahkan']);
    }

    // Form edit
    public function edit($id)
    {
        $data = [
            'bahan_baku' => $this->bahanBakuModel->find($id),
            'satuan' => $this->satuanModel->findAll(),
            'plants' => $this->plantModel->findAll()
        ];

        if (!$data['bahan_baku']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Bahan baku tidak ditemukan");
        }

        return view('produksi/bahan_baku/edit', $data);
    }

    // Update data
    public function update($id)
    {
        $this->bahanBakuModel->update($id, [
            'nama'       => $this->request->getPost('nama'),
            'satuan_id'  => $this->request->getPost('satuan_id'),
            'harga'      => $this->request->getPost('harga'),
            'stok'       => $this->request->getPost('stok'),
            'plant_id'   => $this->request->getPost('plant_id'),
            'keterangan' => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/produksi/bahan-baku')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Bahan baku berhasil diperbarui']);
    }

    // Hapus bahan baku
    public function delete($id)
    {
        $this->bahanBakuModel->delete($id);

        return redirect()->to('/produksi/bahan-baku')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Bahan baku berhasil dihapus']);
    }

    // Update stok bahan baku
    public function updateStok()
    {
        $bahanBakuId = $this->request->getPost('bahan_baku_id');
        $newStok = $this->request->getPost('stok');

        $this->bahanBakuModel->update($bahanBakuId, [
            'stok' => $newStok
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Stok berhasil diperbarui'
        ]);
    }
}