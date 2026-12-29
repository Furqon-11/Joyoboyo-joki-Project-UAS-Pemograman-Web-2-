<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Data awal FURQON GAME SERVICE (JOYOBOYO).
 * Akun admin dibuat jika belum ada, layanan dan galeri hanya diisi jika tabelnya kosong.
 * Password dibuat otomatis dengan password_hash().
 *
 * Jalankan: php spark db:seed InitialDataSeeder
 */
class InitialDataSeeder extends Seeder
{
    public function run()
    {
        $accounts = [
            [
                'name'     => 'JOYOBOYO',
                'email'    => 'superadmin@contoh.test',
                'phone'    => '085941326390',
                'password' => 'GANTI_PASSWORD_INI',
                'role'     => 'super_admin',
            ],
            [
                'name'     => 'Pan Furqon',
                'email'    => 'panfurqon@furqon.test',
                'phone'    => null,
                'password' => 'GANTI_PASSWORD_INI',
                'role'     => 'admin',
            ],
            [
                'name'     => 'Trifansyah',
                'email'    => 'trifansyah@furqon.test',
                'phone'    => null,
                'password' => 'GANTI_PASSWORD_INI',
                'role'     => 'admin',
            ],
            [
                'name'     => 'Pelanggan Demo',
                'email'    => 'pelanggan@furqon.test',
                'phone'    => '081298765432',
                'password' => 'GANTI_PASSWORD_INI',
                'role'     => 'customer',
            ],
        ];

        // Akun yang belum ada saja yang dimasukkan
        foreach ($accounts as $account) {
            $exists = $this->db->table('users')->where('email', $account['email'])->countAllResults();
            if ($exists > 0) {
                continue;
            }

            $this->db->table('users')->insert([
                'name'      => $account['name'],
                'email'     => $account['email'],
                'phone'     => $account['phone'],
                'password'  => password_hash($account['password'], PASSWORD_DEFAULT),
                'role'      => $account['role'],
                'is_active' => 1,
            ]);
        }

        // Layanan dan galeri hanya diisi jika belum ada
        if ($this->db->table('services')->countAllResults() > 0) {
            echo "Akun admin diperbarui. Layanan sudah ada, data layanan dan galeri dilewati.\n";
            return;
        }

        $this->db->table('services')->insertBatch([
            ['category' => 'rank', 'name' => 'Joki Rank Epic ke Legend', 'description' => 'Naik rank dari Epic ke Legend oleh joki profesional. Akun aman dan dijaga kerahasiaannya.', 'base_price' => 25000, 'estimate_hours' => 12],
            ['category' => 'rank', 'name' => 'Joki Rank Legend ke Mythic', 'description' => 'Naik rank dari Legend ke Mythic dengan hero pilihan pelanggan.', 'base_price' => 60000, 'estimate_hours' => 24],
            ['category' => 'rank', 'name' => 'Joki Rank Mythic ke Mythic Glory', 'description' => 'Naik ke Mythic Glory dengan target bintang yang ditentukan.', 'base_price' => 120000, 'estimate_hours' => 36],
            ['category' => 'winrate', 'name' => 'Joki Winrate 60%', 'description' => 'Perbaikan winrate hingga 60% pada hero yang dipilih.', 'base_price' => 45000, 'estimate_hours' => 10],
            ['category' => 'winrate', 'name' => 'Joki Winrate 70%', 'description' => 'Perbaikan winrate hingga 70% dengan jam main yang fleksibel.', 'base_price' => 90000, 'estimate_hours' => 20],
            ['category' => 'classic', 'name' => 'Joki Classic Mythic', 'description' => 'Joki akun Classic hingga Mythic dengan pemain berpengalaman.', 'base_price' => 35000, 'estimate_hours' => 8],
            ['category' => 'classic', 'name' => 'Joki Classic Mythic Glory', 'description' => 'Joki akun Classic hingga Mythic Glory.', 'base_price' => 70000, 'estimate_hours' => 16],
            ['category' => 'jobgen', 'name' => 'Jobgen Harian (1 Hari)', 'description' => 'Pekerjaan jobgen dikerjakan dalam satu hari sesuai instruksi pelanggan.', 'base_price' => 50000, 'estimate_hours' => 24],
            ['category' => 'jobgen', 'name' => 'Jobgen Mingguan (7 Hari)', 'description' => 'Pekerjaan jobgen selama tujuh hari dengan laporan progres harian.', 'base_price' => 300000, 'estimate_hours' => 168],
        ]);

        $superAdmin = $this->db->table('users')->select('id')->where('role', 'super_admin')->get()->getRow();
        $uploadedBy = $superAdmin->id ?? null;

        $this->db->table('gallery')->insertBatch([
            ['title' => 'Hasil Joki Rank Mythic', 'description' => 'Dokumentasi hasil pengerjaan joki rank.', 'image' => 'placeholder-1.jpg', 'category' => 'bukti', 'uploaded_by' => $uploadedBy, 'is_active' => 1],
            ['title' => 'Tampilan Mobile Legends', 'description' => 'Galeri gambar game Mobile Legends.', 'image' => 'placeholder-2.jpg', 'category' => 'mlbb', 'uploaded_by' => $uploadedBy, 'is_active' => 1],
        ]);

        echo "Data awal berhasil dimasukkan.\n";
    }
}
