<?php
namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\BranchModel;
use App\Models\PlantModel;

class UserManagement extends BaseController
{
    public function index()
    {
        // Check permission
        if (!hasPermission('view_users')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak','text'=>'Anda tidak memiliki akses untuk melihat user.']);
            return redirect()->to('/');
        }
        
        $users = (new UserModel())->withJoins()->orderBy('users.id','DESC')->findAll();
        return view('users/index', compact('users'));
    }

    public function create()
    {
        // Check permission
        if (!hasPermission('create_user')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak','text'=>'Anda tidak memiliki akses untuk membuat user.']);
            return redirect()->to('/users');
        }
        
        $roles    = (new RoleModel())->orderBy('name')->findAll();
        $branches = (new BranchModel())->orderBy('name')->findAll();
        $plants   = (new PlantModel())->orderBy('name')->findAll();
        return view('users/form', [
            'title'=>'Tambah User','roles'=>$roles,'branches'=>$branches,'plants'=>$plants,'data'=>null
        ]);
    }

    public function store()
    {
        // Check permission
        if (!hasPermission('create_user')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak']);
            return redirect()->to('/users');
        }
        
        $m = new UserModel();
        $m->insert([
            'username'      => $this->request->getPost('username'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role_id'       => $this->request->getPost('role_id'),
            'branch_id'     => $this->request->getPost('branch_id') ?: null,
            'plant_id'      => $this->request->getPost('plant_id')  ?: null,
            'active'        => $this->request->getPost('active') ? 1 : 0,
        ]);
        session()->setFlashdata('swal',['icon'=>'success','title'=>'Berhasil','text'=>'User dibuat.']);
        return redirect()->to('/users');
    }

    public function edit($id)
    {
        // Check permission
        if (!hasPermission('edit_user')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak','text'=>'Anda tidak memiliki akses untuk mengedit user.']);
            return redirect()->to('/users');
        }
        
        $user = (new UserModel())->find($id);
        if(!$user){ session()->setFlashdata('swal',['icon'=>'error','title'=>'Tidak ditemukan']); return redirect()->to('/users'); }
        $roles    = (new RoleModel())->orderBy('name')->findAll();
        $branches = (new BranchModel())->orderBy('name')->findAll();
        $plants   = (new PlantModel())->orderBy('name')->findAll();

        return view('users/form', [
            'title'=>'Edit User','roles'=>$roles,'branches'=>$branches,'plants'=>$plants,'data'=>$user
        ]);
    }

    public function update($id)
    {
        // Check permission
        if (!hasPermission('edit_user')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak']);
            return redirect()->to('/users');
        }
        
        $payload = [
            'username' => $this->request->getPost('username'),
            'role_id'  => $this->request->getPost('role_id'),
            'branch_id'=> $this->request->getPost('branch_id') ?: null,
            'plant_id' => $this->request->getPost('plant_id') ?: null,
            'active'   => $this->request->getPost('active') ? 1 : 0,
        ];
        if ($pwd = $this->request->getPost('password')) {
            $payload['password_hash'] = password_hash($pwd, PASSWORD_DEFAULT);
        }
        (new UserModel())->update($id, $payload);
        session()->setFlashdata('swal',['icon'=>'success','title'=>'Tersimpan','text'=>'User diupdate.']);
        return redirect()->to('/users');
    }

    public function delete($id)
    {
        // Check permission
        if (!hasPermission('delete_user')) {
            session()->setFlashdata('swal', ['icon'=>'error','title'=>'Akses Ditolak','text'=>'Anda tidak memiliki akses untuk menghapus user.']);
            return redirect()->to('/users');
        }
        
        (new UserModel())->delete($id);
        session()->setFlashdata('swal',['icon'=>'success','title'=>'Terhapus','text'=>'User dihapus.']);
        return redirect()->to('/users');
    }
}
