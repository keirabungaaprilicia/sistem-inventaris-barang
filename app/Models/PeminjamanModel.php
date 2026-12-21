<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id_peminjaman';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_karyawan',
        'id_user',
        'tanggal_peminjaman',
        'keterangan'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getPeminjamanWithKaryawan()
    {
        return $this->select('peminjaman.*, karyawan.nama_karyawan')
                    ->join(
                        'karyawan',
                        'karyawan.id_karyawan = peminjaman.id_karyawan',
                        'left'
                    )
                    ->findAll();
    }
}
