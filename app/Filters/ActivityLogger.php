<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ActivityLogModel;

class ActivityLogger implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null) {}

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $uri = $request->getUri()->getPath();
        if (str_starts_with($uri, 'assets') || str_starts_with($uri, 'uploads')) return;

        $user = session('user') ?? ['username' => 'guest', 'role' => 'guest'];

        (new ActivityLogModel())->insert([
            'username'    => $user['username'] ?? 'guest',
            'role'        => $user['role'] ?? 'guest',
            'action'      => '/' . trim($uri, '/'),
            'method'      => $request->getMethod(),
            'ip_address'  => $request->getIPAddress(),
            'user_agent'  => $request->getUserAgent()->getAgentString(),
            'status_code' => $response->getStatusCode(),
        ]);
    }
}
