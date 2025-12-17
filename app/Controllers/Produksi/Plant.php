<?php
namespace App\Controllers\Produksi;

use App\Controllers\BaseController;
use App\Models\PlantModel;

class Plant extends BaseController
{
    protected $plantModel;

    public function __construct()
    {
        $this->plantModel = new PlantModel();
    }

    // List plants
    public function index()
    {
        $data['plants'] = $this->plantModel->findAll();
        return view('produksi/plant/index', $data);
    }

    // Form tambah
    public function create()
    {
        return view('produksi/plant/create');
    }

    // Simpan plant baru
    public function store()
    {
        $this->plantModel->insert([
            'name'     => $this->request->getPost('name'),
            'location' => $this->request->getPost('location'),
        ]);

        return redirect()->to('/produksi/plant')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Plant berhasil ditambahkan']);
    }

    // Form edit
    public function edit($id)
    {
        $data['plant'] = $this->plantModel->find($id);
        if (!$data['plant']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Plant tidak ditemukan");
        }
        return view('produksi/plant/edit', $data);
    }

    // Update data
    public function update($id)
    {
        $this->plantModel->update($id, [
            'name'     => $this->request->getPost('name'),
            'location' => $this->request->getPost('location'),
        ]);

        return redirect()->to('/produksi/plant')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Plant berhasil diperbarui']);
    }

    // Hapus plant
    public function delete($id)
    {
        $this->plantModel->delete($id);

        return redirect()->to('/produksi/plant')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Plant berhasil dihapus']);
    }

    // Pilih plant (untuk filter produksi)
    public function pilih()
    {
        $data['plants'] = $this->plantModel->findAll();
        return view('produksi/pilih_plant', $data);
    }

    public function set($id)
    {
        $plant = $this->plantModel->find($id);
        if (!$plant) {
            return redirect()->back()->with('swal', [
                'icon'  => 'error',
                'title' => 'Plant tidak ditemukan',
            ]);
        }

        session()->set('plant_filter', $id);
        session()->set('plant_name', $plant['name']);

        return redirect()->to('/produksi')->with('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil',
            'text'  => 'Plant berhasil dipilih'
        ]);
    }
}