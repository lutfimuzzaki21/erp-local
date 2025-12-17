<?php
namespace App\Controllers\Produksi;

use App\Controllers\BaseController;
use App\Models\ResepBarangProduksiModel;
use App\Models\ResepModel;
use App\Models\WarnaModel;
use App\Models\UkuranModel;
use App\Models\BahanBakuModel;
use App\Models\SatuanModel;

class ResepBarangProduksi extends BaseController
{
    protected $resepBarangProduksiModel;
    protected $resepModel;
    protected $warnaModel;
    protected $ukuranModel;
    protected $bahanBakuModel;
    protected $satuanModel;

    public function __construct()
    {
        $this->resepBarangProduksiModel = new ResepBarangProduksiModel();
        $this->resepModel = new ResepModel();
        $this->warnaModel = new WarnaModel();
        $this->ukuranModel = new UkuranModel();
        $this->bahanBakuModel = new BahanBakuModel();
        $this->satuanModel = new SatuanModel();
    }

    // List resep barang produksi
    public function index()
    {
        $user = session('user');
        $plantId = $user['plant_id'] ?? session('current_plant_id');

        if (!$plantId) {
            return redirect()->to('/produksi/pilih-plant');
        }

        $plantModel = new \App\Models\PlantModel();
        $data = [
            'resep_barang' => $this->resepBarangProduksiModel->getResepBarangWithDetails($plantId),
            'resep_master' => $this->resepModel->getResepWithRelations($plantId),
            'warna' => $this->warnaModel->findAll(),
            'ukuran' => $this->ukuranModel->findAll(),
            'current_plant' => $plantModel->find($plantId)
        ];

        return view('produksi/resep_barang_produksi/index', $data);
    }

    // Form tambah
    public function create()
    {
        $data = [
            'resep_master' => $this->resepModel->findAll(),
            'warna' => $this->warnaModel->findAll(),
            'ukuran' => $this->ukuranModel->findAll(),
            'bahan_baku' => $this->bahanBakuModel->findAll()
        ];
        return view('produksi/resep_barang_produksi/create', $data);
    }

    // Simpan resep barang produksi baru
    public function store()
    {
        $resepMasterId = $this->request->getPost('resep_master_id');
        $warnaId = $this->request->getPost('warna_id');
        $ukuranId = $this->request->getPost('ukuran_id');

        // Generate nama barang produksi
        $resepMaster = $this->resepModel->find($resepMasterId);
        $warna = $this->warnaModel->find($warnaId);
        $ukuran = $this->ukuranModel->find($ukuranId);

        $namaBarang = $resepMaster['nama_barang'] . ' ' . $warna['nama'] . ' ' . $ukuran['nama'];

        $data = [
            'resep_master_id' => $resepMasterId,
            'nama_barang' => $namaBarang,
            'warna_id' => $warnaId,
            'ukuran_id' => $ukuranId,
            'hpp' => $this->request->getPost('hpp') ?? 0,
            'plant_id' => session('current_plant_id') ?? 1,
            'user_id' => session('user')['id']
        ];

        $resepBarangId = $this->resepBarangProduksiModel->insert($data);

        // Simpan bahan baku yang diperlukan
        $bahanBakuIds = $this->request->getPost('bahan_baku_id');
        $qtyBahanArray = $this->request->getPost('qty_bahan');

        if ($bahanBakuIds) {
            foreach ($bahanBakuIds as $key => $bahanBakuId) {
                $detailData = [
                    'resep_barang_produksi_id' => $resepBarangId,
                    'bahan_baku_id' => $bahanBakuId,
                    'qty' => $qtyBahanArray[$key]
                ];
                $this->resepBarangProduksiModel->insertBahanBaku($detailData);
            }
        }

        return redirect()->to('/produksi/resep-barang-produksi')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Resep barang produksi berhasil ditambahkan']);
    }

    // Form edit
    public function edit($id)
    {
        $data = [
            'resep_barang' => $this->resepBarangProduksiModel->find($id),
            'resep_master' => $this->resepModel->findAll(),
            'warna' => $this->warnaModel->findAll(),
            'ukuran' => $this->ukuranModel->findAll(),
            'bahan_baku' => $this->bahanBakuModel->findAll()
        ];

        if (!$data['resep_barang']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Resep barang produksi tidak ditemukan");
        }

        return view('produksi/resep_barang_produksi/edit', $data);
    }

    // Update resep barang produksi
    public function update($id)
    {
        $resepMasterId = $this->request->getPost('resep_master_id');
        $warnaId = $this->request->getPost('warna_id');
        $ukuranId = $this->request->getPost('ukuran_id');

        // Generate nama barang produksi
        $resepMaster = $this->resepModel->find($resepMasterId);
        $warna = $this->warnaModel->find($warnaId);
        $ukuran = $this->ukuranModel->find($ukuranId);

        $namaBarang = $resepMaster['nama_barang'] . ' ' . $warna['nama'] . ' ' . $ukuran['nama'];

        $data = [
            'resep_master_id' => $resepMasterId,
            'nama_barang' => $namaBarang,
            'warna_id' => $warnaId,
            'ukuran_id' => $ukuranId,
            'hpp' => $this->request->getPost('hpp') ?? 0,
        ];

        $this->resepBarangProduksiModel->update($id, $data);

        // Hapus bahan baku lama dan tambahkan yang baru
        $db = \Config\Database::connect();
        $db->table('resep_barang_produksi_bahan_baku')->where('resep_barang_produksi_id', $id)->delete();

        // Simpan bahan baku yang diperlukan
        $bahanBakuIds = $this->request->getPost('bahan_baku_id');
        $qtyBahanArray = $this->request->getPost('qty_bahan');

        if ($bahanBakuIds) {
            foreach ($bahanBakuIds as $key => $bahanBakuId) {
                $detailData = [
                    'resep_barang_produksi_id' => $id,
                    'bahan_baku_id' => $bahanBakuId,
                    'qty' => $qtyBahanArray[$key]
                ];
                $this->resepBarangProduksiModel->insertBahanBaku($detailData);
            }
        }

        return redirect()->to('/produksi/resep-barang-produksi')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Resep barang produksi berhasil diperbarui']);
    }

    // Hapus resep barang produksi
    public function delete($id)
    {
        // Hapus bahan baku resep barang produksi terlebih dahulu
        $db = \Config\Database::connect();
        $db->table('resep_barang_produksi_bahan_baku')->where('resep_barang_produksi_id', $id)->delete();

        // Hapus resep barang produksi
        $this->resepBarangProduksiModel->delete($id);

        return redirect()->to('/produksi/resep-barang-produksi')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Resep barang produksi berhasil dihapus']);
    }
}