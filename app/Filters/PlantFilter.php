<?php namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\PlantModel;

class PlantFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session('user');

        if (!$user) {
            return redirect()->to('/auth/login');
        }

        // Admin & Owner wajib pilih plant lebih dulu
        if (in_array($user['role'], ['admin','owner'])) {
            if (!session('plant_filter')) {
                return redirect()->to('/produksi/pilih-plant');
            }
        } else {
            if (empty($user['plant_id'])) {
                return redirect()->to('/error/no-plant');
            }

            $plantModel = new PlantModel();
            $plant = $plantModel->find($user['plant_id']);

            // update session filter
            session()->set('plant_filter', $user['plant_id']);
            session()->set('plant_name', $plant['name'] ?? '-');

            // update juga ke dalam session user
            $user['plant_name'] = $plant['name'] ?? '-';
            session()->set('user', $user);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}