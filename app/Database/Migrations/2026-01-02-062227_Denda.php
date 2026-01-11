<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Denda extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_denda' => [
                'type'           => 'INT',
/*************  ✨ Windsurf Command ⭐  *************/
    /**
     * Revert the Denda migration
     *
     * @return void
     */
/*******  44a4fa5b-d3c1-438e-8b9b-6345b9d53c03  *******/                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_pengembalian' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'jumlah_denda' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['belum_bayar','lunas'],
                'default'    => 'belum_bayar',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_denda', true);

        // Foreign key ke pengembalian
        $this->forge->addForeignKey('id_pengembalian', 'pengembalian', 'id_pengembalian', 'CASCADE', 'CASCADE');

        $this->forge->createTable('denda', true);
    }

    public function down()
    {
        $this->forge->dropTable('denda', true);
    }
}
