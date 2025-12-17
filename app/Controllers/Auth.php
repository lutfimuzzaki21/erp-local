<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->has('user')) return redirect()->to('/');
        return view('auth/login');
    }

    public function attempt()
    {
        $username = trim($this->request->getPost('username') ?? '');
        $password = $this->request->getPost('password') ?? '';

        if ($username === '' || $password === '') {
            session()->setFlashdata('swal',['icon'=>'error','title'=>'Gagal','text'=>'Isi username & password.']);
            return redirect()->back()->withInput();
        }

        $userRow = (new UserModel())->withJoins()->where('users.username',$username)->first();
        if (!$userRow || !password_verify($password, $userRow['password_hash'])) {
            session()->setFlashdata('swal',['icon'=>'error','title'=>'Login gagal','text'=>'Username/password salah.']);
            return redirect()->back()->withInput();
        }
        if ((int)$userRow['active'] !== 1) {
            session()->setFlashdata('swal',['icon'=>'warning','title'=>'Tidak aktif','text'=>'Akun dinonaktifkan.']);
            return redirect()->back();
        }

        if (!in_array($userRow['role_name'], ['admin','owner'])) {
            session()->set('branch_name', $userRow['branch_name']);
        }

        // siapkan session seperti layout kamu butuhkan
        session()->set('user', [
            'id'       => $userRow['id'],
            'username' => $userRow['username'],
            'role'     => $userRow['role_name'],
            'role_id'  => $userRow['role_id'],         // PENTING: Untuk permission check
            'branch_id'=> $userRow['branch_id'],
            'plant_id' => $userRow['plant_id'],
            'branch_name' => $userRow['branch_name'] ?? '-',
            'plant_name'  => $userRow['plant_name'] ?? '-',  
        ]);

        session()->set('plant_filter', $userRow['plant_id']);
        session()->set('plant_name', $userRow['plant_name'] ?? '-');

        session()->setFlashdata('swal', [
            'icon'=>'success','title'=>'Selamat datang','text'=>'Login berhasil','timer'=>1400,'showConfirmButton'=>false
        ]);
        return redirect()->to('/');
    }

    public function logout()
    {
        session()->destroy();
        session()->setFlashdata('swal',['icon'=>'success','title'=>'Logout','text'=>'Sampai jumpa!']);
        return redirect()->to('/auth/login');
    }
}
