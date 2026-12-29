<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;

/**
 * Halaman khusus admin.
 */
class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('fgs');

        $response = (new AuthFilter())->before($request, $arguments);
        if ($response !== null) {
            return $response;
        }

        if (! isAdmin()) {
            session()->setFlashdata('error', 'Anda tidak memiliki akses ke halaman admin.');
            return redirect()->to('/');
        }

        return null;
    }

    public function after(RequestInterface $request, $response, $arguments = null)
    {
    }
}
