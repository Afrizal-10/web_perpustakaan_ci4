<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PesanKontak extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_pesan' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_lengkap' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'npm' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'pesan' => [
                'type' => 'TEXT',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_pesan', true);
        $this->forge->createTable('pesan_kontak');
    }

    public function down()
    {
        $this->forge->dropTable('pesan_kontak');
    }
}
