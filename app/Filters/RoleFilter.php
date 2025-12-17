<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session('user');
        if (!$user) return redirect()->to('/auth/login');

        $allowed = $arguments ?? [];
        $role    = $user['role'] ?? null; // string role_name

        if ($allowed && !in_array($role, $allowed)) {
            session()->setFlashdata('swal', [
                'icon'=>'error','title'=>'Akses ditolak','text'=>'Tidak punya izin.'
            ]);
            return redirect()->to('/');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
