<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateGallery extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'title'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'category'    => ['type' => 'ENUM', 'constraint' => ['mlbb', 'bukti', 'dokumentasi'], 'default' => 'bukti'],
            'uploaded_by' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'TIMESTAMP', 'default' => new RawSql('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('uploaded_by');

        // Relasi: gambar dicatat siapa pengunggahnya (hapus user = kosongkan kolom)
        $this->forge->addForeignKey('uploaded_by', 'users', 'id', 'CASCADE', 'SET NULL');

        $this->forge->createTable('gallery');
    }

    public function down()
    {
        $this->forge->dropTable('gallery', true);
    }
}
