<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menambahkan peran super_admin (Admin Kampus UNP Kediri).
 * Akun admin lama (admin@furqon.test) diubah menjadi super_admin.
 */
class AddSuperAdminRole extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE users MODIFY role ENUM('super_admin','admin','customer') NOT NULL DEFAULT 'customer'");

        $this->db->table('users')
            ->where('email', 'admin@furqon.test')
            ->update([
                'role' => 'super_admin',
                'name' => 'JOYOBOYO',
            ]);
    }

    public function down()
    {
        // Urutan penting: admin biasa dulu, baru super admin
        $this->db->table('users')->where('role', 'admin')->update(['role' => 'customer']);
        $this->db->table('users')->where('role', 'super_admin')->update(['role' => 'admin']);

        $this->db->query("ALTER TABLE users MODIFY role ENUM('admin','customer') NOT NULL DEFAULT 'customer'");
    }
}
