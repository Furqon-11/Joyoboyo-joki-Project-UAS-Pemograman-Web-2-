<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    private const PER_PAGE = 10;

    public function index()
    {
        $db = db_connect();

        $search       = mb_substr(trim((string) $this->request->getGet('q')), 0, 100);
        $filterActive = (string) $this->request->getGet('active');
        if (! in_array($filterActive, ['1', '0'], true)) {
            $filterActive = '';
        }
        $page = max(1, (int) $this->request->getGet('page'));

        // Ringkasan
        $counts = $db->table('users')
            ->select('is_active, COUNT(*) AS total', false)
            ->where('role', 'customer')
            ->groupBy('is_active')
            ->get()->getResultArray();
        $countMap   = array_column($counts, 'total', 'is_active');
        $totalActive   = (int) ($countMap[1] ?? 0);
        $totalInactive = (int) ($countMap[0] ?? 0);

        // Daftar pelanggan beserta jumlah pesanan dan total belanja (pesanan Selesai)
        $builder = $db->table('users u')
            ->select('u.id, u.name, u.email, u.phone, u.is_active, u.created_at, COUNT(o.id) AS order_count, COALESCE(SUM(CASE WHEN o.status = \'Selesai\' THEN o.total_price ELSE 0 END), 0) AS total_spent', false)
            ->join('orders o', 'o.user_id = u.id', 'left')
            ->where('u.role', 'customer');

        $countBuilder = $db->table('users')->where('role', 'customer');

        if ($search !== '') {
            $builder->groupStart()
                ->like('u.name', $search)
                ->orLike('u.email', $search)
                ->orLike('u.phone', $search)
                ->groupEnd();
            $countBuilder->groupStart()
                ->like('name', $search)
                ->orLike('email', $search)
                ->orLike('phone', $search)
                ->groupEnd();
        }
        if ($filterActive !== '') {
            $builder->where('u.is_active', (int) $filterActive);
            $countBuilder->where('is_active', (int) $filterActive);
        }

        $totalRows  = (int) $countBuilder->countAllResults();
        $totalPages = max(1, (int) ceil($totalRows / self::PER_PAGE));
        $page       = min($page, $totalPages);

        $customers = $builder
            ->groupBy(['u.id', 'u.name', 'u.email', 'u.phone', 'u.is_active', 'u.created_at'])
            ->orderBy('u.created_at', 'DESC')
            ->orderBy('u.id', 'DESC')
            ->limit(self::PER_PAGE, ($page - 1) * self::PER_PAGE)
            ->get()->getResultArray();

        return view('admin/users', [
            'pageTitle'     => 'Data Pelanggan',
            'customers'     => $customers,
            'totalActive'   => $totalActive,
            'totalInactive' => $totalInactive,
            'search'        => $search,
            'filterActive'  => $filterActive,
            'page'          => $page,
            'totalPages'    => $totalPages,
            'totalRows'     => $totalRows,
        ]);
    }

    /* ============================================================
       AKTIFKAN / NONAKTIFKAN AKUN PELANGGAN
       Akun admin tidak bisa diubah dari halaman ini.
       ============================================================ */
    public function toggle(int $id)
    {
        $model    = new UserModel();
        $customer = $model->where('id', $id)->where('role', 'customer')->first();

        if ($customer === null) {
            session()->setFlashdata('error', 'Pelanggan tidak ditemukan.');
            return redirect()->back();
        }

        $newState = (int) $customer['is_active'] === 1 ? 0 : 1;
        $model->update($id, ['is_active' => $newState]);

        session()->setFlashdata('success', $newState === 1
            ? 'Akun pelanggan diaktifkan kembali.'
            : 'Akun pelanggan dinonaktifkan. Pelanggan tidak bisa login dan sesinya akan berakhir.');

        return redirect()->back();
    }
}
