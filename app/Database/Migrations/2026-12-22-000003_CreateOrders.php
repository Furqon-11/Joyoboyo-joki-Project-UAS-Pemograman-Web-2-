<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateOrders extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'order_code'    => ['type' => 'VARCHAR', 'constraint' => 30],
            'user_id'       => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'service_id'    => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'game_id'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'game_server'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'target_rank'   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'target_detail' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'quantity'      => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 1],
            'unit_price'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'total_price'   => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'notes'         => ['type' => 'TEXT', 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['Pending', 'Diproses', 'Selesai', 'Dibatalkan'], 'default' => 'Pending'],
            'created_at'    => ['type' => 'TIMESTAMP', 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at'    => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_code');
        $this->forge->addKey('user_id');
        $this->forge->addKey('service_id');
        $this->forge->addKey('status');

        // Relasi: pesanan milik pelanggan (hapus pelanggan = hapus pesanannya)
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        // Relasi: layanan yang sudah pernah dipesan tidak boleh dihapus
        $this->forge->addForeignKey('service_id', 'services', 'id', 'CASCADE', 'RESTRICT');

        $this->forge->createTable('orders');
    }

    public function down()
    {
        $this->forge->dropTable('orders', true);
    }
}
