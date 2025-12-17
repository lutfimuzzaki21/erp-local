<?php
namespace App\Controllers\Inventarisasi;

use App\Controllers\BaseController;
use App\Models\BranchModel;

class Cabang extends BaseController
{
    protected $branch;

    public function __construct()
    {
        $this->branch = new BranchModel();
    }

    // List cabang
    public function index()
    {
        if (!hasPermission('manage_branches')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $data['branches'] = $this->branch->findAll();
        return view('inventarisasi/cabang/index', $data);
    }

    // Form tambah
    public function create()
    {
        if (!hasPermission('manage_branches')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        return view('inventarisasi/cabang/create');
    }

    // Simpan cabang baru
    public function store()
    {
        if (!hasPermission('manage_branches')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $this->branch->insert([
            'name'    => $this->request->getPost('name'),
            'address' => $this->request->getPost('address'),
        ]);

        return redirect()->to('/inventarisasi/cabang')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Cabang berhasil ditambahkan']);
    }

    // Form edit
    public function edit($id)
    {
        if (!hasPermission('manage_branches')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $data['branch'] = $this->branch->find($id);
        if (!$data['branch']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Cabang tidak ditemukan");
        }
        return view('inventarisasi/cabang/edit', $data);
    }

    // Update data
    public function update($id)
    {
        if (!hasPermission('manage_branches')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $this->branch->update($id, [
            'name'    => $this->request->getPost('name'),
            'address' => $this->request->getPost('address'),
        ]);

        return redirect()->to('/inventarisasi/cabang')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Cabang berhasil diperbarui']);
    }

    // Hapus cabang
    public function delete($id)
    {
        if (!hasPermission('manage_branches')) {
            return redirect()->to('/inventarisasi/no-access');
        }

        $this->branch->delete($id);

        return redirect()->to('/inventarisasi/cabang')
            ->with('swal', ['icon'=>'success','title'=>'Berhasil','text'=>'Cabang berhasil dihapus']);
    }

    // Pilih cabang (untuk filter inventarisasi)
    public function pilih()
    {
        $data['branches'] = $this->branch->findAll();
        return view('inventarisasi/pilih_cabang', $data);
    }

    public function set($id)
    {
        $branch = $this->branch->find($id);
        if (!$branch) {
            return redirect()->back()->with('swal', [
                'icon'  => 'error',
                'title' => 'Cabang tidak ditemukan',
            ]);
        }

        session()->set('branch_filter', $id);
        session()->set('branch_name', $branch['name']);

        return redirect()->to('/inventarisasi')->with('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil',
            'text'  => 'Cabang berhasil dipilih'
        ]);
    }
}
