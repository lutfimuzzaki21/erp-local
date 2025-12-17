<?php
namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\PermissionModel;
use App\Models\RolePermissionModel;

class RoleManagement extends BaseController
{
    public function index()
    {
        // Check permission
        if (!hasPermission('view_roles')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak','text'=>'Anda tidak memiliki akses untuk melihat roles.']);
            return redirect()->to('/');
        }
        
        $roles = (new RoleModel())->orderBy('name')->findAll();
        return view('roles/index', compact('roles'));
    }

    public function create()
    {
        // Check permission
        if (!hasPermission('create_role')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak','text'=>'Anda tidak memiliki akses untuk membuat role.']);
            return redirect()->to('/roles');
        }
        
        return view('roles/form', [
            'title' => 'Tambah Role',
            'data' => null
        ]);
    }

    public function store()
    {
        // Check permission
        if (!hasPermission('create_role')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak']);
            return redirect()->to('/roles');
        }
        
        $m = new RoleModel();
        
        // Validasi
        if (!$this->validate([
            'name' => 'required|is_unique[roles.name]'
        ])) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Gagal',
                'text' => 'Nama role sudah digunakan atau data tidak valid.'
            ]);
            return redirect()->back()->withInput();
        }

        $m->insert([
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description') ?: null,
        ]);
        
        session()->setFlashdata('swal', [
            'icon' => 'success',
            'title' => 'Berhasil',
            'text' => 'Role berhasil dibuat.'
        ]);
        return redirect()->to('/roles');
    }

    public function edit($id)
    {
        // Check permission
        if (!hasPermission('edit_role')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak','text'=>'Anda tidak memiliki akses untuk mengedit role.']);
            return redirect()->to('/roles');
        }
        
        $role = (new RoleModel())->find($id);
        if (!$role) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Tidak ditemukan',
                'text' => 'Role tidak ditemukan.'
            ]);
            return redirect()->to('/roles');
        }

        return view('roles/form', [
            'title' => 'Edit Role',
            'data' => $role
        ]);
    }

    public function update($id)
    {
        // Check permission
        if (!hasPermission('edit_role')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak']);
            return redirect()->to('/roles');
        }
        
        $role = (new RoleModel())->find($id);
        if (!$role) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Tidak ditemukan'
            ]);
            return redirect()->to('/roles');
        }

        // Validasi - unique kecuali untuk id ini
        $rules = [
            'name' => "required|is_unique[roles.name,id,{$id}]"
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Gagal',
                'text' => 'Nama role sudah digunakan atau data tidak valid.'
            ]);
            return redirect()->back()->withInput();
        }

        $payload = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description') ?: null,
        ];

        (new RoleModel())->update($id, $payload);
        
        session()->setFlashdata('swal', [
            'icon' => 'success',
            'title' => 'Tersimpan',
            'text' => 'Role berhasil diupdate.'
        ]);
        return redirect()->to('/roles');
    }

    public function delete($id)
    {
        // Check permission
        if (!hasPermission('delete_role')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak','text'=>'Anda tidak memiliki akses untuk menghapus role.']);
            return redirect()->to('/roles');
        }
        
        $role = (new RoleModel())->find($id);
        if (!$role) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Tidak ditemukan'
            ]);
            return redirect()->to('/roles');
        }

        // Cek apakah role masih digunakan oleh user
        $userModel = new \App\Models\UserModel();
        $usedByUsers = $userModel->where('role_id', $id)->countAllResults();
        
        if ($usedByUsers > 0) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Tidak bisa dihapus',
                'text' => "Role ini masih digunakan oleh {$usedByUsers} user."
            ]);
            return redirect()->to('/roles');
        }

        (new RoleModel())->delete($id);
        
        session()->setFlashdata('swal', [
            'icon' => 'success',
            'title' => 'Terhapus',
            'text' => 'Role berhasil dihapus.'
        ]);
        return redirect()->to('/roles');
    }

    /**
     * Manage permissions for a role
     */
    public function permissions($roleId)
    {
        // Check permission
        if (!hasPermission('manage_permissions')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak','text'=>'Anda tidak memiliki akses untuk mengelola permissions.']);
            return redirect()->to('/roles');
        }
        
        $roleModel = new RoleModel();
        $role = $roleModel->find($roleId);
        
        if (!$role) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Tidak ditemukan',
                'text' => 'Role tidak ditemukan.'
            ]);
            return redirect()->to('/roles');
        }

        $permissionModel = new PermissionModel();
        $rolePermissionModel = new RolePermissionModel();
        
        // Get all permissions grouped by category
        $allPermissions = $permissionModel->getGroupedByCategory();
        
        // Get current permissions for this role
        $rolePermissionIds = $rolePermissionModel->getPermissionIdsByRole($roleId);
        
        return view('roles/permissions', [
            'role' => $role,
            'allPermissions' => $allPermissions,
            'rolePermissionIds' => $rolePermissionIds,
        ]);
    }

    /**
     * Update permissions for a role
     */
    public function updatePermissions($roleId)
    {
        // Check permission
        if (!hasPermission('manage_permissions')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak']);
            return redirect()->to('/roles');
        }
        
        $roleModel = new RoleModel();
        $role = $roleModel->find($roleId);
        
        if (!$role) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Tidak ditemukan'
            ]);
            return redirect()->to('/roles');
        }

        $permissionIds = $this->request->getPost('permissions') ?? [];
        
        $rolePermissionModel = new RolePermissionModel();
        $rolePermissionModel->syncPermissions($roleId, $permissionIds);
        
        session()->setFlashdata('swal', [
            'icon' => 'success',
            'title' => 'Berhasil',
            'text' => 'Permission untuk role ' . $role['name'] . ' berhasil diupdate.'
        ]);
        
        return redirect()->to('/roles');
    }
}
