<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use App\Models\UserModel;

/**
 * Halaman wajib login. Juga memastikan akun masih aktif dan peran di sesi sesuai database.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('fgs');

        if (! isLoggedIn()) {
            session()->setFlashdata('warning', 'Silakan login terlebih dahulu.');
            return redirect()->to('login');
        }

        $user = (new UserModel())->find(currentUserId());

        // Akun dinonaktifkan atau dihapus sejak login: sesi dihentikan
        if ($user === null || (int) $user['is_active'] !== 1) {
            session()->remove(['user_id', 'name', 'email', 'role']);
            session()->regenerate(true);
            session()->setFlashdata('error', 'Akun Anda tidak aktif. Silakan hubungi admin.');
            return redirect()->to('login');
        }

        // Peran selalu mengikuti database, sehingga pencabutan atau pengangkatan admin langsung berlaku
        if (session()->get('role') !== $user['role']) {
            session()->set('role', $user['role']);
        }
        if (session()->get('name') !== $user['name']) {
            session()->set('name', $user['name']);
        }

        return null;
    }

    public function after(RequestInterface $request, $response, $arguments = null)
    {
    }
}
