<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GalleryModel;
use CodeIgniter\HTTP\Files\UploadedFile;

class Gallery extends BaseController
{
    private const PER_PAGE = 10;

    public function index()
    {
        $db         = db_connect();
        $categories = galleryCategories();

        $search       = mb_substr(trim((string) $this->request->getGet('q')), 0, 100);
        $filterCat    = (string) $this->request->getGet('category');
        $filterActive = (string) $this->request->getGet('active');
        $page         = max(1, (int) $this->request->getGet('page'));

        if (! array_key_exists($filterCat, $categories)) {
            $filterCat = '';
        }
        if (! in_array($filterActive, ['1', '0'], true)) {
            $filterActive = '';
        }

        $totalAll   = (int) $db->table('gallery')->countAllResults();
        $totalShown = (int) $db->table('gallery')->where('is_active', 1)->countAllResults();

        $builder = $db->table('gallery g')
            ->select('g.*, u.name AS uploader')
            ->join('users u', 'u.id = g.uploaded_by', 'left');

        if ($search !== '') {
            $builder->groupStart()
                ->like('g.title', $search)
                ->orLike('g.description', $search)
                ->groupEnd();
        }
        if ($filterCat !== '') {
            $builder->where('g.category', $filterCat);
        }
        if ($filterActive !== '') {
            $builder->where('g.is_active', (int) $filterActive);
        }

        $totalRows  = (int) $builder->countAllResults(false);
        $totalPages = max(1, (int) ceil($totalRows / self::PER_PAGE));
        $page       = min($page, $totalPages);

        $items = $builder
            ->orderBy('g.created_at', 'DESC')
            ->orderBy('g.id', 'DESC')
            ->limit(self::PER_PAGE, ($page - 1) * self::PER_PAGE)
            ->get()->getResultArray();

        foreach ($items as $i => $item) {
            $items[$i]['url'] = galleryImageUrl((string) $item['image']);
        }

        return view('admin/gallery/index', [
            'pageTitle'    => 'Galeri',
            'categories'   => $categories,
            'items'        => $items,
            'totalAll'     => $totalAll,
            'totalShown'   => $totalShown,
            'search'       => $search,
            'filterCat'    => $filterCat,
            'filterActive' => $filterActive,
            'page'         => $page,
            'totalPages'   => $totalPages,
            'totalRows'    => $totalRows,
        ]);
    }

    public function create()
    {
        return $this->showForm(null);
    }

    public function edit(int $id)
    {
        $item = (new GalleryModel())->find($id);

        if ($item === null) {
            return redirect()->to('admin/gallery')->with('error', 'Data galeri tidak ditemukan.');
        }

        return $this->showForm($item);
    }

    public function store()
    {
        $input  = $this->readInput();
        $errors = $this->validateInput($input);

        $file    = $this->request->getFile('image');
        $hasFile = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;

        if (! $hasFile) {
            $errors[] = 'Gambar wajib dipilih.';
        }

        $filename = null;
        if (empty($errors)) {
            $upload = $this->saveUpload($file);
            if ($upload['ok']) {
                $filename = $upload['filename'];
            } else {
                $errors[] = $upload['error'];
            }
        }

        if (! empty($errors)) {
            return redirect()->back()->with('oldValues', $input)->with('errorList', $errors);
        }

        (new GalleryModel())->insert([
            'title'       => $input['title'],
            'description' => $input['description'] !== '' ? $input['description'] : null,
            'image'       => $filename,
            'category'    => $input['category'],
            'uploaded_by' => currentUserId(),
            'is_active'   => $input['is_active'],
        ]);

        session()->setFlashdata('success', 'Gambar berhasil ditambahkan ke galeri.');
        return redirect()->to('admin/gallery');
    }

    public function update(int $id)
    {
        $model = new GalleryModel();
        $item  = $model->find($id);

        if ($item === null) {
            return redirect()->to('admin/gallery')->with('error', 'Data galeri tidak ditemukan.');
        }

        $input  = $this->readInput();
        $errors = $this->validateInput($input);

        // Gambar baru bersifat opsional saat edit
        $file    = $this->request->getFile('image');
        $hasFile = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;

        $filename = null;
        if (empty($errors) && $hasFile) {
            $upload = $this->saveUpload($file);
            if ($upload['ok']) {
                $filename = $upload['filename'];
            } else {
                $errors[] = $upload['error'];
            }
        }

        if (! empty($errors)) {
            return redirect()->back()->with('oldValues', $input)->with('errorList', $errors);
        }

        $model->update($id, [
            'title'       => $input['title'],
            'description' => $input['description'] !== '' ? $input['description'] : null,
            'image'       => $filename ?? $item['image'],
            'category'    => $input['category'],
            'is_active'   => $input['is_active'],
        ]);

        // Hapus file lama hanya setelah data berhasil diperbarui
        if ($filename !== null && $item['image'] !== $filename) {
            $this->deleteImage((string) $item['image']);
        }

        session()->setFlashdata('success', 'Data galeri berhasil diperbarui.');
        return redirect()->to('admin/gallery');
    }

    public function toggle(int $id)
    {
        $model = new GalleryModel();
        $item  = $model->find($id);

        if ($item === null) {
            session()->setFlashdata('error', 'Data galeri tidak ditemukan.');
            return redirect()->back();
        }

        $newState = (int) $item['is_active'] === 1 ? 0 : 1;
        $model->update($id, ['is_active' => $newState]);

        session()->setFlashdata('success', $newState === 1
            ? 'Gambar ditampilkan di galeri publik.'
            : 'Gambar disembunyikan dari galeri publik.');

        return redirect()->back();
    }

    public function delete(int $id)
    {
        $model = new GalleryModel();
        $item  = $model->find($id);

        if ($item === null) {
            session()->setFlashdata('error', 'Data galeri tidak ditemukan.');
            return redirect()->back();
        }

        // Hapus data dulu, baru file. Jika data gagal dihapus, file tetap aman.
        $model->delete($id);
        $this->deleteImage((string) $item['image']);

        session()->setFlashdata('success', 'Gambar berhasil dihapus dari galeri.');
        return redirect()->back();
    }

    /* ============================================================
       BANTUAN
       ============================================================ */
    private function showForm(?array $item)
    {
        $old = session()->getFlashdata('oldValues');

        if ($old !== null) {
            $values = $old;
        } elseif ($item !== null) {
            $values = [
                'title'       => $item['title'],
                'description' => (string) $item['description'],
                'category'    => $item['category'],
                'is_active'   => (int) $item['is_active'],
            ];
        } else {
            $values = [
                'title'       => '',
                'description' => '',
                'category'    => 'bukti',
                'is_active'   => 1,
            ];
        }

        return view('admin/gallery/form', [
            'pageTitle'  => $item !== null ? 'Edit Galeri' : 'Unggah Gambar',
            'isEdit'     => $item !== null,
            'itemId'     => $item['id'] ?? null,
            'currentUrl' => $item !== null ? galleryImageUrl((string) $item['image']) : null,
            'categories' => galleryCategories(),
            'values'     => $values,
        ]);
    }

    private function readInput(): array
    {
        return [
            'title'       => trim((string) $this->request->getPost('title')),
            'description' => trim((string) $this->request->getPost('description')),
            'category'    => trim((string) $this->request->getPost('category')),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ];
    }

    private function validateInput(array $input): array
    {
        $errors = [];

        if (! array_key_exists($input['category'], galleryCategories())) {
            $errors[] = 'Kategori tidak valid.';
        }

        $titleLength = mb_strlen($input['title']);
        if ($titleLength < 3 || $titleLength > 150) {
            $errors[] = 'Judul harus 3 sampai 150 karakter.';
        }

        if (mb_strlen($input['description']) > 255) {
            $errors[] = 'Deskripsi maksimal 255 karakter.';
        }

        return $errors;
    }

    /**
     * Memvalidasi dan menyimpan gambar. Tipe dibaca dari isi file, bukan dari nama.
     *
     * @return array{ok: bool, filename?: string, error?: string}
     */
    private function saveUpload(UploadedFile $file): array
    {
        if (! $file->isValid()) {
            return ['ok' => false, 'error' => 'Upload gambar gagal. Silakan coba lagi.'];
        }

        if ($file->getSize() > config('Fgs')->maxUploadSize) {
            return ['ok' => false, 'error' => 'Ukuran gambar maksimal 2 MB.'];
        }

        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime       = (string) $file->getMimeType();

        if (! isset($extensions[$mime])) {
            return ['ok' => false, 'error' => 'Format gambar harus JPG, PNG, atau WebP.'];
        }

        // Memastikan file benar-benar gambar, bukan skrip yang menyamar
        if (@getimagesize($file->getTempName()) === false) {
            return ['ok' => false, 'error' => 'File yang dipilih bukan gambar yang valid.'];
        }

        $dir = FCPATH . 'uploads/';
        if (! is_dir($dir) && ! mkdir($dir, 0755, true) && ! is_dir($dir)) {
            return ['ok' => false, 'error' => 'Folder uploads tidak dapat dibuat. Periksa izin folder.'];
        }
        if (! is_writable($dir)) {
            return ['ok' => false, 'error' => 'Folder uploads tidak dapat ditulis. Periksa izin folder.'];
        }

        // Nama acak agar tidak bisa ditebak dan tidak menimpa file lain
        $filename = 'gal_' . bin2hex(random_bytes(12)) . '.' . $extensions[$mime];

        try {
            $file->move($dir, $filename);
        } catch (\Throwable $e) {
            log_message('error', 'Upload galeri gagal: ' . $e->getMessage());
            return ['ok' => false, 'error' => 'Gagal menyimpan gambar ke server.'];
        }

        return ['ok' => true, 'filename' => $filename];
    }

    private function deleteImage(string $filename): void
    {
        $name = basename($filename);

        if ($name !== '' && is_file(FCPATH . 'uploads/' . $name)) {
            unlink(FCPATH . 'uploads/' . $name);
        }
    }
}
