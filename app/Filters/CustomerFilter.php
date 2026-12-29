<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;

/**
 * Halaman khusus pelanggan (admin diarahkan ke dashboard admin).
 */
class CustomerFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('fgs');

        $response = (new AuthFilter())->before($request, $arguments);
        if ($response !== null) {
            return $response;
        }

        if (! isCustomer()) {
            session()->setFlashdata('error', 'Halaman ini khusus untuk pelanggan.');
            return redirect()->to('admin');
        }

        return null;
    }

    public function after(RequestInterface $request, $response, $arguments = null)
    {
    }
}
