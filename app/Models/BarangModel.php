<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table            = 'barang';
    protected $primaryKey       = 'id_barang';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'kode_barang',
        'nama_barang',
        'id_kategori',
        'jumlah_barang',
        'kondisi_barang'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Mengambil data barang beserta kategori
    public function getBarangWithKategori()
    {
        return $this->select('barang.*, kategori_barang.nama_kategori')
                    ->join(
                        'kategori_barang',
                        'kategori_barang.id_kategori = barang.id_kategori',
                        'left'
                    )
                    ->findAll();
    }
}
