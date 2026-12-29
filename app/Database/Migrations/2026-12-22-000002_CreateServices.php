<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateServices extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'category'       => ['type' => 'ENUM', 'constraint' => ['rank', 'winrate', 'classic', 'jobgen']],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'description'    => ['type' => 'TEXT', 'null' => true],
            'base_price'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'estimate_hours' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 1],
            'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'     => ['type' => 'TIMESTAMP', 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'updated_at'     => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('category');
        $this->forge->createTable('services');
    }

    public function down()
    {
        $this->forge->dropTable('services', true);
    }
}
