<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRiwayatBarangTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_riwayat' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_barang' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'id_user' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'tanggal_riwayat' => [
                'type' => 'DATE',
            ],
            'kondisi_sebelum' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
            ],
            'kondisi_sesudah' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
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

        $this->forge->addKey('id_riwayat', true);
        $this->forge->addForeignKey('id_barang', 'barang', 'id_barang', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('id_user', 'users', 'id_user', 'RESTRICT', 'CASCADE');

        $this->forge->createTable('riwayat_barang', true);
    }

    public function down()
    {
        $this->forge->dropTable('riwayat_barang', true);
    }
}