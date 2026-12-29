<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\PaymentModel;
use App\Models\ServiceModel;

class Order extends BaseController
{
    private const MAX_QUANTITY = 10;

    /* ============================================================
       FORM PEMESANAN
       ============================================================ */
    public function index()
    {
        $services = (new ServiceModel())
            ->where('is_active', 1)
            ->orderBy("FIELD(category, 'rank', 'winrate', 'classic', 'jobgen')", 'ASC', false)
            ->orderBy('base_price', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        // Isian lama (jika validasi gagal) atau layanan dari tombol "Pesan Sekarang"
        $old = session()->getFlashdata('oldValues') ?? [
            'service_id'    => (int) $this->request->getGet('service'),
            'game_id'       => '',
            'game_server'   => '',
            'target_rank'   => '',
            'target_detail' => '',
            'quantity'      => 1,
            'notes'         => '',
        ];

        // Pilihan target per kategori, dikirim ke JavaScript
        $targetsMap = [];
        foreach (array_keys(serviceCategories()) as $categoryKey) {
            $targetsMap[$categoryKey] = targetOptions($categoryKey);
        }

        return view('order/form', [
            'pageTitle'  => 'Pemesanan',
            'services'   => $services,
            'categories' => serviceCategories(),
            'targetsMap' => $targetsMap,
            'old'        => $old,
        ]);
    }

    /* ============================================================
       SIMPAN PESANAN
       Harga diambil dari database, bukan dari form.
       ============================================================ */
    public function store()
    {
        $input = [
            'service_id'    => (int) $this->request->getPost('service_id'),
            'game_id'       => trim((string) $this->request->getPost('game_id')),
            'game_server'   => trim((string) $this->request->getPost('game_server')),
            'target_rank'   => trim((string) $this->request->getPost('target_rank')),
            'target_detail' => trim((string) $this->request->getPost('target_detail')),
            'quantity'      => (int) $this->request->getPost('quantity'),
            'notes'         => trim((string) $this->request->getPost('notes')),
        ];

        $service = (new ServiceModel())
            ->where('id', $input['service_id'])
            ->where('is_active', 1)
            ->first();

        if ($service === null) {
            return redirect()->back()
                ->with('errorList', ['Layanan yang dipilih tidak tersedia. Silakan pilih ulang.']);
        }

        $errors = [];

        if (! preg_match('/^[0-9]{5,20}$/', $input['game_id'])) {
            $errors[] = 'ID Game harus berupa angka 5 sampai 20 digit.';
        }
        if (! preg_match('/^[0-9]{3,10}$/', $input['game_server'])) {
            $errors[] = 'Server harus berupa angka 3 sampai 10 digit.';
        }
        if (! in_array($input['target_rank'], targetOptions($service['category']), true)) {
            $errors[] = 'Pilih target rank atau jenis pekerjaan yang tersedia.';
        }

        $detailLength = mb_strlen($input['target_detail']);
        if ($service['category'] === 'jobgen' && $detailLength === 0) {
            $errors[] = 'Deskripsi pekerjaan jobgen wajib diisi.';
        }
        if ($detailLength > 150) {
            $errors[] = 'Hero pilihan atau deskripsi pekerjaan maksimal 150 karakter.';
        }
        if ($input['quantity'] < 1 || $input['quantity'] > self::MAX_QUANTITY) {
            $errors[] = 'Jumlah pesanan harus antara 1 sampai ' . self::MAX_QUANTITY . '.';
        }
        if (mb_strlen($input['notes']) > 500) {
            $errors[] = 'Catatan maksimal 500 karakter.';
        }

        if (! empty($errors)) {
            return redirect()->back()
                ->with('oldValues', $input)
                ->with('errorList', $errors);
        }

        $unitPrice  = (float) $service['base_price'];
        $totalPrice = $unitPrice * $input['quantity'];

        $db = db_connect();

        try {
            // Pesanan dan pembayaran disimpan dalam satu transaksi
            $db->transStart();

            $orderCode = $this->uniqueOrderCode();

            $orderModel = new OrderModel();
            $orderModel->insert([
                'order_code'    => $orderCode,
                'user_id'       => currentUserId(),
                'service_id'    => (int) $service['id'],
                'game_id'       => $input['game_id'],
                'game_server'   => $input['game_server'],
                'target_rank'   => $input['target_rank'],
                'target_detail' => $input['target_detail'] !== '' ? $input['target_detail'] : null,
                'quantity'      => $input['quantity'],
                'unit_price'    => $unitPrice,
                'total_price'   => $totalPrice,
                'notes'         => $input['notes'] !== '' ? $input['notes'] : null,
                'status'        => 'Pending',
            ]);
            $orderId = (int) $orderModel->getInsertID();

            (new PaymentModel())->insert([
                'order_id'       => $orderId,
                'method'         => 'QRIS / DANA',
                'amount'         => $totalPrice,
                'payment_status' => 'Belum Bayar',
            ]);

            $db->transComplete();
        } catch (\Throwable $e) {
            log_message('error', 'Pemesanan gagal: ' . $e->getMessage());
            $db->transRollback();

            return redirect()->back()
                ->with('oldValues', $input)
                ->with('errorList', ['Gagal menyimpan pesanan. Silakan coba lagi.']);
        }

        if (! $db->transStatus()) {
            return redirect()->back()
                ->with('oldValues', $input)
                ->with('errorList', ['Gagal menyimpan pesanan. Silakan coba lagi.']);
        }

        session()->setFlashdata('success', 'Pesanan berhasil dikirim! Kode pesanan Anda: ' . $orderCode);
        return redirect()->to('my-orders/' . $orderCode);
    }

    // Membuat kode pesanan yang belum dipakai
    private function uniqueOrderCode(): string
    {
        $model = new OrderModel();

        for ($i = 0; $i < 5; $i++) {
            $code = generateOrderCode();
            if ($model->where('order_code', $code)->countAllResults() === 0) {
                return $code;
            }
        }

        throw new \RuntimeException('Gagal membuat kode pesanan unik.');
    }
}
