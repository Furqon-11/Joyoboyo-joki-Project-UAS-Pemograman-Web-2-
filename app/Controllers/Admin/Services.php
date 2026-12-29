<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ServiceModel;

class Services extends BaseController
{
    public function index()
    {
        $db         = db_connect();
        $categories = serviceCategories();

        $search       = mb_substr(trim((string) $this->request->getGet('q')), 0, 100);
        $filterCat    = (string) $this->request->getGet('category');
        $filterStatus = (string) $this->request->getGet('status');

        if (! array_key_exists($filterCat, $categories)) {
            $filterCat = '';
        }
        if (! in_array($filterStatus, ['active', 'inactive'], true)) {
            $filterStatus = '';
        }

        $builder = $db->table('services s')
            ->select('s.*, (SELECT COUNT(*) FROM orders o WHERE o.service_id = s.id) AS order_count', false);

        if ($search !== '') {
            $builder->like('s.name', $search);
        }
        if ($filterCat !== '') {
            $builder->where('s.category', $filterCat);
        }
        if ($filterStatus === 'active') {
            $builder->where('s.is_active', 1);
        } elseif ($filterStatus === 'inactive') {
            $builder->where('s.is_active', 0);
        }

        $services = $builder
            ->orderBy("FIELD(s.category, 'rank', 'winrate', 'classic', 'jobgen')", 'ASC', false)
            ->orderBy('s.base_price', 'ASC')
            ->orderBy('s.id', 'ASC')
            ->get()->getResultArray();

        return view('admin/services/index', [
            'pageTitle'    => 'Layanan & Harga',
            'categories'   => $categories,
            'services'     => $services,
            'search'       => $search,
            'filterCat'    => $filterCat,
            'filterStatus' => $filterStatus,
        ]);
    }

    public function create()
    {
        return $this->showForm(null);
    }

    public function edit(int $id)
    {
        $service = (new ServiceModel())->find($id);

        if ($service === null) {
            return redirect()->to('admin/services')->with('error', 'Layanan tidak ditemukan.');
        }

        return $this->showForm($service);
    }

    public function store()
    {
        $input  = $this->readInput();
        $errors = $this->validateInput($input);

        if (! empty($errors)) {
            return redirect()->back()->with('oldValues', $input)->with('errorList', $errors);
        }

        (new ServiceModel())->insert($this->toRow($input));

        session()->setFlashdata('success', 'Layanan baru berhasil ditambahkan.');
        return redirect()->to('admin/services');
    }

    public function update(int $id)
    {
        $model = new ServiceModel();

        if ($model->find($id) === null) {
            return redirect()->to('admin/services')->with('error', 'Layanan tidak ditemukan.');
        }

        $input  = $this->readInput();
        $errors = $this->validateInput($input);

        if (! empty($errors)) {
            return redirect()->back()->with('oldValues', $input)->with('errorList', $errors);
        }

        // Harga di pesanan lama tidak ikut berubah karena pesanan menyimpan harganya sendiri
        $model->update($id, $this->toRow($input));

        session()->setFlashdata('success', 'Layanan berhasil diperbarui.');
        return redirect()->to('admin/services');
    }

    public function toggle(int $id)
    {
        $model   = new ServiceModel();
        $service = $model->find($id);

        if ($service === null) {
            session()->setFlashdata('error', 'Layanan tidak ditemukan.');
            return redirect()->to('admin/services');
        }

        $newState = (int) $service['is_active'] === 1 ? 0 : 1;
        $model->update($id, ['is_active' => $newState]);

        session()->setFlashdata('success', $newState === 1
            ? 'Layanan diaktifkan dan tampil di halaman publik.'
            : 'Layanan dinonaktifkan dan tidak tampil di halaman publik.');

        return redirect()->to('admin/services');
    }

    public function delete(int $id)
    {
        $model = new ServiceModel();

        if ($model->find($id) === null) {
            session()->setFlashdata('error', 'Layanan tidak ditemukan.');
            return redirect()->to('admin/services');
        }

        // Layanan yang sudah pernah dipesan tidak boleh dihapus (riwayat harus tetap utuh)
        $orderCount = db_connect()->table('orders')->where('service_id', $id)->countAllResults();

        if ($orderCount > 0) {
            session()->setFlashdata('warning', 'Layanan tidak bisa dihapus karena sudah pernah dipesan. Nonaktifkan saja agar tidak tampil.');
        } else {
            $model->delete($id);
            session()->setFlashdata('success', 'Layanan berhasil dihapus.');
        }

        return redirect()->to('admin/services');
    }

    /* ============================================================
       BANTUAN
       ============================================================ */
    private function showForm(?array $service)
    {
        $old = session()->getFlashdata('oldValues');

        if ($old !== null) {
            $values = $old;
        } elseif ($service !== null) {
            $values = [
                'category'       => $service['category'],
                'name'           => $service['name'],
                'description'    => (string) $service['description'],
                'base_price'     => (string) (int) $service['base_price'],
                'estimate_hours' => (string) $service['estimate_hours'],
                'is_active'      => (int) $service['is_active'],
            ];
        } else {
            $values = [
                'category'       => 'rank',
                'name'           => '',
                'description'    => '',
                'base_price'     => '',
                'estimate_hours' => '',
                'is_active'      => 1,
            ];
        }

        return view('admin/services/form', [
            'pageTitle'  => $service !== null ? 'Edit Layanan' : 'Tambah Layanan',
            'isEdit'     => $service !== null,
            'serviceId'  => $service['id'] ?? null,
            'categories' => serviceCategories(),
            'values'     => $values,
        ]);
    }

    private function readInput(): array
    {
        return [
            'category'       => trim((string) $this->request->getPost('category')),
            'name'           => trim((string) $this->request->getPost('name')),
            'description'    => trim((string) $this->request->getPost('description')),
            'base_price'     => preg_replace('/[^0-9]/', '', (string) $this->request->getPost('base_price')) ?? '',
            'estimate_hours' => trim((string) $this->request->getPost('estimate_hours')),
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
        ];
    }

    private function validateInput(array $input): array
    {
        $errors = [];

        if (! array_key_exists($input['category'], serviceCategories())) {
            $errors[] = 'Kategori layanan tidak valid.';
        }

        $nameLength = mb_strlen($input['name']);
        if ($nameLength < 3 || $nameLength > 150) {
            $errors[] = 'Nama layanan harus 3 sampai 150 karakter.';
        }

        if (mb_strlen($input['description']) > 1000) {
            $errors[] = 'Deskripsi maksimal 1000 karakter.';
        }

        $price = (int) $input['base_price'];
        if ($input['base_price'] === '' || $price < 1000 || $price > 100000000) {
            $errors[] = 'Harga harus antara Rp 1.000 dan Rp 100.000.000.';
        }

        $hours = $input['estimate_hours'];
        if (! preg_match('/^[0-9]+$/', $hours) || (int) $hours < 1 || (int) $hours > 2000) {
            $errors[] = 'Estimasi pengerjaan harus antara 1 sampai 2000 jam.';
        }

        return $errors;
    }

    private function toRow(array $input): array
    {
        return [
            'category'       => $input['category'],
            'name'           => $input['name'],
            'description'    => $input['description'] !== '' ? $input['description'] : null,
            'base_price'     => (int) $input['base_price'],
            'estimate_hours' => (int) $input['estimate_hours'],
            'is_active'      => $input['is_active'],
        ];
    }
}
