<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBarangTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_barang' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'kode_barang' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'nama_barang' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'id_kategori' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'jumlah_barang' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'kondisi_barang' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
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

        $this->forge->addKey('id_barang', true);
        $this->forge->addUniqueKey('kode_barang');
        $this->forge->addForeignKey('id_kategori', 'kategori_barang', 'id_kategori', 'CASCADE', 'CASCADE');

        $this->forge->createTable('barang', true);
    }

    public function down()
    {
        $this->forge->dropTable('barang', true);
    }
}