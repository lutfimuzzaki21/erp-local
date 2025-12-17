<?php namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\BranchModel;

class KreatorFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session('user');

        if (!$user) {
            return redirect()->to('/auth/login');
        }

        // Admin & Owner wajib pilih cabang lebih dulu
        if (in_array($user['role'], ['admin','owner'])) {
            if (!session('branch_filter')) {
                return redirect()->to('/inventarisasi/pilih-cabang');
            }
        } else {
            if (empty($user['branch_id'])) {
                return redirect()->to('/error/no-branch');
            }

            $branchModel = new BranchModel();
            $branch = $branchModel->find($user['branch_id']);

            // update session filter
            session()->set('branch_filter', $user['branch_id']);
            session()->set('plant_filter', $user['plant_id']);

            // update juga ke dalam session user
            $user['branch_name'] = $branch['name'] ?? '-';
            session()->set('user', $user);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}