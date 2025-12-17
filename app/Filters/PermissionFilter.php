<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Permission Filter
 * 
 * Usage in routes:
 * $routes->get('delete', 'Controller::delete', ['filter' => 'permission:delete_user']);
 */
class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->to('/auth/login');
        }

        // Admin & owner bypass permission check
        $role = $user['role'] ?? null;
        if (in_array($role, ['admin', 'owner'])) {
            return;
        }

        // Check required permissions
        $requiredPermissions = $arguments ?? [];
        
        if (empty($requiredPermissions)) {
            return;
        }

        // Load helper
        helper('permission');

        // Check if user has any of the required permissions
        $hasAccess = false;
        foreach ($requiredPermissions as $permission) {
            if (hasPermission($permission)) {
                $hasAccess = true;
                break;
            }
        }

        if (!$hasAccess) {
            session()->setFlashdata('swal', [
                'icon' => 'error',
                'title' => 'Akses Ditolak',
                'text' => 'Anda tidak memiliki permission untuk mengakses halaman ini.'
            ]);
            return redirect()->to('/');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
