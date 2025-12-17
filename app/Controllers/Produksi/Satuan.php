<?php
namespace App\Controllers\Produksi;

use App\Controllers\BaseController;
use App\Models\SatuanModel;

class Satuan extends BaseController
{
    protected $satuanModel;

    public function __construct()
    {
        $this->satuanModel = new SatuanModel();
    }

    // List satuan
    public function index()
    {
        $data['satuan'] = $this->satuanModel->findAll();
        return view('produksi/satuan/index', $data);
    }

    // Form tambah
    public function create()
    {
        return view('produksi/satuan/create');
    }

    // Simpan satuan baru
    public function store()
    {
        $lastSatuan = $this->satuanModel->orderBy('id', 'DESC')->first();
        $nextNumber = $lastSatuan ? ((int)substr($lastSatuan['kode'], 2)) + 1 : 1;
        $kode = 'ST' . str_pad((string)$nextNumber, 3, '0', STR_PAD_LEFT);

        $this->satuanModel->insert([
            'kode'       => $kode,
            'nama'       => $this->request->getPost('nama'),
            'keterangan' => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/produksi/satuan')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Satuan berhasil ditambahkan']);
    }

    // Form edit
    public function edit($id)
    {
        $data['satuan'] = $this->satuanModel->find($id);
        if (!$data['satuan']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Satuan tidak ditemukan");
        }
        return view('produksi/satuan/edit', $data);
    }

    // Update data
    public function update($id)
    {
        $this->satuanModel->update($id, [
            'nama'       => $this->request->getPost('nama'),
            'keterangan' => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/produksi/satuan')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Satuan berhasil diperbarui']);
    }

    // Hapus satuan
    public function delete($id)
    {
        $this->satuanModel->delete($id);

        return redirect()->to('/produksi/satuan')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Satuan berhasil dihapus']);
    }
}