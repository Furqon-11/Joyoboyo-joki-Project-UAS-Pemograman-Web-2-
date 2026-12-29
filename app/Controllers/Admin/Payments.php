<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PaymentModel;

class Payments extends BaseController
{
    private const PER_PAGE = 10;
    private const STATUSES = ['Belum Bayar', 'Lunas'];

    public function index()
    {
        $db = db_connect();

        $search       = mb_substr(trim((string) $this->request->getGet('q')), 0, 100);
        $filterStatus = (string) $this->request->getGet('status');
        if (! in_array($filterStatus, self::STATUSES, true)) {
            $filterStatus = '';
        }
        $page = max(1, (int) $this->request->getGet('page'));

        // Ringkasan per status pembayaran
        $sumRows = $db->table('payments')
            ->select('payment_status, COUNT(*) AS total, COALESCE(SUM(amount), 0) AS amount', false)
            ->groupBy('payment_status')
            ->get()->getResultArray();

        $summary = [
            'Lunas'       => ['count' => 0, 'amount' => 0.0],
            'Belum Bayar' => ['count' => 0, 'amount' => 0.0],
        ];
        foreach ($sumRows as $row) {
            if (isset($summary[$row['payment_status']])) {
                $summary[$row['payment_status']] = [
                    'count'  => (int) $row['total'],
                    'amount' => (float) $row['amount'],
                ];
            }
        }

        $builder = $db->table('payments p')
            ->select('p.id, p.amount, p.payment_status, p.paid_at, p.note, o.order_code, o.status AS order_status, u.name AS customer_name, u.email AS customer_email')
            ->join('orders o', 'o.id = p.order_id')
            ->join('users u', 'u.id = o.user_id');

        if ($search !== '') {
            $builder->groupStart()
                ->like('o.order_code', $search)
                ->orLike('u.name', $search)
                ->orLike('u.email', $search)
                ->groupEnd();
        }
        if ($filterStatus !== '') {
            $builder->where('p.payment_status', $filterStatus);
        }

        $totalRows  = (int) $builder->countAllResults(false);
        $totalPages = max(1, (int) ceil($totalRows / self::PER_PAGE));
        $page       = min($page, $totalPages);

        $payments = $builder
            ->orderBy("p.payment_status = 'Belum Bayar'", 'DESC', false)
            ->orderBy('o.created_at', 'DESC')
            ->orderBy('p.id', 'DESC')
            ->limit(self::PER_PAGE, ($page - 1) * self::PER_PAGE)
            ->get()->getResultArray();

        return view('admin/payments', [
            'pageTitle'    => 'Pembayaran',
            'statuses'     => self::STATUSES,
            'summary'      => $summary,
            'payments'     => $payments,
            'search'       => $search,
            'filterStatus' => $filterStatus,
            'page'         => $page,
            'totalPages'   => $totalPages,
            'totalRows'    => $totalRows,
        ]);
    }

    /* ============================================================
       SIMPAN PEMBAYARAN
       Jumlah bayar tidak bisa diubah dari sini.
       ============================================================ */
    public function update(int $id)
    {
        $model   = new PaymentModel();
        $payment = $model->find($id);

        $back = array_filter([
            'q'      => trim((string) $this->request->getPost('back_q')),
            'status' => trim((string) $this->request->getPost('back_status')),
            'page'   => max(1, (int) $this->request->getPost('back_page')),
        ], static fn($value) => $value !== '');
        $query  = http_build_query($back);
        $target = 'admin/payments' . ($query !== '' ? '?' . $query : '');

        if ($payment === null) {
            session()->setFlashdata('error', 'Data pembayaran tidak ditemukan.');
            return redirect()->to($target);
        }

        $status = trim((string) $this->request->getPost('payment_status'));
        $paidRaw = trim((string) $this->request->getPost('paid_at'));
        $note    = trim((string) $this->request->getPost('note'));

        if (! in_array($status, self::STATUSES, true)) {
            session()->setFlashdata('error', 'Status pembayaran tidak valid.');
            return redirect()->to($target);
        }
        if (mb_strlen($note) > 255) {
            session()->setFlashdata('error', 'Catatan maksimal 255 karakter.');
            return redirect()->to($target);
        }

        // Tanggal bayar hanya dipakai saat status Lunas
        $paidAt = null;
        if ($status === 'Lunas') {
            if ($paidRaw === '') {
                $paidAt = date('Y-m-d H:i:s');
            } else {
                $dt = \DateTime::createFromFormat('Y-m-d\TH:i', $paidRaw);
                if ($dt === false) {
                    session()->setFlashdata('error', 'Format tanggal bayar tidak valid.');
                    return redirect()->to($target);
                }
                $paidAt = $dt->format('Y-m-d H:i:s');
            }
        }

        $model->update($id, [
            'payment_status' => $status,
            'paid_at'        => $paidAt,
            'note'           => $note !== '' ? $note : null,
        ]);

        session()->setFlashdata('success', 'Status pembayaran berhasil diperbarui menjadi ' . $status . '.');
        return redirect()->to($target);
    }
}
