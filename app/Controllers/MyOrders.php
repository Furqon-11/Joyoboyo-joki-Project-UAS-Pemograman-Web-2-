<?php

namespace App\Controllers;

class MyOrders extends BaseController
{
    private const PER_PAGE = 8;

    /* ============================================================
       RIWAYAT PESANAN (hanya milik pelanggan yang login)
       ============================================================ */
    public function index()
    {
        $db              = db_connect();
        $userId          = currentUserId();
        $allowedStatuses = orderStatuses();

        $search       = mb_substr(trim((string) $this->request->getGet('q')), 0, 50);
        $filterStatus = (string) $this->request->getGet('status');
        if (! in_array($filterStatus, $allowedStatuses, true)) {
            $filterStatus = '';
        }
        $page = max(1, (int) $this->request->getGet('page'));

        // Jumlah pesanan per status (hanya milik pelanggan ini)
        $countRows    = $db->table('orders')
            ->select('status, COUNT(*) AS total', false)
            ->where('user_id', $userId)
            ->groupBy('status')
            ->get()->getResultArray();
        $statusCounts = array_column($countRows, 'total', 'status');

        $builder = $db->table('orders o')
            ->select('o.id, o.order_code, o.game_id, o.total_price, o.status, o.created_at, s.name AS service_name, p.payment_status')
            ->join('services s', 's.id = o.service_id')
            ->join('payments p', 'p.order_id = o.id', 'left')
            ->where('o.user_id', $userId);

        if ($search !== '') {
            $builder->groupStart()
                ->like('o.order_code', $search)
                ->orLike('o.game_id', $search)
                ->groupEnd();
        }
        if ($filterStatus !== '') {
            $builder->where('o.status', $filterStatus);
        }

        $totalRows  = (int) $builder->countAllResults(false);
        $totalPages = max(1, (int) ceil($totalRows / self::PER_PAGE));
        $page       = min($page, $totalPages);
        $offset     = ($page - 1) * self::PER_PAGE;

        $orders = $builder
            ->orderBy('o.created_at', 'DESC')
            ->orderBy('o.id', 'DESC')
            ->limit(self::PER_PAGE, $offset)
            ->get()->getResultArray();

        return view('my_orders/index', [
            'pageTitle'       => 'Riwayat Pesanan',
            'allowedStatuses' => $allowedStatuses,
            'statusCounts'    => $statusCounts,
            'orders'          => $orders,
            'search'          => $search,
            'filterStatus'    => $filterStatus,
            'page'            => $page,
            'totalPages'      => $totalPages,
            'totalRows'       => $totalRows,
        ]);
    }

    /* ============================================================
       DETAIL PESANAN
       Pencarian selalu dibatasi user_id, sehingga pesanan orang lain tidak bisa dibuka.
       ============================================================ */
    public function detail(string $code)
    {
        if (! preg_match('/^FGS-[0-9]{8}-[A-F0-9]{6}$/', $code)) {
            return redirect()->to('my-orders')
                ->with('error', 'Kode pesanan tidak valid.');
        }

        $order = db_connect()->table('orders o')
            ->select('o.*, s.name AS service_name, s.category, s.estimate_hours, p.method, p.payment_status, p.paid_at, p.note AS payment_note')
            ->join('services s', 's.id = o.service_id')
            ->join('payments p', 'p.order_id = o.id', 'left')
            ->where('o.order_code', $code)
            ->where('o.user_id', currentUserId())
            ->get()->getRowArray();

        if ($order === null) {
            return redirect()->to('my-orders')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        $steps       = ['Pending', 'Diproses', 'Selesai'];
        $stepIndex   = array_search($order['status'], $steps, true); // false jika Dibatalkan

        return view('my_orders/detail', [
            'pageTitle'   => 'Detail Pesanan',
            'order'       => $order,
            'categories'  => serviceCategories(),
            'steps'       => $steps,
            'stepIndex'   => $stepIndex,
            'isCancelled' => $order['status'] === 'Dibatalkan',
        ]);
    }
}
