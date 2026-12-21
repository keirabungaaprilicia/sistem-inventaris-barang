<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriBarangModel;

class Barang extends BaseController
{
    protected $barangModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->kategoriModel = new KategoriBarangModel();
    }
    
public function index()
{
    $data = [
        'title' => 'Data Barang',
        'page' => 'barang',
        'barang' => $this->barangModel->getBarangWithKategori(),
    ];

    return view('barang/index', $data);
}
    public function create()
    {
        $data = [
            'title' => 'Tambah Barang',
            'page' => 'barang',
            'kategori' => $this->kategoriModel->findAll(),
        ];

        return view('barang/create', $data);
    }

    public function store()
    {
        $rules = [
            'kode_barang' => 'required|is_unique[barang.kode_barang]',
            'nama_barang' => 'required|min_length[3]|max_length[100]',
            'id_kategori' => 'required|integer',
            'jumlah_barang' => 'required|integer|greater_than_equal_to[0]',
            'kondisi_barang' => 'required|in_list[baik,rusak,hilang]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'jumlah_barang' => $this->request->getPost('jumlah_barang'),
            'kondisi_barang' => $this->request->getPost('kondisi_barang'),
        ];

        $this->barangModel->insert($data);

        return redirect()->to('/barang')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data barang tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Barang',
            'page' => 'barang',
            'barang' => $barang,
            'kategori' => $this->kategoriModel->findAll(),
        ];

        return view('barang/edit', $data);
    }

    public function update($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data barang tidak ditemukan.');
        }

        $rules = [
            'kode_barang' => "required|is_unique[barang.kode_barang,id_barang,{$id}]",
            'nama_barang' => 'required|min_length[3]|max_length[100]',
            'id_kategori' => 'required|integer',
            'jumlah_barang' => 'required|integer|greater_than_equal_to[0]',
            'kondisi_barang' => 'required|in_list[baik,rusak,hilang]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'jumlah_barang' => $this->request->getPost('jumlah_barang'),
            'kondisi_barang' => $this->request->getPost('kondisi_barang'),
        ];

        $this->barangModel->update($id, $data);

        return redirect()->to('/barang')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function delete($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data barang tidak ditemukan.');
        }

        $this->barangModel->delete($id);

        return redirect()->to('/barang')
            ->with('success', 'Data barang berhasil dihapus.');
    }
}
