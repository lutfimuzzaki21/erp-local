<?php
namespace App\Controllers;

use App\Controllers\BaseController;

class Produksi extends BaseController
{
    public function index()
    {
        $user = session('user');
        $userRole = $user['role'] ?? '';

        // Check if user has plant_id assigned
        if (isset($user['plant_id']) && !empty($user['plant_id'])) {
            return redirect()->to('/produksi/dashboard/' . $user['plant_id']);
        }

        // For admin/owner, redirect to plant selection
        if (in_array($userRole, ['admin', 'owner'])) {
            return redirect()->to('/produksi/pilih-plant');
        }

        return redirect()->to('/error/no-plant');
    }
}