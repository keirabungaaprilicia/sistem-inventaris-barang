<?php

namespace App\Controllers;

use App\Models\KaryawanModel;

class Karyawan extends BaseController
{
    protected $karyawanModel;

    public function __construct()
    {
        $this->karyawanModel = new KaryawanModel();
    }

    // Halaman daftar karyawan
    public function index()
    {
        $data = [
            'title'    => 'Data Karyawan',
            'karyawan' => $this->karyawanModel->findAll()
        ];

        return view('karyawan/index', $data);
    }

    // Halaman tambah karyawan
    public function create()
    {
        return view('karyawan/create', [
            'title' => 'Tambah Karyawan'
        ]);
    }

    // Simpan data karyawan
    public function store()
    {
        $rules = [
            'nama_karyawan' => 'required|min_length[3]|max_length[100]',
            'divisi'        => 'required',
            'no_telepon'    => 'permit_empty|max_length[20]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->karyawanModel->insert([
            'id_user'       => null,
            'nama_karyawan' => $this->request->getPost('nama_karyawan'),
            'divisi'        => $this->request->getPost('divisi'),
            'no_telepon'    => $this->request->getPost('no_telepon')
        ]);

        return redirect()->to(base_url('karyawan'))
            ->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    // Halaman edit karyawan
    public function edit($id)
{
    $karyawan = $this->karyawanModel->find($id);

    if (!$karyawan) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    return view('karyawan/edit', [
        'title'    => 'Edit Karyawan',
        'karyawan' => $karyawan
    ]);
}

    // Perbarui data karyawan
    public function update($id)
    {
        $karyawan = $this->karyawanModel->find($id);

        if (!$karyawan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'nama_karyawan' => 'required|min_length[3]|max_length[100]',
            'divisi'        => 'required',
            'no_telepon'    => 'permit_empty|max_length[20]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->karyawanModel->update($id, [
            'nama_karyawan' => $this->request->getPost('nama_karyawan'),
            'divisi'        => $this->request->getPost('divisi'),
            'no_telepon'    => $this->request->getPost('no_telepon')
        ]);

        return redirect()->to(base_url('karyawan'))
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    // Hapus data karyawan
    public function delete($id)
    {
        $this->karyawanModel->delete($id);

        return redirect()->to(base_url('karyawan'))
            ->with('success', 'Data karyawan berhasil dihapus.');
    }
}