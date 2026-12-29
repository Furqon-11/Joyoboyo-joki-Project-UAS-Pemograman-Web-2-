<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController
{
    public function index()
    {
        $user = (new UserModel())->find(currentUserId());

        return view('profile', [
            'pageTitle' => 'Profil Saya',
            'user'      => $user,
        ]);
    }

    /* ============================================================
       UBAH PROFIL (nama dan nomor WhatsApp)
       ============================================================ */
    public function update()
    {
        $name  = trim((string) $this->request->getPost('name'));
        $phone = preg_replace('/[\s-]/', '', trim((string) $this->request->getPost('phone'))) ?? '';

        $validation = service('validation');
        $validation->setRules([
            'name' => 'required|min_length[3]|max_length[100]',
        ], [
            'name' => [
                'required'   => 'Nama wajib diisi.',
                'min_length' => 'Nama harus terdiri dari 3 sampai 100 karakter.',
                'max_length' => 'Nama harus terdiri dari 3 sampai 100 karakter.',
            ],
        ]);

        $errors = $validation->run(['name' => $name]) ? [] : array_values($validation->getErrors());

        if ($phone !== '' && ! preg_match('/^\+?[0-9]{9,15}$/', $phone)) {
            $errors[] = 'Format nomor HP tidak valid (9 sampai 15 angka).';
        }

        if (! empty($errors)) {
            return redirect()->back()
                ->with('oldValues', ['name' => $name, 'phone' => $phone])
                ->with('errorList', $errors);
        }

        (new UserModel())->update(currentUserId(), [
            'name'  => $name,
            'phone' => $phone !== '' ? $phone : null,
        ]);

        // Perbarui nama di sesi agar navbar ikut berubah
        session()->set('name', $name);
        session()->setFlashdata('success', 'Profil berhasil diperbarui.');

        return redirect()->to('profile');
    }

    /* ============================================================
       UBAH PASSWORD
       ============================================================ */
    public function password()
    {
        $current = (string) $this->request->getPost('current_password');
        $new     = (string) $this->request->getPost('new_password');
        $confirm = (string) $this->request->getPost('new_password_confirm');

        $users = new UserModel();
        $user  = $users->find(currentUserId());

        $errors = [];

        if ($user === null || $current === '' || ! password_verify($current, $user['password'])) {
            $errors[] = 'Password saat ini salah.';
        }
        if (strlen($new) < 8) {
            $errors[] = 'Password baru minimal 8 karakter.';
        } elseif (! preg_match('/^(?=.*[A-Za-z])(?=.*[0-9]).+$/', $new)) {
            $errors[] = 'Password baru harus mengandung huruf dan angka.';
        }
        if ($new !== $confirm) {
            $errors[] = 'Konfirmasi password baru tidak sama.';
        }
        if ($new !== '' && $new === $current) {
            $errors[] = 'Password baru harus berbeda dari password lama.';
        }

        if (! empty($errors)) {
            return redirect()->back()->with('errorList', $errors);
        }

        $users->update(currentUserId(), ['password' => password_hash($new, PASSWORD_DEFAULT)]);

        // Ganti ID sesi setelah perubahan keamanan penting
        session()->regenerate(true);
        session()->setFlashdata('success', 'Password berhasil diubah.');

        return redirect()->to('profile');
    }
}
