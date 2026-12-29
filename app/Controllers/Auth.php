<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    /* ============================================================
       LOGIN
       ============================================================ */
    public function login()
    {
        if (isLoggedIn()) {
            return redirect()->to(dashboardPath());
        }

        return view('auth/login', ['pageTitle' => 'Login']);
    }

    public function attemptLogin()
    {
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $validation = service('validation');
        $validation->setRules([
            'email'    => 'required|valid_email|max_length[120]',
            'password' => 'required',
        ], [
            'email' => [
                'required'    => 'Masukkan alamat email.',
                'valid_email' => 'Masukkan alamat email yang valid.',
            ],
            'password' => [
                'required' => 'Password wajib diisi.',
            ],
        ]);

        if (! $validation->run(['email' => $email, 'password' => $password])) {
            return redirect()->back()
                ->with('oldValues', ['email' => $email])
                ->with('errorList', array_values($validation->getErrors()));
        }

        $users = new UserModel();
        $user  = $users->where('email', $email)->first();

        // Pesan dibuat umum agar tidak membocorkan email mana yang terdaftar
        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->back()
                ->with('oldValues', ['email' => $email])
                ->with('errorList', ['Email atau password salah.']);
        }

        if ((int) $user['is_active'] !== 1) {
            return redirect()->back()
                ->with('oldValues', ['email' => $email])
                ->with('errorList', ['Akun Anda dinonaktifkan. Silakan hubungi admin.']);
        }

        // Perbarui hash jika algoritma default PHP sudah berubah
        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $users->update($user['id'], ['password' => password_hash($password, PASSWORD_DEFAULT)]);
        }

        // Ganti ID sesi saat login (mencegah session fixation)
        session()->regenerate(true);
        session()->set([
            'user_id' => (int) $user['id'],
            'name'    => $user['name'],
            'email'   => $user['email'],
            'role'    => $user['role'],
        ]);
        session()->setFlashdata('success', 'Selamat datang, ' . $user['name'] . '!');

        return redirect()->to(dashboardPath());
    }

    /* ============================================================
       REGISTER
       ============================================================ */
    public function register()
    {
        if (isLoggedIn()) {
            return redirect()->to(dashboardPath());
        }

        return view('auth/register', ['pageTitle' => 'Daftar']);
    }

    public function attemptRegister()
    {
        $name     = trim((string) $this->request->getPost('name'));
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $phone    = preg_replace('/[\s-]/', '', trim((string) $this->request->getPost('phone'))) ?? '';
        $password = (string) $this->request->getPost('password');
        $confirm  = (string) $this->request->getPost('password_confirm');

        $oldValues = ['name' => $name, 'email' => $email, 'phone' => $phone];

        $validation = service('validation');
        $validation->setRules([
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[120]|is_unique[users.email]',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ], [
            'name' => [
                'required'   => 'Nama wajib diisi.',
                'min_length' => 'Nama harus terdiri dari 3 sampai 100 karakter.',
                'max_length' => 'Nama harus terdiri dari 3 sampai 100 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'max_length'  => 'Email maksimal 120 karakter.',
                'is_unique'   => 'Email sudah terdaftar. Silakan login atau gunakan email lain.',
            ],
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal 8 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi password tidak sama.',
            ],
        ]);

        $errors = $validation->run([
            'name'             => $name,
            'email'            => $email,
            'password'         => $password,
            'password_confirm' => $confirm,
        ]) ? [] : array_values($validation->getErrors());

        // Aturan yang tidak tersedia di validasi bawaan CI4
        if ($phone !== '' && ! preg_match('/^\+?[0-9]{9,15}$/', $phone)) {
            $errors[] = 'Format nomor HP tidak valid (9 sampai 15 angka).';
        }
        if ($password !== '' && ! preg_match('/^(?=.*[A-Za-z])(?=.*[0-9]).+$/', $password)) {
            $errors[] = 'Password harus mengandung huruf dan angka.';
        }

        if (! empty($errors)) {
            return redirect()->back()
                ->with('oldValues', $oldValues)
                ->with('errorList', $errors);
        }

        try {
            // Role selalu 'customer'. Nilai role dari form tidak pernah dipakai.
            (new UserModel())->insert([
                'name'      => $name,
                'email'     => $email,
                'phone'     => $phone !== '' ? $phone : null,
                'password'  => password_hash($password, PASSWORD_DEFAULT),
                'role'      => 'customer',
                'is_active' => 1,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Register gagal: ' . $e->getMessage());

            return redirect()->back()
                ->with('oldValues', $oldValues)
                ->with('errorList', ['Terjadi kesalahan saat menyimpan data. Silakan coba lagi.']);
        }

        session()->setFlashdata('success', 'Pendaftaran berhasil! Silakan login dengan akun Anda.');
        return redirect()->to('login');
    }

    /* ============================================================
       LOGOUT
       ============================================================ */
    public function logout()
    {
        session()->remove(['user_id', 'name', 'email', 'role']);
        session()->regenerate(true);
        session()->setFlashdata('success', 'Anda berhasil logout. Sampai jumpa!');

        return redirect()->to('/');
    }
}
