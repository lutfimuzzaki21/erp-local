<?php

use App\Models\RolePermissionModel;

if (!function_exists('hasPermission')) {
    /**
     * Check if current user has specific permission
     * 
     * @param string $permissionName
     * @return bool
     */
    function hasPermission(string $permissionName): bool
    {
        // Get user from session
        $session = session();
        $user = $session->get('user');
        
        if (!$user || !is_array($user)) {
            return false;
        }

        // Admin & owner selalu punya akses penuh
        $role = $user['role'] ?? '';
        if (in_array(strtolower($role), ['admin', 'owner'])) {
            return true;
        }

        // Cek role_id untuk permission check
        $roleId = $user['role_id'] ?? null;
        if (!$roleId) {
            // Fallback: jika role_id tidak ada, mungkin session lama
            log_message('warning', 'Permission check failed: role_id not found in session for user ' . ($user['username'] ?? 'unknown'));
            return false;
        }

        // Check permission dari database
        try {
            $rolePermModel = new RolePermissionModel();
            return $rolePermModel->hasPermission($roleId, $permissionName);
        } catch (\Exception $e) {
            log_message('error', 'Permission check error: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('canViewHargaBeli')) {
    /**
     * Check if current user can view harga beli
     * Only admin and owner can view harga beli by default
     * 
     * @return bool
     */
    function canViewHargaBeli(): bool
    {
        $session = session();
        $user = $session->get('user');
        
        if (!$user || !is_array($user)) {
            return false;
        }

        // Only admin & owner can view harga beli
        $role = $user['role'] ?? '';
        return in_array(strtolower($role), ['admin', 'owner']);
    }
}

if (!function_exists('hasAnyPermission')) {
    /**
     * Check if current user has any of the specified permissions
     * 
     * @param array $permissions
     * @return bool
     */
    function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (hasPermission($permission)) {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('hasAllPermissions')) {
    /**
     * Check if current user has all of the specified permissions
     * 
     * @param array $permissions
     * @return bool
     */
    function hasAllPermissions(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!hasPermission($permission)) {
                return false;
            }
        }
        return true;
    }
}

if (!function_exists('getUserPermissions')) {
    /**
     * Get all permissions for current user
     * 
     * @return array
     */
    function getUserPermissions(): array
    {
        $session = session();
        $user = $session->get('user');
        
        if (!$user || !is_array($user)) {
            return [];
        }

        $roleId = $user['role_id'] ?? null;
        if (!$roleId) {
            return [];
        }

        $rolePermModel = new RolePermissionModel();
        return $rolePermModel->getPermissionsByRole($roleId);
    }
}

if (!function_exists('canAccess')) {
    /**
     * Check if user can access a specific route/controller action
     * Alias for hasPermission for better readability
     * 
     * @param string $permissionName
     * @return bool
     */
    function canAccess(string $permissionName): bool
    {
        return hasPermission($permissionName);
    }
}

if (!function_exists('redirectNoAccess')) {
    /**
     * Redirect to no access page (no flash message needed, dedicated page will show the error)
     * 
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    function redirectNoAccess()
    {
        return redirect()->to('/inventarisasi/no-access');
    }
}

if (!function_exists('checkPermissionOrRedirect')) {
    /**
     * Check permission and redirect if not authorized
     * 
     * @param string $permissionName
     * @return \CodeIgniter\HTTP\RedirectResponse|null
     */
    function checkPermissionOrRedirect(string $permissionName)
    {
        if (!hasPermission($permissionName)) {
            return redirectNoAccess();
        }
        return null;
    }
}
