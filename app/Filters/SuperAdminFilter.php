<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;

/**
 * Hanya Admin Kampus UNP Kediri (super_admin) yang boleh mengelola daftar admin.
 */
class SuperAdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('fgs');

        $response = (new AdminFilter())->before($request, $arguments);
        if ($response !== null) {
            return $response;
        }

        if (! isSuperAdmin()) {
            session()->setFlashdata('error', 'Hanya Admin Kampus UNP Kediri yang dapat mengelola admin.');
            return redirect()->to('admin');
        }

        return null;
    }

    public function after(RequestInterface $request, $response, $arguments = null)
    {
    }
}
