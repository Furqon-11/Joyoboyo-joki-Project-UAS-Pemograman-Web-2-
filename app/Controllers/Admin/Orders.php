<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class Orders extends BaseController
{
    private const PER_PAGE = 10;

    public function index()
    {
        $db              = db_connect();
        $allowedStatuses = orderStatuses();

        $search       = mb_substr(trim((string) $this->request->getGet('q')), 0, 100);
        $filterStatus = (string) $this->request->getGet('status');
        if (! in_array($filterStatus, $allowedStatuses, true)) {
            $filterStatus = '';
        }
        $page = max(1, (int) $this->request->getGet('page'));

        $builder = $db->table('orders o')
            ->select('o.id, o.order_code, o.game_id, o.game_server, o.target_rank, o.quantity, o.total_price, o.status, o.created_at, u.name AS customer_name, u.email AS customer_email, s.name AS service_name')
            ->join('users u', 'u.id = o.user_id')
            ->join('services s', 's.id = o.service_id');

        if ($search !== '') {
            $builder->groupStart()
                ->like('o.order_code', $search)
                ->orLike('o.game_id', $search)
                ->orLike('u.name', $search)
                ->orLike('u.email', $search)
                ->groupEnd();
        }
        if ($filterStatus !== '') {
            $builder->where('o.status', $filterStatus);
        }

        $totalRows  = (int) $builder->countAllResults(false);
        $totalPages = max(1, (int) ceil($totalRows / self::PER_PAGE));
        $page       = min($page, $totalPages);

        $orders = $builder
            ->orderBy('o.created_at', 'DESC')
            ->orderBy('o.id', 'DESC')
            ->limit(self::PER_PAGE, ($page - 1) * self::PER_PAGE)
            ->get()->getResultArray();

        return view('admin/orders', [
            'pageTitle'       => 'Kelola Pesanan',
            'allowedStatuses' => $allowedStatuses,
            'orders'          => $orders,
            'search'          => $search,
            'filterStatus'    => $filterStatus,
            'page'            => $page,
            'totalPages'      => $totalPages,
            'totalRows'       => $totalRows,
        ]);
    }

    /* ============================================================
       UBAH STATUS PESANAN
       ============================================================ */
    public function updateStatus()
    {
        $orderId   = (int) $this->request->getPost('order_id');
        $newStatus = trim((string) $this->request->getPost('new_status'));

        $back = array_filter([
            'q'      => trim((string) $this->request->getPost('back_q')),
            'status' => trim((string) $this->request->getPost('back_status')),
            'page'   => max(1, (int) $this->request->getPost('back_page')),
        ], static fn($value) => $value !== '');
        $query = http_build_query($back);
        $target = 'admin/orders' . ($query !== '' ? '?' . $query : '');

        if ($orderId <= 0 || ! in_array($newStatus, orderStatuses(), true)) {
            session()->setFlashdata('error', 'Data status tidak valid.');
            return redirect()->to($target);
        }

        $model = new OrderModel();
        if ($model->find($orderId) === null) {
            session()->setFlashdata('error', 'Pesanan tidak ditemukan.');
            return redirect()->to($target);
        }

        $model->update($orderId, ['status' => $newStatus]);
        session()->setFlashdata('success', 'Status pesanan berhasil diubah menjadi ' . $newStatus . '.');

        return redirect()->to($target);
    }
}
