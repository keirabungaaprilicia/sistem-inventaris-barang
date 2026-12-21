<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KaryawanModel;
use App\Models\PeminjamanModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $barangModel = new BarangModel();
        $karyawanModel = new KaryawanModel();
        $peminjamanModel = new PeminjamanModel();

        $data = [
            'title'           => 'Dashboard',
            'totalBarang'     => $barangModel->countAllResults(),
            'totalKaryawan'   => $karyawanModel->countAllResults(),
            'totalPeminjaman' => $peminjamanModel->countAllResults()
        ];

        return view('dashboard/index', $data);
    }
}
