<?php
namespace App\Controllers;

use App\Models\ActivityLogModel;

class ActivityLog extends BaseController
{
    public function index()
    {
        $user = session('user');
        if (($user['role'] ?? '') !== 'admin') {
            session()->setFlashdata('swal', [
                'icon'=>'error','title'=>'Akses ditolak','text'=>'Hanya admin yang dapat melihat log.'
            ]);
            return redirect()->to('/');
        }

        $model = new ActivityLogModel();
        $keyword = $this->request->getGet('q');
        $builder = $model->orderBy('id','DESC');

        if ($keyword) {
            $builder = $builder->groupStart()
                ->like('username',$keyword)
                ->orLike('role',$keyword)
                ->orLike('action',$keyword)
                ->groupEnd();
        }

        $data = [
            'logs' => $builder->paginate(20),
            'pager'=> $model->pager,
            'keyword'=>$keyword,
        ];

        return view('logs/index', $data);
    }
}
