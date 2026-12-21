<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDetailPeminjamanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_detail_peminjaman' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_peminjaman' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'id_barang' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'jumlah_barang_dipinjam' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'tanggal_pengembalian' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'status_pengembalian' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'default' => 'Belum Dikembalikan',
            ],
            'kondisi_barang_saat_pengembalian' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],
            'keterangan_pengembalian' => [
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

        $this->forge->addKey('id_detail_peminjaman', true);
        $this->forge->addForeignKey('id_peminjaman', 'peminjaman', 'id_peminjaman', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_barang', 'barang', 'id_barang', 'CASCADE', 'CASCADE');

        $this->forge->createTable('detail_peminjaman', true);
    }

    public function down()
    {
        $this->forge->dropTable('detail_peminjaman', true);
    }
}