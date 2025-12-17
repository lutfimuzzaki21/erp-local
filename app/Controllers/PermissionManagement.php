<?php
namespace App\Controllers;

use App\Models\PermissionModel;
use App\Models\RolePermissionModel;

class PermissionManagement extends BaseController
{
    public function index()
    {
        // Check permission
        if (!hasPermission('view_permissions')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak','text'=>'Anda tidak memiliki akses untuk melihat permissions.']);
            return redirect()->to('/');
        }
        
        $permissionModel = new PermissionModel();
        $permissions = $permissionModel->getGroupedByCategory();
        
        return view('permissions/index', compact('permissions'));
    }

    public function create()
    {
        // Check permission
        if (!hasPermission('create_permission')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak','text'=>'Anda tidak memiliki akses untuk membuat permission.']);
            return redirect()->to('/permissions');
        }
        
        return view('permissions/form', [
            'title' => 'Tambah Permission',
            'data' => null
        ]);
    }

    public function store()
    {
        // Check permission
        if (!hasPermission('create_permission')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak']);
            return redirect()->to('/permissions');
        }
        
        $permissionModel = new PermissionModel();
        
        // Validasi
        if (!$this->validate([
            'name' => 'required|is_unique[permissions.name]',
            'display_name' => 'required'
        ])) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Gagal',
                'text' => 'Nama permission sudah digunakan atau data tidak valid.'
            ]);
            return redirect()->back()->withInput();
        }

        $permissionModel->insert([
            'name' => $this->request->getPost('name'),
            'display_name' => $this->request->getPost('display_name'),
            'description' => $this->request->getPost('description') ?: null,
            'category' => $this->request->getPost('category') ?: null,
        ]);
        
        session()->setFlashdata('swal', [
            'icon' => 'success',
            'title' => 'Berhasil',
            'text' => 'Permission berhasil dibuat.'
        ]);
        return redirect()->to('/permissions');
    }

    public function edit($id)
    {
        // Check permission
        if (!hasPermission('edit_permission')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak','text'=>'Anda tidak memiliki akses untuk mengedit permission.']);
            return redirect()->to('/permissions');
        }
        
        $permission = (new PermissionModel())->find($id);
        if (!$permission) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Tidak ditemukan',
                'text' => 'Permission tidak ditemukan.'
            ]);
            return redirect()->to('/permissions');
        }

        return view('permissions/form', [
            'title' => 'Edit Permission',
            'data' => $permission
        ]);
    }

    public function update($id)
    {
        // Check permission
        if (!hasPermission('edit_permission')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak']);
            return redirect()->to('/permissions');
        }
        
        $permissionModel = new PermissionModel();
        $permission = $permissionModel->find($id);
        
        if (!$permission) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Tidak ditemukan'
            ]);
            return redirect()->to('/permissions');
        }

        // Validasi
        $rules = [
            'name' => "required|is_unique[permissions.name,id,{$id}]",
            'display_name' => 'required'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Gagal',
                'text' => 'Nama permission sudah digunakan atau data tidak valid.'
            ]);
            return redirect()->back()->withInput();
        }

        $payload = [
            'name' => $this->request->getPost('name'),
            'display_name' => $this->request->getPost('display_name'),
            'description' => $this->request->getPost('description') ?: null,
            'category' => $this->request->getPost('category') ?: null,
        ];

        $permissionModel->update($id, $payload);
        
        session()->setFlashdata('swal', [
            'icon' => 'success',
            'title' => 'Tersimpan',
            'text' => 'Permission berhasil diupdate.'
        ]);
        return redirect()->to('/permissions');
    }

    public function delete($id)
    {
        // Check permission
        if (!hasPermission('delete_permission')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak','text'=>'Anda tidak memiliki akses untuk menghapus permission.']);
            return redirect()->to('/permissions');
        }
        
        $permissionModel = new PermissionModel();
        $permission = $permissionModel->find($id);
        
        if (!$permission) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Tidak ditemukan'
            ]);
            return redirect()->to('/permissions');
        }

        // Cek apakah permission masih digunakan
        $rolePermModel = new RolePermissionModel();
        $usedByRoles = $rolePermModel->where('permission_id', $id)->countAllResults();
        
        if ($usedByRoles > 0) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Tidak bisa dihapus',
                'text' => "Permission ini masih digunakan oleh {$usedByRoles} role."
            ]);
            return redirect()->to('/permissions');
        }

        $permissionModel->delete($id);
        
        session()->setFlashdata('swal', [
            'icon' => 'success',
            'title' => 'Terhapus',
            'text' => 'Permission berhasil dihapus.'
        ]);
        return redirect()->to('/permissions');
    }
}
