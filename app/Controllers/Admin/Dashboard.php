<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();

        // Jumlah pesanan per status, contoh: ['Pending' => 3, 'Selesai' => 5]
        $statusRows   = $db->table('orders')
            ->select('status, COUNT(*) AS total', false)
            ->groupBy('status')
            ->get()->getResultArray();
        $statusCounts = array_column($statusRows, 'total', 'status');
        $totalOrders  = array_sum(array_map('intval', $statusCounts));

        // Pendapatan dari pesanan berstatus Selesai
        $revenueRow = $db->table('orders')
            ->selectSum('total_price', 'total')
            ->where('status', 'Selesai')
            ->get()->getRow();
        $revenue = (float) ($revenueRow->total ?? 0);

        $totalCustomers = (int) $db->table('users')->where('role', 'customer')->countAllResults();

        $recentOrders = $db->table('orders o')
            ->select('o.order_code, o.game_id, o.total_price, o.status, o.created_at, u.name AS customer_name, s.name AS service_name')
            ->join('users u', 'u.id = o.user_id')
            ->join('services s', 's.id = o.service_id')
            ->orderBy('o.created_at', 'DESC')
            ->orderBy('o.id', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        return view('admin/dashboard', [
            'pageTitle'      => 'Dashboard',
            'totalOrders'    => $totalOrders,
            'statusCounts'   => $statusCounts,
            'revenue'        => $revenue,
            'totalCustomers' => $totalCustomers,
            'recentOrders'   => $recentOrders,
        ]);
    }
}
