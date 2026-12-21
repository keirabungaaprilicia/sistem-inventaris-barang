<?php

namespace App\Controllers;

use App\Models\KategoriBarangModel;

class KategoriBarang extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriBarangModel();
    }

    // Menampilkan semua kategori
    public function index()
    {
        $data = [
            'title'    => 'Data Kategori Barang',
            'kategori' => $this->kategoriModel->findAll()
        ];

        return view('kategori_barang/index', $data);
    }

    // Halaman tambah kategori
    public function create()
    {
        return view('kategori_barang/create', [
            'title' => 'Tambah Kategori Barang'
        ]);
    }

    // Menyimpan kategori baru
    public function store()
    {
        $rules = [
            'nama_kategori' => 'required|min_length[3]|max_length[50]|is_unique[kategori_barang.nama_kategori]',
            'keterangan'    => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->kategoriModel->insert([
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'keterangan'    => $this->request->getPost('keterangan')
        ]);

        return redirect()->to(base_url('kategori_barang'))
            ->with('success', 'Data kategori berhasil ditambahkan.');
    }

    // Halaman edit kategori
    public function edit($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('kategori_barang/edit', [
            'title'    => 'Edit Kategori Barang',
            'kategori' => $kategori
        ]);
    }

    // Memperbarui kategori
    public function update($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'nama_kategori' => "required|min_length[3]|max_length[50]|is_unique[kategori_barang.nama_kategori,id_kategori,{$id}]",
            'keterangan'    => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->kategoriModel->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'keterangan'    => $this->request->getPost('keterangan')
        ]);

        return redirect()->to(base_url('kategori_barang'))
            ->with('success', 'Data kategori berhasil diperbarui.');
    }

    // Menghapus kategori
    public function delete($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->kategoriModel->delete($id);

        return redirect()->to(base_url('kategori_barang'))
            ->with('success', 'Data kategori berhasil dihapus.');
    }
}
