<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $path = trim($request->getUri()->getPath(), '/');

        if (in_array($path, ['auth/login', 'auth/attempt'])) return;

        if (!$session->has('user')) {
            // Check if this is an AJAX request by looking at headers
            $isAjax = $request->isAJAX() ||
                     $request->getHeaderLine('X-Requested-With') === 'XMLHttpRequest' ||
                     $request->getHeaderLine('Accept') === 'application/json' ||
                     strpos($request->getHeaderLine('Accept'), 'application/json') !== false;

            if ($isAjax) {
                // Return JSON error for AJAX requests instead of redirect
                $response = service('response');
                $response->setStatusCode(401);
                $response->setHeader('Content-Type', 'application/json');
                $response->setJSON([
                    'error' => 'Sesi login telah berakhir',
                    'redirect' => '/auth/login'
                ]);
                return $response;
            }

            $session->setFlashdata('swal', [
                'icon'  => 'warning',
                'title' => 'Sesi berakhir',
                'text'  => 'Silakan login terlebih dahulu.'
            ]);
            return redirect()->to('/auth/login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
