<?php
namespace App\Controllers\Produksi;

use App\Controllers\BaseController;
use App\Models\DataBarangProduksiModel;

class DataBarangProduksi extends BaseController
{
    protected $dataBarangProduksiModel;

    public function __construct()
    {
        $this->dataBarangProduksiModel = new DataBarangProduksiModel();
    }

    // List data barang produksi
    public function index()
    {
        $user = session('user');
        $plantId = $user['plant_id'] ?? session('current_plant_id');

        if (!$plantId) {
            return redirect()->to('/produksi/pilih-plant');
        }

        $data = [
            'barang_produksi' => $this->dataBarangProduksiModel->getBarangProduksiWithDetails($plantId)
        ];

        return view('produksi/data_barang_produksi/index', $data);
    }

    // Form tambah
    public function create()
    {
        return view('produksi/data_barang_produksi/create');
    }

    // Simpan barang produksi baru
    public function store()
    {
        $data = [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'stok' => $this->request->getPost('stok') ?? 0,
            'hpp' => $this->request->getPost('hpp') ?? 0,
            'plant_id' => session('current_plant_id') ?? 1,
            'user_id' => session('user')['id']
        ];

        $this->dataBarangProduksiModel->insert($data);

        return redirect()->to('/produksi/data-barang-produksi')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Barang produksi berhasil ditambahkan']);
    }

    // Form edit
    public function edit($id)
    {
        $data['barang_produksi'] = $this->dataBarangProduksiModel->find($id);
        if (!$data['barang_produksi']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Barang produksi tidak ditemukan");
        }
        return view('produksi/data_barang_produksi/edit', $data);
    }

    // Update data
    public function update($id)
    {
        $this->dataBarangProduksiModel->update($id, [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'stok' => $this->request->getPost('stok'),
            'hpp' => $this->request->getPost('hpp'),
        ]);

        return redirect()->to('/produksi/data-barang-produksi')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Barang produksi berhasil diperbarui']);
    }

    // Hapus barang produksi
    public function delete($id)
    {
        $this->dataBarangProduksiModel->delete($id);

        return redirect()->to('/produksi/data-barang-produksi')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Barang produksi berhasil dihapus']);
    }

    // Update stok barang produksi
    public function updateStok()
    {
        $barangProduksiId = $this->request->getPost('barang_produksi_id');
        $newStok = $this->request->getPost('stok');

        $this->dataBarangProduksiModel->update($barangProduksiId, [
            'stok' => $newStok
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Stok berhasil diperbarui'
        ]);
    }
}