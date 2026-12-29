<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreatePayments extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'order_id'       => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'method'         => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'Transfer Bank'],
            'amount'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'payment_status' => ['type' => 'ENUM', 'constraint' => ['Belum Bayar', 'Lunas'], 'default' => 'Belum Bayar'],
            'paid_at'        => ['type' => 'DATETIME', 'null' => true],
            'note'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'     => ['type' => 'TIMESTAMP', 'default' => new RawSql('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');

        // Relasi: setiap pembayaran milik satu pesanan
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('payments');
    }

    public function down()
    {
        $this->forge->dropTable('payments', true);
    }
}
