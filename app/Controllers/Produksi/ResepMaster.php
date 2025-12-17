<?php
namespace App\Controllers\Produksi;

use App\Controllers\BaseController;
use App\Models\ResepModel;
use App\Models\KategoriModel;
use App\Models\JenisModel;
use App\Models\PlantModel;

class ResepMaster extends BaseController
{
    protected $resepModel;
    protected $kategoriModel;
    protected $jenisModel;
    protected $plantModel;

    public function __construct()
    {
        $this->resepModel = new ResepModel();
        $this->kategoriModel = new KategoriModel();
        $this->jenisModel = new JenisModel();
        $this->plantModel = new PlantModel();
    }

    // List resep master
    public function index()
    {
        $user = session('user');
        $plantId = $user['plant_id'] ?? session('current_plant_id');

        if (!$plantId) {
            return redirect()->to('/produksi/pilih-plant');
        }

        $data = [
            'resep' => $this->resepModel->getResepWithRelations($plantId),
            'kategori' => $this->kategoriModel->findAll(),
            'jenis' => $this->jenisModel->findAll(),
            'current_plant' => $this->plantModel->find($plantId)
        ];

        return view('produksi/resep_master/index', $data);
    }

    // Form tambah
    public function create()
    {
        $data = [
            'kategori' => $this->kategoriModel->findAll(),
            'jenis' => $this->jenisModel->findAll()
        ];
        return view('produksi/resep_master/create', $data);
    }

    // Simpan resep baru
    public function store()
    {
        $kategoriIds = $this->request->getPost('kategori_id') ?? [];

        $data = [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'jenis_id' => $this->request->getPost('jenis_id'),
            'hpp' => $this->request->getPost('hpp') ?? 0,
            'plant_id' => session('current_plant_id') ?? 1,
            'user_id' => session('user')['id']
        ];

        $resepId = $this->resepModel->insert($data);

        // Simpan kategori resep
        if (!empty($kategoriIds)) {
            foreach ($kategoriIds as $kategoriId) {
                $this->resepModel->insertKategoriResep($resepId, $kategoriId);
            }
        }

        return redirect()->to('/produksi/resep-master')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Resep master berhasil ditambahkan']);
    }

    // Form edit
    public function edit($id)
    {
        $data = [
            'resep' => $this->resepModel->find($id),
            'kategori' => $this->kategoriModel->findAll(),
            'jenis' => $this->jenisModel->findAll()
        ];

        if (!$data['resep']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Resep tidak ditemukan");
        }

        // Get selected kategori
        $db = \Config\Database::connect();
        $selectedKategori = $db->table('resep_kategori')
                              ->where('resep_id', $id)
                              ->get()
                              ->getResultArray();
        $data['selected_kategori'] = array_column($selectedKategori, 'kategori_id');

        return view('produksi/resep_master/edit', $data);
    }

    // Update resep
    public function update($id)
    {
        $kategoriIds = $this->request->getPost('kategori_id') ?? [];

        $data = [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'jenis_id' => $this->request->getPost('jenis_id'),
            'hpp' => $this->request->getPost('hpp') ?? 0,
        ];

        $this->resepModel->update($id, $data);

        // Hapus kategori lama dan tambahkan yang baru
        $db = \Config\Database::connect();
        $db->table('resep_kategori')->where('resep_id', $id)->delete();

        if (!empty($kategoriIds)) {
            foreach ($kategoriIds as $kategoriId) {
                $this->resepModel->insertKategoriResep($id, $kategoriId);
            }
        }

        return redirect()->to('/produksi/resep-master')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Resep master berhasil diperbarui']);
    }

    // Hapus resep
    public function delete($id)
    {
        // Hapus kategori resep terlebih dahulu
        $db = \Config\Database::connect();
        $db->table('resep_kategori')->where('resep_id', $id)->delete();

        // Hapus resep
        $this->resepModel->delete($id);

        return redirect()->to('/produksi/resep-master')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Resep master berhasil dihapus']);
    }
}