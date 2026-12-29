<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Database\BaseConnection;

class Reports extends BaseController
{
    private const DETAIL_LIMIT = 200;

    public function index()
    {
        $db = db_connect();

        $today    = date('Y-m-d');
        $firstDay = date('Y-m-01');

        $dateFrom = (string) $this->request->getGet('from');
        $dateTo   = (string) $this->request->getGet('to');
        $filterPay = (string) $this->request->getGet('pay');

        $errors = [];
        // Kunjungan pertama belum membawa parameter: pakai nilai awal tanpa peringatan
        if ($dateFrom === '') {
            $dateFrom = $firstDay;
        }
        if ($dateTo === '') {
            $dateTo = $today;
        }

        if (! $this->isValidDate($dateFrom)) {
            $dateFrom = $firstDay;
            $errors[] = 'Tanggal awal tidak valid. Memakai awal bulan.';
        }
        if (! $this->isValidDate($dateTo)) {
            $dateTo = $today;
            $errors[] = 'Tanggal akhir tidak valid. Memakai hari ini.';
        }
        if ($dateFrom > $dateTo) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
            $errors[] = 'Tanggal awal tidak boleh setelah tanggal akhir. Keduanya ditukar.';
        }
        if (! in_array($filterPay, ['Lunas', 'Belum Bayar'], true)) {
            $filterPay = '';
        }

        // Rentang tanggal: >= awal hari dan < awal hari berikutnya
        $rangeStart = $dateFrom . ' 00:00:00';
        $rangeEnd   = date('Y-m-d', strtotime($dateTo . ' +1 day')) . ' 00:00:00';

        // Ringkasan
        $totalOrders = (int) $this->reportBuilder($db, $rangeStart, $rangeEnd, $filterPay)->countAllResults();

        $totalAmount = (float) ($this->reportBuilder($db, $rangeStart, $rangeEnd, $filterPay)
            ->selectSum('o.total_price', 'total')->get()->getRow()->total ?? 0);

        $cancelledCount = (int) $this->reportBuilder($db, $rangeStart, $rangeEnd, $filterPay)
            ->where('o.status', 'Dibatalkan')->countAllResults();

        // Pendapatan bersih: sudah Lunas dan tidak dibatalkan
        $netRevenue = (float) ($this->reportBuilder($db, $rangeStart, $rangeEnd, '')
            ->where('p.payment_status', 'Lunas')
            ->where('o.status <>', 'Dibatalkan')
            ->selectSum('o.total_price', 'total')->get()->getRow()->total ?? 0);

        $unpaidAmount = (float) ($this->reportBuilder($db, $rangeStart, $rangeEnd, '')
            ->where('p.payment_status', 'Belum Bayar')
            ->selectSum('o.total_price', 'total')->get()->getRow()->total ?? 0);

        // Rincian per layanan
        $perService = $this->reportBuilder($db, $rangeStart, $rangeEnd, $filterPay)
            ->join('services s', 's.id = o.service_id')
            ->select('s.name AS service_name, COUNT(o.id) AS total_orders, COALESCE(SUM(o.quantity), 0) AS total_qty, COALESCE(SUM(o.total_price), 0) AS total_amount', false)
            ->groupBy(['s.id', 's.name'])
            ->orderBy('total_amount', 'DESC')
            ->get()->getResultArray();

        // Transaksi rinci (dibatasi agar halaman ringan)
        $details = $this->reportBuilder($db, $rangeStart, $rangeEnd, $filterPay)
            ->join('services s', 's.id = o.service_id')
            ->join('users u', 'u.id = o.user_id')
            ->select('o.order_code, o.created_at, o.total_price, o.status, s.name AS service_name, u.name AS customer_name, p.payment_status, p.paid_at')
            ->orderBy('o.created_at', 'DESC')
            ->orderBy('o.id', 'DESC')
            ->limit(self::DETAIL_LIMIT)
            ->get()->getResultArray();

        return view('admin/reports', [
            'pageTitle'      => 'Laporan Transaksi',
            'dateFrom'       => $dateFrom,
            'dateTo'         => $dateTo,
            'filterPay'      => $filterPay,
            'errors'         => $errors,
            'totalOrders'    => $totalOrders,
            'totalAmount'    => $totalAmount,
            'cancelledCount' => $cancelledCount,
            'netRevenue'     => $netRevenue,
            'unpaidAmount'   => $unpaidAmount,
            'perService'     => $perService,
            'details'        => $details,
            'detailLimit'    => self::DETAIL_LIMIT,
        ]);
    }

    // Builder dasar laporan: pesanan dalam rentang tanggal dan (opsional) status pembayaran
    private function reportBuilder(BaseConnection $db, string $start, string $end, string $pay)
    {
        $builder = $db->table('orders o')
            ->join('payments p', 'p.order_id = o.id', 'left')
            ->where('o.created_at >=', $start)
            ->where('o.created_at <', $end);

        if ($pay !== '') {
            $builder->where('p.payment_status', $pay);
        }

        return $builder;
    }

    private function isValidDate(string $value): bool
    {
        $dt = \DateTime::createFromFormat('Y-m-d', $value);
        return $dt !== false && $dt->format('Y-m-d') === $value;
    }
}