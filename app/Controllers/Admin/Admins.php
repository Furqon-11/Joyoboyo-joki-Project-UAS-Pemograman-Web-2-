<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

/**
 * Kelola admin. Hanya bisa diakses Admin Kampus UNP Kediri (super_admin).
 */
class Admins extends BaseController
{
    public function index()
    {
        $db     = db_connect();
        $search = mb_substr(trim((string) $this->request->getGet('q')), 0, 100);

        $admins = $db->table('users')
            ->whereIn('role', ['super_admin', 'admin'])
            ->orderBy("FIELD(role, 'super_admin', 'admin')", 'ASC', false)
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();

        // Calon admin: hanya dari akun pelanggan
        $candidateBuilder = $db->table('users')->where('role', 'customer');
        if ($search !== '') {
            $candidateBuilder->groupStart()
                ->like('name', $search)
                ->orLike('email', $search)
                ->groupEnd();
        }
        $candidates = $candidateBuilder->orderBy('created_at', 'DESC')->limit(20)->get()->getResultArray();

        return view('admin/admins', [
            'pageTitle'  => 'Kelola Admin',
            'admins'     => $admins,
            'candidates' => $candidates,
            'search'     => $search,
        ]);
    }

    // Pelanggan menjadi admin
    public function promote(int $id)
    {
        $model = new UserModel();
        $user  = $model->find($id);

        if ($user === null) {
            session()->setFlashdata('error', 'Akun tidak ditemukan.');
        } elseif ($user['role'] !== 'customer') {
            session()->setFlashdata('error', 'Hanya akun pelanggan yang bisa dijadikan admin.');
        } else {
            $model->update($id, ['role' => 'admin']);
            session()->setFlashdata('success', $user['name'] . ' sekarang menjadi admin.');
        }

        return redirect()->to('admin/admins');
    }

    // Admin dicabut aksesnya dan kembali menjadi pelanggan
    public function demote(int $id)
    {
        $model = new UserModel();
        $user  = $model->find($id);

        if ($user === null) {
            session()->setFlashdata('error', 'Akun tidak ditemukan.');
        } elseif ($user['role'] === 'super_admin') {
            session()->setFlashdata('error', 'Admin Kampus UNP Kediri tidak dapat dicabut aksesnya.');
        } elseif ($user['role'] !== 'admin') {
            session()->setFlashdata('error', 'Akun ini bukan admin.');
        } elseif ($id === currentUserId()) {
            session()->setFlashdata('error', 'Anda tidak bisa mencabut akses admin sendiri.');
        } else {
            $model->update($id, ['role' => 'customer']);
            session()->setFlashdata('success', $user['name'] . ' bukan lagi admin dan sekarang menjadi pelanggan.');
        }

        return redirect()->to('admin/admins');
    }

    // Admin dinonaktifkan atau diaktifkan kembali
    public function toggle(int $id)
    {
        $model = new UserModel();
        $user  = $model->find($id);

        if ($user === null || $user['role'] !== 'admin') {
            session()->setFlashdata('error', 'Akun admin tidak ditemukan.');
        } else {
            $newState = (int) $user['is_active'] === 1 ? 0 : 1;
            $model->update($id, ['is_active' => $newState]);
            session()->setFlashdata('success', $newState === 1
                ? $user['name'] . ' diaktifkan kembali.'
                : $user['name'] . ' dinonaktifkan dan tidak bisa login.');
        }

        return redirect()->to('admin/admins');
    }
}
