<?php
namespace App\Controllers;

class Fashion extends BaseController
{
    private function denyIfNot(array $roles)
    {
        $role = session('user.role') ?? (session('user')['role'] ?? null);
        if (!in_array($role, $roles)) {
            session()->setFlashdata('swal', [
                'icon'=>'error','title'=>'Akses ditolak','text'=>'Anda tidak memiliki akses ke menu ini.'
            ]);
            return redirect()->to('/');
        }
        return null;
    }

    public function inventarisasi()
    {
        if ($res = $this->denyIfNot(['admin','owner','gudang'])) return $res;
        return view('inventarisasi/index'); 
    }

    public function produksi()
    {
        if ($res = $this->denyIfNot(['admin','owner','produksi','gudang'])) return $res;
        return view('produksi/index');
    }

    public function keuangan()
    {
        if ($res = $this->denyIfNot(['admin','owner',])) return $res;
        return view('keuangan/index');
    }
}
